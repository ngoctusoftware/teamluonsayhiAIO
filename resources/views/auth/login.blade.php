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