<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Researchproject;
use App\Models\Researchprojectsdepartment;


class ResearchprojectListController extends Controller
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
      
        $project = Researchproject::where('status',1)->get();
               $years = [];
          foreach($project as $data)
          {
              $years[]= $data->year;
          }
          
          $year =  (array_unique($years));
        

         $projectDepartment = Researchprojectsdepartment::where('status',1)->get();
        
       
        return view('content.researchprojectlist', compact('year','projectDepartment'));
    }

    
}
