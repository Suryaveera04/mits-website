<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/curator.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;1,100;1,200;1,300;1,400;1,500&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/panzoom.css" />
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

    <script defer src="https://cdn.boomcdn.com/libs/owl-carousel/2.2.1/owl.carousel.min.js"></script>
    
    <script src="https://kit.fontawesome.com/498abd5d71.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
    <link href="{{ asset('css/mits-main-css.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/mits-main-res-css.css') }}" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <script src="{{ asset('js/custom-js.js') }}"></script>
    <!--<script src="{{ asset('js/curator.js') }}"></script>-->
     

</head>
<body>
    <div id="app">
        <header class="header-top">
            <div class="container text-right">
                <ul class="d-flex justify-content-end">
                    <li>
                        <a href="{{ route('student-activity-center-sac') }}">Students Services</a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="{{ route('main') }}">Covid-19 </a>-->
                    <!--</li>-->
                    <li>
                        <a href="{{url('ugc-autonomous-exam-portal')}}">JNTU Exam Portal</a>
                    </li>
                     <li>
                        <a href="{{url('naac')}}">Naac</a>
                    </li>
                    <li>
                        <a href="{{url('contactus')}}">Contact Us</a>
                    </li>
                </ul>
            </div>
        </header>
        <header class="header-main">
            <div class="container d-flex justify-content-between">
                <div class="logo">
                    <a href="{{ route('main') }}"><img src="{{asset('images/logo.jpg')}}" alt=""></a>
                </div>
                <div class="hm-center align-self-center">
                    <ul class="d-flex flex-wrap ju">
                        <li>
                            <a href="#"> <i class="fa-solid fa-phone"></i>
                                <span>+91-8571280255</span></a>
                        </li>
                        <li>
                            <a href="#"> <i class="fa-solid fa-lock"></i>
                                <span>Moodle Login</span></a>
                        </li>
                        <li>
                            <a href="#"> <i class="fa-solid fa-envelope"></i>
                                <span>admissions@mits.ac.in </span></a>
                        </li>
                    </ul>
                    <div>
                        <lable class="nav-manu-icon"><i class="fa fa-bars manu-icon" aria-hidden="true"></i></lable>
                    </div>
                </div>
            </div>
        </header>
        
        <!--old nav start-->
        <nav class="main-navigation">
            <div class="container">
                <ul class="d-flex justify-content-between">
                    <li class="close-icon">
                        <lable class="nav-close-icon">
                            <i class="fa fa-times manu-icon" aria-hidden="true"></i>
                        </lable>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href="{{url('about-us')}}">About us</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/about-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                            </li>
                            <li class="menu-sec">
                                <ul>
                                    <li> <a href="{{url('administration')}}">Admin</a> </li>
                                    <li> <a href="{{ 'static-pdf/Governing Body Members 2020-21.pdf' ? asset('public/uploads/static-pdf/Governing Body Members 2020-21.pdf') : '' }}">BOG</a></li>
                                    <li class="sub-hover-itam">
                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>
                                        <a href="javascript:void(0)">Accreditations & Affiliations <i class="fa fa-chevron-right manu-right-icon sub2" aria-hidden="true"></i></a> 
            
                                        <ul class="sub-sub-manu-nav">
                                            <li> <a href="{{url('ugc-autonomous-exam-portal')}}">UGC-Autonomous </a> </li>
                                            <li> <a href="#">Approved by AICTE, New Delhi</a> </li>
                                            <li> <a href="#">Affiliated to JNTUA, Ananthapuramu</a> </li>
                                            <li> <a href="{{url('teqip')}}">Teqip-II</a> </li>
                                        </ul>
                                    </li>
                                    <li> <a href="{{url('nirf')}}">NIRF</a> </li>
                                    <li> <a href="{{ 'static-pdf/organogram-MITS.pdf' ? asset('public/uploads/static-pdf/organogram-MITS.pdf') : '' }}">Organogram</a> </li>
                                </ul>    
                            </li>
                        </ul>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href="{{url('admisson')}}">Admissions</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/admission-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                            </li>
                            <li class="menu-sec">
                                <ul>
                                    <li> <a href="{{url('admisson')}}">National Admissions</a> </li>
                                    <li> <a href="{{url('international-admission')}}">International Admissions</a></li>
                                </ul>    
                            </li>
                        </ul>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href="{{ route('main') }}">Academics</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/academis-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                                
                            </li>
                            <li class="menu-sec">
                                <ul>
                                   <li> <a href="{{url('progarmme')}}">Programme</a> </li>
                                    <li class="sub-hover-itam"> 
                                    <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>
                                    <a href='{{url('departments')}}'>Departments <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a>
                                        <ul class="sub-sub-manu-nav">
                                            <li> <a href="#">Civil Engineering </a> </li>
                                            <li> <a href="#">Computer Science & Engineering</a> </li>
                                            <li> <a href="#">Computer Science & Technology</a> </li>
                                            <li> <a href="#">Electronics & Communication Engineering</a> </li>
                                            <li> <a href="#">Electrical & Electronics Engineering</a> </li>
                                            <li> <a href="#">Mechanical Engineering</a> </li>
                                            <li> <a href="#">Management Studies</a> </li>
                                            <li> <a href="#">Computer Applications</a> </li>
                                        </ul>
                                    </li>
                                    <li class="sub-hover-itam">
                                        <!--<i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->
                                        <a href="{{url('ugc-autonomous-exam-portal')}}">UGC Autonomous Exam Portal </a>
                                        <!-- <ul class="sub-sub-manu-nav">-->
                                        <!--    <li> <a href="##">Examination Process </a> </li>-->
                                        <!--    <li> <a href="##">Student Rolls</a> </li>-->
                                        <!--    <li> <a href="##">UG Programmes</a> </li>-->
                                        <!--    <li> <a href="##">PG Programmes</a> </li>-->
                                        <!--    <li> <a href="##">Event Calendar</a> </li>-->
                                        <!--    <li> <a href="##">Contact us</a> </li> -->
                                             
                                        <!--</ul>-->
                                    </li>
                                    <!--<li class="sub-hover-itam">-->
                                    <!--    <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->
                                    <!--    <a href="#">Exam Portals UG & PG <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a>-->
                                    <!--     <ul class="sub-sub-manu-nav">-->
                                    <!--        <li> <a href="#">Notifications </a> </li>-->
                                    <!--        <li> <a href="#">Circulars</a> </li>-->
                                    <!--        <li> <a href="#">Exam Time Tables</a> </li>-->
                                    <!--        <li> <a href="#">Class Time Tables </a> </li>-->
                                    <!--        <li> <a href="#">Academic Syllabus </a> </li>-->
                                    <!--        <li> <a href="#">Academic calendars</a> </li>-->
                                    <!--        <li> <a href="#">Academic Regulations </a> </li>-->
                                    <!--        <li> <a href="#">Vision @ Mission</a> </li>-->
                                    <!--        <li> <a href="#">Results </a> </li>-->
                                    <!--        <li> <a href="#">Formats Downloads (Students</a> </li>-->
                                    <!--        <li> <a href="#">Formats Downloads (Faculty)</a> </li>-->
                                    <!--        <li> <a href="#">Question Papers</a> </li>-->
                                             
                                    <!--    </ul>-->
                                    <!--</li>-->
                                    <li> <a href="{{url('obe')}}">OBE</a> </li>
                                </ul>
                            </li>
                        </ul>  
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href='{{url('placement')}}'>Placements</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/placements-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                                
                            </li>
                            <li class="menu-sec">
                                <ul>
                                    <li class="sub-hover-itam">
                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>
                                         <a href="">Training & Placement Cell <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> 
                                         <ul class="sub-sub-manu-nav">
                                            <li> <a href="{{url('procedure')}}"> Procedure</a> </li>
                                            <li> <a href="{{url('trainingcalender')}}">Training Calender</a> </li>
                                            <li> <a href="{{url('interview-preparation')}}">Interview Preparation</a> </li>
                                            <li> <a href="#">Placement Statistics</a> </li>
                                             <li> <a href="{{url('online-practice-links')}}">Online Practice Links</a> </li>
                                            <li> <a href="{{url('recruiters')}}">Our Recruiters</a> </li>
                                            <li> <a href="#">Contact</a> </li>
                                        </ul>
                                    </li>
                                    <li><a href='{{url('placement')}}'>Placements Portal</a></li>
                                </ul>    
                            </li>
                        </ul>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href='{{url('career')}}'>Careers</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/career-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                                
                            </li> 
                            <li class="menu-sec">
                                <ul>
                                    <li class="sub-hover-itam">
                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>
                                        <a href="{{url('mits-positions-offered')}}">MITS Positions Offered <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> 
                                        <ul class="sub-sub-manu-nav">
                                            <li> <a href="{{url('internationalfaculty')}}">International Faculty </a> </li>
                                            <li> <a href="#">Visiting Faculty</a> </li>
                                            <li> <a href="#">JRF</a> </li>
                                            <li> <a href="{{url('mits-benefits')}}">Benefits</a> </li>
                                            <li> <a href="#">Apply </a> </li>
                                            <li> <a href="{{url('press')}}">Press Release</a> </li>
                                            <li> <a href="###">HR Consultancy </a> </li>
                                            <li> <a href="#">Contact</a> </li>
                                        </ul>
                                    </li>
                                </ul> 
                            </li>
                        </ul>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href='{{url('research')}}'>Research</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/research-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                                
                            </li>
                            <li class="menu-sec">
                                <ul>
                                    <li class="sub-hover-itam">
                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>
                                        <a href="">About Research <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> 
                                        <ul class="sub-sub-manu-nav">
                                            <li> <a href="##"> Sanctioned Research Projects </a> </li>
                                            <li> <a href="##">Patents</a> </li>
                                            <li> <a href="{{url('design')}}">Designs</a> </li>
                                            <li> <a href="{{url('research-publication')}}">Research Publications </a> </li>
                                            <li> <a href="{{ 'static-pdf/Research-Facilities.pdf' ? asset('public/uploads/static-pdf/Research-Facilities.pdf') : '' }}">Research Facilities </a> </li>
                                            <li> <a href="{{url('book-publication')}}">Book Publications</a> </li>
                                            <li> <a href="##">Funded programs-organized </a> </li>
                                            <li> <a href="##">Research Policy</a> </li>
                                            <li> <a href="{{url('ugc-list-of-journals')}}">UGC List of Journals </a> </li>
                                            <li> <a href="#">R&D Univ.circulars</a> </li>
                                            <li> <a href="{{url('mits-benefits')}}">MITS-Benefits(Faculty)</a> </li>
                                            <li> <a href="##">Funding Agencies</a> </li>
                                            <li> <a href="##">Scientific Sites </a> </li>
                                            <li> <a href="{{url('tips')}}">Writing Tips for Projects</a> </li>
                                            <li> <a href="##">SHARP Program</a> </li>
                                            <li> <a href="{{url('code-of-ethics')}}">Code of Ethics</a> </li>
                                             
                                        </ul>
                                    </li> 
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href="{{ route('facilities') }}">Facilities</a>
                         <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/facilities-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                                
                            </li>
                            <li class="menu-sec">
                                <ul>
                                    <li class="sub-hover-itam">
                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>
                                        <a href="">About us <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> 
                                        <ul class="sub-sub-manu-nav">
                                            <li> <a href="#"> Sports </a> </li>
                                            <li> <a href="#">Hostel</a> </li>
                                            <li> <a href="#">Transport</a> </li>
                                            <li> <a href="#">Dispensary </a> </li>
                                            <li> <a href="#">Canteen </a> </li>
                                            <li> <a href="#">Gym</a> </li>
                                            <li> <a href="#">Wi-Fi</a> </li>
                                            <li> <a href="#">Digital Library</a> </li>
                                            <li> <a href="#">Yoga Center </a> </li>
                                            <li> <a href="#">Soft Skills</a> </li>
                                            <li> <a href="#">Language Communication Skills Lab</a> </li>
                                        </ul>
                                    </li>
                                </ul>    
                            </li>
                        </ul>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href="">Add on Programmes</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/add-on-programs-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                                
                            </li>
                            <li class="menu-sec">
                                <ul>
                                    <li class="sub-hover-itam">
                                        <!--<i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->
                                        <a href='{{url('library')}}'>Library</a>
                                        <!--<ul class="sub-sub-manu-nav">-->
                                        <!--    <li> <a href="#">Home</a> </li>-->
                                        <!--    <li> <a href="#">Library Resources</a> </li>-->
                                        <!--    <li> <a href="#">E-Journals</a> </li>-->
                                        <!--    <li> <a href="#">Achievements</a> </li>-->
                                        <!--    <li> <a href="#">Events</a> </li>  -->
                                        <!--    <li> <a href="#">Contact Us</a> </li>  -->
                                        <!--</ul>-->
                                    </li>
                                    <li class="sub-hover-itam">
                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>
                                        <a href='{{url('swc')}}'>SWC <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> 
                                        <ul class="sub-sub-manu-nav">
                                            <!--<li> <a href="#">Home</a> </li>-->
                                            <!--<li> <a href="#">Scholarship Circulars </a> </li>-->
                                            <!--<li> <a href="#">Forms</a> </li>-->
                                            <!--<li> <a href="#">Events </a> </li>-->
                                            <!-- <li> <a href="#">Facilities </a> </li>-->
                                            <!--<li> <a href="#">Awards-Incentives </a> </li>-->
                                            <li> <a href="#"> Student Activity Center (SAC) </a> </li>
                                             <!--<li> <a href="#">Jnana Bhumi Scholarship </a> </li>-->
                                            <li> <a href="https://www.vidyalakshmi.co.in/Students/about-us">Vidya Lakshmi Portal </a> </li>
                                            <!--<li> <a href="#">Contact us </a> </li>-->
                                             
                                        </ul>
                                    </li>
                                    <li class="sub-hover-itam">
                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i> 
                                        <a href="">Cells <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> 
                                        <ul class="sub-sub-manu-nav">
                                            <li> <a href="{{url('paarc-cell')}}">PAARC </a> </li>
                                            <li> <a href="{{url('nss')}}">NSS </a> </li>
                                            <li> <a href="#">NCC </a> </li>
                                            <li> <a href="{{url('icc')}}">ICC </a> </li>
                                            <li> <a href="{{url('wec')}}">WEC </a> </li>
                                            <li> <a href="">IEEE </a> </li>
                                            <li> <a href="{{url('iiic')}}">IIIC </a> </li>
                                            <li> <a href="{{url('ed-cell')}}">ED </a> </li>
                                            <li> <a href="#">ISTE </a> </li>
                                            <li> <a href="{{url('sdc')}}">SDC </a> </li>
                                            <li> <a href="{{url('csi-content')}}">CSI </a> </li>
                                            <li> <a href="#">GRC </a> </li>
                                            <li> <a href="{{url('anti-raging')}}">ANTI-RAGGING </a> </li>
                                            <li> <a href="{{url('minoritycell')}}">MINORITY CELL </a> </li>
                                            <li> <a href="{{url('sc-st-cell')}}">SC/ST Cell </a> </li>
                                            <li> <a href="#">UHV Cell </a> </li>
                                           
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="{{ route('main') }}">Alumni</a>
                                    </li>
                                    <li>
                                        <a href="{{url('gallery')}}">Gallery</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="hover-itam megamenu">
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                        <a href="{{ route('international-relations') }}">International Relations</a>
                         <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/international-relations-menu.jpg') }}"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                                
                            </li>
                            <li class="menu-sec">
                                <ul>
                                    <!--<li class="sub-hover-itam">-->
                                    <!--    <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->
                                    <!--    <a href="">About us <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> -->
                                    <!--    <ul class="sub-sub-manu-nav">-->
                                    <!--        <li> <a href="#">  MoU Internships / Exchange Programs</a> </li>-->
                                    <!--        <li> <a href="#">Fellowships</a> </li>-->
                                    <!--        <li> <a href="#">Global Immersion / Summer / Winter Programs</a> </li>-->
                                    <!--        <li> <a href="#">Events</a> </li>-->
                                    <!--    </ul>-->
                                    <!--</li>-->
                                    <li><a href="#">Udaan</a></li>
                                    <li> <a href="https://sss.mits.ac.in/index.html">S3</a> </li> 
                                </ul>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
        <!--old nav end-->
        <!-- <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <-- Left Side Of Navbar --
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <-- Right Side Of Navbar --
                    <ul class="navbar-nav ms-auto">
                        <-- Authentication Links --
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav> -->

        <main class="">
            @yield('content')
        </main>

        <footer class="footer">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between">
                    <div class="f-about">
                            <h3>About MITS</h3>
                            <p>Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally located on a sprawling 26.17 acre campus on Madanapalle.</p>
                            <p class="link"><i class="fa-solid fa-phone"></i> +91-8571-280255; 280706</p>
                            <p class="link"><i class="fa-solid fa-envelope"></i> info@mits.com</p>
                            <p class="link"><i class="fa-solid fa-location-dot"></i> Chittoor District, Andhra Pradesh, India</p>
                    </div>
                    <div class="f-imlink">
                        <h3>Departments</h3>
                        <ul>
                            <li>
                                <a href="{{ route('main') }}">B.Tech Civil Engineering</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">B.Tech Computer Science</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">B.Tech Mechanical</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">B.Tech Electrical & Electronics</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">MBA</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">MCA</a>
                            </li>
                        </ul>
                    </div>

                    <!--<div class="f-imlink">-->
                    <!--    <h3>New & Media</h3>-->
                    <!--    <ul>-->
                    <!--        <li>-->
                    <!--            <a href="{{ route('about-us') }}">About Us</a>-->
                    <!--        </li>-->
                    <!--        <li>-->
                    <!--            <a href="{{ route('main') }}">Teacher</a>-->
                    <!--        </li>-->
                    <!--        <li>-->
                    <!--            <a href="{{ route('main') }}">Blog</a>-->
                    <!--        </li>-->
                    <!--        <li>-->
                    <!--            <a href="{{ route('events') }}">Events</a>-->
                    <!--        </li>-->
                    <!--       
                    <!--    </ul>-->
                    <!--</div>-->

                    <div class="f-imlink">
                        <h3>Quick Links</h3>
                        <ul>
                            <li>
                                <a href="{{ route('main') }}">Documentation</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Forums</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Language Packs</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Release Status</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Documentation</a>
                            </li>
                        </ul>
                    </div>
                    <div class="f-gtouch">
                        <h3>Get in touch</h3>
                        <p>Enter your email and we'll send you more information.</p>
                        <input type="text" placeholder="Your Email">
                        <button>SUBSCRIBE</button>
                    </div>
                </div>
                <div class="footer-last border-top d-flex justify-content-between">
                    <p class="left">@ 2021 Madanapalle Institute of Technology & Science</p>
                    <div class="f-social">
                        <ul class="d-flex flex-start">
                            <li>Follow US:</li>
                            <li>
                                <a href="https://www.facebook.com/MITSCOLLEGEMPL" target="_blank">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#" target="_blank">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/mits_mpl/?hl=en" target="_blank">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/c/MadanapalleInstituteofTechnologyScience" target="_blank">
                                    <i class="fa fa-youtube-play" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://in.linkedin.com/school/madanapalle-institute-of-technology-&-science/" target="_blank">
                                   <i class="fa fa-linkedin" aria-hidden="true"></i> 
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
        (function($) {
            $.fn.inputFilter = function(callback, errMsg) {
                return this.on("input keydown keyup mousedown mouseup select contextmenu drop focusout", function(e) {
                if (callback(this.value)) {
                    // Accepted value
                    if (["keydown","mousedown","focusout"].indexOf(e.type) >= 0){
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
        
        $(document).ready(function() {
            $("a.iframe").fancybox();
            $('[data-fancybox="customer-speak"]').fancybox({
                thumbs : {
                    autoStart : true
                },
                buttons : [
                    'zoom',
                    'close'
                ]
            });
            
        });
    </script>
    
    @yield('scripts')
</body>
</html>
