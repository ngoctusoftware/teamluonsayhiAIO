<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_seeder_creates_all_categories_without_duplicates(): void
    {
        $this->seed(CategorySeeder::class);
        $this->seed(CategorySeeder::class);

        $this->assertDatabaseCount('categories', 44);
        $this->assertSame(44, DB::table('categories')->distinct()->count('name'));
        $this->assertSame(44, DB::table('categories')->distinct()->count('slug'));
        $this->assertDatabaseHas('categories', [
            'name' => 'Quản lý tài khoản',
            'slug' => 'users',
        ]);
    }

    public function test_category_seeder_updates_existing_category_when_only_the_slug_changed(): void
    {
        DB::table('categories')->insert([
            'id' => 6,
            'name' => 'QUẢN LÝ TÀI KHOẢN',
            'slug' => 'root',
            'icon' => 'home',
            'parent_id' => null,
            'link' => null,
            'root_only' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('categories')->insert([
            'name' => 'Quản lý tài khoản',
            'slug' => 'old-users',
            'icon' => 'user',
            'parent_id' => 6,
            'link' => '/old-users',
            'root_only' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->seed(CategorySeeder::class);

        $this->assertDatabaseHas('categories', [
            'name' => 'Quản lý tài khoản',
            'slug' => 'users',
            'icon' => 'user-check',
            'parent_id' => 6,
            'link' => '/admin/users',
        ]);
        $this->assertSame(44, Category::query()->count());
    }
}
