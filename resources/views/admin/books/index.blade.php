@extends('layouts.layout')
@section('title', 'Quản lý học liệu')

@push('styles')
<style>
    .book-admin { display:grid; gap:18px; }
    .book-admin-header { display:flex; align-items:center; justify-content:space-between; gap:16px; }
    .book-admin-title { display:flex; align-items:center; gap:10px; margin:0; }
    .book-admin-title svg { width:24px; height:24px; color:#b50050; }
    .book-admin-actions { display:flex; flex-wrap:wrap; gap:8px; }
    .book-filter { display:grid; grid-template-columns:minmax(220px,2fr) repeat(3,minmax(140px,1fr)); gap:12px; align-items:end; padding:16px; }
    .book-filter label { display:grid; gap:7px; color:#77717b; font-size:.78rem; font-weight:800; }
    .book-filter input,.book-filter select { width:100%; height:42px; border:1px solid #dfdae1; border-radius:8px; background:#fff; padding:0 12px; }
    .book-filter-actions { display:flex; gap:8px; padding:0 16px 16px; }
    .book-cover-cell { display:flex; align-items:center; gap:12px; min-width:250px; }
    .book-cover { width:48px; height:64px; border-radius:7px; object-fit:cover; background:#f2edf0; border:1px solid #ebe5ea; }
    .book-cover-placeholder { display:grid; place-items:center; width:48px; height:64px; border-radius:7px; background:#f7eef3; color:#b50050; font-weight:800; }
    .book-primary-cell { display:grid; gap:3px; }
    .book-primary-cell small { color:#8c8690; }
    .book-status { display:inline-flex; align-items:center; gap:6px; border-radius:999px; padding:5px 9px; font-size:.73rem; font-weight:800; }
    .book-status.visible { background:#dcf5e8; color:#17603f; }
    .book-status.hidden { background:#f1edf2; color:#69616d; }
    .book-status-dot { width:7px; height:7px; border-radius:50%; background:currentColor; }
    .book-row-actions { display:flex; justify-content:flex-end; gap:6px; }
    .book-icon-button { display:grid; place-items:center; width:34px; height:34px; border:1px solid #e5dfe5; border-radius:8px; background:#fff; color:#6d6671; }
    .book-icon-button:hover { background:#fdf2f7; color:#b50050; }
    .book-icon-button svg { width:16px; height:16px; fill:none; stroke:currentColor; stroke-width:1.8; }
    .book-icon-button.is-danger { color:#be3b49; }
    @media(max-width:900px){ .book-filter{grid-template-columns:1fr 1fr}.book-admin-header{align-items:flex-start}.book-admin-actions{justify-content:flex-end} }
    @media(max-width:600px){ .book-filter{grid-template-columns:1fr}.book-admin-header{flex-direction:column}.book-admin-actions{width:100%;justify-content:flex-start}.book-filter-actions{flex-wrap:wrap} }
</style>
@endpush

@section('content')
<section class="admin-page admin-list-page book-admin" data-bulk-delete>
    <form id="bulk-books-form" method="POST" action="{{ route('admin.books.bulk-destroy') }}" onsubmit="return confirm('Xóa các học liệu đã chọn?')">
        @csrf @method('DELETE')
    </form>

    <header class="book-admin-header">
        <h1 class="book-admin-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V4H6.5A2.5 2.5 0 0 0 4 6.5v13Z"/><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/></svg>
            <strong>QUẢN LÝ HỌC LIỆU</strong>
        </h1>
        <div class="book-admin-actions">
            <button class="admin-secondary-button is-danger" type="submit" form="bulk-books-form" data-bulk-delete-button disabled>
                Xóa đã chọn
            </button>
            <a class="admin-secondary-button" href="{{ route('admin.books.export', request()->query()) }}">Export</a>
            <a class="admin-primary-button" href="{{ route('admin.books.create') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                Thêm học liệu
            </a>
        </div>
    </header>

    <form class="admin-filter-card" method="GET" action="{{ route('admin.books.index') }}">
        <div class="book-filter">
            <label>Tìm kiếm
                <input type="search" name="q" value="{{ $keyword }}" placeholder="Tên sách, tác giả hoặc ISBN">
            </label>
            <label>Danh mục
                <select name="category">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label>Trạng thái
                <select name="visibility">
                    <option value="all" @selected(request('visibility', 'all') === 'all')>Tất cả</option>
                    <option value="visible" @selected(request('visibility') === 'visible')>Đang hiển thị</option>
                    <option value="hidden" @selected(request('visibility') === 'hidden')>Đang ẩn</option>
                </select>
            </label>
            <label>Sắp xếp
                <select name="sort">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Mới nhất</option>
                    <option value="title" @selected(request('sort') === 'title')>Theo tên A → Z</option>
                    <option value="quantity" @selected(request('sort') === 'quantity')>Số lượng cao nhất</option>
                </select>
            </label>
        </div>
        <div class="book-filter-actions">
            <button class="admin-primary-button" type="submit">Tìm kiếm</button>
            <a class="admin-secondary-button" href="{{ route('admin.books.index') }}">Xóa bộ lọc</a>
        </div>
    </form>

    @if (session('success'))
        <div class="alert alert-success mb-0" role="status">{{ session('success') }}</div>
    @endif

    <div class="admin-table-card">
        <div class="admin-table-meta">
            <span>{{ $books->total() }} học liệu</span>
            <span>Trang {{ $books->currentPage() }}/{{ max($books->lastPage(), 1) }}</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="admin-select-column"><input type="checkbox" data-bulk-select-all aria-label="Chọn tất cả học liệu"></th>
                        <th>Học liệu</th>
                        <th>Tác giả</th>
                        <th>Danh mục</th>
                        <th class="text-end">Giá</th>
                        <th class="text-end">Số lượng</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="admin-select-column"><input type="checkbox" name="ids[]" value="{{ $book->id }}" form="bulk-books-form" data-bulk-checkbox aria-label="Chọn {{ $book->title }}"></td>
                            <td>
                                <div class="book-cover-cell">
                                    @if ($book->cover)
                                        <img class="book-cover" src="{{ asset('storage/'.$book->cover) }}" alt="Bìa {{ $book->title }}">
                                    @else
                                        <span class="book-cover-placeholder" aria-hidden="true">{{ mb_substr($book->title, 0, 1) }}</span>
                                    @endif
                                    <div class="book-primary-cell">
                                        <strong>{{ $book->title }}</strong>
                                        <small>{{ $book->isbn ?: 'Chưa có ISBN' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->category ?: 'Chưa phân loại' }}</td>
                            <td class="text-end">{{ number_format($book->price, 0, ',', '.') }} ₫</td>
                            <td class="text-end">{{ number_format($book->quantity, 0, ',', '.') }}</td>
                            <td>
                                <span class="book-status {{ $book->is_visible ? 'visible' : 'hidden' }}">
                                    <span class="book-status-dot"></span>{{ $book->is_visible ? 'Hiển thị' : 'Đang ẩn' }}
                                </span>
                            </td>
                            <td>
                                <div class="book-row-actions">
                                    <form method="POST" action="{{ route('admin.books.visibility', $book) }}">
                                        @csrf @method('PATCH')
                                        <button class="book-icon-button" type="submit" title="{{ $book->is_visible ? 'Ẩn học liệu' : 'Hiển thị học liệu' }}" aria-label="{{ $book->is_visible ? 'Ẩn' : 'Hiển thị' }} {{ $book->title }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </button>
                                    </form>
                                    <a class="book-icon-button" href="{{ route('admin.books.edit', $book) }}" title="Sửa" aria-label="Sửa {{ $book->title }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Xóa cuốn học liệu này?')">
                                        @csrf @method('DELETE')
                                        <button class="book-icon-button is-danger" type="submit" title="Xóa" aria-label="Xóa {{ $book->title }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m-9 0 1 13h12l1-13M10 11v5m4-5v5"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-5">Không tìm thấy học liệu phù hợp.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="admin-pagination">{{ $books->links('pagination::bootstrap-5') }}</div>
</section>
    @endsection

    @push('scripts')
    <script>
    (() => {
        const all = document.querySelector('[data-bulk-select-all]');
        const button = document.querySelector('[data-bulk-delete-button]');
        const checks = [...document.querySelectorAll('[data-bulk-checkbox]')];
        const sync = () => {
            const selected = checks.filter(check => check.checked).length;
            if (button) button.disabled = selected === 0;
            if (all) all.checked = checks.length > 0 && selected === checks.length;
        };
        all?.addEventListener('change', () => {
            checks.forEach(check => { check.checked = all.checked; });
            sync();
        });
        checks.forEach(check => check.addEventListener('change', sync));
        sync();
    })();
    </script>
    @endpush
