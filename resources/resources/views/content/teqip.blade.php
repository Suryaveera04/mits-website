 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
    <img src="{{ $teqip->banner_image ? asset('public/uploads/'.$teqip->banner_image) : '' }}" alt="">
    <h1>{{$teqip->banner_heading}}</h1>
</div>
<div class="ex-center">
    <div class="container">
        <div class="submenu border-bottom pb-3">        
            <ul class="d-flex flex-start" id="library-tabs">                  
                <li>
                    <a href="#tab-1" data-tab="tab-1" class="active">Home</a>
                </li>
                <li>
                    <a href="#tab-2" data-tab="tab-2" class="">TEQIP Team</a>
                </li>
                <li>
                    <a href="#tab-3" data-tab="tab-3" class="">Fund</a>
                </li>
                <li>
                    <a href="#tab-4" data-tab="tab-4">Events</a>
                </li>
                <li>
                    <a href="#tab-5" data-tab="tab-5">FDP</a>
                </li>
                <li>
                    <a href="#tab-6" data-tab="tab-6">Downloads</a>
                </li>
                <li>
                    <a href="#tab-7" data-tab="tab-7">Contact</a>
                </li>
            </ul>
        </div>           
    </div>
</div>
    <div class="cse-section">
        <div class="container">
            <div class="dce-flex">
                <div class="left">
                    <div class="common tabs-content active" id="tab-1">
                        <div class="heading">{{$teqip->home_title}}</div>
                        <div class="text">
                            {!! $teqip->home_content !!}
                             </div>
                    </div>
                     <div class="common tabs-content" id="tab-2">
                         <div class="heading">TEQIP Team</div>
                         <div class="common-accordian">
                            <ul class="accordian">
                                @foreach($teqipteam as $data)
                                <li>
                                    <div class="title active">{{$data->heading}}</div>
                                    <div class="accordian-detail">
                                        <div class="contact">
                            <h5>{{$data->name}}</h5>
                            <p>{{$data->designation}}</p>
                             <h5>Fax:</h5>
                            <p>{{$data->fax}}</p>
                           
                            <h5>Phone:</h5>
                            <p>{{$data->phone}}</p>
                            <h5>Email:</h5>
                           <p>{{$data->email}}</p>
                        </div>
                                    </div>
                                </li>
                               @endforeach
                                
                            </ul>
                        </div>
                     </div>
                      <div class="common tabs-content" id="tab-3">
                         <div class="common-table">
                             {!! $teqip->fund_content !!}
                         </div>
                     </div>
                      <div class="common tabs-content" id="tab-4">
                          <div class="events-flex">
                              
                              @foreach($event as $data)
                                <div class="event-box">
                                    <div class="event-img">
                                        <img src="{{ $data->image ? asset('public/uploads/'.$data->image) : '' }}" alt="">
                                    </div>
                                    <div class="detail">
                                        <p>{!!substr(strip_tags($data->eventDescription),0,80)!!}...</p>
                                        <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i> {{$data->eventDate}}</div>
                                        <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                                    </div>
                                </div>
                              @endforeach
                               
                            </div>
                      </div>
                      <div class="common tabs-content" id="tab-5">
                       {!! $teqip->fdp_content !!}
                      </div>
                      <div class="common tabs-content" id="tab-6">
                          <div class="publication-list">
                                <ul>
                                      @foreach($teqipdownload as $data)
                                    <li>
                                        <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->title}}</a>
                                    </li>
                                      @endforeach
                                </ul>
                            </div>
                      </div>
                      <div class="common tabs-content" id="tab-7">
                          <div class="contact-detail">
                                <p><span>{!! $teqip->cnt_name !!}</span> {!! $teqip->cnt_designation !!}</p>
                                <p> {!! $teqip->cnt_address !!}</p>
                                <p><span>Phone:</span>{!! $teqip->cnt_phone !!}</p>
                                <p><span>Email:</span>{!! $teqip->cnt_email !!}</p>
                        </div>
                      </div>
                </div>                   
                <div class="dce-right">                        
                    <h2 class="bg-red">E-Notice Board</h2>
                    <div class="boxr">
                        <h3>Guest Lecture</h3>
                        <p class="text">A Guest Lecture on "Geo-technical Aspects in Ground Improvement" organized by Department of Civil Engineering on 23rd February 2019.</p>                      
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 
