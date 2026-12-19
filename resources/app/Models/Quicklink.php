<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 use App\Models\Nptel;
class Quicklink extends Model
{
    use HasFactory;
   
     protected $table = 'quicklinks'; 
  
  
  protected $fillable = ['title','pdf','link'];
   
   public function nptel()
    {
        return $this->belongsTo(Nptel::class,'category_id');
    }
  
  
    
}