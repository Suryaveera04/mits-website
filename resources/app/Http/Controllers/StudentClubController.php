<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Studentclub;
use App\Models\Studentclubpdf;
use App\Models\Studentclubhomecontent;

class StudentClubController extends Controller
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
       
        
        $home = Studentclubhomecontent::find(1);
        $club = Studentclub::get();
        $clubPdf = Studentclubpdf::orderBy('id','desc')->get();
      
    //   dd($home,$club,$clubPdf );
        return view('content.studentclub', compact('home', 'club','clubPdf'));
    }

    
}
