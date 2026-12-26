<?php

namespace Database\Seeders;

use App\Models\Support;
use Illuminate\Database\Seeder;

class SupportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $guides = [
            ['title' => 'Tổng quan website Team Lượn', 'image_path' => 'img/supports/001.jpg', 'position' => 1],
            ['title' => 'Đăng nhập và nộp bài', 'image_path' => 'img/supports/002.jpg', 'position' => 2],
            ['title' => 'Kho học liệu, Mindmap và luyện tập', 'image_path' => 'img/supports/003.jpg', 'position' => 3],
            ['title' => 'Tiến độ, thông báo và quy chế 7–10–15', 'image_path' => 'img/supports/004.jpg', 'position' => 4],
            ['title' => 'Lịch đấu và chuẩn bị tranh biện', 'image_path' => 'img/supports/005.jpg', 'position' => 5],
            ['title' => 'Bảo mật tài khoản, học liệu và xử lý lỗi', 'image_path' => 'img/supports/006.jpg', 'position' => 6],
        ];

        if (Support::query()->exists()) {
            return;
        }

        foreach ($guides as $guide) {
            Support::query()->create($guide);
        }
    }
}
