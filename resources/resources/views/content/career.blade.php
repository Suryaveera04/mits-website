@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Careers</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li>
                        <a href="javascript:void(0);" class="active" data-tab="tab-1">Careers</a>
                    </li>
                    <!-- <li>
                                                                    <a href="{{url('mits-positions-offered')}}"> Positions Offered </a>
                                                                </li> -->
                    <!-- <li>
                                    <a href="https://mits.ac.in/vcpositionoffered">VC Position </a>
                                </li> -->
                    <!-- <li>
                                <a href="https://mits.ac.in/director-training-placement-positionoffered">Director Training &
                                    Placements Position </a>
                            </li> -->
                    <li>
                        <a href="https://mits.ac.in/leadership-positions">Leadership Positions </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/positionsoffered" data-tab="tab-1"> Faculty Positions</a>
                    </li>
                    <!-- <li>
                                                                <a href="https://mits.ac.in/positionsoffered"> Positions Offered </a>
                                                            </li> -->
                    <!-- <li>
                                                                    <a href="https://mits.ac.in/special-recruitment-drive"> Special Recruitment Drive </a>
                                                                </li> -->
                    <!--<li>-->
                    <!--    <a href="{{url('internationalfaculty')}}"  >International Faculty</a>-->
                    <!--</li>-->
                    <!--<li>-->
                    <!--    <a href="#tab-4" data-tab="tab-4">Visiting Faculty </a>-->
                    <!--</li> -->
                    <!--<li>-->
                    <!--    <a href="javascript:void(0);" data-tab="tab-3" >JRF</a>-->
                    <!--</li>-->
                    <li>
                        <a href="{{url('mits-benefits')}}">Benefits</a>
                    </li>
                    <!--   <li>-->
                    <!--    <a href="javascript:void(0)"  >Apply</a>-->
                    <!--</li> -->
                    <li>
                        <a href="{{url('press')}}">Press Release</a>
                    </li>
                    <!--  <li>-->
                    <!--    <a href="javascript:void(0)"  >HR Consultancy</a>-->
                    <!--</li>-->
                    <li>
                        <a href="{{url('career-contact')}}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!--tab -->
    <div class="cse-section job-sec tabs-content active" id="tab-1">
        <div class="join-team ">
            <div class="container">
                <div class="heading text-center">
                    {!! $career->title !!}
                </div>
                <div class="text text-center">
                    {!! $career->content !!}
                </div>
                <ul class="join-team-ul d-flex flex-wrap justify-content-around">


                    <li>
                        <div class="jt-img">
                            <img src="https://mits.ac.in/public/uploads/career/car-img-3.jpg" alt="">
                            <!--<a href="#" class="hover-blue transition">View Job Openings</a>-->
                        </div>
                        <h2>Chief Finance Officer</h2>
                    </li>
                    <li>
                        <div class="jt-img">
                            <img src="https://mits.ac.in/public/uploads/career/car-img-1.jpg" alt="">
                            <!--<a href="#" class="hover-blue transition">View Job Openings</a>-->
                        </div>
                        <h2>Senior Placement officer</h2>
                    </li>
                    <li>
                        <div class="jt-img">
                            <img src="https://mits.ac.in/public/uploads/career/car-img-2.jpg" alt="">
                            <!--<a href="#" class="hover-blue transition">View Job Openings</a>-->
                        </div>
                        <h2>Placement officer</h2>
                    </li>

                </ul>
                <div class="text-center curop-btn">
                    <a href="https://mits.ac.in/positionsoffered" class="hover-blue transition">View current </a>
                </div>

            </div>
        </div>
        <div class="what-do">
            <div class="container">
                <div class="txtwhatdo">
                    <div class="heading">
                        {{$career->sectionTwoHeading}}
                    </div>
                    <ul class="mt-3">
                        @foreach($whatWeDo as $data)
                            <li class="d-flex flex-start">
                                <div class="imgw">
                                    <img src=" {{ $data->image ? asset('public/uploads/' . $data->image) : '' }} " alt="">
                                </div>
                                <div class="txtt-w">
                                    <h3>{{$data->heading}} </h3>
                                    <div class="text">{{$data->content}}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="why-mits">
            <div class="container">
                <!--<div class="heading text-center">-->
                <!--{{$career->sectionThreeHeading}}-->
                <!--</div>-->
                <!--<ul class="d-flex flex-start">-->
                <!--    @foreach($careerWhy as $data)-->
                <!--    <li>-->
                <!--        <div class="icon">-->
                <!--            <img src="{{ $data->image ? asset('public/uploads/'.$data->image) : '' }}" alt="">-->
                <!--        </div>-->
                <!--        <h4>{{$data->heading}}</h4>-->
                <!--        <div class="text text-center">{{$data->content}}</div>-->
                <!--    </li>-->
                <!--    @endforeach-->
                <!--</ul>-->

                <div class="career-banner-bottom">
                    <div class="job-box">
                        <h4>Application are invited for various Faculty Positions (jobs@mits.ac.in) </h4>
                        <!--<p>Only PH.D From Reputed Foreign Universities, IITs IISc $ Central Universities Need To apply.</p>-->
                        <a href="mailto:jobs@mits.ac.in" class="job-btn">jobs@mits.ac.in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cse-section tabs-content " id="tab-8">
        <div class="container">
            <div class="jntu-content career-contact">
                <div class="heading">Contact <span>Us</span></div>
                <div class="subheading">All correspondence may be addressed to :</div>
                <div class="career-contact">
                    <div class="details">
                        <ul>
                            <li>
                                <!--<i class="fa-solid fa-location-dot"></i>-->
                                <p><span>{{$career->name}}:</span></p>
                                <p>{{$career->design}}</p>
                                <p>{{$career->address}}</p>
                            </li>
                            <li>
                                <!--<i class="fa-solid fa-phone"></i>-->
                                <p><span>Phone:</span></p>
                                <p>{{$career->phone}}</p>
                            </li>
                            <li>
                                <!--<i class="fa-solid fa-phone"></i>-->
                                <p><span>Fax:</span></p>
                                <p>{{$career->fax }}</p>
                            </li>
                            <li>
                                <p><span>E Mail:</span></p>
                                <!--<i class="fa-solid fa-envelope"></i>-->
                                <p>{{$career->email}}</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content " id="tab-3">
        <div class="container">
            <div class="jrf-tab-sec">
                <div class="heading">RECRUITMENT OF JRF</div>
                <div class="iframe-page mt-3">
                    <iframe src="https://media.geeksforgeeks.org/wp-content/cdn-uploads/20210101201653/PDF.pdf" width="100%"
                        height="500"> </iframe>
                </div>
            </div>
        </div>
    </div>





@endsection