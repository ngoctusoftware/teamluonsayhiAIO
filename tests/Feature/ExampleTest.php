<?php

namespace Tests\Feature;

use App\Models\Icon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_login_page_renders_authentication_forms(): void
    {
        $eyeSvg = '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3" /></svg>';
        $eyeOffSvg = '<svg viewBox="0 0 24 24"><path d="M2 2 22 22" /></svg>';

        Icon::query()->create(['name' => 'eye', 'img_url' => $eyeSvg]);
        Icon::query()->create(['name' => 'eye-off', 'img_url' => $eyeOffSvg]);

        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Đăng nhập Gmail');
        $response->assertSee('Đăng ký tài khoản phụ huynh');
        $response->assertSee('Tiếp tục với Google');
        $response->assertSee('Đăng ký bằng Google');
        $response->assertSee('Gmail phụ huynh / Leader / Admin đã cấp quyền');
        $response->assertSee('Vào Nhà Bìm Mộc');
        $response->assertSee('VÀO NHANH 1 CHẠM ĐỂ TRẢI NGHIỆM NGAY');
        $response->assertSee('Phụ huynh mẫu');
        $response->assertSee('Bim Bim &amp; Mộc Nhi', false);
        $response->assertSee('Leader / Referee');
        $response->assertSee('Cô An (Chấm bài)');
        $response->assertSee('Admin Center');
        $response->assertSee('7 module quản trị');
        $response->assertSee('data-email-gated-password', false);
        $response->assertSee('hidden aria-hidden="true"', false);
        $response->assertSee('disabled', false);
        $response->assertSee('data-password-toggle', false);
        $response->assertSee('data-password-icon="hidden"', false);
        $response->assertSee('data-password-icon="visible"', false);
        $response->assertSee($eyeSvg, false);
        $response->assertSee($eyeOffSvg, false);
        $response->assertSee('class="auth-page"', false);
        $response->assertDontSee('<header>', false);
        $response->assertDontSee('<footer>', false);
    }
}
