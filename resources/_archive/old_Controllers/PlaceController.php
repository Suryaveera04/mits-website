<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Placementstat;
use App\Models\Placementstattable;


class PlaceController extends Controller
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
    public function index($id)
    {
       
        $placeststus = Placementstat::findOrFail($id);
        $placedata = Placementstattable::where('placementStatFor', $id)->where('status', 1)->get();

       
        
        return view('content.placementStats', compact('placeststus','placedata'));
    }

    
}
