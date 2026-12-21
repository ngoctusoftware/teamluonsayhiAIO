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
    <style>
        .source-scan {
            display: block;
            width: 100%;
            height: auto;
            margin: 0 auto 1rem
        }       
        :root {
            /* Độ rộng của sidbar */
            --sb-width:300px; 
            --sb-collapsed-width: 78px;
            --sb-transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            --sb-accent: #8f2d56;
            --sb-accent-bg: rgba(143, 45, 86, 0.09);
            --sb-border: rgba(143, 45, 86, 0.14);
        }

        body.app-layout {
            display: flex !important;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar cố định bên trái, không đè lên content */
        .app-sidebar {
            width: var(--sb-width) !important;
            min-width: var(--sb-width) !important;
            max-width: var(--sb-width) !important;
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            transition: width var(--sb-transition), min-width var(--sb-transition), max-width var(--sb-transition);
            box-sizing: border-box;
        }

        /* Vùng Content tách biệt hoàn toàn với Sidebar */
        .app-main {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            width: calc(100% - var(--sb-width)) !important;
            margin-left: var(--sb-width) !important;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left var(--sb-transition), width var(--sb-transition);
            box-sizing: border-box;
        }

        .app-main-content {
            flex: 1 0 auto;
            min-width: 0;
            overflow-x: auto;
        }

        /* Trạng thái thu gọn toàn bộ Sidebar */
        body.sidebar-collapsed .app-sidebar {
            width: var(--sb-collapsed-width) !important;
            min-width: var(--sb-collapsed-width) !important;
            max-width: var(--sb-collapsed-width) !important;
        }

        body.sidebar-collapsed .app-main {
            width: calc(100% - var(--sb-collapsed-width)) !important;
            margin-left: var(--sb-collapsed-width) !important;
        }

        /* Danh sách điều hướng cuộn độc lập */
        .sidebar-nav {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0.5rem 0.75rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(143, 45, 86, 0.18);
            border-radius: 99px;
        }

        /* Item menu chuẩn: không che lấp chữ */
        .sidebar-link {
            display: flex !important;
            align-items: center;
            gap: 0.65rem;
            width: 100%;
            min-width: 0;
            padding: 0.62rem 0.8rem;
            border-radius: 10px;
            text-decoration: none;
            transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
        }

        .sidebar-link .sidebar-icon {
            flex: 0 0 20px;
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-link .sidebar-icon svg {
            width: 18px;
            height: 18px;
        }

        .sidebar-link .sidebar-label {
            flex: 1 1 auto;
            min-width: 0;
            white-space: normal;
            line-height: 1.35;
            word-break: break-word;
            font-size: 0.92rem;
            font-weight: 500;
        }

        /* Nút danh mục cha dạng Tree Collapse */
        .sidebar-parent-toggle {
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
            color: inherit;
        }

        .sidebar-parent-toggle:hover {
            background-color: var(--sb-accent-bg);
        }

        .sidebar-parent-toggle.is-active {
            background-color: var(--sb-accent-bg);
            color: var(--sb-accent);
            font-weight: 600;
        }

        .sidebar-chevron {
            flex: 0 0 16px;
            width: 16px;
            height: 16px;
            margin-left: auto;
            transition: transform 0.22s ease;
            opacity: 0.65;
        }

        .sidebar-parent-toggle[aria-expanded="true"] .sidebar-chevron {
            transform: rotate(90deg);
            opacity: 1;
        }

        /* Nhánh cây danh mục con */
        .sidebar-submenu {
            margin: 0.5rem 0 0.35rem 1.35rem;
            /* padding-left: 0.75rem; */
            /* border-left: 1.5px solid var(--sb-border); */
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .sidebar-submenu .sidebar-link {
            position: relative;
            padding: 0.52rem 0.75rem;
            font-size: 0.88rem;
            border-radius: 8px;
        }

        /* Đường nhánh ngang nối vào từng mục con */
        .sidebar-submenu .sidebar-link::before {
            content: "";
            position: absolute;
            left: -0.75rem;
            top: 50%;
            width: 0.6rem;
            height: 1.5px;
            background: var(--sb-border);
            transform: translateY(-50%);
        }

        .sidebar-submenu .sidebar-link.is-active::before {
            background: var(--sb-accent);
        }

        .sidebar-submenu .sidebar-icon {
            flex: 0 0 18px;
            width: 18px;
            height: 18px;
        }

        .sidebar-submenu .sidebar-icon svg {
            width: 16px;
            height: 16px;
        }

        /* Ẩn mũi tên và submenu khi sidebar đang ở chế độ thu gọn */
        body.sidebar-collapsed .sidebar-chevron,
        body.sidebar-collapsed .sidebar-submenu,
        body.sidebar-collapsed .sidebar-label {
            display: none !important;
        }

        body.sidebar-collapsed .sidebar-link {
            justify-content: center;
            padding: 0.65rem 0;
        }

        /* Responsive cho màn hình nhỏ (Mobile/Tablet) */
        @media (max-width: 991.98px) {
            .app-sidebar {
                width: var(--sb-collapsed-width) !important;
                min-width: var(--sb-collapsed-width) !important;
                max-width: var(--sb-collapsed-width) !important;
            }
            .app-main {
                width: calc(100% - var(--sb-collapsed-width)) !important;
                margin-left: var(--sb-collapsed-width) !important;
            }
            body:not(.sidebar-collapsed) .app-sidebar {
                width: var(--sb-width) !important;
                min-width: var(--sb-width) !important;
                max-width: var(--sb-width) !important;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.14);
            }
        }
    </style>
</head>

<body @class(['app-layout' => !request()->routeIs('login')])>
    @unless (request()->routeIs('login'))
        <aside class="app-sidebar" id="app-sidebar">
            <a class="brand sidebar-brand" href="{{ route('preface') }}" aria-label="TEAM LƯỢN SAY HI - Trang chủ">
                <img src="{{ asset('img/logo.webp') }}" alt="" width="30" height="30">
                <span class="sidebar-brand-copy">TEAM LƯỢN SAY HI<small>ALL IN ONE</small></span>
            </a>
            <button class="sidebar-toggle" type="button" aria-label="Thu gọn thanh điều hướng"
                aria-expanded="true" aria-controls="app-sidebar" data-sidebar-toggle>
                <svg class="sidebar-toggle-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m14.5 5.5-6.5 6.5 6.5 6.5" />
                </svg>
            </button>

            @auth
                @php
                    $sidebarCategories = auth()->user()->role?->visibleCategories()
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
                        $href = $category->link ?: route($routeName, $routeName === 'categories.show' ? $category->slug : []);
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
                                        @include('layouts.layout_icon', ['icon' => $category->icon])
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
                                                        @switch($child->icon)
                                                            @case('home')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z" /></svg>
                                                                @break
                                                            @case('store')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9h18l-1.5 12h-15z" /><path d="M7 9a5 5 0 0 1 10 0" /></svg>
                                                                @break
                                                            @case('file-text')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><path d="M14 2v6h6M8 13h8M8 17h8" /></svg>
                                                                @break
                                                            @case('user-plus')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3" /><path d="M3 20v-1a6 6 0 0 1 12 0v1M19 8v6M16 11h6" /></svg>
                                                                @break
                                                            @case('book-open')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 7v14M12 7C9 4.5 5.5 4 3 5v14c2.5-1 6-.5 9 2M12 7c3-2.5 6.5-3 9-2v14c-2.5-1-6-.5-9 2" /></svg>
                                                                @break
                                                            @case('library')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16M6 5v15h12V5M9 9h6M9 13h6M9 17h6" /></svg>
                                                                @break
                                                            @case('calendar')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>
                                                                @break
                                                            @case('bell')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>
                                                                @break
                                                            @case('user')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" /></svg>
                                                                @break
                                                            @case('users')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3" /><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.5V20" /></svg>
                                                                @break
                                                            @case('calendar-days')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" /></svg>
                                                                @break
                                                            @case('shield')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 20 6v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3Z" /><path d="m9 12 2 2 4-4" /></svg>
                                                                @break
                                                            @case('folder')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
                                                                @break
                                                            @case('key')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="8" cy="15" r="4" /><path d="m11 12 8-8 2 2-2 2 2 2-3 3-2-2-2 2" /></svg>
                                                                @break
                                                            @case('lock')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4M12 15v2" /></svg>
                                                                @break
                                                            @case('settings')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3" /><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 0 2z" /></svg>
                                                                @break
                                                            @case('trophy')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0zM7 6H4v2a4 4 0 0 0 4 4M17 6h3v2a4 4 0 0 1-4 4" /></svg>
                                                                @break
                                                            @case('star')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9z" /></svg>
                                                                @break
                                                            @case('clipboard-check')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="4" width="14" height="18" rx="2" /><path d="M9 4V2h6v2M8 12l2.5 2.5L16 9" /></svg>
                                                                @break
                                                            @case('comments')
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 4a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" /></svg>
                                                                @break
                                                            @default
                                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16M4 12h16M4 19h16" /></svg>
                                                        @endswitch
                                                    </span>
                                                    <span class="sidebar-label">{{ $child->name }}</span>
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
                                        @switch($category->icon)
                                            @case('home')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z" /></svg>
                                                @break
                                            @case('store')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9h18l-1.5 12h-15z" /><path d="M7 9a5 5 0 0 1 10 0" /></svg>
                                                @break
                                            @case('file-text')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" /><path d="M14 2v6h6M8 13h8M8 17h8" /></svg>
                                                @break
                                            @case('user-plus')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3" /><path d="M3 20v-1a6 6 0 0 1 12 0v1M19 8v6M16 11h6" /></svg>
                                                @break
                                            @case('book-open')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 7v14M12 7C9 4.5 5.5 4 3 5v14c2.5-1 6-.5 9 2M12 7c3-2.5 6.5-3 9-2v14c-2.5-1-6-.5-9 2" /></svg>
                                                @break
                                            @case('library')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16M6 5v15h12V5M9 9h6M9 13h6M9 17h6" /></svg>
                                                @break
                                            @case('calendar')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18" /></svg>
                                                @break
                                            @case('bell')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>
                                                @break
                                            @case('user')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" /></svg>
                                                @break
                                            @case('users')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="8" r="3" /><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.5V20" /></svg>
                                                @break
                                            @case('calendar-days')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" /></svg>
                                                @break
                                            @case('shield')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 20 6v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3Z" /><path d="m9 12 2 2 4-4" /></svg>
                                                @break
                                            @case('folder')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 6a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
                                                @break
                                            @case('key')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="8" cy="15" r="4" /><path d="m11 12 8-8 2 2-2 2 2 2-3 3-2-2-2 2" /></svg>
                                                @break
                                            @case('lock')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4M12 15v2" /></svg>
                                                @break
                                            @case('settings')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3" /><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 0 2z" /></svg>
                                                @break
                                            @case('trophy')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0zM7 6H4v2a4 4 0 0 0 4 4M17 6h3v2a4 4 0 0 1-4 4" /></svg>
                                                @break
                                            @case('star')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9z" /></svg>
                                                @break
                                            @case('clipboard-check')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="4" width="14" height="18" rx="2" /><path d="M9 4V2h6v2M8 12l2.5 2.5L16 9" /></svg>
                                                @break
                                            @case('comments')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 4a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" /></svg>
                                                @break
                                            @default
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16M4 12h16M4 19h16" /></svg>
                                        @endswitch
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
            <header class="app-topbar">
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

            <footer class="app-footer">
                <strong>TEAM LƯỢN SAY HI</strong>
                <span>THINK • SPEAK • GROW</span>
            </footer>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const sidebarToggle = document.querySelector('[data-sidebar-toggle]');

            sidebarToggle?.addEventListener('click', () => {
                const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
                sidebarToggle.setAttribute('aria-label', isCollapsed ? 'Mở rộng thanh điều hướng' : 'Thu gọn thanh điều hướng');
            });

            // Tự động mở lại sidebar khi bấm vào nút danh mục cha lúc đang thu gọn
            document.querySelectorAll('.sidebar-parent-toggle').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (document.body.classList.contains('sidebar-collapsed')) {
                        document.body.classList.remove('sidebar-collapsed');
                        sidebarToggle?.setAttribute('aria-expanded', 'true');
                        sidebarToggle?.setAttribute('aria-label', 'Thu gọn thanh điều hướng');
                    }
                });
            });

            const sidebarNav = document.querySelector('.sidebar-nav');

            if (sidebarNav) {
                let draggingItem = null;

                const persistSidebarOrder = async () => {
                    const categoryIds = [...sidebarNav.querySelectorAll('[data-category-id]')]
                        .map((item) => Number(item.dataset.categoryId));

                    try {
                        const response = await fetch('{{ route('categories.reorder') }}', {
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

                if (deleteButton) {
                    deleteButton.addEventListener('click', (event) => {
                        const checkedCount = checkboxes.filter((checkbox) => checkbox.checked).length;
                        const label = scope.dataset.bulkLabel ?? 'bản ghi';

                        if (!window.confirm(`Xóa ${checkedCount} ${label} đã chọn?`)) {
                            event.preventDefault();
                        }
                    });
                }

                syncBulkSelection();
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