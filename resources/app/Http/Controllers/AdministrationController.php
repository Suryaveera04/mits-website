<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Administrationaccount;
use App\Models\Administrationstaff;
use App\Models\Administration;

class AdministrationController extends Controller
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
      
      
        $administrationContent = Administration::find(1);
        $administrationStaff = Administrationstaff::where('status', 1)->get();
        $administrationAccount = Administrationaccount::where('status', 1)->get();

       
        return view('content.administration', compact('administrationContent','administrationStaff','administrationAccount'));
    }

    
}
