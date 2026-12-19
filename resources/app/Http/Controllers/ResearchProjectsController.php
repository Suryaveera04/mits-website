<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Researchproject;
use App\Models\Researchprojectsdepartment;


class ResearchProjectsController extends Controller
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
    public function index($year)
    {
      
         $project = Researchproject::where('year',$year)->get();
         
         $projectDepartment = Researchproject::where('department',$year)->get();
        $funding=[];
        foreach($project as $data)
        {
            $funding[] = $data->funding_agency;
        }
        
         $yearAgency = (array_unique($funding));
         
         $departfunding=[];
         
        foreach($projectDepartment as $data)
        {
            $departfunding[] = $data->funding_agency;
        }
         
        $departmentAgency = (array_unique($departfunding));
        
        return view('content.researchprojects', compact('project','departmentAgency','year','projectDepartment','yearAgency'))->with('no', 1);
    }

    
}
