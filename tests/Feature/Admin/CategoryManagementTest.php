<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_edit_categories(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Fresh Produce',
                'slug' => 'fresh-produce',
                'icon' => 'fa-carrot',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $createResponse = $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Category created successfully!');
        $this->assertSame(1, substr_count($createResponse->getContent(), 'Category created successfully!'));

        $category = Category::where('slug', 'fresh-produce')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Fruit and Vegetables',
                'slug' => 'fruit-and-vegetables',
                'icon' => 'fa-leaf',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $updateResponse = $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Category updated successfully!');
        $this->assertSame(1, substr_count($updateResponse->getContent(), 'Category updated successfully!'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Fruit and Vegetables',
            'slug' => 'fruit-and-vegetables',
            'icon' => 'fa-leaf',
        ]);
    }

    public function test_category_management_is_not_available_to_customers(): void
    {
        $customer = User::create([
            'name' => 'Customer',
            'email' => 'customer@example.test',
            'password' => 'password',
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }

    public function test_admin_can_delete_an_empty_category(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create([
            'name' => 'Seasonal',
            'slug' => 'seasonal',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Category deleted successfully!');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_deleting_a_category_moves_its_products_to_another_category(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create([
            'name' => 'Old Category',
            'slug' => 'old-category',
        ]);
        $replacementCategory = Category::create([
            'name' => 'New Category',
            'slug' => 'new-category',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Existing Product',
            'slug' => 'existing-product',
            'price' => 100,
            'unit' => 'each',
            'stock' => 5,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category), [
                'replacement_category_id' => $replacementCategory->id,
            ])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success', 'Category deleted successfully!');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $replacementCategory->id,
        ]);
    }

    public function test_category_with_products_cannot_be_deleted_without_a_replacement(): void
    {
        $admin = $this->createAdmin();
        $category = Category::create([
            'name' => 'In Use',
            'slug' => 'in-use',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Protected Product',
            'slug' => 'protected-product',
            'price' => 100,
            'unit' => 'each',
            'stock' => 5,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $category->id,
        ]);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => uniqid('admin', true) . '@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }
}
