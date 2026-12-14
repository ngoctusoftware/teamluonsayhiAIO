<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Debeat Learning For Child</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        .source-scan {
            display: block;
            width: 100%;
            height: auto;
            margin: 0 auto 1rem
        }
    </style>
</head>

<body>
    @unless (request()->routeIs('login'))
        <header>
            <div class="wrap top"><span class="brand"><img class="logo brand-logo" src="{{ asset('img/logo.webp') }}" alt=""
                        width="54" height="54">TEAM LƯỢN SAY HI</span>
                @auth <form method="post" action="{{ route('logout') }}">@csrf<button class="ghost">Đăng xuất</button>
                </form> @endauth
            </div>
        </header>
    @endunless
    <main @class(['auth-page' => request()->routeIs('login')])>
        @auth
            <ul class="nav nav-pills gap-2 mb-4">
                @foreach (['preface' => 'Lời nói đầu', 'books' => 'Sách', 'units' => 'Bài học', 'tests' => 'Bài kiểm tra', 'comments' => 'Nhận xét'] as $route => $label)
                    @continue($route === 'tests' && !\App\Models\Progress::where('user_id', auth()->id())->whereNotNull('completed_at')->exists())
                    <li class="nav-item"><a @class(['nav-link', 'active' => request()->routeIs($route), 'disabled' => $route === 'units' && !session('book_id')]) href="{{ route($route) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        @endauth
        @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div> @endif
        @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div> @endif
        @yield('content')
    </main>
    @unless (request()->routeIs('login'))
        <footer><strong>TEAM LƯỢN SAY HI</strong> <span>THINK • SPEAK • GROW</span></footer>
    @endunless
</body>

</html>