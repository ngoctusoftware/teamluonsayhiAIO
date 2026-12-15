<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Khách', 'slug' => 'guest'],
            ['name' => 'Phụ huynh', 'slug' => 'parent'],
            ['name' => 'Học sinh', 'slug' => 'student'],
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Leader', 'slug' => 'leader'],
            ['name' => 'Referee', 'slug' => 'referee'],
            ['name' => 'Root', 'slug' => 'root'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name']],
            );
        }
    }
}
