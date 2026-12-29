<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_visible' => $this->boolean('is_visible')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100', Rule::exists('books_categories', 'name')],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($this->route('book'))],
            'price' => ['required', 'integer', 'min:0', 'max:4000000000'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string', 'max:5000'],
            'is_visible' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'tên sách', 'author' => 'tác giả', 'category' => 'danh mục',
            'price' => 'giá', 'quantity' => 'số lượng', 'cover' => 'ảnh bìa', 'description' => 'mô tả',
        ];
    }
}
