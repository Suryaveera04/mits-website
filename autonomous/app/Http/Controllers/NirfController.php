<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nirf;
use App\Models\Nirfpdf;
use App\Models\Nirfyear;

class NirfController extends Controller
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
       
        $nirf = Nirf::find(1);
        
        $nirfPdf = Nirfpdf::where('status', 1)->get();
        $nirfYear = Nirfyear::where('status', 1)->get();
        
        return view('content.nirf', compact('nirf','nirfPdf','nirfYear'));
    }

    
}
