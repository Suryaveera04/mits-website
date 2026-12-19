<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Placlist;
class Placementstattable extends Model
{
    use HasFactory;
     public function placlist()
    {
        return $this->hasMany(Placlist::class,'category_id');
    }
    
}