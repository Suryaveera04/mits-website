<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Programmesoffere;


class ProgrammesOfferedController extends Controller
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
       
       
         $program = Programmesoffere::find(1);
      
    
        return view('content.program', compact('program'));
    }

    
}
