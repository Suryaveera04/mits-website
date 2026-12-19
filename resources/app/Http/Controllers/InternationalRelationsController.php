<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Internationalrelationabout;
use App\Models\Internationalrelationinternship;
use App\Models\Internationalrelationmou;

use App\Models\Internationalrelationscoordinators;
use App\Models\Internationalrelationsevent;
use App\Models\Internationalrelationsliderimage;

use App\Models\Internationalrelationsworkshop;
use App\Models\Globalimmersion;
use App\Models\Fellowship;


class InternationalRelationsController extends Controller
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
        
      
        $about = Internationalrelationabout::find(1);
        
        $mou =Internationalrelationmou::where('status',1)->get();
        
         $internship =   Internationalrelationinternship::find(1);
         $fellowship =   Fellowship::find(1);
         $globalImmersion =   Globalimmersion::find(1);
         $internationalEvent =   Internationalrelationsevent::find(1);
          $internationalWorkshop =   Internationalrelationsworkshop::find(1);
         
        $aboutImage = Internationalrelationsliderimage::where('status',1)->where('category',1)->get();
        $interImage = Internationalrelationsliderimage::where('status',1)->where('category',2)->get();
        $fellowImage = Internationalrelationsliderimage::where('status',1)->where('category',3)->get();
        $globalImage = Internationalrelationsliderimage::where('status',1)->where('category',4)->get();
        $eventImage = Internationalrelationsliderimage::where('status',1)->where('category',5)->get();
        $workshopImage = Internationalrelationsliderimage::where('status',1)->where('category',6)->get();
      
        $coordinators = Internationalrelationscoordinators::where('status',1)->get();

      //dd($coordinators);
        return view('content.internationalrelations', compact('about','mou','fellowship','globalImmersion','internationalEvent','internationalWorkshop','aboutImage','coordinators','interImage','fellowImage','globalImage','eventImage','workshopImage','internship'));
    }

    
}
