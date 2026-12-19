<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Codeofethiccontent;
use App\Models\Codeofethic;

class CodeofEthicController extends Controller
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
      
      
        $coeContent = Codeofethiccontent::find(1);
        
        $coePdf = Codeofethic::where('status', 1)->get();
        return view('content.codeofEthic', compact('coeContent','coePdf'));
    }

    
}
