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
            ['name' => 'Trang chủ', 'slug' => 'trang-chu'],
            ['name' => 'Cửa hàng', 'slug' => 'cua-hang'],
            ['name' => 'Tài liệu gốc', 'slug' => 'tai-lieu-goc'],
            ['name' => 'Tuyển sinh', 'slug' => 'tuyen-sinh'],
            ['name' => 'Học tập', 'slug' => 'hoc-tap'],
            ['name' => 'Thư viện học liệu', 'slug' => 'thu-vien-hoc-lieu'],
            ['name' => 'Lịch', 'slug' => 'lich'],
            ['name' => 'Thông báo', 'slug' => 'thong-bao'],
            ['name' => 'Cá nhân', 'slug' => 'ca-nhan'],
            ['name' => 'Lịch học', 'slug' => 'lich-hoc'],
            ['name' => 'Quản trị', 'slug' => 'quan-tri'],
            ['name' => 'Phong trào', 'slug' => 'phong-trao'],
            ['name' => 'Đánh giá site', 'slug' => 'danh-gia-site'],
            ['name' => 'Buổi được phân công', 'slug' => 'buoi-duoc-phan-cong'],
        ];

        $categories = array_map(
            fn (array $category): array => $category + [
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            $categories,
        );

        DB::table('categories')->upsert($categories, ['slug'], ['name', 'updated_at']);
    }
}
