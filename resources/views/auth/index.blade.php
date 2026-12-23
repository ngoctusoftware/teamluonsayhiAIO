@extends('layouts.layout')
@section('content')
<section class="auth-shell" aria-label="Tài khoản">
    <aside class="auth-intro">
        <div class="auth-brand">
            <img src="{{ asset('img/logo.webp') }}" alt="TEAM LƯỢN" width="64" height="64">
            <div class="auth-brand-copy">
                TEAM LƯỢN SAY HI
                <p>ALL IN ONE</p>
            </div>
        </div>
        <div class="auth-intro-copy">
            <p class="auth-kicker">Học tiếng Anh chủ động</p>
            <h1>Mỗi ngày một bước tiến nhỏ.</h1>
            <p>Tiếp tục hành trình học, làm bài luyện tập và theo dõi quá trình tiến bộ của bạn.</p>
        </div>
        <ul class="auth-benefits">
            <li><span>01</span> Bài học được thiết kế trực quan</li>
            <li><span>02</span> Luyện tập và kiểm tra dễ theo dõi</li>
            <li><span>03</span> Nhận xét, ghi chú và tiến bộ rõ ràng</li>
        </ul>
    </aside>

    <div class="auth-panel">
        @include('auth.panel')
        @include('auth.login')
        @include('auth.register')
    </div>
</section>

<script>
    document.querySelectorAll('[data-auth-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = tab.dataset.authTab;
            document.querySelectorAll('[data-auth-tab]').forEach(function (item) {
                var active = item === tab;
                item.classList.toggle('active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            document.querySelectorAll('.auth-tab-panel').forEach(function (panel) {
                panel.classList.toggle('active', panel.id === target + '-form');
            });
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.dataset.passwordToggle);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.classList.toggle('is-password-visible', show);
            button.setAttribute('aria-label', (show ? 'Ẩn' : 'Hiện') + ' mật khẩu');
        });
    });
</script>
@endsection
