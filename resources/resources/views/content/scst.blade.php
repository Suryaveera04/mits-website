@extends('layouts.app')

@section('content')

    <!-- HTML Content Add-->



    <div class="inner-banner">

        <img src="{{ $scst->banner_image ? asset('public/uploads/' . $scst->banner_image) : '' }}" alt="">

        <h1>{{$scst->banner_heading}}</h1>

    </div>

    <div class="cell-section">

        <div class="container">

            <div class="dce-flex">

                <div class="left">

                    <div class="heading">{!! $scst->lb_titleOne !!}</div>

                    <div class="text">

                        {!! $scst->lb_contentOne !!}

                    </div>

                    <div class="flex vismis text-center mb-4">

                        <div class="vision">

                            <div class="icon">

                                <img src="{{ $scst->card_image_one ? asset('public/uploads/' . $scst->card_image_one) : '' }}"
                                    alt="">

                            </div>

                            <h2> {!! $scst->card_heading_one !!}</h2>

                            <p>

                                {!! $scst->card_content_one !!}

                            </p>

                        </div>

                        <div class="mission">

                            <div class="icon">

                                <img src="{{ $scst->card_image_two ? asset('public/uploads/' . $scst->card_image_two) : '' }}"
                                    alt="">

                            </div>

                            <h2> {!! $scst->card_heading_two !!}</h2>

                            <p>

                                {!! $scst->card_content_two !!}

                            </p>
                        </div>

                    </div>

                    <div class="subheading">{!! $scst->lb_titleTwo !!}</div>

                    <div class="text">

                        {!! $scst->lb_contentTwo !!}

                    </div>

                    <div class="">

                        <div class="subheading">{!! $scst->lb_titleThree !!}</div>

                        <div class="text">

                            {!! $scst->lb_contentThree !!}

                        </div>

                    </div>

                    <div class="">

                        <div class="subheading">{!! $scst->lb_titleFour !!}</div>

                        <div class="text">

                            {!! $scst->lb_contentFour !!}

                        </div>

                    </div>

                    <div class="">

                        <div class="subheading">{!! $scst->lb_titleFive !!}</div>

                        <div class="text">

                            {!! $scst->lb_contentFive !!}

                        </div>

                    </div>

                    <div class="">

                        <div class="subheading">{!! $scst->lb_titleSix !!}</div>

                        <div class="text">

                            {!! $scst->lb_contentSix !!}

                        </div>

                    </div>

                    <div class="">

                        <div class="subheading">{!! $scst->lb_titleSeven !!}</div>

                        <div class="faculty-table">

                            {!! $scst->lb_contentSeven !!}

                        </div>

                    </div>

                    <div class="">

                        <div class="subheading">{!! $scst->lb_titleEight !!}</div>

                        <div class="text">

                            {!! $scst->lb_contentEight !!}

                        </div>

                    </div>

                    <div class="">

                        <div class="subheading">{!! $scst->lb_titleNine !!}</div>

                        <div class="text">

                            {!! $scst->lb_contentNine !!}

                        </div>

                    </div>

                    <!--<div class="objective">-->

                    <!--    <div class="subheading">Drop Box</div>-->

                    <!--    <div class="text">A Drop Box is available in SC/ST Cell, any student/employee belonging to SC/ST may drop his/her complaint if any.</div>-->

                    <!--</div>-->

                    <!--<div class="common-table">-->

                    <!--    <table>-->

                    <!--        <tr>-->

                    <!--          <th>Sl.No.</th>-->

                    <!--          <th>Name of the Committee Member</th>-->

                    <!--          <th>Designation</th>-->

                    <!--          <th>Role in SC/ST standing committee</th>-->

                    <!--        </tr>-->

                    <!--        <tr>-->

                    <!--          <td>1</td>-->

                    <!--          <td>Dr. C. Yuvaraj</td>-->

                    <!--          <td>Principal</td>-->

                    <!--          <td>Chairman</td>-->

                    <!--        </tr>-->

                    <!--        <tr>-->

                    <!--          <td>2</td>-->

                    <!--          <td>Dr. K. Chandramohan</td>-->

                    <!--          <td>Assistant Professor &amp;<br />I B. Tech Coordinator</td>-->

                    <!--          <td>Liaison Officer</td>-->

                    <!--        </tr>-->

                    <!--        <tr>-->

                    <!--          <td>3</td>-->

                    <!--          <td>Dr. M. Chakkarapani</td>-->

                    <!--          <td>Associate Professor - Dept. of EEE</td>-->

                    <!--          <td>Member</td>-->

                    <!--        </tr>-->

                    <!--    </table>-->

                    <!--</div>-->

                </div>

                <div class="dce-right">

                    <h2 class="bg-red">Contact</h2>

                    <div class="boxr">

                        <h3>
                            <font color="#990000">Mrs. Vidhyashree B</font>
                        </h3>

                        <h4>Assistant Professor & Coordinator – SC/ST Cell</h4>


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



                                <p><span>Phone : </span>
                                <p>+91-8571-280255; 280706 </p>
                                </p>



                            <li class="d-flex flex-start">

                                <i class="fa-solid fa-envelope"></i>

                                <p><span>Email : </span>
                                <p>scstcell@mits.ac.in </p>
                                </p>









                                </p>



                            </li>



                            <!-- <ul>

                                           <li class="d-flex flex-start border-bottom">

                                                <i class="fa-solid fa-location-dot"></i>

                                                <p>

                                                    <span>Address : </span>

                                                    Madanapalle Institute of Technology & Science,

                    Post Box No: 14, Kadiri Road,

                    Angallu, Madanapalle-517325,

                    Andhra Pradesh, India. -->

                            </p>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection