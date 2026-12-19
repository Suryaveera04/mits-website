<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Callpaper;

class CallForPapersController extends Controller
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
     
        $data = Callpaper::where('status', 1)->get();
       
        
        return view('content.callpaper', compact('data'));
    }

    
}
