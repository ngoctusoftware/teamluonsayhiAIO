<?php

namespace Tests\Feature\Admin;

use App\Models\Icon;
use App\Models\Role;
use App\Models\Support;
use App\Models\User;
use Database\Seeders\IconSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SupportManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_guide_and_its_uploaded_images(): void
    {
        Storage::fake('public');
        Storage::fake('public_assets');
        $this->signInAsAdmin();

        $this->get(route('admin.support.create'))
            ->assertRedirect(route('admin.support.index', ['open_modal' => 'create-support-modal']));

        $plusIcon = Icon::query()->where('name', 'plus')->value('img_url');

        $this->get(route('admin.support.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#create-support-modal"', false)
            ->assertSee($plusIcon, false)
            ->assertSee('id="create-support-modal"', false);
        $this->get(route('admin.support.index', ['open_modal' => 'create-support-modal']))
            ->assertOk()
            ->assertSee('document.addEventListener', false)
            ->assertSee('getElementById(', false);

        $this->post(route('admin.support.store'), [
            'title' => 'Hướng dẫn kiểm thử',
            'position' => 20,
            'image' => UploadedFile::fake()->image('guide.jpg', 800, 1000),
        ])->assertRedirect(route('admin.support.index'));

        $guide = Support::query()->where('title', 'Hướng dẫn kiểm thử')->firstOrFail();
        $originalImagePath = $guide->image_path;
        $this->assertDatabaseHas('supports', [
            'id' => $guide->getKey(),
            'position' => 20,
        ]);
        self::assertStringStartsWith('img/support/', $originalImagePath);
        Storage::disk('public_assets')->assertExists($originalImagePath);
        self::assertSame(asset($originalImagePath), $guide->imageUrl());
        self::assertSame(0775, fileperms(Storage::disk('public_assets')->path('img/support')) & 0777);

        $this->get(route('admin.support.edit', $guide))
            ->assertRedirect(route('admin.support.index', [
                'open_modal' => 'edit-support-'.$guide->getKey(),
            ]));

        $this->get(route('admin.support.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#edit-support-'.$guide->id.'"', false)
            ->assertSee('id="edit-support-'.$guide->id.'"', false);
        $this->get(route('admin.support.index', [
            'open_modal' => 'edit-support-'.$guide->getKey(),
        ]))
            ->assertOk()
            ->assertSee('document.addEventListener', false)
            ->assertSee('getElementById(', false);

        $this->put(route('admin.support.update', $guide), [
            'title' => 'Hướng dẫn đã cập nhật',
            'position' => 21,
            'image' => UploadedFile::fake()->image('updated-guide.jpg', 800, 1000),
        ])->assertRedirect(route('admin.support.index'));

        $guide->refresh();
        $updatedImagePath = $guide->image_path;
        $this->assertDatabaseHas('supports', [
            'id' => $guide->getKey(),
            'title' => 'Hướng dẫn đã cập nhật',
            'position' => 21,
        ]);
        Storage::disk('public_assets')->assertMissing($originalImagePath);
        Storage::disk('public_assets')->assertExists($updatedImagePath);

        $this->delete(route('admin.support.destroy', $guide))
            ->assertRedirect(route('admin.support.index'));

        $this->assertSoftDeleted('supports', ['id' => $guide->getKey()]);
        Storage::disk('public_assets')->assertExists($updatedImagePath);
    }

    public function test_admin_can_search_export_and_bulk_delete_guides(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();

        $guide = Support::factory()->create([
            'title' => 'Searchable Guide',
            'image_path' => 'support-guides/searchable.jpg',
            'position' => 30,
        ]);
        Support::factory()->create([
            'title' => 'Unrelated Guide',
            'position' => 31,
        ]);
        Storage::disk('public')->put($guide->image_path, 'test image');

        $this->get(route('admin.support.index', ['search' => 'Searchable']))
            ->assertOk()
            ->assertSee('Searchable Guide')
            ->assertDontSee('Unrelated Guide');

        $export = $this->get(route('admin.support.export', ['search' => 'Searchable']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Searchable Guide', $export->streamedContent());
        $this->assertStringNotContainsString('Unrelated Guide', $export->streamedContent());

        $this->delete(route('admin.support.bulk-destroy'), ['ids' => [$guide->getKey()]])
            ->assertRedirect(route('admin.support.index'));

        $this->assertSoftDeleted('supports', ['id' => $guide->getKey()]);
        Storage::disk('public')->assertExists($guide->image_path);
    }

    public function test_invalid_guide_images_are_rejected_without_creating_a_record(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();

        $this->from(route('admin.support.index'))
            ->post(route('admin.support.store'), [
                '_modal' => 'create-support-modal',
                'title' => 'Hướng dẫn không hợp lệ',
                'position' => 20,
                'image' => UploadedFile::fake()->create('guide.svg', 10, 'image/svg+xml'),
            ])
            ->assertRedirect(route('admin.support.index'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('supports', ['title' => 'Hướng dẫn không hợp lệ']);
        $this->get(route('admin.support.index'))
            ->assertOk()
            ->assertSee('bootstrap.Modal.getOrCreateInstance(failedModal).show();', false)
            ->assertSee('value="Hướng dẫn không hợp lệ"', false);
    }

    public function test_missing_required_guide_fields_are_rejected(): void
    {
        $this->signInAsAdmin();
        $existingGuideCount = Support::query()->count();

        $this->from(route('admin.support.index'))
            ->post(route('admin.support.store'), ['_modal' => 'create-support-modal'])
            ->assertRedirect(route('admin.support.index'))
            ->assertSessionHasErrors(['title', 'position', 'image']);

        $this->assertDatabaseCount('supports', $existingGuideCount);
    }

    public function test_create_guide_modal_renders_a_preview_for_the_selected_image(): void
    {
        $this->signInAsAdmin();

        $this->get(route('admin.support.index'))
            ->assertOk()
            ->assertSee('id="create-support-image"', false)
            ->assertSee('id="create-support-image-preview" class="admin-support-form-image"', false)
            ->assertSee('alt="Xem trước poster hướng dẫn" hidden', false);
    }

    public function test_bulk_delete_rejects_unknown_ids_without_deleting_existing_guides(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();
        $guide = Support::factory()->create([
            'image_path' => 'support-guides/keep.jpg',
        ]);
        Storage::disk('public')->put($guide->image_path, 'test image');

        $this->delete(route('admin.support.bulk-destroy'), [
            'ids' => [$guide->getKey(), 999999],
        ])->assertSessionHasErrors('ids.1');

        $this->assertModelExists($guide);
        Storage::disk('public')->assertExists($guide->image_path);
    }

    public function test_non_admins_cannot_manage_guides(): void
    {
        $this->seed(RoleSeeder::class);
        $guestRole = Role::query()->where('slug', 'guest')->firstOrFail();

        $this->actingAs(User::factory()->create(['role_id' => $guestRole->getKey()]))
            ->get(route('admin.support.index'))
            ->assertForbidden();
    }

    public function test_guide_titles_are_escaped_in_the_admin_list(): void
    {
        $this->signInAsAdmin();
        Support::factory()->create([
            'title' => '<script>alert(1)</script>',
            'position' => 30,
        ]);

        $this->get(route('admin.support.index'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_unauthenticated_users_are_redirected_from_guide_management(): void
    {
        $this->get(route('admin.support.index'))
            ->assertRedirect(route('login'));
    }

    private function signInAsAdmin(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(IconSeeder::class);
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();

        $this->actingAs(User::factory()->create(['role_id' => $adminRole->getKey()]));
    }
}
