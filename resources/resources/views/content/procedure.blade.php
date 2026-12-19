 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
 <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Procedure for Campus Recruitment (For Recruiters)</h1>
    </div>
   <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs1">               
                    
                    <li>
                        <a href="{{url('placement')}}">Training & Placement Cell</a>
                    </li>
                    <li>
                        <a href="{{url('procedure')}}" data-tab="tab-3" class="active">Procedure</a>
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
                                             $placementData = App\Models\Placementstat::where('status', 1)->orderBy('id','desc')->get();
                                            @endphp
                        <ul class="dropdown-submenu">
                             @foreach($placementData as $data)
                            <li><a href="placement/{{$data->id}}">{{$data->heading}}</a></li>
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
        </div>
    </div>
    <div class="library-section tabs-content active" id="tab-1">
        <div class="container">
            <div class="heading mb-3">{{$procedure->heading}}</div>
            <div class="contents">
               
              {!! $procedure->content !!}
            </div>
        </div>
    </div>
    

@endsection 
