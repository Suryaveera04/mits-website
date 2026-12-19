<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Internationaladmissonpgfee;
use App\Models\Internationaladmissonugfee;
use App\Models\Internationaladmission;

class InternationalAdmissionController extends Controller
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
      
        $about = Internationaladmission::find(1);
        $ugfee = Internationaladmissonugfee::where('status',1)->get();
        $pgfee = Internationaladmissonpgfee::where('status',1)->get();

        //   dd($csi, $events, $member);
        return view('content.internationalAdmission', compact('about','ugfee','pgfee'));
    }

    
}
