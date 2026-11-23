<?php

namespace Tests\Feature\Menu;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-06: admin mengelola kategori menu (type=product). Kategori
 * type=ingredient tidak boleh tersentuh dari route ini.
 */
class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminKasir(): User
    {
        return User::factory()->role(Role::AdminKasir)->create();
    }

    public function test_admin_can_create_category(): void
    {
        $admin = $this->adminKasir();

        $response = $this->actingAs($admin)->post(route('admin.menu-categories.store'), [
            'name' => 'Dessert',
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Dessert', 'type' => 'product']);
    }

    public function test_category_name_must_be_unique_within_product_type(): void
    {
        $admin = $this->adminKasir();
        Category::create(['name' => 'Minuman', 'type' => 'product']);

        $response = $this->actingAs($admin)->post(route('admin.menu-categories.store'), [
            'name' => 'Minuman',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_same_name_is_allowed_across_different_types(): void
    {
        $admin = $this->adminKasir();
        Category::create(['name' => 'Minuman', 'type' => 'ingredient']);

        $response = $this->actingAs($admin)->post(route('admin.menu-categories.store'), [
            'name' => 'Minuman',
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Minuman', 'type' => 'product']);
    }

    public function test_admin_can_update_category(): void
    {
        $admin = $this->adminKasir();
        $category = Category::create(['name' => 'Minuman', 'type' => 'product']);

        $response = $this->actingAs($admin)->put(route('admin.menu-categories.update', $category), [
            'name' => 'Minuman Dingin',
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertSame('Minuman Dingin', $category->fresh()->name);
    }

    public function test_admin_cannot_update_ingredient_category_via_menu_route(): void
    {
        $admin = $this->adminKasir();
        $category = Category::create(['name' => 'Bahan Minuman', 'type' => 'ingredient']);

        $response = $this->actingAs($admin)->put(route('admin.menu-categories.update', $category), [
            'name' => 'Diubah',
        ]);

        $response->assertNotFound();
        $this->assertSame('Bahan Minuman', $category->fresh()->name);
    }

    public function test_admin_can_delete_unused_category(): void
    {
        $admin = $this->adminKasir();
        $category = Category::create(['name' => 'Dessert', 'type' => 'product']);

        $response = $this->actingAs($admin)->delete(route('admin.menu-categories.destroy', $category));

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_category_still_used_by_product(): void
    {
        $admin = $this->adminKasir();
        $category = Category::create(['name' => 'Minuman', 'type' => 'product']);
        Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($admin)->delete(route('admin.menu-categories.destroy', $category));

        $response->assertRedirect(route('admin.menu.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_ingredient_category_via_menu_route(): void
    {
        $admin = $this->adminKasir();
        $category = Category::create(['name' => 'Bahan Minuman', 'type' => 'ingredient']);

        $response = $this->actingAs($admin)->delete(route('admin.menu-categories.destroy', $category));

        $response->assertNotFound();
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
