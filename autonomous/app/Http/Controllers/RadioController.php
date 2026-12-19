<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Radio;
use App\Models\Programimage;
use App\Models\Radioteam;
use App\Models\Radiotab;
class RadioController extends Controller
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
       
        $data = Radio::find(1);
        $data1 = Programimage::get();
        $data2 = Radioteam::where('status',1)->get();
        $data3 = Radiotab::get();
        return view('content.radio', compact('data','data1','data2','data3'));
    }

    
}
