@extends('layouts.layout')

@section('content')
    <section class="admin-page">
        <div class="ic mt-3">
            <div class="ic-bar">
                <div class="ic-name">
                    <span class="ic-badge">
                        {!! $icons['layout-dashboard'] !!}
                    </span>
                    <h1>BẢNG ĐIỀU KHIỂN</h1>
                </div>                
            </div>
            @if (session('success'))
                <div class="ic-card" style="padding:12px 16px">{{ session('success') }}</div>
            @endif

        </div>

        <div class="admin-stat-grid">
            <a class="admin-stat-card" href="{{ route('admin.users.index') }}">
                <span>Người dùng</span>
                <strong>{{ $userCount }}</strong>
            </a>
            <a class="admin-stat-card" href="{{ route('admin.roles.index') }}">
                <span>Vai trò</span>
                <strong>{{ $roleCount }}</strong>
            </a>
            <a class="admin-stat-card" href="{{ route('admin.categories.index') }}">
                <span>Danh mục</span>
                <strong>{{ $categoryCount }}</strong>
            </a>
        </div>

        <div class="admin-menu-grid">
            <a class="admin-menu-card" href="{{ route('admin.users.index') }}">
                <strong>Quản lý người dùng</strong>
                <span>Tạo, sửa vai trò và khóa quyền truy cập tài khoản.</span>
            </a>
            <a class="admin-menu-card" href="{{ route('admin.roles.index') }}">
                <strong>Quản lý vai trò</strong>
                <span>Tạo và chỉnh sửa các vai trò trong hệ thống.</span>
            </a>
            <a class="admin-menu-card" href="{{ route('admin.categories.index') }}">
                <strong>Quản lý danh mục</strong>
                <span>Thêm, sửa hoặc xóa danh mục điều hướng.</span>
            </a>
            <a class="admin-menu-card" href="{{ route('admin.permissions.index') }}">
                <strong>Quản lý phân quyền</strong>
                <span>Gán danh mục cho từng vai trò bằng bảng phân quyền.</span>
            </a>
        </div>
    </section>
@endsection