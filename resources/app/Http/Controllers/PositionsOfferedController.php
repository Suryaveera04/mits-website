<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Careertabcurrentopening;

class PositionsOfferedController extends Controller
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
       
      
        
        $currentopening = Careertabcurrentopening::where('status', '1')->orderBy('order')->get();
      
        
        
        return view('content.positionsOffered', compact('currentopening'));
    }

    
}
