<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departmentpgtabcontent extends Model
{
    use HasFactory;
    
    
     public function captions(){
        return $this->hasMany('App\Models\DepartmentspgFile','category_id','id');
    }
}