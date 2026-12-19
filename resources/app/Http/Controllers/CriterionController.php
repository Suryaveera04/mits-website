<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Criterionstat;
use App\Models\Criterionstattable;

class CriterionController extends Controller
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
    public function index($id)
    {
      
        $Criterionstat = Criterionstat::findOrFail($id);
        $Criterionstattable = Criterionstattable::where('criterionStatFor', $id)->where('status', 1)->get();

       
        
        return view('content.criterion', compact('Criterionstat','Criterionstattable'));
    }

    
}
