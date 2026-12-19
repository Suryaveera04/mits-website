<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Iste;
use App\Models\Istecommitteemember;
use App\Models\Upcomingevent;

class IsteCellController extends Controller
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
      
        $iste = Iste::find(1);
        $events = Upcomingevent::whereIn('id',$iste->events)->get();
        $member = Istecommitteemember::where('status', 1)->get();

        //   dd($csi, $events, $member);
        return view('content.iste', compact('iste','events','member'));
    }

    
}
