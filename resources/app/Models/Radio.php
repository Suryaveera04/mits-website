<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Programimage;
class Radio extends Model
{
    use HasFactory;
    protected $table = 'radios'; 
    
    public function programimage()
    {
        return $this->hasMany(Programimage::class,'category_id');
    }
    
     public function getImagegalleryAttribute($imagegallery)
  {
    return json_decode($imagegallery, true);
  }
      public function setImagegalleryAttribute($imagegallery)
    {
    if (is_array($imagegallery)) {
        $this->attributes['imagegallery'] = json_encode($imagegallery);
       }
    }

  
  
  
  
    
       public function getProgramScheduleAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setProgramScheduleAttribute($value)
    {
        $this->attributes['program_schedule'] = json_encode(array_values($value));
    }
    
    

    
    public function setProgramimageAttribute($programimage)
    {
    if (is_array($programimage)) {
        $this->attributes['programimage'] = json_encode($programimage);
       }
    }

   public function getProgramimageAttribute($programimage)
  {
    return json_decode($programimage, true);
  }
}






















