<div class="auth-tab-panel {{ old('name') ? '' : 'active' }}" id="login-form" role="tabpanel" aria-labelledby="login-tab">
    <div class="auth-heading">
        <h2>Đăng nhập tài khoản</h2>
        <p>Đăng nhập để tiếp tục hành trình học tập của bạn.</p>
    </div>
    <form method="post" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="auth-field">
            <label for="login-email">Email</label>
            <input id="login-email" type="email" name="email" value="{{ old('name') ? '' : old('email') }}"
                placeholder="name@example.com" autocomplete="email" required>
        </div>
        <div class="auth-field">
            <div class="auth-label-row">
                <label for="login-password">Mật khẩu</label>
            </div>
            <div class="password-field">
                <input id="login-password" type="password" name="password" placeholder="Nhập mật khẩu"
                    autocomplete="current-password" required>
                <button type="button" class="password-toggle" data-password-toggle="login-password"
                    aria-label="Hiện mật khẩu">
                    <span class="password-toggle-icon" data-password-icon="hidden" aria-hidden="true">
                        {!! $passwordIcons['eye'] !!}
                    </span>
                    <span class="password-toggle-icon" data-password-icon="visible" aria-hidden="true">
                        {!! $passwordIcons['eye-off'] !!}
                    </span>
                </button>
            </div>
        </div>
        <button type="submit" class="auth-submit">Đăng nhập <span aria-hidden="true">→</span></button>
    </form>
</div>