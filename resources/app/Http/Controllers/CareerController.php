<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Careertab;
use App\Models\Careertabcurrentopening;
use App\Models\Careertabwhatwedosection;
use App\Models\Careertabwhymitssection;


class CareerController extends Controller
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
       
        $career = Careertab::find(1);
        $currenrOpening = Careertabcurrentopening::where('showOnCareerPage', 1)->where('status', 1)->orderBy('order')->get();
        
        $whatWeDo = Careertabwhatwedosection::where('status', 1)->get();
        $careerWhy = Careertabwhymitssection::where('status', 1)->get();
        
        return view('content.career', compact('career','currenrOpening','whatWeDo','careerWhy'));
    }
    
    public function careercontact()
    {
        $career = Careertab::find(1);
        return view('content.career-contact', compact('career'));
    }

    
}
