<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Bookpublication;

class BookPublicationController extends Controller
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
      
      
        $bookPublcation = Bookpublication::where('status', 1)->get();

       
        return view('content.bookPublication', compact('bookPublcation'));
    }

    
}
