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
                    <li style="display:none">
                        <a href="{{url('career')}}">test</a>
                    </li>
                    <li>
                        <a href="{{url('career')}}">Careers</a>
                    </li>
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
                                                            <a href="{{url('mits-positions-offered')}}"  > Positions Offered </a>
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
                        <a href="#" class="active">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <div class="cse-section">
        <div class="container">
            <div class="jntu-content career-contact">
                <div class="heading">Contact <span>Us</span></div>
                <div class="subheading">All correspondence may be addressed to :</div>
                <div class="career-contact">
                    <div class="details">
                        <ul>
                            <li>
                                <!--<i class="fa-solid fa-location-dot"></i>-->
                                <p><span>{{$career->name}}</span></p>
                                <p>{{$career->design}}</p>
                                <p>{!! $career->address !!}</p>
                            </li>
                            <li>
                                <!--<i class="fa-solid fa-phone"></i>-->
                                <p><span>Phone:</span></p>
                                <p>{{$career->phone}}</p>
                            </li>
                            <!-- <li>

                                                                <p><span>Fax:</span></p>
                                                                <p>{{$career->fax }}</p>
                                                            </li> -->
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





@endsection