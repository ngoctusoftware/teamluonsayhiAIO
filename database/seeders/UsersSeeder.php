<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => env('ADMIN_EMAIL', 'admin@gmail.com'),
            'password' => Hash::make('password'),
            'role_id' => Role::query()->where('slug', 'root')->value('id'),
        ]);
        $admin->forceFill(['is_admin' => true])->save();
    }
}
