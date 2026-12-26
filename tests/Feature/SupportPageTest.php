<?php

namespace Tests\Feature;

use App\Models\Support;
use App\Models\User;
use Database\Seeders\IconSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_renders_support_page_with_six_guides(): void
    {
        $this->seed(IconSeeder::class);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('site.support'));

        $response->assertOk();
        $response->assertSee('Hướng dẫn phụ huynh');
        $response->assertSee('Bảo mật tài khoản, học liệu và xử lý lỗi');
        $response->assertSee('support-guide-card', false);
        $response->assertSee('supportGuideModal', false);
    }

    public function test_authenticated_user_sees_guides_created_in_management(): void
    {
        $this->seed(IconSeeder::class);
        $guide = Support::factory()->create([
            'title' => 'Hướng dẫn do quản trị tạo',
            'image_path' => 'img/supports/001.jpg',
            'position' => 20,
        ]);

        $response = $this->actingAs(User::factory()->create())->get(route('site.support'));

        $response->assertOk()
            ->assertSee('Hướng dẫn do quản trị tạo')
            ->assertSee($guide->imageUrl(), false);
    }

    public function test_guest_is_redirected_to_login_from_support_page(): void
    {
        $response = $this->get(route('site.support'));

        $response->assertRedirect(route('login'));
    }
}
