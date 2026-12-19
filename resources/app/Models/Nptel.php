<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 use App\Models\Quicklink;
class Nptel extends Model
{
    use HasFactory;
   
     protected $table = 'nptels'; 
  
  
  
   public function quicklink()
    {
        return $this->hasMany(Quicklink::class,'category_id');
    }
  
  
  
  
  
  
  
   public function getcommitteesAttribute($value)
    {
         return array_values(json_decode($value, true) ?: []);
    }

    public function setcommitteesAttribute($value)
    {
        $this->attributes['committees'] = json_encode(array_values($value));
    }
  
  
    
  
   public function getOtherlinkAttribute($value)
    {
         return array_values(json_decode($value, true) ?: []);
    }

    public function setOtherlinkAttribute($value)
    {
        $this->attributes['otherlink'] = json_encode(array_values($value));
    }
  
  
  
   
  
}