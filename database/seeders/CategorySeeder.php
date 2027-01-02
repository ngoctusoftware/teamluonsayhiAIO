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
            ['id' => 1, 'name' => 'TỔNG QUAN',          'slug' => 'general',    'icon' => 'home',  'root_only' => 1, 'link' => null],
            ['id' => 2, 'name' => 'QUẢN LÝ THÀNH VIÊN', 'slug' => 'members',    'icon' => 'user-check',        'root_only' => 1, 'link' => null],
            ['id' => 3, 'name' => 'KHO SÁCH',           'slug' => 'site-books', 'icon' => 'globe',             'root_only' => 1, 'link' => null],
            ['id' => 4, 'name' => 'ĐÀO TẠO',            'slug' => 'edu',        'icon' => 'globe',             'root_only' => 1, 'link' => null],
            ['id' => 5, 'name' => 'HỆ THỐNG',           'slug' => 'website',    'icon' => 'globe',             'root_only' => 1, 'link' => null],
            ['id' => 6, 'name' => 'QUẢN LÝ TÀI KHOẢN',  'slug' => 'root',       'icon' => 'user-x', 'root_only' => 1, 'link' => null],
        ];

        // --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
        // Danh mục con
        $child_categories = [
            // --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            // Tổng quan --> Danh mục con
            ['name' => 'Bảng điều khiển', 'slug' => 'dashboard', 'icon' => 'layout-dashboard', 'parent_id' => 1, 'link' => '/admin/dashboard', 'root_only' => 1],
            ['name' => 'Phân tích và thông kê', 'slug' => 'overview', 'icon' => 'bar-chart-2', 'parent_id' => 1, 'link' => '/admin/overview', 'root_only' => 1],
            // --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Đăng ký Mùa 4',            'slug' => 'season-4-registration',          'icon' => 'newspaper',     'parent_id' => 2, 'link' => '/admin/season-4-registration',          'root_only' => 1],
            ['name' => 'Smart Access · Đối chiếu', 'slug' => 'smart-access-reconciliation',    'icon' => 'megaphone',     'parent_id' => 2, 'link' => '/admin/smart-access-reconciliation',    'root_only' => 1],
            ['name' => 'Duyệt quyền học',          'slug' => 'approve-learning-access',        'icon' => 'check-circle',  'parent_id' => 2, 'link' => '/admin/approve-learning-access',        'root_only' => 1],
            ['name' => 'Thành viên & quyền học',   'slug' => 'members-learning-access',        'icon' => 'zap',           'parent_id' => 2, 'link' => '/admin/members-learning-access',        'root_only' => 1],
            ['name' => 'Danh sách 3 Team',         'slug' => '3-teams-list',                   'icon' => 'trending-down', 'parent_id' => 2, 'link' => '/admin/3-teams-list',                   'root_only' => 1],
            ['name' => 'Quản lý từng suất',        'slug' => 'slot-management',                'icon' => 'trending-up',   'parent_id' => 2, 'link' => '/admin/slot-management',                'root_only' => 1],
            ['name' => 'Gmail · Đăng ký',          'slug' => 'gmail-registration',             'icon' => 'shopping-bag',  'parent_id' => 2, 'link' => '/admin/gmail-registration',             'root_only' => 1],

            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Debate',                        'slug' => 'debate',                             'icon' => 'building',       'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/debate'],
            ['name' => 'American Textbook Reading',     'slug' => 'american-textbook-reading',          'icon' => 'calculator',     'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/american-textbook-reading'],
            ['name' => 'Reading for Vocabulary',        'slug' => 'reading-for-vocabulary',             'icon' => 'cloud',          'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/reading-for-vocabulary'],
            ['name' => 'TED-Ed',                        'slug' => 'ted-ed',                             'icon' => 'credit-card',    'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/ted-ed'],
            ['name' => 'Đồng bộ học liệu · Admin test', 'slug' => 'sync-learning-materials-admin-test', 'icon' => 'globe',          'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/sync-learning-materials-admin-test'],
            ['name' => 'Social Studies 4 · Admin test', 'slug' => 'social-studies-4-admin-test',        'icon' => 'external-link',  'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/social-studies-4-admin-test'],
            ['name' => 'Toán',                          'slug' => 'math',                               'icon' => 'graduation-cap', 'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/math'],
            ['name' => 'Tiếng Việt',                    'slug' => 'vietnamese',                         'icon' => 'hard-drive',     'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/vietnamese'],
            ['name' => 'Tiếng Anh Global Success',      'slug' => 'english-global-success',             'icon' => 'headphones',     'parent_id' => 3, 'root_only' => 1, 'link' => '/admin/english-global-success'],
            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Phong trào',               'slug' => 'activities',                 'icon' => 'heart',   'parent_id' => 4, 'root_only' => 1, 'link' => '/admin/activities'],
            ['name' => 'Lịch học & thi đấu',       'slug' => 'study-competition-schedule', 'icon' => 'id-card', 'parent_id' => 4, 'root_only' => 1, 'link' => '/admin/study-competition-schedule'],
            ['name' => 'Leader & Referee',         'slug' => 'leader-referee',             'icon' => 'image',   'parent_id' => 4, 'root_only' => 1, 'link' => '/admin/leader-referee'],
            ['name' => 'Lịch đấu & nhận xét',      'slug' => 'match-schedule-feedback',    'icon' => 'inbox',   'parent_id' => 4, 'root_only' => 1, 'link' => '/admin/match-schedule-feedback'],
            ['name' => 'Tiến độ, học phí & Excel', 'slug' => 'progress-tuition-excel',     'icon' => 'layers',  'parent_id' => 4, 'root_only' => 1, 'link' => '/admin/progress-tuition-excel'],
            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Smart Library',               'slug' => 'smart-library',              'icon' => 'lightbulb',      'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/smart-library'],
            ['name' => 'Kiểm soát chất lượng',        'slug' => 'quality-control',            'icon' => 'link',           'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/quality-control'],
            ['name' => 'Cảnh báo học liệu',           'slug' => 'material-alerts',            'icon' => 'mail',           'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/material-alerts'],
            ['name' => 'Đồng bộ kho',                 'slug' => 'sync-repository',            'icon' => 'megaphone',      'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/sync-repository'],
            ['name' => 'Đồng bộ Mindmap',             'slug' => 'sync-mindmap',               'icon' => 'message-square', 'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/sync-mindmap'],
            ['name' => 'Ảnh nhận diện Mùa 4',         'slug' => 'season-4-branding-images',   'icon' => 'monitor',        'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/season-4-branding-images'],
            ['name' => 'Thẻ thành viên các lộ trình', 'slug' => 'learning-path-member-cards', 'icon' => 'newspaper',      'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/learning-path-member-cards'],
            ['name' => 'Thông báo',                   'slug' => 'notifications',              'icon' => 'palette',        'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/notifications'],
            ['name' => 'Bảo mật tài khoản',           'slug' => 'account-security',           'icon' => 'send',           'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/account-security'],
            ['name' => 'Hướng dẫn',                   'slug' => 'guides',                     'icon' => 'play-circle',    'parent_id' => 5, 'root_only' => 1, 'link' => '/admin/guides'],
            // -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
            ['name' => 'Quản lý người dùng', 'slug' => 'users', 'icon' => 'user-check', 'parent_id' => 6, 'link' => '/admin/users', 'root_only' => 1],
            ['name' => 'Quản lý vai trò', 'slug' => 'roles', 'icon' => 'check-circle', 'parent_id' => 6, 'link' => '/admin/roles', 'root_only' => 1],
            ['name' => 'Quản lý danh mục', 'slug' => 'categories', 'icon' => 'folder', 'parent_id' => 6, 'link' => '/admin/categories', 'root_only' => 1],
            ['name' => 'Quản lý phân quyền', 'slug' => 'permissions', 'icon' => 'user-cog', 'parent_id' => 6, 'link' => '/admin/permissions', 'root_only' => 1],
            ['name' => 'Quản lý biểu tượng', 'slug' => 'icons', 'icon' => 'award', 'parent_id' => 6, 'link' => '/admin/icons', 'root_only' => 1],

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
