<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Facilitiessubtab;
use App\Models\Facilitiestab;
use App\Models\Facilitiepdf;
use App\Models\Facilitietabpdf;

class FacilitiesController extends Controller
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
      
       
        $tab = Facilitiestab::where('status',1)->get();
        $subTab = Facilitiessubtab::get();
         $pdf = Facilitiepdf::get();
        $tabpdf = Facilitietabpdf::orderBy('id','desc')->get();
          //dd($tab, $subTab, $pdf);
        return view('content.facilities', compact('tab','subTab','pdf','tabpdf'));
    }

    
}
