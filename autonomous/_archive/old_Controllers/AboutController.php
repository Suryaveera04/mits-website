<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aboutpage;
use App\Models\Aboutpageimageslider;

class AboutController extends Controller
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
        $aboutData = Aboutpage::find(1);
        $aboutSliderData = Aboutpageimageslider::where('status', 1)->get();
        //echo '<pre>';print_r($aboutData);die;
        return view('content.aboutUs', compact(['aboutData', 'aboutSliderData']));
    }
}
