@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Our Recruiters</h1>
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
                    <a href="{{url('interview-preparation')}}" data-tab="tab-5">Interview Preparation</a>
                </li>
                <li>

                    <a href="#" data-tab="tab-6">Placement Statistics</a>
                    @php
                        $placementData = App\Models\Placementstat::where('status', 1)->orderBy('id', 'desc')->get();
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
                    <a href="{{url('recruiters')}}" data-tab="tab-8" class="active">Our Recruiters</a>
                </li>
                <li>
                    <a href="{{url('place-contact')}}" data-tab="tab-9">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="our-recruiter-sec">
    <div class="container">
        <div class="heading text-center">{{$ourrecruiter->title}}</div>
        <div class="reqruit-btn">
            <!-- <a class="btn btn-theme" href="{{$ourrecruiter->buttonOneLink}}">{{$ourrecruiter->buttonOneText}}</a>
					<a class="btn btn-theme" href="{{$ourrecruiter->buttonOneLink}}">{{$ourrecruiter->buttonTwoText}}</a> -->
        </div>
        <ul class="d-flex flex-wrap flex-start">
            @foreach($ourrecruiterlogo as $data)
                <li>
                    <img src="{{ $data->image ? asset('public/uploads/' . $data['image']) : '' }}" alt="">
                </li>
            @endforeach
        </ul>
    </div>
</div>

@endsection