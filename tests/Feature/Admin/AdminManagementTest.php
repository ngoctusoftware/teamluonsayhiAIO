<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Icon;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\IconSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_user_without_an_admin_role_sees_the_access_denied_modal_at_admin_home(): void
    {
        $this->seed(RoleSeeder::class);
        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);

        $this->actingAs($guest)
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Bạn không có quyền vào hệ thống này')
            ->assertSee('id="admin-access-denied-modal"', false)
            ->assertSee('bootstrap.Modal.getOrCreateInstance(modal).show()', false);
    }

    public function test_is_admin_flag_does_not_grant_access_without_an_admin_role(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'parent')->value('id'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertForbidden()
            ->assertSee('Bạn không có quyền vào hệ thống này');
    }

    public function test_non_admin_json_request_receives_a_forbidden_response(): void
    {
        $this->seed(RoleSeeder::class);
        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);

        $this->actingAs($guest)
            ->getJson('/admin')
            ->assertForbidden()
            ->assertJson(['message' => 'Bạn không có quyền vào hệ thống này']);
    }

    public function test_root_role_grants_admin_access(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(IconSeeder::class);
        $root = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'root')->value('id'),
            'is_admin' => false,
        ]);

        $this->actingAs($root)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_admin_dashboard_renders_management_sections(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(IconSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Quản lý người dùng')
            ->assertSee('Quản lý vai trò')
            ->assertSee('Quản lý danh mục')
            ->assertSee('Quản lý phân quyền');
    }

    public function test_admin_can_create_user_and_assign_role(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $studentRole = Role::query()->where('slug', 'student')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Nguyen Van A',
                'email' => 'nguyenvana@example.com',
                'password' => 'matkhau123',
                'role_id' => $studentRole->id,
                'is_admin' => '0',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'Nguyen Van A',
            'email' => 'nguyenvana@example.com',
            'role_id' => $studentRole->id,
            'is_admin' => 0,
        ]);
    }

    public function test_root_role_is_not_available_in_user_role_selects(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $root = Role::query()->where('slug', 'root')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertDontSee('<option value="'.$root->id.'">Root</option>', false);
    }

    public function test_admin_can_create_role_and_category(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.roles.store'), [
                'name' => 'Giám khảo',
                'slug' => 'giam-khao',
            ])
            ->assertRedirect(route('admin.roles.index'));

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Kết quả thi',
                'slug' => 'ket-qua-thi',
                'icon' => 'trophy',
                'link' => 'https://example.com/ket-qua',
                'root_only' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('roles', ['name' => 'Giám khảo', 'slug' => 'giam-khao']);
        $this->assertDatabaseHas('categories', [
            'name' => 'Kết quả thi',
            'slug' => 'ket-qua-thi',
            'icon' => 'trophy',
            'link' => 'https://example.com/ket-qua',
            'root_only' => 1,
        ]);
    }

    public function test_admin_can_create_category_with_a_parent(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $parent = Category::query()->create([
            'name' => 'Danh mục cha',
            'slug' => 'danh-muc-cha',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('<option value="'.$parent->id.'"', false)
            ->assertSee($parent->name);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Danh mục con mới',
                'slug' => 'danh-muc-con-moi',
                'parent_id' => $parent->id,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'slug' => 'danh-muc-con-moi',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_category_icon_selects_use_icons_from_the_icon_library(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        Icon::query()->create([
            'name' => 'camera',
            'img_url' => '<svg viewBox="0 0 24 24"></svg>',
        ]);
        Category::query()->create([
            'name' => 'Danh mục có icon',
            'slug' => 'danh-muc-co-icon',
            'icon' => 'camera',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('<option value="camera"', false)
            ->assertSee('<option value="camera" selected', false);
    }

    public function test_admin_can_update_a_category_parent(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $parent = Category::query()->create([
            'name' => 'Danh mục cha mới',
            'slug' => 'danh-muc-cha-moi',
        ]);
        $category = Category::query()->create([
            'name' => 'Danh mục con',
            'slug' => 'danh-muc-con',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => $category->name,
                'slug' => $category->slug,
                'parent_id' => $parent->id,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'parent_id' => $parent->id,
        ]);
    }

    public function test_admin_cannot_assign_a_category_to_its_descendant(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $parent = Category::query()->create([
            'name' => 'Danh mục cha',
            'slug' => 'danh-muc-cha',
        ]);
        $child = Category::query()->create([
            'name' => 'Danh mục con',
            'slug' => 'danh-muc-con',
            'parent_id' => $parent->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $parent), [
                'name' => $parent->name,
                'slug' => $parent->slug,
                'parent_id' => $child->id,
            ])
            ->assertSessionHasErrors([
                'parent_id' => 'Danh mục cha không được là chính danh mục hoặc danh mục con.',
            ]);

        $this->assertDatabaseHas('categories', [
            'id' => $parent->id,
            'parent_id' => null,
        ]);
    }

    public function test_admin_can_clear_root_only_when_updating_a_category(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $category = Category::query()->create([
            'name' => 'Khu vực Root',
            'slug' => 'khu-vuc-root',
            'icon' => 'settings',
            'root_only' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => $category->name,
                'slug' => $category->slug,
                'icon' => $category->icon,
                'link' => '',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'root_only' => 0,
        ]);
    }

    public function test_admin_rejects_unsafe_category_links(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Liên kết không an toàn',
                'slug' => 'lien-ket-khong-an-toan',
                'link' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('link');

        $this->assertDatabaseMissing('categories', ['slug' => 'lien-ket-khong-an-toan']);
    }

    public function test_category_link_is_available_in_admin_and_user_navigation(): void
    {
        $this->seed(RoleSeeder::class);
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();
        $memberRole = Role::query()->where('slug', 'parent')->firstOrFail();
        $category = Category::query()->create([
            'name' => 'Liên kết ngoài',
            'slug' => 'lien-ket-ngoai',
            'link' => 'https://example.com/resource',
        ]);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);
        $member = User::factory()->create(['role_id' => $memberRole->id]);
        $adminRole->categories()->attach($category->id);
        $memberRole->categories()->attach($category->id);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('href="https://example.com/resource"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false);

        $this->actingAs($member)
            ->get(route('categories.show', $category))
            ->assertOk()
            ->assertSee('href="https://example.com/resource"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false);
    }

    public function test_admin_can_sync_role_category_permissions(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $studentRole = Role::query()->where('slug', 'student')->firstOrFail();
        $category = Category::query()->create([
            'name' => 'Bài thi',
            'slug' => 'bai-thi',
            'icon' => 'clipboard-check',
            'position' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.permissions.index'))
            ->assertOk()
            ->assertSee('data-permission-select-all', false)
            ->assertSee('Chọn tất cả');

        $this->actingAs($admin)
            ->patch(route('admin.permissions.update', $studentRole), [
                'category_ids' => [$category->id],
            ])
            ->assertRedirect(route('admin.permissions.index'));

        $this->assertTrue($studentRole->categories()->whereKey($category->id)->exists());
    }

    public function test_admin_list_pages_render_modal_controls_and_csv_actions(): void
    {
        $this->seed([RoleSeeder::class, CategorySeeder::class]);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        foreach (['users', 'roles', 'categories', 'permissions'] as $section) {
            $this->actingAs($admin)
                ->get(route("admin.{$section}.index"))
                ->assertOk()
                ->assertSee('Export')
                ->assertSee('Import')
                ->assertSee('admin-modal')
                ->assertSee('admin-icon-button');

            if ($section !== 'permissions') {
                $this->actingAs($admin)
                    ->get(route("admin.{$section}.index"))
                    ->assertSee('data-bulk-delete', false)
                    ->assertSee('Xóa đã chọn');
            }
        }
    }

    public function test_admin_list_pages_limit_each_page_to_ten_records(): void
    {
        $this->seed([RoleSeeder::class, CategorySeeder::class]);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        User::factory()->count(11)->create();

        foreach (range(1, 11) as $index) {
            Role::query()->create([
                'name' => "Test role {$index}",
                'slug' => "test-role-{$index}",
            ]);
            Category::query()->create([
                'name' => "Test category {$index}",
                'slug' => "test-category-{$index}",
                'position' => 18 + $index,
            ]);
            Category::query()->create([
                'name' => "Test root category {$index}",
                'slug' => "test-root-category-{$index}",
                'position' => 29 + $index,
                'root_only' => true,
            ]);
        }

        foreach ([
            'users' => 'users',
            'roles' => 'roles',
        ] as $section => $viewDataKey) {
            $this->actingAs($admin)
                ->get(route("admin.{$section}.index"))
                ->assertOk()
                ->assertViewHas(
                    $viewDataKey,
                    fn (LengthAwarePaginator $paginator): bool => $paginator->count() === 10
                        && $paginator->hasMorePages(),
                );
        }

        $response = $this->actingAs($admin)->get(route('admin.categories.index'));
        $response->assertOk()
            ->assertViewHas(
                'otherCategories',
                fn (LengthAwarePaginator $paginator): bool => $paginator->count() === 10
                    && $paginator->hasMorePages(),
            )
            ->assertViewHas(
                'rootCategories',
                fn (LengthAwarePaginator $paginator): bool => $paginator->count() === 10
                    && $paginator->hasMorePages(),
            );

        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['other_page' => 2]))
            ->assertOk()
            ->assertViewHas('otherCategories', fn (LengthAwarePaginator $paginator): bool => $paginator->currentPage() === 2)
            ->assertViewHas('rootCategories', fn (LengthAwarePaginator $paginator): bool => $paginator->currentPage() === 1);

        $this->actingAs($admin)
            ->get(route('admin.categories.index', ['root_page' => 2]))
            ->assertOk()
            ->assertViewHas('otherCategories', fn (LengthAwarePaginator $paginator): bool => $paginator->currentPage() === 1)
            ->assertViewHas('rootCategories', fn (LengthAwarePaginator $paginator): bool => $paginator->currentPage() === 2);
    }

    public function test_admin_category_lists_are_split_by_root_scope(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        Category::query()->create([
            'name' => 'Danh mục chung',
            'slug' => 'danh-muc-chung',
        ]);
        Category::query()->create([
            'name' => 'Danh mục Root',
            'slug' => 'danh-muc-root',
            'root_only' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Danh mục Website')
            ->assertSee('Danh mục Quản trị')
            ->assertSee('class="dropdown category-actions-dropdown"', false)
            ->assertSee('data-bs-toggle="dropdown"', false)
            ->assertSee('>Export</a>', false)
            ->assertSee('>Import</button>', false)
            ->assertSee('aria-label="Thêm danh mục"', false)
            ->assertViewHas(
                'otherCategories',
                fn (LengthAwarePaginator $paginator): bool => $paginator->getCollection()
                    ->contains('slug', 'danh-muc-chung')
                    && ! $paginator->getCollection()->contains('slug', 'danh-muc-root'),
            )
            ->assertViewHas(
                'rootCategories',
                fn (LengthAwarePaginator $paginator): bool => $paginator->getCollection()
                    ->contains('slug', 'danh-muc-root')
                    && ! $paginator->getCollection()->contains('slug', 'danh-muc-chung'),
            );
    }

    public function test_admin_category_list_displays_assigned_role_names(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $category = Category::query()->create([
            'name' => 'Tài nguyên',
            'slug' => 'tai-nguyen',
        ]);
        $reviewerRole = Role::query()->create([
            'name' => 'Người duyệt',
            'slug' => 'nguoi-duyet',
        ]);
        $editorRole = Role::query()->create([
            'name' => 'Biên tập viên',
            'slug' => 'bien-tap-vien',
        ]);
        Role::query()->create([
            'name' => 'Vai trò chưa gán',
            'slug' => 'vai-tro-chua-gan',
        ]);
        $category->roles()->attach([$reviewerRole->id, $editorRole->id]);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Người duyệt')
            ->assertSee('Biên tập viên');
    }

    public function test_admin_can_import_users_from_csv_without_exposing_passwords_in_export(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.users.import'), [
                '_modal' => 'import-users-modal',
                'file' => UploadedFile::fake()->createWithContent(
                    'users.csv',
                    "name,email,password,role_slug,is_admin\nImported User,imported@example.com,secret123,parent,1\n",
                ),
            ])
            ->assertRedirect(route('admin.users.index'));

        $importedUser = User::query()->where('email', 'imported@example.com')->firstOrFail();
        $this->assertSame(true, $importedUser->is_admin);
        $this->assertSame(true, Hash::check('secret123', $importedUser->password));

        $this->actingAs($admin)
            ->get(route('admin.users.export'))
            ->assertDownload('nguoi-dung.csv')
            ->assertStreamedContent(
                "\xEF\xBB\xBFname,email,password,role_slug,is_admin\n".
                "\"{$admin->name}\",{$admin->email},,admin,0\n".
                "\"Imported User\",imported@example.com,,parent,1\n",
            );
    }

    public function test_admin_can_import_roles_and_categories_from_csv(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.roles.import'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'roles.csv',
                    "name,slug\nContent Editor,content-editor\n",
                ),
            ])
            ->assertRedirect(route('admin.roles.index'));

        $this->actingAs($admin)
            ->post(route('admin.categories.import'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'categories.csv',
                    "name,slug,icon,position\nResources,resources,library,19\n",
                ),
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->actingAs($admin)
            ->post(route('admin.categories.import'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'categories-with-links.csv',
                    "name,slug,icon,link,position\nExternal,external,link,https://example.com/external,20\n",
                ),
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->actingAs($admin)
            ->post(route('admin.categories.import'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'root-categories.csv',
                    "name,slug,icon,position,root_only\nRoot resource,root-resource,settings,21,1\n",
                ),
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('roles', ['name' => 'Content Editor', 'slug' => 'content-editor']);
        $this->assertDatabaseHas('categories', [
            'name' => 'Resources',
            'slug' => 'resources',
            'icon' => 'library',
            'position' => 19,
            'link' => null,
        ]);
        $this->assertDatabaseHas('categories', [
            'name' => 'External',
            'slug' => 'external',
            'link' => 'https://example.com/external',
            'position' => 20,
        ]);
        $this->assertDatabaseHas('categories', [
            'name' => 'Root resource',
            'slug' => 'root-resource',
            'root_only' => 1,
        ]);
    }

    public function test_importing_existing_user_with_blank_password_keeps_password_and_clears_role(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $existingUser = User::factory()->create([
            'email' => 'existing@example.com',
            'role_id' => Role::query()->where('slug', 'parent')->value('id'),
            'password' => 'old-password',
        ]);
        $existingPassword = $existingUser->password;

        $this->actingAs($admin)
            ->post(route('admin.users.import'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'users.csv',
                    "name,email,password,role_slug,is_admin\nExisting User,existing@example.com,,,0\n",
                ),
            ])
            ->assertRedirect(route('admin.users.index'));

        $existingUser->refresh();
        $this->assertSame($existingPassword, $existingUser->password);
        $this->assertNull($existingUser->role_id);
    }

    public function test_admin_can_import_role_permissions_from_csv(): void
    {
        $this->seed([RoleSeeder::class, CategorySeeder::class]);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $root = Role::query()->where('slug', 'root')->firstOrFail();
        $category = Category::query()->where('slug', 'quan-ly-nguoi-dung')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.permissions.import'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'permissions.csv',
                    "role_slug,category_slug,allowed\nroot,quan-ly-nguoi-dung,1\n",
                ),
            ])
            ->assertRedirect(route('admin.permissions.index'));

        $this->assertTrue($root->categories()->whereKey($category->id)->exists());
    }

    public function test_admin_import_rejects_duplicate_csv_rows_without_writing_any_records(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        $this->actingAs($admin)
            ->from(route('admin.roles.index'))
            ->post(route('admin.roles.import'), [
                '_modal' => 'import-roles-modal',
                'file' => UploadedFile::fake()->createWithContent(
                    'roles.csv',
                    "name,slug\nContent Editor,content-editor\nContent Editor,another-slug\n",
                ),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseMissing('roles', ['slug' => 'content-editor']);
    }

    public function test_admin_can_filter_user_role_and_account_status_lists(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $studentRole = Role::query()->where('slug', 'student')->firstOrFail();
        $matchingUser = User::factory()->create([
            'name' => 'Nguyen Tim Kiem',
            'email' => 'tim-kiem@example.com',
            'role_id' => $studentRole->id,
            'is_admin' => false,
        ]);
        User::factory()->create([
            'name' => 'Nguoi Khac',
            'email' => 'khac@example.com',
            'role_id' => $studentRole->id,
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users.index', [
                'search' => 'Tim Kiem',
                'role_id' => $studentRole->id,
                'admin_status' => 'member',
            ]))
            ->assertOk()
            ->assertSee('Nguyen Tim Kiem')
            ->assertDontSee('Nguoi Khac');

        $this->assertModelExists($matchingUser);
    }

    public function test_admin_can_filter_role_usage_and_category_assignment(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $unusedRole = Role::query()->create([
            'name' => 'Vai tro tim kiem',
            'slug' => 'vai-tro-tim-kiem',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.roles.index', [
                'search' => 'tim kiem',
                'usage' => 'unused',
                'category_status' => 'unassigned',
            ]))
            ->assertOk()
            ->assertSee('Vai tro tim kiem')
            ->assertDontSee('Administrator');

        $this->assertModelExists($unusedRole);
    }

    public function test_admin_can_filter_categories_by_scope_role_icon_and_keyword(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $reviewerRole = Role::query()->create([
            'name' => 'Nguoi duyet',
            'slug' => 'nguoi-duyet',
        ]);
        Icon::query()->create([
            'name' => 'library',
            'img_url' => '<svg viewBox="0 0 24 24"></svg>',
        ]);
        $matchingCategory = Category::query()->create([
            'name' => 'Tai nguyen tim kiem',
            'slug' => 'tai-nguyen-tim-kiem',
            'icon' => 'library',
            'root_only' => false,
        ]);
        $matchingCategory->roles()->attach($reviewerRole);

        $this->actingAs($admin)
            ->get(route('admin.categories.index', [
                'search' => 'tim kiem',
                'root_only' => 'normal',
                'role_id' => $reviewerRole->id,
                'icon' => 'library',
            ]))
            ->assertOk()
            ->assertSee('<select name="icon">', false)
            ->assertSee('<option value="library" selected>', false)
            ->assertSee('Tai nguyen tim kiem');
    }

    public function test_admin_can_filter_permission_roles_by_keyword_category_and_coverage(): void
    {
        $this->seed([RoleSeeder::class, CategorySeeder::class]);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();
        $category = Category::query()->where('slug', 'home')->firstOrFail();
        $adminRole->categories()->attach($category);

        $this->actingAs($admin)
            ->get(route('admin.permissions.index', [
                'search' => 'Admin',
                'category_search' => 'Trang chủ',
                'coverage' => 'all',
            ]))
            ->assertOk()
            ->assertSee('Admin');
    }

    public function test_admin_can_bulk_delete_users_except_the_current_account(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.bulk-destroy'), [
                'ids' => [$firstUser->id, $secondUser->id],
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSoftDeleted('users', ['id' => $firstUser->id]);
        $this->assertSoftDeleted('users', ['id' => $secondUser->id]);
        $this->assertModelExists($admin);

        $this->actingAs($admin)
            ->delete(route('admin.users.bulk-destroy'), [
                'ids' => [$admin->id],
            ])
            ->assertStatus(422);

        $this->assertModelExists($admin);
    }

    public function test_admin_can_bulk_delete_unused_roles(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $firstRole = Role::query()->create([
            'name' => 'Vai trò tạm 1',
            'slug' => 'vai-tro-tam-1',
        ]);
        $secondRole = Role::query()->create([
            'name' => 'Vai trò tạm 2',
            'slug' => 'vai-tro-tam-2',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.roles.bulk-destroy'), [
                'ids' => [$firstRole->id, $secondRole->id],
            ])
            ->assertRedirect(route('admin.roles.index'));

        $this->assertSoftDeleted('roles', ['id' => $firstRole->id]);
        $this->assertSoftDeleted('roles', ['id' => $secondRole->id]);
    }

    public function test_admin_cannot_bulk_delete_admin_role(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.roles.bulk-destroy'), [
                'ids' => [$adminRole->id],
            ])
            ->assertStatus(422);

        $this->assertModelExists($adminRole);
    }

    public function test_admin_can_bulk_delete_categories(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        $firstCategory = Category::query()->create([
            'name' => 'Danh mục tạm 1',
            'slug' => 'danh-muc-tam-1',
        ]);
        $secondCategory = Category::query()->create([
            'name' => 'Danh mục tạm 2',
            'slug' => 'danh-muc-tam-2',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.bulk-destroy'), [
                'ids' => [$firstCategory->id, $secondCategory->id],
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSoftDeleted('categories', ['id' => $firstCategory->id]);
        $this->assertSoftDeleted('categories', ['id' => $secondCategory->id]);
    }

    public function test_admin_can_export_all_management_lists_as_csv(): void
    {
        $this->seed([RoleSeeder::class, CategorySeeder::class]);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);

        foreach ([
            'users' => 'nguoi-dung.csv',
            'roles' => 'vai-tro.csv',
            'categories' => 'danh-muc.csv',
            'permissions' => 'phan-quyen.csv',
        ] as $section => $filename) {
            $this->actingAs($admin)
                ->get(route("admin.{$section}.export"))
                ->assertDownload($filename)
                ->assertStreamed();
        }
    }

    public function test_category_csv_export_includes_root_only_flag(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'admin')->value('id'),
        ]);
        Category::query()->create([
            'name' => 'Khu vực Root',
            'slug' => 'khu-vuc-root',
            'icon' => 'settings',
            'position' => 1,
            'root_only' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.categories.export'))
            ->assertDownload('danh-muc.csv')
            ->assertStreamedContent(
                "\xEF\xBB\xBFname,slug,icon,link,position,root_only\n".
                "\"Khu vực Root\",khu-vuc-root,settings,,1,1\n",
            );
    }
}
