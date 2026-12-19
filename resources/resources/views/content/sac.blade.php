@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="{{ $sac->banner_image ? asset('public/uploads/' . $sac->banner_image) : '' }}" alt="">
    <h1>{{$sac->banner_heading}}</h1>
</div>
<!--- Student Activity Center-->



<div class="cse-section">
    <div class="container">
        <div class="sub-subtabs border-bottom pb-2 mb-3">
            <ul class="d-flex flex-start" id="sub-tabs">
                <li>
                    <a href="" data-tab="tab1" class="active">SAC</a>
                </li>

                <li><a href="https://mits.ac.in/studentclubs" target="_blank" data-tab="tab-1">Student Clubs</a></li>
                <!-- <li>
                    <a href="studentclub" data-tab="tab2">Student Clubs</a>
                </li> -->
            </ul>
        </div>
        <div class="dce-flex">
            <div class="left">
                <h2 class="heading mb-3">{{$sac->title}}</h2>

                {!! $sac->content !!}
            </div>
            <div class="dce-right">


                <h2 class="bg-red">E-Notice Board</h2>
                <div class="boxr news-event-slide owl-carousel ">
                    

                    <div class="item">
                            <h3>Group Discussion</h3>
                            <p class="text"><p style="text-align:justify">A Group Discussion on - &ldquo;Strong Minds, Safe Lives: Youth at Risk&rdquo; organized by MITS ANCHOR&rsquo;S CLUB Under SAC (Student Activity Center) at MITS Radio Station on 18th December&nbsp;2025.</p>

<p style="text-align:justify"><a href="https://mits.ac.in/assets/pdf/assoc/Strong Minds, Safe Lives.pdf">Click here for Event Details</a></p></p>
                        </div>
                        <div class="item">
                            <h3>Freshers’ Day Celebrations 2025</h3>
                            <p class="text"><p style="text-align:justify">A &quot;Freshers&rsquo; Day Celebrations 2025&quot; was organized by Student Activity Center for the Academic Year 2025-26 on 10th November 2025.</p>

<p style="text-align:justify"><a href="https://mits.ac.in/assets/pdf/assoc/Freshers’ Day Celebrations 2025.pdf">Click here for Report on Event</a></p></p>
                        </div>
                                            <div class="item">
                            <h3>Apna Time Aayega - S2</h3>
                            <p class="text"><p>An Arts &amp; Cutural Club Event</p>

<p><a href="https://mits.ac.in/assets/pdf/assoc/Arts &amp; Culture Poster-2023.pdf">Click here for Event Details</a></p>

<p>&nbsp;</p></p>
                        </div>
                                            
                                            <div class="item">
                            <h3>Awareness Programme</h3>
                            <p class="text"><p><a href="https://mits.ac.in/assets/pdf/swc/TechClub.png" target="_blank">TECH CLUB conducted an awareness programme on &ldquo;Cloud Computing&rdquo; on 24-05-2022</a></p></p>
                        </div>
                                            <div class="item">
                            <h3>Investiture Ceremony</h3>
                            <p class="text"><p><a href="https://mits.ac.in/assets/event/Investiture Ceremony.pdf" target="_blank">Investiture Ceremony of Student Council was organized at MITS on 19th November 2022.</a></p></p>
                        </div>
                    <!-- @foreach($enoticeboard as $data)
                        <div class="item">
                            <h3>{{$data->title}}</h3>
                            <p class="text">{!! $data->content !!}</p>
                        </div>
                    @endforeach -->
                </div>

                <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                    <h3>{{$sac->cnt_name}}</h3>
                    <h4>{{$sac->cnt_designation}}</h4>
                    <ul>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-location-dot"></i>
                            <p>
                                <span>Address : </span>
                                {!! $sac->cnt_address !!}
                            </p>
                        </li>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-phone"></i>
                            <p>
                                <span>Phone : </span>
                                {{$sac->cnt_phone}}
                            </p>
                        </li>
                        <li class="d-flex flex-start">
                            <i class="fa-solid fa-envelope"></i>
                            <p>
                                <span>E Mail : </span>
                                {{$sac->cnt_email}}
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection