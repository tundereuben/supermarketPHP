<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_max_price_filter_limits_products_and_keeps_category_and_search_filters(): void
    {
        $category = Category::create([
            'name' => 'Pantry',
            'slug' => 'pantry',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Budget Oats',
            'slug' => 'budget-oats',
            'price' => 1000,
            'unit' => '500g',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Premium Oats',
            'slug' => 'premium-oats',
            'price' => 5000,
            'unit' => '1kg',
        ]);

        $this->get(route('products.index', [
            'category' => 'pantry',
            'search' => 'Oats',
            'max_price' => 2000,
        ]))
            ->assertOk()
            ->assertSee('Budget Oats')
            ->assertDontSee('Premium Oats')
            ->assertSee('max="1000000"', false)
            ->assertSee('value="pantry"', false)
            ->assertSee('value="Oats"', false);
    }

    public function test_price_filter_bound_does_not_hide_more_expensive_products_by_default(): void
    {
        $category = Category::create(['name' => 'Pantry', 'slug' => 'pantry']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Luxury Product',
            'slug' => 'luxury-product',
            'price' => 1000001,
            'unit' => 'item',
        ]);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Luxury Product')
            ->assertSee('max="1000000"', false)
            ->assertSee('Any price');

        $this->get(route('products.index', ['max_price' => 1000000]))
            ->assertOk()
            ->assertDontSee('Luxury Product')
            ->assertSee('Up to ₦1,000,000');
    }
}
