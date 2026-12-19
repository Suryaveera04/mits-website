@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner nptel-banner">
        <img src="{{ $data->banner_image ? asset('public/uploads/' . $data->banner_image) : '' }}" alt="">
        <h1>{{$data->banner_heading}}</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li>
                        <a href="#tab-1" class="active" data-tab="tab-1">Swayam NPTEL</a>
                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">Achievements</a>
                    </li>
                    <li>
                        <a href="#tab-3" data-tab="tab-3">Quick Links</a>
                    </li>

                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section">
        <div class="container">
            <div class="dce-flex">
                <div class="left">
                    <div class="library-section tabs-content active" id="tab-1">
                        <div class="heading mb-3">{{$data->title}}</div>
                        <div class="contents">
                            {!! $data->content !!}
                        </div>
                    </div>
                    <div class="library-section tabs-content" id="tab-2">
                        <div class="heading mb-3">{{$data->titleachivment}}</div>
                        <div class="contents">
                            {!! $data->contentachivement !!}
                        </div>
                    </div>
                    <div class="library-section tabs-content" id="tab-3">
                        <div class="heading mb-3">Quick <span>Links</span></div>
                        <div class="contents">
                            <div class="publication-list">
                                <ul>
                                    @foreach($data1 as $val)
                                        <li>
                                            <a href="{{$val->link}}" target="_blank">{{$val->title}}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="subheading">Other Links</div>
                            <div class="program-list">
                                <ul>
                                    @foreach($data->otherlink as $val)
                                        <li><a href="{{$val['link']}}" target="_blank">{{$val['title']}}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="dce-right">
                    <h2 class="bg-red"><b>NPTEL Contact</b></h2>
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
                                    <span>Phone : </span>
                                    {{$data->phone}}
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    {{$data->email}}
                                </p>
                            </li>
                        </ul>
                    </div>
                    <h2 class="bg-red"><b>NPTEL Committee Members</b></h2>
                    <div class="boxr-name">
                        <ul>
                            <li class="border-bottom">
                                <p>
                                    <span>Dr. Ashok Julaganti</span>
                                    Department of Civil
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Dr. Guniputi Balanarasimha</span>
                                    Department of Mechanical
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Dr. Somu Vijaya Bhaskar</span>
                                    Department of EEE
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mr. T. Manivannan</span>
                                    Department of ECE
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mr. A. Kumar</span>
                                    Department of CSE
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mrs. A. Naga Lakshmi</span>
                                    Department of AI
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mr. Goli Nageswararao</span>
                                    Department of CS
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mr. M. Shankar</span>
                                    Department of CST
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mrs. T. Swetha</span>
                                    Department of DS
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mr. Subhas Das</span>
                                    Department of AI and ML
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Mr. B. Sreekanth</span>
                                    Department of MBA
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Dr. A. Kalaivani</span>
                                    Department of MCA
                                </p>
                            </li>
                            <li class="border-bottom">
                                <p>
                                    <span>Dr. R. Sriganesh</span>
                                    Department of BSH
                                </p>
                            </li>



                        </ul>
                        <!-- <ul>
                                                                                                                                          @foreach($data->committees as $val)
                                                                                                                                        <li class="border-bottom">
                                                                                                                                            <p>
                                                                                                                                                <span>{{$val['name']}}</span>
                                                                                                                                               {{$val['designation']}}
                                                                                                                                            </p>
                                                                                                                                        </li>
                                                                                                                                        @endforeach

                                                                                                                                    </ul> -->
                    </div>
                </div>





            </div>
        </div>
    </div>


@endsection