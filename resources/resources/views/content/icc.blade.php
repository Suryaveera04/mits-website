@extends('layouts.app')

@section('content')

    <!-- HTML Content Add-->



    <div class="inner-banner">

        <img src="{{ $icc->bannerImage ? asset('public/uploads/' . $icc->bannerImage) : '' }}" alt="">

        <h1>{{$icc->titleBanner}}</h1>

    </div>

    <div class="cells-section cse-section">

        <div class="container">

            <div class="dce-flex">

                <div class="left">

                    <div class="heading">{{$icc->title}}</div>

                    {!! $icc->content !!}



                    <div class="subheading py-2">Events Organized</div>



                    {!! $icc->evt !!}



                </div>

                <div class="dce-right">

                    <!--<h2 class="bg-red">Committee Memebers</h2>-->

                    @foreach($member as $data)



                        <div class="boxr">

                            <h3>{{$data->heading}}</h3>

                            <h4>{{$data->designation}}</h4>

                            <h4>{{$data->department}}</h4>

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

                    @endforeach



                    <h2 class="bg-red">{{$icc->cnt_heading}}</h2>

                    <div class="boxr">

                        <h3>{{$icc->cnt_name}}</h3>

                        <h4>{{$icc->cnt_designation}} </h4>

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

                                {{$icc->cont_phone}}

                                </p>

                            </li>


                            <ul>



                                <li class="d-flex flex-start">

                                    <i class="fa-solid fa-envelope"></i>

                                    <p>

                                        <span>E Mail : </span>

                                        {{$icc->cnt_email}}

                                    </p>

                                </li>

                            </ul>

                    </div>





                </div>



            </div>

        </div>

    </div>



@endsection