<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Department;
use App\Models\Course;

use App\Models\Upcomingevent;
use App\Models\Teqip;
use App\Models\Teqipdownload;
use App\Models\Teqipteam;





class TeqipController extends Controller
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
       
        $teqip = Teqip::find(1);
        
           
        $event = Upcomingevent::whereIn('id', $teqip->tqEvents)->get();
        
        $teqipdownload = Teqipdownload::where('status', 1)->get();
        
        $teqipteam = Teqipteam::where('status', 1)->get();
       
    
       
        return view('content.teqip',compact('teqip','event','teqipdownload','teqipteam'));
    }

    
}
