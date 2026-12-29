<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = ['words' => 'array', 'pages' => 'array'];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
