<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Library extends Model
{
    use HasFactory;
    
     protected $table = 'librarys'; 
    
     public function getEventsAttribute($value)
    {
        return explode(',', $value);
    }

    public function setEventsAttribute($value)
    {
        $this->attributes['events'] = implode(',', $value);
    }
}
