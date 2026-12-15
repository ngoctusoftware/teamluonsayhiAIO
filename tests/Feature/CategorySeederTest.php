<?php

namespace Tests\Feature;

use Database\Seeders\CategorySeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_seeder_creates_all_categories_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(CategorySeeder::class);

        $this->assertSame(
            [
                'Trang chủ',
                'Cửa hàng',
                'Tài liệu gốc',
                'Tuyển sinh',
                'Học tập',
                'Thư viện học liệu',
                'Lịch',
                'Thông báo',
                'Cá nhân',
                'Lịch học',
                'Quản trị',
                'Phong trào',
                'Đánh giá site',
                'Buổi được phân công',
            ],
            DB::table('categories')->orderBy('id')->pluck('name')->all(),
        );

        $this->assertSame(
            [
                'trang-chu' => 'home',
                'cua-hang' => 'store',
                'tai-lieu-goc' => 'file-text',
                'tuyen-sinh' => 'user-plus',
                'hoc-tap' => 'book-open',
                'thu-vien-hoc-lieu' => 'library',
                'lich' => 'calendar',
                'thong-bao' => 'bell',
                'ca-nhan' => 'user',
                'lich-hoc' => 'calendar-days',
                'quan-tri' => 'settings',
                'phong-trao' => 'trophy',
                'danh-gia-site' => 'star',
                'buoi-duoc-phan-cong' => 'clipboard-check',
            ],
            DB::table('categories')->orderBy('id')->pluck('icon', 'slug')->all(),
        );

        $this->assertSame(
            range(1, 14),
            DB::table('categories')->orderBy('position')->pluck('position')->all(),
        );
    }
}
