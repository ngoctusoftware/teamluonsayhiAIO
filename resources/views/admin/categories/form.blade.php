@extends('layouts.layout')

@section('content')
    <section class="admin-page admin-form-page">
        <div class="admin-page-header">
            <div><p class="admin-eyebrow">Quản lý danh mục</p><h1>{{ isset($category) ? 'Cập nhật danh mục' : 'Thêm danh mục' }}</h1></div>
            <a class="admin-secondary-button" href="{{ route('admin.categories.index') }}">Quay lại</a>
        </div>
        <form class="admin-form" method="POST" action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf @if(isset($category)) @method('PUT') @endif
            <div class="admin-form-grid">
                <label>Tên danh mục
                    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required maxlength="100">
                </label>
                <label>Slug
                    <input type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" maxlength="100" placeholder="Tự động tạo nếu để trống">
                </label>
                <label>Icon
                    <input type="text" name="icon" value="{{ old('icon', $category->icon ?? '') }}" maxlength="50" placeholder="Ví dụ: settings">
                </label>
            </div>
            <button class="admin-primary-button" type="submit">{{ isset($category) ? 'Cập nhật' : 'Tạo danh mục' }}</button>
        </form>
    </section>
@endsection
