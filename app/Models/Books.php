<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Books extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'author', 'category', 'isbn', 'price',
        'quantity', 'cover', 'description', 'is_visible',
    ];

    protected $casts = [
        'price' => 'integer',
        'quantity' => 'integer',
        'is_visible' => 'boolean',
    ];

    public function coverUrl(): string
    {
        if (str_starts_with($this->cover ?? '', 'img/books/')) {
            return asset($this->cover);
        }

        return Storage::disk('public')->url($this->cover ?? '');
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if ($keyword === null || $keyword === '') {
            return $query;
        }

        $like = '%'.addcslashes($keyword, '%_\\').'%';

        return $query->where(fn (Builder $q) => $q
            ->where('title', 'like', $like)
            ->orWhere('author', 'like', $like)
            ->orWhere('isbn', 'like', $like));
    }
}
