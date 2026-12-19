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
        foreach ([
            'quan-ly-nguoi-dung' => ['user', 'users'],
            'quan-ly-vai-tro' => ['user-plus', 'shield'],
            'quan-ly-danh-muc' => ['library', 'folder'],
            'quan-ly-phan-quyen' => ['settings', 'key'],
        ] as $slug => [$oldIcon, $newIcon]) {
            DB::table('categories')
                ->where('slug', $slug)
                ->where('icon', $oldIcon)
                ->update(['icon' => $newIcon]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ([
            'quan-ly-nguoi-dung' => ['users', 'user'],
            'quan-ly-vai-tro' => ['shield', 'user-plus'],
            'quan-ly-danh-muc' => ['folder', 'library'],
            'quan-ly-phan-quyen' => ['key', 'settings'],
        ] as $slug => [$newIcon, $oldIcon]) {
            DB::table('categories')
                ->where('slug', $slug)
                ->where('icon', $newIcon)
                ->update(['icon' => $oldIcon]);
        }
    }
};
