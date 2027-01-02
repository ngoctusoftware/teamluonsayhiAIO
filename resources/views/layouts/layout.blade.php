<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#fff5fa">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Debate All in One · TEAM LƯỢN SAY HI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
    @stack('styles')

</head>

<body @class(['app-layout' => !request()->routeIs('login')])>    
    @unless (request()->routeIs('login'))
        <aside class="app-sidebar" id="app-sidebar">
            <a class="brand sidebar-brand"
                href="{{ \Illuminate\Support\Facades\Route::has('preface') ? route('preface') : url('/') }}"
                aria-label="TEAM LƯỢN SAY HI - Trang chủ">
                <img src="{{ asset('img/logo.webp') }}" alt="" width="30" height="30">
                <span class="sidebar-brand-copy">TEAM LƯỢN SAY HI<small>ALL IN ONE</small></span>
            </a>
            <button class="sidebar-toggle" type="button" aria-label="Thu gọn thanh điều hướng"
                title="Thu gọn thanh điều hướng" aria-expanded="true" aria-controls="app-sidebar" data-sidebar-toggle>
                <svg class="sidebar-toggle-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m14.5 5.5-6.5 6.5 6.5 6.5" />
                </svg>
            </button>

            @auth
                @php
                    $isAdminRoute = request()->is('admin', 'admin/*');
                    $sidebarCategories = auth()->user()->role?->visibleCategories()
                        ->where('categories.root_only', $isAdminRoute)
                        ->orderBy('categories.position')
                        ->orderBy('categories.id')
                        ->get() ?? collect();

                    $sidebarSectionLabel = auth()->user()->role?->slug === 'root'
                        ? 'Danh mục cho Root'
                        : 'Danh mục cho Người dùng';

                    $categoryRoutes = [
                        'home' => 'preface',
                        'shop' => 'books',
                        'hoc-tap' => 'units',
                        'danh-gia-site' => 'comments',
                        'quan-tri' => 'admin.dashboard',
                        'quan-ly-nguoi-dung' => 'admin.users.index',
                        'quan-ly-vai-tro' => 'admin.roles.index',
                        'quan-ly-danh-muc' => 'admin.categories.index',
                        'quan-ly-phan-quyen' => 'admin.permissions.index',
                    ];

                    // Hàm hỗ trợ xác định thông tin link và trạng thái active
                    $resolveCategoryMeta = function ($category) use ($categoryRoutes) {
                        $routeName = $categoryRoutes[$category->slug] ?? 'categories.show';
                        $href = $category->link
                            ?: (\Illuminate\Support\Facades\Route::has($routeName)
                                ? route($routeName, $routeName === 'categories.show' ? $category->slug : [])
                                : url('/'));
                        $opensInNewTab = $category->link && parse_url($category->link, PHP_URL_HOST) !== null;
                        $linkPath = $category->link ? parse_url($category->link, PHP_URL_PATH) : null;
                        $currentPath = '/'.trim(request()->path(), '/');

                        $isActive = $category->link
                            ? !$opensInNewTab && rtrim($linkPath ?: '/', '/') === rtrim($currentPath ?: '/', '/')
                            : (
                                request()->routeIs($routeName)
                                && ($routeName !== 'categories.show' || request()->route('category')?->slug === $category->slug)
                            ) || ($routeName === 'units' && request()->routeIs('lesson', 'complete', 'test', 'submit', 'result'));

                        return [
                            'routeName' => $routeName,
                            'href' => $href,
                            'opensInNewTab' => $opensInNewTab,
                            'isActive' => $isActive,
                        ];
                    };

                    // Nhóm danh mục cha - con dựa vào trường parent_id
                    $categoryIds = $sidebarCategories->pluck('id')->all();
                    $groupedChildren = $sidebarCategories->whereNotNull('parent_id')->groupBy('parent_id');
                    $rootCategories = $sidebarCategories->filter(function ($item) use ($categoryIds) {
                        return is_null($item->parent_id) || !in_array($item->parent_id, $categoryIds, true);
                    })->values();
                @endphp

                <nav class="sidebar-nav" aria-label="Điều hướng chính">
                    @foreach ($rootCategories as $category)
                        @php
                            $meta = $resolveCategoryMeta($category);
                            $children = $groupedChildren->get($category->id, collect());
                            $hasChildren = $children->isNotEmpty();

                            // Kiểm tra nếu có bất kỳ danh mục con nào đang active để tự mở nhánh cha
                            $hasActiveChild = $hasChildren && $children->contains(function ($child) use ($resolveCategoryMeta) {
                                return $resolveCategoryMeta($child)['isActive'];
                            });

                            $isExpanded = $meta['isActive'] || $hasActiveChild;
                            $collapseId = 'sidebar-group-' . $category->id;
                        @endphp

                        <div class="sidebar-nav-item" draggable="true" data-category-id="{{ $category->id }}">
                            @if ($hasChildren)
                                {{-- Danh mục cấp cha có con: dạng nút collapse tree --}}
                                <button
                                    type="button"
                                    @class(['sidebar-link', 'sidebar-parent-toggle', 'is-active' => $meta['isActive'] || $hasActiveChild])
                                    data-bs-toggle="collapse"
                                    data-bs-target="#{{ $collapseId }}"
                                    aria-expanded="{{ $isExpanded ? 'true' : 'false' }}"
                                    aria-controls="{{ $collapseId }}"
                                    title="{{ $category->name }}"
                                >
                                    <span class="sidebar-icon" aria-hidden="true">
                                        @if (!empty($category->icon) && isset($icons))
                                            {!!  $icons[$category->icon] !!}
                                        @endif
                                    </span>
                                    <span class="sidebar-label">{{ $category->name }}</span>
                                    <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 6 6 6-6 6" />
                                    </svg>
                                </button>

                                <div @class(['collapse', 'show' => $isExpanded]) id="{{ $collapseId }}">
                                    <div class="sidebar-submenu">
                                        @foreach ($children as $child)
                                            @php
                                                $childMeta = $resolveCategoryMeta($child);
                                            @endphp
                                            <div class="sidebar-sub-item" data-category-id="{{ $child->id }}">
                                                <a @class(['sidebar-link', 'is-active' => $childMeta['isActive']])
                                                    href="{{ $childMeta['href'] }}"
                                                    aria-label="{{ $child->name }}"
                                                    title="{{ $child->name }}"
                                                    @if ($childMeta['opensInNewTab']) target="_blank" rel="noopener noreferrer" @endif
                                                    @if ($childMeta['isActive']) aria-current="page" @endif>
                                                    <span class="sidebar-icon" aria-hidden="true">                                                        
                                                        {!! isset($icons[$child['icon']]) ? $icons[$child['icon']] : '' !!}
                                                    </span>
                                                    <span class="sidebar-label-1">{{ $child->name }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                {{-- Danh mục không có con: hiển thị link bình thường --}}
                                <a @class(['sidebar-link', 'is-active' => $meta['isActive']])
                                    href="{{ $meta['href'] }}"
                                    aria-label="{{ $category->name }}"
                                    title="{{ $category->name }}"
                                    @if ($meta['opensInNewTab']) target="_blank" rel="noopener noreferrer" @endif
                                    @if ($meta['isActive']) aria-current="page" @endif>
                                    <span class="sidebar-icon" aria-hidden="true">
                                        {!! isset($icons[$category['icon']]) ? $icons[$category['icon']] : '' !!}   
                                    </span>
                                    <span class="sidebar-label">{{ $category->name }}</span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </nav>
            @endauth

            @auth
                <div class="sidebar-account">
                    <div class="sidebar-user">
                        <span class="sidebar-user-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="sidebar-user-copy">
                            <strong class="sidebar-account-name">{{ auth()->user()->name }}</strong>
                            <small>Tài khoản</small>
                        </span>
                    </div>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="sidebar-logout" type="submit" aria-label="Đăng xuất" title="Đăng xuất">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" /></svg>
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        <div class="app-main">
            <header class="app-topbar mb-0 pb-0">
                <div class="app-statusbar">
                    <strong>Hồ sơ học tập</strong>
                    <span> · Chào {{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="app-main-content">
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </main>
            @stack('scripts')

            <footer class="app-footer">
                <strong>TEAM LƯỢN SAY HI</strong>
                <span>THINK • SPEAK • GROW</span>
            </footer>
        </div>

        <div class="modal fade delete-confirm-modal" id="delete-confirm-modal" tabindex="-1"
            aria-labelledby="delete-confirm-modal-label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="delete-confirm-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
                        </svg>
                    </div>
                    <button type="button" class="delete-confirm-close" data-bs-dismiss="modal" aria-label="Đóng">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="m6 6 12 12M18 6 6 18" />
                        </svg>
                    </button>
                    <div class="delete-confirm-body">
                        <span class="delete-confirm-eyebrow">Hành động không thể hoàn tác</span>
                        <h5 class="modal-title" id="delete-confirm-modal-label">Xác nhận xóa</h5>
                        <p data-delete-confirm-message>Bạn có chắc chắn muốn xóa mục này?</p>
                    </div>
                    <div class="delete-confirm-footer">
                        <button type="button" class="delete-confirm-cancel" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="delete-confirm-submit" data-delete-confirm-button>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
                            </svg>
                            Xóa ngay
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
            const sidebarLinks = document.querySelectorAll('.sidebar-nav .sidebar-link');

            const updateSidebarCollapsedState = (isCollapsed) => {
                document.body.classList.toggle('sidebar-collapsed', isCollapsed);

                if (sidebarToggle) {
                    const toggleLabel = isCollapsed ? 'Mở rộng thanh điều hướng' : 'Thu gọn thanh điều hướng';
                    sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
                    sidebarToggle.setAttribute('aria-label', toggleLabel);
                    sidebarToggle.setAttribute('title', toggleLabel);
                }

                sidebarLinks.forEach((link) => {
                    const label = link.querySelector('.sidebar-label')?.textContent?.trim();

                    if (label) {
                        if (isCollapsed) {
                            link.setAttribute('title', label);
                        } else {
                            link.removeAttribute('title');
                        }
                    }
                });
            };

            sidebarToggle?.addEventListener('click', () => {
                updateSidebarCollapsedState(!document.body.classList.contains('sidebar-collapsed'));
            });

            const mobileSidebarQuery = window.matchMedia('(max-width: 680px)');
            updateSidebarCollapsedState(mobileSidebarQuery.matches);
            mobileSidebarQuery.addEventListener('change', (event) => {
                updateSidebarCollapsedState(event.matches);
            });

            // Tự động mở lại sidebar khi bấm vào nút danh mục cha lúc đang thu gọn
            document.querySelectorAll('.sidebar-parent-toggle').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (document.body.classList.contains('sidebar-collapsed')) {
                        updateSidebarCollapsedState(false);
                    }
                });
            });

            const sidebarNav = document.querySelector('.sidebar-nav');
            const reorderUrl = @json(\Illuminate\Support\Facades\Route::has('categories.reorder') ? route('categories.reorder') : null);

            if (sidebarNav && reorderUrl) {
                let draggingItem = null;

                const persistSidebarOrder = async () => {
                    const categoryIds = [...sidebarNav.querySelectorAll('[data-category-id]')]
                        .map((item) => Number(item.dataset.categoryId));

                    try {
                        const response = await fetch(reorderUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                            },
                            body: JSON.stringify({ category_ids: categoryIds }),
                        });

                        if (!response.ok) {
                            window.location.reload();
                        }
                    } catch {
                        window.location.reload();
                    }
                };

                sidebarNav.querySelectorAll('.sidebar-nav-item[data-category-id]').forEach((item) => {
                    item.addEventListener('dragstart', () => {
                        draggingItem = item;
                        item.classList.add('is-dragging');
                    });

                    item.addEventListener('dragend', () => {
                        item.classList.remove('is-dragging');
                        draggingItem = null;
                        persistSidebarOrder();
                    });

                    item.addEventListener('dragover', (event) => {
                        event.preventDefault();
                        if (!draggingItem || draggingItem === item) {
                            return;
                        }

                        const rectangle = item.getBoundingClientRect();
                        const insertAfter = event.clientY > rectangle.top + rectangle.height / 2;
                        sidebarNav.insertBefore(
                            draggingItem,
                            insertAfter ? item.nextElementSibling : item,
                        );
                    });
                });
            }

            document.querySelectorAll('[data-bulk-delete]').forEach((scope) => {
                const checkboxes = [...scope.querySelectorAll('[data-bulk-checkbox]')];
                const selectAllControls = [...scope.querySelectorAll('[data-bulk-select-all]')];
                const deleteButton = scope.querySelector('[data-bulk-delete-button]');
                const deleteLabel = scope.querySelector('[data-bulk-delete-label]');

                const syncBulkSelection = () => {
                    const checkedCount = checkboxes.filter((checkbox) => checkbox.checked).length;

                    selectAllControls.forEach((selectAll) => {
                        selectAll.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
                        selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
                    });

                    if (deleteButton) {
                        deleteButton.disabled = checkedCount === 0;
                    }
                    if (deleteLabel) {
                        deleteLabel.textContent = checkedCount === 0
                            ? 'Xóa đã chọn'
                            : `Xóa ${checkedCount} đã chọn`;
                    }
                };

                selectAllControls.forEach((selectAll) => {
                    selectAll.addEventListener('change', () => {
                        checkboxes.forEach((checkbox) => {
                            checkbox.checked = selectAll.checked;
                        });
                        syncBulkSelection();
                    });
                });

                checkboxes.forEach((checkbox) => {
                    checkbox.addEventListener('change', syncBulkSelection);
                });

                syncBulkSelection();
            });

            const deleteConfirmModalElement = document.getElementById('delete-confirm-modal');
            const deleteConfirmModal = deleteConfirmModalElement
                ? bootstrap.Modal.getOrCreateInstance(deleteConfirmModalElement)
                : null;
            const deleteConfirmMessage = deleteConfirmModalElement?.querySelector('[data-delete-confirm-message]');
            const deleteConfirmButton = deleteConfirmModalElement?.querySelector('[data-delete-confirm-button]');
            let pendingDeleteForm = null;

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-delete')) {
                    return;
                }

                event.preventDefault();
                pendingDeleteForm = form;

                if (deleteConfirmMessage) {
                    deleteConfirmMessage.textContent = form.dataset.confirmDelete || 'Bạn có chắc chắn muốn xóa?';
                }
                deleteConfirmModal?.show();
            });

            deleteConfirmButton?.addEventListener('click', () => {
                const form = pendingDeleteForm;
                pendingDeleteForm = null;
                deleteConfirmModal?.hide();
                form?.submit();
            });

            deleteConfirmModalElement?.addEventListener('hidden.bs.modal', () => {
                pendingDeleteForm = null;
            });

            document.querySelectorAll('[data-permission-select-all]').forEach((selectAll) => {
                const modal = selectAll.closest('.modal');
                const categoryCheckboxes = [...(modal?.querySelectorAll('[data-permission-category]') ?? [])];
                const label = modal?.querySelector('[data-permission-select-all-label]');

                const syncSelectAll = () => {
                    const checkedCount = categoryCheckboxes.filter((checkbox) => checkbox.checked).length;

                    selectAll.checked = categoryCheckboxes.length > 0 && checkedCount === categoryCheckboxes.length;
                    selectAll.indeterminate = checkedCount > 0 && checkedCount < categoryCheckboxes.length;
                    if (label) {
                        label.textContent = selectAll.checked ? 'Bỏ chọn tất cả' : 'Chọn tất cả';
                    }
                };

                selectAll.addEventListener('change', () => {
                    categoryCheckboxes.forEach((checkbox) => {
                        checkbox.checked = selectAll.checked;
                    });
                    syncSelectAll();
                });

                categoryCheckboxes.forEach((checkbox) => {
                    checkbox.addEventListener('change', syncSelectAll);
                });

                syncSelectAll();
            });

            @if (old('_modal'))
                const failedModal = document.getElementById(@js(old('_modal')));
                if (failedModal) {
                    bootstrap.Modal.getOrCreateInstance(failedModal).show();
                }
            @endif
        </script>
    @else
        <main class="auth-page">
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>
    @endunless
</body>

</html>