<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Nptel;
use App\Models\Quicklink;






class NptelController extends Controller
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
       
        $data = Nptel::find(1);
        
           
        $data1 = Quicklink::get();
        
       //dd($data, $data1);
    
       
        return view('content.nptel',compact('data','data1'));
    }

    
}
