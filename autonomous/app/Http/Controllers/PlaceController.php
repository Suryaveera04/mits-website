<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Placementstat;
use App\Models\Placementstattable;
use App\Models\Placlist;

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
      
        $placedata = Placementstattable::where('placementStatFor', $id)->where('status', 1)->with('placlist')->get();
        
        // $plid=[];
        // foreach($placedata as $data)
        // {
        //     $plid[] = $data->id;
        // }
        
        //  $count = Placlist::whereIn('category_id', $plid)->get();
        //  dd($count);
        
        return view('content.placementStats', compact('placeststus','placedata'));
    }

    
}
