<?php

namespace Database\Seeders;

use App\Models\Unit;
use DB;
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
            UsersSeeder::class,
            IconSeeder::class,
            SupportSeeder::class,
            BooksCategorySeeder::class,
            UnitsComponentSeeder::class,
        ]);

        // $book = DB::table('books')->insertGetId([
        //     'title' => 'Debate Pro Junior Book 1',
        //     'author' => 'TEAM LUON SAY HI',
        //     'category' => 'Debate Pro Junior',
        //     'quantity' => 1,
        //     'is_visible' => true,
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);
        // foreach (json_decode(file_get_contents(database_path('data/units.json')), true) as $row) {
        //     $questions = $row['questions'];
        //     unset($row['questions']);
        //     $unit = Unit::create($row + ['book_id' => $book]);
        //     foreach ($questions as $q) {
        //         $unit->questions()->create($q);
        //     }
        // }
    }
}
