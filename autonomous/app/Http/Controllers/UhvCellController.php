<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Uhv;

class UhvCellController extends Controller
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
      
        $uhv = Uhv::find(1);
       
        return view('content.uhv', compact('uhv'));
    }

    
}
