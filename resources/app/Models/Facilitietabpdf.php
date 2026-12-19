<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Facilitiestab;
class Facilitietabpdf extends Model
{
      use HasFactory;
     public $timestamps = false;
     protected $fillable = ['pdf_title','pdf','link'];
   
   public function facilitiestab()
    {
        return $this->belongsTo(Facilitiestab::class,'category_id');
    }
    
    
}
