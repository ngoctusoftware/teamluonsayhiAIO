<?php

namespace Tests\Feature;

use App\Models\Books;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class UnitsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_unit(): void
    {
        $admin = $this->admin();
        $book = Books::query()->create([
            'title' => 'Debate Book',
            'author' => 'TEAM',
            'quantity' => 1,
            'price' => 0,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.units.store'), [
            'book_id' => $book->id,
            'number' => 1,
            'title' => 'Unit 1',
            'words' => '["prefer","applications"]',
            'pages' => '["pages/1/00.webp"]',
            '_modal' => 'create-unit-modal',
        ]);

        $response->assertRedirect(route('admin.units.index'));
        $this->assertDatabaseHas('units', [
            'book_id' => $book->id,
            'number' => 1,
            'title' => 'Unit 1',
        ]);

        $unit = Unit::query()->firstOrFail();

        $this->actingAs($admin)->put(route('admin.units.update', $unit), [
            'book_id' => $book->id,
            'number' => 2,
            'title' => 'Unit updated',
            'words' => '["updated"]',
            'pages' => '["pages/1/01.webp"]',
            '_modal' => 'edit-unit-modal-'.$unit->id,
        ])->assertRedirect(route('admin.units.index'));

        $this->assertDatabaseHas('units', [
            'id' => $unit->id,
            'number' => 2,
            'title' => 'Unit updated',
        ]);

        $this->actingAs($admin)->delete(route('admin.units.destroy', $unit))
            ->assertRedirect();

        $this->assertSoftDeleted('units', ['id' => $unit->id]);
    }

    public function test_admin_can_import_units_from_csv(): void
    {
        $admin = $this->admin();
        $book = Books::query()->create([
            'title' => 'Debate Book',
            'author' => 'TEAM',
            'quantity' => 1,
            'price' => 0,
        ]);
        $csv = "book_id,number,title,words,pages\n"
            .$book->id.",1,\"Unit import\",\"[\"\"prefer\"\"]\",\"[\"\"pages/1/00.webp\"\"]\"\n";
        $file = UploadedFile::fake()->createWithContent('units.csv', $csv);

        $this->actingAs($admin)
            ->post(route('admin.units.import'), ['file' => $file])
            ->assertRedirect(route('admin.units.index'));

        $this->assertDatabaseHas('units', [
            'book_id' => $book->id,
            'number' => 1,
            'title' => 'Unit import',
        ]);
    }

    private function admin(): User
    {
        $role = Role::query()->create([
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        return User::factory()->create(['role_id' => $role->id]);
    }
}
