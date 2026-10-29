<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ProductSizeMapping;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $orders = Order::query()
            ->with('customer')
            ->withCount('details')
            ->when($validated['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    if (ctype_digit($search)) {
                        $query->where('order_id', (int) $search);
                    }

                    $query->orWhere('receiver_name', 'like', "%{$search}%")
                        ->orWhere('receiver_phone', 'like', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                            $customerQuery->where('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($validated['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest('order_id')
            ->paginate(15)
            ->withQueryString();

        $statusLabels = Order::STATUSES;

        return view('admin.orders.index', compact('orders', 'statusLabels'));
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'details.product', 'details.size']);
        $statusLabels = Order::STATUSES;

        return view('admin.orders.show', compact('order', 'statusLabels'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'return_to_index' => ['sometimes', 'boolean'],
            'search' => ['nullable', 'string', 'max:100'],
            'filter_status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'status.required' => 'Vui lòng chọn trạng thái đơn hàng.',
            'status.in' => 'Trạng thái đơn hàng không hợp lệ.',
        ]);

        DB::transaction(function () use ($order, $validated, $request): void {
            $lockedOrder = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $newStatus = $validated['status'];

            if ($lockedOrder->status === 'Cancelled' && $newStatus !== 'Cancelled') {
                throw ValidationException::withMessages([
                    'status' => 'Đơn hàng đã hủy không thể chuyển sang trạng thái khác.',
                ]);
            }

            if ($newStatus === 'Cancelled' && $lockedOrder->status !== 'Cancelled') {
                foreach ($lockedOrder->details()->get() as $detail) {
                    ProductSizeMapping::query()
                        ->where('product_id', $detail->product_id)
                        ->where('size_id', $detail->size_id)
                        ->increment('stock_quantity', $detail->quantity);
                }
            }

            $statusChanged = $lockedOrder->status !== $newStatus;
            $lockedOrder->status = $newStatus;
            $lockedOrder->save();

            if ($statusChanged) {
                OrderStatusHistory::create([
                    'order_id' => $lockedOrder->order_id,
                    'status' => $newStatus,
                    'note' => $newStatus === 'Cancelled'
                        ? 'Đơn hàng đã bị hủy bởi quản trị viên.'
                        : 'Trạng thái đơn hàng được cập nhật bởi quản trị viên.',
                    'changed_by' => $request->user()->account_id,
                ]);
            }
        });

        if ($request->boolean('return_to_index')) {
            return to_route('admin.orders.index', array_filter([
                'search' => $validated['search'] ?? null,
                'status' => $validated['filter_status'] ?? null,
                'page' => $validated['page'] ?? null,
            ], fn ($value): bool => $value !== null && $value !== ''))
                ->with('success', 'Trạng thái đơn hàng đã được cập nhật.');
        }

        return to_route('admin.orders.show', $order)
            ->with('success', 'Trạng thái đơn hàng đã được cập nhật.');
    }
}
