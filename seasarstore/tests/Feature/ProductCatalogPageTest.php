<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_navigation_opens_a_dedicated_catalog_with_all_active_products_paginated(): void
    {
        $category = Category::create(['category_name' => 'Áo đấu']);
        $brand = Brand::create(['brand_name' => 'SEASAR']);

        foreach (range(1, 13) as $number) {
            Product::create([
                'product_name' => 'Sản phẩm kiểm thử '.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'category_id' => $category->category_id,
                'brand_id' => $brand->brand_id,
                'unit' => 'Cái',
                'selling_price' => 500000,
                'discount' => 0,
                'status' => 'Active',
            ]);
        }
        Product::create([
            'product_name' => 'Sản phẩm đã ngừng bán',
            'category_id' => $category->category_id,
            'brand_id' => $brand->brand_id,
            'unit' => 'Cái',
            'selling_price' => 500000,
            'discount' => 0,
            'status' => 'Inactive',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('products.index').'"', false);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Tất cả')
            ->assertSee('13 sản phẩm phù hợp')
            ->assertSee('Sản phẩm kiểm thử 13')
            ->assertSee('Sản phẩm kiểm thử 02')
            ->assertDontSee('Sản phẩm kiểm thử 01')
            ->assertDontSee('Sản phẩm đã ngừng bán')
            ->assertSee('products?page=2#shop', false);

        $this->get(route('products.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Sản phẩm kiểm thử 01');
    }

    public function test_product_detail_route_remains_available_alongside_catalog_route(): void
    {
        $category = Category::create(['category_name' => 'Áo đấu']);
        $brand = Brand::create(['brand_name' => 'SEASAR']);
        $product = Product::create([
            'product_name' => 'Áo đấu kiểm thử',
            'category_id' => $category->category_id,
            'brand_id' => $brand->brand_id,
            'unit' => 'Cái',
            'selling_price' => 500000,
            'discount' => 0,
            'status' => 'Active',
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Áo đấu kiểm thử');
    }
}
