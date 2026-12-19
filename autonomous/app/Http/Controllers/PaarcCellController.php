<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paarscellpdf;
use App\Models\Paarccell;


class PaarcCellController extends Controller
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
       
        $paarcCell = Paarccell::find(1);
        $paarcPdf = Paarscellpdf::where('status', 1)->get();

        return view('content.paarc', compact('paarcCell','paarcPdf'));
    }

    
}
