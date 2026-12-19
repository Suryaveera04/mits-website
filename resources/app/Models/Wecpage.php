<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class Wecpage extends Model

{

    use HasFactory;
    
    
     protected $casts = [
        'committeemember' =>'json',
       
    ];

    public function getCommitteeMemberAttribute($value)
    {
        return array_values(json_decode($value, true) ?: []);
    }

    public function setCommitteeMemberAttribute($value)
    {
        $this->attributes['committeemember'] = json_encode(array_values($value));
    }
    
    
    
    

}

