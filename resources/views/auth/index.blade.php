@extends('layouts.layout')
@section('content')
<section class="auth-shell" aria-label="Tài khoản">
    <aside class="auth-intro">
        <div class="auth-brand">
            <img src="{{ asset('img/logo.webp') }}" alt="Nhà Bìm Mộc" width="64" height="64">
            <div class="auth-brand-copy">
                TEAM LƯỢN SAY HI!
                <p>ALL IN ONE</p>
            </div>
        </div>
        <div class="auth-intro-copy">
            <h1>Mindmap <span>TED-Ed</span><br>100 Ngày Đồng<br class="auth-mobile-break"> Hành</h1>
            <p>Không gian học tập mộc mạc, ấm áp như cuốn sổ tay gỗ – giấy màu nước dành cho gia đình: vừa nghe video TED-Ed, vừa nhìn Mindmap bảo vệ để tự tin quay video mỗi ngày.</p>
            <p class="auth-kicker">THINK <span aria-hidden="true">•</span> SPEAK <span aria-hidden="true">•</span> GROW</p>
        </div>
        <div class="auth-benefits-divider" aria-hidden="true"></div>
        <ul class="auth-benefits">
            <li><span aria-hidden="true">✓</span> Hành trình 365 ngày đồng hành cùng con</li>
            <li><span aria-hidden="true">✓</span> Bản đồ lưới 100 ngày (10 × 10) &amp; Focus Mode quay video</li>
            <li><span aria-hidden="true">✓</span> 11 cấp độ chuẩn Cambridge (YLE 15 Khiên / Rubric 2-7)</li>
            <li><span aria-hidden="true">✓</span> Phụ huynh quản lý 1 hoặc nhiều con – không tạo tài khoản riêng cho trẻ</li>
        </ul>
        <svg class="auth-intro-art" viewBox="0 0 220 160" fill="none" aria-hidden="true">
            <ellipse cx="110" cy="80" rx="39" ry="78" />
            <ellipse cx="110" cy="80" rx="78" ry="78" />
            <path d="M110 2c23 27 35 53 35 78s-12 51-35 78M110 2C87 29 75 55 75 80s12 51 35 78" />
        </svg>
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

    document.querySelectorAll('[data-email-gated-input]').forEach(function (emailInput) {
        var passwordField = document.querySelector('[data-email-gated-password]');
        var passwordInput = passwordField.querySelector('input');

        function updatePasswordVisibility() {
            var hasEmail = emailInput.value.trim().length > 0;
            passwordField.hidden = !hasEmail;
            passwordField.setAttribute('aria-hidden', hasEmail ? 'false' : 'true');
            passwordInput.disabled = !hasEmail;
        }

        emailInput.addEventListener('input', updatePasswordVisibility);
        updatePasswordVisibility();
    });
</script>
@endsection
