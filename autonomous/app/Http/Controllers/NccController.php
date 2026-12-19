<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Nccbanner;
use App\Models\Ncc;



class NccController extends Controller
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
        $ncchome = Nccbanner::find(1);
        $ncctab = Ncc::get();
        
        
        return view('content.ncc', compact('ncchome','ncctab'));
    }

    
}
