<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
            ->assertDontSee('<span class="sidebar-label">Quản trị</span>', false);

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
}
