<?php

namespace Tests\Feature\Menu;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-06: Owner/Manager mengelola kategori menu (type=product). Kategori
 * type=ingredient tidak boleh tersentuh dari route ini.
 */
class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->role(Role::Owner)->create();
    }

    public function test_owner_can_create_category(): void
    {
        $owner = $this->owner();

        $response = $this->actingAs($owner)->post(route('owner.menu-categories.store'), [
            'name' => 'Dessert',
        ]);

        $response->assertRedirect(route('owner.menu.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Dessert', 'type' => 'product']);
    }

    public function test_category_name_must_be_unique_within_product_type(): void
    {
        $owner = $this->owner();
        Category::create(['name' => 'Minuman', 'type' => 'product']);

        $response = $this->actingAs($owner)->post(route('owner.menu-categories.store'), [
            'name' => 'Minuman',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_same_name_is_allowed_across_different_types(): void
    {
        $owner = $this->owner();
        Category::create(['name' => 'Minuman', 'type' => 'ingredient']);

        $response = $this->actingAs($owner)->post(route('owner.menu-categories.store'), [
            'name' => 'Minuman',
        ]);

        $response->assertRedirect(route('owner.menu.index'));
        $this->assertDatabaseHas('categories', ['name' => 'Minuman', 'type' => 'product']);
    }

    public function test_owner_can_update_category(): void
    {
        $owner = $this->owner();
        $category = Category::create(['name' => 'Minuman', 'type' => 'product']);

        $response = $this->actingAs($owner)->put(route('owner.menu-categories.update', $category), [
            'name' => 'Minuman Dingin',
        ]);

        $response->assertRedirect(route('owner.menu.index'));
        $this->assertSame('Minuman Dingin', $category->fresh()->name);
    }

    public function test_owner_cannot_update_ingredient_category_via_menu_route(): void
    {
        $owner = $this->owner();
        $category = Category::create(['name' => 'Bahan Minuman', 'type' => 'ingredient']);

        $response = $this->actingAs($owner)->put(route('owner.menu-categories.update', $category), [
            'name' => 'Diubah',
        ]);

        $response->assertNotFound();
        $this->assertSame('Bahan Minuman', $category->fresh()->name);
    }

    public function test_owner_can_delete_unused_category(): void
    {
        $owner = $this->owner();
        $category = Category::create(['name' => 'Dessert', 'type' => 'product']);

        $response = $this->actingAs($owner)->delete(route('owner.menu-categories.destroy', $category));

        $response->assertRedirect(route('owner.menu.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_owner_cannot_delete_category_still_used_by_product(): void
    {
        $owner = $this->owner();
        $category = Category::create(['name' => 'Minuman', 'type' => 'product']);
        Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($owner)->delete(route('owner.menu-categories.destroy', $category));

        $response->assertRedirect(route('owner.menu.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_owner_cannot_delete_ingredient_category_via_menu_route(): void
    {
        $owner = $this->owner();
        $category = Category::create(['name' => 'Bahan Minuman', 'type' => 'ingredient']);

        $response = $this->actingAs($owner)->delete(route('owner.menu-categories.destroy', $category));

        $response->assertNotFound();
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
