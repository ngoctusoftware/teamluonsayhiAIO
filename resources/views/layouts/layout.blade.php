<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#fff5fa">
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
           
            <nav class="sidebar-nav" aria-label="Điều hướng chính">
                @foreach ([
                    ['route' => 'preface', 'label' => 'Trang chủ', 'icon' => 'home'],
                    ['route' => 'books', 'label' => 'Sách', 'icon' => 'books'],
                    ['route' => 'units', 'label' => 'Bài học', 'icon' => 'units'],
                    ['route' => 'tests', 'label' => 'Bài kiểm tra', 'icon' => 'tests'],
                    ['route' => 'comments', 'label' => 'Nhận xét', 'icon' => 'comments'],
                ] as $item)
                    @continue($item['route'] === 'tests' && !\App\Models\Progress::where('user_id', auth()->id())->whereNotNull('completed_at')->exists())
                    <a @class([
                        'sidebar-link',
                        'is-active' => request()->routeIs($item['route'])
                            || ($item['route'] === 'units' && request()->routeIs('lesson', 'complete', 'test', 'submit', 'result')),
                        'is-disabled' => $item['route'] === 'units' && !session('book_id'),
                    ]) href="{{ route($item['route']) }}"
                        aria-label="{{ $item['label'] }}" title="{{ $item['label'] }}"
                        @if ($item['route'] === 'units' && !session('book_id')) aria-disabled="true" @endif
                        @if (request()->routeIs($item['route']) || ($item['route'] === 'units' && request()->routeIs('lesson', 'complete', 'test', 'submit', 'result'))) aria-current="page" @endif>
                        <span class="sidebar-icon" aria-hidden="true">
                            @switch($item['icon'])
                                @case('home')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z" /></svg>
                                    @break
                                @case('books')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5z" /><path d="M5 4.5v17M9 6h7M9 10h7" /></svg>
                                    @break
                                @case('units')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22.5z" /><path d="M4 5.5v17M8 7h8M8 11h8" /></svg>
                                    @break
                                @case('tests')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="4" width="14" height="18" rx="2" /><path d="M9 4V2h6v2M8 10h8M8 14h8M8 18h5" /></svg>
                                    @break
                                @case('comments')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 4a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" /></svg>
                            @endswitch
                        </span>
                        <span class="sidebar-label">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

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

        <script>
            const sidebarToggle = document.querySelector('[data-sidebar-toggle]');

            sidebarToggle?.addEventListener('click', () => {
                const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                sidebarToggle.setAttribute('aria-expanded', String(!isCollapsed));
                sidebarToggle.setAttribute('aria-label', isCollapsed ? 'Mở rộng thanh điều hướng' : 'Thu gọn thanh điều hướng');
            });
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
