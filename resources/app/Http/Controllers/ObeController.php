<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Obe;
use App\Models\Obepdf;

class ObeController extends Controller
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
       
      
        $obe = Obe::find(1);
        
        $obePdf = Obepdf::where('status', 1)->get();
        return view('content.obe', compact('obe','obePdf'));
    }

    
}
