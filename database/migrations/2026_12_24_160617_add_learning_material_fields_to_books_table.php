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
        Schema::table('books', function (Blueprint $table) {
            if (! Schema::hasColumn('books', 'author')) {
                $table->string('author')->nullable()->after('title');
            }
            if (! Schema::hasColumn('books', 'category')) {
                $table->string('category', 100)->nullable()->after('author');
            }
            if (! Schema::hasColumn('books', 'isbn')) {
                $table->string('isbn', 20)->nullable()->after('category');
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
        });

        $indexNames = collect(Schema::getIndexes('books'))->pluck('name');

        Schema::table('books', function (Blueprint $table) use ($indexNames) {
            if (Schema::hasColumn('books', 'category') && ! $indexNames->contains('books_category_index')) {
                $table->index('category', 'books_category_index');
            }
            if (Schema::hasColumn('books', 'isbn') && ! $indexNames->contains('books_isbn_unique')) {
                $table->unique('isbn', 'books_isbn_unique');
            }
        });

        if (Schema::hasColumn('books', 'author')) {
            DB::table('books')
                ->whereNull('author')
                ->orWhere('author', '')
                ->update(['author' => 'TEAM LUON SAY HI']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique('books_isbn_unique');
            $table->dropIndex('books_category_index');
            $table->dropColumn([
                'author',
                'category',
                'isbn',
                'price',
                'quantity',
                'cover',
                'description',
                'is_visible',
            ]);
        });
    }
};
