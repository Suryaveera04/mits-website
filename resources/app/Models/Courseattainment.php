<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Courseattainmentpdf;
class Courseattainment extends Model
{
    use HasFactory;
    
     public function courseattainmentpdf()
    {
        return $this->hasMany(Courseattainmentpdf::class,'category_id');
    }
}