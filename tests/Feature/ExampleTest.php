<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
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
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Đăng nhập tài khoản');
        $response->assertSee('Tạo tài khoản mới');
        $response->assertSee('data-password-toggle', false);
        $response->assertSee('class="auth-page"', false);
        $response->assertDontSee('<header>', false);
        $response->assertDontSee('<footer>', false);
    }
}
