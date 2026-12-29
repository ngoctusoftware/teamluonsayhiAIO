@extends('layouts.layout')
@section('title', 'Quản lý học liệu')

@push('styles')
<style>
    .book-admin { display:grid; gap:14px; }
    .book-filter { display:grid; grid-template-columns:minmax(220px,2fr) repeat(3,minmax(140px,1fr)); gap:10px; align-items:end; padding:0; min-width:0; }
    .book-filter label { display:grid; gap:5px; color:#77717b; font-size:.75rem; font-weight:750; }
    .book-filter input,.book-filter select { width:100%; height:40px; box-sizing:border-box; border:1px solid #dfdae1; border-radius:8px; background:#fff; padding:0 10px; }
    .book-filter-actions { display:grid; grid-template-columns:repeat(2,minmax(96px,1fr)); justify-content:end; gap:8px; padding:0; }
    .book-filter-actions > .admin-primary-button,.book-filter-actions > .admin-secondary-button { width:100%; height:40px; box-sizing:border-box; padding:7px 11px; border-radius:8px; font-size:.78rem; }
    @media(max-width:1230px){ .book-admin .admin-filter-card{grid-template-columns:minmax(0,1fr) 220px}.book-filter{grid-template-columns:repeat(4,minmax(0,1fr))} }
    .book-admin .admin-table-card { border-color:#eee3e9; border-radius:12px; box-shadow:0 8px 22px #39263308; }
    .book-admin .admin-table td { vertical-align:middle; }
    .book-cover-cell { display:flex; align-items:center; gap:12px; min-width:250px; }
    .book-cover { width:48px; height:64px; border-radius:7px; object-fit:cover; background:#f2edf0; border:1px solid #ebe5ea; }
    .book-cover-placeholder { display:grid; place-items:center; width:48px; height:64px; border-radius:7px; background:#f7eef3; color:#b50050; font-weight:800; }
    .book-primary-cell { display:grid; gap:3px; }
    .book-primary-cell small { color:#8c8690; }
    .book-status { display:inline-flex; align-items:center; gap:6px; border:0; border-radius:999px; padding:5px 9px; font-size:.73rem; font-weight:800; cursor:pointer; }
    .book-status.visible { background:#dcf5e8; color:#17603f; }
    .book-status.hidden { background:#f1edf2; color:#69616d; }
    .book-status svg { width:16px; height:16px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
    @media(max-width:968px){
        .book-admin .admin-filter-card{grid-template-columns:minmax(0,1fr)}
        .book-filter{grid-template-columns:repeat(2,minmax(0,1fr))}
        .book-filter-actions{grid-template-columns:repeat(2,minmax(0,1fr));justify-content:stretch}
    }
    @media(max-width:680px){
        .book-filter{grid-template-columns:minmax(0,1fr)}
        .book-filter-actions{grid-template-columns:repeat(2,minmax(0,1fr))}
    }
</style>
@endpush

@section('content')
<section class="admin-page admin-list-page book-admin" data-bulk-delete data-bulk-label="học liệu">
    <form id="bulk-books-form" method="POST" action="{{ route('admin.books.bulk-destroy') }}" onsubmit="return confirm('Xóa các học liệu đã chọn?')">
        @csrf @method('DELETE')
    </form>

    <header class="admin-page-header">
        <h1>
            <span class="admin-page-title-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V4H6.5A2.5 2.5 0 0 0 4 6.5v13Z"/><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/></svg>
            </span>
            <strong>QUẢN LÝ HỌC LIỆU</strong>
        </h1>
        <div class="admin-toolbar">
            <button class="admin-secondary-button is-danger" type="submit" form="bulk-books-form" data-bulk-delete-button disabled>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" /></svg>
                <span data-bulk-delete-label>Xóa đã chọn</span>
            </button>
            <div class="category-toolbar-desktop-actions">
                <a class="admin-secondary-button" href="{{ route('admin.books.export', request()->query()) }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                    Export
                </a>
                <button class="admin-secondary-button" type="button" data-bs-toggle="modal" data-bs-target="#import-books-modal">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                    Import
                </button>
                <button class="admin-primary-button" type="button" data-bs-toggle="modal" data-bs-target="#create-book-modal" aria-label="Thêm học liệu" title="Thêm học liệu">
                    @isset($icons['plus'])
                        {!! $icons['plus'] !!}
                    @endisset
                </button>
            </div>
            <div class="dropdown category-actions-dropdown">
                <button class="admin-secondary-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Thao tác khác" title="Thao tác khác">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="1.5" /><circle cx="12" cy="12" r="1.5" /><circle cx="12" cy="19" r="1.5" /></svg>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('admin.books.export', request()->query()) }}" title="Xuất danh sách học liệu">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                        Export
                    </a>
                    <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#import-books-modal" title="Nhập danh sách học liệu">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                        Import
                    </button>
                    <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#create-book-modal" title="Thêm học liệu">
                        @isset($icons['plus'])
                            {!! $icons['plus'] !!}
                        @endisset
                        Thêm học liệu
                    </button>
                </div>
            </div>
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
                        <th class="text-end" width="50px">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td class="admin-select-column"><input type="checkbox" name="ids[]" value="{{ $book->id }}" form="bulk-books-form" data-bulk-checkbox aria-label="Chọn {{ $book->title }}"></td>
                            <td>
                                <div class="book-cover-cell">
                                    @if ($book->cover)
                                        <img class="book-cover" src="{{ $book->coverUrl() }}" alt="Bìa {{ $book->title }}">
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
                                <form method="POST" action="{{ route('admin.books.visibility', $book) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="book-status {{ $book->is_visible ? 'visible' : 'hidden' }}"
                                        aria-label="{{ $book->is_visible ? 'Đang hiển thị' : 'Đang ẩn' }}"
                                        title="{{ $book->is_visible ? 'Ẩn học liệu' : 'Hiển thị học liệu' }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                            @if ($book->is_visible)
                                                <circle cx="12" cy="12" r="3" />
                                            @else
                                                <path d="m3 3 18 18" />
                                            @endif
                                        </svg>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <button class="admin-icon-button" type="button" data-bs-toggle="modal" data-bs-target="#edit-book-modal-{{ $book->id }}" title="Sửa" aria-label="Sửa {{ $book->title }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>
                                    </button>
                                    <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Xóa cuốn học liệu này?')">
                                        @csrf @method('DELETE')
                                        <button class="admin-icon-button is-danger" type="submit" title="Xóa" aria-label="Xóa {{ $book->title }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/></svg>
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

@include('admin.books.form', ['book' => $newBook, 'bookCategories' => $bookCategories])
@foreach ($books as $book)
    @include('admin.books.form', ['book' => $book, 'bookCategories' => $bookCategories])
@endforeach
@if ($modalBook && !$books->getCollection()->contains('id', $modalBook->id))
    @include('admin.books.form', ['book' => $modalBook, 'bookCategories' => $bookCategories])
@endif
@include('admin.books.category-form')

<div class="modal fade admin-modal" id="import-books-modal" tabindex="-1" aria-labelledby="import-books-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.books.import') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_modal" value="import-books-modal">
            <header class="modal-header admin-modal-header">
                <div>                    
                    <h2 id="import-books-title">Nhập kho học liệu</h2>
                </div>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg>
                </button>
            </header>
            <div class="modal-body admin-modal-body">
                <p class="admin-import-help">
                    Cột bắt buộc: <code>Tiêu đề,Tác giả,Danh mục,ISBN,Giá,Số lượng,Mô tả,Hiển thị</code>.
                    Để trống danh mục, ISBN hoặc mô tả nếu không có. ISBN trùng sẽ cập nhật học liệu hiện có;
                    dòng không có ISBN sẽ tạo mới. Cột Hiển thị nhận 0 hoặc 1.
                </p>
                <a class="admin-secondary-button mb-3" href="{{ route('admin.books.import-template') }}">
                    Tải mẫu nhập học liệu
                </a>
                <label class="admin-file-input">Chọn tệp CSV<input type="file" name="file" accept=".csv,.txt" required></label>
                @error('file')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <footer class="modal-footer admin-modal-footer">
                <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                <button class="admin-primary-button" type="submit">Nhập dữ liệu</button>
            </footer>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @if (($errors->any() && filled(old('_modal'))) || request()->filled('modal'))
        <script>
            window.addEventListener('load', () => {
                const modalId = @json(old('_modal') ?: request()->query('modal'));
                const modal = document.getElementById(modalId);
                if (window.bootstrap && modal) {
                    window.bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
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
