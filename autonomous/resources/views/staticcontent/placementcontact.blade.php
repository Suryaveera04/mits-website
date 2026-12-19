@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <html>

    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style>
            * {
                box-sizing: border-box;
            }

            /* Create two equal columns that floats next to each other */
            .column {
                float: left;
                width: 50%;
                padding: 10px;
                height: 1000px;
                /* Should be removed. Only for demonstration */
            }

            /* Clear floats after the columns */
            .row:after {
                content: "";
                display: table;
                clear: both;
            }
        </style>
        <style>
            .accordian-detail {
                background: #fff;
            }

            .common-accordian li .title:after {
                top: 0;
            }
        </style>
    </head>


    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Placement Contact</h1>
    </div>
    <div class="placement-contact mt-4 pb-5">
        <div class="container">
            <div class="ex-center">
                <div class="submenu border-bottom pb-3 mb-4 pt-0">
                    <ul class="d-flex flex-start" id="library-tabs1">

                        <li>
                            <a href="{{url('placement')}}">Training & Placement Cell</a>
                        </li>
                        <li>
                            <a href="{{url('procedure')}}" data-tab="tab-3">Procedure</a>
                        </li>
                        <li>
                            <a href="{{url('trainingcalender')}}" data-tab="tab-4">Training Calender</a>
                        </li>
                        <li>
                            <a href="{{url('interview-preparation')}}" data-tab="tab-5">Interview Preparation</a>
                        </li>
                        <li>

                            <a href="#" data-tab="tab-6">Placement Statistics</a>
                            @php
                                $placementData = App\Models\Placementstat::where('status', 1)->orderBy('id', 'desc')->get();
                            @endphp

                            <ul class="dropdown-submenu">
                                @foreach($placementData as $data)
                                    <li><a href="placement/{{$data->id}}">{{$data->heading}}</a></li>
                                @endforeach

                            </ul>
                        </li>
                        <li>
                            <a href="{{url('online-practice-links')}}" data-tab="tab-7">Online Practice Links</a>
                        </li>
                        <li>
                            <a href="{{url('recruiters')}}" data-tab="tab-8">Our Recruiters</a>
                        </li>
                        <li>
                            <a href="{{url('place-contact')}}" data-tab="tab-9" class="active">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>

            <body>


                <div class="row">
                    <div class="column" style="background-color:#FFFF;">
                        <h3 style="color:#555555;">Placement Team</h3><br>
                        <!-- <h6 style="color:#990000;"><b>Mr. D. Venugopal Chowdary</b></h6>
                                                                <p>Head – Training & Placements<br>
                                                                    placements@mits.ac.in</p> -->

                        <!-- <h6 style="color:#990000;"><b>Dr. B. S. Praveen Kumar</b></h6>
                                                                                                                                <p>Senior Training & Placement Officer <br>
                                                                                                                                    seniortpo@mits.ac.in</p> -->
                        <h6 style="color:#990000;"><b>Dr. S. V. S. Ganga Devi</b></h6>
                        <p>Associate Director (I/c) – Placements<br>
                            <!-- <h6 style="color:#990000;"><b>Dr. S. Rajasekaran</b></h6>
                                        <p>Associate Director (I/c) – Placements<br> -->
                            <!-- <h6 style="color:#990000;"><b>Mrs. Mythili N</b></h6>
                            <p>Sr. Placement Officer<br>
                                spo@mits.ac.in</p> -->
                        <h6 style="color:#990000;"><b>Mr. J. T. Drupad Varma</b></h6>
                        <p>Placement Officer<br>drupadjt@mits.ac.in</p>

                        <h6 style="color:#990000;"><b>Mr. S. Naveen Kumar</b></h6>
                        <p>Placement Officer<br>naveenkumars@mits.ac.in
                        </p>
                        <!-- <h6 style="color:#990000;"><b>Mr. Geedi Mahendra Jaya Chandra</b></h6>
                                                            <p>Placement Officer<br>jayachandram@mits.ac.in</p> -->
                        <h6 style="color:#990000;"><b>Mr. D. V. Sameer Kumar</b></h6>
                        <p>Placement Officer<br>sameerkumardv@mits.ac.in</p>

                        <h6 style="color:#990000;"><b>Mr. G. Naresh</b></h6>
                        <p>Administrative Assistant</p>

                    </div>
                    <div class="column" style="background-color:#FFFF;">
                        <h3 style="color:#555555;">Training Team</h3><br>

                        <!-- <h6 style="color:#990000;"><b>Dr. V. Jayarprakasan </b></h6>
                                                    <p>Associate Dean-Training & Skill Development</p> -->

                        <h6 style="color:#990000;"><b>Dr. V. Chandra Sekhar </b></h6>
                        <p>Professor of Practice & Technical Training - Head<br>
                            chandrasekharvo@mits.ac.in</p>
                        <h6 style="color:#990000;"><b>Dr. K. Dasthagiri Basha </b></h6>
                        <p>Quantitative / Reasoning Aptitude Trainer</p>

                        <h6 style="color:#990000;"><b>Mr. Darshan. B.V </b></h6>
                        <p>Quantitative / Reasoning Aptitude Trainer</p>

                        <h6 style="color:#990000;"><b>Mr. A. Naveen Chandra </b></h6>
                        <p>Aptitude Trainer</p>

                        <!-- <h6 style="color:#990000;"><b>Mr. Divjyot Singh Puri </b></h6>
                                                                                                                <p>Aptitude Trainer</p> -->

                        <h6 style="color:#990000;"><b>Mr. Chollangi Venkata Ramu </b></h6>
                        <p>Aptitude Trainer</p>
                        <h6 style="color:#990000;"><b>Mr. Shaik Tipu Rahaman </b></h6>
                        <p>Aptitude Trainer</p>

                        <h6 style="color:#990000;"><b>Dr. Rajesh Thulasidass</b></h6>
                        <p>Verbal Trainer</p>

                        <h6 style="color:#990000;"><b>Mr. Rama Mohan T</b></h6>
                        <p>Verbal Trainer</p>


                        <h6 style="color:#990000;"><b>Mr. Anandakumar. V </b></h6>
                        <p>Verbal & Soft Skills Trainer</p>

                        <!-- <h6 style="color:#990000;"><b>Dr. S. V. Rasajna</b></h6>
                                                <p>Soft Skills Trainer</p> -->

                        <!-- <h6 style="color:#990000;"><b>Dr. Anusha Bharath</b></h6>
                                                <p>Soft Skills Trainer</p> -->

                        <!-- <h6 style="color:#990000;"><b>Mrs. Sireesha. P </b></h6>
                                                        <p>Soft Skills Trainer</p> -->

                        <!-- <h6 style="color:#990000;"><b>Mr. Naveen. B.S. </b></h6>
                                                                                                                                        <p>Soft Skills Trainer</p> -->

                        <!-- <h6 style="color:#990000;"><b>Ms. Neha Gupta</b></h6>
                                                                                                                                    <p>German Trainer</p> -->




                        <!-- <h6 style="color:#990000;"><b>Mr. Daniel J </b></h6>
                                                                                                                                                                        <p>Verbal & Soft Skills Trainer</p> -->






                        <!-- <div class="accordiaon-section pt-0 ">
                                                                                                                                                                <div class="common-accordian ">
                                                                                                                                                                    <ul class="accordian ">
                                                                                                                                                                        <li>
                                                                                                                                                                                <div class="title active">Placement Team</div>
                                                                                                                                                                                <div class="accordian-detail" style="display:block;">
                                                                                                                                                                                    <div class="swc-contact">
                                                                                                                                                                                        <h5>Mr. D. Venugopal Chowdary</h5>
                                                                                                                                                                                        <p>Head – Training & Placements<br>
                                                                                                                                                                                        placements@mits.ac.in</p>
                                                                                                                                                                                        <h5>Mr. SGH. Gowda</h5>
                                                                                                                                                                                        <p>Sr. Manager (Corporate Relations)<br>
                                                                                                                                                                                        smcr@mits.ac.in</p>
                                                                                                                                                                                        <h5>Mr. J. T. Drupad</h5>
                                                                                                                                                                                        <p>Placement Officer<br>
                                                                                                                                                                                        drupadjt@mits.ac.in</p>
                                                                                                                                                                                        <h5>Dr. Kamlesh Kumar</h5>
                                                                                                                                                                                        <p>Placement Officer<br>
                                                                                                                                                                                        placements@mits.ac.in</p>
                                                                                                                                                                                        <h5>Mr. V. Karthikeyan</h5>
                                                                                                                                                                                        <p>Placement Officer<br>
                                                                                                                                                                                        karthikeyanv@mits.ac.in</p>
                                                                                                                                                                                       <h5>Dr. Suman Yadav</h5>
                                                                                                                                                                                        <p>Placement Officer<br>
                                                                                                                                                                                        sumanyadav@mits.ac.in</p>
                                                                                                                                                                                        <h5>Mr. G. Venkatamuni</h5>
                                                                                                                                                                                        <p>Administrative Assistant</p>
                                                                                                                                                                                        <h5>Mr. G. Naresh</h5>
                                                                                                                                                                                        <p>Administrative Assistant</p>
                                                                                                                                                                                        <h5>Mr. D. M. Abhinay Kanth</h5>
                                                                                                                                                                                        <p>Administrative Assistant</p>
                                                                                                                                                                            </div>
                                                                                                                                                                                </div>
                                                                                                                                                                        </li>
                                                                                                                                                                        <li>
                                                                                                                                                                            <div class="title active">Training Team</div>
                                                                                                                                                                                <div class="accordian-detail" style="display:block;">
                                                                                                                                                                                    <div class="swc-contact">
                                                                                                                                                                                        <h5>Mrs. A. Komala</h5> <p>Chief Coordinator - Training</p>
                                                                                                                                                                                        <h5>Dr. K. Dasthagiri Basha </h5> <p>Quantitative / Reasoning Aptitude Trainer</p>
                                                                                                                                                                                        <h5>Mr. Rama Krishna Mitra </h5> <p>Quantitative / Reasoning Aptitude Trainer</p>
                                                                                                                                                                                        <h5>Mr. M. Sivakumar </h5> <p>Technical Trainer</p>
                                                                                                                                                                                        <h5>Dr. N. Karthikeyan </h5> <p>Technical Trainer</p>
                                                                                                                                                                                        <h5>Mr. Anandakumar. V </h5> <p>Verbal & Soft Skills Trainer</p>

                                                                                                                                                                                    </div>
                                                                                                                                                                                </div>
                                                                                                                                                                        </li>
                                                                                                                                                                    </ul>
                                                                                                                                                                </div>
                                                                                                                                                            </div> -->
                    </div>
                </div>
        </div>
    </div>
    </div>
    </body>

    </html>
@endsection