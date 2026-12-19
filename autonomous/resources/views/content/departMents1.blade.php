@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="{{ $department['0']->banner_image ? asset('public/uploads/' . $department['0']->banner_image) : '' }}"
            alt="">
        <!-- <h1>{{$department['0']->mainTitle}}</h1> -->
    </div>
    <div class="dcm">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li>
                        <a href="#tab-1" data-tab="tab-1" class="active">About</a>
                    </li>

                    @if(count($departmentUgContent) > 0)

                        <li>
                            <a href="#tab-2" data-tab="tab-2">Under Graduate</a>
                        </li>
                    @else

                        <li>
                            <a href="#tab-18" data-tab="tab-18">Post Graduation</a>
                        </li>
                    @endif

                    <!-- Works both UG and PG -->
                    <!-- @if(count($departmentUgContent) > 0)
        <li>
            <a href="#tab-2" data-tab="tab-2">Under Graduate</a>
        </li>
    @endif

    @if(count($departmentPgContent) > 0)
        <li>
            <a href="#tab-18" data-tab="tab-18">Post Graduate</a>
        </li>
    @endif -->
                    <li>
                        <a href="#tab-3" data-tab="tab-3">Faculty</a>
                    </li>

                    @if($department['0']->labPDF != null)
                        <li>
                            <a href="#tab-7" data-tab="tab-7">Labs</a>

                        </li>
                    @endif
                    <!--<li>-->
                    <!--    <a href="#tab-5" data-tab="tab-5">Events </a>-->
                    <!--</li>-->

                    <li>
                        <a href="#tab-14" data-tab="tab-14"> Events</a>
                    </li>
                    <li>
                        <a href="#tab-8" data-tab="tab-8">Achievements</a>
                    </li>


                    @if(count($publication) > 0)
                        <li>
                            <a href="#tab-9" data-tab="tab-9">Publications</a>
                        </li>
                    @endif
                    <!-- <li>
                                                                                                            <a href="#tab-10" data-tab="tab-10">Survey</a>
                                                                                                        </li> -->
                    <!-- <li>
                                                                                                            <a href="#tab-11" data-tab="tab-11">Mentor & Mentee</a>
                                                                                                        </li> -->
                    <!--<li>-->
                    <!--    <a href="#tab-12" data-tab="tab-12">Remedial Class</a>-->
                    <!--</li>-->
                    @foreach($newtab as $data)
                        @if($data->link)
                            <li>
                                <a href="{{$data->link}}" data-tab="tab-1" target="_blank">{{$data->title}}</a>
                            </li>
                        @else
                            <li>
                                <a href="#tab{{$data->id}}" data-tab="tab{{$data->id}}">{{$data->title}}</a>
                            </li>
                        @endif
                    @endforeach
                    @if($department['0']->downloadcontent != null)
                        <li>
                            <a href="#tab-13" data-tab="tab-13">Downloads</a>
                        </li>
                    @endif

                    @if(count($placement) > 0)
                        <li>
                            <a href="#tab-15" data-tab="tab-15"> Placements</a>
                        </li>
                    @endif
                    @if(count($research) > 0)
                        <li>
                            <a href="#tab-16" data-tab="tab-16"> Research</a>
                        </li>
                    @endif
                    @if(count($facilities) > 0)
                        <li>
                            <a href="#tab-17" data-tab="tab-17"> Facilities</a>
                        </li>
                    @endif
                    @if(count($obe) > 0)
                        <li>
                            <a href="#tab-19" data-tab="tab-19"> OBE</a>
                        </li>
                    @endif

                </ul>
            </div>
        </div>
    </div>
    <!--dep> abouts tab start-->
    <!--<div class="e-notic-section cse-section tabs-content active" id="tab-1">-->
    <!--    <div class="container">-->
    <!--        <div class="dce-flex">-->
    <!--            <div class="left">-->
    <!--                <div class="heading">About <span>Us</span> </div>-->
    <!--                <div class="text">{!! $department['0']->abtContent !!} </div>-->
    <!--                <div class="flex vismis text-center mt-4">-->
    <!--                    <div class="vision">-->
    <!--                        <div class="icon">-->
    <!--                            <img src="{{ $department['0']->box_icon_one ? asset('public/uploads/'.$department['0']->box_icon_one) : '' }}" alt="">-->
    <!--                        </div>-->
    <!--                        <h2>{!! $department['0']->box_title_one !!}</h2>-->
    <!--                        <p>{!! $department['0']->box_content_one !!}</p>-->
    <!--                    </div>-->
    <!--                    <div class="mission">-->
    <!--                        <div class="icon">-->
    <!--                        <img src="{{ $department['0']->box_icon_two ? asset('public/uploads/'.$department['0']->box_icon_two) : '' }}" alt="">-->
    <!--                        </div>-->
    <!--                        <h2>{!! $department['0']->box_title_two !!}</h2>-->
    <!--                        <p>{!! $department['0']->box_content_two !!}</p>-->
    <!--                    </div>-->
    <!--                </div>   -->
    <!--            </div>                   -->
    <!--            <div class="dce-right">    -->
    <!--             <h2 class="bg-red">E-Notice Board</h2>-->
    <!--                <div class="e-notic-bord">-->
    <!--                    @foreach($enoticeboard as $data)-->
    <!--                    <div class="boxr">-->
    <!--                        <h3>{{$data->entcNoticeTitle}}</h3>-->
    <!--                        <p class="text">{!! $data->entcContent !!}</p>                      -->
    <!--                    </div>-->
    <!--                    @endforeach-->
    <!--                </div>-->
    <!--                <h2 class="bg-red">Courses <a href="">View All Courses</a></h2>-->
    <!--                <div class="boxr">-->
    <!--                    <div class="border-bottom bx">-->
    <!--                        <h3>{{$department['0']->crsViewAllCoursesLink}}</h3>-->
    <!--                        @foreach($course as $data)-->
    <!--                        <p class="text">{{$data->heading}}</p> -->
    <!--                        @endforeach -->
    <!--                        <a href="">Click here for PEOs &amp; PSOs <i class="fa-solid fa-arrow-right-long"></i></a>-->
    <!--                    </div>                                            -->
    <!--                </div>-->
    <!--                <h2 class="bg-red">Contact Us</h2>-->
    <!--                <div class="boxr">-->
    <!--                    <h3>{{$department['0']->cntusheading}}</h3>-->
    <!--                    <h4>{{$department['0']->cntusdesign}}</h4>                      -->
    <!--                    <ul>-->
    <!--                        <li class="d-flex flex-start border-bottom">-->
    <!--                            <i class="fa-solid fa-location-dot"></i>-->
    <!--                            <p>-->
    <!--                                <span>Address : </span>-->
    <!--                                {{$department['0']->cntusAddress}}-->
    <!--                            </p>-->
    <!--                        </li>-->
    <!--                        <li class="d-flex flex-start border-bottom">-->
    <!--                            <i class="fa-solid fa-phone"></i>-->
    <!--                            <p>-->
    <!--                                <span>Phone :  </span>-->
    <!--                                {{$department['0']->cntusPhone}}-->
    <!--                            </p>-->
    <!--                        </li>-->
    <!--                        <li class="d-flex flex-start">-->
    <!--                            <i class="fa-solid fa-envelope"></i>-->
    <!--                            <p>-->
    <!--                                <span>E Mail :   </span>-->
    <!--                                {{$department['0']->cntusEmail}}-->
    <!--                            </p>-->
    <!--                        </li>-->
    <!--                    </ul>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="e-notic-section cse-section tabs-content active pt-2" id="tab-1">
        <div class="container">
            <div class="dce-flex">
                <div class="left">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-tabs">
                            <li><a data-tab="sub-tab-1" href="#sub-tab-1" class="active">Department</a></li>
                            @foreach($departmentAboutContent as $data)

                                <li><a data-tab="sub-tab-2{{$data->id}}" href="#sub-tab-2{{$data->id}}">{{$data->title}} </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="sub-tab-content pt-3 active" id="sub-tab-1">
                        <div class="heading">About <span>Us</span> </div>
                        <div class="text">{!! $department['0']->abtContent !!} </div>
                        <div class="flex vismis text-center mt-4">
                            <div class="vision">
                                <div class="icon">
                                    <img src="{{ $department['0']->box_icon_one ? asset('public/uploads/' . $department['0']->box_icon_one) : '' }}"
                                        alt="">
                                </div>
                                <h2>{!! $department['0']->box_title_one !!}</h2>
                                <p>{!! $department['0']->box_content_one !!}</p>
                            </div>
                            <div class="mission">
                                <div class="icon">
                                    <img src="{{ $department['0']->box_icon_two ? asset('public/uploads/' . $department['0']->box_icon_two) : '' }}"
                                        alt="">
                                </div>
                                <h2>{!! $department['0']->box_title_two !!}</h2>
                                <p>{!! $department['0']->box_content_two !!}</p>
                            </div>
                        </div>
                        <div class="heading mt-4">{{$department['0']->crrTitle}} </div>
                        <div class="text">{!! $department['0']->crrContent !!} </div>
                    </div>
                    <!--dep> abouts start end-->
                    @foreach($aboutPdf as $data)

                        @foreach($departmentAboutContent as $data)
                            <div class="sub-tab-content" id="sub-tab-2{{$data->id}}">
                                <div class="research-box ">
                                    {!! $data->content !!}
                                </div>
                                <div class="publication-list">
                                    <ul class="courses-tab">
                                        @php
                                            $sortedPdf = $aboutPdf->sortByDesc('created_at'); // sort by most recent first
                                        @endphp
                                        @foreach($sortedPdf as $key)
                                            @if($key->category_id == $data->id)
                                                <li>
                                                    <a href="{{ $key->pdfFile ? asset('public/uploads/' . $key->pdfFile) : '' }}"
                                                        data-tab="tab-4" target="_blank">{{$key->title}}<i
                                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                                <!-- <div class="publication-list">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <ul class="courses-tab">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @foreach($aboutPdf as $key)
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @if($key->category_id == $data->id)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="{{ $key->pdfFile ? asset('public/uploads/'.$key->pdfFile) : '' }}" data-tab="tab-4"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">{{$key->title}}<i class="fa-solid fa-arrow-right-long  "></i></a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @endif
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        @endforeach
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </ul>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->
                            </div>
                        @endforeach
                    @endforeach
                </div>

                <div class="dce-right">
                    <h2 class="bg-red">E-Notice Board</h2>
                    <div class="boxr news-event-slide owl-carousel ">
                        @foreach($enoticeboard as $data)
                            <div class="item">
                                <h3>{{$data->entcNoticeTitle}}</h3>
                                <p class="text">{!! $data->entcContent !!}</p>
                            </div>
                        @endforeach
                    </div>

                    <h2 class="bg-red">Courses <a href="">View All Courses</a></h2>
                    <div class="boxr">
                        @foreach($tabcourse as $data)

                            <div class="border-bottom bx">


                                <h3>{{$data->heading}}</h3>
                                <p class="text">{{$data->subheading}}</p>
                                <div class="course-pdf">
                                    @foreach($tabcoursePdf as $pdf)

                                        <a href="{{ $pdf->pdfFile ? asset('public/uploads/' . $pdf->pdfFile) : '' }}">{{$pdf->title}}<i
                                                class="fa-solid fa-arrow-right-long"></i></a>

                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <h2 class="bg-red">Contact Us</h2>
                    <div class="boxr">
                        <h3>{{$department['0']->cntusheading}}</h3>
                        <h4>{{$department['0']->cntusdesign}}</h4>
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    {!! $department['0']->cntusAddress !!}
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone : </span>
                                    {{$department['0']->cntusPhone}}
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    {{$department['0']->cntusEmail}}
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>




        </div>
    </div>

    <!--dep> abouts tab end-->
    <div class="cse-section tabs-content" id="tab-2">
        <div class="container">
            <div class="heading">Under <span>Graduate</span> </div>
            <div class="rearch-flex mt-4">
                <div class="left">
                    <ul class="courses-tab">
                        @foreach($departmentUgContent as $data)
                            <li><a href="#ug-tab{{$data->id}}" data-tab="ug-tab{{$data->id}}">{{$data->title}} <i
                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                        @endforeach
                    </ul>
                </div>
                @foreach($departmentUgContent as $data)
                    <div class="right course-tabs-content" id="ug-tab{{$data->id}}">
                        <div class="research-box ">
                            {!! $data->content !!}
                        </div>
                        <!-- minar start -->
                        @foreach($ugPdf as $key)
                            @if($key->category_id == $data->id)
                                <!--<div class="heading">Minor Degree programs of Mechanical Engineering </div>-->
                                <div class="subheading mt-5">{{$key->title}} </div>
                                <iframe src="{{ $key->filepath ? asset('public/uploads/' . $key->filepath) : '' }}" height="700"
                                    width="700">{{$key->title}}</iframe>
                            @endif
                        @endforeach
                        <!-- minar end -->
                    </div>
                @endforeach
            </div>
        </div>
    </div>



    <div class="cse-section tabs-content" id="tab-18">
        <div class="container">
            <div class="heading">Post <span>Graduate</span> </div>
            <div class="rearch-flex mt-4">
                <div class="left">
                    <ul class="courses-tab">
                        @foreach($departmentPgContent as $data)
                            <li><a href="#ug-tab{{$data->id}}" data-tab="ug-tab{{$data->id}}">{{$data->title}} <i
                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                        @endforeach
                    </ul>
                </div>
                @foreach($departmentPgContent as $data)
                    <div class="right course-tabs-content" id="ug-tab{{$data->id}}">
                        <div class="research-box ">
                            {!! $data->content !!}
                        </div>
                        <!-- minar start -->
                        @foreach($pgPdf as $key)
                            @if($key->category_id == $data->id)
                                <!--<div class="heading">Minor Degree programs of Mechanical Engineering </div>-->
                                <div class="subheading mt-5">{{$key->title}} </div>
                                <iframe src="{{ $key->filepath ? asset('public/uploads/' . $key->filepath) : '' }}" height="700"
                                    width="700">{{$key->title}}</iframe>
                            @endif
                        @endforeach
                        <!-- minar end -->
                    </div>
                @endforeach
            </div>
        </div>
    </div>







    <div class="cse-section tabs-content faculty-sec department-faculty" id="tab-3">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-start fac-dec">
                <div class="heading">Faculty</div>

            </div>
            <!-- <p><a href="#" target="_blank">List of Faculty</a></p> -->

            <!--@foreach($subdepartment1 as $data1)-->

            <!--   @if($data1->title)-->

            <!--     <div class="fac-content-dec pt-0 pb-2">-->


            <!--       <div class="subheading mb-3">-->

            <!--           {{$data1->title}}-->

            <!--       </div>-->

            <!--            <ul class="d-flex flex-wrap justify-content-start">-->
            <!--                 @foreach($faculty as $data)-->
            <!--                  @if($data->subdepartment == $data1->title)-->
            <!--              <li>-->
            <!--                    <div class="place-icon">-->
            <!--                        <img src="{{$data->image ? asset('public/uploads/'.$data->image) : '' }}" alt="">-->
            <!--                    </div>-->
            <!--                    <div class="fac-dec">-->
            <!--                        <h3>{{$data->heading}}</h3>-->
            <!--                        <p>{{$data->designation}}</p>-->
            <!--                        <a href="{{url('facultyprofile/'.$data->id)}}" target="_blank">View Profile</a>-->
            <!--                    </div>-->
            <!--                </li>-->
            <!--                @endif-->
            <!--                @endforeach-->

            <!--           </ul>-->
            <!--       </div>-->
            <!--       @endif-->
            <!--       @endforeach-->


            <div class="fac-content-dec">

                <ul class="d-flex flex-wrap justify-content-start">
                    @foreach($faculty as $data)
                        @if($data->subdepartment == null)
                            <li>
                                <div class="place-icon">
                                    <img src="{{$data->image ? asset('public/uploads/' . $data->image) : '' }}" alt="">
                                </div>
                                <div class="fac-dec">
                                    <h3>{{$data->heading}}</h3>
                                    <p> {{$data->designation}} <br>
                                        {{$data->qualification}}<br>
                                        {{$data->hIndex}}
                                    </p>
                                    <a href="{{url('facultyprofile/' . $data->id)}}" target="_blank">View Profile</a>
                                </div>
                            </li>
                        @endif
                    @endforeach

                </ul>
            </div>


        </div>
    </div>

    <!--tab 7 starts here-->

    <div class="cse-section tabs-content" id="tab-7">
        <div class="container">
            <div class="heading mb-4">Lab</div>
            <iframe src="{{ $department['0']->labPDF ? asset('public/uploads/' . $department['0']->labPDF) : '' }}"
                height="700" width="100%">Lab</iframe>
        </div>
    </div>

    <!--end-->

    <div class="cse-section tabs-content" id="tab-5">
        <div class="container">
            <div class="heading">Event</div>
            <div class="d-flex flex-wrap event-update">
                {!! $department['0']->eventcontent !!}
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-8">
        <div class="container">
            <div class="faculty-achievment">

                @if($department['0']->achvFacultyAchiv)
                    <div class="heading">Faculty <span>Achievements</span></div>
                @endif
                <ul>
                    @foreach($facultyachievements as $data)
                        <li>
                            <a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                target="_blank">{{$data->heading}}</a>
                        </li>
                    @endforeach
                </ul>

            </div>
            <div class="faculty-achievment">
                @if($department['0']->achvStudentAchiv)
                    <div class="heading">Student <span>Achievements</span></div>
                @endif
                <ul>
                    @foreach($studentachievement as $data)
                        <li>
                            <a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                target="_blank">{{$data->heading}}</a>
                        </li>
                    @endforeach
                </ul>

            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-9">
        <div class="container">
            <div class="heading">List of Publications</div>
            <div class="publication-list">
                @foreach($publication as $data)
                    <div class="subheading mt-5">{{$data->heading}} </div>

                    {!! $data->content !!}

                @endforeach
                <!--<ul>-->
                <!--    @foreach($publication as $data)-->
                <!--    <li>-->
                <!--        <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}"-->
                <!--            target="_blank">{{$data->heading}}</a>-->
                <!--    </li>-->
                <!--    @endforeach-->
                <!--</ul>-->
            </div>

        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-10">
        <div class="container">
            <div class="heading">Surveys from <span>Stakeholders</span></div>
            <div class="publication-list">
                <ul>
                    @foreach($survey as $data)
                        <li>
                            <a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                target="_blank">{{$data->heading}}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <!-- <div class="cse-section tabs-content" id="tab-11">
                                                                                            <div class="container">
                                                                                                @foreach($menteementor as $data)
                                                                                                <div class="heading">{!! $data->heading !!}</div>
                                                                                                <div class="text">{!! $data->content !!} </div>
                                                                                                @endforeach
                                                                                                <div class="publication-list">
                                                                                                    <ul>
                                                                                                        @foreach($menteementorPdf as $data)
                                                                                                        <li>
                                                                                                            <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}"
                                                                                                                target="_blank">{{$data->heading}}</a>
                                                                                                        </li>
                                                                                                        @endforeach
                                                                                                        <br>
                                                                                                    </ul>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div> -->


    <!--new tab-->
    @foreach($newtab as $data)
        <div class="cse-section tabs-content" id="tab{{$data->id}}">
            <div class="container">
                {!! $data->content !!}
            </div>
        </div>
    @endforeach
    <!--end new tab-->



























    <div class="cse-section tabs-content" id="tab-12">
        <div class="container">
            <div class="heading">Remedial <span>Schedule</span></div>
            <div class="publication-list">
                <div class="subheading">2019-20 Odd Semester</div>
                <ul>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-III-Year-I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CSIT III Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-A-&-B-II-Year I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CSIT A &amp; B II Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CST-II-Year-I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CST II Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-IT-III-Year-I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-IT III Year I Semester 2019-2020</a></li>
                </ul>
            </div>
            <div class="publication-list">
                <div class="subheading">2019-20 Even Semester</div>
                <ul>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-III-Year-II-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CSIT III Year II Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-A-&-B-II-Year-II-Semester-2019-2020"
                            target="_blank">B.Tech-Remedial Classes-CSIT A &amp; B II Year II Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CST-II-Year II-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CST II Year II Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-IT-III-Year-II-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-IT III Year II Semester 2019-2020</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-13">
        <div class="container">
            {!! $department['0']->downloadcontent !!}
        </div>
    </div>

    <!--<div class="e-notic-section cse-section tabs-content pt-2" id="tab-14">-->
    <!--    <div class="container">-->
    <!--        <div class="">-->
    <!--            <div class="">-->
    <!--                <div class="sub-subtabs pt-3 pb-2">-->
    <!--                    <ul class="d-flex flex-start" id="sub-event-tab">-->
    <!--                        <li><a data-tab="event-tab-1" href="#event-tab-1" class="active">Technical Events</a></li>-->
    <!--                        <li><a data-tab="event-tab-2" href="#event-tab-2">GMOCS </a>-->
    <!--                        </li>-->
    <!--                        <li><a data-tab="event-tab-3" href="#event-tab-3">SIH </a>-->
    <!--                        </li>-->
    <!--                        <li><a data-tab="event-tab-4" href="#event-tab-4">Alumni</a>-->
    <!--                        </li>-->
    <!--                        <li><a data-tab="event-tab-5" href="#event-tab-5">Parents</a>-->
    <!--                        </li>-->
    <!--                        <li><a data-tab="event-tab-6" href="#event-tab-6">Student Club</a>-->
    <!--                        </li>-->
    <!--                    </ul>-->
    <!--                </div>-->
    <!--                <div class="event-tab-content pt-3 active" id="event-tab-1">-->
    <!--                    <div class="heading">Technical <span>Events</span> </div>-->
    <!--                    <div class="text">One Week Online International Faculty Development Programme on "Emerging Trends and Research Opportunities in Computer Science" was organized by Department of Computer Science & Engineering from 31st October to 5th November 2022. </div>-->
    <!--                </div>-->
    <!--                <div class="event-tab-content pt-3" id="event-tab-2">-->
    <!--                    <div class="heading">GMOCS </div>-->
    <!--                    <div class="faculty-achievment">-->
    <!--                        <ul>-->
    <!--                            <li><a href="">GMOCS 2015</a></li>-->
    <!--                            <li><a href="">GMOCS 2016</a></li>-->
    <!--                            <li><a href="">GMOCS 2017</a></li>-->
    <!--                            <li><a href="">GMOCS 2018</a></li>-->
    <!--                            <li><a href="">GMOCS 2019</a></li>-->
    <!--                        </ul>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--                <div class="event-tab-content pt-3" id="event-tab-3">-->
    <!--                   <div class="faculty-achievment">-->
    <!--                        <div class="heading">SIH</div>-->
    <!--                        <ul>-->
    <!--                            <li>-->
    <!--                                <a href="">SIH 2019</a>-->
    <!--                            </li>-->

    <!--                        </ul>-->
    <!--                    </div>-->
    <!--                    <div class="gallery-flex">-->
    <!--                    <div class="gallery-item">-->
    <!--                        <a href="https://mits.ac.in/assets/images/CSE_SIH-Photos/1.jpg" data-fancybox="gallery">-->
    <!--                            <img src="https://mits.ac.in/assets/images/CSE_SIH-Photos/1.jpg" alt="">-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                    <div class="gallery-item">-->
    <!--                        <a href="https://mits.ac.in/assets/images/CSE_SIH-Photos/1.jpg" data-fancybox="gallery">-->
    <!--                            <img src="https://mits.ac.in/assets/images/CSE_SIH-Photos/1.jpg" alt="">-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                    <div class="gallery-item">-->
    <!--                        <a href="https://mits.ac.in/assets/images/CSE_SIH-Photos/1.jpg" data-fancybox="gallery">-->
    <!--                            <img src="https://mits.ac.in/assets/images/CSE_SIH-Photos/1.jpg" alt="">-->
    <!--                        </a>-->
    <!--                    </div>-->
    <!--                </div>-->

    <!--                </div>-->
    <!--dep> abouts start end-->
    <!--                <div class="event-tab-content" id="event-tab-4">-->
    <!--                    <div class="heading">ALUMNI</div>    -->
    <!--                    <p>College Alumni Meets are conducted annually not only to provide a platform for the alumni to gather at their alma mater and rekindle their friendhip but also to strengthen their bonding with the institution and enlist their participation in the pursuit of continous improvement at the institution.</p>-->
    <!--                    <div class="ncc-slide owl-carousel owl-theme">-->
    <!--                        <div class="item">-->
    <!--                            <img src="https://mits.ac.in/assets/images/cse/alumnimeet2.png">-->
    <!--                        </div>-->
    <!--                        <div class="item">-->
    <!--                            <img src="https://mits.ac.in/assets/images/cse/alumnimeet2.png">-->
    <!--                        </div>-->
    <!--                    </div>-->

    <!--                </div>-->
    <!--                <div class="event-tab-content" id="event-tab-5">-->
    <!--                    <div class="heading">Parents Meeting</div>    -->
    <!--                    <div class="ncc-slide owl-carousel owl-theme">-->
    <!--                        <div class="item">-->
    <!--                            <img src="https://mits.ac.in/assets/images/cse/alumnimeet2.png">-->
    <!--                        </div>-->
    <!--                        <div class="item">-->
    <!--                            <img src="https://mits.ac.in/assets/images/cse/alumnimeet2.png">-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                    <p>arents meeting is conducted at the Department every semester. At these meetings parents are briefed, by the department faculty and the respective mentors of their wards, about:</p>-->
    <!--                </div>-->
    <!--                <div class="event-tab-content" id="event-tab-6">-->
    <!--                    <div class="heading">Student Club</div>    -->
    <!--                    <div class="ncc-slide owl-carousel owl-theme">-->
    <!--                        <div class="item">-->
    <!--                            <img src="https://mits.ac.in/assets/images/cse/alumnimeet2.png">-->
    <!--                        </div>-->
    <!--                        <div class="item">-->
    <!--                            <img src="https://mits.ac.in/assets/images/cse/alumnimeet2.png">-->
    <!--                        </div>-->
    <!--                    </div>-->
    <!--                    <p>Among the student clubs at MITS, the following are specfically suitable for the students, both from the Mechanical Engineering Department and from the other departments, interested in the craft of mechanical engineering, and accordingly mechanical engineering students and faculty play a major role in these clubs.</p>-->
    <!--                </div>-->


    <!--            </div>-->


    <!--        </div>-->




    <!--    </div>-->
    <!--</div>-->



    <div class="e-notic-section cse-section tabs-content pt-2" id="tab-14">
        <div class="container">
            <div class="">
                <div class="">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-event-tab">
                            @foreach($eventData as $data)
                                <li><a data-tab="event-tabb{{$data->id}}" href="#event-tabb{{$data->id}}"
                                        class="">{{$data->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    @foreach($eventData as $data)

                        <div class="event-tab-content pt-3" id="event-tabb{{$data->id}}">
                            <div class="heading">{{$data->title}} </div>
                            <div class="gallery-flex">
                                @if($data->image)
                                    @foreach($data->image as $img)
                                        <div class="gallery-item">
                                            <a href="{{ $img ? asset('public/uploads/' . $img) : '' }}" data-fancybox="gallery">
                                                <img src="{{ $img ? asset('public/uploads/' . $img) : '' }}" alt="">
                                            </a>
                                        </div>

                                    @endforeach
                                @endif

                            </div>
                            <div class="text">{!! $data->content !!}</div>
                        </div>
                    @endforeach


                    <!--dep> abouts start end-->





                </div>


            </div>




        </div>
    </div>








    <div class="e-notic-section cse-section tabs-content pt-2" id="tab-15">
        <div class="container">
            <div class="">
                <div class="">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-event-tab">
                            @foreach($placement as $data)
                                <li><a data-tab="event-tab-1{{$data->id}}" href="#event-tab-1{{$data->id}}"
                                        class="active">{{$data->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    @foreach($placement as $data)

                        <div class="event-tab-content pt-3 active" id="event-tab-1{{$data->id}}">
                            <div class="heading">{{$data->title}} </div>
                            <div class="gallery-flex">
                                @if($data->image)
                                    @foreach($data->image as $img)
                                        <div class="gallery-item">
                                            <a href="{{ $img ? asset('public/uploads/' . $img) : '' }}" data-fancybox="gallery">
                                                <img src="{{ $img ? asset('public/uploads/' . $img) : '' }}" alt="">
                                            </a>
                                        </div>

                                    @endforeach
                                @endif

                            </div>
                            <div class="text">{!! $data->content !!}</div>
                        </div>
                    @endforeach


                    <!--dep> abouts start end-->





                </div>


            </div>




        </div>
    </div>



    <div class="e-notic-section cse-section tabs-content pt-2" id="tab-16">
        <div class="container">
            <div class="">
                <div class="">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-event-tab">
                            @foreach($research as $data)
                                <li><a data-tab="event-tab-1{{$data->id}}" href="#event-tab-1{{$data->id}}"
                                        class="active">{{$data->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    @foreach($research as $data)

                        <div class="event-tab-content pt-3 active" id="event-tab-1{{$data->id}}">
                            <div class="heading">{{$data->title}} </div>
                            <div class="gallery-flex">
                                @if($data->image)
                                    @foreach($data->image as $img)
                                        <div class="gallery-item">
                                            <a href="{{ $img ? asset('public/uploads/' . $img) : '' }}" data-fancybox="gallery">
                                                <img src="{{ $img ? asset('public/uploads/' . $img) : '' }}" alt="">
                                            </a>
                                        </div>

                                    @endforeach
                                @endif

                            </div>
                            <div class="text">{!! $data->content !!}</div>
                        </div>
                    @endforeach


                    <!--dep> abouts start end-->





                </div>


            </div>




        </div>
    </div>

    <div class="e-notic-section cse-section tabs-content pt-2" id="tab-17">
        <div class="container">
            <div class="">
                <div class="">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-event-tab">
                            @foreach($facilities as $data)
                                <li><a data-tab="tabbb{{$data->id}}" href="#tabb{{$data->id}}">{{$data->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    @foreach($facilities as $data)

                        <div class="event-tab-content pt-3 " id="tabbb{{$data->id}}">
                            <div class="heading">{{$data->title}} </div>
                            <div class="gallery-flex">
                                @if($data->image)
                                    @foreach($data->image as $img)
                                        <div class="gallery-item">
                                            <a href="{{ $img ? asset('public/uploads/' . $img) : '' }}" data-fancybox="gallery">
                                                <img src="{{ $img ? asset('public/uploads/' . $img) : '' }}" alt="">
                                            </a>
                                        </div>

                                    @endforeach
                                @endif

                            </div>
                            <div class="text">{!! $data->content !!}</div>
                        </div>
                    @endforeach


                    <!--dep> abouts start end-->





                </div>


            </div>




        </div>
    </div>



    <div class="e-notic-section cse-section tabs-content pt-2" id="tab-19">
        <div class="container">
            <div class="">
                <div class="">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-event-tab">
                            @foreach($obe as $data)
                                <li><a data-tab="event-tab{{$data->id}}" href="#event-tab{{$data->id}}"
                                        class="">{{$data->title}}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    @foreach($obe as $data)

                        <div class="event-tab-content pt-3 " id="event-tab{{$data->id}}">
                            <div class="heading">{{$data->title}} </div>
                            <div class="gallery-flex">
                                @if($data->image)
                                    @foreach($data->image as $img)
                                        <div class="gallery-item">
                                            <a href="{{ $img ? asset('public/uploads/' . $img) : '' }}" data-fancybox="gallery">
                                                <img src="{{ $img ? asset('public/uploads/' . $img) : '' }}" alt="">
                                            </a>
                                        </div>

                                    @endforeach
                                @endif

                            </div>
                            <div class="text">{!! $data->content !!}</div>
                        </div>
                    @endforeach


                    <!--dep> abouts start end-->





                </div>


            </div>




        </div>
    </div>


    <div class="become-insturctor home-join-sec"
        style="background-image: url('https://mits.ac.in/public/uploads/homepage/ec95ada1c1cf97172749917491f62955.jpg">
        <div class="container flex">
            <div class="cont-left">
                <h3>Advance your knowledge and transform the lives</h3>
                <div class="text">
                    <p></p>
                    <p>With revolutionized education, multidisciplinary research and by facilitating diligent collaboration
                        and broadening perspectives, MITS creates a conductive environment for the students, who come with
                        sparkling ideas and transform them into truly thoughtful, effective global leaders to nurture an
                        impacted society by revitalizing the lives.</p>

                    <p>To another century of expanding minds and leading the world forward.</p>
                    <p></p>
                </div>

            </div>
            <div class="cont-right">

                <a href="{{url('contactus')}}">GET STARTED NOW</a>
            </div>
        </div>
    </div>
@endsection