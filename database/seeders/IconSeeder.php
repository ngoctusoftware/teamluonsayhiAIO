<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $rawIcons = config('data.icons', []);

        $data = [];
        foreach ($rawIcons as $name => $svg) {
            // Bổ sung xmlns để trình duyệt nhận diện đúng khi dùng trong thẻ <img>

            $data[] = [
                'name' => $name,
                'img_url' => $svg,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        // Dùng upsert để tránh lỗi trùng khóa UNIQUE (name) khi chạy lại seeder
        DB::table('icons')->upsert(
            $data,
            ['name'],
            ['img_url', 'updated_at']
        );
    }
}
