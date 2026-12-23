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
    </form>
</div>