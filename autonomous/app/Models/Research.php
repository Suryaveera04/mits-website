<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Research extends Model
{
    use HasFactory;
     protected $table = 'researchs'; 
    
    protected $casts = [
       
        'impLinks' =>'json',
        'scientificlink'=>'json',
    ];

   
    public function getImpLinksAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setImpLinksAttribute($value)
    {
        $this->attributes['impLinks'] = json_encode(array_values($value));
    }
    
    public function getScientificLinkAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setScientificLinkAttribute($value)
    {
        $this->attributes['scientificlink'] = json_encode(array_values($value));
    }

   
}