<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Studentclubpdf;
class Studentclub extends Model
{
    use HasFactory;
     protected $fillable = ['pdf_title','pdf','pdf_link'];
   
    public function studentclubpdf()
    {
        return $this->hasMany(Studentclubpdf::class,'category_id');
    }
}
