<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Fundingagencie;


class FundingAgenciesController extends Controller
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
      
       
        $data = Fundingagencie::find(1);
       
       
        return view('content.funding-agencies', compact('data'));
    }

    
}
