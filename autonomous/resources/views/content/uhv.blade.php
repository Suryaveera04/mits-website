@extends('layouts.app')

@section('content')

    <!-- HTML Content Add-->

    <div class="inner-banner">

        <img src="{{ $uhv->banner_image ? asset('public/uploads/' . $uhv->banner_image) : '' }}" alt="">

        <h1>{{$uhv->banner_heading}}</h1>

    </div>

    <div class="cell-section">

        <div class="container">

            <div class="dce-flex">

                <div class="left">

                    <div class="heading">{{$uhv->title}}</div>

                    {!! $uhv->content !!}

                    <div class="publication-list">

                        <ul>
                            <li><a href="https://mits.ac.in/assets/pdf/assoc/UHV Cell Policy document ver01_25-26.pdf"
                                    target="_blank">
                                    <h4>UHV Cell Policy document 2025-26
                                </a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/assoc/SIP%202024-25.pdf" target="_blank">
                                    <h4>Student Induction Program (SIP) 2024-25
                                </a></li>
                            <li><a href="https://mits.ac.in/public/uploads/uhv/UHV-SIP-2023-24.pdf" target="_blank">
                                    <h4>Student Induction Program (SIP) 2023-24
                                </a></li>

                            <li><a href="https://mits.ac.in/public/uploads/uhv/UHV-SIP-2022-23.pdf" target="_blank">
                                    <h4>Student Induction Program (SIP) 2022-23
                                </a></li>
                            <li><a href="https://mits.ac.in/public/uploads/uhv/office Order- UHV Cells Appointment-2025.pdf"
                                    target="_blank">
                                    <h4>Office Order 4 - Universal Human Values Cell - 05.11.2025
                                </a></li>
                            <li><a href="https://mits.ac.in/public/uploads/uhv/Universal Human Values Cell 18.04.2024.pdf"
                                    target="_blank">
                                    <h4>Office Order 3 - Universal Human Values Cell - 16.04.2024
                                </a></li>

                            <li><a href="{{ $uhv->pdfFileone ? asset('public/uploads/' . $uhv->pdfFileone) : '' }}"
                                    target="_blank">{{$uhv->pdftitleone}}</a></li>

                            <li><a href="{{ $uhv->pdfFiletwo ? asset('public/uploads/' . $uhv->pdfFiletwo) : '' }}"
                                    target="_blank">{{$uhv->pdftitletwo}}</a></li>

                            <li><a href="{{ $uhv->pdfFilethree ? asset('public/uploads/' . $uhv->pdfFilethree) : '' }}"
                                    target="_blank">{{$uhv->pdftitlethree}}</a></li>

                            <li><a href="{{ $uhv->pdfFilefour ? asset('public/uploads/' . $uhv->pdfFilefour) : '' }}"
                                    target="_blank">{{$uhv->pdftitlefour}}</a></li>



                        </ul>

                    </div>



                    <div class="common-table py-3">

                        <div class="subheading py-3">{{$uhv->titletwo}}</div>

                        {!! $uhv->contenttwo  !!}

                    </div>

                </div>

                <div class="dce-right">

                    <h2 class="bg-red">Contact</h2>

                    <div class="boxr">

                        <h3>
                            <font color="#990000">{{$uhv->name}}</font>
                        </h3>

                        <h4>{{$uhv->designation}}</h4>

                        <ul>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-location-dot"></i>

                                <p>

                                    <span>Address : </span>

                                    {!! $uhv->address !!}

                                </p>

                            </li>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-phone"></i>

                                <p>

                                    <span>Phone : </span>

                                    {{$uhv->phone}}

                                </p>

                            </li>

                            <li class="d-flex flex-start">

                                <i class="fa-solid fa-envelope"></i>

                                <p>

                                    <span>E Mail : jagadeeshbabub@mits.ac.in</span>



                                </p>

                                <!-- <p>

                                                            <span>E Mail : </span>

                                                            {{$uhv->email}}

                                                        </p> -->

                            </li>





                        </ul>

                    </div>

                    <div class="boxr">

                        <h3>
                            <font color="#990000">Dr. K. Chandra Mohan</font>
                        </h3>

                        <h4>Co-coordinator of UHV Cell</h4>

                        <ul>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-location-dot"></i>

                                <p>

                                    <span>Address : </span>

                                <p>Madanapalle Institute of Technology &amp; Science<br />
                                    Deemed to be University<br />
                                    Madanapalle-Kadiri Road<br />
                                    kurabalakota Mandal, Madanapalle-517325<br />
                                    Andhra Pradesh, India</p>

                                </p>

                            </li>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-phone"></i>

                                <p>

                                    <span>Phone : </span>

                                    +91-9100973269; 8571-280255, 280706

                                </p>

                            </li>

                            <li class="d-flex flex-start">

                                <i class="fa-solid fa-envelope"></i>

                                <p>

                                    <span>E Mail : drkchandramohan@mits.ac.in</span>



                                </p>

                            </li>





                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>



@endsection