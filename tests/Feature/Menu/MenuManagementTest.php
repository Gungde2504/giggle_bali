<?php

namespace Tests\Feature\Menu;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * FR-05, FR-07, FR-08: admin mengelola menu (produk). Tidak ada hard
 * delete, hanya toggle-active (lihat ALUR_PROSES §4).
 *
 * Catatan: test GET index/create (butuh view Blade) sengaja belum
 * ditulis di sini - view admin/menu/* baru dibuat di Tahap 5 Frontend.
 */
class MenuManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminKasir(): User
    {
        return User::factory()->role(Role::AdminKasir)->create();
    }

    private function productCategory(): Category
    {
        return Category::create(['name' => 'Minuman', 'type' => 'product']);
    }

    public function test_admin_can_create_menu(): void
    {
        $admin = $this->adminKasir();
        $category = $this->productCategory();

        $response = $this->actingAs($admin)->post(route('admin.menu.store'), [
            'name' => 'Matcha Latte',
            'category_id' => $category->id,
            'price' => 25000,
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Matcha Latte',
            'category_id' => $category->id,
            'is_active' => true,
        ]);
    }

    public function test_menu_category_must_be_product_type(): void
    {
        $admin = $this->adminKasir();
        $ingredientCategory = Category::create(['name' => 'Bahan Minuman', 'type' => 'ingredient']);

        $response = $this->actingAs($admin)->post(route('admin.menu.store'), [
            'name' => 'Produk Salah Kategori',
            'category_id' => $ingredientCategory->id,
            'price' => 10000,
        ]);

        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('products', ['name' => 'Produk Salah Kategori']);
    }

    public function test_menu_requires_name_category_and_price(): void
    {
        $admin = $this->adminKasir();

        $response = $this->actingAs($admin)->post(route('admin.menu.store'), []);

        $response->assertSessionHasErrors(['name', 'category_id', 'price']);
    }

    public function test_admin_can_update_menu(): void
    {
        $admin = $this->adminKasir();
        $category = $this->productCategory();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($admin)->put(route('admin.menu.update', $product), [
            'name' => 'Nama Baru',
            'category_id' => $category->id,
            'price' => 30000,
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertSame('Nama Baru', $product->fresh()->name);
    }

    public function test_admin_can_toggle_menu_active_status(): void
    {
        $admin = $this->adminKasir();
        $category = $this->productCategory();
        $product = Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);

        $response = $this->actingAs($admin)->patch(route('admin.menu.toggle-active', $product));

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertFalse($product->fresh()->is_active);

        $response = $this->actingAs($admin)->patch(route('admin.menu.toggle-active', $product));

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertTrue($product->fresh()->is_active);
    }

    #[DataProvider('nonAdminRoleProvider')]
    public function test_non_admin_role_is_forbidden_from_creating_menu(Role $role): void
    {
        $user = User::factory()->role($role)->create();
        $category = $this->productCategory();

        $response = $this->actingAs($user)->post(route('admin.menu.store'), [
            'name' => 'Percobaan',
            'category_id' => $category->id,
            'price' => 10000,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('products', ['name' => 'Percobaan']);
    }

    public static function nonAdminRoleProvider(): array
    {
        return [
            'owner' => [Role::Owner],
            'staff_produksi' => [Role::StaffProduksi],
            'staff_gudang' => [Role::StaffGudang],
        ];
    }
}
