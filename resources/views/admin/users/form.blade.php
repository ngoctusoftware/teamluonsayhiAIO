@extends('layouts.layout')

@section('content')
    <section class="admin-page admin-form-page">
        <div class="admin-page-header">
            <div>
                <p class="admin-eyebrow">Quản lý người dùng</p>
                <h1>{{ isset($user) ? 'Cập nhật người dùng' : 'Thêm người dùng' }}</h1>
            </div>
            <a class="admin-secondary-button" href="{{ route('admin.users.index') }}">Quay lại</a>
        </div>

        <form class="admin-form" method="POST" action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if (isset($user))
                @method('PUT')
            @endif
            <div class="admin-form-grid">
                <label>Họ tên
                    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required maxlength="100">
                </label>
                <label>Email
                    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required maxlength="255">
                </label>
                <label>Mật khẩu {{ isset($user) ? '(để trống nếu không đổi)' : '' }}
                    <input type="password" name="password" @unless(isset($user)) required @endunless minlength="8">
                </label>
                <label>Vai trò
                    <select name="role_id">
                        <option value="">Chưa gán</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id', $user->role_id ?? '') === (string) $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="admin-checkbox">
                <input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $user->is_admin ?? false))>
                <span>Tài khoản quản trị</span>
            </label>
            <button class="admin-primary-button" type="submit">{{ isset($user) ? 'Cập nhật' : 'Tạo người dùng' }}</button>
        </form>
    </section>
@endsection
