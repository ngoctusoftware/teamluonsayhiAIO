<div class="auth-tabs" role="tablist" aria-label="Chọn thao tác">
    <button type="button" class="auth-tab {{ old('name') ? '' : 'active' }}" id="login-tab" role="tab" aria-selected="{{ old('name') ? 'false' : 'true' }}" aria-controls="login-form" data-auth-tab="login">Đăng nhập</button>
    <button type="button" class="auth-tab {{ old('name') ? 'active' : '' }}" id="register-tab" role="tab" aria-selected="{{ old('name') ? 'true' : 'false' }}" aria-controls="register-form" data-auth-tab="register">Tạo tài khoản</button>
</div>