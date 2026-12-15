<?php

namespace Tests\Feature;

use App\Models\Role;
use Database\Seeders\CategoryRoleSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryRoleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_are_assigned_to_roles_and_common_categories_are_inherited(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(CategoryRoleSeeder::class);

        $expectedCategorySlugsByRole = [
            'guest' => ['trang-chu', 'cua-hang', 'tai-lieu-goc', 'tuyen-sinh'],
            'parent' => ['trang-chu', 'cua-hang', 'tai-lieu-goc', 'hoc-tap', 'thu-vien-hoc-lieu', 'lich', 'thong-bao', 'ca-nhan'],
            'student' => ['trang-chu', 'cua-hang', 'tai-lieu-goc', 'hoc-tap', 'thu-vien-hoc-lieu', 'lich-hoc', 'thong-bao'],
            'admin' => ['trang-chu', 'cua-hang', 'tai-lieu-goc', 'quan-tri', 'thu-vien-hoc-lieu', 'phong-trao', 'lich', 'danh-gia-site'],
            'root' => [
                'trang-chu',
                'cua-hang',
                'tai-lieu-goc',
                'quan-ly-nguoi-dung',
                'quan-ly-vai-tro',
                'quan-ly-danh-muc',
                'quan-ly-phan-quyen',
            ],
            'leader' => ['trang-chu', 'cua-hang', 'tai-lieu-goc', 'buoi-duoc-phan-cong', 'danh-gia-site'],
            'referee' => ['trang-chu', 'cua-hang', 'tai-lieu-goc', 'buoi-duoc-phan-cong', 'danh-gia-site'],
        ];

        foreach ($expectedCategorySlugsByRole as $roleSlug => $expectedCategorySlugs) {
            sort($expectedCategorySlugs);

            $actualCategorySlugs = Role::query()
                ->where('slug', $roleSlug)
                ->firstOrFail()
                ->categories()
                ->orderBy('categories.slug')
                ->pluck('categories.slug')
                ->all();

            $this->assertSame($expectedCategorySlugs, $actualCategorySlugs, $roleSlug);
        }
    }
}
