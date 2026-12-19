@extends('layouts.app')

@section('content')

    <!-- HTML Content Add-->



    <div class="inner-banner">

        <img src="{{ $wec->banner_image ? asset('public/uploads/' . $wec->banner_image) : '' }}" alt="">

        <h1>{{$wec->banner_heading}}</h1>

    </div>

    <div class="cell-section pb-0">

        <div class="container">

            <div class="dce-flex">

                <div class="left">

                    <div class="heading">{{$wec->title}}</div>



                    <div class="text">

                        {!! $wec->content !!}

                    </div>

                    <div class="flex vismis text-center mb-4">

                        <div class="vision">

                            <div class="icon">

                                <img src="{{ $wec->card_image_one ? asset('public/uploads/' . $wec->card_image_one) : '' }}"
                                    alt="">

                            </div>

                            <h2> {!! $wec->card_heading_one !!}</h2>

                            <p>

                                {!! $wec->card_content_one !!}

                            </p>

                        </div>

                        <div class="mission">

                            <div class="icon">

                                <img src="{{ $wec->card_image_two ? asset('public/uploads/' . $wec->card_image_two) : '' }}"
                                    alt="">

                            </div>

                            <h2> {!! $wec->card_heading_two !!}</h2>

                            <p>

                                {!! $wec->card_content_two !!}

                            </p>
                        </div>

                    </div>



                    <div class="text">

                        {!! $wec->content_two !!}

                    </div>



                </div>

                <div class="dce-right">

                    <h2 class="bg-red">Contact us</h2>

                    <div class="boxr">

                        <h3>{{$wec->cnt_name}}</h3>

                        <h4>{{$wec->cnt_designation}} </h4>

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
                                <p>+91-9100973251; 8571-280255; 280706 </p>

                                {{$wec->cont_phone}}

                                </p>

                            </li>


                            <ul>



                                <li class="d-flex flex-start">

                                    <i class="fa-solid fa-envelope"></i>

                                    <p>

                                        <span>E Mail : </span>

                                        {{$wec->cnt_email}}

                                    </p>

                                </li>

                            </ul>

                    </div>



                    <h2 class="bg-red">Committee Members</h2>

                    @foreach($wec->committeemember as $data)



                        <div class="boxr">

                            <h3>{{$data['name']}}</h3>

                            <h4>{{$data['designation']}}</h4>

                            <h4>{{$data['department']}}</h4>



                        </div>

                    @endforeach









                </div>



            </div>

        </div>

    </div>





    <section>



        <!-- <div class="container">

                 <div class="subheading py-2">Events Organized</div>
                <div class="upc-event pt-0">

                            <div class="d-flex flex-start event-detail">

                              {!! $wec->events !!}

                            </div>

                </div>

            </div> -->

    </section>





@endsection