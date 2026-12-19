<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Radio;
class Programimage extends Model
{
    use HasFactory;
     protected $fillable = ['image','title'];
   
   public function radio()
    {
        return $this->belongsTo(Radio::class,'category_id');
    }
    
    
}
