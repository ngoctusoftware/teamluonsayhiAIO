<?php

namespace Tests\Feature\Admin;

use App\Models\Books;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_toggle_and_delete_a_book(): void
    {
        Storage::fake('public');
        $this->signInAsAdmin();

        $this->get(route('admin.books.create'))
            ->assertOk()
            ->assertSee('THÊM HỌC LIỆU');

        $this->post(route('admin.books.store'), [
            'title' => 'Debate Pro Junior Book 1',
            'author' => 'TEAM LUON SAY HI',
            'category' => 'Debate Pro Junior',
            'isbn' => '9780000000001',
            'price' => 250000,
            'quantity' => 12,
            'description' => 'Tài liệu tranh biện dành cho học sinh.',
            'is_visible' => '1',
            'cover' => UploadedFile::fake()->image('cover.jpg', 600, 800),
        ])->assertRedirect(route('admin.books.index'));

        $book = Books::query()->where('isbn', '9780000000001')->firstOrFail();
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Debate Pro Junior Book 1',
            'is_visible' => 1,
        ]);
        Storage::disk('public')->assertExists($book->cover);

        $this->get(route('admin.books.edit', $book))
            ->assertOk()
            ->assertSee('SỬA HỌC LIỆU');

        $this->put(route('admin.books.update', $book), [
            'title' => 'Debate Pro Junior Book 1 - Updated',
            'author' => 'TEAM LUON SAY HI',
            'category' => 'Debate Pro Junior',
            'isbn' => '9780000000001',
            'price' => 275000,
            'quantity' => 10,
            'description' => 'Phiên bản cập nhật.',
            'is_visible' => '1',
        ])->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Debate Pro Junior Book 1 - Updated',
        ]);

        $this->patch(route('admin.books.visibility', $book))
            ->assertRedirect();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'is_visible' => 0]);

        $this->delete(route('admin.books.destroy', $book))
            ->assertRedirect();
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_admin_can_filter_export_and_bulk_delete_books(): void
    {
        $this->signInAsAdmin();
        Books::query()->create([
            'title' => 'Debate Challenge',
            'author' => 'Tac gia A',
            'category' => 'Debating Challenge',
            'isbn' => '9781111111111',
            'price' => 100000,
            'quantity' => 5,
            'is_visible' => true,
        ]);
        Books::query()->create([
            'title' => 'Exploring Debate',
            'author' => 'Tac gia B',
            'category' => 'Exploring Debate',
            'isbn' => '9782222222222',
            'price' => 120000,
            'quantity' => 3,
            'is_visible' => false,
        ]);

        $this->get(route('admin.books.index', [
            'q' => 'Debate',
            'visibility' => 'visible',
        ]))->assertOk()
            ->assertSee('Debate Challenge')
            ->assertDontSee('<strong>Exploring Debate</strong>', false);

        $this->get(route('admin.books.export', ['visibility' => 'visible']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $hidden = Books::query()->where('isbn', '9782222222222')->firstOrFail();
        $this->delete(route('admin.books.bulk-destroy', ['ids' => [$hidden->id]]))
            ->assertRedirect();

        $this->assertDatabaseMissing('books', ['id' => $hidden->id]);
    }

    public function test_public_library_only_shows_visible_books(): void
    {
        $this->seed(RoleSeeder::class);
        $student = Role::query()->where('slug', 'student')->firstOrFail();

        Books::query()->create([
            'title' => 'Sach dang hien thi',
            'author' => 'Tac gia',
            'category' => 'Debate Pro Junior',
            'price' => 0,
            'quantity' => 1,
            'is_visible' => true,
        ]);
        Books::query()->create([
            'title' => 'Sach dang an',
            'author' => 'Tac gia',
            'category' => 'Debate Pro Junior',
            'price' => 0,
            'quantity' => 1,
            'is_visible' => false,
        ]);

        $this->actingAs(User::factory()->create(['role_id' => $student->id]))
            ->get(route('site.books'))
            ->assertOk()
            ->assertSee('Sach dang hien thi')
            ->assertDontSee('Sach dang an');
    }

    private function signInAsAdmin(): void
    {
        $this->seed(RoleSeeder::class);
        $adminRole = Role::query()->where('slug', 'admin')->firstOrFail();

        $this->actingAs(User::factory()->create(['role_id' => $adminRole->getKey()]));
    }
}
