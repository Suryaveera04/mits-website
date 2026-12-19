<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Contactpage;

class ContactUsController extends Controller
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
       
        $contactUs = Contactpage::get();
       
        
        return view('content.contact', compact('contactUs'));
    }

    
}
