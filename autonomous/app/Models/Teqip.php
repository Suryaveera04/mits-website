<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class Teqip extends Model

{

    use HasFactory;
    
  
    
    public function getTqEventsAttribute($value)
    {
        return explode(',', $value);
    }

    public function setTqEventsAttribute($value)
    {
        $this->attributes['tqEvents'] = implode(',', $value);
    }
    
    

}

