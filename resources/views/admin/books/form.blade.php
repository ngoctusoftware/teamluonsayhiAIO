@extends('admin.layout')
@section('title', $book->exists ? 'Sửa sách' : 'Thêm sách')

@section('content')
<h1 class="h3 mb-3">{{ $book->exists ? 'Sửa sách' : 'Thêm sách' }}</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" enctype="multipart/form-data" class="row g-3 bg-white border rounded p-3"
      action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}">
    @csrf
    @if ($book->exists) @method('PUT') @endif

    @foreach ([
        'title' => ['Tên sách', 'text'], 'author' => ['Tác giả', 'text'],
        'category' => ['Danh mục', 'text'], 'isbn' => ['ISBN', 'text'],
        'price' => ['Giá (VNĐ)', 'number'], 'quantity' => ['Số lượng', 'number'],
    ] as $name => [$label, $type])
        <div class="col-md-6">
            <label class="form-label" for="{{ $name }}">{{ $label }}</label>
            <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" class="form-control"
                   value="{{ old($name, $book->$name) }}" @if ($type === 'number') min="0" @endif
                   @required(in_array($name, ['title', 'author', 'price', 'quantity']))>
        </div>
    @endforeach

    <div class="col-12">
        <label class="form-label" for="cover">Ảnh bìa (tối đa 2MB)</label>
        <input type="file" id="cover" name="cover" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        @if ($book->cover)
            <img src="{{ asset('storage/' . $book->cover) }}" alt="Bìa hiện tại" width="80" class="mt-2">
        @endif
    </div>

    <div class="col-12">
        <label class="form-label" for="description">Mô tả</label>
        <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $book->description) }}</textarea>
    </div>

    <div class="col-12 form-check ms-2">
        <input type="checkbox" id="is_visible" name="is_visible" value="1" class="form-check-input"
               @checked(old('_token') ? old('is_visible') : $book->is_visible)>
        <label class="form-check-label" for="is_visible">Hiển thị sách</label>
    </div>

    <div class="col-12">
        <button class="btn btn-primary">Lưu sách</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-link">Huỷ</a>
    </div>
</form>
@endsection
