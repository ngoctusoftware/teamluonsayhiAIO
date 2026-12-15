@extends('layouts.layout')

@section('content')
    <section class="admin-page">
        <div class="admin-page-header">
            <div><p class="admin-eyebrow">Quản trị</p><h1>Quản lý danh mục</h1></div>
            <a class="admin-primary-button" href="{{ route('admin.categories.create') }}">Thêm danh mục</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Vị trí</th><th>Tên danh mục</th><th>Slug</th><th>Icon</th><th>Số vai trò</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->position }}</td><td>{{ $category->name }}</td><td><code>{{ $category->slug }}</code></td><td>{{ $category->icon ?: '—' }}</td><td>{{ $category->roles_count }}</td>
                            <td class="text-end">
                                <div class="admin-actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}">Sửa</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Xóa danh mục này?')">
                                        @csrf @method('DELETE') <button type="submit">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="admin-empty">Chưa có danh mục.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </section>
@endsection
