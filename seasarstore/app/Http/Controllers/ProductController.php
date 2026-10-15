<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $selectedCategory = request('category');

        $productQuery = Product::query()
            ->with(['category', 'brand', 'mainImage', 'sizeMappings.size'])
            ->when($selectedCategory, function ($query, $selectedCategory) {
                $query->where('category_id', (int) $selectedCategory);
            })
            ->latest('product_id');

        $products = $productQuery
            ->paginate(8)
            ->withQueryString()
            ->fragment('shop');

        $categories = Category::query()
            ->select(['category_id', 'category_name'])
            ->orderBy('category_name')
            ->get();

        return view('welcome', compact('products', 'categories', 'selectedCategory'));
    }
}
