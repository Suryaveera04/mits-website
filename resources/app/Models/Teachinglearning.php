<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teachinglearning extends Model
{
    use HasFactory;
    
   
    
    public function setImageAttribute($image)
{
    if (is_array($image)) {
        $this->attributes['image'] = json_encode($image);
    }
}

   public function getImageAttribute($image)
  {
    return json_decode($image, true);
  }
}
