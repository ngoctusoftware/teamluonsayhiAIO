<div class="auth-tab-panel {{ old('name') ? 'active' : '' }}" id="register-form" role="tabpanel" aria-labelledby="register-tab">
    <div class="auth-heading">
        <h2>Đăng ký tài khoản phụ huynh</h2>
        <p>Tạo tài khoản để đồng hành và theo dõi tiến độ học tập của con.</p>
    </div>
    <form method="post" action="{{ url('register') }}" class="auth-form">
        @csrf
        <div class="auth-field">
            <label for="register-name">Họ và tên</label>
            <input id="register-name" type="text" name="name" value="{{ old('name') }}" placeholder="Nguyễn Văn An"
                autocomplete="name" maxlength="100" required>
        </div>
        <div class="auth-field">
            <label for="register-email">Email</label>
            <input id="register-email" type="email" name="email" value="{{ old('name') ? old('email') : '' }}"
                placeholder="name@example.com" autocomplete="email" required>
        </div>
        <div class="auth-field">
            <label for="register-password">Mật khẩu</label>
            <div class="password-field">
                <input id="register-password" type="password" name="password" placeholder="Tối thiểu 8 ký tự"
                    autocomplete="new-password" minlength="8" required>
                <button type="button" class="password-toggle" data-password-toggle="register-password"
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
        <div class="auth-field">
            <label for="register-password-confirmation">Nhập lại mật khẩu</label>
            <div class="password-field">
                <input id="register-password-confirmation" type="password" name="password_confirmation"
                    placeholder="Nhập lại mật khẩu" autocomplete="new-password" minlength="8" required>
                <button type="button" class="password-toggle" data-password-toggle="register-password-confirmation"
                    aria-label="Hiện mật khẩu xác nhận">
                    <span class="password-toggle-icon" data-password-icon="hidden" aria-hidden="true">
                        {!! $passwordIcons['eye'] !!}
                    </span>
                    <span class="password-toggle-icon" data-password-icon="visible" aria-hidden="true">
                        {!! $passwordIcons['eye-off'] !!}
                    </span>
                </button>
            </div>
        </div>
        <button type="submit" class="auth-submit">Tạo tài khoản <span aria-hidden="true">→</span></button>
        <a href="{{ route('auth.google') }}" class="auth-google-button">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M21.35 12.2c0-.74-.07-1.45-.19-2.13H12v4.03h5.24a4.48 4.48 0 0 1-1.94 2.94v3.06h3.14c1.84-1.69 2.91-4.18 2.91-7.9Z"/>
                <path fill="#34A853" d="M12 21.73c2.62 0 4.82-.87 6.44-2.63l-3.14-3.06c-.87.58-1.98.93-3.3.93-2.54 0-4.69-1.71-5.46-4.02H3.29v3.16A9.73 9.73 0 0 0 12 21.73Z"/>
                <path fill="#FBBC05" d="M6.54 12.95A5.85 5.85 0 0 1 6.23 12c0-.33.11-.64.31-.94V7.9H3.29A9.73 9.73 0 0 0 2.27 12c0 1.57.38 3.06 1.02 4.11l3.25-3.16Z"/>
                <path fill="#EA4335" d="M12 6.03c1.43 0 2.71.49 3.72 1.45l2.79-2.79A9.36 9.36 0 0 0 12 2.27a9.73 9.73 0 0 0-8.71 5.63l3.25 3.16C7.31 7.74 9.46 6.03 12 6.03Z"/>
            </svg>
            Đăng ký bằng Google
        </a>
    </form>
</div>