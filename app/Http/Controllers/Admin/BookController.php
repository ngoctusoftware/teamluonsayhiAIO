<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\Books;
use App\Models\Icon;
use App\Support\AdminCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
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
        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);
        $icons = $iconRecords->pluck('img_url', 'name')->all();
        $categories = Books::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.books.index', compact('books', 'keyword', 'icons', 'categories'));
    }

    public function create()
    {
        return view('admin.books.form', ['book' => new Books(['is_visible' => true])]);
    }

    public function store(BookRequest $request)
    {
        $data = $request->validated();
        unset($data['cover']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Books::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Đã thêm sách.');
    }

    public function edit(Books $book)
    {
        return view('admin.books.form', compact('book'));
    }

    public function update(BookRequest $request, Books $book)
    {
        $data = $request->validated();
        unset($data['cover']);
        $oldCover = $book->cover;

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        if (isset($data['cover']) && $oldCover) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()->route('admin.books.index')->with('success', 'Đã cập nhật sách.');
    }

    public function destroy(Books $book)
    {
        $book->delete();

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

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

        $books = Books::query()->whereKey($validated['ids'])->get();
        foreach ($books as $book) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
        }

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
}
