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

                ['name' => 'Bảng điều khiển', 'slug'    => 'dashboard', 'icon'   => 'layout-dashboard', 'parent_id' => 1, 'link' => '/admin/dashboard', 'root_only'   => 1],
                ['name' => 'Quản lý người dùng', 'slug' => 'users', 'icon'       => 'user-check', 'parent_id'       => 1, 'link' => '/admin/users', 'root_only'       => 1],
                ['name' => 'Quản lý vai trò', 'slug'    => 'roles', 'icon'       => 'lock', 'parent_id'             => 1, 'link' => '/admin/roles', 'root_only'       => 1],
                ['name' => 'Quản lý danh mục', 'slug'   => 'categories', 'icon'  => 'folder', 'parent_id'           => 1, 'link' => '/admin/categories', 'root_only'  => 1],
                ['name' => 'Quản lý phân quyền', 'slug' => 'permissions', 'icon' => 'lock', 'parent_id'             => 1, 'link' => '/admin/permissions', 'root_only' => 1],
                ['name' => 'Quản lý biểu tượng', 'slug'      => 'icons', 'icon'       => 'award', 'parent_id'            => 1, 'link' => '/admin/icons', 'root_only'       => 1],
                
                // ----------------------------------------------------------------------------------
                // Danh mục người dùng --> Danh mục con
                ['name' => 'Quản lý Hướng dẫn', 'slug'    => 'admin-support', 'icon'      => 'info', 'parent_id'     => 2, 'link' => '/admin', 'root_only'             => 1],
                ['name' => 'Quản lý Kho học liệu', 'slug' => 'admin-books', 'icon'        => 'bookmark', 'parent_id' => 2, 'link' => '/admin/books', 'root_only'       => 1],
                ['name' => 'Quản lý Lịch thi đấu', 'slug' => 'admin-tournament', 'icon'   => 'calendar', 'parent_id' => 2, 'link' => '/admin/tournaments', 'root_only' => 1],
                ['name' => 'Quản lý Thông báo', 'slug'    => 'admin-announcement', 'icon' => 'bell', 'parent_id'     => 2, 'link' => '/admin/notifications', 'root_only' => 1],

                // ----------------------------------------------------------------------------------
                // Site
                ['name' => 'Trang chủ', 'slug'        => 'home', 'icon'               => 'home', 'parent_id'        => 2, 'link' => '/', 'root_only'              => 0],
                ['name' => 'Hướng dẫn', 'slug'        => 'site-support', 'icon'       => 'info-circle', 'parent_id' => 2, 'link' => '/support', 'root_only'       => 0],
                ['name' => 'Kho học liệu', 'slug'     => 'site-book', 'icon'          => 'briefcase', 'parent_id'   => 2, 'link' => '/services', 'root_only'      => 0],
                ['name' => 'Lịch thi đấu', 'slug'     => 'site-tournaments', 'icon'   => 'calendar', 'parent_id'    => 2, 'link' => '/tournaments', 'root_only'   => 0],
                ['name' => 'Thông báo', 'slug'        => 'site-notifications', 'icon' => 'calendar', 'parent_id'    => 2, 'link' => '/notifications', 'root_only' => 0],
                ['name' => 'Bài nộp và Excel', 'slug' => 'site-excel', 'icon'         => 'excel', 'parent_id'       => 2, 'link' => '/excel', 'root_only'         => 0],
                
            ];

            Category::insert($parent_categories);
            Category::insert($child_categories);
        } catch (\Exception $e) {
            // Log the error message
            \Log::error('Error seeding categories: '.$e->getMessage());
        }
    }
}
