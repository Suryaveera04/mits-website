<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Galleryimage;
class Gallery extends Model
{
    use HasFactory;
     protected $fillable = ['image','status'];
   
    public function galleryimage()
    {
        return $this->hasMany(Galleryimage::class,'category_id');
    }
    
    public function setImageAttribute($pictures)
{
    if (is_array($pictures)) {
        $this->attributes['image'] = json_encode($pictures);
    }
}

public function getImageAttribute($pictures)
{
    return json_decode($pictures, true);
}
}
