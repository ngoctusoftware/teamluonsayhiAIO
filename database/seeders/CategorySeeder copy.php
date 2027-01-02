<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{

    public function run(): void
    {
        $parent_categories = [
            // Site
            ['id' => 1, 'name' => 'TỔNG QUAN',          'slug' => 'general',    'icon' => 'home',  'root_only'             => 1, 'link' => null],
            ['id' => 2, 'name' => 'QUẢN LÝ THÀNH VIÊN', 'slug' => 'members',    'icon' => 'user-check',        'root_only' => 1, 'link' => null],
            ['id' => 3, 'name' => 'KHO SÁCH',           'slug' => 'site-books', 'icon' => 'globe',             'root_only' => 1, 'link' => null],
            ['id' => 4, 'name' => 'ĐÀO TẠO',            'slug' => 'edu',        'icon' => 'globe',             'root_only' => 1, 'link' => null],
            ['id' => 5, 'name' => 'HỆ THỐNG',           'slug' => 'website',    'icon' => 'globe',             'root_only' => 1, 'link' => null],
            ['id' => 6, 'name' => 'QUẢN LÝ TÀI KHOẢN',  'slug' => 'root',       'icon' => 'user-x', 'root_only'            => 1, 'link' => null],
        ];
        

        // --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
        // Danh mục con
        $child_categories = [
            // --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            // Tổng quan --> Danh mục con
            ['name' => 'Bảng điều khiển', 'slug'          => 'dashboard', 'icon'                => 'layout-dashboard', 'parent_id'    => 1, 'link' => '/admin/dashboard', 'root_only'                => 1],
            ['name' => 'Phân tích và thông kê', 'slug'    => 'overview', 'icon'                 => 'bar-chart-2', 'parent_id'         => 1, 'link' => '/admin/overview', 'root_only'                 => 1],
            // --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Đăng ký Mùa 4',            'slug' => 'dang-ky-mua-4',            'icon' => 'newspaper',     'parent_id'       => 2, 'link' => '/admin/dang-ky-mua-4',            'root_only' => 1],
            ['name' => 'Smart Access · Đối chiếu', 'slug' => 'smart-access-doi-chieu',   'icon' => 'megaphone',      'parent_id'      => 2, 'link' => '/admin/smart-access-doi-chieu',   'root_only' => 1],
            ['name' => 'Duyệt quyền học',          'slug' => 'duyet-quyen-hoc',          'icon' => 'check-circle',      'parent_id'   => 2, 'link' => '/admin/duyet-quyen-hoc',          'root_only' => 1],
            ['name' => 'Thành viên & quyền học',   'slug' => 'thanh-vien-quyen-hoc',     'icon' => 'zap',       'parent_id'           => 2, 'link' => '/admin/thanh-vien-quyen-hoc',     'root_only' => 1],
            ['name' => 'Danh sách 3 Team',         'slug' => 'danh-sach-3-team',         'icon' => 'trending-down',       'parent_id' => 2, 'link' => '/admin/danh-sach-3-team',         'root_only' => 1],
            ['name' => 'Quản lý từng suất',        'slug' => 'quan-ly-tung-suat',        'icon' => 'trending-up',  'parent_id'        => 2, 'link' => '/admin/quan-ly-tung-suat',        'root_only' => 1],
            ['name' => 'Gmail · Đăng ký',          'slug' => 'gmail-dang-ky',            'icon' => 'shopping-bag',   'parent_id'      => 2, 'link' => '/admin/gmail-dang-ky',            'root_only' => 1],

            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Debate',                        'slug' => 'debate',                        'icon' => 'building', 'parent_id'           => 3, 'root_only' => 1, 'link' => '/admin/debate'],
            ['name' => 'American Textbook Reading',     'slug' => 'american-textbook-reading',     'icon' => 'calculator',    'parent_id'      => 3, 'root_only' => 1, 'link' => '/admin/american-textbook-reading'],
            ['name' => 'Reading for Vocabulary',        'slug' => 'reading-for-vocabulary',        'icon' => 'cloud', 'parent_id'              => 3, 'root_only' => 1, 'link' => '/admin/reading-for-vocabulary'],
            ['name' => 'TED-Ed',                        'slug' => 'ted-ed',                        'icon' => 'credit-card',      'parent_id'   => 3, 'root_only' => 1, 'link' => '/admin/ted-ed'],
            ['name' => 'Đồng bộ học liệu · Admin test', 'slug' => 'dong-bo-hoc-lieu-admin-test',   'icon' => 'globe', 'parent_id'              => 3, 'root_only' => 1, 'link' => '/admin/dong-bo-hoc-lieu-admin-test'],
            ['name' => 'Social Studies 4 · Admin test', 'slug' => 'social-studies-4-admin-test',   'icon' => 'external-link',    'parent_id'   => 3, 'root_only' => 1, 'link' => '/admin/social-studies-4-admin-test'],
            ['name' => 'Toán',                          'slug' => 'toan',                          'icon' => 'graduation-cap',     'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/toan'],
            ['name' => 'Tiếng Việt',                    'slug' => 'tieng-viet',                    'icon' => 'hard-drive', 'parent_id'         => 3, 'root_only' => 1, 'link' => '/admin/tieng-viet'],
            ['name' => 'Tiếng Anh Global Success',      'slug' => 'tieng-anh-global-success',      'icon' => 'headphones', 'parent_id'         => 3, 'root_only' => 1, 'link' => '/admin/tieng-anh-global-success'],
            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Phong trào',               'slug'      => 'phong-trao',              'icon'       => 'heart',     'parent_id'          => 4, 'root_only' => 1, 'link' => '/admin/phong-trao'],
            ['name' => 'Lịch học & thi đấu',       'slug'      => 'lich-hoc-thi-dau',        'icon'       => 'id-card', 'parent_id'            => 4, 'root_only' => 1, 'link' => '/admin/lich-hoc-thi-dau'],
            ['name' => 'Leader & Referee',         'slug'      => 'leader-referee',          'icon'       => 'image',     'parent_id'          => 4, 'root_only' => 1, 'link' => '/admin/leader-referee'],
            ['name' => 'Lịch đấu & nhận xét',      'slug'      => 'lich-dau-nhan-xet',       'icon'       => 'inbox',   'parent_id'            => 4, 'root_only' => 1, 'link' => '/admin/lich-dau-nhan-xet'],
            ['name' => 'Tiến độ, học phí & Excel', 'slug'      => 'tien-do-hoc-phi-excel',   'icon'       => 'layers',  'parent_id'            => 4, 'root_only' => 1, 'link' => '/admin/tien-do-hoc-phi-excel'],
            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Smart Library',               'slug'   => 'smart-library',               'icon'   => 'lightbulb', 'parent_id'          => 5, 'root_only' => 1, 'link' => '/admin/smart-library'],
            ['name' => 'Kiểm soát chất lượng',        'slug'   => 'kiem-soat-chat-luong',        'icon'   => 'link',     'parent_id'           => 5, 'root_only' => 1, 'link' => '/admin/kiem-soat-chat-luong'],
            ['name' => 'Cảnh báo học liệu',           'slug'   => 'canh-bao-hoc-lieu',           'icon'   => 'mail',   'parent_id'             => 5, 'root_only' => 1, 'link' => '/admin/canh-bao-hoc-lieu'],
            ['name' => 'Đồng bộ kho',                 'slug'   => 'dong-bo-kho',                 'icon'   => 'megaphone',   'parent_id'        => 5, 'root_only' => 1, 'link' => '/admin/dong-bo-kho'],
            ['name' => 'Đồng bộ Mindmap',             'slug'   => 'dong-bo-mindmap',             'icon'   => 'message-square',   'parent_id'   => 5, 'root_only' => 1, 'link' => '/admin/dong-bo-mindmap'],
            ['name' => 'Ảnh nhận diện Mùa 4',         'slug'   => 'anh-nhan-dien-mua-4',         'icon'   => 'monitor',    'parent_id'         => 5, 'root_only' => 1, 'link' => '/admin/anh-nhan-dien-mua-4'],
            ['name' => 'Thẻ thành viên các lộ trình', 'slug'   => 'the-thanh-vien-cac-lo-trinh', 'icon'   => 'newspaper',    'parent_id'       => 5, 'root_only' => 1, 'link' => '/admin/the-thanh-vien-cac-lo-trinh'],
            ['name' => 'Thông báo',                   'slug'   => 'thong-bao',                   'icon'   => 'palette',  'parent_id'           => 5, 'root_only' => 1, 'link' => '/admin/thong-bao'],
            ['name' => 'Bảo mật tài khoản',           'slug'   => 'bao-mat-tai-khoan',           'icon'   => 'send',    'parent_id'            => 5, 'root_only' => 1, 'link' => '/admin/bao-mat-tai-khoan'],
            ['name' => 'Hướng dẫn',                   'slug'   => 'huong-dan',                   'icon'   => 'play-circle',  'parent_id'       => 5, 'root_only' => 1, 'link' => '/admin/huong-dan'],
            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Quản lý người dùng', 'slug' => 'users', 'icon'       => 'user-check', 'parent_id'   => 6, 'link' => '/admin/users', 'root_only'       => 1],
            ['name' => 'Quản lý vai trò', 'slug'    => 'roles', 'icon'       => 'check-circle', 'parent_id' => 6, 'link' => '/admin/roles', 'root_only'       => 1],
            ['name' => 'Quản lý danh mục', 'slug'   => 'categories', 'icon'  => 'folder', 'parent_id'       => 6, 'link' => '/admin/categories', 'root_only'  => 1],
            ['name' => 'Quản lý phân quyền', 'slug' => 'permissions', 'icon' => 'user-cog', 'parent_id'     => 6, 'link' => '/admin/permissions', 'root_only' => 1],
            ['name' => 'Quản lý biểu tượng', 'slug' => 'icons', 'icon'       => 'award', 'parent_id'        => 6, 'link' => '/admin/icons', 'root_only'       => 1],

        ];

        $parentIds = [];

        foreach ($parent_categories as $parentCategory) {
            $categoryId = $parentCategory['id'];
            unset($parentCategory['id']);

            $category = Category::withTrashed()->updateOrCreate(
                ['id' => $categoryId],
                $parentCategory,
            );

            $parentIds[$categoryId] = $category->id;
        }

        foreach ($child_categories as $childCategory) {
            $childCategory['parent_id'] = $parentIds[$childCategory['parent_id']];
            Category::withTrashed()->updateOrCreate(
                ['name' => $childCategory['name']],
                $childCategory,
            );
        }
    }
}
