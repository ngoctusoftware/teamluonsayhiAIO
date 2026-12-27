<?php

namespace Tests\Feature\Admin;

use App\Models\Icon;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IconManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_icons(): void
    {
        $this->signInAsAdmin();
        $svg = '<svg viewBox="0 0 24 24"><path d="M1 1"/></svg>';

        $this->get(route('admin.icons.create'))
            ->assertOk()
            ->assertSee('Mã SVG');

        $this->post(route('admin.icons.store'), [
            'name' => 'custom-icon',
            'img_url' => $svg,
        ])->assertRedirect(route('admin.icons.index'));

        $icon = Icon::query()->where('name', 'custom-icon')->firstOrFail();
        $this->assertDatabaseHas('icons', ['id' => $icon->getKey(), 'img_url' => $svg]);

        $this->get(route('admin.icons.edit', $icon))
            ->assertOk()
            ->assertSee($svg);

        $updatedSvg = '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/></svg>';
        $this->put(route('admin.icons.update', $icon), [
            'name' => 'custom-icon',
            'img_url' => $updatedSvg,
        ])->assertRedirect(route('admin.icons.index'));

        $this->assertDatabaseHas('icons', ['id' => $icon->getKey(), 'img_url' => $updatedSvg]);

        $this->delete(route('admin.icons.destroy', $icon))
            ->assertRedirect(route('admin.icons.index'));

        $this->assertDatabaseMissing('icons', ['id' => $icon->getKey()]);
    }

    public function test_icon_edit_form_is_available_in_a_modal_on_the_index_page(): void
    {
        $this->signInAsAdmin();
        $this->seedPageIcons();
        $svg = '<svg viewBox="0 0 24 24"><path d="M1 1"/></svg>';
        $icon = Icon::query()->create(['name' => 'custom-icon', 'img_url' => $svg]);
        $modalId = 'edit-icon-modal-'.$icon->getKey();
        $plusIcon = Icon::query()->where('name', 'plus')->value('img_url');

        $this->get(route('admin.icons.index'))
            ->assertOk()
            ->assertSee($plusIcon, false)
            ->assertSee('data-bs-target="#'.$modalId.'"', false)
            ->assertSee('id="'.$modalId.'"', false)
            ->assertSee(route('admin.icons.update', $icon), false)
            ->assertSee('value="custom-icon"', false)
            ->assertSee($svg);
    }

    public function test_icon_index_displays_fifteen_records_per_page(): void
    {
        $this->signInAsAdmin();
        $this->seedPageIcons();

        foreach (range(1, 16) as $number) {
            Icon::query()->create([
                'name' => 'icon-'.$number,
                'img_url' => '<svg viewBox="0 0 24 24"></svg>',
            ]);
        }

        $this->get(route('admin.icons.index'))
            ->assertOk()
            ->assertViewHas('data', function ($data): bool {
                return $data->count() === 15
                    && $data->perPage() === 15
                    && $data->total() === 18;
            });
    }

    public function test_invalid_icon_edits_return_to_the_edit_modal_with_validation_errors(): void
    {
        $this->signInAsAdmin();
        $this->seedPageIcons();
        Icon::query()->create([
            'name' => 'existing-icon',
            'img_url' => '<svg viewBox="0 0 24 24"></svg>',
        ]);
        $icon = Icon::query()->create([
            'name' => 'custom-icon',
            'img_url' => '<svg viewBox="0 0 24 24"></svg>',
        ]);
        $modalId = 'edit-icon-modal-'.$icon->getKey();

        $response = $this->from(route('admin.icons.index'))
            ->put(route('admin.icons.update', $icon), [
                '_modal' => $modalId,
                'name' => 'existing-icon',
                'img_url' => '<div>not an icon</div>',
            ]);

        $response
            ->assertRedirect(route('admin.icons.index'))
            ->assertSessionHasErrors(['name', 'img_url']);

        $this->get(route('admin.icons.index'))
            ->assertOk()
            ->assertSee('id="'.$modalId.'"', false)
            ->assertSee('value="existing-icon"', false)
            ->assertSee('<div>not an icon</div>')
            ->assertSee('bootstrap.Modal.getOrCreateInstance(failedModal).show();', false);

        $this->assertDatabaseHas('icons', ['id' => $icon->getKey(), 'name' => 'custom-icon']);
    }

    public function test_icon_name_must_be_unique_and_svg_markup_must_be_valid(): void
    {
        $this->signInAsAdmin();
        Icon::query()->create([
            'name' => 'existing-icon',
            'img_url' => '<svg viewBox="0 0 24 24"></svg>',
        ]);

        $this->from(route('admin.icons.create'))
            ->post(route('admin.icons.store'), [
                'name' => 'existing-icon',
                'img_url' => '<div>not an icon</div>',
            ])
            ->assertRedirect(route('admin.icons.create'))
            ->assertSessionHasErrors(['name', 'img_url']);

        $this->assertDatabaseCount('icons', 1);
    }

    public function test_unauthenticated_user_cannot_manage_icons(): void
    {
        $this->get(route('admin.icons.create'))
            ->assertRedirect(route('login'));
    }

    public function test_icon_svg_is_rendered_as_an_image_not_inline_markup(): void
    {
        $this->signInAsAdmin();
        $this->seedPageIcons();
        $svg = '<svg onload="alert(1)"><path d="M1 1"/></svg>';
        Icon::query()->create(['name' => 'unsafe-looking-icon', 'img_url' => $svg]);

        $this->get(route('admin.icons.index'))
            ->assertOk()
            ->assertSee('data:image/svg+xml;base64,'.base64_encode($svg), false)
            ->assertDontSee($svg, false);
    }

    private function signInAsAdmin(): void
    {
        $this->seed(RoleSeeder::class);
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();

        $this->actingAs(User::factory()->create(['role_id' => $adminRole->getKey()]));
    }

    private function seedPageIcons(): void
    {
        foreach (['layout-dashboard', 'plus'] as $name) {
            Icon::query()->create([
                'name' => $name,
                'img_url' => config('data.icons.'.$name),
            ]);
        }
    }
}
