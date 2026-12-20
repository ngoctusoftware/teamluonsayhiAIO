<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $timestamp = now();
        $categories = [
            // Danh mục cha
            // ----------------------------------------------------------------------------------
            ['id' => 1, 'name' => 'Danh mục quản trị', 'slug' => 'root', 'icon' => 'home'],
            ['id' => 2, 'name' => 'Danh mục người dùng', 'slug' => 'guests', 'icon' => 'groups'],
            // ----------------------------------------------------------------------------------
            // Danh mục con
            // ----------------------------------------------------------------------------------
            // Danh mục quản trị --> Danh mục con

            ['name' => 'Bảng điều khiên', 'slug' => 'dashboard', 'icon' => 'dashboard','parent_id' => 1, 'link' => '/admin/dashboard'],
            ['name' => 'Quản lý người dùng', 'slug' => 'users', 'icon' => 'users','parent_id' => 1, 'link' => '/admin/users'],
            ['name' => 'Quản lý vai trò', 'slug' => 'roles', 'icon' => 'shield','parent_id' => 1, 'link' => '/admin/roles'],
            ['name' => 'Quản lý danh mục', 'slug' => 'categories', 'icon' => 'folder','parent_id' => 1, 'link' => '/admin/categories'],
            ['name' => 'Quản lý phân quyền', 'slug' => 'permissions', 'icon' => 'lock','parent_id' => 1, 'link' => '/admin/permissions'],

            // ----------------------------------------------------------------------------------
            // Danh mục người dùng --> Danh mục con

            // ['name' => 'Trang chủ', 'slug' => 'trang-chu', 'icon' => 'home', 'parent_id' => 2],
            // ['name' => 'Cửa hàng', 'slug' => 'cua-hang', 'icon' => 'store', 'parent_id' => 2],
            // ['name' => 'Tài liệu gốc', 'slug' => 'tai-lieu-goc', 'icon' => 'file-text', 'parent_id' => 2],
            // ['name' => 'Tuyển sinh', 'slug' => 'tuyen-sinh', 'icon' => 'user-plus', 'parent_id' => 2],
            // ['name' => 'Học tập', 'slug' => 'hoc-tap', 'icon' => 'book-open', 'parent_id' => 2],
            // ['name' => 'Thư viện học liệu', 'slug' => 'thu-vien-hoc-lieu', 'icon' => 'library', 'parent_id' => 2],
            // ['name' => 'Lịch', 'slug' => 'lich', 'icon' => 'calendar', 'parent_id' => 2],
            // ['name' => 'Thông báo', 'slug' => 'thong-bao', 'icon' => 'bell', 'parent_id' => 2],
            // ['name' => 'Cá nhân', 'slug' => 'ca-nhan', 'icon' => 'user', 'parent_id' => 2],
            // ['name' => 'Lịch học', 'slug' => 'lich-hoc', 'icon' => 'calendar-days', 'parent_id' => 2],
            // ['name' => 'Quản trị', 'slug' => 'quan-tri', 'icon' => 'settings', 'parent_id' => 2],          
            // ['name' => 'Phong trào', 'slug' => 'phong-trao', 'icon' => 'trophy', 'parent_id' => 2],
            // ['name' => 'Học bổng', 'slug' => 'hoc-bong', 'icon' => 'graduation-cap', 'parent_id' => 2],
            // ['name' => 'Đánh giá', 'slug' => 'danh-gia', 'icon' => 'star', 'parent_id' => 2],
            // ['name' => 'Hỗ trợ', 'slug' => 'ho-tro', 'icon' => 'life-ring', 'parent_id' => 2],
            // ['name' => 'Đánh giá site', 'slug' => 'danh-gia-site', 'icon' => 'star', 'parent_id' => 2],
            // ['name' => 'Buổi được phân công', 'slug' => 'buoi-duoc-phan-cong', 'icon' => 'clipboard-check', 'parent_id'=> 2],


        ];

        $categories = array_map(
            fn (array $category, int $index): array => $category + [
                'position' => $index + 1,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            $categories,
            array_keys($categories),
        );

        DB::table('categories')->upsert($categories, ['slug'], ['name', 'icon', 'position', 'updated_at']);
    }
}
