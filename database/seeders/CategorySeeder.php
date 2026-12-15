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
            ['name' => 'Trang chủ', 'slug' => 'trang-chu', 'icon' => 'home'],
            ['name' => 'Cửa hàng', 'slug' => 'cua-hang', 'icon' => 'store'],
            ['name' => 'Tài liệu gốc', 'slug' => 'tai-lieu-goc', 'icon' => 'file-text'],
            ['name' => 'Tuyển sinh', 'slug' => 'tuyen-sinh', 'icon' => 'user-plus'],
            ['name' => 'Học tập', 'slug' => 'hoc-tap', 'icon' => 'book-open'],
            ['name' => 'Thư viện học liệu', 'slug' => 'thu-vien-hoc-lieu', 'icon' => 'library'],
            ['name' => 'Lịch', 'slug' => 'lich', 'icon' => 'calendar'],
            ['name' => 'Thông báo', 'slug' => 'thong-bao', 'icon' => 'bell'],
            ['name' => 'Cá nhân', 'slug' => 'ca-nhan', 'icon' => 'user'],
            ['name' => 'Lịch học', 'slug' => 'lich-hoc', 'icon' => 'calendar-days'],
            ['name' => 'Quản trị', 'slug' => 'quan-tri', 'icon' => 'settings'],
            ['name' => 'Quản lý người dùng', 'slug' => 'quan-ly-nguoi-dung', 'icon' => 'user'],
            ['name' => 'Quản lý vai trò', 'slug' => 'quan-ly-vai-tro', 'icon' => 'user-plus'],
            ['name' => 'Quản lý danh mục', 'slug' => 'quan-ly-danh-muc', 'icon' => 'library'],
            ['name' => 'Quản lý phân quyền', 'slug' => 'quan-ly-phan-quyen', 'icon' => 'settings'],
            ['name' => 'Phong trào', 'slug' => 'phong-trao', 'icon' => 'trophy'],
            ['name' => 'Đánh giá site', 'slug' => 'danh-gia-site', 'icon' => 'star'],
            ['name' => 'Buổi được phân công', 'slug' => 'buoi-duoc-phan-cong', 'icon' => 'clipboard-check'],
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
