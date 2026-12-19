<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Scstcell;



class ScStCellController extends Controller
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
       

        $scst  = Scstcell::find(1);
        //  dd($scst);

        

        return view('content.scst', compact('scst'));
    }

    
}
