<div class="auth-tabs" role="tablist" aria-label="Chọn thao tác">
    <button type="button" class="auth-tab {{ old('name') ? '' : 'active' }}" id="login-tab" role="tab" aria-label="Đăng nhập Gmail" aria-selected="{{ old('name') ? 'false' : 'true' }}" aria-controls="login-form" data-auth-tab="login">
        <span class="auth-tab-number" aria-hidden="true">01</span>
        <span class="auth-tab-copy">
            <span class="auth-tab-title">Đăng nhập Gmail</span>
        </span>
    </button>
    <button type="button" class="auth-tab {{ old('name') ? 'active' : '' }}" id="register-tab" role="tab" aria-label="Đăng ký tài khoản phụ huynh" aria-selected="{{ old('name') ? 'true' : 'false' }}" aria-controls="register-form" data-auth-tab="register">
        <span class="auth-tab-number" aria-hidden="true">02</span>
        <span class="auth-tab-copy">
            <span class="auth-tab-title">Đăng ký tài khoản phụ huynh</span>
        </span>
    </button>
</div>