<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Journalarchivepdf;
class Journalarchivesubtab extends Model
{
    use HasFactory;

     public function journalarchivepdf()
    {
        return $this->hasMany(Journalarchivepdf::class,'category_id');
    }
}
