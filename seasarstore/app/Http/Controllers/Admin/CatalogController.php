<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\ProductSizeMapping;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CatalogController extends Controller
{
    private const SIZE_TYPES = [
        'Clothing' => 'Quần áo',
        'Kids' => 'Trẻ em',
        'Shoes' => 'Giày',
        'Free' => 'Tự do',
    ];

    public function index(Request $request, string $catalogType): View
    {
        $catalog = $this->catalog($catalogType);
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $model = $catalog['model'];

        $query = $model::query()
            ->when($validated['search'] ?? null, function (Builder $query, string $search) use ($catalog): void {
                $query->where(function (Builder $query) use ($catalog, $search): void {
                    foreach ($catalog['search_fields'] as $field) {
                        $query->orWhere($field, 'like', "%{$search}%");
                    }
                });
            })
            ->orderBy($catalog['order_by']);

        if (isset($catalog['secondary_order_by'])) {
            $query->orderBy($catalog['secondary_order_by']);
        }

        $records = $query->paginate(12)->withQueryString();

        return view('admin.catalog.index', compact('catalog', 'catalogType', 'records'));
    }

    public function store(Request $request, string $catalogType): RedirectResponse
    {
        $catalog = $this->catalog($catalogType);
        $validated = $this->validated($request, $catalogType);
        $catalog['model']::create($validated);

        return to_route('admin.catalog.index', $catalogType)
            ->with('success', $catalog['label'].' đã được thêm.');
    }

    public function update(Request $request, string $catalogType, int $id): RedirectResponse
    {
        $catalog = $this->catalog($catalogType);
        $model = $catalog['model'];
        $record = $model::query()->findOrFail($id);
        $validated = $this->validated($request, $catalogType, $record);
        $this->ensureUpdateIsSafe($catalogType, $record, $validated);
        $record->update($validated);

        return to_route('admin.catalog.index', $catalogType)
            ->with('success', $catalog['label'].' đã được cập nhật.');
    }

    public function destroy(string $catalogType, int $id): RedirectResponse
    {
        $catalog = $this->catalog($catalogType);
        $model = $catalog['model'];
        $record = $model::query()->findOrFail($id);

        if ($this->hasDependents($catalogType, $record)) {
            return to_route('admin.catalog.index', $catalogType)
                ->with('error', 'Không thể xóa '.$catalog['label'].' đang được sản phẩm, giỏ hàng hoặc đơn hàng sử dụng.');
        }

        $record->delete();

        return to_route('admin.catalog.index', $catalogType)
            ->with('success', $catalog['label'].' đã được xóa.');
    }

    private function catalog(string $catalogType): array
    {
        return match ($catalogType) {
            'categories' => [
                'model' => Category::class,
                'label' => 'Danh mục',
                'singular' => 'danh mục',
                'name_field' => 'category_name',
                'fields' => [
                    ['name' => 'category_name', 'label' => 'Tên danh mục', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Mô tả', 'type' => 'text'],
                ],
                'search_fields' => ['category_name', 'description'],
                'order_by' => 'category_name',
            ],
            'brands' => [
                'model' => Brand::class,
                'label' => 'Thương hiệu',
                'singular' => 'thương hiệu',
                'name_field' => 'brand_name',
                'fields' => [
                    ['name' => 'brand_name', 'label' => 'Tên thương hiệu', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Mô tả', 'type' => 'text'],
                ],
                'search_fields' => ['brand_name', 'description'],
                'order_by' => 'brand_name',
            ],
            'sizes' => [
                'model' => ProductSize::class,
                'label' => 'Kích cỡ',
                'singular' => 'kích cỡ',
                'name_field' => 'size_name',
                'fields' => [
                    ['name' => 'size_name', 'label' => 'Tên kích cỡ', 'type' => 'text'],
                    ['name' => 'size_type', 'label' => 'Nhóm kích cỡ', 'type' => 'select', 'options' => self::SIZE_TYPES],
                ],
                'search_fields' => ['size_name', 'size_type'],
                'order_by' => 'size_type',
                'secondary_order_by' => 'size_name',
            ],
            default => abort(404),
        };
    }

    private function validated(Request $request, string $catalogType, ?Model $record = null): array
    {
        $catalog = $this->catalog($catalogType);
        $nameField = $catalog['name_field'];
        $table = (new $catalog['model'])->getTable();
        $primaryKey = (new $catalog['model'])->getKeyName();
        $uniqueRule = Rule::unique($table, $nameField);
        if ($catalogType === 'sizes') {
            $uniqueRule->where(fn (QueryBuilder $query) => $query->where('size_type', $request->input('size_type')));
        }
        if ($record) {
            $uniqueRule->ignore($record->getKey(), $primaryKey);
        }

        $nameRules = [
            'required',
            'string',
            'max:'.($catalogType === 'sizes' ? 20 : 100),
            $uniqueRule,
        ];

        $rules = [
            $nameField => $nameRules,
        ];

        if ($catalogType === 'categories' || $catalogType === 'brands') {
            $rules['description'] = ['nullable', 'string'];
        } else {
            $rules['size_type'] = ['required', Rule::in(array_keys(self::SIZE_TYPES))];
        }

        return $request->validate($rules);
    }

    private function ensureUpdateIsSafe(string $catalogType, Model $record, array $validated): void
    {
        if ($catalogType === 'categories') {
            $category = new Category(['category_name' => $validated['category_name']]);
            $validTypes = $category->sizeTypes();
            $hasIncompatibleMappings = ProductSizeMapping::query()
                ->where('is_active', true)
                ->where('stock_quantity', '>', 0)
                ->whereHas('product', fn (Builder $query) => $query->where('category_id', $record->getKey()))
                ->whereHas('size', fn (Builder $query) => $query->whereNotIn('size_type', $validTypes))
                ->exists();

            if ($hasIncompatibleMappings) {
                throw ValidationException::withMessages([
                    'category_name' => 'Không thể đổi tên danh mục thành nhóm không tương thích với kích cỡ tồn kho hiện có.',
                ]);
            }
        }

        if ($catalogType === 'sizes' && $record instanceof ProductSize
            && $record->size_type !== $validated['size_type']
            && $this->hasDependents($catalogType, $record)) {
            throw ValidationException::withMessages([
                'size_type' => 'Không thể đổi nhóm kích cỡ đang được sản phẩm, giỏ hàng hoặc đơn hàng sử dụng.',
            ]);
        }

        if ($catalogType === 'sizes' && $record instanceof ProductSize
            && $record->size_name !== $validated['size_name']
            && OrderDetail::query()->where('size_id', $record->size_id)->exists()) {
            throw ValidationException::withMessages([
                'size_name' => 'Không thể đổi tên kích cỡ đã xuất hiện trong đơn hàng.',
            ]);
        }
    }

    private function hasDependents(string $catalogType, Model $record): bool
    {
        return match ($catalogType) {
            'categories' => Product::query()->where('category_id', $record->getKey())->exists(),
            'brands' => Product::query()->where('brand_id', $record->getKey())->exists(),
            'sizes' => ProductSizeMapping::query()
                ->where('size_id', $record->getKey())
                ->where('stock_quantity', '>', 0)
                ->exists()
                || CartItem::query()->where('size_id', $record->getKey())->exists()
                || OrderDetail::query()->where('size_id', $record->getKey())->exists(),
            default => false,
        };
    }
}
