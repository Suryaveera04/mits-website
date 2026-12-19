<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Faculty;


class FacultyProfileController extends Controller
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
      
       
        $data = Faculty::find($id);
       
       
        return view('content.facultyprofile', compact('data'));
    }

    
}
