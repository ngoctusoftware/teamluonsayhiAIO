<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('categories')
            ->where('slug', 'quan-ly-phan-quyen')
            ->update(['icon' => 'lock']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('categories')
            ->where('slug', 'quan-ly-phan-quyen')
            ->where('icon', 'lock')
            ->update(['icon' => 'key']);
    }
};
