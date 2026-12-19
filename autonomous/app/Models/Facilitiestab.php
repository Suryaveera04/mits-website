<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Facilitietabpdf;
class Facilitiestab extends Model
{
    public $timestamps = false;
    use HasFactory;

 protected $fillable = ['pdf_title','pdf','link'];
   
    public function facilitietabpdf()
    {
        return $this->hasMany(Facilitietabpdf::class,'category_id');
    }
   
}