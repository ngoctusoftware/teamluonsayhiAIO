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
                            <button class="admin-secondary-button" type="button" data-bs-toggle="modal"
                                data-bs-target="#import-categories-modal"><svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 16V4m0 0L8 8m4-4 4 4M5 17v3h14v-3" />
                                </svg>Import</button>
                            <button class="admin-primary-button" type="button" data-bs-toggle="modal"
                                data-bs-target="#create-category-modal">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 5v14m-7-7h14" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="admin-table-card">
                        <div class="admin-table-wrap">
                            <!-- admin-table -->
                            <table class="admin-table admin-category-table">
                                <thead>
                                    <tr>
                                        <th>Danh mục</th>
                                        <th>Slug</th>
                                        <th>Icon</th>
                                        <th>Liên kết</th>
                                        <!-- <th>Vai trò</th> -->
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
                                            <td>
                                                @if ($category->link)
                                                    <a class="admin-category-link" href="{{ $category->link }}"
                                                        @if (parse_url($category->link, PHP_URL_HOST) !== null) target="_blank" rel="noopener noreferrer" @endif>
                                                        Mở liên kết
                                                    </a>
                                                @else
                                                    <span class="admin-category-link is-empty">—</span>
                                                @endif
                                            </td>
                                            <!-- <td>
                                                <span class="admin-category-role-names">{{ $category->roles->pluck('name')->join(', ') ?: 'Chưa cấp vai trò' }}</span>
                                            </td> -->
                                            <td><span class="admin-position-chip">{{ $category->position }}</span>
                                            </td>
                                            <td class="text-end">
                                                <div class="admin-actions">
                                                    <button class="admin-icon-button" type="button" data-bs-toggle="modal"
                                                        data-bs-target="#edit-category-{{ $category->id }}"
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

                <div class="modal fade admin-modal" id="create-category-modal" tabindex="-1"
                    aria-labelledby="create-category-title" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <form class="modal-content admin-modal-content" method="POST"
                            action="{{ route('admin.categories.store') }}">@csrf
                            <input type="hidden" name="_modal" value="create-category-modal">
                            <header class="modal-header admin-modal-header">
                                <div>
                                    <h2 id="create-category-title fw-bold">Thêm danh mục</h2>
                                </div>
                                <button class="admin-modal-close" type="button" data-bs-dismiss="modal"
                                    aria-label="Đóng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.25" stroke-linecap="round" aria-hidden="true">
                                        <path d="m7 7 10 10M17 7 7 17" />
                                    </svg></button>
                            </header>
                            <div class="modal-body admin-modal-body admin-form-grid">
                                <label>Tên danh mục<input name="name"
                                        value="{{ old('_modal') === 'create-category-modal' ? old('name') : '' }}" required
                                        maxlength="100"></label>
                                <label>Slug
                                    <input name="slug"
                                        value="{{ old('_modal') === 'create-category-modal' ? old('slug') : '' }}"
                                        maxlength="100"></label>
                                <label>Icon<input name="icon"
                                        value="{{ old('_modal') === 'create-category-modal' ? old('icon') : '' }}"
                                        maxlength="50" placeholder="Ví dụ: home"></label>
                                <label>Liên kết
                                    <small>Tùy chọn · URL http(s):// hoặc đường dẫn bắt đầu bằng /</small>
                                    <input name="link"
                                        value="{{ old('_modal') === 'create-category-modal' ? old('link') : '' }}"
                                        maxlength="255" placeholder="https://example.com hoặc /duong-dan">
                                </label>
                            </div>
                            <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button"
                                    type="button" data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button"
                                    type="submit">Tạo danh mục</button></footer>
                        </form>
                    </div>
                </div>

                @foreach ($categories as $category)
                    <div class="modal fade admin-modal" id="edit-category-{{ $category->id }}" tabindex="-1"
                        aria-labelledby="edit-category-title-{{ $category->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                            <form class="modal-content admin-modal-content" method="POST"
                                action="{{ route('admin.categories.update', $category) }}">@csrf @method('PUT')
                                <input type="hidden" name="_modal" value="edit-category-{{ $category->id }}">
                                <header class="modal-header admin-modal-header">
                                    <div>
                                        <p class="admin-eyebrow">Danh mục</p>
                                        <h2 id="edit-category-title-{{ $category->id }}">Cập nhật danh mục</h2>
                                    </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal"
                                        aria-label="Đóng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.25" stroke-linecap="round" aria-hidden="true">
                                            <path d="m7 7 10 10M17 7 7 17" />
                                        </svg></button>
                                </header>
                                <div class="modal-body admin-modal-body admin-form-grid">
                                    <label>Tên danh mục<input name="name"
                                            value="{{ old('_modal') === 'edit-category-' . $category->id ? old('name', $category->name) : $category->name }}"
                                            required maxlength="100"></label>
                                    <label>Slug<input name="slug"
                                            value="{{ old('_modal') === 'edit-category-' . $category->id ? old('slug', $category->slug) : $category->slug }}"
                                            maxlength="100"></label>
                                    <label>Icon<input name="icon"
                                            value="{{ old('_modal') === 'edit-category-' . $category->id ? old('icon', $category->icon) : $category->icon }}"
                                            maxlength="50"></label>
                                    <label>Liên kết
                                        <small>Tùy chọn · URL http(s):// hoặc đường dẫn bắt đầu bằng /</small>
                                        <input name="link"
                                            value="{{ old('_modal') === 'edit-category-' . $category->id ? old('link', $category->link) : $category->link }}"
                                            maxlength="255" placeholder="https://example.com hoặc /duong-dan">
                                    </label>
                                </div>
                                <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button"
                                        type="button" data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button"
                                        type="submit">Lưu thay
                                        đổi</button></footer>
                            </form>
                        </div>
                    </div>
                @endforeach

                <div class="modal fade admin-modal" id="import-categories-modal" tabindex="-1"
                    aria-labelledby="import-categories-title" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                        <form class="modal-content admin-modal-content" method="POST"
                            action="{{ route('admin.categories.import') }}" enctype="multipart/form-data">@csrf
                            <input type="hidden" name="_modal" value="import-categories-modal">
                            <header class="modal-header admin-modal-header">
                                <div>
                                    <p class="admin-eyebrow">CSV · tối đa 10 MB</p>
                                    <h2 id="import-categories-title">Nhập danh mục</h2>
                                </div><button class="admin-modal-close" type="button" data-bs-dismiss="modal"
                                    aria-label="Đóng"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.25" stroke-linecap="round" aria-hidden="true">
                                        <path d="m7 7 10 10M17 7 7 17" />
                                    </svg></button>
                            </header>
                            <div class="modal-body admin-modal-body">
                                <p class="admin-import-help">Cột bắt buộc: <code>name,slug,icon,position</code>. Cột
                                    <code>link</code> tùy chọn. Danh mục có slug trùng sẽ được cập nhật. Có thể để trống
                                    icon, link hoặc position.</p><label
                                    class="admin-file-input">Chọn tệp CSV<input type="file" name="file" accept=".csv,.txt"
                                        required></label>
                            </div>
                            <footer class="modal-footer admin-modal-footer"><button class="admin-secondary-button"
                                    type="button" data-bs-dismiss="modal">Hủy</button><button class="admin-primary-button"
                                    type="submit">Nhập dữ
                                    liệu</button></footer>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection