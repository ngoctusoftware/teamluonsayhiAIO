<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('books')) {
            Schema::table('books', function (Blueprint $table) {
                if (! Schema::hasColumn('books', 'author')) {
                    $table->string('author')->nullable()->after('title');
                }
                if (! Schema::hasColumn('books', 'category')) {
                    $table->string('category', 100)->nullable()->after('author')->index();
                }
                if (! Schema::hasColumn('books', 'isbn')) {
                    $table->string('isbn', 20)->nullable()->unique()->after('category');
                }
                if (! Schema::hasColumn('books', 'price')) {
                    $table->unsignedInteger('price')->default(0)->after('isbn');
                }
                if (! Schema::hasColumn('books', 'quantity')) {
                    $table->unsignedInteger('quantity')->default(0)->after('price');
                }
                if (! Schema::hasColumn('books', 'cover')) {
                    $table->string('cover')->nullable()->after('quantity');
                }
                if (! Schema::hasColumn('books', 'description')) {
                    $table->text('description')->nullable()->after('cover');
                }
                if (! Schema::hasColumn('books', 'is_visible')) {
                    $table->boolean('is_visible')->default(true)->after('description');
                }
                if (! Schema::hasColumn('books', 'created_by')) {
                    $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('books', 'updated_by')) {
                    $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('books', 'deleted_by')) {
                    $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
                }
                if (! Schema::hasColumn('books', 'deleted_at')) {
                    $table->softDeletes();
                }
            });

            return;
        }
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index();
            $table->string('author');
            $table->string('category', 100)->nullable()->index();
            $table->string('isbn', 20)->nullable()->unique();
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('quantity')->default(0);
            $table->string('cover')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
