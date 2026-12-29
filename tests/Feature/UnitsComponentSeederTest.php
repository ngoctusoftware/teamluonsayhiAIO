<?php

namespace Tests\Feature;

use Database\Seeders\UnitsComponentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitsComponentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_units_component_seeder_creates_components_idempotently(): void
    {
        $this->seed(UnitsComponentSeeder::class);
        $this->seed(UnitsComponentSeeder::class);

        $this->assertDatabaseCount('units_components', 3);
        $this->assertDatabaseHas('units_components', [
            'title' => 'Từ vựng',
            'description' => 'Các từ và cụm từ trọng tâm của bài học.',
            'status' => 1,
            'created_by' => null,
            'updated_by' => null,
            'deleted_by' => null,
            'deleted_at' => null,
        ]);
    }
}
