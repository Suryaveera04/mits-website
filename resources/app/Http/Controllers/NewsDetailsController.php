<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Latestnews;


class NewsDetailsController extends Controller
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
      
        $news = Latestnews::find(1);
        
       $latestNews = Latestnews::where('showOnHomePage', 1)->get();
        return view('content.newsDetails', compact('news','latestNews'));
    }

    
}
