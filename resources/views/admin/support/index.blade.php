@extends('layouts.layout')

@section('content')
    <section class="admin-page admin-list-page" data-bulk-delete data-bulk-label="hướng dẫn">
        <form id="bulk-support-form" method="POST" action="{{ route('admin.support.bulk-destroy') }}"
            data-confirm-delete="Xóa các hướng dẫn đã chọn?">
            @csrf
            @method('DELETE')
        </form>

        <header class="admin-page-header">
            <h1>
                <span class="admin-page-title-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M9.6 9a2.5 2.5 0 1 1 4.4 1.6c-1.2 1.2-2 1.4-2 3.4M12 17.5h.01" /></svg>
                </span>
                <strong>QUẢN LÝ HƯỚNG DẪN</strong>
            </h1>
            <div class="admin-toolbar">
                <button class="admin-secondary-button is-danger" type="submit" form="bulk-support-form" data-bulk-delete-button disabled>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" /></svg>
                    <span data-bulk-delete-label>Xóa đã chọn</span>
                </button>
                <div class="category-toolbar-desktop-actions">
                    <a class="admin-secondary-button" href="{{ route('admin.support.export', request()->query()) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                        Export
                    </a>
                    <a class="admin-secondary-button" href="{{ route('admin.support.export', request()->query()) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                        Import
                    </a>
                    <button class="admin-primary-button" type="button" data-bs-toggle="modal" data-bs-target="#create-support-modal" aria-label="Thêm hướng dẫn" title="Thêm hướng dẫn">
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
                        <a class="dropdown-item" href="{{ route('admin.support.export', request()->query()) }}" title="Xuất danh sách hướng dẫn">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" /></svg>
                            Export
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.support.export', request()->query()) }}" title="Nhập danh sách hướng dẫn">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" /></svg>
                            Import
                        </a>
                        <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#create-support-modal" title="Thêm hướng dẫn">
                            @isset($icons['plus'])
                                {!! $icons['plus'] !!}
                            @endisset
                            Thêm hướng dẫn
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <form class="admin-filter-card admin-support-filter-card" method="GET" action="{{ route('admin.support.index') }}">
            <div class="admin-filter-grid-books">
                <label>Tìm kiếm hướng dẫn
                    <input type="search" name="search" value="{{ $search }}" placeholder="Nhập tiêu đề hướng dẫn">
                </label>
            </div>
            <div class="admin-filter-actions">
                <button class="admin-primary-button" type="submit">Tìm kiếm</button>
                <a class="admin-secondary-button" href="{{ route('admin.support.index') }}">Xóa bộ lọc</a>
            </div>
        </form>

        <div class="admin-support-card-panel">
            <div class="admin-support-card-toolbar">
                <label class="admin-support-select-all">
                    <input type="checkbox" data-bulk-select-all aria-label="Chọn tất cả hướng dẫn">
                    <span>Chọn tất cả</span>
                </label>
                <span class="admin-support-result-count">{{ $guides->total() }} hướng dẫn</span>
            </div>

            @if ($guides->isEmpty())
                <div class="admin-support-empty">
                    <span class="admin-support-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path d="M9.6 9a2.5 2.5 0 1 1 4.4 1.6c-1.2 1.2-2 1.4-2 3.4M12 17.5h.01" /></svg>
                    </span>
                    <strong>Chưa có hướng dẫn phù hợp</strong>
                    <small>Hãy thêm hướng dẫn mới hoặc thay đổi bộ lọc.</small>
                </div>
            @else
                <div class="admin-support-card-grid">
                    @foreach ($guides as $guide)
                        <article class="admin-support-guide-card">
                            <label class="admin-support-card-select"
                                title="Chọn hướng dẫn {{ $guide->title }}">
                                <input type="checkbox" name="ids[]" value="{{ $guide->id }}" form="bulk-support-form"
                                    data-bulk-checkbox aria-label="Chọn hướng dẫn {{ $guide->title }}">
                            </label>

                            <div class="admin-support-card-media">
                                <img src="{{ $guide->imageUrl() }}" alt="Poster hướng dẫn {{ $guide->title }}">
                                <span class="admin-support-position">
                                    {{ str_pad((string) $guide->position, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>

                            <div class="admin-support-card-body">
                                <div class="admin-support-card-heading">
                                    <small>Hướng dẫn phụ huynh</small>
                                    <strong>{{ $guide->title }}</strong>
                                </div>
                                <div class="admin-support-card-actions">
                                    <button class="admin-support-action" type="button" data-bs-toggle="modal"
                                        data-bs-target="#edit-support-{{ $guide->id }}"
                                        aria-label="Sửa hướng dẫn {{ $guide->title }}" title="Sửa">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z" /></svg>
                                        <span>Sửa</span>
                                    </button>
                                    <form method="POST" action="{{ route('admin.support.destroy', $guide) }}"
                                        data-confirm-delete="Xóa hướng dẫn này?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="admin-support-action is-danger" type="submit"
                                            aria-label="Xóa hướng dẫn {{ $guide->title }}" title="Xóa">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" /></svg>
                                            <span>Xóa</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="admin-pagination">{{ $guides->links() }}</div>
        </div>
    </section>

    <div class="modal fade admin-modal" id="create-support-modal" tabindex="-1"
        aria-labelledby="create-support-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form class="modal-content admin-modal-content" method="POST" enctype="multipart/form-data"
                action="{{ route('admin.support.store') }}">
                @csrf
                <input type="hidden" name="_modal" value="create-support-modal">
                <header class="modal-header admin-modal-header">
                    <div><h2 id="create-support-title">Thêm hướng dẫn</h2></div>
                    <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                            stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg>
                    </button>
                </header>
                <div class="modal-body admin-modal-body admin-form-grid">
                    <label>Tiêu đề hướng dẫn
                        <input name="title" value="{{ old('_modal') === 'create-support-modal' ? old('title') : '' }}"
                            maxlength="255" required>
                        @if (old('_modal') === 'create-support-modal')
                            @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                        @endif
                    </label>
                    <label>Thứ tự hiển thị
                        <input name="position" type="number" min="1" max="9999"
                            value="{{ old('_modal') === 'create-support-modal' ? old('position', $nextPosition) : $nextPosition }}"
                            required>
                        @if (old('_modal') === 'create-support-modal')
                            @error('position')<small class="text-danger">{{ $message }}</small>@enderror
                        @endif
                    </label>
                    <label class="admin-support-image-field">Poster hướng dẫn
                        <input id="create-support-image" name="image" type="file"
                            accept=".jpg,.jpeg,.png,.webp" required>
                        <small>JPG, PNG hoặc WEBP; tối đa 10 MB.</small>
                        @if (old('_modal') === 'create-support-modal')
                            @error('image')<small class="text-danger">{{ $message }}</small>@enderror
                        @endif
                    </label>
                    <div class="admin-support-image-field">
                        <img id="create-support-image-preview" class="admin-support-form-image"
                            alt="Xem trước poster hướng dẫn" hidden>
                    </div>
                </div>
                <footer class="modal-footer admin-modal-footer">
                    <button class="admin-secondary-button" type="button" data-bs-dismiss="modal">Hủy</button>
                    <button class="admin-primary-button" type="submit">Tạo hướng dẫn</button>
                </footer>
            </form>
        </div>
    </div>

    @foreach ($guides as $guide)
        @php($editModalId = 'edit-support-'.$guide->id)
        <div class="modal fade admin-modal" id="{{ $editModalId }}" tabindex="-1"
            aria-labelledby="{{ $editModalId }}-title" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <form class="modal-content admin-modal-content" method="POST" enctype="multipart/form-data"
                    action="{{ route('admin.support.update', $guide) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_modal" value="{{ $editModalId }}">
                    <header class="modal-header admin-modal-header">
                        <div><h2 id="{{ $editModalId }}-title">Sửa hướng dẫn</h2></div>
                        <button class="admin-modal-close" type="button" data-bs-dismiss="modal" aria-label="Đóng">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
                                stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" /></svg>
                        </button>
                    </header>
                    <div class="modal-body admin-modal-body admin-form-grid">
                        <label>Tiêu đề hướng dẫn
                            <input name="title"
                                value="{{ old('_modal') === $editModalId ? old('title', $guide->title) : $guide->title }}"
                                maxlength="255" required>
                            @if (old('_modal') === $editModalId)
                                @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                            @endif
                        </label>
                        <label>Thứ tự hiển thị
                            <input name="position" type="number" min="1" max="9999"
                                value="{{ old('_modal') === $editModalId ? old('position', $guide->position) : $guide->position }}"
                                required>
                            @if (old('_modal') === $editModalId)
                                @error('position')<small class="text-danger">{{ $message }}</small>@enderror
                            @endif
                        </label>
                        <label class="admin-support-image-field">
                            Poster mới (để trống nếu không đổi ảnh)
                            <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
                            <small>JPG, PNG hoặc WEBP; tối đa 10 MB.</small>
                            @if (old('_modal') === $editModalId)
                                @error('image')<small class="text-danger">{{ $message }}</small>@enderror
                            @endif
                        </label>
                        <div class="admin-support-image-field">
                            <span>Ảnh hiện tại</span>
                            <img class="admin-support-form-image" src="{{ $guide->imageUrl() }}"
                                alt="Poster {{ $guide->title }}">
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

    @if (request()->filled('open_modal'))
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const modalElement = document.getElementById(@js(request('open_modal')));

                    if (modalElement) {
                        bootstrap.Modal.getOrCreateInstance(modalElement).show();
                    }
                });
            </script>
        @endpush
    @endif

    @push('scripts')
        <script>
            (() => {
                const input = document.getElementById('create-support-image');
                const preview = document.getElementById('create-support-image-preview');
                let previewUrl = null;

                input.addEventListener('change', () => {
                    const file = input.files?.[0];

                    if (previewUrl !== null) {
                        URL.revokeObjectURL(previewUrl);
                        previewUrl = null;
                    }

                    if (!file) {
                        preview.removeAttribute('src');
                        preview.hidden = true;
                        return;
                    }

                    previewUrl = URL.createObjectURL(file);
                    preview.src = previewUrl;
                    preview.hidden = false;
                });
            })();
        </script>
    @endpush
@endsection
