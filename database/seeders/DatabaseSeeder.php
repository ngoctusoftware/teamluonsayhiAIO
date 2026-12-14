<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use DB;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            CategoryRoleSeeder::class,
        ]);

        $book = DB::table('books')->insertGetId(['title' => 'Debate Pro Junior Book 1']);
        foreach (json_decode(file_get_contents(database_path('data/units.json')), true) as $row) {
            $questions = $row['questions'];
            unset($row['questions']);
            $unit = Unit::create($row + ['book_id' => $book]);
            foreach ($questions as $q) {
                $unit->questions()->create($q);
            }
        }
        if ($password = env('ADMIN_PASSWORD')) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => env('ADMIN_EMAIL', 'admin@gmail.com'),
                'password' => Hash::make($password),
                'role_id' => Role::query()->where('slug', 'admin')->value('id'),
            ]);
            $admin->forceFill(['is_admin' => true])->save();
        }
    }
}
