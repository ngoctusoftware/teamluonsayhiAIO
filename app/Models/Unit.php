<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = ['words' => 'array', 'pages' => 'array'];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Books::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
