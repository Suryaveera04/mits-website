<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Sdc;

use App\Models\Upcomingevent;

class SdcController extends Controller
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
       
        
        $sdc = Sdc::find(1);
     
    
        $event = Upcomingevent::whereIn('id', $sdc->event)->get();
      
      
        return view('content.sdc', compact('sdc', 'event'));
    }

    
}
