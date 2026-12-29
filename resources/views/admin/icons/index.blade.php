@extends('layouts.layout')

@section('content')    
    <div class="ic mt-3">
        <header class="admin-page-header">
            <h1>
                <span class="admin-page-title-icon" aria-hidden="true">
                    {!! $icons['layout-dashboard'] !!}
                </span>
                <strong>QUẢN LÝ BIỂU TƯỢNG</strong>
            </h1>
            <div class="admin-toolbar">
                <button type="submit" form="ic-bulk" id="ic-bulk-btn" class="admin-secondary-button is-danger" disabled>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" /></svg>
                    <span>Xóa đã chọn</span>
                </button>
                <div class="category-toolbar-desktop-actions">
                    <a href="{{ route('admin.icons.export', request()->query()) }}" class="admin-secondary-button">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                        Export
                    </a>
                    <button type="button" class="admin-secondary-button" title="Chưa hỗ trợ">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                        Import
                    </button>
                    <button type="button" class="admin-primary-button" data-bs-toggle="modal"
                        data-bs-target="#create-icon-modal" aria-label="Thêm biểu tượng" title="Thêm biểu tượng">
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
                        <a class="dropdown-item" href="{{ route('admin.icons.export', request()->query()) }}" title="Xuất danh sách biểu tượng">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                            Export
                        </a>
                        <button class="dropdown-item" type="button" disabled title="Import chưa được hỗ trợ">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                            Import (chưa hỗ trợ)
                        </button>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#create-icon-modal" title="Thêm biểu tượng">
                            @isset($icons['plus'])
                                {!! $icons['plus'] !!}
                            @endisset
                            Thêm biểu tượng
                        </button>
                    </div>
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="ic-card" style="padding:12px 16px">{{ session('success') }}</div>
        @endif

        <div class="search-form mt-3">
            <form method="GET" action="{{ route('admin.icons.index') }}" class="ic-card ic-filter">
                <label>Tìm kiếm
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Tên biểu tượng">
                </label>
                <label>Sắp xếp
                    <select name="sort">
                        <option value="asc">Tên A → Z</option>
                        <option value="desc" @selected(request('sort') === 'desc')>Tên Z → A</option>
                    </select>
                </label>
                <button class="ic-btn search">Tìm kiếm</button>
                <a href="{{ route('admin.icons.index') }}" class="ic-btn clear">Xóa bộ lọc</a>
            </form>
        </div>


        <form id="ic-bulk" method="POST" action="{{ route('admin.icons.bulk-destroy') }}"
            onsubmit="return confirm('Xóa các biểu tượng đã chọn?')">
            @csrf
            @method('DELETE')
        </form>
        <div class="ic-card ic-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="ic-all" aria-label="Chọn tất cả"></th>
                            <th>Biểu tượng</th>
                            <th>Mã SVG</th>
                            <th>Ngày tạo</th>
                            <th class="right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $icon)
                            <tr>
                                <td><input type="checkbox" name="ids[]" value="{{ $icon->id }}" form="ic-bulk" class="ic-check" aria-label="Chọn {{ $icon->name }}"></td>
                                <td>
                                    <div class="ic-name">
                                        <span class="ic-badge">
                                             {!! $icon->img_url !!}
                                        </span>
                                        <strong>{{ $icon->name }}</strong>
                                    </div>
                                </td>
                                <td><code>{{ $icon->img_url }}</code></td>
                                <td>{{ $icon->created_at?->format('d/m/Y') }}</td>
                                <td class="right">
                                    <div class="ic-row-actions">
                                        <button type="button" class="admin-icon-button" data-bs-toggle="modal"
                                            data-bs-target="#edit-icon-modal-{{ $icon->id }}"
                                            aria-label="Sửa {{ $icon->name }}" title="Sửa">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z" />
                                            </svg>
                                        </button>
                                        <form method="POST" action="{{ route('admin.icons.destroy', $icon) }}"
                                            onsubmit="return confirm('Xóa biểu tượng này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="ic-del" aria-label="Xóa {{ $icon->name }}">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                    <path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Không tìm thấy biểu tượng nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        <div class="admin-pagination">{{  $data->links('pagination::bootstrap-5') }}</div>
    </div>

    @foreach ($data as $icon)
        @php($editModalId = 'edit-icon-modal-' . $icon->id)
        <div class="modal fade admin-modal icon-create-modal" id="{{ $editModalId }}" tabindex="-1"
            aria-labelledby="{{ $editModalId }}-title" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <form class="modal-content admin-modal-content" method="POST"
                    action="{{ route('admin.icons.update', $icon) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="{{ $editModalId }}">
                    <header class="modal-header admin-modal-header">
                        <div>
                            <h2 id="{{ $editModalId }}-title" class="fw-bold">Sửa biểu tượng</h2>
                            <p class="admin-eyebrow">{{ $icon->name }}</p>
                        </div>
                        <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                                stroke-linecap="round" aria-hidden="true">
                                <path d="m7 7 10 10M17 7 7 17" />
                            </svg>
                        </button>
                    </header>
                    <div class="modal-body admin-modal-body">
                        <div class="icon-create-fields">
                            <label>Tên biểu tượng
                                <input name="name" type="text" maxlength="255" required autocomplete="off"
                                    value="{{ old('_modal') === $editModalId ? old('name', $icon->name) : $icon->name }}">
                                @error('name')
                                    @if (old('_modal') === $editModalId)
                                        <small class="icon-modal-error">{{ $message }}</small>
                                    @endif
                                @enderror
                            </label>
                            <label>Mã SVG
                                <textarea name="img_url" rows="10" maxlength="20000" required
                                    spellcheck="false">{{ old('_modal') === $editModalId ? old('img_url', $icon->img_url) : $icon->img_url }}</textarea>
                                @error('img_url')
                                    @if (old('_modal') === $editModalId)
                                        <small class="icon-modal-error">{{ $message }}</small>
                                    @endif
                                @enderror
                                <small>Dán mã SVG bắt đầu bằng thẻ &lt;svg&gt;.</small>
                            </label>
                        </div>
                    </div>
                    <footer class="modal-footer admin-modal-footer">
                        <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                        <button class="admin-primary-button" type="submit">Lưu thay đổi</button>
                    </footer>
                </form>
            </div>
        </div>
    @endforeach

    <div class="modal fade admin-modal icon-create-modal" id="create-icon-modal" tabindex="-1"
        aria-labelledby="create-icon-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <form class="modal-content admin-modal-content" method="POST" action="{{ route('admin.icons.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="create-icon-modal">
                <header class="modal-header admin-modal-header">
                    <div>                        
                        <h2 id="create-icon-title" class="fw-bold">Thêm biểu tượng</h2>
                    </div>
                    <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="m7 7 10 10M17 7 7 17" />
                        </svg>
                    </button>
                </header>
                <div class="modal-body admin-modal-body">
                    <div class="icon-create-grid">
                        <div class="icon-create-fields">
                            <label>Tên biểu tượng
                                <input name="name" type="text" maxlength="255" required autocomplete="off"
                                    value="{{ old('_modal') === 'create-icon-modal' ? old('name') : '' }}"
                                    placeholder="Ví dụ: book-open">
                                @error('name')
                                    @if (old('_modal') === 'create-icon-modal')
                                        <small class="icon-modal-error">{{ $message }}</small>
                                    @endif
                                @enderror
                            </label>
                            <label>Mã SVG
                                <textarea id="create-icon-svg" name="img_url" rows="10" maxlength="20000" required
                                    spellcheck="false"
                                    placeholder="&lt;svg viewBox=&quot;0 0 24 24&quot;&gt;...&lt;/svg&gt;">{{ old('_modal') === 'create-icon-modal' ? old('img_url') : '' }}</textarea>
                                @error('img_url')
                                    @if (old('_modal') === 'create-icon-modal')
                                        <small class="icon-modal-error">{{ $message }}</small>
                                    @endif
                                @enderror
                                <small>Dán mã SVG bắt đầu bằng thẻ &lt;svg&gt;.</small>
                            </label>
                        </div>
                        <div class="icon-create-preview">
                            <div class="icon-create-preview-header">
                                <strong>Xem trước</strong>
                                <span id="create-icon-status">Chưa có dữ liệu</span>
                            </div>
                            <div class="icon-create-preview-stage">
                                <div id="create-icon-preview" class="icon-create-svg-preview" hidden></div>
                                <span id="create-icon-placeholder" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <path d="m21 15-5-5L5 21" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="modal-footer admin-modal-footer">
                    <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                    <button class="admin-primary-button" type="submit">Lưu biểu tượng</button>
                </footer>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const all = document.getElementById('ic-all');
            const btn = document.getElementById('ic-bulk-btn');
            if (all && btn) {
                const checks = [...document.querySelectorAll('.ic-check')];
                const sync = () => {
                    const n = checks.filter(c => c.checked).length;
                    btn.disabled = n === 0;
                    all.checked = n > 0 && n === checks.length;
                };
                all.addEventListener('change', () => { checks.forEach(c => c.checked = all.checked); sync(); });
                checks.forEach(c => c.addEventListener('change', sync));
            }
        })();
    </script>

    <script>
        (() => {

            @if ($errors->any() && old('_modal') === 'create-icon-modal')
                window.setTimeout(() => {
                    const modal = document.getElementById('create-icon-modal');
                    if (window.bootstrap && modal) {
                        window.bootstrap.Modal.getOrCreateInstance(modal).show();
                    }
                }, 0);
            @endif
        })();
    </script>
@endsection