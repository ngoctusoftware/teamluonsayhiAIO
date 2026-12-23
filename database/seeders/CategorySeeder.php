<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $parent_categories = [
                ['id' => 1, 'name' => 'Danh mục hệ thống', 'slug' => 'root', 'icon' => 'home', 'root_only' => 1],
                ['id' => 2, 'name' => 'Danh mục người dùng', 'slug' => 'guests', 'icon' => 'groups', 'root_only' => 1],
            ];

            $child_categories = [
                // ----------------------------------------------------------------------------------
                // Danh mục con
                // ----------------------------------------------------------------------------------
                // Danh mục quản trị --> Danh mục con

                ['name' => 'Bảng điều khiển', 'slug' => 'dashboard', 'icon' => 'layout-dashboard', 'parent_id' => 1, 'link' => '/admin/dashboard', 'root_only' => 1],
                ['name' => 'Quản lý người dùng', 'slug' => 'users', 'icon' => 'user-check', 'parent_id' => 1, 'link' => '/admin/users', 'root_only' => 1],
                ['name' => 'Quản lý vai trò', 'slug' => 'roles', 'icon' => 'lock', 'parent_id' => 1, 'link' => '/admin/roles', 'root_only' => 1],
                ['name' => 'Quản lý danh mục', 'slug' => 'categories', 'icon' => 'folder', 'parent_id' => 1, 'link' => '/admin/categories', 'root_only' => 1],
                ['name' => 'Quản lý phân quyền', 'slug' => 'permissions', 'icon' => 'lock', 'parent_id' => 1, 'link' => '/admin/permissions', 'root_only' => 1],
                ['name' => 'Quản lý icon', 'slug' => 'icons', 'icon' => 'award', 'parent_id' => 1, 'link' => '/admin/icons', 'root_only' => 1],
                // ----------------------------------------------------------------------------------
                // Danh mục người dùng --> Danh mục con

            ];

            Category::insert($parent_categories);
            Category::insert($child_categories);
        } catch (\Exception $e) {
            // Log the error message
            \Log::error('Error seeding categories: '.$e->getMessage());
        }
    }
}
