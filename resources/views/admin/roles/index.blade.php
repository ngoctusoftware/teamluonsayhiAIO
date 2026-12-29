@extends('layouts.layout')

@section('content')
    <section class="admin-page admin-list-page" data-bulk-delete data-bulk-label="vai trò">
        <form id="bulk-roles-form" method="POST" action="{{ route('admin.roles.bulk-destroy') }}"
            data-confirm-delete="Xóa các vai trò đã chọn?">
            @csrf @method('DELETE')
        </form>
        <div class="admin-page-header">
            <div>
                <h1>
                    <span class="admin-page-title-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 3 20 6v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3Z" />
                            <path d="m12 7 1.4 2.8 3.1.5-2.2 2.2.5 3.1-2.8-1.5-2.8 1.5.5-3.1-2.2-2.2 3.1-.5L12 7Z" />
                        </svg>
                    </span>
                    <strong>QUẢN LÝ VAI TRÒ</strong>
                </h1>
            </div>
            <div class="admin-toolbar">
                <button class="admin-secondary-button is-danger" type="submit" form="bulk-roles-form"
                    data-bulk-delete-button disabled>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                    </svg>
                    <span data-bulk-delete-label>Xóa đã chọn</span>
                </button>
                <div class="category-toolbar-desktop-actions">
                    <a class="admin-secondary-button" href="{{ route('admin.roles.export') }}"><svg viewBox="0 0 24 24"
                            aria-hidden="true">
                            <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" />
                        </svg>Export</a>
                    <button class="admin-secondary-button" type="button" data-bs-toggle="modal"
                        data-bs-target="#import-roles-modal"><svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" />
                        </svg>Import</button>
                    <button class="admin-primary-button" type="button" data-bs-toggle="modal"
                        data-bs-target="#create-role-modal" aria-label="Thêm vai trò" title="Thêm vai trò">
                        @isset($icons['plus'])
                            {!! $icons['plus'] !!}
                        @endisset
                    </button>
                </div>
                <div class="dropdown category-actions-dropdown">
                    <button class="admin-secondary-button" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="Thao tác khác" title="Thao tác khác">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="5" r="1.5" />
                            <circle cx="12" cy="12" r="1.5" />
                            <circle cx="12" cy="19" r="1.5" />
                        </svg>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="{{ route('admin.roles.export') }}" title="Xuất danh sách vai trò">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" />
                            </svg>
                            Export
                        </a>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal"
                            data-bs-target="#import-roles-modal" title="Nhập danh sách vai trò">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" />
                            </svg>
                            Import
                        </button>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal"
                            data-bs-target="#create-role-modal" title="Thêm vai trò">
                            @isset($icons['plus'])
                                {!! $icons['plus'] !!}
                            @endisset
                            Thêm vai trò
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <form class="admin-filter-card" method="GET" action="{{ route('admin.roles.index') }}">
            <div class="admin-filter-grid">
                <label>Tìm kiếm
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Tên hoặc slug">
                </label>
                <label>Người dùng
                    <select name="usage">
                        <option value="all" @selected(request('usage', 'all') === 'all')>Tất cả</option>
                        <option value="assigned" @selected(request('usage') === 'assigned')>Đang được gán</option>
                        <option value="unused" @selected(request('usage') === 'unused')>Chưa được gán</option>
                    </select>
                </label>
                <label>Danh mục
                    <select name="category_status">
                        <option value="all" @selected(request('category_status', 'all') === 'all')>Tất cả</option>
                        <option value="assigned" @selected(request('category_status') === 'assigned')>Đã được cấp</option>
                        <option value="unassigned" @selected(request('category_status') === 'unassigned')>Chưa được cấp
                        </option>
                    </select>
                </label>
            </div>
            <div class="admin-filter-actions">
                <button class="admin-primary-button" type="submit">Tìm kiếm</button>
                <a class="admin-secondary-button" href="{{ route('admin.roles.index') }}">Xóa bộ lọc</a>
            </div>
        </form>

        <div class="admin-table-card">
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="admin-select-column"><input type="checkbox" data-bulk-select-all aria-label="Chọn tất cả vai trò"></th>
                            <th>Vai trò</th>
                            <th>Slug</th>
                            <th>Người dùng</th>
                            <th>Danh mục được cấp</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td class="admin-select-column"><input type="checkbox" name="ids[]" value="{{ $role->id }}"
                                        form="bulk-roles-form" data-bulk-checkbox aria-label="Chọn vai trò {{ $role->name }}">
                                </td>
                                <td>
                                    <div class="admin-primary-cell"><strong>{{ $role->name }}</strong><small>Vai trò hệ
                                            thống</small></div>
                                </td>
                                <td><code class="admin-code-chip">{{ $role->slug }}</code></td>
                                <td>{{ number_format($role->users_count) }}</td>
                                <td>{{ number_format($role->categories_count) }}</td>
                                <td class="text-end">
                                    <div class="admin-actions">
                                        <button class="admin-icon-button" type="button" data-bs-toggle="modal"
                                            data-bs-target="#edit-role-{{ $role->id }}"
                                            aria-label="Sửa vai trò {{ $role->name }}" title="Sửa"><svg viewBox="0 0 24 24"
                                                aria-hidden="true">
                                                <path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z" />
                                            </svg></button>
                                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                            data-confirm-delete="Xóa vai trò này?">@csrf @method('DELETE')<button
                                                class="admin-icon-button is-danger" type="submit"
                                                aria-label="Xóa vai trò {{ $role->name }}" title="Xóa"><svg viewBox="0 0 24 24"
                                                    aria-hidden="true">
                                                    <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                                </svg></button></form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="admin-empty">Chưa có vai trò.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="admin-pagination">{{ $roles->links() }}</div>
        </div>
    </section>

    <div class="modal fade admin-modal" id="create-role-modal" tabindex="-1" aria-labelledby="create-role-title"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.roles.store') }}">@csrf
                <input type="hidden" name="_modal" value="create-role-modal">
                <header class="modal-header admin-modal-header">
                    <div>
                        <h2 id="create-role-title">Thêm vai trò</h2>
                    </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"
                            aria-hidden="true">
                            <path d="m7 7 10 10M17 7 7 17" />
                        </svg></button>
                </header>
                <div class="modal-body admin-modal-body admin-form-grid">
                    <label>Tên vai trò<input name="name"
                            value="{{ old('_modal') === 'create-role-modal' ? old('name') : '' }}" required
                            maxlength="100"></label>
                    <label>Slug<input name="slug" value="{{ old('_modal') === 'create-role-modal' ? old('slug') : '' }}"
                            maxlength="100"></label>
                </div>
                <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button"
                        data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Tạo vai
                        trò</button></footer>
            </form>
        </div>
    </div>

    @foreach ($roles as $role)
        <div class="modal fade admin-modal" id="edit-role-{{ $role->id }}" tabindex="-1"
            aria-labelledby="edit-role-title-{{ $role->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.roles.update', $role) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="_modal" value="edit-role-{{ $role->id }}">
                    <header class="modal-header admin-modal-header">
                        <div>
                            <h2 id="edit-role-title-{{ $role->id }}"><strong>Cập nhật vai trò</strong></h2>
                        </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"
                                aria-hidden="true">
                                <path d="m7 7 10 10M17 7 7 17" />
                            </svg></button>
                    </header>
                    <div class="modal-body admin-modal-body admin-form-grid">
                        <label>Tên vai trò<input name="name"
                                value="{{ old('_modal') === 'edit-role-' . $role->id ? old('name', $role->name) : $role->name }}"
                                required maxlength="100"></label>
                        <label>Slug<input name="slug"
                                value="{{ old('_modal') === 'edit-role-' . $role->id ? old('slug', $role->slug) : $role->slug }}"
                                maxlength="100"></label>
                    </div>
                    <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button"
                            data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Lưu thay
                            đổi</button></footer>
                </form>
            </div>
        </div>
    @endforeach

    <div class="modal fade admin-modal" id="import-roles-modal" tabindex="-1" aria-labelledby="import-roles-title"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.roles.import') }}"
                enctype="multipart/form-data">@csrf
                <input type="hidden" name="_modal" value="import-roles-modal">
                <header class="modal-header admin-modal-header">
                    <div>
                        <p class="admin-eyebrow">CSV · tối đa 10 MB</p>
                        <h2 id="import-roles-title">Nhập vai trò</h2>
                    </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"
                            aria-hidden="true">
                            <path d="m7 7 10 10M17 7 7 17" />
                        </svg></button>
                </header>
                <div class="modal-body admin-modal-body">
                    <p class="admin-import-help">Cột bắt buộc: <code>name,slug</code>. Vai trò có slug trùng sẽ được cập
                        nhật.</p><label class="admin-file-input">Chọn tệp CSV<input type="file" name="file"
                            accept=".csv,.txt" required></label>
                </div>
                <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button"
                        data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Nhập dữ
                        liệu</button></footer>
            </form>
        </div>
    </div>
@endsection