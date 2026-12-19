<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Trainingcalender;



class TrainingCalenderController extends Controller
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
       
        $trainingcalender  = Trainingcalender::find(1);
       

        return view('content.trainingcalender', compact('trainingcalender'));
    }

    
}
