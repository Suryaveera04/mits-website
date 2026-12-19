<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Jntuexam;
use App\Models\Jantumenu;
use App\Models\Jantupdf;





class JntuExamPortalController extends Controller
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
       

        $homeData  = Jntuexam::find(1);
        
       $pdf = Jantupdf::where('status', 1)->get();
       $menu = Jantumenu::where('status', 1)->get();
     

    //   dd($ughomeData,$ugprogrampdf,$ugprogrammenu,$pgprogrampdf,$pgprogrammenu);
        return view('content.jntuaexampotal', compact('homeData','pdf','menu'));
    }

    
}
