<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::get('/seasarstore', [ProductController::class, 'index'])->name('seasarstore');

Route::middleware('guest')->group(function (): void {
	Route::get('/login', [AuthController::class, 'create'])->name('login');
	Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
	->middleware('auth')
	->name('logout');

Route::middleware(['auth', 'admin'])
	->prefix('admin')
	->name('admin.')
	->group(function (): void {
		Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
		Route::resource('products', AdminProductController::class)->except(['show']);
		Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
	});

