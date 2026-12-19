<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Wecpage;
use App\Models\Weccommitteemember;
use App\Models\Cellevent;

class WecCellController extends Controller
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
      
        $wec = Wecpage::find(1);
       
        $member = Weccommitteemember::where('status',1)->get();
        
        
        return view('content.wec', compact('wec','member'));
    }

    
}
