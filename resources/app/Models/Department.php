<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use App\Models\Galleryimage;


class Department extends Model

{

    use HasFactory;
    
    
    
    
    //  protected $casts = [
    //     'downMainTitle' =>'json',
       
    // ];
    
    
    
   

    // public function getDownMainTitleAttribute($value)
    // {
    //     return array_values(json_decode($value, true) ?: []);
    // }

    // public function setDownMainTitleAttribute($value)
    // {
    //     $this->attributes['downMainTitle'] = json_encode(array_values($value));
    // }
    
    
    
    
    
    
    public function getCrsCoursesAttribute($value)
    {
        return explode(',', $value);
    }

    public function setCrsCoursesAttribute($value)
    {
        $this->attributes['crsCourses'] = implode(',', $value);
    }
    
    public function getEvtEventsAttribute($value)
    {
        return explode(',', $value);
    }

    public function setEvtEventsAttribute($value)
    {
        $this->attributes['evtEvents'] = implode(',', $value);
    }
    
    public function getAchvFacultyAchivListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setAchvFacultyAchivListAttribute($value)
    {
        $this->attributes['achvFacultyAchivList'] = implode(',', $value);
    }
    
    public function getAchvStudentAchivListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setAchvStudentAchivListAttribute($value)
    {
        $this->attributes['achvStudentAchivList'] = implode(',', $value);
    }
    
    public function getPubListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setPubListAttribute($value)
    {
        $this->attributes['pubList'] = implode(',', $value);
    }
    
    public function getSrvListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setSrvListAttribute($value)
    {
        $this->attributes['srvList'] = implode(',', $value);
    }
    
    public function getMmListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setMmListAttribute($value)
    {
        $this->attributes['mmList'] = implode(',', $value);
    }
    
    public function getCaListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setCaListAttribute($value)
    {
        $this->attributes['caList'] = implode(',', $value);
    }
    
    public function getDownClassTimeTableListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setDownClassTimeTableListAttribute($value)
    {
        $this->attributes['downClassTimeTableList'] = implode(',', $value);
    }
    
    public function getDownCourseStructureListAttribute($value)
    {
        return explode(',', $value);
    }

    public function setDownCourseStructureListAttribute($value)
    {
        $this->attributes['downCourseStructureList'] = implode(',', $value);
    }

}

