 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
        <img src="{{ $data->banner_image ? asset('public/uploads/'.$data->banner_image) : '' }}" alt="">
    <h1>{{$data->banner_heading}}</h1>
    </div>
    <div class="dcm">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs">                  
                    <li>
                        <a href="#tab-1" data-tab="tab-1" class="active">About Teaching and Learning Center</a>
                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">Objectives</a>
                    </li>                    
                    <li>
                        <a href="#tab-3" data-tab="tab-3">Committees</a>
                    </li>
                    <li>
                        <a href="#tab-4" data-tab="tab-4">Activities</a>
                    </li>
                    <li>
                        <a href="#tab-5" data-tab="tab-5">Contact</a>
                    </li>
                    
                </ul>
            </div>           
        </div>
    </div>
    <div class="cse-section">
        <div class="container">
            <div class="dce-flex">
                <div class="left">
                    <!--Home Content-->
                    <div class="tabs-content active" id="tab-1">
                        <div class="owl-carousel owl-theme ncc-slide">
                            @foreach($data['image'] as $image)
                           
                            <div class="item">
                                <div class="slied-details">
                                    <img width="100%" src="{{ $image ? asset('public/uploads/'.$image) : '' }}">
                                </div>
                            </div>
                            @endforeach
                           
                        </div>
                        <div class="heading mb-3">{{$data->title}}</div>
                     
                          {!! $data->content !!}
                    </div>
                    <!--Ends Here-->
                    
                     <!--Scholarship Content-->
                    <div class="tabs-content" id="tab-2">
                    <div class="heading mb-3">{{$data->titletwo}}</div>
                     
                          {!! $data->contenttwo !!}
                              
                      </div>
                
                <div class="tabs-content" id="tab-3">
               <div class="heading mb-3">{{$data->titlethree}}</div>
                     
                          {!! $data->contentthree !!}
                              
                      </div>
                <!--Forms-->
                <div class="tabs-content" id="tab-4">
               <div class="heading mb-3">{{$data->titlefour}}</div>
                     
                          {!! $data->contentfour !!}
                              
                      </div>
                <!--Ends-->
                
                
                <!--Events-->
                
                <div class="tabs-content" id="tab-5">
                <div class="heading mb-3">Contact</div>
<div class="swc-contact">
                            <h5>Address</h5>
                             {!! $data->address !!}
                            
                            <h5>Email:</h5>
                            <p>{{$data->email}}</p>
                            <h5>Phone</h5>
                            <p>{{$data->phone}}</p>
                        </div>
                </div>
                <!--Ends Here-->
                
               
                <!--Ends-->
                
                </div>
                <div class="dce-right">                        
                    
                 <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    {!! $data->address !!}
                                </p>
                            </li>
                           
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone  </span>
                                   {{$data->phone}}
                                </p>
                            </li>
                        </ul>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    

@endsection 
