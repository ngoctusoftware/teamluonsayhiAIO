<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('supports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image_path');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->index(['position', 'id']);
        });

        $now = now();
        DB::table('supports')->insert([
            [
                'title' => 'Tổng quan website Team Lượn',
                'image_path' => 'img/supports/001.jpg',
                'position' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Đăng nhập và nộp bài',
                'image_path' => 'img/supports/002.jpg',
                'position' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Kho học liệu, Mindmap và luyện tập',
                'image_path' => 'img/supports/003.jpg',
                'position' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Tiến độ, thông báo và quy chế 7–10–15',
                'image_path' => 'img/supports/004.jpg',
                'position' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Lịch đấu và chuẩn bị tranh biện',
                'image_path' => 'img/supports/005.jpg',
                'position' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Bảo mật tài khoản, học liệu và xử lý lỗi',
                'image_path' => 'img/supports/006.jpg',
                'position' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('categories')
            ->where('slug', 'admin-support')
            ->where('link', '/admin')
            ->update(['link' => '/admin/support', 'updated_at' => $now]);

        $rootRoleId = DB::table('roles')->where('slug', 'root')->value('id');
        $supportCategoryId = DB::table('categories')->where('slug', 'admin-support')->value('id');

        if ($rootRoleId !== null && $supportCategoryId !== null) {
            DB::table('category_role')->insertOrIgnore([
                'role_id' => $rootRoleId,
                'category_id' => $supportCategoryId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $rootRoleId = DB::table('roles')->where('slug', 'root')->value('id');
        $supportCategoryId = DB::table('categories')->where('slug', 'admin-support')->value('id');

        if ($rootRoleId !== null && $supportCategoryId !== null) {
            DB::table('category_role')
                ->where('role_id', $rootRoleId)
                ->where('category_id', $supportCategoryId)
                ->delete();
        }

        DB::table('categories')
            ->where('slug', 'admin-support')
            ->where('link', '/admin/support')
            ->update(['link' => '/admin']);

        Schema::dropIfExists('supports');
    }
};
