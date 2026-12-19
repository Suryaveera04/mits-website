<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nss extends Model
{
    use HasFactory;
    
     protected $table = 'nsss'; 
      public function getEvtEventsAttribute($value)
    {
        return explode(',', $value);
    }

    public function setEvtEventsAttribute($value)
    {
        $this->attributes['evtEvents'] = implode(',', $value);
    }
}