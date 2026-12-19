<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Mijbrsubscription;


class MijbrSubscriptionController extends Controller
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
       
        $data = Mijbrsubscription::find(1);
        
       //dd($data);

        return view('content.subscription', compact('data'));
    }

    
}
