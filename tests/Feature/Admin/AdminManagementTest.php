<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CategorySeeder;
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

    public function test_non_admin_user_is_forbidden(): void
    {
        $this->seed(RoleSeeder::class);
        $guest = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'guest')->value('id'),
        ]);

        $this->actingAs($guest)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_is_admin_flag_grants_admin_access_without_admin_role(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create([
            'role_id' => Role::query()->where('slug', 'parent')->value('id'),
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_root_role_grants_admin_access(): void
    {
        $this->seed(RoleSeeder::class);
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
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('roles', ['name' => 'Giám khảo', 'slug' => 'giam-khao']);
        $this->assertDatabaseHas('categories', [
            'name' => 'Kết quả thi',
            'slug' => 'ket-qua-thi',
            'icon' => 'trophy',
            'link' => 'https://example.com/ket-qua',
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
        }

        foreach ([
            'users' => 'users',
            'roles' => 'roles',
            'categories' => 'categories',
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
            ->assertSee('Biên tập viên')
            ->assertDontSee('Vai trò chưa gán');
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
}
