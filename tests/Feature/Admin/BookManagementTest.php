<?php

namespace Tests\Feature\Admin;

use App\Models\BookCategory;
use App\Models\Books;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\BooksCategorySeeder;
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
        Storage::fake('public_assets');
        $bookImagesDirectory = Storage::disk('public_assets')->path('img/books');
        self::assertTrue(mkdir($bookImagesDirectory, 0700, true));
        self::assertTrue(chmod($bookImagesDirectory, 0700));
        $this->signInAsAdmin();
        BookCategory::query()->create([
            'name' => 'Debate Pro Junior',
            'slug' => 'debate-pro-junior',
        ]);

        $this->get(route('admin.books.create'))
            ->assertRedirect(route('admin.books.index', ['modal' => 'create-book-modal']));
        $this->get(route('admin.books.index', ['modal' => 'create-book-modal']))
            ->assertOk()
            ->assertSee('id="create-book-modal"', false)
            ->assertSee('data-bs-target="#create-book-modal"', false);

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
        self::assertStringStartsWith('img/books/', $book->cover);
        Storage::disk('public_assets')->assertExists($book->cover);
        self::assertSame(asset($book->cover), $book->coverUrl());
        self::assertSame(0775, fileperms(Storage::disk('public_assets')->path('img/books')) & 0777);

        $this->get(route('admin.books.edit', $book))
            ->assertRedirect(route('admin.books.index', ['modal' => 'edit-book-modal-'.$book->id]));
        $this->get(route('admin.books.index', ['modal' => 'edit-book-modal-'.$book->id]))
            ->assertOk()
            ->assertSee('id="edit-book-modal-'.$book->id.'"', false)
            ->assertSee('id="edit-book-modal-'.$book->id.'-category"', false)
            ->assertSee('value="Debate Pro Junior"', false)
            ->assertSee('data-bs-target="#edit-book-modal-'.$book->id.'"', false);

        $originalCover = $book->cover;
        $this->put(route('admin.books.update', $book), [
            'title' => 'Debate Pro Junior Book 1 - Updated',
            'author' => 'TEAM LUON SAY HI',
            'category' => 'Debate Pro Junior',
            'isbn' => '9780000000001',
            'price' => 275000,
            'quantity' => 10,
            'description' => 'Phiên bản cập nhật.',
            'is_visible' => '1',
            'cover' => UploadedFile::fake()->image('updated-cover.jpg', 600, 800),
        ])->assertRedirect(route('admin.books.index'));

        $book->refresh();
        $updatedCover = $book->cover;
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Debate Pro Junior Book 1 - Updated',
        ]);
        self::assertStringStartsWith('img/books/', $updatedCover);
        Storage::disk('public_assets')->assertMissing($originalCover);
        Storage::disk('public_assets')->assertExists($updatedCover);

        $this->patch(route('admin.books.visibility', $book))
            ->assertRedirect();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'is_visible' => 0]);

        $this->delete(route('admin.books.destroy', $book))
            ->assertRedirect();
        $this->assertSoftDeleted('books', ['id' => $book->id]);
        Storage::disk('public_assets')->assertExists($updatedCover);
    }

    public function test_book_create_modal_reopens_with_validation_errors_and_old_input(): void
    {
        $this->signInAsAdmin();

        $this->followingRedirects()
            ->from(route('admin.books.index'))
            ->post(route('admin.books.store'), [
                '_modal' => 'create-book-modal',
                'title' => 'Draft resource',
            ])
            ->assertOk()
            ->assertSee('class="alert alert-danger"', false)
            ->assertSee('id="create-book-modal"', false)
            ->assertSee('const modalId = "create-book-modal";', false)
            ->assertSee('value="Draft resource"', false);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_admin_can_create_book_category_and_resume_the_book_form_with_it_selected(): void
    {
        $this->post(route('admin.books.categories.store'))
            ->assertRedirect(route('login'));

        $this->signInAsAdmin();
        $this->seed(BooksCategorySeeder::class);

        $this->post(route('admin.books.categories.store'), [
            '_modal' => 'create-book-category-modal',
            '_book_modal' => 'create-book-modal',
            'name' => 'New Learning Category',
        ])->assertRedirect(route('admin.books.index', ['modal' => 'create-book-modal']));

        $this->assertDatabaseHas('books_categories', [
            'name' => 'New Learning Category',
            'slug' => 'new-learning-category',
            'is_active' => 1,
        ]);

        $this->get(route('admin.books.index', ['modal' => 'create-book-modal']))
            ->assertOk()
            ->assertSee('value="New Learning Category"', false)
            ->assertSee('selected>', false)
            ->assertSee('id="create-book-category-modal"', false)
            ->assertSee('data-book-category-trigger', false);
    }

    public function test_book_category_modal_rejects_a_name_that_generates_an_existing_slug(): void
    {
        $this->signInAsAdmin();
        BookCategory::query()->create([
            'name' => 'Existing Category',
            'slug' => 'existing-category',
        ]);

        $this->from(route('admin.books.index'))
            ->post(route('admin.books.categories.store'), [
                '_modal' => 'create-book-category-modal',
                '_book_modal' => 'create-book-modal',
                'name' => 'Existing-Category',
            ])
            ->assertRedirect(route('admin.books.index'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('books_categories', 1);
    }

    public function test_book_form_rejects_a_category_that_is_not_in_the_category_table(): void
    {
        $this->signInAsAdmin();

        $this->from(route('admin.books.index'))
            ->post(route('admin.books.store'), [
                '_modal' => 'create-book-modal',
                'title' => 'Uncategorized resource',
                'author' => 'Author',
                'category' => 'Unknown category',
                'price' => 10000,
                'quantity' => 1,
            ])
            ->assertRedirect(route('admin.books.index'))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('books', 0);
    }

    public function test_edit_route_opens_modal_for_a_book_outside_the_current_page(): void
    {
        $this->signInAsAdmin();
        $book = Books::query()->create([
            'title' => 'Older resource',
            'author' => 'Author',
            'price' => 10000,
            'quantity' => 1,
        ]);

        foreach (range(1, 15) as $number) {
            Books::query()->create([
                'title' => 'Newer resource '.$number,
                'author' => 'Author',
                'price' => 10000,
                'quantity' => 1,
            ]);
        }

        $this->get(route('admin.books.edit', $book))
            ->assertRedirect(route('admin.books.index', ['modal' => 'edit-book-modal-'.$book->id]));
        $this->get(route('admin.books.index', ['modal' => 'edit-book-modal-'.$book->id]))
            ->assertOk()
            ->assertSee('id="edit-book-modal-'.$book->id.'"', false)
            ->assertSee('value="Older resource"', false);
    }

    public function test_admin_can_filter_export_and_bulk_delete_books(): void
    {
        $this->signInAsAdmin();
        BookCategory::query()->create([
            'name' => 'Debating Challenge',
            'slug' => 'debating-challenge',
        ]);
        BookCategory::query()->create([
            'name' => 'Category without books',
            'slug' => 'category-without-books',
        ]);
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
            ->assertSee('value="Category without books"', false)
            ->assertSee('Debate Challenge')
            ->assertDontSee('<strong>Exploring Debate</strong>', false);

        $this->get(route('admin.books.export', ['visibility' => 'visible']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $hidden = Books::query()->where('isbn', '9782222222222')->firstOrFail();
        $this->delete(route('admin.books.bulk-destroy', ['ids' => [$hidden->id]]))
            ->assertRedirect();

        $this->assertSoftDeleted('books', ['id' => $hidden->id]);
    }

    public function test_book_visibility_statuses_render_distinct_accessible_icons(): void
    {
        $this->signInAsAdmin();
        Books::query()->create([
            'title' => 'Visible book',
            'author' => 'Author',
            'price' => 100000,
            'quantity' => 1,
            'is_visible' => true,
        ]);
        Books::query()->create([
            'title' => 'Hidden book',
            'author' => 'Author',
            'price' => 100000,
            'quantity' => 1,
            'is_visible' => false,
        ]);

        $this->get(route('admin.books.index'))
            ->assertOk()
            ->assertSee('class="book-status visible"', false)
            ->assertSee('class="book-status hidden"', false)
            ->assertSee('aria-label="Đang hiển thị"', false)
            ->assertSee('aria-label="Đang ẩn"', false)
            ->assertSee('<circle cx="12" cy="12" r="3" />', false)
            ->assertSee('<path d="m3 3 18 18" />', false);
    }

    public function test_admin_can_import_books_and_update_existing_isbns(): void
    {
        $this->signInAsAdmin();
        $existingBook = Books::query()->create([
            'title' => 'Old title',
            'author' => 'Old author',
            'isbn' => '9783333333333',
            'price' => 10000,
            'quantity' => 1,
            'cover' => 'covers/existing.jpg',
        ]);
        $csv = "title,author,category,isbn,price,quantity,description,is_visible\n".
            "New book,New author,Debate,9781111111111,25000,4,\"Description, with comma\",1\n".
            "Updated title,Updated author,,9783333333333,50000,8,Updated description,0\n".
            "Book without ISBN,Another author,,,0,0,,1\n";

        $this->post(route('admin.books.import'), [
            'file' => UploadedFile::fake()->createWithContent('books.csv', $csv),
        ])->assertRedirect(route('admin.books.index'))
            ->assertSessionHas('success', 'Đã nhập 3 học liệu.');

        $this->assertDatabaseHas('books', [
            'title' => 'New book',
            'category' => 'Debate',
            'isbn' => '9781111111111',
            'price' => 25000,
            'quantity' => 4,
            'description' => 'Description, with comma',
            'is_visible' => 1,
        ]);
        $this->assertDatabaseHas('books', [
            'id' => $existingBook->getKey(),
            'title' => 'Updated title',
            'price' => 50000,
            'quantity' => 8,
            'description' => 'Updated description',
            'is_visible' => 0,
            'cover' => 'covers/existing.jpg',
        ]);
        $this->assertDatabaseHas('books', [
            'title' => 'Book without ISBN',
            'isbn' => null,
            'is_visible' => 1,
        ]);
        $this->assertDatabaseCount('books', 3);
    }

    public function test_invalid_book_import_does_not_save_valid_rows_from_the_same_file(): void
    {
        $this->signInAsAdmin();
        $csv = "title,author,category,isbn,price,quantity,description,is_visible\n".
            "Valid book,Author,,,10,1,Description,1\n".
            "Invalid book,Author,,,-1,1,Description,1\n";

        $this->followingRedirects()
            ->from(route('admin.books.index'))
            ->post(route('admin.books.import'), [
                '_modal' => 'import-books-modal',
                'file' => UploadedFile::fake()->createWithContent('books.csv', $csv),
            ])
            ->assertOk()
            ->assertSee('Dòng 3:')
            ->assertSee('bootstrap.Modal.getOrCreateInstance(modal).show();', false);

        $this->assertDatabaseCount('books', 0);
    }

    public function test_book_import_rejects_duplicate_isbns_without_saving_any_rows(): void
    {
        $this->signInAsAdmin();
        $csv = "title,author,category,isbn,price,quantity,description,is_visible\n".
            "First book,Author,,9781111111111,10,1,,1\n".
            "Second book,Author,,9781111111111,20,2,,1\n";

        $this->from(route('admin.books.index'))
            ->post(route('admin.books.import'), [
                'file' => UploadedFile::fake()->createWithContent('books.csv', $csv),
            ])
            ->assertRedirect(route('admin.books.index'))
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('books', 0);
    }

    public function test_book_import_requires_an_admin_and_the_import_modal_is_available(): void
    {
        $this->post(route('admin.books.import'))
            ->assertRedirect(route('login'));

        $this->signInAsAdmin();

        $this->get(route('admin.books.index'))
            ->assertOk()
            ->assertSee('data-bs-target="#import-books-modal"', false)
            ->assertSee('id="import-books-modal"', false)
            ->assertSee(route('admin.books.import'), false)
            ->assertSee('title,author,category,isbn,price,quantity,description,is_visible');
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
