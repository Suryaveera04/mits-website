<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Admissionabouttab;
use App\Models\Admissionabouttabfee;
use App\Models\Admissionabouttabpgfee;

class AdmissonController extends Controller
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
       
        $admisson = Admissionabouttab::find(1);
        $admissonFee = Admissionabouttabfee::where('status', 1)->get();
         $admissonFeePg = Admissionabouttabpgfee::where('status', 1)->get();
        return view('content.admisson', compact('admisson','admissonFee','admissonFeePg'));
    }

    
}
