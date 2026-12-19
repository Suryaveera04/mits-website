@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="{{ $data->banner_image ? asset('public/uploads/' . $data->banner_image) : '' }}" alt="">
        <h1>{!! $data->banner_heading !!}</h1>
    </div>

    <div class="cse-section pb-0">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="sub-subtabs">
                        <ul class="d-flex flex-start justify-content-center radio-tabs" id="sub-tabs">
                            <li>
                                <a href="#tab1" data-tab="tab1" class="active">Home</a>
                            </li>
                            <li>
                                <a href="#tab2" data-tab="tab2">About Us</a>
                            </li>
                            <li>
                                <a href="#tab3" data-tab="tab3">Programs</a>
                            </li>
                            <li>
                                <a href="#tab4" data-tab="tab4">Schedule</a>
                            </li>
                            <li>
                                <a href="#tab5" data-tab="tab5">Archives</a>
                            </li>
                            @foreach($data3 as $val)
                                <li>
                                    <a href="#tabb{{$val->id}}" data-tab="tabb{{$val->id}}">{{$val->name}}</a>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="sub-tab-content active pb-0" id="tab1">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-center pb-4">
                    <div class="ab-left">
                        <div class="heading">
                            {{$data->hometitle}}
                        </div>
                        <div class="text">
                            {!! $data->homecontent !!}
                        </div>
                        <!-- <a href="{{$data->homebuttonlink}}" class="a-button">{{$data->homebutton}}</a> -->
                    </div>
                    <div class="ab-right">
                        <img src="{{ $data->homeimage ? asset('public/uploads/' . $data->homeimage) : '' }}" alt="">
                    </div>
                </div>
            </div>

            <div class="viss-section py-4">
                <div class="container">
                    <div class="mis-vis-section d-flex justify-content-between mt-3">
                        <div class="mission-section">
                            <div class="mis-head-sec d-flex align-items-center mb-3">
                                <div class="mis-img mr-3">
                                    <img src="{{ $data->vimage ? asset('public/uploads/' . $data->vimage) : '' }}">
                                </div>
                                <div class="mission-head-content">
                                    <h3>{{$data->vtitle}}</h3>
                                    <p class="main-color">{{$data->vsubtitle}}</p>
                                </div>
                            </div>
                            <div class="mission-content">
                                {!! $data->vcontent !!}
                            </div>
                        </div>
                        <div class="mission-section">
                            <div class="mis-head-sec d-flex align-items-center mb-3">
                                <div class="mis-img mr-3">
                                    <img src="{{ $data->mimage ? asset('public/uploads/' . $data->mimage) : '' }}">
                                </div>
                                <div class="mission-head-content">
                                    <h3>{{$data->mtitle}}</h3>
                                    <p class="main-color">{{$data->msubtitle}}</p>
                                </div>
                            </div>
                            <div class="mission-content">
                                {!! $data->mcontent !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="image-gallery py-4">
                <div class="container">
                    <div class="heading mb-4 text-center">Image <span>Gallery</span></div>
                    <div class="radio-gallery d-flex flex-wrap">
                        @foreach($data->imagegallery as $img)
                            <div class="item">
                                <img src="{{ $img ? asset('public/uploads/' . $img) : '' }}">
                            </div>
                        @endforeach
                    </div>
                    <div class="load text-center">
                        <a href="#" class="a-button">Load More</a>
                    </div>
                </div>
            </div>

            <!-- <div class="viss-section py-4">
                            <div class="container">
                                <div class="radio-audio">
                                    <audio controls autoplay>
                                      <source src="{{$data->mp3file}}" type="audio/mpeg">
                                    </audio>
                                </div>
                            </div>
                        </div> -->

        </div>
        <div class="sub-tab-content" id="tab2">
            <div class="container">
                <div class="dce-flex">
                    <div class="left">
                        <div class="heading">{{$data->abouttitle}}</div>
                        {!! $data->aboutcontent !!}
                        <div class="radio-team-section faculty-sec">
                            <div class="heading">Our <span>Team</span></div>
                            <div class="team-carousel fac-content-dec owl-carousel owl-loaded">

                                <div class="item">
                                    <ul class="d-flex flex-wrap justify-content-between">
                                        @foreach($data2 as $key)
                                            <li>
                                                <div class="place-icon">
                                                    <img src="{{ $key->image ? asset('public/uploads/' . $key->image) : '' }}"
                                                        alt="">
                                                </div>
                                                <div class="fac-dec">
                                                    <h3>{{$key->name}}</h3>
                                                    <p>{{$key->designation}}</p>

                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="dce-right">
                        <h2 class="bg-red">MITS Radio 90.8 </h2>
                        <div class="boxr">

                            <h3>{{$data->cntusheading}}</h3>
                            <h4>{{$data->cntusdesign}}</h4>
                            <h4>{{$data->cntusdesign1}}</h4>
                            <br>
                            <ul>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p>
                                        <span>Address : </span>
                                        {!! $data->cntusAddress !!}
                                    </p>
                                </li>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-phone"></i>
                                    <p>
                                        <span>Phone : </span>
                                        {{$data->cntusPhone}}
                                    </p>
                                </li>
                                <li class="d-flex flex-start">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p>
                                        <span>E Mail : </span>
                                        {{$data->cntusEmail}}
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sub-tab-content" id="tab3">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        {!! $data->programcontent !!}
                        <div class="placement-aminity mt-4 thematic-focus-section">
                            <!-- <div class="heading mb-3">Thematic Focus</div> -->
                            <ul class="d-flex justify-content-start flex-wrap">
                                @foreach($data1 as $pimg)
                                    <li>
                                        <div class="place-icon">
                                            <img src="{{ $pimg->image ? asset('public/uploads/' . $pimg->image) : '' }}" alt="">
                                        </div>
                                        <h3>{{$pimg->title}}</h3>
                                    </li>

                                @endforeach

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sub-tab-content" id="tab4">
            <div class="container">
                <div class="container">
                    <h4 style="text-align:justify"><strong><span style="color:#990000">LIST OF PROGRAMMES-
                                Q–Sheet</span></strong></h4><br>
                    <iframe src="https://mits.ac.in/assets/radio/LIST OF PROGRAMMES- Q–Sheet-compressed.pdf" height="800"
                        width="100%">Lab</iframe>
                </div><br>
                <h4 style="text-align:justify"><strong><span style="color:#990000">PROGRAMME SCHEDULE – FIXED POINT CHART
                            (FPC) </span></strong></h4><br>
                <iframe src="https://mits.ac.in/assets/radio/PROGRAMME SCHEDULE – FIXED POINT CHART (FPC) 1-compressed.pdf"
                    height="800" width="100%">Lab</iframe>
            </div>
        </div>
        <!-- <div class="row">
                                <div class="col-md-12">
                                    <div class="heading mb-4">{{$data->scheduletitle}}</div>
                                    <div class="radio-schedule-sec">
                                        <div class="radio-schedule-head">
                                            <h2 class="bg-red p-3">{{$data->scheduleheading}}</h2>
                                        </div>
                                        <div class="boxr p-0">
                                            <ul>
                                                @foreach($data->program_schedule as $val)
                                                <li>
                                                    <div class="sche-time"><span><i class="fa fa-clock-o" aria-hidden="true"></i></span>{{$val['time']}}</div>
                                                    <div class="schedule-title">{{$val['thought']}} </div>
                                                </li>
                                               @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
    </div>
    </div>


    <div class="sub-tab-content" id="tab5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="heading mb-4">{{$data->archivtitle}}</div>
                    {!! $data->archivcontent !!}
                </div>
            </div>
        </div>
    </div>

    @foreach($data3 as $val)
        <div class="sub-tab-content" id="tabb{{$val->id}}">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        {!! $val->content !!}
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    </div>




@endsection