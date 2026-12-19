<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tip extends Model
{
    use HasFactory;

    protected $casts = [
        'listOfLinks' =>'json',
        'impLinks' =>'json',
        'acheivements' =>'json',
    ];

    public function getListOfLinksAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setListOfLinksAttribute($value)
    {
        $this->attributes['listOfLinks'] = json_encode(array_values($value));
    }

    public function getImpLinksAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setImpLinksAttribute($value)
    {
        $this->attributes['impLinks'] = json_encode(array_values($value));
    }

    public function getAcheivementsAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setAcheivementsAttribute($value)
    {
        $this->attributes['acheivements'] = json_encode(array_values($value));
    }
}