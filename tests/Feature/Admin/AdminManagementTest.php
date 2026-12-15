<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_user_is_forbidden(): void
    {
        $this->seed(RoleSeeder::class);
        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);

        $this->actingAs($guest)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_is_admin_flag_grants_admin_access_without_admin_role(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'parent')->value('id'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_admin_dashboard_renders_management_sections(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Quản lý người dùng')
            ->assertSee('Quản lý vai trò')
            ->assertSee('Quản lý danh mục')
            ->assertSee('Quản lý phân quyền');
    }

    public function test_admin_can_create_user_and_assign_role(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $studentRole = Role::query()->where('slug', 'student')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Nguyen Van A',
                'email' => 'nguyenvana@example.com',
                'password' => 'matkhau123',
                'role_id' => $studentRole->id,
                'is_admin' => '0',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Nguyen Van A',
            'email' => 'nguyenvana@example.com',
            'role_id' => $studentRole->id,
            'is_admin' => 0,
        ]);
    }

    public function test_admin_can_create_role_and_category(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Giám khảo',
                'slug' => 'giam-khao',
            ])
            ->assertRedirect(route('admin.roles.index'));

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Kết quả thi',
                'slug' => 'ket-qua-thi',
                'icon' => 'trophy',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('roles', ['name' => 'Giám khảo', 'slug' => 'giam-khao']);
        $this->assertDatabaseHas('categories', ['name' => 'Kết quả thi', 'slug' => 'ket-qua-thi', 'icon' => 'trophy']);
    }

    public function test_admin_can_sync_role_category_permissions(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $studentRole = Role::query()->where('slug', 'student')->firstOrFail();
        $category = Category::query()->create([
            'name' => 'Bài thi',
            'slug' => 'bai-thi',
            'icon' => 'clipboard-check',
            'position' => 1,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.permissions.update', $studentRole), [
                'category_ids' => [$category->id],
            ])
            ->assertRedirect(route('admin.permissions.index'));

        $this->assertTrue($studentRole->categories()->whereKey($category->id)->exists());
    }
}
