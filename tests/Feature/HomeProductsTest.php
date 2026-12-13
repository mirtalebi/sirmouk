<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HomeProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_available_products_and_their_images(): void
    {
        $categoryId = DB::table('product_categories')->insertGetId([
            'name' => 'غذای اصلی',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Product::create([
            'name' => 'غذای موجود',
            'description' => 'توضیحات محصول',
            'price' => 125000,
            'image' => 'products/available.jpg',
            'is_available' => true,
            'category_id' => $categoryId,
            'tax' => 0,
        ]);
        Product::create([
            'name' => 'غذای ناموجود',
            'description' => 'این محصول نباید نمایش داده شود',
            'price' => 90000,
            'is_available' => false,
            'category_id' => $categoryId,
            'tax' => 0,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('غذای موجود')
            ->assertSee('/storage/products/available.jpg')
            ->assertDontSee('غذای ناموجود');
    }
}
