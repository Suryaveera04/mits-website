<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Journalarchivetab;
use App\Models\Journalarchivesubtab;
use App\Models\Journalarchivepdf;


class JournalArchiveController extends Controller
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
      
        $data = Journalarchivetab::where('status', 1)->get();
        
        return view('content.journalarchivelist',compact('data'));
    }

   public function journal($id)
    {
        
        $data = Journalarchivesubtab::where('tab', $id)->where('status', 1)->get();
        $subtabId=[];
        foreach($data as $val)
        {
            $subtabId[] = ($val->id);
        }
        
        $data1 = Journalarchivepdf::whereIn('category_id', $subtabId)->get();
        $data2 = Journalarchivetab::find($id);
       //dd($data,$data1,$data2);
        return view('content.journalarchivedetails',compact('data','data1','data2'));
    }
    
}
