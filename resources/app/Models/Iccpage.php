<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class Iccpage extends Model

{

    use HasFactory;
    
    public function getEventsAttribute($value)
    {
        return explode(',', $value);
    }

    public function setEventsAttribute($value)
    {
        $this->attributes['events'] = implode(',', $value);
    }
    
   


     public function getCommitteeMembersAttribute($value)
    {
        return explode(',', $value);
    }

    public function setCommitteeMembersAttribute($value)
    {
        $this->attributes['committeeMembers'] = implode(',', $value);
    }

}

