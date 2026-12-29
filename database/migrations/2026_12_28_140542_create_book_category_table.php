<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // VD: Debate Pro Junior, Debate Challenge
            $table->string('slug')->unique(); // VD: debate-pro-junior, debate-challenge
            $table->text('description')->nullable(); // Mô tả ngắn về danh mục (tùy chọn)
            $table->string('thumbnail')->nullable(); // Ảnh đại diện danh mục (tùy chọn)
            $table->integer('sort_order')->default(0); // Thứ tự hiển thị
            $table->boolean('is_active')->default(true); // Trạng thái bật/tắt
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books_categories');
    }
};
