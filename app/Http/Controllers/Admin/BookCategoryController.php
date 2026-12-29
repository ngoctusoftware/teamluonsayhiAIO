<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookCategory;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookCategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'bail',
                'required',
                'string',
                'max:100',
                Rule::unique('books_categories', 'name'),
                function (string $attribute, mixed $value, Closure $fail): void {
                    $slug = Str::slug($value);

                    if ($slug === '' || BookCategory::query()->where('slug', $slug)->exists()) {
                        $fail('Tên danh mục này không thể tạo slug hợp lệ hoặc slug đã tồn tại.');
                    }
                },
            ],
            '_book_modal' => ['required', 'string', 'regex:/\A(?:create-book-modal|edit-book-modal-\d+)\z/'],
        ]);

        $category = BookCategory::query()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()
            ->route('admin.books.index', ['modal' => $validated['_book_modal']])
            ->with('success', 'Đã tạo danh mục kho học liệu.')
            ->with('created_book_category', $category->name);
    }
}
