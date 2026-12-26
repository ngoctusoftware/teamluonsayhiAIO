<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Role;
use Database\Seeders\CategoryRoleSeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryRoleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_assigns_every_category_to_root_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('categories', [
            'slug' => 'admin-support',
            'link' => '/admin/support',
        ]);

        $allCategorySlugs = Category::query()
            ->orderBy('slug')
            ->pluck('slug')
            ->all();

        $rootCategorySlugs = Role::query()
            ->where('slug', 'root')
            ->firstOrFail()
            ->categories()
            ->orderBy('categories.slug')
            ->pluck('categories.slug')
            ->all();

        $this->assertNotEmpty($allCategorySlugs);
        $this->assertSame($allCategorySlugs, $rootCategorySlugs);
    }

    public function test_categories_are_assigned_to_roles_and_common_categories_are_inherited(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(CategoryRoleSeeder::class);

        $expectedCategorySlugsByRole = [
            'guest' => ['home', 'shop', 'original-document', 'admissions'],
            'parent' => ['home', 'shop', 'original-document', 'hoc-tap', 'thu-vien-hoc-lieu', 'lich', 'thong-bao', 'ca-nhan'],
            'student' => ['home', 'shop', 'original-document', 'hoc-tap', 'thu-vien-hoc-lieu', 'lich-hoc', 'thong-bao'],
            'admin' => ['home', 'shop', 'original-document', 'quan-tri', 'thu-vien-hoc-lieu', 'phong-trao', 'lich', 'danh-gia-site'],
            'root' => [
                'admin-support',
                'home',
                'shop',
                'original-document',
                'quan-ly-nguoi-dung',
                'quan-ly-vai-tro',
                'quan-ly-danh-muc',
                'quan-ly-phan-quyen',
            ],
            'leader' => ['home', 'shop', 'original-document', 'buoi-duoc-phan-cong', 'danh-gia-site'],
            'referee' => ['home', 'shop', 'original-document', 'buoi-duoc-phan-cong', 'danh-gia-site'],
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
