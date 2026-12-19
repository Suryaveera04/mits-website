<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Courseattainment;
class Courseattainmentpdf extends Model
{
    use HasFactory;
     protected $fillable = ['title','pdfFile'];
   
   public function gallery()
    {
        return $this->belongsTo(Courseattainment::class,'category_id');
    }
    
    
}
