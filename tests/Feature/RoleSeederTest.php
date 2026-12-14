<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_seeder_creates_all_application_roles(): void
    {
        $this->seed(RoleSeeder::class);

        $this->assertSame(
            ['Khách', 'Phụ huynh', 'Học sinh', 'Admin', 'Leader', 'Referee'],
            Role::query()->orderBy('id')->pluck('name')->all(),
        );
    }

    public function test_new_registered_user_is_assigned_student_role(): void
    {
        $this->seed(RoleSeeder::class);

        $this->post('/register', [
            'name' => 'Nguyen Van A',
            'email' => 'student@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/');

        $this->assertTrue(
            User::query()->where('email', 'student@example.com')->firstOrFail()->role
                ->is(Role::query()->where('slug', 'student')->firstOrFail()),
        );
    }
}
