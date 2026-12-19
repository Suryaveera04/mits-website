@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner banner owl-carousel">

    <div class="item">
        
        <img src="{{  asset('public/uploads/images/inner-banner.jpg') }}" alt="">
       
        <h1>{{ $placeststus['heading'] }}</h1>
    </div>
 
  </div>
  
  
    <div class="placement-sec pt-0">
        <div class="container">
        <div class="submenu border-bottom pb-3 mb-4">        

<ul class="d-flex flex-start" id="library-tabs1">               

    

    <li>

        <a href="{{url('placement')}}" class="active">Training & Placement Cell</a>

    </li>

    <li>

        <a href="{{url('procedure')}}" data-tab="tab-3">Procedure</a>

    </li>

    <li>

        <a href="{{url('trainingcalender')}}" data-tab="tab-4">Training Calender</a>

    </li> 

    <li>

        <a href="{{url('interview-preparation')}}" data-tab="tab-5">Interview Preparation</a>

    </li>

    <li>

        

        <a href="#" data-tab="tab-6">Placement Statistics</a>

                            @php

$placementData = App\Models\Placementstat::where('status', 1)->orderBy('id', 'desc')->get();

                            @endphp

        <ul class="dropdown-submenu">

             @foreach($placementData as $data)

            <li><a href="{{$data->id}}">{{$data->heading}}</a></li>

            @endforeach

           

        </ul>

    </li>

    <li>

        <a href="{{url('online-practice-links')}}" data-tab="tab-7">Online Practice Links</a>

    </li>

    <li>

        <a href="{{url('recruiters')}}" data-tab="tab-8">Our Recruiters</a>

    </li>

    <li>

        <a href="{{url('place-contact')}}" data-tab="tab-9">Contact</a>

    </li>           

</ul>

</div>
            <div class="ex-center">
            <div class="submenu border-bottom pb-3 mb-4">        
                <ul class="d-flex flex-start stats-list" id="library-tabs">               
                                            @php
$placementData = App\Models\Placementstat::where('status', 1)->orderBy('id', 'desc')->get();
                                            @endphp
                         @foreach($placementData as $data)
                    <li ><a href="{{$data->id}}" class="abc{{$data->id}}">{{$data->heading}}</a></li>
                         @endforeach
                </ul>
            </div>
        </div>
        
                 <!--slide start-->
                            <div class="owl-carousel owl-theme ncc-slide">
                                @foreach($placeststus->image as $data)
                              
                                <div class="item">
                                    <div class="slied-details">
                                        <img width="100%" src="{{ $data ? asset('public/uploads/' . $data) : '' }}">
                                    </div>
                                </div>
                               
                               @endforeach
                            </div>
                        
                        <!--slide end--> 
        <div class="faculty-table">
        {!! $placeststus->content !!}
        </div>
        <!--    <div class="faculty-table">-->
        <!--        <table  class="table-striped">	-->
                
        <!--            <tr>-->
        <!--                <th>COMPANY/BRANCH</th>-->
        <!--                <th >ECE</th>-->
        <!--                <th >CSE</th>-->
        <!--                <th >EEE</th>-->
        <!--                <th >Civil</th>-->
        <!--                <th >MECH</th>-->
        <!--                <th >BT</th>-->
        <!--                <th >MCA</th>-->
        <!--                <th >MBA</th>-->
        <!--                <th >CSIT</th>-->
        <!--                <th >IT</th>-->
        <!--                <th >M.Tech</th>-->
        <!--                <th >Diploma</th>-->
                        
        <!--                <th>TOTAL</th>-->
        <!--            </tr>  -->
                    
        <!--         @foreach($placedata as $data)-->
        <!--           <tr>-->
        <!--              <td>{!! $data->heading !!}</td>-->
        <!--              <td>{!! $data->eceCount !!}</td>-->
        <!--              <td>{!! $data->cseCount !!}</td>-->
        <!--              <td>{!! $data->eeeCount !!}</td>-->
        <!--              <td>{!! $data->civil !!}</td>-->
        <!--              <td>{!! $data->mechCount !!}</td>-->
        <!--              <td>{!! $data->btCount !!}</td>-->
        <!--              <td>{!! $data->mcaCount !!}</td>-->
        <!--              <td>{!! $data->mbaCount !!}</td>-->
        <!--               <td>{!! $data->csit !!}</td>-->
        <!--                <td>{!! $data->it !!}</td>-->
        <!--              <td>{!! $data->mtech !!}</td>-->
        <!--               <td>{!! $data->diploma !!}</td>-->
                      
        <!--              <td>{!!  App\Helpers\Helper::placementCompanyTotal($data->id)  !!}</td>-->
        <!--           </tr>-->
        <!--         @endforeach-->

        <!--        </table>-->
        <!--    </div>-->
        </div>
    </div>
    
 <script>
        $(document).ready(function(){
             
        $(".tabs-content").eq(0).removeClass("active");
        });
    </script> 
     
@endsection 

