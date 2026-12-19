<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Studentclub;
class Studentclubpdf extends Model
{
    use HasFactory;
      protected $fillable = ['pdf_title','pdf','pdf_link'];
   
   public function studentclub()
    {
        return $this->belongsTo(Studentclub::class,'category_id');
    }
    
    
}
