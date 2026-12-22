@extends('layouts.layout')
@section('title', 'Quản lý sách')

@section('content')
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Quản lý sách</h1>
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary">Thêm sách</a>
        </div>

        <form method="GET" class="input-group mb-3">
            <input type="search" name="q" value="{{ $keyword }}" class="form-control"
                placeholder="Tìm theo tên sách, tác giả, ISBN">
            <button class="btn btn-outline-secondary">Tìm</button>
        </form>

    <div class="admin-table-card">
        <div class="admin-table-wrap">
            <table class="admin-table admin-category-table">
                <thead>
                    <tr>
                        <th class="admin-select-column"><input type="checkbox" data-bulk-select-all aria-label="Chọn tất cả danh mục"></th>
                        <th>Tên sách</th>
                        <th>Tác giả</th>
                        <th>Danh mục</th>
                        <th class="text-end">Giá</th>
                        <th class="text-end">SL</th>
                         <th class="text-end">Thao tác</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>
                                @if ($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="" width="40">
                                @endif
                            </td>
                            <td>{{ $book->title }}
                                <div class="small text-muted">{{ $book->isbn }}</div>
                            </td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->category }}</td>
                            <td class="text-end">{{ number_format($book->price, 0, ',', '.') }} ₫</td>
                            <td class="text-end">{{ $book->quantity }}</td>
                            <td>{{ $book->is_visible ? 'Hiển thị' : 'Ẩn' }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="d-inline"
                                    onsubmit="return confirm('Xoá cuốn sách này?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Xoá</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                {{ $keyword !== '' ? 'Không tìm thấy sách phù hợp.' : 'Chưa có sách. Bấm "Thêm sách" để bắt đầu.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $books->links('pagination::bootstrap-5') }}</div>
@endsection