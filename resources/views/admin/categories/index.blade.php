@extends('layouts.layout')
@section('content')

    <div class="" style="width: 100%; max-width: 100%; padding: 0px; margin: 0px;">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <section class="admin-page admin-list-page">
                    <div class="admin-page-header">
                        <div>
                            <h3>
                                <span class="admin-page-title-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                    </svg>
                                </span>
                                <strong>QUẢN LÝ DANH MỤC</strong>
                            </h3>
                        </div>
                        <div class="admin-toolbar">
                            <a class="admin-secondary-button" href="{{ route('admin.categories.export') }}"><svg
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" />
                                </svg>Export</a>
                            <button class="admin-secondary-button" type="button"
                                data-modal-open="import-categories-modal"><svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" />
                                </svg>Import</button>
                            <button class="admin-primary-button" type="button" data-modal-open="create-category-modal">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 5v14m-7-7h14" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="admin-table-card">
                        <div class="admin-table-wrap">
                            <!-- admin-table -->
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Danh mục</th>
                                        <th>Slug</th>
                                        <th>Icon</th>
                                        <th>Vai trò được cấp</th>
                                        <th>Vị trí</th>
                                        <th class="text-end">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($categories as $category)
                                        <tr>
                                            <td>
                                                <div class="admin-primary-cell">
                                                    <strong>{{ $category->name }}</strong>
                                                </div>
                                            </td>
                                            <td><code class="admin-code-chip">{{ $category->slug }}</code></td>
                                            <td><span class="admin-icon-label">{{ $category->icon ?: 'Chưa đặt' }}</span>
                                            </td>
                                            <td><span
                                                    class="admin-category-role-count">{{ number_format($category->roles_count) }}</span>
                                            </td>
                                            <td><span class="admin-position-chip">{{ $category->position }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="admin-actions">
                                                    <button class="admin-icon-button" type="button"
                                                        data-modal-open="edit-category-{{ $category->id }}"
                                                        aria-label="Sửa danh mục {{ $category->name }}" title="Sửa"><svg
                                                            viewBox="0 0 24 24" aria-hidden="true">
                                                            <path
                                                                d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z" />
                                                        </svg></button>
                                                    <form method="POST"
                                                        action="{{ route('admin.categories.destroy', $category) }}"
                                                        onsubmit="return confirm('Xóa danh mục này?')">@csrf
                                                        @method('DELETE')<button class="admin-icon-button is-danger"
                                                            type="submit" aria-label="Xóa danh mục {{ $category->name }}"
                                                            title="Xóa"><svg viewBox="0 0 24 24" aria-hidden="true">
                                                                <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                                            </svg></button></form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="admin-empty">Chưa có danh mục.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="admin-pagination">{{ $categories->links() }}</div>
                    </div>

                </section>

                <dialog class="admin-modal" id="create-category-modal" aria-labelledby="create-category-title">
                    <form class="admin-modal-content" method="POST" action="{{ route('admin.categories.store') }}">@csrf
                        <input type="hidden" name="_modal" value="create-category-modal">
                        <header class="admin-modal-header">
                            <div>
                                <p class="admin-eyebrow">Danh mục</p>
                                <h2 id="create-category-title">Thêm danh mục</h2>
                            </div><button class="admin-modal-close" type="button" data-modal-close
                                aria-label="Đóng">×</button>
                        </header>
                        <div class="admin-modal-body admin-form-grid">
                            <label>Tên danh mục<input name="name"
                                    value="{{ old('_modal') === 'create-category-modal' ? old('name') : '' }}" required
                                    maxlength="100"></label>
                            <label>Slug <small>Bỏ trống để tự tạo</small><input name="slug"
                                    value="{{ old('_modal') === 'create-category-modal' ? old('slug') : '' }}"
                                    maxlength="100"></label>
                            <label>Icon<input name="icon"
                                    value="{{ old('_modal') === 'create-category-modal' ? old('icon') : '' }}"
                                    maxlength="50" placeholder="Ví dụ: home"></label>
                        </div>
                        <footer class="admin-modal-footer"><button class="admin-secondary-button" type="button"
                                data-modal-close>Hủy</button><button class="admin-primary-button" type="submit">Tạo danh
                                mục</button></footer>
                    </form>
                </dialog>

                @foreach ($categories as $category)
                    <dialog class="admin-modal" id="edit-category-{{ $category->id }}"
                        aria-labelledby="edit-category-title-{{ $category->id }}">
                        <form class="admin-modal-content" method="POST"
                            action="{{ route('admin.categories.update', $category) }}">@csrf @method('PUT')
                            <input type="hidden" name="_modal" value="edit-category-{{ $category->id }}">
                            <header class="admin-modal-header">
                                <div>
                                    <p class="admin-eyebrow">Danh mục</p>
                                    <h2 id="edit-category-title-{{ $category->id }}">Cập nhật danh mục</h2>
                                </div><button class="admin-modal-close" type="button" data-modal-close
                                    aria-label="Đóng">×</button>
                            </header>
                            <div class="admin-modal-body admin-form-grid">
                                <label>Tên danh mục<input name="name"
                                        value="{{ old('_modal') === 'edit-category-' . $category->id ? old('name', $category->name) : $category->name }}"
                                        required maxlength="100"></label>
                                <label>Slug<input name="slug"
                                        value="{{ old('_modal') === 'edit-category-' . $category->id ? old('slug', $category->slug) : $category->slug }}"
                                        maxlength="100"></label>
                                <label>Icon<input name="icon"
                                        value="{{ old('_modal') === 'edit-category-' . $category->id ? old('icon', $category->icon) : $category->icon }}"
                                        maxlength="50"></label>
                            </div>
                            <footer class="admin-modal-footer"><button class="admin-secondary-button" type="button"
                                    data-modal-close>Hủy</button><button class="admin-primary-button" type="submit">Lưu thay
                                    đổi</button></footer>
                        </form>
                    </dialog>
                @endforeach

                <dialog class="admin-modal" id="import-categories-modal" aria-labelledby="import-categories-title">
                    <form class="admin-modal-content" method="POST" action="{{ route('admin.categories.import') }}"
                        enctype="multipart/form-data">@csrf
                        <input type="hidden" name="_modal" value="import-categories-modal">
                        <header class="admin-modal-header">
                            <div>
                                <p class="admin-eyebrow">CSV · tối đa 10 MB</p>
                                <h2 id="import-categories-title">Nhập danh mục</h2>
                            </div><button class="admin-modal-close" type="button" data-modal-close
                                aria-label="Đóng">×</button>
                        </header>
                        <div class="admin-modal-body">
                            <p class="admin-import-help">Cột bắt buộc: <code>name,slug,icon,position</code>. Danh mục có
                                slug trùng sẽ được cập nhật. Có thể để trống icon hoặc position.</p><label
                                class="admin-file-input">Chọn tệp CSV<input type="file" name="file" accept=".csv,.txt"
                                    required></label>
                        </div>
                        <footer class="admin-modal-footer"><button class="admin-secondary-button" type="button"
                                data-modal-close>Hủy</button><button class="admin-primary-button" type="submit">Nhập dữ
                                liệu</button></footer>
                    </form>
                </dialog>
            </div>
        </div>
    </div>


@endsection