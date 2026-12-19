<!doctype html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <title>National Award as "Best Private Engineerng College" awarded by ISTE 2016-17</title> -->
    <title>Madanapalle Institute of Technology & Science - Deemed to be University (Declared under section 3 of UGC Act,
        1956 by Govt. of India-MoE)</title>

    <style>
        /* Overlay */
        #popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            /* Semi-transparent overlay */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            visibility: hidden;
            /* Hidden by default */
            opacity: 0;
            transition: visibility 0s, opacity 0.3s ease-in-out;
        }

        /* Popup Content */
        #popup-content {
            position: relative;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            max-width: 90%;
            max-height: 90%;
            overflow: hidden;
        }

        #popup-content img {
            max-width: 100%;
            /* Ensures image is responsive */
            max-height: 100%;
            /* Keeps image within the popup */
            border-radius: 8px;
        }

        /* Close Button */
        #popup-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ff0000;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }

        #popup-close:hover {
            background: #cc0000;
            /* Darker red on hover */
        }

        /* Show Popup */
        #popup-overlay.show {
            visibility: visible;
            opacity: 1;
        }

        .radio-highlight {
            background: linear-gradient(45deg, #0e289c, #0e289c);
            color: #fff !important;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 25px;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            animation: pulse 1.8s infinite;
            transition: 0.3s;
        }

        .radio-highlight:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        /* Subtle attention animation */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(221, 36, 118, 0.6);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(221, 36, 118, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(221, 36, 118, 0);
            }
        }
    </style>

    <!-- CSRF Token -->

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="{{ asset('images/mits-favicon.png') }}">

    <!-- <title>  MITS National Award as "Best Private Engineering College" awarded by ISTE 2016-17</title> -->
    <title> Madanapalle Institute of Technology & Science - Deemed to be University</title>
    <!-- Tells Google the preferred site name -->
    <meta name="application-name" content="Madanapalle Institute of Technology & Science - Deemed to be University">

    <!-- Open Graph title (used by Google, Facebook, etc.) -->
    <meta property="og:site_name" content="Madanapalle Institute of Technology & Science - Deemed to be University">
    <meta property="og:title" content="Madanapalle Institute of Technology & Science - Deemed to be University">


    <!-- Scripts -->

    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- <script async="" defer="defer" src="//platform.instagram.com/en_US/embeds.js"></script> -->


    <!-- Fonts -->

    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <link href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" rel="stylesheet" />

    <!-- Styles -->



    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link href="//cdn.curator.io/1.3/css/curator.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;1,100;1,200;1,300;1,400;1,500&display=swap"
        rel="stylesheet">



    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&amp;display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/panzoom.css" />



    <script src="https://code.jquery.com/jquery-2.2.4.min.js"
        integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44=" crossorigin="anonymous"></script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>



    <!--  <script defer src="https://cdn.boomcdn.com/libs/owl-carousel/2.2.1/owl.carousel.min.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/owl.carousel.min.js"
        integrity="sha512-lo4YgiwkxsVIJ5mex2b+VHUKlInSK2pFtkGFRzHsAL64/ZO5vaiCPmdGP3qZq1h9MzZzghrpDP336ScWugUMTg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>



    <script src="https://kit.fontawesome.com/498abd5d71.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>

    <link href="{{ asset('css/mits-main-css.css') }}" rel="stylesheet" />

    <link href="{{ asset('css/mits-main-res-css.css') }}" rel="stylesheet" />



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />



    <script src="https://cdn.curator.io/1.3/js/curator.js"></script>



    <script src="{{ asset('js/custom-js.js') }}"></script>

    <style>
        #HitCounter em {

            font-style: normal;

            padding: 2px 8px;

            border: solid 1px;

            margin-right: 0px;

        }
    </style>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .sticky-vertical-btn {
            position: fixed;
            top: 40%;
            right: -50px;
            /* Slide-in from right */
            writing-mode: vertical-rl;
            text-orientation: mixed;
            background-color: #a10000;
            color: #FFFFFF;
            padding: 12px 8px;
            border-radius: 8px 0 0 8px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            box-shadow: -3px 3px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            transition: all 0.5s ease;
            animation: pulse 2s infinite;
            opacity: 0;
        }

        .sticky-vertical-btn:hover {
            background-color: #f1c40f;
            box-shadow: 0 0 15px #f1c40f;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Slide in on page load */
        .sticky-loaded {
            right: 0;
            opacity: 1;
        }
    </style>


</head>

<body>
    <!-- Popup -->
    <!-- <div id="popup-overlay">
        <div id="popup-content">
            <button id="popup-close">&times;</button>
<a href="https://mits.ac.in/admission-form" target="_blank"> <img src="https://mits.ac.in/mitsuniversity.jpg" alt="Popup Image"></a>

        </div>
    </div>  -->

    <script>
        // JavaScript to handle popup behavior
        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('popup-overlay');
            const closeButton = document.getElementById('popup-close');

            // Function to check if the current page is the home page
            function isHomePage() {
                const currentUrl = window.location.href; // Get the full URL
                return currentUrl === 'https://mits.ac.in/university' || currentUrl === 'https://mits.ac.in/university';
            }

            // Show popup only if on home page
            if (isHomePage()) {
                popup.classList.add('show');
            }

            // Close popup when close button is clicked
            closeButton.addEventListener('click', function () {
                popup.classList.remove('show');
            });

            // Optional: Close popup when clicking outside the content
            popup.addEventListener('click', function (event) {
                if (event.target === popup) {
                    popup.classList.remove('show');
                }
            });
        });
    </script>

    <a href="https://mits.ac.in/admission-form" target="_blank" class="sticky-vertical-btn" id="stickyBtn">
        Admissions
    </a>

    <script>
        window.addEventListener('load', () => {
            const path = window.location.pathname;
            // Show sticky button only on home "/" or "/university"
            if (path === "/" || path === "/university") {
                const stickyBtn = document.getElementById('stickyBtn');
                if (stickyBtn) {
                    stickyBtn.classList.add('sticky-loaded');
                }
            }
        });
    </script>

    <div id="app">



        <header class="header-top">

            <div class="container text-right">

                <ul class="d-flex justify-content-end">

                    <li>
                        <a href="{{url('radio-90')}}" class="radio-highlight" aria-label="Mits">
                            Autonomous Institution Website
                        </a>
                    </li>

                    <li>

                        <a href="{{url('radio-90')}}" aria-label="Mits">MITS Radio 90.8 CRS</a>

                    </li>

                    <li>

                        <a href="{{url('naac')}}" aria-label="Mits">NAAC</a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/affiliations-accreditations" aria-label="Mits">Accreditations &
                            Rankings</a>

                    </li>



                    <li>

                        <a href="{{url('psd')}}" aria-label="Mits">Public Self Disclosures</a>

                    </li>



                    <li>

                        <a href="{{url('contactus')}}" aria-label="Mits">Contact Us</a>

                    </li>

                </ul>

            </div>

        </header>

        <style>
            .rd-strip {
                width: 100%;
                background-color: #990000;
                /* Adjust this to match your navbar color */
                color: #fff;
                text-align: center;
                font-size: 20px;
                font-weight: 600;
                font-family: 'Segoe UI', sans-serif;
                letter-spacing: 0.5px;
                padding: 10px 0;
                text-transform: uppercase;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            }
        </style>

        <style>
            .whatsapp-float {
                position: fixed;
                bottom: 25px;
                right: 25px;
                width: 60px;
                height: 60px;
                background: #25D366;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
                z-index: 9999;
                transition: all 0.3s ease;
                animation: whatsapp-pulse 2s infinite;
            }

            /* icon size */
            .whatsapp-float svg {
                width: 30px;
                height: 30px;
            }

            /* hover effect */
            .whatsapp-float:hover {
                transform: scale(1.12);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);
            }

            /* pulse animation */
            @keyframes whatsapp-pulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
                }

                70% {
                    box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
                }

                100% {
                    box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
                }
            }

            /* tooltip */
            .whatsapp-tooltip {
                position: fixed;
                bottom: 42px;
                right: 95px;
                background: #333;
                color: #fff;
                padding: 6px 10px;
                border-radius: 5px;
                font-size: 13px;
                opacity: 0;
                transition: 0.3s;
            }

            .whatsapp-float:hover+.whatsapp-tooltip {
                opacity: 1;
            }

            .whatsapp-btn {
                position: fixed;
                bottom: 20px;
                right: 20px;
                width: 55px;
                height: 55px;
                background: #25D366;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 28px;
                z-index: 9999;
            }

            .whatsapp-btn {
                position: fixed;
                bottom: 20px;
                right: 20px;
                width: 60px;
                height: 60px;
                background: #25D366;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 30px;
                z-index: 9999;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                transition: transform 0.3s ease;
                animation: pulse 2s infinite;
            }

            .whatsapp-btn:hover {
                transform: scale(1.15);
            }

            /* Pulse Animation */
            @keyframes pulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
                }

                70% {
                    box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
                }

                100% {
                    box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
                }
            }
        </style>

        <header class="header-main">

            <div class="container d-flex justify-content-between">

                <div class="logo">

                    <a href="{{url('/')}}" aria-label="Mits"><img src="{{asset('images/logomits11.jpg')}}"
                            alt="MITS"></a>


                    <!-- <a href="{{url('/')}}" aria-label="Mits"><img src="{{asset('images/logo-1.jpg')}}" alt="MITS"></a> -->

                </div>

                <div class="hm-center align-self-center">

                    <ul class="d-flex flex-wrap ju">

                        <li>

                            <a href="tel:+91-08571280255" aria-label="Mits"> <i class="fa-solid fa-phone"></i>

                                <span>+91- 8712655132 / 4 / 8, 08571280255</span></a>

                        </li>

                        <li>

                            <a href="http://182.76.43.238/login/index.php" aria-label="Mits"> <i
                                    class="fa-solid fa-lock"></i>

                                <span>Moodle Login</span></a>

                        </li>

                        <li>

                            <a href="mailto:admissions@mits.ac.in" aria-label="Mits"> <i
                                    class="fa-solid fa-envelope"></i>

                                <span>admissions@mits.ac.in </span></a>

                        </li>

                        <li>

                            <a href="https://mits.ac.in/search" target="_blank" aria-label="Mits"> <i
                                    class="fa fa-search"></i>

                                <span>Search </span></a>

                        </li>




                    </ul>

                    <div>

                        <lable class="nav-manu-icon"><i class="fa fa-bars manu-icon" aria-hidden="true"></i></lable>

                    </div>

                </div>

            </div>

        </header>
        <li>

            <a href="https://admission.mits.ac.in/" target="_blank" aria-label="Mits"> <i class="fa fa-search"></i>

                <span>Apply Now </span></a>

        </li>
        <!-- <h6 style="text-align: left; width: 100%; color:#990000"><marquee><b>MITS has secured NIRF India Ranking 2024 in the band 201 to 300.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;National IP Yatra Workshop on 21st & 22nd March 2025.</b></marquee></h6> -->

        <h5 style="text-align: left; width: 100%; color:#990000">
            <marquee><b>Madanapalle Institute of Technology & Science is now MITS Deemed to be University. </b>
            </marquee>
        </h5>


        <!--old nav start-->

        <div class="rd-strip">
            Research and Development
        </div>

        <nav class="main-navigation">

            <div class="container justify-content-center d-flex">

                <ul class="d-flex flex-wrap justify-content-center">

                    <li class="close-icon">

                        <lable class="nav-close-icon">

                            <i class="fa fa-times manu-icon" aria-hidden="true"></i>

                        </lable>

                    </li>

                    <li class="hover-itam megamenu active">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="{{url('about-us')}}">About us</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="https://mits.ac.in/assets/images/mits-about-menu.jpg"
                                        alt="About">
                                </div>

                                <div class="desc">

                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be University is
                                        established in 1998 in the picturesque and pleasant environs of Madanapalle and
                                        is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <!-- <li> <a href="{{url('mitsadmin')}}" aria-label="Mits">Administration</a> </li> -->

                                    <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                        <a href="#" aria-label="Mits">Leadership
                                            <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                                        </a>



                                        <ul class="sub-sub-manu-nav">

                                            <li> <a href="https://mits.ac.in/chancellor">Chancellor </a> </li>
                                            <li> <a href="#"> </a> </li>

                                            <li> <a href="https://mits.ac.in/pro-chancellor">Pro Chancellor</a> </li>
                                            <li> <a href="#"> </a> </li>

                                            <li> <a href="#">Executive Director</a> </li>

                                        </ul>

                                    </li>

                                    <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                        <a href="#" aria-label="Mits">Academic Leadership
                                            <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> </a>



                                        <ul class="sub-sub-manu-nav">

                                            <li> <a href="https://mits.ac.in/vice-chancellor">Vice Chancellor </a> </li>
                                            <br>
                                            <li> <a href="#"> </a> </li>
                                            <li> <a href="https://mits.ac.in/registrar">Registrar</a> </li><br>
                                            <li> <a href="#"> </a> </li>
                                            <li> <a href="#">Additional Registrar</a> </li><br>
                                            <li> <a href="#"> </a> </li>
                                            <li> <a href="https://mits.ac.in/controller-of-examinations">Controller of
                                                    Examinations</a> </li>
                                            <li> <a href="#"> </a> </li>
                                            <li> <a href="https://mits.ac.in/ombudsperson">Ombudsperson</a> </li>

                                        </ul>

                                    </li>

                                    <li> <a href="https://mits.ac.in/deans" aria-label="Mits">Deans</a> </li>
                                    <li> <a href="https://mits.ac.in/departmentheads" aria-label="Mits">Department
                                            Heads</a> </li>


                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/Executive Council Constitution-2025.pdf"
                                            target="_blank" aria-label="Mits">Executive Council</a></li>
                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/Academic%20Council%20Constitution%20DTBU.pdf"
                                            target="_blank" aria-label="Mits">Academic Council</a></li>
                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/MITS-DTBU-BOS-AY(2025-2026).pdf"
                                            target="_blank" aria-label="Mits">BoS</a> </li>

                                    <!-- <li> <a href="https://mits.ac.in/assets/pdf/admin/Organogram%20-%20MITS%20Deemed%20to%20be%20University.pdf"
                                            target="_blank" aria-label="Mits">Organogram</a></li> -->



                                    <li> <a href="{{url('mandatory-disclosures')}}">Mandatory Disclosures</a> </li>

                                </ul>

                            </li>

                        </ul>

                    </li>

                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="#">About R&D</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="{{ asset('images/about-menu.jpg') }}" alt="Admissions">
                                </div>

                                <div class="desc">

                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be Universityis
                                        established in 1998 in the picturesque and pleasant environs of Madanapalle and
                                        is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">About R&D</a> </li>
                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/Organogram%20-%20MITS%20Deemed%20to%20be%20University.pdf"
                                            target="_blank" aria-label="Mits">Organogram</a></li>
                                    <li> <a href="" aria-label="Mits">University Research Board</a> </li>
                                    <li> <a href="https://mits.ac.in/policies" target="_blank"
                                            aria-label="Mits">Policies & Committees</a> </li>

                                </ul>

                            </li>

                        </ul>

                    </li>
                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="https://mits.ac.in/rd">Academic Research</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="{{ asset('images/about-menu.jpg') }}" alt="Admissions">
                                </div>

                                <div class="desc">

                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be Universityis
                                        established in 1998 in the picturesque and pleasant environs of Madanapalle and
                                        is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li> <a href="https://mits.ac.in/rd-publications" target="_blank"
                                            aria-label="Mits">Publications</a> </li>
                                    <li> <a href="https://mits.ac.in/rd-citations" target="_blank"
                                            aria-label="Mits">Citations</a> </li>
                                    <li> <a href="https://mits.ac.in/rd-h-index" aria-label="Mits">H-Index</a> </li>
                                    <li> <a href="https://mits.ac.in/rd-patents" target="_blank"
                                            aria-label="Mits">Patents</a> </li>
                                    <li> <a href="" aria-label="Mits">Academic Research Programmes</a> </li>
                                    <li> <a href="https://mits.ac.in/rd-books" target="_blank" aria-label="Mits">Books &
                                            Book Chapters</a> </li>
                                </ul>

                            </li>

                        </ul>

                    </li>
                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="https://mits.ac.in/rd">Sponsored Research</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="{{ asset('images/about-menu.jpg') }}" alt="Admissions">
                                </div>

                                <div class="desc">

                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be Universityis
                                        established in 1998 in the picturesque and pleasant environs of Madanapalle and
                                        is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Government Funded
                                            Projects</a> </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">NGO Projects</a> </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Consultancy Projects</a>
                                    </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Seed Projects</a> </li>

                                </ul>

                            </li>

                        </ul>

                    </li>

                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="https://mits.ac.in/rd">Facilities</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="{{ asset('images/about-menu.jpg') }}" alt="Admissions">
                                </div>

                                <div class="desc">

                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be Universityis
                                        established in 1998 in the picturesque and pleasant environs of Madanapalle and
                                        is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li> <a href="https://mits.ac.in/rd-thrustareas" target="_blank"
                                            aria-label="Mits">Thrust Areas</a> </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Research Groups</a> </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Research Centers</a> </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Center of Excellence</a>
                                    </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Equipment/Tools/Database</a>
                                    </li>

                                </ul>

                            </li>

                        </ul>

                    </li>
                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="https://mits.ac.in/rd">Collaborations</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="{{ asset('images/about-menu.jpg') }}" alt="Admissions">
                                </div>

                                <div class="desc">

                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be Universityis
                                        established in 1998 in the picturesque and pleasant environs of Madanapalle and
                                        is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">MoU's</a> </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Research Collaborations</a>
                                    </li>
                                    <li> <a href="https://mits.ac.in/rd" aria-label="Mits">Industry Connect</a> </li>

                                </ul>

                            </li>

                        </ul>

                    </li>
                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="https://mits.ac.in/rd">Events & Conferences</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="{{ asset('images/about-menu.jpg') }}" alt="Admissions">
                                </div>

                                <div class="desc">

                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be Universityis
                                        established in 1998 in the picturesque and pleasant environs of Madanapalle and
                                        is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li> <a href="https://mits.ac.in/rd-sponsored-events" aria-label="Mits">Sponsored
                                            Events</a> </li>
                                    <li> <a href="https://mits.ac.in/rd-international-conferences"
                                            aria-label="Mits">International Conferences</a>
                                    </li>

                                </ul>

                            </li>

                        </ul>

                    </li>


                    <li> <a href="https://mits.ac.in/rd-contact" aria-label="Mits">Contact </a> </li>



            </div>

        </nav>





        <main class="">

            @yield('content')

        </main>



        <footer class="footer">

            <div class="container">

                <div class="d-flex flex-wrap justify-content-between">

                    <div class="f-about">

                        <h3>Reach Us</h3>

                        <p><b>Madanapalle Institute of Technology & Science</b><br>Deemed to be University
                            <br>Madanapalle-Kadiri Road <br> kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh,
                            India
                        </p>


                        <p class="link"><a href="tel:+91-8571-280255" aria-label="Mits"><i
                                    class="fa-solid fa-phone"></i> +91-8571-280255;</a> <a href="tel:+91-8571-280706"
                                aria-label="Mits">280706</a></p>

                        <p class="link"><a href="mailto:admissions@mits.ac.in" aria-label="Mits"><i
                                    class="fa-solid fa-envelope"></i> admissions@mits.ac.in</a></p>

                        <p class="link"><i class="fa-solid fa-location-dot"></i>Andhra Pradesh,
                            India</p>

                    </div>



                    <div class="f-imlink">

                        <div class="contact-map">

                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3877.462369361941!2d78.4763500146931!3d13.629614790426658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bb2677c83886ad7%3A0xad73159e2bddda33!2sMadanapalle%20institute%20of%20technology%20and%20Science!5e0!3m2!1sen!2sin!4v1659684412452!5m2!1sen!2sin"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" title="MITS Contact"></iframe>

                        </div>

                    </div>




                    <div class="f-gtouch">

                        <h3>Get in touch</h3>



                        <p>Find out more here</p>

                        <!-- <input type="text" placeholder="Your Email"> -->

                        <!-- <button>SUBMIT</button> -->

                        <div class="cont-right">

                            <a href="https://mits.ac.in/admission-form" target="_blank" aria-label="Mits">Get the
                                details now</a>

                        </div>

                        <div class="cont-right">

                            <a href="{{ 'static-pdf/College Brochure_compressed_compressed.pdf' ? asset('public/uploads/static-pdf/College Brochure_compressed_compressed.pdf') : '' }}"
                                target="_blank" aria-label="Mits">Download Brochure</a>

                        </div>
                        <br>
                        <p>Download MITS Radio 90.8 CRS </p>
                        <p style="text-align: left;">
                            <a href="https://play.google.com/store/apps/details?id=com.atc.mitsradio" target="_blank"
                                style="display: inline-block;">
                                <img src="assets/images/gp.jpg" alt="Google Play Store"
                                    style="height:55px; width:125px;" />
                            </a>

                            <a href="https://apps.apple.com/in/app/mits-radio-90-8-cr/id1668776731" target="_blank"
                                style="display: inline-block;">
                                <img src="assets/images/aps.jpg" alt="Apple App Store"
                                    style="height:55px; width:125px;" />
                            </a>
                        </p>

                    </div>

                </div>

                @php

                    $data = App\Models\Homepage::find(1)

                @endphp

                <div class="main-hit-footer text-center pb-3">

                    <p class="hitcountertext">Website Visitors: <span id="HitCounter">{{$data->vesitor}}</span></p>

                </div>

                <div class="footer-last border-top d-flex justify-content-between">

                    <p class="left">@ 2025 Madanapalle Institute of Technology & Science - Deemed to be University</p>

                    <div class="f-social">

                        <ul class="d-flex flex-start">

                            <li>Follow US:</li>

                            <li>

                                <a href="https://www.facebook.com/MITSCOLLEGEMPL" target="_blank" aria-label="Mits">

                                    <i class="fa-brands fa-facebook-f"></i>

                                </a>

                            </li>

                            <li>

                                <a href="https://twitter.com/MITS_College" target="_blank" aria-label="Mits">

                                    <i class="fa-brands fa-twitter"></i>

                                </a>

                            </li>

                            <li>

                                <a href="https://www.instagram.com/mits_mpl/?hl=en" target="_blank" aria-label="Mits">

                                    <i class="fa-brands fa-instagram"></i>

                                </a>

                            </li>

                            <li>

                                <a href="https://www.youtube.com/c/MadanapalleInstituteofTechnologyScience"
                                    target="_blank" aria-label="Mits">

                                    <i class="fab fa-youtube"></i>

                                </a>

                            </li>

                            <li>

                                <a href="https://in.linkedin.com/school/madanapalle-institute-of-technology-&-science/"
                                    target="_blank" aria-label="Mits">

                                    <i class="fab fa-linkedin"></i>

                                </a>

                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </footer>

    </div>



    <script>

        // Restricts input for the set of matched elements to the given inputFilter function.

        (function ($) {

            $.fn.inputFilter = function (callback, errMsg) {

                return this.on("input keydown keyup mousedown mouseup select contextmenu drop focusout", function (e) {

                    if (callback(this.value)) {

                        // Accepted value

                        if (["keydown", "mousedown", "focusout"].indexOf(e.type) >= 0) {

                            $(this).removeClass("input-error");

                            this.setCustomValidity("");

                        }

                        this.oldValue = this.value;

                        this.oldSelectionStart = this.selectionStart;

                        this.oldSelectionEnd = this.selectionEnd;

                    } else if (this.hasOwnProperty("oldValue")) {

                        // Rejected value - restore the previous one

                        $(this).addClass("input-error");

                        this.setCustomValidity(errMsg);

                        this.reportValidity();

                        this.value = this.oldValue;

                        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);

                    } else {

                        // Rejected value - nothing to restore

                        this.value = "";

                    }

                });

            };

        }(jQuery));



        $(document).ready(function () {

            $("a.iframe").fancybox();

            $('[data-fancybox="customer-speak"]').fancybox({

                thumbs: {

                    autoStart: true

                },

                buttons: [

                    'zoom',

                    'close'

                ]

            });



        });

    </script>

    <script>





    </script>



    @yield('scripts')

    <a href="https://wa.me/917330803555" class="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>


</html>