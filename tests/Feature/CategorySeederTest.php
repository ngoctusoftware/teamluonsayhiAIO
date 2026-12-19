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

        $categoryIcons = DB::table('categories')->orderBy('id')->pluck('icon', 'slug')->all();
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
                'Quản lý người dùng',
                'Quản lý vai trò',
                'Quản lý danh mục',
                'Quản lý phân quyền',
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
                'quan-ly-nguoi-dung' => 'users',
                'quan-ly-vai-tro' => 'shield',
                'quan-ly-danh-muc' => 'folder',
                'quan-ly-phan-quyen' => 'key',
                'phong-trao' => 'trophy',
                'danh-gia-site' => 'star',
                'buoi-duoc-phan-cong' => 'clipboard-check',
            ],
            $categoryIcons,
        );
        $this->assertCount(count($categoryIcons), array_unique($categoryIcons));

        $this->assertSame(
            range(1, 18),
            DB::table('categories')->orderBy('position')->pluck('position')->all(),
        );
    }
}
