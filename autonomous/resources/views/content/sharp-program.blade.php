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
                        <a href="#tab-1" data-tab="tab-1" class="active">About Sharp</a>
                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">Details of the Programme</a>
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
                       {!! $data->content !!}
                       </div>
                    
                     <div class="tabs-content" id="tab-2">
                        {!! $data->content_one !!}
                       </div>
                    
                    <!--Ends Here-->
                     
                </div>
                <div class="dce-right">                        
                    <h2 class="bg-red">Contact</h2>
                    <div class="boxr">
                        <h3>{{$data->name}}</h3>
                        <h4>{{$data->designation}}</h4>                      
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    {!! $data->address !!}
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone :  </span>
                                    {{$data->phone}}
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail :   </span>
                                   {{$data->email}}
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection 
