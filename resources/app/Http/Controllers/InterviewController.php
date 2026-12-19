<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Interview;
use App\Models\Interviewvideo;

class InterviewController extends Controller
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
      
      
        $interview = Interview::get();
        
          $interviewVideoFirst = Interviewvideo::where('status', 1)->where('category',1)->get();
        $interviewVideoSecond = Interviewvideo::where('status', 1)->where('category',0)->get();
        
        return view('content.interview', compact('interview','interviewVideoFirst','interviewVideoSecond'));
    }

    
}
