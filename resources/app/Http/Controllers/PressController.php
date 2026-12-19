<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pressreleasecategory;
use App\Models\Pressrelease;
use DB;

class PressController extends Controller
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
       
       
       
        // $pressCategory = Pressreleasecategory::where('status', '1')  ->get();
                      
                       
        
        // $id=[];
        // foreach($pressCategory as $data)
        // {
        //     $id[]=$data['id'];
            
        // }
        // $press = Pressrelease::where('status', '1')->whereIn('category', $id)->get();
        
        $press = DB::table('pressreleasecategories')
            ->join('pressreleases', 'pressreleasecategories.id', '=', 'pressreleases.category')
            ->where('pressreleases.status', 1)
            ->select('pressreleasecategories.heading as data','pressreleases.*')
            ->get();
    
        return view('content.press', compact('press'));
    }

    
}
