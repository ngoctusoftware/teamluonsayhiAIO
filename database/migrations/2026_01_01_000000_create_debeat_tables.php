<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->longText('preface')->nullable();
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $t->softDeletes();
        });
        Schema::create('units', function (Blueprint $t) {
            $t->id();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('number');
            $t->string('title');
            $t->json('words');
            $t->json('pages');
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $t->softDeletes();
        });
        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $t->string('section');
            $t->text('prompt');
            $t->json('choices')->nullable();
            $t->string('answer');
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $t->softDeletes();
        });
        Schema::create('progress', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $t->text('writing')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $t->softDeletes();
            $t->unique(['user_id', 'unit_id']);
        });
        Schema::create('attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('score');
            $t->unsignedInteger('total');
            $t->json('answers');
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $t->softDeletes();
        });
        Schema::create('comments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('unit_id')->nullable()->constrained()->nullOnDelete();
            $t->text('body');
            $t->timestamps();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        foreach (['comments', 'attempts', 'progress', 'questions', 'units', 'books'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
