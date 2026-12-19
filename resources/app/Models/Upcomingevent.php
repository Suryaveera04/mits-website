<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upcomingevent extends Model
{
    use HasFactory;

    protected $casts = [
    ];
    
     public function Upcomingevent()
    {
        return $this->belongsToMany(Upcomingevent::class);
    }
   
}
