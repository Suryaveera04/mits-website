<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Journalarchivesubtab;
class Journalarchivepdf extends Model
{
    use HasFactory;
     protected $fillable = ['pdfFile','desp','title'];
   
   public function journalarchivesubtab()
    {
        return $this->belongsTo(Journalarchivesubtab::class,'category_id');
    }
    
  
}
