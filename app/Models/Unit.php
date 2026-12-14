<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Unit extends Model
{
    protected $guarded=[];
    protected $casts=['words'=>'array','pages'=>'array'];
    public function questions(){return $this->hasMany(Question::class);}
}
