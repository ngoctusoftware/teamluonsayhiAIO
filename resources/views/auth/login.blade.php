<div class="auth-tab-panel {{ old('name') ? '' : 'active' }}" id="login-form" role="tabpanel" aria-labelledby="login-tab">
    <form method="post" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="auth-field">
            <label for="login-email">Gmail phụ huynh / Leader / Admin đã cấp quyền</label>
            <input id="login-email" type="email" name="email" value="{{ old('name') ? '' : old('email') }}"
                placeholder="Nhập Gmail của bạn" autocomplete="email" data-email-gated-input required>
        </div>
        <div class="auth-field" data-email-gated-password @if (blank(old('email'))) hidden aria-hidden="true" @else aria-hidden="false" @endif>
            <div class="auth-label-row">
                <label for="login-password">Mật khẩu</label>
            </div>
            <div class="password-field">
                <input id="login-password" type="password" name="password" placeholder="Nhập mật khẩu"
                    autocomplete="current-password" @disabled(blank(old('email'))) required>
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
        <button type="submit" class="auth-submit">Vào Nhà Bìm Mộc</button>
        <a href="{{ route('auth.google') }}" class="auth-google-button">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M21.35 12.2c0-.74-.07-1.45-.19-2.13H12v4.03h5.24a4.48 4.48 0 0 1-1.94 2.94v3.06h3.14c1.84-1.69 2.91-4.18 2.91-7.9Z"/>
                <path fill="#34A853" d="M12 21.73c2.62 0 4.82-.87 6.44-2.63l-3.14-3.06c-.87.58-1.98.93-3.3.93-2.54 0-4.69-1.71-5.46-4.02H3.29v3.16A9.73 9.73 0 0 0 12 21.73Z"/>
                <path fill="#FBBC05" d="M6.54 12.95A5.85 5.85 0 0 1 6.23 12c0-.33.11-.64.31-.94V7.9H3.29A9.73 9.73 0 0 0 2.27 12c0 1.57.38 3.06 1.02 4.11l3.25-3.16Z"/>
                <path fill="#EA4335" d="M12 6.03c1.43 0 2.71.49 3.72 1.45l2.79-2.79A9.36 9.36 0 0 0 12 2.27a9.73 9.73 0 0 0-8.71 5.63l3.25 3.16C7.31 7.74 9.46 6.03 12 6.03Z"/>
            </svg>
            Tiếp tục với Google
        </a>
        <section class="auth-quick-access" aria-label="Các vai trò trải nghiệm">
            <p class="auth-quick-access-heading">VÀO NHANH 1 CHẠM ĐỂ TRẢI NGHIỆM NGAY</p>
            <ul class="auth-quick-access-list">
                <li class="auth-quick-card auth-quick-card-parent">
                    <span class="auth-quick-title"><span aria-hidden="true">👪</span> Phụ huynh mẫu</span>
                    <span class="auth-quick-note">Bim Bim &amp; Mộc Nhi</span>
                </li>
                <li class="auth-quick-card auth-quick-card-leader">
                    <span class="auth-quick-title"><span aria-hidden="true">🎓</span> Leader / Referee</span>
                    <span class="auth-quick-note">Cô An (Chấm bài)</span>
                </li>
                <li class="auth-quick-card auth-quick-card-admin">
                    <span class="auth-quick-title"><span aria-hidden="true">🛡</span> Admin Center</span>
                    <span class="auth-quick-note">7 module quản trị</span>
                </li>
            </ul>
        </section>
    </form>
</div>