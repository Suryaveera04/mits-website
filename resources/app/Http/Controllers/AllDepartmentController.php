<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Department;
use DateTime;

class AllDepartmentController extends Controller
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
    public function index()
    {
      
        $department = Department::where('showTabOne', 1)->orderBy('order')->get();
        
       
        return view('content.allDepartment',compact('department'));
    }

    
}
