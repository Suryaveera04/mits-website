@extends('layouts.app')

@section('content')

    <!-- HTML Content Add-->



    <div class="inner-banner">

        <img src="{{ $edcell->banner_image ? asset('public/uploads/' . $edcell->banner_image) : '' }}" alt="">

        <h1>{{$edcell->banner_heading}}</h1>

    </div>

    <div class="cell-section cse-section">

        <div class="container">

            <div class="dce-flex">

                <div class="left">

                    <div class="subheading">{{$edcell->title}}</div>



                    <div class="">

                        {!! $edcell->content !!}

                    </div>

                    <div class="flex vismis text-center mb-4 light-color-text">

                        <div class="vision">

                            <div class="icon">

                                <img src="{{ $edcell->card_image_one ? asset('public/uploads/' . $edcell->card_image_one) : '' }}"
                                    alt="">

                            </div>

                            <h2> {!! $edcell->card_heading_one !!}</h2>

                            <p class="">

                                {!! $edcell->card_content_one !!}

                            </p>

                        </div>

                        <div class="mission">

                            <div class="icon">

                                <img src="{{ $edcell->card_image_two ? asset('public/uploads/' . $wec->card_image_two) : '' }}"
                                    alt="">

                            </div>

                            <h2> {!! $edcell->card_heading_two !!}</h2>

                            <p class="">

                                {!! $edcell->card_content_two !!}

                            </p>
                        </div>

                    </div>



                    <div class="text">

                        {!! $edcell->content_two !!}

                    </div>





                </div>

                <div class="dce-right">







                    <h2 class="bg-red">Contact Us</h2>

                    <div class="boxr">

                        <h3>{{$edcell->cnt_name}}</h3>

                        <h4>{{$edcell->cnt_designation}} </h4>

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



                                </p>

                            </li>

                            <ul>



                                <li class="d-flex flex-start">

                                    <i class="fa-solid fa-envelope"></i>

                                    <p>

                                        <span>E Mail : </span>

                                        {{$edcell->cnt_email}}

                                    </p>

                                </li>

                            </ul>

                    </div>





                </div>



            </div>

        </div>

    </div>



@endsection