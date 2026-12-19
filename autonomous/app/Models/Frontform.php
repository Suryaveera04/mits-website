<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Frontform extends Model
{
    use HasFactory;

    public $fillable = ['formType', 'formData'];
}