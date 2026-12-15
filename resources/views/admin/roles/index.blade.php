@extends('layouts.layout')

@section('content')
    <section class="admin-page">
        <div class="admin-page-header">
            <div><p class="admin-eyebrow">Quản trị</p><h1>Quản lý vai trò</h1></div>
            <a class="admin-primary-button" href="{{ route('admin.roles.create') }}">Thêm vai trò</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Tên vai trò</th><th>Slug</th><th>Người dùng</th><th>Danh mục</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>{{ $role->name }}</td><td><code>{{ $role->slug }}</code></td><td>{{ $role->users_count }}</td><td>{{ $role->categories_count }}</td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <a href="{{ route('admin.roles.edit', $role) }}">Sửa</a>
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Xóa vai trò này?')">
                                        @csrf @method('DELETE') <button type="submit">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-empty">Chưa có vai trò.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $roles->links() }}
    </section>
@endsection
