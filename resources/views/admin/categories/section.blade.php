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

                    <div class="admin-category-columns">
                        @foreach ([
                            ['title' => 'Danh mục cho Người dùng', 'categories' => $otherCategories],
                            ['title' => 'Danh mục cho Root', 'categories' => $rootCategories],
                        ] as $categoryGroup)
                            <section class="admin-category-column">
                                <h4 class="admin-category-column-title">
                                    {{ $categoryGroup['title'] }}
                                    <span class="admin-position-chip">{{ $categoryGroup['categories']->total() }}</span>
                                </h4>
                                <div class="admin-table-card">
                                    <div class="admin-table-wrap">
                                        <table class="admin-table admin-category-table">
                                            <thead>
                                                <tr>
                                                    <th>Danh mục</th>
                                                    <th>Slug</th>
                                                    <th>Icon</th>
                                                    <th>Liên kết</th>
                                                    <th>Phạm vi</th>
                                                    <th>Vai trò</th>
                                                    <th>Vị trí</th>
                                                    <th class="text-end">Thao tác</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($categoryGroup['categories'] as $category)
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
                                                        <td>
                                                            <span class="admin-role-chip">
                                                                {{ $category->root_only ? 'Chỉ Root' : 'Theo phân quyền vai trò' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="admin-category-role-names">
                                                                {{ $category->roles->pluck('name')->join(', ') ?: 'Chưa cấp vai trò' }}
                                                            </span>
                                                        </td>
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
                                                        <td colspan="8" class="admin-empty">Chưa có danh mục.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="admin-pagination">{{ $categoryGroup['categories']->links() }}</div>
                                </div>
                            </section>
                        @endforeach
                    </div>

                </section>