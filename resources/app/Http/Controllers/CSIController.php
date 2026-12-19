<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Csipage;
use App\Models\Upcomingevent;
use App\Models\Csicommitteemember;

class CSIController extends Controller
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
      
        $csi = Csipage::find(1);
        $events = Upcomingevent::whereIn('id',$csi->events)->get();
        $member = Csicommitteemember::whereIn('id',$csi->committeeMembers)->get();

        //   dd($csi, $events, $member);
        return view('content.csi', compact('csi','events','member'));
    }

    
}
