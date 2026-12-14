<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Attempt extends Model
{
    protected $guarded=[];
    protected $casts=['answers'=>'array'];
    public function unit(){return $this->belongsTo(Unit::class);}
    public function user(){return $this->belongsTo(User::class);}
}
