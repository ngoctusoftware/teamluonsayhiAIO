@extends('layouts.layout')

@section('content')
    <section class="admin-page admin-list-page" data-bulk-delete data-bulk-label="người dùng">
        <form id="bulk-users-form" method="POST" action="{{ route('admin.users.bulk-destroy') }}"
            data-confirm-delete="Xóa các người dùng đã chọn?">
            @csrf @method('DELETE')
        </form>
        <div class="admin-page-header">
            <div>
                <h1>
                    <span class="admin-page-title-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" /><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" /></svg>
                    </span>
                    <strong>QUẢN LÝ NGƯỜI DÙNG</strong>
                </h1>
            </div>
            <div class="admin-toolbar">
                <button class="admin-secondary-button is-danger" type="submit" form="bulk-users-form" data-bulk-delete-button disabled>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" /></svg>
                    <span data-bulk-delete-label>Xóa đã chọn</span>
                </button>
                <div class="category-toolbar-desktop-actions">
                    <a class="admin-secondary-button" href="{{ route('admin.users.export') }}" aria-label="Xuất CSV">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                        Export
                    </a>
                    <button class="admin-secondary-button" type="button" data-bs-toggle="modal" data-bs-target="#import-users-modal">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                        Import
                    </button>
                    <button class="admin-primary-button" type="button" data-bs-toggle="modal" data-bs-target="#create-user-modal" aria-label="Thêm người dùng" title="Thêm người dùng">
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
                        <a class="dropdown-item" href="{{ route('admin.users.export') }}" title="Xuất danh sách người dùng">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                            Export
                        </a>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#import-users-modal" title="Nhập danh sách người dùng">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                            Import
                        </button>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#create-user-modal" title="Thêm người dùng">
                            @isset($icons['plus'])
                                {!! $icons['plus'] !!}
                            @endisset
                            Thêm người dùng
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <form class="admin-filter-card" method="GET" action="{{ route('admin.users.index') }}">
            <div class="admin-filter-grid">
                <label>Tìm kiếm
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Tên hoặc email">
                </label>
                <label>Vai trò
                    <select name="role_id">
                        <option value="">Tất cả vai trò</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) request('role_id') === (string) $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Loại tài khoản
                    <select name="admin_status">
                        <option value="all" @selected(request('admin_status', 'all') === 'all')>Tất cả</option>
                        <option value="admin" @selected(request('admin_status') === 'admin')>Quản trị viên</option>
                        <option value="member" @selected(request('admin_status') === 'member')>Người dùng</option>
                    </select>
                </label>
            </div>
            <div class="admin-filter-actions">
                <button class="admin-primary-button" type="submit">Tìm kiếm</button>
                <a class="admin-secondary-button" href="{{ route('admin.users.index') }}">Xóa bộ lọc</a>
            </div>
        </form>

        <div class="admin-table-card">            
            <div class="admin-table-wrap">                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th class="admin-select-column"><input type="checkbox" data-bulk-select-all aria-label="Chọn tất cả người dùng"></th>
                            <th>Người dùng</th><th>Vai trò</th><th>Quyền quản trị</th><th>Ngày tạo</th><th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="admin-select-column">
                                    <input type="checkbox" name="ids[]" value="{{ $user->id }}" form="bulk-users-form" data-bulk-checkbox aria-label="Chọn người dùng {{ $user->name }}">
                                </td>
                                <td>
                                    <div class="admin-identity">
                                        <span class="admin-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                                        <span><strong>{{ $user->name }}</strong></span>
                                    </div>
                                </td>
                                <td><span class="admin-role-chip">{{ $user->role?->name ?? 'Chưa gán' }}</span></td>
                                <td><span @class(['admin-status-chip', 'is-active' => $user->isAdmin()])><i></i>{{ $user->isAdmin() ? 'Quản trị viên' : 'Người dùng' }}</span></td>
                                <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                                <td class="text-end">
                                    <div class="admin-actions">
                                        <button class="admin-icon-button" type="button" data-bs-toggle="modal" data-bs-target="#edit-user-{{ $user->id }}" aria-label="Sửa người dùng {{ $user->name }}" title="Sửa">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z" /></svg>
                                        </button>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            data-confirm-delete="Xóa người dùng này?">
                                            @csrf @method('DELETE')
                                            <button class="admin-icon-button is-danger" type="submit" aria-label="Xóa người dùng {{ $user->name }}" title="Xóa">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" /></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="admin-empty">Chưa có người dùng.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="admin-pagination">{{ $users->links() }}</div>
        </div>
    </section>

    <div class="modal fade admin-modal" id="create-user-modal" tabindex="-1" aria-labelledby="create-user-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <input type="hidden" name="_modal" value="create-user-modal">
            <header class="modal-header admin-modal-header">
                <div>
                    
                    <strong id="create-user-title">Thêm người dùng</strong>
                </div>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg></button>
            </header>
            <div class="modal-body admin-modal-body">
                <div class="admin-form-grid">
                    <label>Họ tên<input name="name" value="{{ old('_modal') === 'create-user-modal' ? old('name') : '' }}" required maxlength="100"></label>
                    <label>Email<input type="email" name="email" value="{{ old('_modal') === 'create-user-modal' ? old('email') : '' }}" required maxlength="255"></label>
                    <label>Mật khẩu<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
                    <label>Vai trò
                        <select name="role_id"><option value="">Chưa gán</option>
                            @foreach ($roles as $role)
                                @if ($role->slug !== 'root')
                                    <option value="{{ $role->id }}" @selected(old('_modal') === 'create-user-modal' && (string) old('role_id') === (string) $role->id)>{{ $role->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </label>
                </div>
                <label class="admin-checkbox"><input type="checkbox" name="is_admin" value="1" @checked(old('_modal') === 'create-user-modal' && old('is_admin'))><span>Tài khoản có quyền quản trị</span></label>
            </div>
            <footer class="modal-footer admin-modal-footer">
                <button class="admin-primary-button" type="submit">Tạo người dùng</button>
                <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
            </footer>
        </form>
        </div>
    </div>

    @foreach ($users as $user)
        <div class="modal fade admin-modal" id="edit-user-{{ $user->id }}" tabindex="-1" aria-labelledby="edit-user-title-{{ $user->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf @method('PUT')
                <input type="hidden" name="_modal" value="edit-user-{{ $user->id }}">
                <header class="modal-header admin-modal-header">
                    <div><h2 id="edit-user-title-{{ $user->id }}">Cập nhật người dùng</h2></div>
                    <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg></button>
                </header>
                <div class="modal-body admin-modal-body">
                    <div class="admin-form-grid">
                        <label>Họ tên<input name="name" value="{{ old('_modal') === 'edit-user-'.$user->id ? old('name', $user->name) : $user->name }}" required maxlength="100"></label>
                        <label>Email<input type="email" name="email" value="{{ old('_modal') === 'edit-user-'.$user->id ? old('email', $user->email) : $user->email }}" required maxlength="255"></label>
                        <label>Mật khẩu mới <input type="password" name="password" minlength="8" autocomplete="new-password"></label>
                        <label>Vai trò
                            <select name="role_id"><option value="">Chưa gán</option>
                                @foreach ($roles as $role)
                                    
                                    @if ($role->slug == 'root')
                                        <option value="{{ $role->id }}" @selected((string) (old('_modal') === 'edit-user-'.$user->id ? old('role_id', $user->role_id) : $user->role_id) === (string) $role->id)>{{ $role->name }}</option>
                                    @else
                                        <option value="{{ $role->id }}" @selected((string) (old('_modal') === 'edit-user-'.$user->id ? old('role_id', $user->role_id) : $user->role_id) === (string) $role->id)>{{ $role->name }}</option>
                                    @endif
                                    <!-- <option value="{{ $role->id }}" @selected((string) (old('_modal') === 'edit-user-'.$user->id ? old('role_id', $user->role_id) : $user->role_id) === (string) $role->id)>{{ $role->name }}</option> -->
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <label class="admin-checkbox"><input type="checkbox" name="is_admin" value="1" @checked(old('_modal') === 'edit-user-'.$user->id ? old('is_admin') : $user->is_admin)><span>Tài khoản có quyền quản trị</span></label>
                </div>
                <footer class="modal-footer admin-modal-footer">
                    <button class="admin-primary-button" type="submit">Lưu thay đổi</button>
                    <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                </footer>
            </form>
            </div>
        </div>
    @endforeach

    <div class="modal fade admin-modal" id="import-users-modal" tabindex="-1" aria-labelledby="import-users-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.users.import') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_modal" value="import-users-modal">
            <header class="modal-header admin-modal-header">
                <div><p class="admin-eyebrow">CSV · tối đa 10 MB</p><h2 id="import-users-title">Nhập người dùng</h2></div>
                <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg></button>
            </header>
            <div class="modal-body admin-modal-body">
                <p class="admin-import-help">Cột bắt buộc: <code>name,email,password,role_slug,is_admin</code>. Với email đã tồn tại, để trống mật khẩu để giữ nguyên. is_admin nhận 0 hoặc 1.</p>
                <label class="admin-file-input">Chọn tệp CSV<input type="file" name="file" accept=".csv,.txt" required></label>
            </div>
            <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button" type="submit">Nhập dữ liệu</button></footer>
        </form>
        </div>
    </div>
@endsection
