 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
         <img src="{{ $data->banner_image ? asset('public/uploads/' . $data->banner_image) : '' }}" alt="">
    <h1>{{$data->banner_heading}}</h1>
    </div>
    <div class="dcm">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs">                  
                    <li>
                        <a href="#tab-1" data-tab="tab-1" class="active">About Us</a>
                    </li>
                    <li>
                        <a href="#tab-7" data-tab="tab-7" >MITS Build</a>
                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">Innovation and Incubation Center</a>
                    </li>                    
                    <li>
                        <a href="#tab-3" data-tab="tab-3">Projects</a>
                    </li>
                    <li>
                        <a href="#tab-4" data-tab="tab-4">Achievements</a>
                    </li>
                     <li>
                        <a href="#iic" data-tab="iic">IIC</a>
                    </li>
                    <li>
                        <a href="#tab-5" data-tab="tab-5">Events </a>
                    </li>
                    @foreach($data2 as $val)
                     <li>
                        <a href="#newtab{{$val->id}}" data-tab="newtab{{$val->id}}">{{$val->tab_name}} </a>
                    </li>
                    @endforeach
                    <li>
                        <a href="#tab-6" data-tab="tab-6">Contact Us</a>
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
                            @foreach($data->image as $img)
                           
                            <div class="item">
                                <div class="slied-details">
                                    <img width="100%" src="{{asset('public/uploads/' . $img)}}">
                                </div>
                            </div>
                            @endforeach
                           
                             
                             </div>
                             {!! $data->content !!}
                             </div>
                     <!--Ends Here-->
                
                 <!--Scholarship Content-->
                    <div class="tabs-content" id="tab-2">
                    <div class="heading mb-3">{{$data->inotitle}}</div>

                    {!! $data->inocontent !!}
                     <!--Ends Here-->
                </div>
                
                <div class="tabs-content" id="tab-3">
                <div class="heading mb-3">List of Projects</div>
                <div class="program-list">
               {!! $data->projectcontent !!}
</div>
                </div>
                <!--Ends-->
                <!--tab 7 starts here-->
                <div class="tabs-content" id="tab-7">
                <div class="heading mb-3">{{$data->buildtitle}}</div>
                <iframe src="{{ $data->build_pdf ? asset('public/uploads/' . $data->build_pdf) : '' }}" height="700" width="700"></iframe>
                </div>
                <!--end-->
                <!--Events-->
                
                <div class="tabs-content" id="tab-4">
                <div class="heading mb-3">{{$data->formstitle}}</div>
                     {!! $data->formscontent !!}
                </div>
                <!--Ends Here-->
                
                <!--Awards And Incentives-->
                <div class="tabs-content" id="tab-5">
                    <div class="heading mb-3 mb-3">
                       {{$data->eventtitle}}
                    </div>
                   {!! $data->eventcontent !!}
                </div>
                <!--Ends-->
                
                <!--IIC Starts Here-->
                <div class="tabs-content" id="iic">
                   <div class="heading mb-3">{{$data->iictitle}}</div>
                   {!! $data->iiccontent !!}
                </div>
                <!--Ends Here-->
                @foreach($data2 as $val)
                 <div class="tabs-content" id="newtab{{$val->id}}">
                   
                   {!! $val->content !!}
                </div>
                @endforeach
                <!--Contact-->
                    <div class="tabs-content" id="tab-6">
                        <div class="heading mb-3">Contact</div>

                         <div class="swc-contact">
                            <h5>Dr. K. Chokkanathan</h5>
                            <p>Coordinator</p>

                            <h5>Mr. B. Bhaskar</h5>
                            <p>Co-Coordinator</p>
                            <p><p>Madanapalle Institute of Technology &amp; Science<br />
Post Box No: 14, Kadiri Road,<br />
Angallu Madanapalle-517325,<br />
Andhra Pradesh, India</p></p>

                            <h5>Phone:</h5>
                            <p>+91-8571-280255, 280706</p>
                            
                            <h5>Email:</h5>
                            <p><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="01686f6f6e776075686e6f62646d6d416c6875722f60622f686f">[email&#160;protected]</a></p>
                        </div>
                        <!-- <div class="swc-contact">
                            <h5>{{$data->name}}</h5>
                            <p>{{$data->designation}}</p>
                            <p>{!! $data->address !!}</p>

                            <h5>Phone:</h5>
                            <p>{{$data->phone}}</p>
                            
                            <h5>Email:</h5>
                            <p>{{$data->email}}</p>
                        </div> -->
                    </div>
                <!--Ends-->
                 </div>
               
                <div class="dce-right">                        
                   <!-- <h2 class="bg-red">News & Events</h2>
                    
                    <div class="boxr">
                        <div class="border-bottom bx">
                            <div class="news-event-slide owl-carousel">
                              
                              @foreach($data3 as $val)
                                <div class="item">
                                  {!! $val->content !!}
                                </div>
                               @endforeach
                                
                            </div>
                        </div>                                            
                    </div>-->
                 <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                         <h5>{{$data->name}}</h5>
                            <p>{{$data->designation}}</p>
                                             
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
