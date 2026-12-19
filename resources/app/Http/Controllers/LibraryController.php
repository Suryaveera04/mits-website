<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Manifesto;
use App\Models\Library;
use App\Models\Upcomingevent;
class LibraryController extends Controller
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
      
      
        $library = Library::find(1);
     
       
       
       $event = Upcomingevent::whereIn('id',$library->events)->get();
        
        
        
        return view('content.library', compact('library', 'event'));
    }

    
}
