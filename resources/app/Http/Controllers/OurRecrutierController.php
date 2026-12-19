<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ourrecruiterlogo;
use App\Models\Ourrecruiter;

class OurRecrutierController extends Controller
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
      
        $ourrecruiter = Ourrecruiter::find(1);
        $ourrecruiterlogo = Ourrecruiterlogo::where('status', 1)->get();

       
        
        return view('content.ourRecruiters', compact('ourrecruiter','ourrecruiterlogo'));
    }

    
}
