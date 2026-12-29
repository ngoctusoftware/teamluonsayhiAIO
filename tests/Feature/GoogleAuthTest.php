<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_http_client_uses_the_project_ca_bundle(): void
    {
        $caBundle = config('services.google.guzzle.verify');

        $this->assertSame(storage_path('certs/cacert.pem'), $caBundle);
        $this->assertFileExists($caBundle);
    }

    public function test_google_redirect_uses_google_provider(): void
    {
        $response = $this->get(route('auth.google'));

        $response->assertRedirect();
        $this->assertStringContainsString('accounts.google.com', (string) $response->headers->get('Location'));
    }

    public function test_google_callback_creates_and_logs_in_guest_user(): void
    {
        $guestRole = Role::create(['name' => 'Guest', 'slug' => 'guest']);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-new-123',
            'name' => 'Google Parent',
            'email' => 'parent@example.com',
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'google_id' => 'google-new-123',
            'email' => 'parent@example.com',
            'name' => 'Google Parent',
            'role_id' => $guestRole->id,
        ]);
    }

    public function test_google_callback_links_existing_email_account(): void
    {
        $guestRole = Role::create(['name' => 'Guest', 'slug' => 'guest']);
        $existingUser = User::create([
            'name' => 'Existing Parent',
            'email' => 'existing@example.com',
            'password' => bcrypt('password'),
            'role_id' => $guestRole->id,
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-existing-456',
            'name' => 'Existing Parent',
            'email' => 'existing@example.com',
        ]));

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($existingUser);
        $this->assertDatabaseHas('users', [
            'id' => $existingUser->id,
            'google_id' => 'google-existing-456',
            'email' => 'existing@example.com',
        ]);
    }
}
