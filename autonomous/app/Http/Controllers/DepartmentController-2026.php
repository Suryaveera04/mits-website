<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Department;
use App\Models\Course;
use App\Models\Departmentugtabcontent;
use App\Models\Departmentpgtabcontent;
use App\Models\Upcomingevent;
use App\Models\Facultyachievement;
use App\Models\Studentachievement;
use App\Models\Publication;
use App\Models\Survey;
use App\Models\Menteementor;
use App\Models\Departmentenoticeboard;
use App\Models\Menteementorpdf;
use App\Models\DepartmentsFile;
use App\Models\DepartmentspgFile;
use App\Models\Faculty;
use App\Models\Departmentaboutsidebar;
use App\Models\DepartmentsAboutFile;
use App\Models\Subdepartment;
use App\Models\Departmentnewtab;
use App\Models\Eventsubtab;
use App\Models\Departmentplacement;
use App\Models\Departmentresearch;
use App\Models\Departmentfacilitie;
use App\Models\Departmentobe;
use App\Models\Courseattainment;
use App\Models\Courseattainmentpdf;

class DepartmentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index($id)
    {
       
        $department = Department::where('id', $id)->where('showTabOne', 1)->get();
        
       
        
        $courseId = ($department['0']->crsCourses);
       
        $course = Course::select('heading')->whereIn('id', $courseId)->where('showOnHomePage', 1)->get();
       
       $tabcourse = Courseattainment::where('deparmentsSelected', $id)->where('status', 1)->get();
       
       //$tabcoursePdf = Courseattainmentpdf::get();
        $tabcourse_id = [];
        foreach($tabcourse as $data)
        {
            $tabcourse_id[] = $data->id; 
        }
        
        $tabcoursePdf = Courseattainmentpdf::whereIn('category_id', $tabcourse_id)->get();
       
       
       
       
       
       
       
       
        $departmentUgContent = Departmentugtabcontent::where('deparmentsSelected', $id)->where('status', 1)->get();
        $category_id = [];
        foreach($departmentUgContent as $data)
        {
            $category_id[] = $data->id; 
        }
        
        $ugPdf = DepartmentsFile::whereIn('category_id', $category_id)->get();
        
        
         $departmentPgContent = Departmentpgtabcontent::where('deparmentsSelected', $id)->where('status', 1)->get();
        $categorypg_id = [];
        foreach($departmentPgContent as $data)
        {
            $categorypg_id[] = $data->id; 
        }
        
        $pgPdf = DepartmentspgFile::whereIn('category_id', $categorypg_id)->get();
        
        
        $departmentAboutContent = Departmentaboutsidebar::where('deparmentsSelected', $id)->where('status', 1)->get();
        $category_id = [];
        foreach($departmentAboutContent as $data)
        {
            $category_id[] = $data->id; 
        }
        
        $aboutPdf = DepartmentsAboutFile::whereIn('category_id', $category_id)->get();
        
        
        $eventsId = $courseId = ($department['0']->evtEvents);
        
        $event = Upcomingevent::whereIn('id', $eventsId)->where('showOnHomePage', 1)->get();
        
        $facultyachievements = Facultyachievement::where('deparmentsSelected', $id)->where('status', 1)->get();
        
        $studentachievement = Studentachievement::where('deparmentsSelected', $id)->where('status', 1)->get();
        
        $publication = Publication::where('deparmentsSelected', $id)->where('status', 1)->orderBy('order')->get();
        
        $survey = Survey::where('deparmentsSelected', $id)->where('status', 1)->get();
        
        $menteementor =  Menteementor::where('deparmentsSelected', $id)->where('status', 1)->get();
        
        $menteementorPdf =  Menteementorpdf::where('deparmentsSelected', $id)->where('status', 1)->get();
          
        $enoticeboard = Departmentenoticeboard::where('departmentId', $id)->where('status', 1)->orderBy('id','desc')->get();
        
        $faculty = Faculty::where('department', $department[0]->mainTitle)->where('status', 1)->orderBy('order')->get();
        
        
        $subdepartment = Faculty::where('department', $department[0]->mainTitle)->where('status',1)->select('subdepartment')->groupBy('subdepartment')->get();
        
        $subdepartment1 = Subdepartment::where('status',1)->orderBy('order')->get();
       
        
        $newtab = Departmentnewtab::where('status', 1)->where('deparmentsSelected', $id)->get();
        
        $eventData = Eventsubtab::where('deparmentsSelected', $id)->where('status', 1)->get();
       
       $placement = Departmentplacement::where('deparmentsSelected', $id)->where('status', 1)->get();
      $research = Departmentresearch::where('deparmentsSelected', $id)->where('status', 1)->orderBy('order')->get();
       
      $obe = Departmentobe::where('deparmentsSelected', $id)->where('status', 1)->get();
       
       $facilities = Departmentfacilitie::where('deparmentsSelected', $id)->where('status', 1)->get();
        
       
        
        if($subdepartment[0]['subdepartment'])
        //  if($subdepartment)
        {
           return view('content.departMents',compact('department','tabcourse','tabcoursePdf','facilities','obe','research','placement','eventData','pgPdf','departmentPgContent','course','faculty','newtab','subdepartment1','subdepartment', 'departmentAboutContent','aboutPdf','departmentUgContent','ugPdf','event','facultyachievements','studentachievement','publication','survey','menteementor','menteementorPdf','enoticeboard'))->with('no', 1);
            
       
          }
        else{
         return view('content.departMents1',compact('department','tabcourse','tabcoursePdf','facilities','obe','research','placement','eventData','pgPdf','departmentPgContent','course','faculty','newtab','subdepartment1','subdepartment', 'departmentAboutContent','aboutPdf','departmentUgContent','ugPdf','event','facultyachievements','studentachievement','publication','survey','menteementor','menteementorPdf','enoticeboard'))->with('no', 1);
       
        }
          
        }

    
}
