<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Galleryimage;

class GalleryController extends Controller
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
       
        $galleryststus = Gallery::orderBy('id')->get();
        
        $gallery = Galleryimage::get();
        
       
        
        return view('content.galleryStats', compact('galleryststus','gallery'));
    }

    
}
