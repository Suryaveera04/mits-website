@extends('layouts.app2')
@section('content')
    <!-- HTML Content Add-->


    <style>
        body {
            margin: 0;
            background: #FFFFFF;
            font-family: Arial, sans-serif;
        }

        .slider {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            background: #fff;
            border: 1px solid #ccc;
            padding: 10px 0;
        }

        .slide-track {
            display: flex;
            width: calc(250px * 10 * 2);
            /* image width * number of images * 2 */
            animation: scroll 40s linear infinite;
        }

        .slide {
            width: 250px;
            margin: 0 15px;
            flex-shrink: 0;
        }

        .slide img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        /* Animation for continuous scroll */
        @keyframes scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(calc(-250px * 10));
            }
        }

        .slider::before,
        .slider::after {
            content: "";
            position: absolute;
            top: 0;
            width: 120px;
            height: 100%;
            z-index: 2;
        }

        .slider::before {
            left: 0;
            background: linear-gradient(to right, #fff 0%, transparent 100%);
        }

        .slider::after {
            right: 0;
            background: linear-gradient(to left, #fff 0%, transparent 100%);
        }
    </style>
    <div class="container">
        <div class="research-box">
            <div class="research-contact"><br>
                <div class="contact-subheding">Contact us</div>
                <div class="details">
                    <p><span>Dr. R. Thulasiram Naidu</span>
                        Advisor - R&amp;D &amp; Consultancy<br>
                        E Mail: advisor-rnd@mits.ac.in<br>
                        Phone: +91-8571-280255; 280706</p>
                    <!-- <p><span>Dr. Ravindranath C Cherukuri</span>
                            Dean-Research and Innovation<br>
                            E Mail: deanresearch@mits.ac.in<br>
                            Phone: +91-8571-280255; 280706</p> -->
                    <p><span>Dr. P. Sivaiah</span> Associate Dean - R&amp;D<br>
                        E Mail: adresearch@mits.ac.in<br>
                        Phone: +91-8571-280255; 280706</p>
                    <p><span>Mr. G. Mallikarjuna</span> AAO - R&amp;D<br>
                        E Mail: adresearch@mits.ac.in<br>
                        Phone: +91-8571-280255; 280706</p>


                    <ul>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-location-dot"></i>
                            <p><span>Address :</span>
                            <p>Madanapalle Institute of Technology &amp;
                                Science<br />
                                Deemed to be University<br />
                                Madanapalle-Kadiri Road<br />
                                kurabalakota Mandal, Madanapalle-517325<br />
                                Andhra Pradesh, India</p>
                            </p>
                        </li>

                        <!-- <li class="d-flex flex-start">
                                                                                                        <i class="fa-solid fa-envelope"></i>
                                                                                                        <p><span>E Mail :</span><a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                                                                                data-cfemail="e68782908f958994cb948882a68b8f9295c88785c88f88">[email&#160;protected]</a>
                                                                                                        </p>
                                                                                                    </li> -->
                    </ul>
                </div>
            </div>
        </div>
        <!-- <div class="research-box">
                                                                                                        <div class="research-contact">
                                                                                                            <div class="contact-subheding">Contact us</div>
                                                                                                            <div class="details">
                                                                                                                <p><span>Dr. P. Sivaiah</span> Associate Dean - R&amp;D</p>
                                                                                                               <ul>
                                                                                                                            <li class="d-flex flex-start border-bottom">
                                                                                                                                <i class="fa-solid fa-location-dot"></i>
                                                                                                                                <p><span>Address :</span>
                                                                                                                                <p>Madanapalle Institute of Technology &amp; Science<br />
                                                                                                                                    Deemed to be University<br />
                                                                                                                                    Madanapalle-Kadiri Road<br />
                                                                                                                                    kurabalakota Mandal, Madanapalle-517325<br />
                                                                                                                                    Andhra Pradesh, India</p>
                                                                                                                                </p>
                                                                                                                            </li>
                                                                                                                            <li class="d-flex flex-start border-bottom">
                                                                                                                                <i class="fa-solid fa-phone"></i>
                                                                                                                                <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                                                                                                            </li>
                                                                                                                            <li class="d-flex flex-start">
                                                                                                                                <i class="fa-solid fa-envelope"></i>
                                                                                                                                <p><span>E Mail :</span><a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                                                                                                        data-cfemail="e081849285938581928388a08d899493ce8183ce898e">[email&#160;protected]</a>
                                                                                                                                </p>
                                                                                                                            </li>
                                                                                                                        </ul>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div> -->
        <!-- <div class="research-box">
                                                                                                        <div class="research-contact">
                                                                                                            <div class="contact-subheding">Contact us</div>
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
                                                                                                                                <p><span>E Mail :</span><a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                                                                                                                        data-cfemail="a5c4c1d7c0d6c0c4d7c6cdcac3c3ccc6c0e5c8ccd1d68bc4c68bcccb">[email&#160;protected]</a>
                                                                                                                                </p>
                                                                                                                            </li>
                                                                                                                        </ul>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div> -->

    </div>
    </div>
    </div>
    </div>
    <!-- <iframe src="https://mits.ac.in/assets/pdf/research/Thrust Areas.pdf" width="100%" height="1000"
                                                                                                                                style="border:none;">
                                                                                                                            </iframe> -->

    <!-- <div class="banner owl-carousel">



                                                                                                                                                <div class="item">

                                                                                                                                                    <img src="" alt="">

                                                                                                                                                    <picture>

                                                                                                                                                        <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/research/ad-1.JPG">


                                                                                                                                                        <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/research/ad-1.JPG">

                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/research/ad-1.JPG" alt="MITS">

                                                                                                                                                    </picture>

                                                                                                                                                </div>

                                                                                                                                            </div> -->

    </div>
    </div>




@endsection