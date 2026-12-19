<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tip;



class TipsController extends Controller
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
       

        $tips  = Tip::find(1);
        
  
     $implink =    ($tips->impLinks);
       $achivment = ($tips->acheivements);
      
      
      
        $linklist = ($tips->listOfLinks);
        
        //dd($implink,$achivment,$linklist);
        
        return view('content.tips', compact('tips', 'implink','achivment','linklist'));
    }

    
}
