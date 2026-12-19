<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fundingagencie extends Model
{
    use HasFactory;
    
    
    public function getResearchAreasAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setResearchAreasAttribute($value)
    {
        $this->attributes['research_areas'] = json_encode(array_values($value));
    }
}