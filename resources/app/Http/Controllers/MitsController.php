<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Mitsbenefit;


class MitsController extends Controller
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
      
        $mitsData = Mitsbenefit::where('status', 1)->get();

        return view('content.mitsbenefit', compact('mitsData'));
    }

    
}
