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


    <script src="{{ asset('js/custom-js.js') }}"></script>
</head>
<body>
    <div id="app">
        <header class="header-top">
            <div class="container text-right">
                <ul class="d-flex justify-content-end">
                    <li>
                        <a href="{{ route('career') }}">Careers</a>
                    </li>
                    <li>
                        <a href="{{ route('research') }}">Research</a>
                    </li>
                    <li>
                        <a href="{{ route('library') }}">Library</a>
                    </li>
                    <li>
                        <a href="{{ route('main') }}">Alumni</a>
                    </li>
                    <li>
                        <a href="{{ route('gallery') }}">Gallery</a>
                    </li>
                    <li>
                        <a href="{{ route('main') }}">Covid-19 </a>
                    </li>
                    <li>
                        <a href="{{ route('contact-us') }}">Contact Us</a>
                    </li>
                </ul>
            </div>
        </header>
        <header class="header-main">
            <div class="container d-flex justify-content-between">
                <div class="logo">
                    <a href="{{ route('main') }}"><img src="images/logo.jpg" alt=""></a>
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
        <nav class="main-navigation">
            <div class="container">
                
                <ul class="d-flex justify-content-between">
                    <li class="close-icon"><lable class="nav-close-icon"><i class="fa fa-times manu-icon" aria-hidden="true"></i></lable></li>
                    <li>
                        <a href="{{ route('about-us') }}">About us</a>
                    </li>
                    <li>
                        <a href="{{ route('admissions') }}">Admissions</a>
                    </li>
                    <li>
                        <a href="{{ route('main') }}">Academics</a>
                    </li>
                    <li>
                        <a href="{{ route('exam-portals-ugpg') }}">Exam Portal</a>
                    </li>
                    <li>
                        <a href="{{ route('placements') }}">Placements</a>
                    </li>
                    <li>
                        <a href="{{ route('student-activity-center-sac') }}">Students Services</a>
                    </li>
                    <li>
                        <a href="{{ route('facilities') }}">Facilities</a>
                    </li>
                    <li>
                        <a href="{{ route('international-relations') }}">International Relations</a>
                    </li>
                </ul>
            </div>
        </nav>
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
                        <h3>Important Link</h3>
                        <ul>
                            <li>
                                <a href="{{ route('main') }}">Web Design</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Apps Developer</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Graphic Design</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">PHP Tranning</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">IOS Developer</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">App Design</a>
                            </li>
                        </ul>
                    </div>

                    <div class="f-imlink">
                        <h3>New & Media</h3>
                        <ul>
                            <li>
                                <a href="{{ route('about-us') }}">About Us</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Teacher</a>
                            </li>
                            <li>
                                <a href="{{ route('main') }}">Blog</a>
                            </li>
                            <li>
                                <a href="{{ route('events') }}">Events</a>
                            </li>
                            <li>
                                <a href="{{ route('gallery') }}">Gallery</a>
                            </li>
                        </ul>
                    </div>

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
                                <a href="#">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-google-plus-g"></i>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa-brands fa-skype"></i>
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
