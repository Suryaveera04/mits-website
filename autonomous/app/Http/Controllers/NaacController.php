<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Naachome;
use App\Models\Naacmenu;
use App\Models\Naacsubmenu;
use App\Models\Naactab;
use App\Models\Dvvclarfication;
use App\Models\Criterionstat;



class NaacController extends Controller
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
        $naachome = Naachome::find(1);
        $naactab = Naactab::where('status', 1)->get();
        
        $naacmenu = Naacmenu::where('status', 1)->get();
        
        $naacsubmenu = Naacsubmenu::where('status', 1)->get();
         
         $dvv = Dvvclarfication::where('status', 1)->get();
         $criterion = Criterionstat::where('status', 1)->get();
        return view('content.naac', compact('naachome','naactab','naacmenu','naacsubmenu','dvv','criterion'));
    }

    
}
