<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Placement;
use App\Models\Campusplacement;
use App\Models\Placementstory;

class PlacementController extends Controller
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
       
       
        $placement = Placement::get();
        
        $campous = Campusplacement::where('status', '1')->get();
        $placementstorie = Placementstory::where('status', '1')->get();
        
        
        return view('content.placement', compact('placement','campous','placementstorie'));
    }

    
}
