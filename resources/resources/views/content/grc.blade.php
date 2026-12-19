@extends('layouts.app1')

@section('content')

    <!-- HTML Content Add-->

    <div class="inner-banner">

        <img src="{{ $grc->banner_image ? asset('public/uploads/' . $grc->banner_image) : '' }}" alt="">

        <h1>{{$grc->banner_heading}}</h1>

    </div>

    <div class="cell-section">

        <div class="container">

            <div class="heading">{{$grc->title}}</div>

            <div class="dce-flex">

                <div class="left">

                    {!! $grc->content !!}

                </div>

                <div class="dce-right">

                    <h2 class="bg-red">Contact</h2>

                    <div class="boxr">

                        <!-- <h3>{{$grc->name}}</h3>

                            <h4>{{$grc->designation}}</h4>    -->

                        <h3>Dr. C. Kamal Basha</h3>
                        <h4>Co-Ordinator
                            <br>Grievance Redressal Committee
                        </h4>

                        <li class="d-flex flex-start border-bottom">



                            <i class="fa-solid fa-location-dot"></i>



                            <p>



                                <span>Address : </span>



                            <p><b>Madanapalle Institute of Technology & Science</b><br>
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

                                    <p><a href="https://outlook.office.com/mail/" target="_blank">grc@mits.ac.in</a></p>

                                    </p>

                                    <!-- <p>

                                            <span>E Mail : </span>

                                        <p>{{$grc->email}}</p>

                                        </p> -->

                                </li>

                            </ul>

                    </div>
                    <!-- 
                        <div class="boxr">

                            <h3>{{$grc->nametwo}}</h3>

                            <h4>{{$grc->designationtwo}}</h4>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-location-dot"></i>

                                <p>


                                    <span>Address : </span>



                                <p>Madanapalle Institute of Technology &amp; Science<br />

                                    Post Box No: 14, Kadiri Road,<br />

                                    Angallu Madanapalle-517325,<br />

                                    Andhra Pradesh, India</p>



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

                                        <p>{{$grc->emailtwo}}</p>

                                    </li>

                                </ul>

                        </div> -->

                </div>

            </div>

        </div>

    </div>



@endsection