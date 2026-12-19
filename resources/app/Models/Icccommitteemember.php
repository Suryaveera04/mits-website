<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Icccommitteemember extends Model
{
    use HasFactory;
     
  protected $table = 'icccommitteemembers';
    
     public function Icccommitteemember()
    {
        return $this->belongsToMany(Icccommitteemember::class);
    }
}