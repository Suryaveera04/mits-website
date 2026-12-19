<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Affiliations;

use App\Models\Affiliationsspdf;

class AffiliationsController extends Controller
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
       

        $affiliations  = Affiliations::where('status',1)->orderBy('order')->get();
          
           $affiliationsPdf = Affiliationsspdf::orderBy('id', 'DESC')->get();
  
        // dd($affiliationsPdf);
        return view('content.affiliations', compact('affiliations','affiliationsPdf'));
    }

    
}
