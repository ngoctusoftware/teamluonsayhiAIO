<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use Illuminate\Database\Seeder;
use LogicException;

class CategoryRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commonCategorySlugs = ['trang-chu', 'cua-hang', 'tai-lieu-goc'];
        $roleCategorySlugs = [
            'guest' => ['tuyen-sinh'],
            'parent' => ['hoc-tap', 'thu-vien-hoc-lieu', 'lich', 'thong-bao', 'ca-nhan'],
            'student' => ['hoc-tap', 'thu-vien-hoc-lieu', 'lich-hoc', 'thong-bao'],
            'admin' => ['quan-tri', 'thu-vien-hoc-lieu', 'phong-trao', 'lich', 'danh-gia-site'],
            'root' => [
                'quan-ly-nguoi-dung',
                'quan-ly-vai-tro',
                'quan-ly-danh-muc',
                'quan-ly-phan-quyen',
            ],
            'leader' => ['buoi-duoc-phan-cong', 'danh-gia-site'],
            'referee' => ['buoi-duoc-phan-cong', 'danh-gia-site'],
        ];

        foreach ($roleCategorySlugs as $roleSlug => $additionalCategorySlugs) {
            $role = Role::query()->where('slug', $roleSlug)->firstOrFail();
            $categorySlugs = array_values(array_unique([
                ...$commonCategorySlugs,
                ...$additionalCategorySlugs,
            ]));
            $categories = Category::query()
                ->whereIn('slug', $categorySlugs)
                ->get(['id', 'slug'])
                ->keyBy('slug');
            $missingCategorySlugs = array_diff($categorySlugs, $categories->keys()->all());

            if ($missingCategorySlugs !== []) {
                throw new LogicException(
                    'Missing categories required for role access: '.implode(', ', $missingCategorySlugs),
                );
            }

            $role->categories()->sync($categories->pluck('id')->all());
        }
    }
}
