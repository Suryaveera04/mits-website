<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mijbrsubscription extends Model
{
    use HasFactory;
     protected $table = 'mijbrsubscriptions'; 
    
    protected $casts = [
       
        'indian' =>'json',
        'foreign' =>'json',
        
    ];

   
    public function getIndianAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setIndianAttribute($value)
    {
        $this->attributes['indian'] = json_encode(array_values($value));
    }
    
     public function getForeignAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setForeignAttribute($value)
    {
        $this->attributes['foreign'] = json_encode(array_values($value));
    }

   
}