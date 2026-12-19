<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Iccpage;
use App\Models\Icccommitteemember;
use App\Models\Cellevent;

class IccController extends Controller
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
      
        $icc = Iccpage::find(1);
        $events = Cellevent::whereIn('id',$icc->events)->get();
        $member = Icccommitteemember::whereIn('id',$icc->committeeMembers)->get();
         
          $years = [];
         foreach($events as $data)
         {
             $date = strtotime($data['eventDate']);
             $years[] = date('Y', $date);  
         }
         
          $year = ( array_unique($years));
         
        //   dd($csi, $events, $member);
        return view('content.icc', compact('icc','events','member','year'));
    }

    
}
