<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Placementstattable;
class Placlist extends Model
{
    use HasFactory;
     protected $fillable = ['department','count'];
   
   public function placementstattable()
    {
        return $this->belongsTo(Placementstattable::class,'category_id');
    }
    
    
    
}
