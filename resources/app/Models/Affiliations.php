<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Affiliationsspdf;
class Affiliations extends Model
{
    use HasFactory;
 protected $table = 'affiliationss'; 

   
    protected $fillable = ['title','pdfFile','link'];
   
    public function affiliationsspdf()
    {
        return $this->hasMany(Affiliationsspdf::class,'category_id');
    }
   
}