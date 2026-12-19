@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="{{ $library->banner_image ? asset('public/uploads/' . $library->banner_image) : '' }}" alt="">
        <h1>{{$library->banner_heading}}</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li>
                        <a href="#tab-1" class="active" data-tab="tab-1">Home</a>
                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">Library Resources</a>
                    </li>
                    <li>
                        <a href="#tab-3" data-tab="tab-3">E-Journals</a>
                    </li>
                    <li>
                        <a href="#tab-4" data-tab="tab-4">Achievements</a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/e-content" target="_blank" data-tab="tab-1">E-Content </a>
                    </li>

                    <!-- <li>
                                                                        <a href="https://mits.ac.in/e-content" data-tab="https://mits.ac.in/e-content">E-Content</a>
                                                                    </li> -->

                    <li>
                        <a href="#tab-5" data-tab="tab-5">Events </a>
                    </li>
                    <li>
                        <a href="#tab-6" data-tab="tab-6">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="library-section tabs-content active" id="tab-1">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">{{$library->titleOne}}</span></div>
                </div>
                <div class="right">
                    <a href="https://madanpalle.turnitin.com/home/sign-in?redirect_to=https:%2F%2Fmadanpalle.turnitin.com%2F"
                        target="_blank" class="previous-btn">Plagiarism</a>
                    <a href="http://172.16.0.250/gdlc/" target="_blank" class="degital-btn">Digital Library</a>
                    <a href="https://mits.ac.in/ugc-autonomous-exam-portal" target="_blank" class="previous-btn">Previous
                        Year's Question Papers</a>
                    <a href="https://mits.ac.in/images/request-letter-for-plagiarism-verification-certificate.pdf"
                        target="_blank" class="degital-btn">Download Request Letter for Plagiarism Verification
                        Certificate</a>
                </div>
            </div>
            <div class="contents">
                {!! $library->contentOne !!}

            </div>
            <div class="contents">
                <div class="heading">{{$library->titleTwo}}</div>
                {!! $library->contentTwo !!}
            </div>
        </div>
    </div>
    <!--second-tab-->
    <div class="library-section tabs-content" id="tab-2">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">{{$library->lb_titleOne}}</div>
                </div>
                <!-- <div class="right">
                                    <a href="" class="degital-btn">Digital Library</a>
                                    <a href="" class="previous-btn">Previous Year's Question Papers</a>
                                </div> -->
            </div>
            <div class="contents">
                {!! $library->lb_contentOne !!}
            </div>
            <div class="contents">
                <div class="subheading">{!! $library->lb_titleTwo !!} </div>
                {!! $library->lb_contentTwo !!}
            </div>

            <div class="contents">
                <div class="subheading">{!! $library->lb_titleThree !!} </div>
                {!! $library->lb_contentThree !!}
            </div>
            <div class="contents">
                <div class="subheading">{!! $library->lb_titleFour !!} </div>
                {!! $library->lb_contentFour !!}
            </div>
            <div class="contents">
                <div class="subheading">{!! $library->lb_titleFive !!} </div>
                {!! $library->lb_contentFive !!}
            </div>
            <div class="contents">
                <div class="subheading">{!! $library->lb_titleSeven !!} </div>
                {!! $library->lb_contentSeven !!}
            </div>
            <div class="contents">
                <div class="subheading">{!! $library->lb_titleEight !!} </div>
                {!! $library->lb_contentEight !!}
            </div>
            <div class="contents">
                <div class="subheading">{!! $library->lb_titleNine !!} </div>
                {!! $library->lb_contentNine !!}
            </div>
            <div class="contents">
                <div class="subheading">{!! $library->lb_titleTen !!} </div>
                {!! $library->lb_contentTen !!}
            </div>

        </div>
    </div>
    <!--third-tab-->
    <div class="library-section tabs-content" id="tab-3">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">{{$library->jr_title}}</div>
                </div>
                <!-- <div class="right">
                                        <a href="" class="degital-btn">Digital Library</a>
                                        <a href="" class="previous-btn">Previous Year's Question Papers</a>
                                    </div> -->
            </div>
            <div class="contents mt-3">
                {!! $library->jr_content !!}
            </div>
        </div>
    </div>
    <!--fourth-tab-->
    <div class="library-section tabs-content" id="tab-4">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">{{$library->achiv_heading}}</div>
                </div>
                <!-- <div class="right">
                                            <a href="" class="degital-btn">Digital Library</a>
                                            <a href="" class="previous-btn">Previous Year's Question Papers</a>
                                        </div> -->
            </div>
            <div class="contents">
                <div class="achive-flex">
                    <div class="left">
                        {!! $library->achiv_content !!}
                    </div>
                    <!--<div class="right">-->
                    <!--    <img src="{{ $library->right_bside_image ? asset('public/uploads/'.$library->right_bside_image) : '' }}" alt="">-->
                    <!--</div>-->
                </div>
            </div>
        </div>
    </div>
    <!--fifth-tab-->
    <div class="library-section tabs-content" id="tab-5">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">Events</div>
                </div>
                <!-- <div class="right">
                                                    <a href="" class="degital-btn">Digital Library</a>
                                                    <a href="" class="previous-btn">Previous Year's Question Papers</a>
                                                </div> -->
            </div>

            <div class="program-list">
                <div class="faculty-table">
                    <ul>
                        <li style="text-align: justify;">A "National Librarians Day" was organized by Central Library of
                            MITS, Deemed to be University on 12th August 2026.<br />
                            <a href="https://mits.ac.in/assets/pdf/assoc/National Librarians Day.pdf" target="_blank">Click
                                here for Report on Event</a><br>

                        </li>
                        <li style="text-align: justify;">A One-Day User Awareness Programme on IEEE and EBSCO, E-Journals
                            Accesses was organised by Department of Library
                            on 8th May 2024.<br />
                            <a href="https://mits.ac.in/assets/pdf/assoc/One-Day User Awareness Programme on IEEE and EBSCO E-Journals Accesses.pdf"
                                target="_blank">Click here for Report on Event</a><br>

                        </li>
                    </ul>
                </div>
            </div>

            <!-- <div class="contents mt-3">
                                                                <div class="events-flex">

                                                                    @foreach($event as $data)
                                                                        <div class="event-box">
                                                                            <div class="event-img">
                                                                                <img src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}" alt="">
                                                                            </div>
                                                                            <div class="detail">
                                                                                <p>{!! $data->title !!}</p>
                                                                                <div class="date"><i class="fa fa-calendar"></i> {{$data->eventDate}}</div>
                                                                                <a href="{{ $data->pdf ? asset('public/uploads/' . $data->pdf) : '' }}" class="click-link"
                                                                                    target="_blank">Click here for Report on Event <i
                                                                                        class="fa-solid fa-arrow-right-long"></i></a>
                                                                            </div>
                                                                        </div>

                                                                    @endforeach


                                                                </div>
                                                            </div> -->
        </div>
    </div>
    <!--six-tab-->
    <div class="library-section tabs-content" id="tab-6">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">Contact <span>Us</span></div>
                </div>
                <!-- <div class="right">
                                                <a href="" class="degital-btn">Digital Library</a>
                                                <a href="" class="previous-btn">Previous Year's Question Papers</a>
                                            </div> -->
            </div>
            <div class="contents mt-3">
                <div class="contact-detail">
                    <p><span>{{$library->cont_name}}</span></p>
                    <p><span>Librarian</span></p>
                    <p> <span>Address:</span>{!! $library->cont_address !!}</p>
                    <p><span>Phone:</span>{{$library->cont_phone}}</p>
                    <p><span>Email:</span>{{$library->cont_email}}</p>
                </div>
                <hr>

                <div class="contact-detail">
                    <p><span>{{$library->cont_nametwo}}</span></p>
                    <p><span>Librarian</span></p>
                    <p> <span>Address:</span>{!! $library->cont_addresstwo !!}</p>
                    <p><span>Phone:</span>{{$library->cont_phonetwo}}</p>
                    <p><span>Email:</span>{{$library->cont_emailtwo}}</p>
                </div>
            </div>
        </div>
    </div>

    </div>


@endsection