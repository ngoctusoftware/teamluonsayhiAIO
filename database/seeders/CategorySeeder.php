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
        $parent_categories = [
            ['id' => 1, 'name' => 'Danh mục hệ thống', 'slug' => 'root', 'icon'    => 'home', 'root_only'   => 1, 'link' => null],
            ['id' => 2, 'name' => 'Danh mục học tập', 'slug'  => 'guests', 'icon'  => 'groups', 'root_only' => 1, 'link' => null],
            ['id' => 3, 'name' => 'Quay lại website', 'slug'  => 'website', 'icon' => 'globe', 'root_only'  => 1, 'link' => '/'],
            //Site
            ['id' => 4, 'name' => 'TỔNG QUAN',          'slug' => 'general',    'icon'      => 'layout-dashboard',  'root_only' => 0, 'link' => null ],
            ['id' => 5, 'name' => 'QUẢN LÝ THÀNH VIÊN', 'slug' => 'users',      'icon'      => 'user-check',        'root_only' => 0, 'link' => null ],
            ['id' => 6, 'name' => 'KHO SÁCH',           'slug' => 'site-books', 'icon'      => 'globe',             'root_only' => 0, 'link' => null ],
            ['id' => 7, 'name' => 'ĐÀO TẠO',            'slug' => 'edu',        'icon'      => 'globe',             'root_only' => 0, 'link' => null ],
            ['id' => 8, 'name' => 'HỆ THỐNG',           'slug' => 'website',    'icon'      => 'globe',             'root_only' => 0, 'link' => null ],
        ];

        $child_categories = [
            // ----------------------------------------------------------------------------------
            // Danh mục con
            // ----------------------------------------------------------------------------------
            // Danh mục quản trị --> Danh mục con

            ['name' => 'Bảng điều khiển', 'slug'    => 'dashboard', 'icon'   => 'layout-dashboard', 'parent_id' => 1, 'link' => '/admin/dashboard', 'root_only'   => 1],
            ['name' => 'Quản lý tài khoản', 'slug'  => 'users', 'icon'       => 'user-check', 'parent_id'       => 1, 'link' => '/admin/users', 'root_only'       => 1],
            ['name' => 'Quản lý vai trò', 'slug'    => 'roles', 'icon'       => 'check-circle', 'parent_id'     => 1, 'link' => '/admin/roles', 'root_only'       => 1],
            ['name' => 'Quản lý danh mục', 'slug'   => 'categories', 'icon'  => 'folder', 'parent_id'           => 1, 'link' => '/admin/categories', 'root_only'  => 1],
            ['name' => 'Quản lý phân quyền', 'slug' => 'permissions', 'icon' => 'user-cog', 'parent_id'         => 1, 'link' => '/admin/permissions', 'root_only' => 1],
            ['name' => 'Quản lý biểu tượng', 'slug' => 'icons', 'icon'       => 'award', 'parent_id'            => 1, 'link' => '/admin/icons', 'root_only'       => 1],

            // ----------------------------------------------------------------------------------
            // Danh mục người dùng --> Danh mục con
            ['name' => 'Quản lý Hướng dẫn', 'slug'        => 'admin-support', 'icon'      => 'info', 'parent_id'          => 2, 'link' => '/admin/supports', 'root_only'      => 1],
            ['name' => 'Quản lý Kho học liệu', 'slug'     => 'admin-books', 'icon'        => 'bookmark', 'parent_id'      => 2, 'link' => '/admin/books', 'root_only'         => 1],
            ['name' => 'Quản lý Units', 'slug'            => 'admin-book-units', 'icon'   => 'pen-tool', 'parent_id'      => 2, 'link' => '/admin/units', 'root_only'         => 1],
            ['name' => 'Quản lý Lịch thi đấu', 'slug'     => 'admin-tournament', 'icon'   => 'calendars', 'parent_id'     => 2, 'link' => '/admin/tournaments', 'root_only'   => 1],
            ['name' => 'Quản lý Thông báo', 'slug'        => 'admin-announcement', 'icon' => 'notifications', 'parent_id' => 2, 'link' => '/admin/notifications', 'root_only' => 1],
            ['name' => 'Quản lý Bài nộp và Excel', 'slug' => 'admin-excel', 'icon'        => 'file-plus', 'parent_id'     => 2, 'link' => '/admin/excel', 'root_only' => 1],
            // ----------------------------------------------------------------------------------
            // Site - Hiên thị danh mục cho người dùng
            ['name' => 'Trang chủ', 'slug'        => 'home', 'icon'               => 'home', 'parent_id'          => 2, 'link' => '/', 'root_only'              => 0],
            ['name' => 'Hướng dẫn', 'slug'        => 'site-support', 'icon'       => 'info', 'parent_id'          => 2, 'link' => '/supports', 'root_only'      => 0],
            ['name' => 'Kho học liệu', 'slug'     => 'site-book', 'icon'          => 'briefcase', 'parent_id'     => 2, 'link' => '/books', 'root_only'         => 0],            
            ['name' => 'Lịch thi đấu', 'slug'     => 'site-tournaments', 'icon'   => 'calendars', 'parent_id'     => 2, 'link' => '/tournaments', 'root_only'   => 0],
            ['name' => 'Thông báo', 'slug'        => 'site-notifications', 'icon' => 'notifications', 'parent_id' => 2, 'link' => '/notifications', 'root_only' => 0],
            ['name' => 'Bài nộp và Excel', 'slug' => 'site-excel', 'icon'         => 'file-plus', 'parent_id'     => 2, 'link' => '/excel', 'root_only'         => 0],
            ['name' => 'Quản trị', 'slug'         => 'site-admin', 'icon'         => 'user-cog', 'parent_id'      => 2, 'link' => '/admin', 'root_only' => 0],

        ];

        Category::insert($parent_categories);
        Category::insert($child_categories);
    }
}
