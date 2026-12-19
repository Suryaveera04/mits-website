<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Facilitiessubtab;
class Facilitiepdf extends Model
{
      use HasFactory;
     public $timestamps = false;
     protected $fillable = ['pdf_title','pdf','link'];
   
   public function facilitiessubtab()
    {
        return $this->belongsTo(Facilitiessubtab::class,'category_id');
    }
    
    
}
