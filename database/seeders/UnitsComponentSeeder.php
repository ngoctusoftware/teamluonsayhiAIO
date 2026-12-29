<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitsComponentSeeder extends Seeder
{
    public function run(): void
    {
        $components = [
            [
                'title' => 'Từ vựng',
                'description' => 'Các từ và cụm từ trọng tâm của bài học.',
            ],
            [
                'title' => 'Đọc hiểu',
                'description' => 'Câu hỏi kiểm tra khả năng hiểu nội dung bài đọc.',
            ],
            [
                'title' => 'Xây dựng lập luận',
                'description' => 'Bài tập luyện phát triển luận điểm và luận cứ.',
            ],
        ];

        foreach ($components as $component) {
            $existingId = DB::table('units_components')
                ->where('title', $component['title'])
                ->value('id');
            $now = now();
            $data = [
                'description' => $component['description'],
                'status' => true,
                'updated_at' => $now,
                'deleted_at' => null,
                'deleted_by' => null,
            ];

            if ($existingId !== null) {
                DB::table('units_components')
                    ->where('id', $existingId)
                    ->update($data);

                continue;
            }

            DB::table('units_components')->insert([
                ...$component,
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
