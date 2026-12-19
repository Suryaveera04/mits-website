

 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Interview Preparation</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs1">               
                    
                    <li>
                        <a href="{{url('placement')}}">Training & Placement Cell</a>
                    </li>
                    <li>
                        <a href="{{url('procedure')}}" data-tab="tab-3">Procedure</a>
                    </li>
                    <li>
                        <a href="{{url('trainingcalender')}}" data-tab="tab-4">Training Calender</a>
                    </li> 
                    <li>
                        <a href="{{url('interview-preparation')}}" data-tab="tab-5" class="active">Interview Preparation</a>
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
    <div class="cse-section tabs-content active" id="tab-5">
        <div class="container">
            <div class="heading mb-4">Interview <span>Preparation</span></div>
            <div class="rearch-flex">
                <div class="left">
                    <ul class="courses-tab">
                        <li><a href="#a-tab" data-tab="a-tab" class="active">About<i class="fa-solid fa-arrow-right-long"></i></a></li>
                        
                          @foreach($interview as $data)
                        <li><a href="#b-tab{{$data->id}}" data-tab="b-tab{{$data->id}}" class="">{{$data->heading}} <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="right course-tabs-content active" id="a-tab">  
                    <div class="interview-video"> 
                            <h4>videos on Communication Skills, Verbal Ability, Aptitude short-cuts and Speed Maths</h4>
                            <div class="video-box">
                                <h5>Videos on Aptitude Short-cuts and Speed Maths:</h5>
                                    <ul class="video-box-flex">
                                        @foreach($interviewVideoFirst as $data)
                                        <li>
                                            <a href="{{$data->int_video_link}}">
                                                <img src="{{ $data->int_video_bg ? asset('public/uploads/'.$data->int_video_bg) : '' }}">
                                            </a>
                                        </li>                            
                                       
                                       @endforeach
                                    </ul>
                                    
                                    <button type="" class="load-btn">Load More</button>
                                </div>
                                <div class="video-box">
                                    <h5>Videos on communication skills and Verbal Ability</h5>
                                       <ul class="video-box-flex">
                                           @foreach($interviewVideoSecond as $data)
                                            <li>
                                            <a href="{{$data->int_video_link}}">
                                                <img src="{{ $data->int_video_bg ? asset('public/uploads/'.$data->int_video_bg) : '' }}">
                                            </a>
                                        </li>   
                                       @endforeach
                                          
                                       </ul>
                                        <button type="" class="load-btn">Load More</button>
                            </div>
                    </div>             
                </div>
                @foreach($interview as $data)
                <div class="right course-tabs-content" id="b-tab{{$data->id}}">    
                    <div class="research-box"> 
                      {!! $data->content !!}
                      
                        </div>
                    </div>             
               @endforeach
               
        </div>
    </div>
 </div>
@endsection 