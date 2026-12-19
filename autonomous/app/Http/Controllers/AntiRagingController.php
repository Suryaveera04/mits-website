<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Antiragingcell;
use App\Models\Antiraggingcellcommittee;



class AntiRagingController extends Controller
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
       
        $antiRaging = Antiragingcell::find(1);
        $committee  = Antiraggingcellcommittee::where('status', '1')->get();
        
        return view('content.antiRaging', compact('antiRaging','committee'));
    }

    
}
