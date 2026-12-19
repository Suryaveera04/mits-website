<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Affiliations;
class Affiliationsspdf extends Model
{
    use HasFactory;
 protected $table = 'affiliationsspdfs'; 

   
    protected $fillable = ['title','pdfFile','link'];
   
   public function affiliations()
    {
        return $this->belongsTo(Affiliations::class,'category_id');
    }
   
}