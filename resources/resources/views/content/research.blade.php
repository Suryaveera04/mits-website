@extends('layouts.app1')
@section('content')


    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="{{ $research->banner_image ? asset('public/uploads/' . $research->banner_image) : '' }}" alt="">
        <h1>{!! $research->banner_heading !!}</h1>
    </div>
    <!--<div class="ex-center">-->
    <!--    <div class="container">-->
    <!--        <div class="submenu border-bottom pb-3">        -->
    <!--            <ul class="d-flex flex-start">               -->
    <!--                <li>-->
    <!--                    <a href="#">Home</a>-->
    <!--                </li>-->
    <!--<li>-->
    <!--    <a href="#">UG Programmes</a>-->
    <!--</li>-->
    <!--<li>-->
    <!--    <a href="#">PG Programmes</a>-->
    <!--</li>-->
    <!--                <li>-->
    <!--                    <a href="#">Contact Us</a>-->
    <!--                </li>            -->
    <!--            </ul>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="rearch-section py-4">
        <div class="container">
            <div class="rearch-flex">
                <div class="left">
                    <div class="heading mb-4">Important <span>Links</span></div>
                    <ul>
                        @foreach($research['impLinks'] as $data)

                            @if(isset($data))
                                <li><a href="{{$data['url']}}">{{$data['title']}} <i class="fa-solid fa-arrow-right-long"></i></a>
                                </li>
                            @endif
                        @endforeach
                        <!-- <li><a href="javascript:void(0)" id="myBtn" >Scientific Sites<i class="fa-solid fa-arrow-right-long"></i></a></li> -->
                        </li>
                    </ul>
                </div>

                <div class="right">
                    <!-- <div class="download-btn"><a href="images/request-letter-for-plagiarism-verification-certificate.pdf"
                                                                                                                target="_blank">Download Request Letter for Plagiarism Verification Certificate</a></div> -->
                    <div class="research-box">
                        <div class="heading">{!! $research->title_one !!}</div>
                        <p class="para">{!! $research->content_one !!}</p>
                        <div class="research-contact">


                        </div>
                    </div>
                    <div class="research-box">
                        <div class="heading">{!! $research->title_two !!}</div>
                        <p class="para">{!! $research->content_two !!}</p>
                        <div class="research-contact">
                            <div class="contact-subheding">Enrolled Research Scholar's List</div>
                            <div class="details p-3">
                                <p>{!! $research->content_three !!}</p>
                            </div>
                        </div>
                    </div>
                    <div class="research-box">
                        <div class="research-contact">
                            <div class="contact-subheding">Contact us</div>
                            <div class="details">
                                <p><span>{{$research->cont_name_one}}</span> {{$research->cont_designation_one}}</p>
                                <ul>
                                    <li class="d-flex flex-start border-bottom">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <p><span>Address :</span>{!! $research->cont_address_one !!}</p>
                                    </li>
                                    <li class="d-flex flex-start border-bottom">
                                        <i class="fa-solid fa-phone"></i>
                                        <p><span>Phone :</span>{{$research->cont_phone_one}}</p>
                                    </li>
                                    <li class="d-flex flex-start">
                                        <i class="fa-solid fa-envelope"></i>
                                        <p><span>E Mail :</span>{{$research->cont_email_one}}</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="research-contact">

                                                                            <div class="details">
                                                                                <p><span>Dr. Ravindranath C Cherukuri</span> Dean-Research and Innovation</p>
                                                                                <ul>
                                                                                    <li class="d-flex flex-start border-bottom">
                                                                                        <i class="fa-solid fa-location-dot"></i>
                                                                                        <p><span>Address :</span>
                                                                                        <p><b>Madanapalle Institute of Technology & Science</b><br>
                                                                                                                Deemed to be University <br>Madanapalle-Kadiri Road <br> 
                                                                                                                kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>
                                                                                        </p>
                                                                                    </li>
                                                                                    <li class="d-flex flex-start border-bottom">
                                                                                        <i class="fa-solid fa-phone"></i>
                                                                                        <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                                                                    </li>
                                                                                    <li class="d-flex flex-start">
                                                                                        <i class="fa-solid fa-envelope"></i>
                                                                                        <p><span>E Mail :</span>deanresearch@mits.ac.in
                                                                                        </p>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div> -->
                    <div class="research-contact">
                        <!-- <div class="contact-subheding">Contact us</div> -->
                        <div class="details">
                            <p><span>{{$research->cont_name_two}}</span> {{$research->cont_designation_two}}</p>
                            <ul>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p><span>Address :</span>{!! $research->cont_address_two !!}</p>
                                </li>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-phone"></i>
                                    <p><span>Phone :</span>{{$research->cont_phone_two}}</p>
                                </li>
                                <li class="d-flex flex-start">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p><span>E Mail :</span>{{$research->cont_email_two}}</p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="research-contact">
                        <!-- <div class="contact-subheding">Contact us</div> -->
                        <div class="details">
                            <p><span>Dr. N. Nanda Kumar Reddy</span> Associate Dean – R&D - Ph.D. Programs</p>
                            <ul>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p><span>Address :</span>
                                    <p><b>Madanapalle Institute of Technology & Science</b><br>
                                        Deemed to be University <br>Madanapalle-Kadiri Road <br>
                                        kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>
                                    </p>
                                </li>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-phone"></i>
                                    <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                </li>
                                <li class="d-flex flex-start">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p><span>E Mail :</span>adphdprograms@mits.ac.in
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="research-contact">
                        <!-- <div class="contact-subheding">Contact us</div> -->
                        <div class="details">
                            <p><span>Dr. Maneesh Kumar Singh</span> Assistant Dean – R&D - Ph.D. Programs</p>
                            <ul>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p><span>Address :</span>
                                    <p><b>Madanapalle Institute of Technology & Science</b><br>
                                        Deemed to be University <br>Madanapalle-Kadiri Road <br>
                                        kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>
                                    </p>
                                </li>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-phone"></i>
                                    <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                </li>
                                <li class="d-flex flex-start">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p><span>E Mail :</span>assistantdeanphdprograms@mits.ac.in
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="research-contact">
                        <!-- <div class="contact-subheding">Contact us</div> -->
                        <div class="details">
                            <p><span>Mr. G. Mallikarjuna</span> AAO - R&amp;D</p>
                            <ul>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <p><span>Address :</span>
                                    <p><b>Madanapalle Institute of Technology & Science</b><br>
                                        Deemed to be University <br>Madanapalle-Kadiri Road <br>
                                        kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>
                                    </p>
                                </li>
                                <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-phone"></i>
                                    <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                </li>
                                <li class="d-flex flex-start">
                                    <i class="fa-solid fa-envelope"></i>
                                    <p><span>E Mail :</span>adresearchoffice@mits.ac.in
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    </div>
    <!--modal start-->
    <div id="myModal" class="research-popup-info">

        <!-- Modal content -->
        <div class="research-popup-info-content">
            <div class="research-popup-info-header">
                <div class="heading">Scientific Sites</div>
                <div> <span class="close">&times;</span></div>
            </div>
            <div class="research-popup-main-body">
                <ul>
                    @foreach($research['scientificlink'] as $data)

                        @if(isset($data))
                            <li><a href="{{$data['url']}}">{{$data['title']}}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>

        </div>

    </div>
    <script>
        var modal = document.getElementById("myModal");
        var btn = document.getElementById("myBtn");
        var span = document.getElementsByClassName("close")[0];
        btn.onclick = function () {
            modal.style.display = "block";
        }
        span.onclick = function () {
            modal.style.display = "none";
        }
        window.onclick = function (event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
    <!--modal end-->
    <!--<div class="become-insturctor">-->
    <!--    <div class="container flex">-->
    <!--        <div class="cont-left">-->
    <!--            <h3>Like to become an instructor?</h3>-->
    <!--            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p>-->
    <!--        </div>-->
    <!--        <div class="cont-right">-->
    <!--          <a href="#">GET STRATED NOW</a>-->
    <!--        </div>  -->
    <!--    </div>-->
    <!--</div>-->


@endsection