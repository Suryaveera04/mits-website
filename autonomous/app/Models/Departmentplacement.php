<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departmentplacement extends Model
{
    use HasFactory;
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