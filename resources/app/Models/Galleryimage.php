<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Gallery;
class Galleryimage extends Model
{
    use HasFactory;
     protected $fillable = ['image','status'];
   
   public function gallery()
    {
        return $this->belongsTo(Gallery::class,'category_id');
    }
    
    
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
