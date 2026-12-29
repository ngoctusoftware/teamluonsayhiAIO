@extends('layouts.layout')
@section('content')
    <section class="admin-page admin-list-page">
        <div class="admin-page-header mt-3">
            <div>
                <h1>
                    <span class="admin-page-title-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3Z" /><path d="m9 12 2 2 4-4" /></svg>
                    </span>
                    <strong>QUẢN LÝ PHÂN QUYỀN</strong>
                </h1>
            </div>
            <div class="admin-toolbar">
                <div class="category-toolbar-desktop-actions">
                    <a class="admin-secondary-button" href="{{ route('admin.permissions.export') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>Export</a>
                    <button class="admin-secondary-button" type="button" data-bs-toggle="modal" data-bs-target="#import-permissions-modal"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>Import</button>
                </div>
                <div class="dropdown category-actions-dropdown">
                    <button class="admin-secondary-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Thao tác khác" title="Thao tác khác">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="1.5" /><circle cx="12" cy="12" r="1.5" /><circle cx="12" cy="19" r="1.5" /></svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="{{ route('admin.permissions.export') }}" title="Xuất danh sách phân quyền">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                            Export
                        </a>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#import-permissions-modal" title="Nhập danh sách phân quyền">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                            Import
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <form class="admin-filter-card" method="GET" action="{{ route('admin.permissions.index') }}">
            <div class="admin-filter-grid">
                <label>Tìm kiếm vai trò
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Tên hoặc slug vai trò">
                </label>
                <label>Tìm kiếm danh mục
                    <input type="search" name="category_search" value="{{ request('category_search') }}" placeholder="Tên hoặc slug danh mục">
                </label>
                <label>Mức phân quyền
                    <select name="coverage">
                        <option value="all" @selected(request('coverage', 'all') === 'all')>Tất cả</option>
                        <option value="full" @selected(request('coverage') === 'full')>Đầy đủ</option>
                        <option value="partial" @selected(request('coverage') === 'partial')>Một phần</option>
                        <option value="none" @selected(request('coverage') === 'none')>Chưa cấp quyền</option>
                    </select>
                </label>
            </div>
            <div class="admin-filter-actions">
                <button class="admin-primary-button" type="submit">Tìm kiếm</button>
                <a class="admin-secondary-button" href="{{ route('admin.permissions.index') }}">Xóa bộ lọc</a>
            </div>
        </form>

        <div class="admin-table-card">
            <!-- <div class="admin-table-meta"><span>{{ $roles->count() }} vai trò</span><span>{{ $categories->count() }} danh mục</span></div> -->
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Vai trò</th><th>Slug</th><th>Danh mục được cấp</th><th class="text-end">Thao tác</th></tr></thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr>
                                <td><div class="admin-primary-cell"><strong>{{ $role->name }}</strong><small>Quyền truy cập theo danh mục</small></div></td>
                                <td><code class="admin-code-chip">{{ $role->slug }}</code></td>
                                <td><span class="admin-role-chip">{{ $role->categories_count }} / {{ $categories->count() }} danh mục</span></td>
                                <td class="text-end">
                                    <button class="admin-icon-button admin-icon-button-settings" type="button" data-bs-toggle="modal" data-bs-target="#edit-permission-{{ $role->id }}" aria-label="Sửa phân quyền cho {{ $role->name }}" title="Sửa phân quyền">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h8m4 0h4M4 12h2m4 0h10M4 17h4m4 0h8" /><circle cx="14" cy="7" r="2" /><circle cx="8" cy="12" r="2" /><circle cx="10" cy="17" r="2" /></svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    @foreach ($roles as $role)
        <div class="modal fade admin-modal" id="edit-permission-{{ $role->id }}" tabindex="-1" aria-labelledby="edit-permission-title-{{ $role->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.permissions.update', $role) }}">@csrf @method('PATCH')
                <input type="hidden" name="_modal" value="edit-permission-{{ $role->id }}">
                <header class="modal-header admin-modal-header">
                    <div>                        
                        <h2 id="edit-permission-title-{{ $role->id }}">Phân quyền {{ $role->name }}</h2>
                    </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg></button></header>
                <div class="modal-body admin-modal-body">
                    <label class="admin-permission-select-all">
                        <input type="checkbox" data-permission-select-all>
                        <span data-permission-select-all-label>Chọn tất cả</span>
                    </label>
                    <div class="admin-permission-grid">
                        @foreach ($categories as $category)
                            <label class="admin-checkbox"><input type="checkbox" name="category_ids[]" value="{{ $category->id }}" data-permission-category @checked($role->categories->contains($category->id))><span>{{ $category->name }}</span></label>
                        @endforeach
                    </div>
                </div>
                <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Lưu phân quyền</button></footer>
            </form>
            </div>
        </div>
    @endforeach

    <div class="modal fade admin-modal" id="import-permissions-modal" tabindex="-1" aria-labelledby="import-permissions-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.permissions.import') }}" enctype="multipart/form-data">@csrf
            <input type="hidden" name="_modal" value="import-permissions-modal">
            <header class="modal-header admin-modal-header"><div><p class="admin-eyebrow">CSV · tối đa 10 MB</p><h2 id="import-permissions-title">Nhập phân quyền</h2></div><button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg></button></header>
            <div class="modal-body admin-modal-body">
                <p class="admin-import-help">Cột bắt buộc: <code>role_slug,category_slug,allowed</code>. allowed nhận 0 hoặc 1. Các vai trò có trong tệp sẽ được đồng bộ toàn bộ quyền; hãy dùng Export làm mẫu trước khi chỉnh.</p>
                <label class="admin-file-input">Chọn tệp CSV<input type="file" name="file" accept=".csv,.txt" required></label>
            </div>
            <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Nhập dữ liệu</button></footer>
        </form>
        </div>
    </div>
@endsection
