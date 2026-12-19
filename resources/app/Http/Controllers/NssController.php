<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nss;
use App\Models\Nsspdf;
use App\Models\Cellevent;

class NssController extends Controller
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
       
        $nss = Nss::find(1);
        
        $nssPdf = Nsspdf::where('status', 1)->get();
        $event = Cellevent::whereIn('id',$nss->evtEvents )->get();
         $years = [];
         foreach($event as $data)
         {
             $date = strtotime($data['eventDate']);
             $years[] = date('Y', $date);  
         }
         
          $year = ( array_unique($years));
        
        
        return view('content.nss', compact('nss','nssPdf','event','year'));
    }

    
}
