<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SidebarCategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_shows_categories_assigned_to_the_authenticated_users_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);

        $this->actingAs($guest)
            ->get(route('preface'))
            ->assertOk()
            ->assertSee('<span class="sidebar-label">Tuyển sinh</span>', false)
            ->assertSee('<span class="sidebar-label">Trang chủ</span>', false)
            ->assertDontSee('<span class="sidebar-label">Học tập</span>', false)
            ->assertDontSee('<span class="sidebar-label">Quản trị</span>', false)
            ->assertSee('href="'.route('categories.show', 'admissions').'"', false)
            ->assertDontSee('is-disabled', false);

        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->get(route('preface'))
            ->assertOk()
            ->assertSee('<span class="sidebar-label">Quản trị</span>', false)
            ->assertSee('<span class="sidebar-label">Trang chủ</span>', false)
            ->assertDontSee('<span class="sidebar-label">Tuyển sinh</span>', false);
    }

    public function test_root_only_categories_are_hidden_and_forbidden_for_non_root_roles(): void
    {
        $this->seed(DatabaseSeeder::class);
        $rootRole = Role::query()->where('slug', 'root')->firstOrFail();
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();
        $category = Category::query()->create([
            'name' => 'Khu vực Root',
            'slug' => 'khu-vuc-root',
            'root_only' => true,
        ]);
        $rootRole->categories()->attach($category);
        $adminRole->categories()->attach($category);
        $root = User::factory()->create(['role_id' => $rootRole->id]);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->get(route('preface'))
            ->assertOk()
            ->assertSee('Danh mục cho Người dùng')
            ->assertDontSee('Danh mục cho Root')
            ->assertDontSee('Khu vực Root');

        $this->actingAs($admin)
            ->get(route('categories.show', $category))
            ->assertForbidden();

        $this->actingAs($root)
            ->get(route('categories.show', $category))
            ->assertOk()
            ->assertSee('Danh mục cho Root')
            ->assertDontSee('Danh mục cho Người dùng');

        $this->actingAs($admin)
            ->postJson(route('categories.reorder'), ['category_ids' => [$category->id]])
            ->assertUnprocessable();
    }

    public function test_sidebar_filters_categories_by_the_current_route_prefix(): void
    {
        $this->seed(DatabaseSeeder::class);
        Route::get('/test-home', fn () => view('layouts.layout'))->name('preface');
        Route::get('/test-public', fn () => view('layouts.layout'))->name('test.public');

        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();
        $normalCategory = Category::query()->create([
            'name' => 'Danh mục thường',
            'slug' => 'danh-muc-thuong',
            'root_only' => false,
            'link' => '/test-public',
        ]);
        $rootCategory = Category::query()->create([
            'name' => 'Danh mục quản trị',
            'slug' => 'danh-muc-quan-tri',
            'root_only' => true,
            'link' => '/admin/dashboard',
        ]);
        $adminRole->categories()->attach([$normalCategory->id, $rootCategory->id]);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Danh mục quản trị')
            ->assertDontSee('Danh mục thường');

        $this->actingAs($admin)
            ->get('/test-public')
            ->assertOk()
            ->assertSee('Danh mục thường')
            ->assertDontSee('Danh mục quản trị');
    }

    public function test_placeholder_category_page_requires_a_role_assignment(): void
    {
        $this->seed(DatabaseSeeder::class);

        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);

        $this->actingAs($guest)
            ->get(route('categories.show', 'admissions'))
            ->assertOk()
            ->assertSee('Tuyển sinh')
            ->assertSee('Nội dung danh mục này đang được cập nhật.');

        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->get(route('categories.show', 'admissions'))
            ->assertForbidden();
    }

    public function test_authenticated_user_can_reorder_categories_in_their_sidebar(): void
    {
        $this->seed(DatabaseSeeder::class);

        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);
        $categoryIds = $guest->role->categories()
            ->orderBy('categories.position')
            ->orderBy('categories.id')
            ->pluck('categories.id')
            ->map(fn ($id): int => (int) $id)
            ->reverse()
            ->values()
            ->all();

        $this->actingAs($guest)
            ->postJson(route('categories.reorder'), ['category_ids' => $categoryIds])
            ->assertOk()
            ->assertJson(['status' => 'ok']);

        foreach ($categoryIds as $index => $categoryId) {
            $this->assertSame(
                $index + 1,
                Category::query()->findOrFail($categoryId)->position,
            );
        }
    }

    public function test_reorder_rejects_a_category_outside_the_users_sidebar(): void
    {
        $this->seed(DatabaseSeeder::class);

        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);
        $outsideCategoryId = Category::query()
            ->where('slug', 'quan-tri')
            ->value('id');

        $this->actingAs($guest)
            ->postJson(route('categories.reorder'), [
                'category_ids' => [$outsideCategoryId],
            ])
            ->assertUnprocessable();
    }

    public function test_reorder_requires_authentication(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson(route('categories.reorder'), ['category_ids' => [1]])
            ->assertUnauthorized();
    }
}
