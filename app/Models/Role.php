<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = ['name', 'slug'];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function visibleCategories(): BelongsToMany
    {
        $categories = $this->categories();

        if ($this->slug !== 'root') {
            $categories->getQuery()->where('categories.root_only', false);
        }

        return $categories;
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
