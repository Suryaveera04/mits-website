<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departmentaboutsidebar extends Model
{
    use HasFactory;
    // protected $casts = [
    //     'pdfFile' =>'json',
    // ];
    
    
    //  public function setPicturesAttribute($pictures)
    // {
    //     if (is_array($pictures)) {
    //         $this->attributes['pictures'] = json_encode($pictures);
    //     }
    // }



//   public function getPicturesAttribute($pictures)
//     {
//         return json_decode($pictures, true);
//     }
    
    // public function getCaptionsAttribute($captions)
    // {
    //     return json_decode($captions, true);
    // }



  public function captions(){
        return $this->hasMany('App\Models\DepartmentsAboutFile','category_id','id');
    }
    
}