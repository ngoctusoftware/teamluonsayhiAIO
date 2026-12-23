<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_renders_support_page_with_six_guides(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('site.support'));

        $response->assertOk();
        $response->assertSee('Hướng dẫn phụ huynh');
        $response->assertSee('Bảo mật tài khoản, học liệu và xử lý lỗi');
        $response->assertSee('support-guide-card', false);
        $response->assertSee('supportGuideModal', false);
    }

    public function test_guest_is_redirected_to_login_from_support_page(): void
    {
        $response = $this->get(route('site.support'));

        $response->assertRedirect(route('login'));
    }
}
