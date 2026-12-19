<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Fundedprogram;


class FundProgramController extends Controller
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
      
       
        $data = Fundedprogram::find(1);
       
       
        return view('content.funded-programs-organized', compact('data'));
    }

    
}
