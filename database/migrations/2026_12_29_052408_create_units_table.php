<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('units')) {
            return;
        }

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('books_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('unit_number'); // VD: 1
            $table->string('title'); // VD: Read a Book or Watch a Movie?
            $table->string('slug')->unique();
            $table->text('image_url')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->unique(['books_id', 'unit_number']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
