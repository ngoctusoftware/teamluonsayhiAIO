<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\BookCategory;
use App\Models\Books;
use App\Support\AdminCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'visibility' => ['nullable', Rule::in(['all', 'visible', 'hidden'])],
            'sort' => ['nullable', Rule::in(['latest', 'title', 'quantity'])],
        ]);

        $keyword = trim($validated['q'] ?? '');
        $query = Books::query()->search($keyword);

        if (filled($validated['category'] ?? null)) {
            $query->where('category', $validated['category']);
        }
        if (($validated['visibility'] ?? 'all') === 'visible') {
            $query->where('is_visible', true);
        } elseif (($validated['visibility'] ?? 'all') === 'hidden') {
            $query->where('is_visible', false);
        }

        $query = match ($validated['sort'] ?? 'latest') {
            'title' => $query->orderBy('title'),
            'quantity' => $query->orderByDesc('quantity')->orderBy('title'),
            default => $query->latest('id'),
        };

        $books = $query->paginate(15)->withQueryString();
        $icons = $this->get_data_icon();
        $bookCategories = BookCategory::query()->orderBy('sort_order')->orderBy('name')->get();
        $categories = Books::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        $modalBook = null;
        $modal = $request->query('modal');

        if (is_string($modal) && preg_match('/\Aedit-book-modal-(\d+)\z/', $modal, $matches) === 1) {
            $modalBook = Books::find($matches[1]);
        }

        $newBook = new Books(['is_visible' => true]);

        return view('admin.books.index', compact(
            'books',
            'keyword',
            'icons',
            'categories',
            'bookCategories',
            'newBook',
            'modalBook',
        ));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.books.index', ['modal' => 'create-book-modal']);
    }

    public function store(BookRequest $request)
    {
        $data = $request->validated();
        unset($data['cover']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->storeCover($request->file('cover'));
        }

        Books::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Đã thêm sách.');
    }

    public function edit(Books $book): RedirectResponse
    {
        return redirect()->route('admin.books.index', ['modal' => 'edit-book-modal-'.$book->id]);
    }

    public function update(BookRequest $request, Books $book)
    {
        $data = $request->validated();
        unset($data['cover']);
        $oldCover = $book->cover;

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->storeCover($request->file('cover'));
        }

        $book->update($data);

        if (isset($data['cover']) && $oldCover) {
            $this->deleteCover($oldCover);
        }

        return redirect()->route('admin.books.index')->with('success', 'Đã cập nhật sách.');
    }

    public function destroy(Books $book)
    {
        $book->delete();

        return back()->with('success', 'Đã xoá sách.');
    }

    public function toggleVisibility(Books $book): RedirectResponse
    {
        $book->update(['is_visible' => ! $book->is_visible]);

        return back()->with('success', $book->is_visible ? 'Đã hiển thị sách.' : 'Đã ẩn sách.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', Rule::exists('books', 'id')],
        ]);

        $count = Books::query()->whereKey($validated['ids'])->delete();

        return back()->with('success', "Đã xoá {$count} sách.");
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'visibility' => ['nullable', Rule::in(['all', 'visible', 'hidden'])],
        ]);

        $query = Books::query()->search(trim($validated['q'] ?? ''));
        if (filled($validated['category'] ?? null)) {
            $query->where('category', $validated['category']);
        }

        if (($validated['visibility'] ?? 'all') === 'visible') {
            $query->where('is_visible', true);
        } elseif (($validated['visibility'] ?? 'all') === 'hidden') {
            $query->where('is_visible', false);
        }

        $books = $query->orderBy('title')->cursor();

        return AdminCsv::download('hoc-lieu.csv', [
            'title', 'author', 'category', 'isbn', 'price', 'quantity', 'description', 'is_visible',
        ], $books->map(static fn (Books $book): array => [
            $book->title,
            $book->author,
            $book->category ?? '',
            $book->isbn ?? '',
            $book->price,
            $book->quantity,
            $book->description ?? '',
            $book->is_visible ? '1' : '0',
        ]));
    }

    public function importTemplate(): StreamedResponse
    {
        return AdminCsv::download('mau-nhap-hoc-lieu.csv', [
            'Tiêu đề',
            'Tác giả',
            'Danh mục',
            'ISBN',
            'Giá',
            'Số lượng',
            'Mô tả',
            'Hiển thị',
        ], []);
    }

    private function storeCover(UploadedFile $cover): string
    {
        $directory = Storage::disk('public_assets')->path('img/books');

        if (! File::isDirectory($directory)) {
            File::ensureDirectoryExists($directory, 0775);
        }

        if (! File::isDirectory($directory) || ! File::chmod($directory, 0775)) {
            throw new RuntimeException('Unable to prepare the book image directory for upload.');
        }

        $path = $cover->store('img/books', 'public_assets');

        if ($path === false) {
            throw ValidationException::withMessages([
                'cover' => 'Không thể lưu ảnh bìa. Vui lòng thử lại.',
            ]);
        }

        return $path;
    }

    private function deleteCover(string $coverPath): void
    {
        if (str_starts_with($coverPath, 'img/books/')) {
            Storage::disk('public_assets')->delete('img/books/'.basename($coverPath));
        } elseif (str_starts_with($coverPath, 'covers/')) {
            Storage::disk('public')->delete($coverPath);
        }
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:10240'],
        ]);
        $rows = AdminCsv::parse($validated['file'], [
            'title', 'author', 'category', 'isbn', 'price', 'quantity', 'description', 'is_visible',
        ], [
            'title' => ['Tiêu đề'],
            'author' => ['Tác giả'],
            'category' => ['Danh mục'],
            'isbn' => ['ISBN'],
            'price' => ['Giá'],
            'quantity' => ['Số lượng'],
            'description' => ['Mô tả'],
            'is_visible' => ['Hiển thị'],
        ]);
        $validatedRows = [];
        $errors = [];
        $seenIsbns = [];

        foreach ($rows as $index => $row) {
            $row['category'] = $row['category'] === '' ? null : $row['category'];
            $row['isbn'] = $row['isbn'] === '' ? null : $row['isbn'];
            $row['description'] = $row['description'] === '' ? null : $row['description'];

            if ($row['isbn'] !== null) {
                $normalizedIsbn = strtolower($row['isbn']);

                if (isset($seenIsbns[$normalizedIsbn])) {
                    $errors[] = 'Dòng '.($index + 2).': ISBN bị lặp trong tệp.';

                    continue;
                }

                $seenIsbns[$normalizedIsbn] = true;
            }

            $book = $row['isbn'] === null
                ? null
                : Books::query()->where('isbn', $row['isbn'])->first();
            $validator = Validator::make($row, [
                'title' => ['required', 'string', 'max:255'],
                'author' => ['required', 'string', 'max:255'],
                'category' => ['nullable', 'string', 'max:100'],
                'isbn' => [
                    'nullable',
                    'string',
                    'max:20',
                    Rule::unique('books', 'isbn')->ignore($book?->getKey()),
                ],
                'price' => ['required', 'integer', 'min:0', 'max:4000000000'],
                'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
                'description' => ['nullable', 'string', 'max:5000'],
                'is_visible' => ['required', Rule::in(['0', '1'])],
            ]);

            if ($validator->fails()) {
                $errors[] = 'Dòng '.($index + 2).': '.$validator->errors()->first();

                continue;
            }

            $validatedRows[] = [$validator->validated(), $book];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => implode(' ', $errors)]);
        }

        DB::transaction(function () use ($validatedRows): void {
            foreach ($validatedRows as [$row, $book]) {
                $row['is_visible'] = $row['is_visible'] === '1';

                if ($book !== null) {
                    $book->fill($row)->save();

                    continue;
                }

                Books::query()->create($row);
            }
        });

        return redirect()->route('admin.books.index')->with('success', 'Đã nhập '.count($validatedRows).' học liệu.');
    }
}
