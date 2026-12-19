<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Galleryimage;
use App\Models\Sacenotice;

use App\Models\Studentactivitycenter;

class StudentActivityCenterController extends Controller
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
       
        
        $sac = Studentactivitycenter::find(1);
     
    
        $gallery = Galleryimage::where('category_id', 4)->get();
      
      $enoticeboard = Sacenotice::where('status',1)->get();
      
        return view('content.sac', compact('sac', 'gallery','enoticeboard'));
    }

    
}
