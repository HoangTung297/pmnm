<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $selectedCategory = request('category');

        $productQuery = Product::query()
            ->when($selectedCategory, function ($query, $selectedCategory) {
                $query->where('category', $selectedCategory);
            })
            ->latest('id');

        $products = $productQuery
            ->paginate(8)
            ->withQueryString()
            ->fragment('shop');

        $categories = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('welcome', compact('products', 'categories', 'selectedCategory'));
    }
}
