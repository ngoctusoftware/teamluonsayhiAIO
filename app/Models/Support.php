<?php

namespace App\Models;

use Database\Factories\SupportFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Support extends Model
{
    /** @use HasFactory<SupportFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'image_path', 'position'];

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if ($keyword === null || $keyword === '') {
            return $query;
        }

        $like = '%'.addcslashes($keyword, '%_\\').'%';

        return $query->where('title', 'like', $like);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    public function imageUrl(): string
    {
        if (str_starts_with($this->image_path, 'img/support/') || str_starts_with($this->image_path, 'img/supports/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
