@extends('layouts.layout')
@section('title', $book->exists ? 'Sửa sách' : 'Thêm sách')

@section('content')
@push('styles')
<style>
    .book-form-page{max-width:1050px;margin:auto}
    .book-form-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
    .book-form-header h1{display:flex;align-items:center;gap:10px;margin:0;font-size:1.35rem}
    .book-form-grid{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:18px}
    .book-form-card{border:1px solid #e8e4e8;border-radius:12px;background:#fff;padding:22px}
    .book-fields{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .book-field{display:grid;gap:7px;color:#67616a;font-size:.78rem;font-weight:800}
    .book-field.full{grid-column:1/-1}
    .book-field input,.book-field textarea{width:100%;border:1px solid #ddd7df;border-radius:8px;background:#fff;padding:10px 12px;font-size:.9rem;font-weight:500}
    .book-field textarea{resize:vertical;min-height:120px}
    .book-field input:focus,.book-field textarea:focus{border-color:#b50050;outline:3px solid #b5005012}
    .book-preview-card{border:1px solid #e8e4e8;border-radius:12px;background:#fff;padding:16px;height:max-content}
    .book-preview-stage{display:grid;place-items:center;min-height:330px;margin-top:12px;border-radius:10px;background:#f8f5f7;overflow:hidden}
    .book-preview-stage img{width:100%;max-height:360px;object-fit:cover}
    .book-preview-placeholder{display:grid;place-items:center;width:150px;height:210px;border-radius:8px;background:#fff;border:1px dashed #d8cfd6;color:#a39aa3;text-align:center;padding:20px}
    .book-form-actions{display:flex;justify-content:flex-end;gap:8px;grid-column:1/-1;margin-top:2px}
    @media(max-width:800px){.book-form-grid{grid-template-columns:1fr}.book-preview-card{order:-1}.book-preview-stage{min-height:220px}.book-preview-stage img{max-height:260px}}
    @media(max-width:600px){.book-fields{grid-template-columns:1fr}.book-field.full{grid-column:auto}}
</style>
@endpush
<div class="book-form-page">
<header class="book-form-header">
    <h1><strong>{{ $book->exists ? 'SỬA HỌC LIỆU' : 'THÊM HỌC LIỆU' }}</strong></h1>
    <a class="admin-secondary-button" href="{{ route('admin.books.index') }}">Quay lại</a>
</header>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" enctype="multipart/form-data" class="row g-3 bg-white border rounded p-3"
      action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
    @csrf
    @if ($book->exists) @method('PUT') @endif

    <div class="book-form-grid">
        <div class="book-form-card">
            <div class="book-fields">
                <label class="book-field" for="title">Tên học liệu *
                    <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required>
                </label>
                <label class="book-field" for="author">Tác giả *
                    <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required>
                </label>
                <label class="book-field" for="category">Danh mục
                    <input type="text" id="category" name="category" value="{{ old('category', $book->category) }}" placeholder="Ví dụ: Debate Pro Junior">
                </label>
                <label class="book-field" for="isbn">ISBN
                    <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}">
                </label>
                <label class="book-field" for="price">Giá (VNĐ) *
                    <input type="number" id="price" name="price" min="0" value="{{ old('price', $book->price) }}" required>
                </label>
                <label class="book-field" for="quantity">Số lượng *
                    <input type="number" id="quantity" name="quantity" min="0" value="{{ old('quantity', $book->quantity) }}" required>
                </label>
                <label class="book-field full" for="description">Mô tả
                    <textarea id="description" name="description" rows="5">{{ old('description', $book->description) }}</textarea>
                </label>
                <label class="book-field full" for="is_visible">
                    <span><input type="checkbox" id="is_visible" name="is_visible" value="1" @checked(old('_token') ? old('is_visible') : $book->is_visible)> Hiển thị trong kho học liệu</span>
                </label>
            </div>
        </div>
        <aside class="book-preview-card">
            <strong>Ảnh bìa</strong>
            <div class="book-preview-stage" id="book-preview-stage">
                @if ($book->cover)
                    <img src="{{ asset('storage/'.$book->cover) }}" alt="Bìa hiện tại">
                @else
                    <div class="book-preview-placeholder" id="book-preview-placeholder">Chưa có ảnh bìa</div>
                @endif
            </div>
            <label class="book-field mt-3" for="cover">Tải ảnh (tối đa 2MB)
                <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp">
            </label>
        </aside>
        <div class="book-form-actions">
            <a href="{{ route('admin.books.index') }}" class="admin-secondary-button">Hủy</a>
            <button class="admin-primary-button" type="submit">Lưu học liệu</button>
        </div>
    </div>
</form>
</div>

@push('scripts')
<script>
(() => {
    const input = document.getElementById('cover');
    const stage = document.getElementById('book-preview-stage');
    input?.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        stage.querySelectorAll('img').forEach(img => img.remove());
        const placeholder = stage.querySelector('.book-preview-placeholder');
        placeholder?.remove();
        const image = document.createElement('img');
        image.src = url;
        image.alt = 'Xem trước ảnh bìa';
        stage.appendChild(image);
    });
})();
</script>
@endpush
@endsection
