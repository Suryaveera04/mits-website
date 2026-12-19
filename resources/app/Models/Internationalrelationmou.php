<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Internationalrelationmou extends Model
{
    use HasFactory;

    protected $casts = [
        'listOfLinks' =>'json',
       
    ];

    public function getListOfLinksAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setListOfLinksAttribute($value)
    {
        $this->attributes['listOfLinks'] = json_encode(array_values($value));
    }

   
}