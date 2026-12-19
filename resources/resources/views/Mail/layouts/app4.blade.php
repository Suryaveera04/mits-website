<!doctype html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Madanapalle Institute of Technology & Science | Deemed to be University</title>
<!-- Tells Google the preferred site name -->
<meta name="description" content="Madanapalle Institute of Technology & Science (MITS) – Deemed to be University, A Place for Learning, Expression, Discourse & Innovation.">
<meta name="application-name" content="Madanapalle Institute of Technology & Science - Deemed to be University">
<link rel="canonical" href="{{ url()->current() }}">
<!-- Open Graph title (used by Google, Facebook, etc.) -->
<meta property="og:site_name" content="Madanapalle Institute of Technology & Science - Deemed to be University">
<meta property="og:title" content="Madanapalle Institute of Technology & Science - Deemed to be University">
    <style>
        /* Overlay */
        #popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6); /* Semi-transparent overlay */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            visibility: hidden; /* Hidden by default */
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
            max-width: 100%; /* Ensures image is responsive */
            max-height: 100%; /* Keeps image within the popup */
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
            background: #cc0000; /* Darker red on hover */
        }

        /* Show Popup */
        #popup-overlay.show {
            visibility: visible;
            opacity: 1;
        }
    </style>

    <!-- CSRF Token -->

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" href="{{ asset('images/mits-favicon.png') }}">  

    <title>  Madanapalle Institute of Technology & Science - Deemed to be University</title>



    <!-- Scripts -->

    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- <script async="" defer="defer" src="//platform.instagram.com/en_US/embeds.js"></script> -->


    <!-- Fonts -->

    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <link href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" rel="stylesheet"/>

    <!-- Styles -->

    

    <link rel="stylesheet" href=

"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <script src="https://www.google.com/recaptcha/api.js" 

            async defer></script>

    

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    <link href="//cdn.curator.io/1.3/css/curator.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;1,100;1,200;1,300;1,400;1,500&display=swap" rel="stylesheet">



    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/panzoom.css" />

    

    <script  src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44="  crossorigin="anonymous"></script>

    

    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>



  <!--  <script defer src="https://cdn.boomcdn.com/libs/owl-carousel/2.2.1/owl.carousel.min.js"></script> -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/owl.carousel.min.js" integrity="sha512-lo4YgiwkxsVIJ5mex2b+VHUKlInSK2pFtkGFRzHsAL64/ZO5vaiCPmdGP3qZq1h9MzZzghrpDP336ScWugUMTg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    

    <script src="https://kit.fontawesome.com/498abd5d71.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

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
      right: -50px; /* Slide-in from right */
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
.header-top li:after{ display:none; }
nav.main-navigation li:after{ display:none; }

 /* .header-top > .container > ul > li > a {
        font-size: 13px !important;
        padding: 0px 0px !important;
        line-height: 1.4;
    } */


 /* .header-top ul {
    gap: 0;
}


.header-top ul li {
    position: relative;
    margin-right: 0px;
    padding-right: 0px;
} */
/* =========================================
   MITS CLEAN PROFESSIONAL NAVIGATION
========================================= */

/* ===== MITS PREMIUM NAVIGATION FIX ===== */

:root{
  --mits-primary:#7b1237;
  --mits-primary-dark:#5e0d29;
  --mits-gold:#d4a017;
  --text-dark:#1f2937;
  --text-light:#6b7280;
  --white:#ffffff;
}

/* HEADER */
header.header-main{
  position: sticky;
  top: 0;
  z-index: 9999;
  background:#fff;
  box-shadow:0 2px 10px rgba(0,0,0,0.06);
  border-bottom:1px solid rgba(0,0,0,0.05);
}

header.header-main .container{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:15px;
  padding:10px 0;
}

header.header-main .logo img{
  max-height:68px;
  width:auto;
}

/* TOP BUTTONS */
.hm-center ul{
  display:flex;
  align-items:center;
  gap:8px;
  margin:0;
  padding:0;
  flex-wrap:nowrap;
}

.hm-center ul li{
  list-style:none;
}

.hm-center ul li a{
  display:flex;
  align-items:center;
  gap:6px;
  background:var(--mits-primary);
  color:#fff;
  padding:8px 14px;
  border-radius:50px;
  text-decoration:none;
  font-size:13px;
  font-weight:600;
  transition:0.3s;
  white-space:nowrap;
}

.hm-center ul li a:hover{
  background:var(--mits-primary-dark);
  transform:translateY(-1px);
}

.hm-center ul li a i{
  font-size:12px;
  color:#fff;
}

/* MOBILE MENU BUTTON */
.nav-manu-icon{
  width:42px;
  height:42px;
  border-radius:10px;
  background:var(--mits-primary);
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  cursor:pointer;
  transition:0.3s;
}

.nav-manu-icon:hover{
  background:var(--mits-primary-dark);
}

/* MAIN NAVIGATION */
nav.main-navigation{
  background:#fff;
  border-top:1px solid rgba(0,0,0,0.05);
  border-bottom:1px solid rgba(0,0,0,0.06);
}

nav.main-navigation .container > ul{
  display:flex;
  align-items:center;
  justify-content:center;
  flex-wrap:nowrap;
  gap:2px;
  margin:0;
  padding:0;
}

nav.main-navigation ul li{
  list-style:none;
  position:relative;
}

nav.main-navigation .container > ul > li > a{
  display:flex;
  align-items:center;
  gap:5px;
  color:var(--text-dark);
  text-decoration:none;
  padding:15px 12px;
  font-size:13px;
  font-weight:700;
  position:relative;
  transition:0.3s;
  white-space:nowrap;
}

/* HOVER */
nav.main-navigation .container > ul > li > a:hover{
  color:var(--mits-primary);
}

/* UNDERLINE EFFECT */
nav.main-navigation .container > ul > li > a::after{
  content:"";
  position:absolute;
  left:12px;
  right:12px;
  bottom:8px;
  height:2px;
  background:var(--mits-primary);
  transform:scaleX(0);
  transition:0.3s;
}

nav.main-navigation .container > ul > li > a:hover::after{
  transform:scaleX(1);
}

/* SUBMENU ICON FIX */
.manu-right-icon{
  font-size:11px;
  position:relative;
  top:1px;
  margin-left:3px;
}

/* DROPDOWN */
.sub-manu-nav,
.sub-sub-manu-nav{
  background:#fff;
  border-radius:12px;
  border:1px solid rgba(0,0,0,0.08);
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
  overflow:hidden;
}

.sub-manu-nav a,
.sub-sub-manu-nav a{
  padding:10px 15px;
  display:block;
  color:var(--text-dark);
  text-decoration:none;
  transition:0.2s;
}

.sub-manu-nav a:hover,
.sub-sub-manu-nav a:hover{
  background:rgba(123,18,55,0.06);
  color:var(--mits-primary);
  padding-left:18px;
}

/* MOBILE FIX */
@media(max-width:991px){

  .hm-center{
    display:none;
  }

  nav.main-navigation{
    display:none;
  }

  /* prevents duplicate hamburger */
  .mobile-nav-toggler,
  .navbar-toggler{
    display:none !important;
  }

}

/* LARGE SCREEN FIX */
@media(min-width:1200px){

  nav.main-navigation .container{
    max-width:1320px;
  }

  nav.main-navigation .container > ul > li > a{
    padding:15px 10px;
    font-size:12.5px;
  }

}


/* .header-top ul li{
    padding-right: -25px;
    margin-right: -25px;
} */

/* .header-top ul {
    gap: 5px;
}

.header-top ul li a {
    padding: 3px 4px;
    font-size: 13px;
} */
.nav-highlight {
    background-color: #0e289c;
    color: #fff !important;

    padding: 8px 16px;      /* good spacing */
    border-radius: 4px;     /* 🔥 small radius = box shape */

    font-weight: 600;
    display: inline-block;

    line-height: 1.4;
    letter-spacing: 0.3px;

    white-space: nowrap;    /* prevent wrapping */

    text-decoration: none;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);

    transition: all 0.3s ease;
}

/* Hover */
.nav-highlight:hover {
    background-color: #091d6e;
    color: #fff;
}


        </style>

        
</head>

<body>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-J9BB0FB83B"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-J9BB0FB83B');
    </script>
 <!-- Popup -->
 <!-- <div id="popup-overlay">
        <div id="popup-content">
            <button id="popup-close">&times;</button>
<a href="https://mits.ac.in/admission-form" target="_blank"> <img src="https://mits.ac.in/mitsuniversity.jpg" alt="Popup Image"></a>

        </div>
    </div>  -->
<script type="text/javascript">
                var npf_d = '[https://admission.mits.ac.in';]https://admission.mits.ac.in';
                var npf_c = '6939';
                var npf_m = '1';
                var s = document.createElement("script");
                s.type = "text/javascript";
                s.async = true;
                s.src = "https://track.nopaperforms.com/js/track.js";
                document.body.appendChild(s);
    </script>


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

     <a href="https://mits.ac.in/enquiryform" target="_blank" class="sticky-vertical-btn" id="stickyBtn">
            Admission Enquiry Form
        </a>

        <!-- <a href="https://mits.ac.in/admission-form" target="_blank" class="sticky-vertical-btn" id="stickyBtn">
            Admissions
        </a> -->

        <!-- <script>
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
        </script> -->

        <script>
    window.addEventListener('load', () => {
        const stickyBtn = document.getElementById('stickyBtn');
        if (stickyBtn) {
            stickyBtn.classList.add('sticky-loaded');
        }
    });
</script>

    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');

        fbq('init', '115841382102834');
        fbq('track', 'PageView');
    </script>

    <noscript>
        <img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=115841382102834&ev=PageView&noscript=1" />
    </noscript>
    <!-- End Meta Pixel Code -->

<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "CollegeOrUniversity",
 "name": "MITS Madanapalle",
 "url": "https://mits.ac.in",
 "logo": "https://mits.ac.in/assets/images/logo.png",
 "address": {
   "@type": "PostalAddress",
   "addressLocality": "Madanapalle",
   "addressRegion": "Andhra Pradesh",
   "addressCountry": "India"
 }
}
</script>

    <div id="app">

        

        <header class="header-top">

            <div class="container text-right">

                <ul class="d-flex justify-content-end">

                    <!--<li>-->

                    <!--    <a href="{{ url('student-activity-center-sac') }}">Students Services</a>-->

                    <!--</li>-->

                    <!--<li>-->

                    <!--    <a href="{{ url('main') }}">Covid-19 </a>-->

                    <!--</li>-->

                    <!--<li>-->

                    <!--    <a href="{{url('jntua-exam-potal')}}">JNTU Exam Portal</a>-->

                    <!--</li>-->

                      <!-- <li>

                        <a href="https://mits.ac.in/ugc-autonomous" target="_blank" aria-label="Mits">Autonomous Institution Website</a>

                    </li> -->

                    <li>
    <a href="https://mits.ac.in/ugc-autonomous" 
       target="_blank" 
       aria-label="Mits"
       class="nav-highlight">
        &nbsp;Autonomous Institution Website&nbsp;
    </a>
</li>


                    <!-- <li>
    <a href="https://mits.ac.in/ugc-autonomous"
       target="_blank"
       aria-label="Mits"
       style="color: #191970;"><b>Autonomous Institution Website</b>
       
    </a>
</li> -->

                    <li style="list-style:none;">
        <a href="{{url('radio-90')}}" style="text-decoration:none; color:#8b0000; font-size:14px; padding:0 8px;">
            MITS Radio 90.8 CRS
        </a>
    </li>

    <li style="list-style:none; color:#999;">|</li>

    <li style="list-style:none;">
        <a href="{{url('naac')}}" style="text-decoration:none; color:#8b0000; font-size:14px; padding:0 8px;">
            NAAC
        </a>
    </li>
    <li style="list-style:none; color:#999;">|</li>

    <li style="list-style:none;">
        <a href="{{url('nirf')}}" style="text-decoration:none; color:#8b0000; font-size:14px; padding:0 8px;">
            NIRF
        </a>
    </li>
                     <li style="list-style:none; color:#999;">|</li>

    <li style="list-style:none;">
        <a href="https://mits.ac.in/affiliations-accreditations" style="text-decoration:none; color:#8b0000; font-size:14px; padding:0 8px;">
            Accreditations & Rankings
        </a>
    </li>

    <li style="list-style:none; color:#999;">|</li>

    <li style="list-style:none;">
        <a href="{{url('psd')}}" style="text-decoration:none; color:#8b0000; font-size:14px; padding:0 8px;">
            Public Self Disclosures
        </a>
    </li>

    <li style="list-style:none; color:#999;">|</li>

    <li style="list-style:none;">
        <a href="{{url('contactus')}}" style="text-decoration:none; color:#8b0000; font-size:14px; padding:0 8px;">
            Contact Us
        </a>
    </li>
                </ul>

            </div>

        </header>

        

        <header class="header-main">

            <div class="container d-flex justify-content-between">

                <div class="logo">

                    <a href="{{url('/')}}" aria-label="Mits"><img src="{{asset('images/logomits11.jpg')}}" alt="MITS"></a>


                    <!-- <a href="{{url('/')}}" aria-label="Mits"><img src="{{asset('images/logo-1.jpg')}}" alt="MITS"></a> -->

                </div>

                <!-- <div class="hm-center align-self-center">

                    <ul class="d-flex flex-wrap ju">

                        <li>

                            <a href="tel:+91-08571280255" aria-label="Mits"> <i class="fa-solid fa-phone"></i>

                                <span>+91- 7330803555 / 7330852555</span></a>

                        </li>

                        <li>

                            <a href="http://20.0.121.215/login/index.php" aria-label="Mits"> <i class="fa-solid fa-lock"></i>

                                <span>Moodle Login</span></a>

                        </li>

                        <li>

                            <a href="mailto:admissions@mits.ac.in" aria-label="Mits"> <i class="fa-solid fa-envelope"></i>

                                <span>admissions@mits.ac.in </span></a>

                        </li>

                        <li>

                            <a href="https://mits.ac.in/search" target="_blank" aria-label="Mits"> <i class="fa fa-search"></i>

                                <span>Search </span></a>

                        </li>



                    </ul>

                    <div>

                        <lable class="nav-manu-icon"><i class="fa fa-bars manu-icon" aria-hidden="true"></i></lable>

                    </div>

                </div> -->

                <div class="hm-center align-self-center">

    <ul class="top-action-menu">

        <li>
            <a href="tel:+917330803555" aria-label="Call MITS">
                <i class="fa-solid fa-phone"></i>
                <span>Contact</span>
            </a>
        </li>

        <li>
            <a href="http://20.0.121.215/login/index.php" target="_blank" aria-label="Moodle Login">
                <i class="fa-solid fa-lock"></i>
                <span>Moodle</span>
            </a>
        </li>

        <li>
            <a href="mailto:admissions@mits.ac.in" aria-label="Admissions">
                <i class="fa-solid fa-envelope"></i>
                <span>Admissions</span>
            </a>
        </li>

        <li>
            <a href="https://mits.ac.in/search" target="_blank" aria-label="Search">
                <i class="fa fa-search"></i>
                <span>Search</span>
            </a>
        </li>

    </ul>

</div>

<div class="nav-manu-icon">
    <i class="fa fa-bars manu-icon" aria-hidden="true"></i>
</div>

            </div>

        </header>
        <!-- <h6 style="text-align: left; width: 100%; color:#990000"><marquee><b>MITS has secured NIRF India Ranking 2024 in the band 201 to 300.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;National IP Yatra Workshop on 21st & 22nd March 2025.</b></marquee></h6> -->

        <!-- <h5 style="text-align: left; width: 100%; color:#990000"><marquee><b>Madanapalle Institute of Technology & Science is now MITS Deemed to be University. </b></marquee></h5> -->
<style>
  .marquee {
    overflow: hidden;
    white-space: nowrap;
    background: transparent;
  }

  .marquee-content {
    display: inline-block;
    padding-left: 100%;
    animation: scroll-left 125s linear infinite;
    color: #990000;   /* red like your previous code */
    font-size: 18px;  /* increased font size */
    font-weight: bold;
  }

  .marquee:hover .marquee-content {
    animation-play-state: paused;
  }

  @keyframes scroll-left {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
  }

  .result-link {
    color: #990000;
    text-decoration: none;
  }

  .result-link:hover {
    color: blue;
    text-decoration: underline;
  }

  .new-icon {
    width: 30px;
    height: 20px;
    vertical-align: middle;
  }
</style>

<div class="marquee">
  <div class="marquee-content">
    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>
    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="MITS" />
    MITSUCET Results 2026 are now live - Click here to check the Results on

    <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link"><b>Link 1</b></a>

    &nbsp;|&nbsp;

    <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link"><b>Link 2</b></a>

    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;

    
  </div>
</div>
<!-- <style>
  .result-link {
    color: #990000;
    text-decoration: none;
  }

  .result-link:hover {
    color: blue;
    text-decoration: underline;
  }
</style>
<h5 style="text-align:left; width:100%; color:#990000; white-space:nowrap; overflow:hidden;">
  <marquee behavior="scroll" direction="left" scrollamount="4"  >
    <b>
      <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />
      MITSUCET Results 2026 are now live - Click here to check the Results on 
      
      <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link">
        <b>Link 1</b>
      </a>

      &nbsp;|&nbsp;

      <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link">
       <b>Link 2</b>
      </a>
    </b>
&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
    <b>
      <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />
      MITSUCET Results 2026 are now live - Click here to check the Results on
      
      <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link">
        <b>Link 1</b>
      </a>

      &nbsp;|&nbsp;

      <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link">
       <b>Link 2</b>
      </a>
    </b>
    &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
    <b>
      <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />
      MITSUCET Results 2026 are now live - Click here to check the Results on
      
      <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link">
        <b>Link 1</b>
      </a>

      &nbsp;|&nbsp;

      <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link">
       <b>Link 2</b>
      </a>
    </b>
     &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
    <b>
      <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />
      MITSUCET Results 2026 are now live - Click here to check the Results on
      
      <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link">
        <b>Link 1</b>
      </a>

      &nbsp;|&nbsp;

      <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link">
       <b>Link 2</b>
      </a>
    </b>
     &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
    <b>
      <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />
      MITSUCET Results 2026 are now live - Click here to check the Results on
      
      <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link">
        <b>Link 1</b>
      </a>

      &nbsp;|&nbsp;

      <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link">
       <b>Link 2</b>
      </a>
    </b>
     &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
    <b>
      <img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />
      MITSUCET Results 2026 are now live - Click here to check the Results on
      
      <a href="http://117.250.201.144/results/index.html" target="_blank" class="result-link">
        <b>Link 1</b>
      </a>

      &nbsp;|&nbsp;

      <a href="http://74.235.98.35/results/index.html" target="_blank" class="result-link">
       <b>Link 2</b>
      </a>
    </b>
  </marquee>
</h5> -->

        <!--old nav start-->

        

        <nav class="main-navigation">

            <div class="container">

                <ul class="d-flex flex-wrap">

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

                                <div class="image"><img src="https://mits.ac.in/assets/images/mits-about-menu.jpg" alt="About"></div>

                                <div class="desc">

                                    <p>
                        Madanapalle Institute of Technology & Science - Deemed to be University is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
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
                                            <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>  </a> 

            

                                    <ul class="sub-sub-manu-nav">

                                    <li> <a href="https://mits.ac.in/vice-chancellor">Vice Chancellor </a> </li><br>
                                    <li> <a href="#"> </a> </li>
                                    <li> <a href="https://mits.ac.in/registrar">Registrar</a> </li><br>
                                    <li> <a href="#"> </a> </li>
                                    <li> <a href="#">Additional Registrar</a> </li><br>
                                    <li> <a href="#"> </a> </li>
                                    <li> <a href="https://mits.ac.in/controller-of-examinations">Controller of Examinations</a> </li>
                                    <li> <a href="#"> </a> </li>
                                    <li> <a href="https://mits.ac.in/ombudsperson">Ombudsperson</a> </li>

                                    </ul>

                                    </li>

                                    <li> <a href="https://mits.ac.in/deans" aria-label="Mits">Deans</a> </li>
                                     <li> <a href="https://mits.ac.in/departmentheads" aria-label="Mits">Department Heads</a> </li>


                                    <li> <a href="https://mits.ac.in/mits-minutes-ec" target="_blank" aria-label="Mits">Executive Council</a></li>
                                    <li> <a href="https://mits.ac.in/mits-minutes-ac" target="_blank" aria-label="Mits">Academic Council</a></li>
                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/MITS-DTBU-BOS-AY(2025-2026).pdf" target="_blank" aria-label="Mits">BoS</a> </li>
                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/Organogram%20-%20MITS%20Deemed%20to%20be%20University.pdf" target="_blank" aria-label="Mits">Organogram</a></li>


                                    <!-- <li> <a href="{{ 'static-pdf/Governing Body Members 2020-21.pdf' ? asset('public/uploads/static-pdf/BoG.pdf') : '' }}" target="_blank" aria-label="Mits">BOG</a></li> -->

                                    <!-- <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                        <a href="{{url('affiliations')}}" aria-label="Mits">Accreditations & Affiliations </a>  -->

            

                                        <!--<ul class="sub-sub-manu-nav">-->

                                        <!--    <li> <a href="{{url('ugc-autonomous-exam-portal')}}">UGC-Autonomous </a> </li>-->

                                        <!--    <li> <a href="#">Approved by AICTE, New Delhi</a> </li>-->

                                        <!--    <li> <a href="#">Affiliated to JNTUA, Ananthapuramu</a> </li>-->

                                        <!--    <li> <a href="{{url('teqip')}}">Teqip-II</a> </li>-->

                                        <!--</ul>-->

                                    <!-- </li> -->

                                    <!-- <li> <a href="{{url('nirf')}}" aria-label="Mits">NIRF</a> </li> -->



                                    <!-- <li> <a href="{{ 'static-pdf/Organogram - MITS Deemed to be University.pdf' ? asset('public/uploads/static-pdf/Organogram - MITS Deemed to be University.pdf') : '' }}" aria-label="Mits">Organogram</a> </li> -->

                                    <li> <a href="{{url('mandatory-disclosures')}}">Mandatory Disclosures</a> </li>

                                </ul>    

                            </li>

                        </ul>

                    </li>

                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="https://admission.mits.ac.in"><img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />Admissions 2026</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="https://mits.ac.in/assets/images/DSC_5775.JPG" alt="Admissions"></div>

                                <div class="desc">

                                    <p>

                                        Madanapalle Institute of Technology & Science - Deemed to be Universityis established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.

                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <!-- <li> <a href="{{url('admisson')}}" aria-label="Mits">National Admissions</a> </li> -->
                                <li class="sub-hover-itam"> 

                                    <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                    <a href='#' aria-label="Mits">Programmes Offered 

                                    <!-- <i class="fas fa-chevron-right"></i> -->

                                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> 

                                    </a>

                                        <ul class="sub-sub-manu-nav">

                                                <li> <a href="https://mits.ac.in/ugprogrammes">Under Graduate </a> </li>
<li> <a href="##"> </a> </li>
                                          <li> <a href="https://mits.ac.in/pgprogrammes">Post Graduate </a> </li>
<li> <a href="##"> </a> </li>
                                          <li> <a href="https://mits.ac.in/public/uploads/static-pdf/PhD_Notification_MITS1.pdf" target="_blank">Ph.D. </a> </li>

                                        </ul>

                                    </li>
                                    <li class="sub-hover-itam"> 

                                    <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                    <!-- <a href='{{url('admisson')}}' aria-label="Mits">Admission Procedure -->
                                        <a href="https://admission.mits.ac.in/" aria-label="Mits">Admission Procedure

                                    <!-- <i class="fas fa-chevron-right"></i> -->

                                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> 

                                    </a>

                                        <ul class="sub-sub-manu-nav">

                                                <li> <a href="https://admission.mits.ac.in/">National Admissions </a> </li>
<li> <a href="##"> </a> </li>
                                          <li> <a href="https://admission.mits.ac.in/">International Admissions </a> </li>

                                        </ul>

                                    </li>
                                    <!-- <li> <a href="{{url('international-admission')}}" aria-label="Mits">Admission Procedure</a></li> -->

                                </ul>    

                            </li>

                        </ul>

                    </li>

                    <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="javascript:void(0);" aria-label="Mits">Academics</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="https://mits.ac.in/assets/images/DSC_5718.JPG" alt="Academics"></div>

                                <div class="desc">

                                    <p>

                                        Madanapalle Institute of Technology & Science - Deemed to be University is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.

                                    </p>

                                </div>

                                

                            </li>

                            <li class="menu-sec">

                                <ul>

                                      <li class="sub-hover-itam">

                                         

                                     <a href="{{url('ugc-autonomous-exam-portal')}}">Schools <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> </a>

                                         <ul class="sub-sub-manu-nav">

                                          <li> <a href="https://mits.ac.in/school-of-engineering">School of Engineering<br> (CE, EEE, ME, ECE, Bioinformatics) </a> </li>

                                          <li> <a href="https://mits.ac.in/school-of-computing">School of Computing <br>(CSE, CSE-DS, CSE-CS, BCA, MCA)</a> </li>

                                          <li> <a href="https://mits.ac.in/school-of-management">School of Management Studies<br>(BBA, MBA)</a> </li>

                                           <li> <a href="https://mits.ac.in/school-of-artificial-intelligence">School of AI & ML <br>(AI and ML, AI, AI and Robotics)</a> </li>

                                       
                                             

                                        </ul>

                                  </li>

                                      <!--<li class="sub-hover-itam"> 

                                    <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                    <a href='{{url('departments')}}' aria-label="Mits">Departments &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    <i class="fas fa-chevron-right"></i>

                                         <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> 

                                    </a>

                                        <ul class="sub-sub-manu-nav">

                                            @php

$department = App\Models\Department::where('showTabOne', 1)->orderBy('order')->get();

                                            

                                            @endphp

                                            

                                            @foreach($department as $data)

                                            <li> <a href="{{ url('/department/' . $data->id) }}" aria-label="Mits">{{$data->mainTitle}} </a> </li>

                                            

                                           @endforeach

                                        </ul>

                                    </li>-->

                                    <!--<li class="sub-hover-itam">-->

                                        <!--<i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->

                                    <!--    <a href="{{url('ugc-autonomous-exam-portal')}}">UGC Autonomous Exam Portal </a>-->

                                        <!-- <ul class="sub-sub-manu-nav">-->

                                        <!--    <li> <a href="##">Examination Process </a> </li>-->

                                        <!--    <li> <a href="##">Student Rolls</a> </li>-->

                                        <!--    <li> <a href="##">UG Programmes</a> </li>-->

                                        <!--    <li> <a href="##">PG Programmes</a> </li>-->

                                        <!--    <li> <a href="##">Event Calendar</a> </li>-->

                                        <!--    <li> <a href="##">Contact us</a> </li> -->

                                             

                                        <!--</ul>-->

                                    <!--</li>-->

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

                                    <!-- <li> <a href="{{url('obe')}}" aria-label="Mits">Basic Sciences & Humanities</a> </li> -->



<li class="sub-hover-itam"> 

                                    <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                    <a href='https://mits.ac.in/academic-regulations' aria-label="Mits">Academic Regulations

                                    <!-- <i class="fas fa-chevron-right"></i> -->

                                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> 

                                    </a>

                                        <ul class="sub-sub-manu-nav">

                                                <li> <a href="https://mits.ac.in/academic-regulations">Under Graduate </a> </li>
<li> <a href="##"> </a> </li>
                                          <li> <a href="https://mits.ac.in/academic-regulations">Post Graduate </a> </li>

                                        </ul>

                                    </li>



                                    <!-- <li> <a href="{{url('obe')}}" aria-label="Mits">Academic Regulations</a> </li> -->

                                    <li> <a href="https://mits.ac.in/academic-calenders" aria-label="Mits">Academic Calendars</a> </li>

                                    <li> <a href="https://mits.ac.in/academic-syllabus" aria-label="Mits">Curriculum</a> </li>
                                    <li> <a href="https://mits.ac.in/university-exam" aria-label="Mits">Examinations</a> </li>

                                    <li> <a href="{{url('obe')}}" aria-label="Mits">OBE</a> </li>
                                     <li> <a href="https://mits.ac.in/faculty-information" target="_blank" aria-label="Mits">Faculty</a> </li>
                                    <!-- <li> <a href="https://mits.ac.in/assets/pdf/admin/DTBU Faculty List 2025-26.pdf" target="_blank" aria-label="Mits">Faculty</a> </li> -->
                                    <li> <a href="https://mits.ac.in/mentorship" aria-label="Mits">Mentoring</a> </li>

                                    <!-- <li> <a href="{{url('nptel')}}" aria-label="Mits">Swayam NPTEL</a> </li>

                                    <li> <a href="{{url('teaching-center')}}" aria-label="Mits">Teaching & Learning Centre</a> </li>

                                    <li> <a href="{{url('ibm')}}" aria-label="Mits">IBM</a> </li> -->

                                </ul>

                            </li>

                        </ul>  

                    </li>

                     <!-- <li class="hover-itam megamenu">
   
                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="javascript:void(0);" aria-label="Mits">Departments</a>
                        <ul class="sub-manu-nav megamenu-body">
                            <li class="image-desc">
                                <div class="image"><img src="{{ asset('images/admission-menu.jpg') }}" alt="Departments"></div>
                                <div class="desc">
                                    <p>
                                        Madanapalle Institute of Technology & Science - Deemed to be University is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>
                                </div>
                            </li>
                            <li class="menu-sec">
                        <ul>
                            <li><a href="https://mits.ac.in/department/6" aria-label="Mits">Civil Engineering </a> </li>
                            <li> <a href="https://mits.ac.in/schoolofcomputers.html" aria-label="Mits">School of Computers
                             <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>
                            
                            <ul class="sub-sub-manu-nav">
                            <li> <a href="#" aria-label="Mits"> </a> </li>
                            <li> <a href="#" aria-label="Mits"> </a> </li>
                            
                            <li> <a href="https://mits.ac.in/department/9" aria-label="Mits">Computer Science & Engineering </a> </li>
                            <li> <a href="https://mits.ac.in/department/4" aria-label="Mits">Computer Science & Technology </a> </li>
                            <li> <a href="https://mits.ac.in/department/28" aria-label="Mits">Computer Science & Engineering <br> (Artificial Intelligence) </a> </li>
                            <li> <a href="https://mits.ac.in/department/26" aria-label="Mits">Computer Science & Engineering <br> (Data Science) </a> </li>
                            <li> <a href="https://mits.ac.in/department/27" aria-label="Mits">Computer Science & Engineering <br> (Cyber Security) </a> </li>
                            <li> <a href="https://mits.ac.in/cse-ai-ml" target="_blank" aria-label="Mits">
                                
                            Computer Science and Engineering (Artificial Intelligence and Machine Learning) & Computer Science and Engineering <br>(Networks)
                             </a> </li>
                            
                            </a> </li></ul>
                            
                            <li> <a href="https://mits.ac.in/electronics-communication-engineering" aria-label="Mits">Electronics &amp; Communication Engineering </a> </li>
                            <li> <a href="https://mits.ac.in/department/11" aria-label="Mits">Electrical &amp; Electronics Engineering </a> </li>
                            <li> <a href="https://mits.ac.in/department/8" aria-label="Mits">Mechanical Engineering </a> </li>
                            <li> <a href="https://mits.ac.in/basic-sciences-humanities" aria-label="Mits">Basic Sciences &amp; Humanities </a> </li>
                            <li> <a href="https://mits.ac.in/department/5" aria-label="Mits">Management Studies </a> </li>
                            <li> <a href="https://mits.ac.in/department/18" aria-label="Mits">Computer Applications </a> </li>
                            </ul>    
                            </li>
                        </ul>
                    </li>  -->

                    

                    <!-- <li class="hover-itam ">

                        <a href="{{url('ugc-autonomous-exam-portal')}}" aria-label="Mits">Exam Portal</a>                        

                    </li> -->

                    <li class="hover-itam megamenu">

                        <!-- <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> -->

                        <a href='https://mits.ac.in/placement' aria-label="Mits">Placements</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="https://mits.ac.in/assets/images/DSC_5771.JPG" alt="Placements"></div>

                                <div class="desc">

                                    <p>

                                        Madanapalle Institute of Technology & Science - Deemed to be University is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.

                                    </p>

                                </div>

                                

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i> 

                                         <a href="https://mits.ac.in/placement" aria-label="Mits">Training & Placement   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                 

                                    <i class="fas fa-chevron-right"></i>

                                            <!-- <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> -->

                                        </a> 

                                         <ul class="sub-sub-manu-nav">

                                            <li> <a href="{{url('procedure')}}" aria-label="Mits"> Procedure</a> </li>

                                            <li> <a href="{{url('trainingcalender')}}" aria-label="Mits">Training Calender</a> </li>

                                            <li> <a href="{{url('interview-preparation')}}" aria-label="Mits">Interview Preparation</a> </li>

                                            <!--<li> <a href="">Placement Statistics</a> </li>-->

                                             <li> <a href="{{url('online-practice-links')}}" aria-label="Mits">Online Practice Links</a> </li>

                                            <li> <a href="{{url('recruiters')}}" aria-label="Mits">Our Recruiters</a> </li>

                                            <!-- <li> <a href="{{url('placementcontact')}}" aria-label="Mits">Contact</a> </li> -->

                                        </ul>

                                    </li>

                                    

                                             @php

                                                $placementData = App\Models\Placementstat::where('status', 1)->orderBy('id', 'desc')->get();

                                            @endphp

                                     <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                         <a href="https://mits.ac.in/placement" aria-label="Mits">Placement Statistics  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                    <i class="fas fa-chevron-right"></i>

                                            <!-- <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i> -->

                                        </a>

                                         <ul class="sub-sub-manu-nav">

                                             @foreach($placementData as $data)

                                                <li><a href="{{ url('/placement/' . $data->id) }}" aria-label="Mits">{{$data->heading}}</a></li>

                                            @endforeach

                                        </ul>

                                    </li>

                                    <li> <a href="https://mits.ac.in/training-team" aria-label="Mits">Training-Team </a> </li>

                                    <li> <a href="https://mits.ac.in/placement-team" aria-label="Mits">Placement-Team </a> </li>

                                </ul>    

                            </li>

                        </ul>

                    </li>

                    <li class="hover-itam ">

                        <!--<i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>-->

                        <a href="https://mits.ac.in/vcpositionoffered" data-tab="tab-1" target="_blank"><img style="width:30px;height:20px;display:inline;" src="https://mits.ac.in/assets/images/new.gif" alt="" />Careers</a>

                        <!--<ul class="sub-manu-nav megamenu-body">-->

                        <!--    <li class="image-desc">-->

                        <!--        <div class="image"><img src="{{ asset('images/career-menu.jpg') }}"></div>-->

                        <!--        <div class="desc">-->

                        <!--            <p>-->

                        <!--                Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.-->

                        <!--            </p>-->

                        <!--        </div>-->

                                

                        <!--    </li> -->

                        <!--    <li class="menu-sec">-->

                        <!--        <ul>-->

                        <!--            <li class="sub-hover-itam">-->

                        <!--                <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->

                        <!--                <a href="{{url('mits-positions-offered')}}">MITS Positions Offered <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> -->

                        <!--                <ul class="sub-sub-manu-nav">-->

                        <!--                    <li> <a href="{{url('internationalfaculty')}}">International Faculty </a> </li>-->

                        <!--                    <li> <a href="#">Visiting Faculty</a> </li>-->

                        <!--                    <li> <a href="#">JRF</a> </li>-->

                        <!--                    <li> <a href="{{url('mits-benefits')}}">Benefits</a> </li>-->

                        <!--                    <li> <a href="#">Apply </a> </li>-->

                        <!--                    <li> <a href="{{url('press')}}">Press Release</a> </li>-->

                        <!--                    <li> <a href="###">HR Consultancy </a> </li>-->

                        <!--                    <li> <a href="#">Contact</a> </li>-->

                        <!--                </ul>-->

                        <!--            </li>-->

                        <!--        </ul> -->

                        <!--    </li>-->

                        <!--</ul>-->

                    </li>

                    <li class="hover-itam ">

                        <!--<i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>-->

                        <a href='{{url('research')}}' aria-label="Mits">Research</a>

                        <!--<ul class="sub-manu-nav megamenu-body">-->

                        <!--    <li class="image-desc">-->

                        <!--        <div class="image"><img src="{{ asset('images/research-menu.jpg') }}"></div>-->

                        <!--        <div class="desc">-->

                        <!--            <p>-->

                        <!--                Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.-->

                        <!--            </p>-->

                        <!--        </div>-->

                                

                        <!--    </li>-->

                        <!--    <li class="menu-sec">-->

                        <!--        <ul>-->

                        <!--            <li class="sub-hover-itam">-->

                        <!--                <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->

                        <!--                <a href="">About Research <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> -->

                        <!--                <ul class="sub-sub-manu-nav">-->

                        <!--                    <li> <a href="##"> Sanctioned Research Projects </a> </li>-->

                        <!--                    <li> <a href="##">Patents</a> </li>-->

                        <!--                    <li> <a href="{{url('design')}}">Designs</a> </li>-->

                        <!--                    <li> <a href="{{url('research-publication')}}">Research Publications </a> </li>-->

                        <!--                    <li> <a href="{{ 'static-pdf/Research-Facilities.pdf' ? asset('public/uploads/static-pdf/Research-Facilities.pdf') : '' }}">Research Facilities </a> </li>-->

                        <!--                    <li> <a href="{{url('book-publication')}}">Book Publications</a> </li>-->

                        <!--                    <li> <a href="##">Funded programs-organized </a> </li>-->

                        <!--                    <li> <a href="##">Research Policy</a> </li>-->

                        <!--                    <li> <a href="{{url('ugc-list-of-journals')}}">UGC List of Journals </a> </li>-->

                        <!--                    <li> <a href="#">R&D Univ.circulars</a> </li>-->

                        <!--                    <li> <a href="{{url('mits-benefits')}}">MITS-Benefits(Faculty)</a> </li>-->

                        <!--                    <li> <a href="##">Funding Agencies</a> </li>-->

                        <!--                    <li> <a href="##">Scientific Sites </a> </li>-->

                        <!--                    <li> <a href="{{url('tips')}}">Writing Tips for Projects</a> </li>-->

                        <!--                    <li> <a href="##">SHARP Program</a> </li>-->

                        <!--                    <li> <a href="{{url('code-of-ethics')}}">Code of Ethics</a> </li>-->

                                             

                        <!--                </ul>-->

                        <!--            </li> -->

                        <!--        </ul>-->

                        <!--    </li>-->

                        <!--</ul>-->

                    </li>

                    <li class="hover-itam ">

                        <!--<i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>-->

                        <a href="{{ url('facilities') }}" aria-label="Mits">Facilities</a>

                        <!-- <ul class="sub-manu-nav megamenu-body">-->

                        <!--    <li class="image-desc">-->

                        <!--        <div class="image"><img src="{{ asset('images/facilities-menu.jpg') }}"></div>-->

                        <!--        <div class="desc">-->

                        <!--            <p>-->

                        <!--                Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.-->

                        <!--            </p>-->

                        <!--        </div>-->

                                

                        <!--    </li>-->

                        <!--    <li class="menu-sec">-->

                        <!--        <ul>-->

                        <!--            <li class="sub-hover-itam">-->

                        <!--                <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>-->

                        <!--                <a href="">About us <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i></a> -->

                        <!--                <ul class="sub-sub-manu-nav">-->

                        <!--                    <li> <a href="#"> Sports </a> </li>-->

                        <!--                    <li> <a href="#">Hostel</a> </li>-->

                        <!--                    <li> <a href="#">Transport</a> </li>-->

                        <!--                    <li> <a href="#">Dispensary </a> </li>-->

                        <!--                    <li> <a href="#">Canteen </a> </li>-->

                        <!--                    <li> <a href="#">Gym</a> </li>-->

                        <!--                    <li> <a href="#">Wi-Fi</a> </li>-->

                        <!--                    <li> <a href="#">Digital Library</a> </li>-->

                        <!--                    <li> <a href="#">Yoga Center </a> </li>-->

                        <!--                    <li> <a href="#">Soft Skills</a> </li>-->

                        <!--                    <li> <a href="#">Language Communication Skills Lab</a> </li>-->

                        <!--                </ul>-->

                        <!--            </li>-->

                        <!--        </ul>    -->

                        <!--    </li>-->

                        <!--</ul>-->

                    </li>
                    <!-- <li> <a href="https://mits.ac.in/skill-development-centre" aria-label="Mits">SDC-APSSDC </a> </li> -->
                    <li> <a href="https://mits.ac.in/cells" aria-label="Mits">Cells </a> </li>


                    <!-- <li class="hover-itam megamenu">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="" aria-label="Mits">Add on Programmes</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="{{ asset('images/add-on-programs-menu.jpg') }}" alt="Add on Programmes"></div>

                                <div class="desc">

                                    <p>

                                        Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.

                                    </p>

                                </div>

                                

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <li class="sub-hover-itam">

                                       

                                        <a href='{{url('lib')}}' aria-label="Mits">Library</a>

                                     

                                    </li>



                                   







                                    <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                        <a href='{{url('swc')}}' aria-label="Mits">SWC </a> 

                                       

                                    </li>

                                    <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i> 

                                        <a href="" aria-label="Mits">Cells  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                   

                                    <i class="fas fa-chevron-right"></i>

                                         

                                        </a> 

                                        <ul class="sub-sub-manu-nav">

                                            <li> <a href="{{url('paarc-cell')}}" aria-label="Mits">PAARC </a> </li>

                                            <li> <a href="{{url('nss')}}" aria-label="Mits">NSS </a> </li>

                                            <li> <a href="{{url('ncc')}}" aria-label="Mits">NCC </a> </li>

                                            <li> <a href="{{url('icc')}}" aria-label="Mits">ICC </a> </li>

                                            <li> <a href="{{url('wec')}}" aria-label="Mits">WEC </a> </li>

                                            <li> <a href="{{url('ieee')}}" aria-label="Mits">IEEE </a> </li>

                                            <li> <a href="{{url('iiic')}}" aria-label="Mits">IIIC </a> </li>

                                            <li> <a href="{{url('ed-cell')}}" aria-label="Mits">ED </a> </li>

                                            <li> <a href="{{url('iste')}}" aria-label="Mits">ISTE </a> </li>

                                            <li> <a href="{{url('csi-content')}}" aria-label="Mits">CSI </a> </li>

                                            <li> <a href="{{url('grc')}}" aria-label="Mits">GRC </a> </li>

                                            <li> <a href="{{url('anti-ragging')}}" aria-label="Mits">ANTI-RAGGING </a> </li>

                                            <li> <a href="{{url('minoritycell')}}" aria-label="Mits">MINORITY CELL </a> </li>

                                            <li> <a href="{{url('sc-st-cell')}}" aria-label="Mits">SC/ST Cell </a> </li>

                                            <li> <a href="{{url('uhv-cell')}}" aria-label="Mits">UHV Cell </a> </li>

                                            <li> <a href="{{url('nisp')}}" aria-label="Mits">NISP</a> </li> 

                                            <li> <a href="{{url('ipr')}}" aria-label="Mits">IPR</a> </li> 

                                            <li> <a href="{{url('dts')}}" aria-label="Mits">DTS</a> </li>

                                            

                                           

                                        </ul>

                                    </li>

                                    <li>

                                        <a href="https://alumni.mits.ac.in/" aria-label="Mits">Alumni</a>

                                    </li>

                                    <li>

                                        <a href="{{url('gallery')}}" aria-label="Mits">Gallery</a>

                                    </li>

                                    <li>

                                        <a href="{{url('innovation-center')}}" aria-label="Mits">Innovation and Incubation Center</a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/ipfc" aria-label="Mits">Intellectual Property Facilitation Centre </a>

                                    </li>
                                   

                                </ul>

                            </li>

                        </ul>

                    </li> -->

                    <li class="hover-itam">

                        <!--<i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>-->

                        <a href="{{ url('international-relations') }}" aria-label="Mits">International Relations</a>

                        <!-- <ul class="sub-manu-nav megamenu-body">-->

                        <!--    <li class="image-desc">-->

                        <!--        <div class="image"><img src="{{ asset('images/international-relations-menu.jpg') }}"></div>-->

                        <!--        <div class="desc">-->

                        <!--            <p>-->

                        <!--                Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.-->

                        <!--            </p>-->

                        <!--        </div>-->

                                

                        <!--    </li>-->

                        <!--    <li class="menu-sec">-->

                        <!--        <ul>-->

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

                                    <!--<li><a href="#">Udaan</a></li>-->

                        <!--            <li> <a href="https://sss.mits.ac.in/index.html">S3</a> </li> -->

                        <!--        </ul>-->

                        <!--    </li>-->

                        <!--</ul>-->

                    </li>
                    <li> <a href="https://mits.ac.in/grc" aria-label="Mits">GRC </a> </li> 
                    <li> <a href="https://mits.ac.in/Venture-Studio" aria-label="Mits">Venture-Studio </a> </li> 

                                  <li class="hover-itam megamenu ">

                        <i class="fa fa-chevron-right manu-right-icon" aria-hidden="true"></i>

                        <a href="">Fee & Scholarships</a>

                        <ul class="sub-manu-nav megamenu-body">

                            <li class="image-desc">

                                <div class="image"><img src="https://mits.ac.in/assets/images/about-menu-mits.jpg" alt="About"></div>

                                <div class="desc">

                                    <p>
                        Madanapalle Institute of Technology & Science - Deemed to be University is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally.
                                    </p>

                                </div>

                            </li>

                            <li class="menu-sec">

                                <ul>

                                    <!-- <li> <a href="{{url('mitsadmin')}}" aria-label="Mits">Administration</a> </li> -->

                                   

                                     

                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/Fee%20Details%202026-27.pdf" target="_blank" aria-label="Mits">Scholarships</a> </li>
                                    <li> <a href="https://mits.ac.in/assets/pdf/admin/Fee%20Details%202026-27.pdf" target="_blank" aria-label="Mits">Fee Structure</a> </li>
                                    <li> <a href="https://studentportal.universitysolutions.in/" target="_blank" aria-label="Mits">Pay Tuition Fee</a> </li>




                                    <!-- <li> <a href="{{ 'static-pdf/Governing Body Members 2020-21.pdf' ? asset('public/uploads/static-pdf/BoG.pdf') : '' }}" target="_blank" aria-label="Mits">BOG</a></li> -->

                                    <!-- <li class="sub-hover-itam">

                                        <i class="fa fa-chevron-right manu-right-icon sub1" aria-hidden="true"></i>

                                        <a href="{{url('affiliations')}}" aria-label="Mits">Accreditations & Affiliations </a>  -->

            

                                        <!--<ul class="sub-sub-manu-nav">-->

                                        <!--    <li> <a href="{{url('ugc-autonomous-exam-portal')}}">UGC-Autonomous </a> </li>-->

                                        <!--    <li> <a href="#">Approved by AICTE, New Delhi</a> </li>-->

                                        <!--    <li> <a href="#">Affiliated to JNTUA, Ananthapuramu</a> </li>-->

                                        <!--    <li> <a href="{{url('teqip')}}">Teqip-II</a> </li>-->

                                        <!--</ul>-->

                                    <!-- </li> -->

                                    <!-- <li> <a href="{{url('nirf')}}" aria-label="Mits">NIRF</a> </li> -->



                                    <!-- <li> <a href="{{ 'static-pdf/Organogram - MITS Deemed to be University.pdf' ? asset('public/uploads/static-pdf/Organogram - MITS Deemed to be University.pdf') : '' }}" aria-label="Mits">Organogram</a> </li> -->


                                </ul>    

                            </li>

                        </ul>

                    </li>   
                  
                 <!-- <li> <a href="https://mits.ac.in/radio-90" aria-label="Mits">MITS Radio 90.8 CRS </a> </li>   -->
                   <li> <a href="https://mits.ac.in/circulars" aria-label="Mits">Circulars </a> </li>
                  
                    <!-- <li> <a href="https://mits.ac.in/nirf" aria-label="Mits">NIRF </a> </li>  -->
                      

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

                                    <a class="nav-link" href="{{ url('login') }}">{{ __('Login') }}</a>

                                </li>

                            @endif



                            @if (Route::has('register'))

                                <li class="nav-item">

                                    <a class="nav-link" href="{{ url('register') }}">{{ __('Register') }}</a>

                                </li>

                            @endif

                        @else

                            <li class="nav-item dropdown">

                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>

                                    {{ Auth::user()->name }}

                                </a>



                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">

                                    <a class="dropdown-item" href="{{ url('logout') }}"

                                       onclick="event.preventDefault();

                                                     document.getElementById('logout-form').submit();">

                                        {{ __('Logout') }}

                                    </a>



                                    <form id="logout-form" action="{{ url('logout') }}" method="POST" class="d-none">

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

                            <h3>Reach Us</h3>

                            <p><b>Madanapalle Institute of Technology & Science</b><br>Deemed to be University <br>Madanapalle-Kadiri Road <br>NH-42, kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>

                            <p class="link"><a href="tel:+91-8571-280255" aria-label="Mits"><i class="fa-solid fa-phone"></i> +91-8571-280255;</a> <a href="tel:+91-8571-280706" aria-label="Mits">280706</a></p>

                            <p class="link"><a href="mailto:admissions@mits.ac.in" aria-label="Mits"><i class="fa-solid fa-envelope"></i> admissions@mits.ac.in</a></p>

                            <p class="link"><i class="fa-solid fa-location-dot"></i> Andhra Pradesh, India</p>

                    </div>

                     

                     <div class="f-imlink">

                        <div class="contact-map">

                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3877.462369361941!2d78.4763500146931!3d13.629614790426658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bb2677c83886ad7%3A0xad73159e2bddda33!2sMadanapalle%20institute%20of%20technology%20and%20Science!5e0!3m2!1sen!2sin!4v1659684412452!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="MITS Contact"></iframe>

                        </div>

                    </div>

                    <!--<div class="f-imlink">-->

                    <!--    <h3>Departments</h3>-->

                    <!--    <ul>-->

                    <!--        <li>-->

                    <!--            <a href="{{ url('main') }}">B.Tech Civil Engineering</a>-->

                    <!--        </li>-->

                    <!--        <li>-->

                    <!--            <a href="{{ url('main') }}">B.Tech Computer Science</a>-->

                    <!--        </li>-->

                    <!--        <li>-->

                    <!--            <a href="{{ url('main') }}">B.Tech Mechanical</a>-->

                    <!--        </li>-->

                    <!--        <li>-->

                    <!--            <a href="{{ url('main') }}">B.Tech Electrical & Electronics</a>-->

                    <!--        </li>-->

                    <!--        <li>-->

                    <!--            <a href="{{ url('main') }}">MBA</a>-->

                    <!--        </li>-->

                    <!--        <li>-->

                    <!--            <a href="{{ url('main') }}">MCA</a>-->

                    <!--        </li>-->

                    <!--    </ul>-->

                    <!--</div>-->

                     

                    <div class="f-gtouch">

                        <h3>Get in touch</h3>

                        <!-- <ul>-->

                        <!--    <li>-->

                        <!--        <a href="{{ url('main') }}">Documentation</a>-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <a href="{{ url('main') }}">Forums</a>-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <a href="{{ url('main') }}">Language Packs</a>-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <a href="{{ url('main') }}">Release Status</a>-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <a href="{{ url('main') }}">Documentation</a>-->

                        <!--    </li>-->

                        <!--</ul>-->

                       <p>Find out more here</p>

                        <!-- <input type="text" placeholder="Your Email"> -->

                        <!-- <button>SUBMIT</button> -->

                        <div class="cont-right">

                            <a href="https://mits.ac.in/admission-form" target="_blank" aria-label="Mits">Get the details now</a>

                        </div>

                        <div class="cont-right">

                            <a href="{{ 'static-pdf/MITS Deemed to be University Brochure 2026.pdf' ? asset('public/uploads/static-pdf/MITS Deemed to be University Brochure 2026.pdf') : '' }}" target="_blank" aria-label="Mits">Download Brochure</a>

                        </div>
<br>
<p>Download MITS Radio 90.8 CRS </p>
                        <p style="text-align: left;">
  <a href="https://play.google.com/store/apps/details?id=com.atc.mitsradio" target="_blank" style="display: inline-block;">
    <img src="assets/images/gp.jpg" alt="Google Play Store" style="height:55px; width:125px;" />
  </a>

  <a href="https://apps.apple.com/in/app/mits-radio-90-8-cr/id1668776731" target="_blank" style="display: inline-block;">
    <img src="assets/images/aps.jpg" alt="Apple App Store" style="height:55px; width:125px;" />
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

                                <a href="https://www.youtube.com/@mitsdeemedtobeuniversity" target="_blank" aria-label="Mits">

                                <i class="fab fa-youtube"></i>

                                </a>

                            </li>

                            <li>

                                <a href="https://in.linkedin.com/school/madanapalle-institute-of-technology-&-science/" target="_blank" aria-label="Mits"> 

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

    <script>



        // function numberWithCommas(x) {

        //     return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

        // }



        // if (localStorage.hitCount) {

        

        //     localStorage.hitCount = Number(localStorage.hitCount) + 1;

        

        // } else {

        

        //     localStorage.hitCount = 100;

        

        // }

        

        // $('#HitCounter').text(localStorage.hitCount);

        //     $("#HitCounter").each(function (index) {

        //     var characters = $(this).text().split("");

        

        //     $this = $(this);

        //     $this.empty();

        //     $.each(characters, function (i, el) {

        //         $this.append("<em>" + el + "</em");

        //     });

        // });



    </script>

    

    @yield('scripts')
     <a href="https://wa.me/917330803555" class="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

</body>

</html>

