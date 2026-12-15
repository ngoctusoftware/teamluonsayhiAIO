@extends('layouts.layout')

@section('content')
    <section class="admin-page">
        <div class="admin-page-header">
            <div>
                <p class="admin-eyebrow">Quản trị</p>
                <h1>Quản lý người dùng</h1>
            </div>
            <a class="admin-primary-button" href="{{ route('admin.users.create') }}">Thêm người dùng</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Tên</th><th>Email</th><th>Vai trò</th><th>Quản trị</th><th class="text-end">Thao tác</th></tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role?->name ?? 'Chưa gán' }}</td>
                            <td><span class="admin-badge {{ $user->is_admin ? 'is-active' : '' }}">{{ $user->is_admin ? 'Có' : 'Không' }}</span></td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <a href="{{ route('admin.users.edit', $user) }}">Sửa</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user)}}" onsubmit="return confirm('Xóa người dùng này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-empty">Chưa có người dùng.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </section>
@endsection
