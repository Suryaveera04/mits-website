<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
    use HasFactory;
    
      protected $casts = [
        'rightImage' =>'json',
        'contact' =>'json',
        'trainingteam' =>'json',
    ];
     protected $fillable = ['rightImage'];
    
    public function setRightImageAttribute($rightImage)
{
    if (is_array($rightImage)) {
        $this->attributes['rightImage'] = json_encode($rightImage);
    }
}

public function getRightImageAttribute($rightImage)
{
    return json_decode($rightImage, true);
}



 public function getContactAttribute($contact)
    {
        return array_values(json_decode($contact, true) ?: []);
    }

    public function setContactAttribute($contact)
    {
        $this->attributes['contact'] = json_encode(array_values($contact));
    }
    
    
    public function getCoTrainingTeamAttribute($trainingteam)
    {
        return array_values(json_decode($trainingteam, true) ?: []);
    }

    public function setTrainingTeamAttribute($trainingteam)
    {
        $this->attributes['trainingteam'] = json_encode(array_values($trainingteam));
    }

}