@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="{{ $ieee->banner_image ? asset('public/uploads/' . $ieee->banner_image) : '' }}" alt="">
        <h1>{{$ieee->banner_heading}}</h1>
    </div>

    <div class="cell-section">
        <div class="container">
            <div class="heading">{{$ieee->title}}</div>
            <div class="dce-flex">
                <div class="left">
                    <div class="">

                        {!! $ieee->content !!}
                    </div>
                    <div class="ieee-btn-sec mb-3 mt-2">
                        <a href="{{ $ieee->pdfFileone ? asset('public/uploads/' . $ieee->pdfFileone) : '' }}"
                            class="degital-btn">Activities alloted to the Faculty</a>
                        <a href="{{ $ieee->pdfFiletwo ? asset('public/uploads/' . $ieee->pdfFiletwo) : '' }}"
                            class="previous-btn">Activities Organized</a>
                    </div>

                    <div class="subheading  ">{{$ieee->eventtitle}}</div>

                    {!! $ieee->eventcontent !!}

                </div>
                <div class="dce-right">
                    <h2 class="bg-red">Contact</h2>
                    <div class="boxr">
                        <h3>Dr. Somu Vijaya Bhaskar</h3>
                        <h4>IEEE Coordinator</h4>
                        <p>Associate Professor<br> Department of EEE<br>
                            Chair, Communication Society <br> Hyderabad Section</p>
                        <!-- <p>{{$ieee->designation}}</p> -->
                        <!-- <h3>{{$ieee->name}}</h3>
                                    <h4>IEEE Coordinator,</h4>
                                    <p>{{$ieee->designation}}</p> -->
                        <li class="d-flex flex-start border-bottom">

                            <i class="fa-solid fa-location-dot"></i>

                            <p>

                                <span>Address : </span>

                            <p>Madanapalle Institute of Technology & Science</b><br>
                                Deemed to be University <br>Madanapalle-Kadiri Road <br>
                                kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>

                            </p>

                        </li>
                        <ul>
                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-phone"></i>

                                <p>

                                    <span>Phone : </span>
                                <p>+91-8571-280255; 280706 </p>

                                {{$ieee->cont_phone}}

                                </p>

                            </li>

                            <ul>
                                <li class="d-flex flex-start">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p>
                                        <span>E Mail : </span>
                                        {{$ieee->email}}
                                    </p>
                                </li>
                            </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection