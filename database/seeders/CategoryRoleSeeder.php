<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use Illuminate\Database\Seeder;

class CategoryRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rootRole = Role::query()->where('slug', 'root')->firstOrFail();
        $rootRole->categories()->sync(Category::query()->pluck('id')->all());
    }
}
