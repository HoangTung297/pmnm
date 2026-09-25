<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'customerCount' => User::where('role', '!=', 'admin')->count(),
            'lowStockCount' => Product::where('stock', '<=', 5)->count(),
            'latestProducts' => Product::latest('id')->limit(5)->get(),
        ]);
    }
}