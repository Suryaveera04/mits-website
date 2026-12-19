<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Manifesto;
use App\Models\Innovationfellowprogram;

class MainfestoController extends Controller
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
      
      
        $manifesto = Manifesto::get();
     
        $inovation = Innovationfellowprogram::where('status', '1')->get();
     
       
        
        return view('content.mainfesto', compact('manifesto','inovation'));
    }

    
}
