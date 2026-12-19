<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Innovation;
use App\Models\Innovationtab;
use App\Models\Innovationnews;



class InnovationCenterController extends Controller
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
               
        $data = Innovation::find(1);
        $data2 = Innovationtab::where('status',1)->get();
        $data3 = Innovationnews::where('status',1)->get();

        return view('content.innovation-center', compact('data','data2','data3'));
    }

    
}
