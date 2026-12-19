<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use App\Models\Facilitiepdf;

class Facilitiessubtab extends Model
{
     public $timestamps = false;
    use HasFactory;
     protected $fillable = ['pdf_title','pdf','link'];
   
    public function facilitiepdf()
    {
        return $this->hasMany(Facilitiepdf::class,'category_id');
    }
}

