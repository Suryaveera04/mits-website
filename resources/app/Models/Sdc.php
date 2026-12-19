<?php



namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class Sdc extends Model

{

    use HasFactory;
    
     protected $table = 'sdcs'; 
      public function getEventAttribute($value)
    {
        return explode(',', $value);
    }

    public function setEventAttribute($value)
    {
        $this->attributes['event'] = implode(',', $value);
    }
    
   

}

