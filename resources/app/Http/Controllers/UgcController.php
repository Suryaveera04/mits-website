<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ugcjournalslist;



class UgcController extends Controller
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
       

        $ugc  = Ugcjournalslist::where('status',  1)->get();
        

        

        return view('content.ugc', compact('ugc'));
    }

    
}
