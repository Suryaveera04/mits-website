<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Department;
use App\Models\Course;
use App\Models\Departmentugtabcontent;
use App\Models\Upcomingevent;
use App\Models\Facultyachievement;
use App\Models\Studentachievement;
use App\Models\Publication;
use App\Models\Survey;
use App\Models\Menteementor;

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
        $departmentUgContent = Departmentugtabcontent::where('deparmentsSelected', $id)->where('status', 1)->get();
        $eventsId = $courseId = ($department['0']->evtEvents);
        $event = Upcomingevent::whereIn('id', $eventsId)->where('showOnHomePage', 1)->get();
        $facultyachievements = Facultyachievement::where('deparmentsSelected', $id)->where('status', 1)->get();
        $studentachievement = Studentachievement::where('deparmentsSelected', $id)->where('status', 1)->get();
        $publication = Publication::where('deparmentsSelected', $id)->where('status', 1)->get();
        $survey = Survey::where('deparmentsSelected', $id)->where('status', 1)->get();
        $menteementor = Menteementor::where('deparmentsSelected', $id)->where('status', 1)->get();

        return view('content.departMents',compact('department','course','departmentUgContent','event','facultyachievements','studentachievement','publication','survey','menteementor'));
    }

    
}
