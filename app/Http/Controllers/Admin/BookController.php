<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Models\Books;
use App\Models\Icon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim($request->string('q')->toString());
        $books = Books::search($keyword)->latest('id')->paginate(15)->withQueryString();
        $iconRecords = Icon::query()->orderBy('name')->get(['name', 'img_url']);
        $icons = $iconRecords->pluck('img_url', 'name')->all(); 
        return view('admin.books.index', compact('books', 'keyword', 'icons'));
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
}
