<?php

namespace Tests\Feature\Menu;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_export_menu_as_excel(): void
    {
        $owner = User::factory()->role(Role::Owner)->create();
        $category = Category::create(['name' => 'Minuman', 'type' => 'product']);
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($owner)->get(route('owner.menu.export.excel'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_non_owner_role_is_forbidden_from_exporting_menu(): void
    {
        $user = User::factory()->role(Role::StaffGudang)->create();

        $this->actingAs($user)->get(route('owner.menu.export.excel'))->assertForbidden();
    }
}
