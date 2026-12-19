<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Board;
class Boardmember extends Model
{
    use HasFactory;
     protected $fillable = ['image','name','desp','designation'];
   
   public function board()
    {
        return $this->belongsTo(Board::class,'category_id');
    }
    
  
}
