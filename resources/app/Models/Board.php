<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Boardmember;
class Board extends Model
{
    use HasFactory;
     protected $fillable = ['image','status'];
   
    public function boardmember()
    {
        return $this->hasMany(Boardmember::class,'category_id');
    }
}
