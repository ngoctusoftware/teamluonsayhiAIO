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
                ['id' => 1, 'name' => 'Danh mục quản trị', 'slug' => 'root', 'icon' => 'home'],
                ['id' => 2, 'name' => 'Danh mục người dùng', 'slug' => 'guests', 'icon' => 'groups'],
            ];

            $child_categories = [
                // ----------------------------------------------------------------------------------
                // Danh mục con
                // ----------------------------------------------------------------------------------
                // Danh mục quản trị --> Danh mục con

                ['name' => 'Bảng điều khiển', 'slug' => 'dashboard', 'icon' => 'dashboard', 'parent_id' => 1, 'link' => '/admin/dashboard'],
                ['name' => 'Quản lý người dùng', 'slug' => 'users', 'icon' => 'users', 'parent_id' => 1, 'link' => '/admin/users'],
                ['name' => 'Quản lý vai trò', 'slug' => 'roles', 'icon' => 'shield', 'parent_id' => 1, 'link' => '/admin/roles'],
                ['name' => 'Quản lý danh mục', 'slug' => 'categories', 'icon' => 'folder', 'parent_id' => 1, 'link' => '/admin/categories'],
                ['name' => 'Quản lý phân quyền', 'slug' => 'permissions', 'icon' => 'lock', 'parent_id' => 1, 'link' => '/admin/permissions'],

                // ----------------------------------------------------------------------------------
                // Danh mục người dùng --> Danh mục con

                // ['name' => 'Trang chủ', 'slug' => 'home', 'icon' => 'home', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Cửa hàng', 'slug' => 'shop', 'icon' => 'store', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Tài liệu gốc', 'slug' => 'original-document', 'icon' => 'file-text', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Tuyển sinh', 'slug' => 'admissions', 'icon' => 'user-plus', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Học tập', 'slug' => 'hoc-tap', 'icon' => 'book-open', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Thư viện học liệu', 'slug' => 'thu-vien-hoc-lieu', 'icon' => 'library', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Lịch', 'slug' => 'lich', 'icon' => 'calendar', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Thông báo', 'slug' => 'thong-bao', 'icon' => 'bell', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Cá nhân', 'slug' => 'ca-nhan', 'icon' => 'user', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Lịch học', 'slug' => 'lich-hoc', 'icon' => 'calendar-days', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Quản trị', 'slug' => 'quan-tri', 'icon' => 'settings', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Phong trào', 'slug' => 'phong-trao', 'icon' => 'trophy', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Học bổng', 'slug' => 'hoc-bong', 'icon' => 'graduation-cap', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Đánh giá', 'slug' => 'danh-gia', 'icon' => 'star', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Hỗ trợ', 'slug' => 'ho-tro', 'icon' => 'life-ring', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Đánh giá site', 'slug' => 'danh-gia-site', 'icon' => 'star', 'parent_id' => 2, 'link' => null],
                // ['name' => 'Buổi được phân công', 'slug' => 'buoi-duoc-phan-cong', 'icon' => 'clipboard-check', 'parent_id' => 2, 'link' => null],
            ];

            Category::insert($parent_categories);
            Category::insert($child_categories);
        } catch (\Exception $e) {
            // Log the error message
            \Log::error('Error seeding categories: ' . $e->getMessage());            
        }
    }
}