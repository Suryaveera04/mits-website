<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Studentwelfare;
use App\Models\Scholarshippdf;
use App\Models\Scholarship;
use App\Models\Upcomingevent;
use App\Models\Award;
class SwcController extends Controller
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
       
        
        $swc = Studentwelfare::find(1);
     
      
        $beneficiaries = Scholarship::where('status', 1)->orderBy('id','desc')->get();
        $scbPdf = Scholarshippdf::where('status', 1)->where('category',1)->get();
        $scpPdf = Scholarshippdf::where('status', 1)->where('category',0)->get();
        $event = Upcomingevent::whereIn('id', $swc->events)->get();
        $award = Award::where('status', 1)->get();
        return view('content.swc', compact('swc', 'beneficiaries','scbPdf','scpPdf','event','award'));
    }

    
}
