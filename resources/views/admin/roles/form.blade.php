@extends('layouts.layout')

@section('content')
    <section class="admin-page admin-form-page">
        <div class="admin-page-header">
            <div><p class="admin-eyebrow">Quản lý vai trò</p><h1>{{ isset($role) ? 'Cập nhật vai trò' : 'Thêm vai trò' }}</h1></div>
            <a class="admin-secondary-button" href="{{ route('admin.roles.index') }}">Quay lại</a>
        </div>
        <form class="admin-form" method="POST" action="{{ isset($role) ? route('admin.roles.update', $role) : route('admin.roles.store') }}">
            @csrf @if(isset($role)) @method('PUT') @endif
            <div class="admin-form-grid">
                <label>Tên vai trò
                    <input type="text" name="name" value="{{ old('name', $role->name ?? '') }}" required maxlength="100">
                </label>
                <label>Slug
                    <input type="text" name="slug" value="{{ old('slug', $role->slug ?? '') }}" maxlength="100" placeholder="Tự động tạo nếu để trống">
                </label>
            </div>
            <button class="admin-primary-button" type="submit">{{ isset($role) ? 'Cập nhật' : 'Tạo vai trò' }}</button>
        </form>
    </section>
@endsection
