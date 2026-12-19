<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ugchome;
use App\Models\Ugprogrampdf;
use App\Models\Ugprogrammenu;
use App\Models\Pgprogrampdf;
use App\Models\Pgprogrammenu;

use App\Models\Ugdownloadmmenu;
use App\Models\Ugdownloadpdf;
use App\Models\Pgdownloadmenu;
use App\Models\Pgdownloadpdf;






class UgcExamPortalController extends Controller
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
       

        $ughomeData  = Ugchome::find(1);
        
       $ugprogrampdf = Ugprogrampdf::where('status', 1)->orderBy('id','desc')->get();
       
      
       $ugprogrammenu = Ugprogrammenu::where('status', 1)->get();
      
       $pgprogrampdf = Pgprogrampdf::where('status', 1)->orderBy('id','desc')->get();
       $pgprogrammenu = Pgprogrammenu::where('status', 1)->get();


        $ugdownloadpdf = Ugdownloadpdf::where('status', 1)->orderBy('id','desc')->get();
       $ugdownloadmenu = Ugdownloadmmenu::where('status', 1)->get();
      
       $pgdownloaddf = Pgdownloadpdf::where('status', 1)->orderBy('id','desc')->get();
       $pgdownloadmenu = Pgdownloadmenu::where('status', 1)->get();

    //   dd($ughomeData,$ugprogrampdf,$ugprogrammenu,$pgprogrampdf,$pgprogrammenu);
        return view('content.ugcexamportal', compact('ughomeData','ugprogrampdf','ugprogrammenu','pgprogrampdf','pgprogrammenu','ugdownloadpdf','ugdownloadmenu','pgdownloaddf','pgdownloadmenu'));
    }

    
}
