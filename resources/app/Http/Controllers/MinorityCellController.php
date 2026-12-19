<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Minoritycell;


class MinorityCellController extends Controller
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
       
        $minoritycell = Minoritycell::find(1);
        

        return view('content.minoritycell', compact('minoritycell'));
    }

    
}
