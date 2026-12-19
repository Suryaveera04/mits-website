@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->
    <style>
        .popup-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(6px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.4s ease;
        }

        .popup-card {
            width: 90%;
            max-width: 650px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
            animation: slideUp 0.4s ease;
            position: relative;
        }

        .popup-card img {
            width: 100%;
            display: block;
        }

        .popup-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            border: none;
            font-size: 18px;
            padding: 6px 10px;
            cursor: pointer;
        }

        /* 1. Anchor the carousel to its exact banner width */
        .banner .owl-carousel,
        .owl-carousel {
            position: relative !important;
            width: 100% !important;
        }

        /* 2. Stretch Owl Nav across the full banner width */
        .banner .owl-nav,
        .owl-carousel .owl-nav {
            display: block !important;
            position: absolute !important;
            top: 50% !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            height: 0 !important;
            margin: 0 !important;
            transform: translateY(-50%) !important;
            pointer-events: none;
            z-index: 999 !important;
        }

        /* 3. Style Prev & Next buttons */
        .banner .owl-nav button.owl-prev,
        .banner .owl-nav button.owl-next,
        .owl-carousel .owl-nav button.owl-prev,
        .owl-carousel .owl-nav button.owl-next {
            pointer-events: auto !important;
            position: absolute !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            width: 42px !important;
            height: 42px !important;
            border-radius: 50% !important;
            background: rgba(148, 15, 15, 0.65) !important;
            color: #ffffff !important;
            font-size: 26px !important;
            line-height: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: 1px solid rgba(255, 255, 255, 0.6) !important;
            margin: 0 !important;
            padding: 0 !important;
            cursor: pointer !important;
            opacity: 1 !important;
            visibility: visible !important;
            transition: background 0.2s ease;
        }

        .banner .owl-nav button.owl-prev:hover,
        .banner .owl-nav button.owl-next:hover,
        .owl-carousel .owl-nav button.owl-prev:hover,
        .owl-carousel .owl-nav button.owl-next:hover {
            background: rgba(133, 74, 74, 0.9) !important;
        }

        /* 4. Lock arrows to the left and right edges of the banner width */
        .banner .owl-nav button.owl-prev,
        .owl-carousel .owl-nav button.owl-prev {
            left: 15px !important;
            right: auto !important;
        }

        .banner .owl-nav button.owl-next,
        .owl-carousel .owl-nav button.owl-next {
            right: 15px !important;
            left: auto !important;
        }

        /* 5. Fallback: Guarantee arrow icons appear even if inner <span>/<i> is empty */
        .owl-carousel .owl-nav button.owl-prev span,
        .owl-carousel .owl-nav button.owl-next span {
            font-size: 28px !important;
            line-height: 1 !important;
            color: #ffffff !important;
            display: inline-block !important;
        }

        /* 6. Prevent Owl Carousel from hiding arrows when disabled */
        .owl-carousel .owl-nav.disabled {
            display: block !important;
        }

        .welcome-mits {
            margin-top: 0 !important;
            padding: 20px 0 30px;
            box-sizing: border-box;
        }

        .welcome-row {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: stretch;
            gap: 24px;
            width: 100%;
            box-sizing: border-box;
        }

        .wel-left-container,
        .wel-left {
            flex: 0 0 calc(45% - 12px) !important;
            max-width: calc(45% - 12px) !important;
            width: calc(45% - 12px) !important;
            min-width: 0;
            box-sizing: border-box;
        }

        .wel-right-container,
        .wel-right {
            flex: 0 0 calc(55% - 12px) !important;
            max-width: calc(55% - 12px) !important;
            width: calc(55% - 12px) !important;
            min-width: 0;
            overflow: hidden;
            box-sizing: border-box;
        }

        .wel-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .wel-left .heading {
            margin-bottom: 15px;
        }

        .wel-left .heading span {
            display: inline-block;
            font-size: 28px;
            font-weight: 700;
            color: #990000;
            line-height: 1.3;
        }

        .wel-left .text p {
            text-align: justify;
            margin-bottom: 14px;
            line-height: 1.8;
            font-size: 13.5px;
            color: #333;
        }

        /* Stack cleanly on mobile and tablets */
        @media (max-width: 991px) {
            .welcome-row {
                flex-wrap: wrap !important;
            }

            .wel-left-container,
            .wel-left,
            .wel-right-container,
            .wel-right {
                flex: 0 0 100% !important;
                max-width: 100% !important;
                width: 100% !important;
            }
        }

        /* Ensure the carousel item acts as the positioning boundary */
        .item {
            position: relative !important;
        }

        /* Position directly over the black box at the bottom */
        .banner-link1 {
            position: absolute !important;
            top: auto !important;
            bottom: 0 !important;
            left: 12.5% !important;
            z-index: 99 !important;
            margin: 0 !important;
        }

        .banner-link1 a {
            display: inline-block !important;
            background-color: #e62e3d !important;
            color: #ffffff !important;
            font-size: 26px !important;
            font-weight: 700 !important;
            padding: 17px 75px !important;
            border-radius: 4px !important;
            text-decoration: none !important;
            line-height: 1.2 !important;
        }

        .banner-link1 a:hover {
            background-color: #c41e2b !important;
        }

        /* Responsive sizing for smaller screens */
        @media (max-width: 991px) {
            .banner-link1 a {
                font-size: 18px !important;
                padding: 10px 28px !important;
            }
        }

        @media (max-width: 576px) {
            .banner-link1 a {
                font-size: 14px !important;
                padding: 6px 18px !important;
            }
        }
    </style>

    <div id="popup" class="popup-overlay" onclick="closePopup()">
        <div class="popup-card" onclick="event.stopPropagation()">
            <button class="popup-close" onclick="closePopup()">&times;</button>
            <img src="https://www.mits.ac.in/global-rank.jpg" alt="Popup Image">
        </div>
    </div>

    <script>
        window.onload = function () {
            document.getElementById("popup").style.display = "flex";
        };

        function closePopup() {
            document.getElementById("popup").style.display = "none";
        }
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
            "name": "MITS Deemed to be University",
            "url": "{{ url('/') }}",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Madanapalle",
                "addressRegion": "Andhra Pradesh",
                "addressCountry": "India"
            }
        }
    </script>

    <script>
        $(window).on('load', function () {
            var $banner = $(".banner.owl-carousel");

            // 1. Stop the fast timer started by main.js
            $banner.trigger('stop.owl.autoplay');

            // 2. Restart autoplay with 11-second delay (11000ms) and 1-second speed (1000ms)
            $banner.trigger('play.owl.autoplay', [11000, 1000]);
        });
    </script>

    <div class="banner owl-carousel">

        <div class="item" style="position: relative;">

            <picture>
                <source media="(min-width:767px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/Website banner 2027.jpeg">

                <source media="(min-width:320px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/Website banner 2027.jpeg">

                <img src="https://mits.ac.in/public/uploads/homepage/Website banner 2027.jpeg" alt="MITS">
            </picture>

            <div class="d-flex banner-link1">
                <a href="https://admission.mits.ac.in/" target="_blank" aria-label="Mits">Apply Now</a>
            </div>

        </div>

        <!--<div class="item">-->

        <!--    <div class="home-video">-->

        <!--    <video controls autoplay loop muted style="width: 100%;">-->

        <!--          <source src="https://ibeesmedia.com/mits/images/mits-video.mp4" type="video/mp4" />-->



        <!--    </video>-->

        <!--    </div>-->

        <!--</div>-->


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/College Image Autonomous2.jpg">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <!-- <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/College Image Autonomous2.jpg">

                <img src="https://mits.ac.in/public/uploads/homepage/College Image Autonomous2.jpg" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3 style="color: #ffffff;">A Place for Learning, Expression, Discourse & Innovation.</h3>

                    <p>MITS offers amazing freedom to explore, to experiment and to collaborate.
                        It’s time to become a big thinker with real-world perspective En-kindle the innovative spirit for a
                        better tomorrow.
                        Let us imbibe Empathy, inspire by Humanity, get powered by Technology</p>

                    <div class="d-flex banner-link">


                        <a href="https://mits.ac.in/contactus" aria-label="Mits">GET STARTED NOW</a>

                        <a href="progarmme" aria-label="Mits">VIEW COURSES</a>


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/Placement-2025-2026.jpg">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/Placement-2025-2026.jpg">

                <img src="https://mits.ac.in/public/uploads/homepage/Placement-2025-2026.jpg" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>
        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/Cognizant Offers.JPG">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/Cognizant Offers.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/Cognizant Offers.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>
        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/Times Higher Education World University Rankings 2027.jpeg">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/Times Higher Education World University Rankings 2027.jpeg">

                <img src="https://mits.ac.in/public/uploads/homepage/Times Higher Education World University Rankings 2027.jpeg"
                    alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>

        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/UI GreenMetric World University Rankings 2026.jpeg">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/UI GreenMetric World University Rankings 2026.jpeg">

                <img src="https://mits.ac.in/public/uploads/homepage/UI GreenMetric World University Rankings 2026.jpeg"
                    alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/NIRF-AU.JPG">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/NIRF-AU.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/NIRF-AU.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/NAAC-image.JPG">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/NAAC-image.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/NAAC-image.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>
        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/dataquest-2025-26.JPG">


                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/dataquest-2025-26.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/dataquest-2025-26.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>

        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/Career 360 AAAA.JPG">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/Career 360 AAAA.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/Career 360 AAAA.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <!-- <div class="item">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="" alt="">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <picture>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/3.jpg">


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/3.jpg">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <img src="https://mits.ac.in/public/uploads/homepage/3.jpg" alt="MITS">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </picture>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="container">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="bannertxt">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <h3></h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p></p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="d-flex banner-link">


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div> -->


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/d699222bd54fd353d7e8d2f541a6f1c3.jpg">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)"
                    srcset="https://mits.ac.in/public/uploads/homepage/d699222bd54fd353d7e8d2f541a6f1c3.jpg">

                <img src="https://mits.ac.in/public/uploads/homepage/d699222bd54fd353d7e8d2f541a6f1c3.jpg" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/Correspodent.jpg">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/Correspodent.jpg">

                <img src="https://mits.ac.in/public/uploads/homepage/Correspodent.jpg" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/Radio-mits.JPG">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/Radio-mits.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/Radio-mits.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/ipfc.png">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/ipfc.png">

                <img src="https://mits.ac.in/public/uploads/homepage/ipfc.png" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/Alumni-2025-26.JPG">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/Alumni-2025-26.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/Alumni-2025-26.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/NPTEL-AU.JPG">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/NPTEL-AU.JPG">

                <img src="https://mits.ac.in/public/uploads/homepage/NPTEL-AU.JPG" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <div class="item">

            <img src="" alt="">

            <picture>

                <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/TIMES-AU.jpg">

                <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/TIMES-AU.jpg">

                <img src="https://mits.ac.in/public/uploads/homepage/TIMES-AU.jpg" alt="MITS">

            </picture>

            <div class="container">

                <div class="bannertxt">

                    <h3></h3>

                    <p></p>

                    <div class="d-flex banner-link">


                    </div>

                </div>

            </div>

        </div>


        <!-- <div class="item">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <img src="" alt="">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <picture>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/homepage/dataquest-2025-26.JPG">


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/homepage/dataquest-2025-26.JPG">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <img src="https://mits.ac.in/public/uploads/homepage/dataquest-2025-26.JPG" alt="MITS">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </picture>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="container">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="bannertxt">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3></h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p></p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="d-flex banner-link">


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->


    </div>

    <div class="welcome-mits pt-4">

        <div class="container d-flex flex-wrap justify-content-between pb-4">

            <div class="wel-left">

                <div class="heading mb-3">

                    Welcome To <span>MITS</span>

                </div>

                <div class="text">

                    <p style="text-align:justify"><span style="font-size:14px"><strong>Madanapalle Institute of Technology &amp;
                                Science (MITS) was established in 1998 in the scenic and serene surroundings of Madanapalle.
                                The institute is ideally situated on a spacious 26.17-acre campus in the
                                Madanapalle&ndash;Anantapur Highway (NH-42), near Angallu, approximately 10 km from Madanapalle.
                                MITS was founded under the Ratakonda Ranga Reddy Educational Academy, under the leadership
                                of Late Sri N. Krishna Kumar, M.S. (U.S.A.), the then President, and Dr. N. Vijaya Bhaskar
                                Choudary, Ph.D. the visionary leader of the Academy.</strong></span></p>

                    <p style="text-align:justify"><span style="font-size:14px"><strong>With 28 years of academic excellence,
                                MITS has earned NAAC A+ accreditation and NBA recognition for its programs. In recognition
                                of its quality standards and contributions to higher education, the Government of India has
                                conferred MITS the status of a Deemed to be University under Section 3 of the UGC Act, 1956.
                                vide Notification No. 9-1/2025-U.3(A) dated 15th July, 2025.</strong></span></p>

                    <p style="text-align:justify"><span style="font-size:14px"><strong>MITS - Deemed to be University is now
                                governed by the visionary and proactive leadership of Dr. N. Vijaya Bhaskar Choudary, the
                                founder and Chancellor. Redefining the education in the international standard, MITS Deemed
                                to be University, now continues to strive with a total commitment and dedication to
                                establish the institution as one of the foremost centers of academic excellence in India.
                                With well-defined strategies and action plans that align with the evolving needs of the
                                globe, MITS Deemed to be University has set forth its educational Odyssey.</strong></span>
                    </p>
                    <br>

                </div>

                <a href="{{ url('about-us') }}" aria-label="Mits" class="readmore">READ MORE <i
                        class="fa-solid fa-arrow-right-long"></i></a>
                <a href="https://www.youtube.com/watch?v=9wWB38Pkkak&t=9s" target="_blank" aria-label="Mits"
                    class="readmore">MITS Campus Video
                    <i class="fa-solid fa-arrow-right-long"></i></a>

            </div>

            <div class="wel-right">
                <div class="heading mb-3">

                </div>
                <br><br><br>
                <img src="https://mits.ac.in/public/uploads/homepage/MITS-Home.jpeg" alt="About Mits">

            </div>

        </div>

    </div>




    <div class="bannerbt">

        <div class="container">

            <ul class="d-flex flex-wrap justify-content-between">


                <li class="text-center organe-bg" style="background:#e98110;">

                    <div class="b-icon">

                        <img src="https://mits.ac.in/public/uploads/homepage/vision-icon.png" alt="Courses">

                    </div>

                    <h3>Vision & Mission</h3>

                    <p>To become a globally recognized research and academic institution and thereby contribute to
                        technological</p>

                    <a href="https://mits.ac.in/about-us" aria-label="Mits">READ MORE
                        <i class="fa-solid fa-arrow-right-long"></i></a>


                </li>


                <li class="text-center organe-bg" style="background:#8367b4;">

                    <div class="b-icon">

                        <img src="https://mits.ac.in/public/uploads/homepage/auton-ic.png" alt="Courses">

                    </div>

                    <h3>Deemed to be University & UGC-Autonomous</h3>

                    <p>University Autonomy may be defined as a functional status given to the Institutions, by the
                        University Grants Commission (UGC) by giving greater flexibility</p>

                    <a href="ugc-autonomous-exam-portal" aria-label="Mits">READ MORE
                        <i class="fa-solid fa-arrow-right-long"></i></a>


                </li>


                <li class="text-center organe-bg" style="background:#36c58e;">

                    <div class="b-icon">

                        <img src="https://mits.ac.in/public/uploads/homepage/acred-icon.png" alt="Courses">

                    </div>

                    <h3>Accreditations and Rankings</h3>

                    <p>MITS has been accredited with an "A+" Grade by NAAC, UGC-MHRD.</p>

                    <a href="https://mits.ac.in/affiliations" aria-label="Mits">READ MORE
                        <i class="fa-solid fa-arrow-right-long"></i></a>


                </li>


            </ul>

        </div>

    </div>


    <div class="popular-course new-popular-course">

        <div class="container">

            <div class="heading text-center">

                Popular <span>Courses</span>

            </div>

            <ul class="d-flex course-item justify-content-start flex-start  ">




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/civil-icon.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CIVIL</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/computer-science-engi-icon.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CSE</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/001cef80bed2b297a9b3e62f633aaf2d.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CST</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/65b5f807ffb65e7a76bc409d38661bee.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CSE (AI, ML, DS, CS)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/b6ad2df951b17fecf7ba00f4786f5bb4.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - ECE</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/electronics-engineering.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - EEE</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/mechanic-engineering.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - MECH</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/mba-icon.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>MBA</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/somuter-science-icon.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>MCA</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/mtech.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>M.Tech (CSE)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="progarmme" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/process_3040788.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <p>M.Tech (ECE)</p>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>


            </ul>

            <!--<div class="cont-right">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <a href="https://mits.ac.in/progarmme">view more <i class="fa-solid fa-arrow-right-long"></i></a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              </div>-->

        </div>

    </div>



    <!--latest news-->

    <div class="latest-news">

        <div class="container">

            <div class="d-flex flex-wrap">

                <div class="col-lg-7 col-md-12">

                    <div class="insta-news">

                        <div class="heading mb-3">Whats Trending <span>On</span></div>

                        <div id="curator-feed">





                        </div>

                        <!--<ul class="d-flex">-->

                        <!--    <li>-->

                        <!--        <img src="images/gallery3.png" alt="">-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <img src="images/gallery3.png" alt="">-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <img src="images/gallery3.png" alt="">-->

                        <!--    </li>-->

                        <!--</ul>-->

                        <!--<ul class="d-flex">-->

                        <!--    <li>-->

                        <!--        <img src="images/gallery3.png" alt="">-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <img src="images/gallery3.png" alt="">-->

                        <!--    </li>-->

                        <!--    <li>-->

                        <!--        <img src="images/gallery3.png" alt="">-->

                        <!--    </li>-->

                        <!--</ul>-->



                        <div class="insta-desc">

                            <div class="text">

                                <p>Follow @MITS to see what is happening around campus</p>

                            </div>

                        </div>

                    </div>

                </div>



                <div class="col-lg-5 col-md-12">

                    <div class="news-slider ">

                        <div class="heading mb-3">Latest <span>News</span></div>

                        <div class="latest-new-sec">
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/python-2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Workshop
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Applications at MITS -
                                                Deemed to be University,
                                                organised a one-day workshop on Python Programming in AI &amp; Data Science,
                                                with Mr. Karthik Vellasamy, Associate General Manager, HCL Technologies,
                                                Chennai, as the Guest Speaker.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/compvexa2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">COMPVEXA 2K26
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Applications at MITS -
                                                Deemed to be University,
                                                organized COMPVEXA 2K26, celebrating technology, innovation, and
                                                learning.The speakers shared insights on emerging technologies, industry
                                                trends, and career opportunities in AI, Data Analytics, Cybersecurity, and
                                                Cloud Computing.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/epic2k26.JPG" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">EPICS 2K26 (2.0)
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">EPICS 2K26 (2.0) was organised by the Department
                                                of CSE (Cyber Security), featuring Chief Guest Ms. Rajalakshmi Srinivasan,
                                                highlighted the importance of innovation, continuous learning, and
                                                practical skills in emerging cybersecurity challenges.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/gmoc2k26.JPG" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">GMOCS-2K26 (2.0)
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">GMOCS-2K26 (2.0) was organised by the Department
                                                of CSE, featuring Chief speakers Ms. T.R.
                                                Deeksha (SDE, Amazon) and Ms. Harshita Reddy Mudiveti (SDE, Cognizant)
                                                shared industry insights on mastering
                                                emerging tech like AI, GenAI, Cloud, and Cybersecurity.

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/alumni2026-27.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">A Proud Moment for MITS Alumni!
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">We are delighted to announce the official launch
                                                of the MITS Alumni Newsletter 2025–26 by our esteemed Founder & Chancellor,
                                                Dr. N. Vijaya Bhaskar Choudary Garu.
                                            </p>
                                            <a href="https://mits.ac.in/flipbook.html" target="_blank" class="readmore"
                                                aria-label="Mits">READ
                                                MORE <i class="fa-solid fa-arrow-right-long"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/web-development-2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Workshop
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The MCA Department hosted a 3-day Web Development
                                                workshop featuring industry experts Dr. B. Ezhilavan (CEO, VEI Technologies)
                                                and Mr. Nirmal S (Software Engineer & Trainer) to teach modern,
                                                industry-oriented skills.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/861425259_1683540356808481_2142787936230298591_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Gobal Opportunities
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">Fostering global academic collaboration, eight
                                                final-year Artificial Intelligence & Machine Learning students successfully
                                                concluded a three-month research internship at the University of Aizu,
                                                Japan.
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/AI Era – Threats-seminar.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Seminar
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">A One-Day Seminar on “Cybersecurity in the AI Era
                                                – Threats, Defence Measures and Career Opportunities” was organised by the
                                                Department of CSE - Cyber Security, featuring
                                                Mr. Siddu Kundurthi, Founder & CEO of NexinFuse Pvt. Ltd., as the chief
                                                guest.
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/airwing-2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">NCC Air Wing selections
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University conducted NCC Air
                                                Wing selections for B.Tech first-year students for the academic year
                                                2026–27.Group Captain R. J. Atre motivated cadets to embrace discipline,
                                                leadership, and national service.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/alumni cse-cs-2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University organized a guest
                                                lecture on "Secure Coding" for B.Tech students of the Department
                                                of CSE (Cyber Security), under the aegis of the Alumni Relations Cell.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/aictelab.JPG" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">AICTE IDEA Lab
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University inaugurated the AICTE
                                                IDEA Lab to foster innovation, creativity, research, and hands-on technical
                                                learning among students.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/vikasit bharat.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Innovation Challenge–2026
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The CSE-Data Science department and the IIC
                                                organized the Annamayya District-Level Rashtriya Innovation Challenge-2026
                                                to drive technological innovation and entrepreneurship toward Vikasit Bharat
                                                2047.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/freshers day 2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Freshers Day–2026
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University celebrated Freshers
                                                Day-2026, where Amdocs Vice President Dr. E. Srinivasa Chakravarthy inspired
                                                new students to focus on AI and future success.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/drdo2026.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Visit
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The students from Department of ECE visited
                                                DRDO - Aeronautical Development Establishment (ADE), Bengaluru, gaining
                                                valuable exposure to defence research, emerging technologies and real-world
                                                engineering applications.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/ram1.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Visit
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University welcomed Dr. Ram
                                                Veerapaneni, Vice Provost for Academic Affairs at Bowling Green State
                                                University (BGSU), USA, to advance international collaboration and
                                                strengthen global academic partnerships.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/alumni-2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of CSE - Data Science and Alumni
                                                Relations Cell organised a guest lecture on
                                                career opportunities and job readiness, featuring MITS alumnus B. Jagan
                                                Mohan Reddy, an Associate Software Engineer at Accenture, Bengaluru.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/ebsco.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Central Library organised an awareness session
                                                on IEEE resources, EBSCO journals,
                                                and Open Science—conducted by Dr. R. Periyasami Pradeep (Training Manager
                                                for IEEE/EBSCO) and S.R. Manjunath (Regional Sales Manager, Chennai)—to
                                                strengthen research awareness among students and faculty.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/THE-2027.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">THE World University
                                                    Rankings 2027
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University ranks in the global
                                                1401–1600 band of the Times Higher Education World University Rankings 2027
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/gandhi2027.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Gandhi Jayanti
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University observed Gandhi
                                                Jayanti with floral tributes and reflections on Mahatma Gandhi's core
                                                philosophies of Satyagraha, truth, and non-violence.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/nasha.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">NSS Event
                                                </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">National Service Scheme (NSS) Department,
                                                collaborated with MY Bharat – Annamayya District and the Indian Ministry of
                                                Youth Affairs & Sports to organize the Nasha Mukt Yuv for Viksit Bharat
                                                event."
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/smart hackthon 2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">AICTE Smart India Internal Hackathon
                                                    2026</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University organised the AICTE
                                                Smart India Internal Hackathon – 2026 through the Innovation & Incubation
                                                Cell, Startup Cell and CSE – Artificial Intelligence Department.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/research ethics.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Research & Development Department, organized
                                                an awareness programme for faculty on "Research Ehitcs in the AI Era -
                                                Preventing Research Article Retraction" by Prof. Dr. Katta Venkataramana,
                                                Department of Civil Engineering, NITK Surathkal.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/bloodcampsept2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Blood Donation Camp</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University, in association with
                                                the Rotary Club of Madanapalle and Indian Red Cross Society, Bengaluru,
                                                organized a blood donation camp on campus.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/aiml2026.JPG" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of CSE – Artificial IntelligenceI,
                                                organized a
                                                special guest lecture on “Logistic Regression: Building Blocks of Modern
                                                Machine
                                                Learning.” by Dr. P. Shwetha, Materials Scientist & Postdoctoral Research
                                                Scientist at Ruhr University Bochum, Germany.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/global2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of MCA, organised a guest lecture
                                                on " Global Education & Career Opportunities: Study & Work Abroad" by
                                                Madhumitha S.R., Managing Director, EMbriture, Sharjah University City
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/nss-foundation-day.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">NSS Foundation Day</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS celebrated NSS Foundation Day and Principal
                                                Dr. P. Ramanathan
                                                appreciated the
                                                dedicated efforts of NSS volunteers in promoting social responsibility,
                                                environmental awareness,
                                                cleanliness, health awareness, blood donation, and community development.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Hiroyuki Ishida.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Session</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> The International Relations Department and MITS
                                                Industry Relations Cell, organised an awareness session on careers,
                                                education and opportunities in Japan by Hiroyuki Ishida, Global Entrepreneur
                                                & CEO and Founder, Mosaic Innovation Center, Bengaluru.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/eq.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> The Department of Civil Engineering, organised a
                                                guest lecture on EarthQuake Engineering & Technical Analysis of Past
                                                Earthquakes under ASCE, with the support of AICTE, New Delhi.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/tr.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Tiranga Rally</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University organised a Tiranga
                                                Rally led by NCC, NSS and NCC Air Wing, promoting patriotism, national unity
                                                and social responsibility.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/ieeewrkp.JPG" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Workshop</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of CSE - Cyber Security & MITS IEEE
                                                organised a workshop on “Industry-Ready DevOps: From Code to Deployment”,
                                                featuring industry experts from Fidelity Information Services and industry
                                                professionals.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/zoh.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Training Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University, in collaboration
                                                with Career School HR Solutions, Chennai, launched a 45-day hands-on
                                                training programme on Zoho Payroll and Zoho Books for MBA students.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/pp.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Pre-Placement Connect</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Training and Placement Departmnet, organised
                                                an on-campus Pre-Placement Connect programme with the Cognizant Recruitment
                                                Team for final-year engineering students.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/hl.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Pre-Placement Connect</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University celebrated National
                                                Handloom Day under the NSS Department, highlighting India’s rich handloom
                                                heritage and the importance of supporting handloom weavers.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/ip.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000"> Student Induction Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Student Induction Programme at MITS Deemed to
                                                be University, motivational speaker and behavioural transformation
                                                specialist Col. Ganesh Kumar addressed first-year B.Tech, BBA and BCA
                                                students on “Engineer Yourself Before You Engineer Others.”
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/td.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000"> Teachers’ Day</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University,
                                                celebrated Teachers’ Day with great enthusiasm, honouring the invaluable
                                                contribution of teachers in shaping students and society.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/aimlwk.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000"> Workshop</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science and Engineering
                                                (AI and ML), conducted a two-day Science Academies Workshop on “AI and Space
                                                Technologies for Climate and Resource Monitoring”, in collaboration with the
                                                Indian Academy of Sciences, Bengaluru; Indian National Science Academy, New
                                                Delhi; and National Academy of Sciences, Prayagraj.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/ozone.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000"> World Ozone Day</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University, celebrated World
                                                Ozone Day with an awareness programme highlighting the importance of
                                                protecting the ozone layer.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/gate.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000"> GATE–JAM</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University organised a GATE–JAM
                                                2027 Outreach Programme to create awareness among students about
                                                national-level entrance examinations and the opportunities they offer for
                                                higher education, research and career development.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/pgorientation2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Orientation Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> An Orientation Programme for MBA & MCA students
                                                was organized at MITS Deemed to be University, featuring Mr. Jaganmohan
                                                Gudluru—CEO of Gudluru Industries, former Executive Vice President of Amara
                                                Raja Batteries Ltd., and Chairman of the QCFI Tirupati Chapter as the chief
                                                guest.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/orientaton 2026-272.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Orientation Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> An orientation programme for first-year B.Tech,
                                                BBA, and BCA students was organized at MITS Deemed to be University,
                                                featuring eminent scientist and former DRDO Director General Dr. Suma
                                                Varghese as the chief guest.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/phdorientation1.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Orientation Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> The Ph.D. scholars' orientation programme at MITS
                                                Deemed to be University marked the beginning of an exciting journey of
                                                research, innovation, and academic excellence.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/book exhibition3.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">National
                                                    Library Day</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> MITS Deemed to be University celebrated National
                                                Library Day commemorating the birth anniversary of Dr. S. R. Ranganathan.
                                                The Central Library hosted a two-day
                                                book exhibition with national and international books on engineering,
                                                science, technology, management, and research.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/independance day_2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Independance Day</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The 80th Independence Day celebrations at MITS
                                                Deemed to be University were a vibrant display of patriotism, unity, and the
                                                dreams of tomorrow’s generation.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/766724008_1823458802365588_7322253522703059271_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Scholarship</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University proudly congratulates
                                                Akhila Edagottu and Jasritha Gaikwad, MBA students, for being selected for
                                                the prestigious SBI Platinum Jubilee Asha Scholarship 2026-27.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/UNAM-icf.jpeg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">International Academic Visit</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">Dr. Juan Carlos Hidalgo (Director, ICF, UNAM,
                                                Mexico) and Dr. Mohan Kumar Kesarla (Full-time Researcher and Materials
                                                Science Group Leader) visited MITS Deemed to be University for a
                                                distinguished international academic visit
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/AICTE Pragathi Scholarship.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MITS Achievement</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS achievement as 166 female B.Tech students
                                                were awarded the prestigious AICTE Pragati Merit Scholarship.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/737577963_1878686100178219_3452677742364427732_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Faculty Development Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">A Six-Day Faculty Development Programme (FDP) on
                                                "Cyber Security, Digital Forensics, and Cyber Crime Prevention" by Dr.
                                                Sivaraman Eswaran, Associate Professor, Curtin University, Malaysia was
                                                organized by
                                                Department of CSE-Cyber Security.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/gl-2026-mallesh.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">A Guest Lecture on The Future of Spatial Computing
                                                and Wearable Technologies." by Dr. Mallessham Dasari, Director of Spatial
                                                Intelligence Research Group at Northeastern Unversity, Boston, USA and Angel
                                                Investor was organized by International Relations Cell.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/yoga-2026.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">International Day of Yoga</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS celebrated 12th International Day of Yoga
                                                under the theme yoga for Healthy Ageing 2026 was organized
                                                jointly by the Department of Physical Education & Sports, Yoga & Meditation
                                                Club, and SAC Club.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/727288132_1560228809153362_8312920941694048293_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS signed a Memorandum of Understanding (MoU)
                                                with Datta Institute, Bengaluru, to enhance student skill development,
                                                industry-oriented training, and career opportunities.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/world enivonment day 2026.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">World Environment Day</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS organized World Environment Day with the
                                                esteemed presence of NSDC Vice President Mr. Varun Batra and Ethnotech
                                                Academy Chairman Dr. Kiran Rajanna.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/nccgl2026.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Program</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">An awareness program and a guest lecture on NCC
                                                Air Wing for Students and Cadets was organized MITS.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/glece2026.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">A Guest Lecture on “Career Guidance” was organized
                                                by the Department of ECE, in association with the MTS IRC and IETE Student
                                                Chapter.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/glds.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Faculty
                                                    Development Program</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> A Five-day Faculty
                                                Development Program on "Predictive Analytics through Visualization using
                                                Modern Data Tools" was organized by the Department of CSE - Data Science in
                                                collaboration with JNTU Anantapur.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/683187922_948585927926266_2680947833828639062_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Session</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify"> An insightful awareness session on "Pursuing
                                                Higher Education Abroad" was organized by International Relations Cell at
                                                MITS.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/annual day 2026.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Annual Day</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University, celebrated its 28th
                                                Annual Day with great enthusiasm and grandeur on 18th April 2026.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/671998925_939285632189629_5888350632281013887.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Industrial Visit</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering -
                                                Data Science has organized an insightful industrial visit to Cisco,
                                                Bengaluru for B.Tech 3rd year Data Science students.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/671979453_937683695683156_75467442893698057.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">ASHV-2K26</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS celebrated the valedictory ceremony of ASHV
                                                2K26 – National Level Techno-Cultural & Sports Fest, marking not just the
                                                end of an event, but the recognition of true student leadership and
                                                excellence.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/gmocs-2k26.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">GMOCS-2K26</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering
                                                organized A National Level Technical Symposium –
                                                GMOCS-2K26, fostering innovation, creativity, and industry-oriented
                                                learning. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/amaravathi-2k26.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Celebrations</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">
                                                MITS Deemed to be University joyfully celebrated the occasion of Amaravati
                                                as the State Capital, marking the moment with enthusiasm and unity. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/eclectica2k26.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">ECLECTICA-2026</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">
                                                The Department of Electronics & Communication Engineering organized A
                                                National Level Technical Symposium – ECLECTICA 2026,
                                                celebrating innovation, technology, and industry alignment. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/Azure.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">INVICTA-2K26</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">
                                                The Department of Computer Science & Technology organized a National Level
                                                Technical Symposium - INVICTA 2K26, bringing together innovation, knowledge,
                                                and industry
                                                insights. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/ashv2k26.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Ashv-2K26</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">A Two Day Techno Cultural Fest Ashv-2K26 was
                                                organized at MITS - Deemed to be University on 25th & 26th March 2026. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Innovations and Entrepreneurship Development in Engineering Education.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Technical Talk</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Departments of Computer Science & Engineering
                                                (Artificial Intelligence and Data Science) jointly organized a one-day
                                                technical lecture program on “Innovations and Entrepreneurship Development
                                                in Engineering Education”, in collaboration with AICTE (All India Council
                                                for Technical Education), New Delhi.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Code 2 AI Career.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Alumni Relations Cell and Industry–Institute
                                                Interaction Cell has signed an MoU with Code 2 AI Career, Hyderabad.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Industrial Applications of Cloud Computing using Amazon Web Services (AWS) and Docker Technologies.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Workshop</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering –
                                                Artificial Intelligence successfully organized a hands-on workshop on
                                                “Industrial Applications of Cloud Computing using Amazon Web Services (AWS)
                                                and Docker Technologies.”</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/dsaw.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Digital Skilling Excellence
                                                    Award</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University has been honored with
                                                the prestigious Digital Skilling Excellence Award at the national level
                                                during the FutureSkills Prime – Digital Bharat Talent Conclave 2026 held in
                                                New Delhi.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Smruthi Sangamam – 2026.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Smruthi Sangamam – 2026</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering
                                                (Artificial Intelligence) under the aegis of MITS Alumni Relations,
                                                successfully organized the Alumni
                                                Meet “Smruthi Sangamam – 2026.”</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/National Science Day-2026.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">National Science Day</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The NSS Unit of MITS celebrated National Science
                                                Day with great enthusiasm, commemorating the remarkable contributions of Sir
                                                C.V. Raman.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/epics-2026.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">EPICS–2K26</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering
                                                (Cyber Security) successfully
                                                organized a National Level Technical Symposium “EPICS–2K26”.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/gl-ese.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering
                                                (Artificial Intelligence & Machine Learning), organized a Special Guest
                                                Lecture on “Expert Systems in
                                                Engineering” in association with AICTE (All India Council for Technical
                                                Education), New Delhi.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/ncc-airwing.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Training Programme </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS organized A Two-Day Aeromodelling Design
                                                Training Program for NCC 11 Air Wing cadets.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Rooman Technologies.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science &
                                                Engineering has signed a Memorandum of Understanding (MoU) with Rooman
                                                Technologies Private Limited, Bengaluru.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/ieee-2026.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS conducted a special guest lecture on “VLSI
                                                and
                                                Electromagnetics: Journey from Academics to Industry” organized by the ECE
                                                Department & Skill Development Cell, with support from the MITS IETE Student
                                                Chapter.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/radio-2026.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">World Radio Day</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS organized World Radio Day
                                                celebrations under the guidance of MITS 90.8 Community Radio.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/microsoft-2026.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Industrial Visit </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">An Industrial Visit to Microsoft, Bengaluru, was
                                                organized by the Department of Computer Science & Engineering - Data Science
                                                with an enthusiastic team of 70 B.Tech 2nd Year Data Science students and
                                                faculty members.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in/public/uploads/latestnews/3k run.JPG"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Programme - 3 K Run</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS in collaboration with the Annamayya District
                                                Police Department, successfully organized a 3 Kilometer Run under the
                                                powerful slogan: “Say No to Drugs – Yes to Life”</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/ipr-2026.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Workshop</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS organized an Awareness Workshop on
                                                Intellectual Property Rights (IPR) along with an informative session on
                                                Government Funding Schemes for Micro,
                                                Small and Medium Enterprises (MSMEs).</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/blood-2026.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Blood Donation Camp</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS in association with MITS University NSS, SVS
                                                Charitable Trust, Tirupati, and Madanapalle Voluntary Blood Bank,
                                                successfully organized a Blood Donation Camp on campus.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/cancer day-2026.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">World Cancer Day</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS organized an awareness seminar on World
                                                Cancer Day to educate students about cancer and its prevention.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/77 republic day.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">77th Republic Day </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The 77th Republic Day celebrations were held with
                                                great enthusiasm at MITS (Madanapalle Institute of Technology & Science),
                                                Deemed-to-be University, Madanapalle.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/mca-Alumni-2026.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Alumni Meet </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The MCA Department of MITS (Madanapalle Institute
                                                of Technology & Science) – Deemed to be University, in collaboration with
                                                MITS Alumni Relations, successfully organized an Alumni Meet on campus.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Rampex Technologies.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science &
                                                Engineering has entered into an MoU with Chennai-based
                                                Rampex Technologies to strengthen industry–academia collaboration.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Aron Scientific.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS has entered into an MoU with Aron Scientific
                                                to strengthen research capabilities and enhance industry–academia linkages
                                                for Mechanical Engineering students.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Swasthatha.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS has
                                                entered into an MoU with Swasthatha Hospital, a unit of the Satsang
                                                Foundation founded by Padma Bhushan Dr. Mohammad Ali, to strengthen
                                                healthcare support and collaborative services for the MITS community.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/High-Octane Internal Hackathon.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Internal Hackathon </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science and Engineering
                                                - Cyber Security hosted a High-Octane Internal Hackathon - 2026.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in/public/uploads/latestnews/Flight with Responsibility.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Programme </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Mechanical Engineering in
                                                collaboration with the Drone Technology Club under the SAC, organized an
                                                awareness programme on “Flight with Responsibility –
                                                Drone
                                                Operation Safety Protocols.”</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/HCL Guvi.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering
                                                (Artificial Intelligence & Machine Learning) has signed a Memorandum of
                                                Understanding (MoU) with HCL Guvi, a leading skill development organization
                                                from Chennai.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/aegis of IETE.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Electronics and Communication
                                                Engineering , under the aegis of IETE, organized a guest lecture on “Digital
                                                Twin Medicine &
                                                Autonomous Driving Systems.” </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/IEI-2025.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Hands-on Workshop </span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering,
                                                in association with the Institution of Engineers India (IEI) Student
                                                Chapter, successfully organized a two-day hands-on workshop on “Quality
                                                Mindset and Test Automation.” </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/cs-Hands-on Workshop.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Hands-on Workshop cum
                                                    Hackathon</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering
                                                (Cyber Security), organized a one-week Hands-on Workshop cum Hackathon on
                                                Ethical Hacking and Cyber Security for students. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/16 NCC Cadets.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Trekking Expedition</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">16 NCC Cadets from MITS Deemed to be University
                                                Successfully Complete All India Trekking Expedition – Shivaji Trail Trek
                                                2025.</p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/mou-AI-ML.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">The Department of Computer Science & Engineering
                                                (Artificial Intelligence & Machine Learning) has signed a Memorandum of
                                                Understanding (MoU) with Chennai-based Hackers
                                                Infotech, aiming to enhance industry exposure and employability for
                                                students.</p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img src="https://www.mits.ac.in//public/uploads/latestnews/IPR.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">National Level Workshop</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">A two-day National Level Workshop on Article
                                                Presentation, Research Paper Publications, and the Importance of
                                                Intellectual Property Rights (IPR) was successfully conducted, empowering
                                                students with critical insights into research, innovation, and academic
                                                publishing.</p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/mou-Wollemia Infosec Technologies.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University, has signed a
                                                Memorandum of Understanding (MoU) with Wollemia Infosec Technologies Pvt
                                                Ltd, Bengaluru. </p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img"><img
                                        src="https://www.mits.ac.in//public/uploads/latestnews/mou-Bellu AI.jpg"
                                        alt="MITS News"></div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU</span></strong></p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">MITS Deemed to be University has signed an MoU
                                                with Bellu AI, a pioneering AI company founded by one of our alumni.</p>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/tally.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Hands-on Training Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">The School of Management at MITS Deemed to be
                                                University, conducted a 5-Day Hands-on Training Programme on TallyPrime for
                                                Final Year MBA (Finance) students. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/vidya.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">MITS Deemed to be University conducted an
                                                Education Loan Awareness Programme in collaboration with State Bank of
                                                India, helping students understand how to access government-supported
                                                education
                                                loans through the Vidyalakshmi Portal. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/588482782_829574929827367_989415323385867237_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Chain Activities Exhibition</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">The Department of Management Studies, in
                                                collaboration with the Entrepreneurship Development Cell, conducted an
                                                insightful Value Chain Activities Exhibition at MITS Deemed to be
                                                University. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/590788256_830443473073846_8426465408685611204_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Sakura Science Exchange Program
                                                    2025</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">A Team of Seven final year B.Tech students led by
                                                Dr. Vamsi Bandi, visited the National Institute of Technology (KOSEN),
                                                Ichinoseki College, Japan as part of the Sakura Science Exchange Program
                                                2025. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/bowling mou.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Global Academic Collaboration</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">A distinguished delegation from Bowling Green
                                                State University (BGSU), Ohio, USA, visited MITS Deemed to be University,
                                                Madanapalle, marking a key milestone in global academic collaboration. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/boold-donation-camp.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Blood Donation Camp </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">A successful Blood Donation Camp was organized at
                                                MITS Deemed-to-be University, Madanapalle, in collaboration with Sri Deep
                                                Blood Center, Rayachoti, and supported by HDFC bank, Madanapalle. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/mou-DX-EDGE.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">MoU </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">MITS Deemed-to-be University signed a Memorandum
                                                of Understanding (MoU) with DX-EDGE at the Viksit Bharat Vision Summit 2025
                                                in Visakhapatnam to enhance future-ready skills for its students and
                                                faculty. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/581435964_819021510882709_4243396244935346410_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Fresher's Day </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">Fresher's Day 2025 was celebrated with great
                                                enthusiasm at MITS Deemed to be University. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/AI in Robotics and Drone Technologies.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">A guest lecture on “The Role of Artificial
                                                Intelligence (AI) in Robotics and Drone Technologies” was organized by the
                                                Department of Mechanical Engineering at MITS. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/574550628_811433061641554_7631042500343788799_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Alumni Meet </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">The Department of Civil Engineering organized an
                                                Alumni Meet on campus and shared industry insights, current trends, and
                                                future possibilities in Civil Engineering, providing valuable guidance to
                                                the present students. </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/skill.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Skill Development Programme </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">A six-day Skill Development Programme on Power BI
                                                was organized by the Skill Development Cell in collaboration with the School
                                                of Management.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/mind.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Parent-Teacher Meeting </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">The Department of Cyber Security organized a
                                                Parent-Teacher Meeting between parents and faculty for the holistic
                                                development of students.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/make.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Hackathon </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">A Two Day Hackathon "MAKE-A-THON 2025 – Make
                                                for Madanapalle" was organized by the Department of CSE (Data Science)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/ieee-2025.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">IEEE Day </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">The Department of CSE (Artificial Intelligence)
                                                celebrated IEEE Day 2025 by organizing a guest lecture on “The Evolution of
                                                Artificial Intelligence and Digital Transformation.”</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item d-flex">
                                <div class="new-img">
                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/kotak.jpg" alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Workshop </span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">

                                            <p style="text-align:justify">A Two-Day Workshop on "Financial Education for
                                                Young Citizens" and "Securities Market Awareness" was organized by
                                                School of Management in collaboration with Kotak Securities.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- <div class="item d-flex">
                                                                                                                                                                                                                                                                                                                                                                                                <div class="new-img">
                                                                                                                                                                                                                                                                                                                                                                                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/exploring.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                        alt="MITS News">
                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                <div class="news-txt new-news-text">
                                                                                                                                                                                                                                                                                                                                                                                                    <h3>
                                                                                                                                                                                                                                                                                                                                                                                                        <p><strong><span style="color:#990000">Guest Lecture </span></strong>
                                                                                                                                                                                                                                                                                                                                                                                                        </p>
                                                                                                                                                                                                                                                                                                                                                                                                    </h3>
                                                                                                                                                                                                                                                                                                                                                                                                    <div class="flex">
                                                                                                                                                                                                                                                                                                                                                                                                        <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                            <p style="text-align:justify">The Department of CSE (AI), celebrated IEEE Day
                                                                                                                                                                                                                                                                                                                                                                                                                2025 by organizing a guest lecture on “The Evolution of
                                                                                                                                                                                                                                                                                                                                                                                                                Artificial Intelligence and Digital Transformation.”</p>
                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                            </div> -->



                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/ieeeday.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">IEEE Day</span></strong>
                                        </p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">IEEE Day was celebrated at MITS bringing together
                                                bright minds, dedicated faculty, and passionate innovators to honor the
                                                spirit of technology and collaboration.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>

                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/asce.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Parent-Student Interaction
                                                    Session</span></strong>
                                        </p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">The Department of Civil Engineering at MITS, in
                                                collaboration with the American Society of Civil Engineers (ASCE), organized
                                                an insightful Parent-Student Interaction Session.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>


                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://www.mits.ac.in//public/uploads/latestnews/skanda.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Health & Blood Donation Camp</span></strong>
                                        </p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">The NSS Unit of MITS, in collaboration with Lions
                                                Club Madanapalle, Government Area Hospital, and Skanda Super Speciality
                                                Dental Hospital, successfully organized a Health & Blood Donation Camp on
                                                campus.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>


                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/art.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Programme</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">An Awareness Programme on National-Level Article
                                                Presentation &amp; Paper Publications was organized by Department of
                                                Computer Science &amp; Engineering.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/dev.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Workshop</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">A 2-Day Hands-on Workshop on &ldquo;DevOps
                                                Vanguard: Tools and Tactics Transformation&rdquo; was organized by the
                                                Department of Computer Science &amp; Engineering in association with MITS
                                                ISTE Students&rsquo; Chapter.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/hack.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Internal Hackathon (SIH) -
                                                    2025</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">MITS Deemed to be University conducted the AICTE
                                                Smart India&nbsp; Internal Hackathon (SIH)-2025 a platform designed to
                                                nurture innovation, problem-solving, and teamwork among students.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/c3a661538900263efc85bee8a66bf1a5.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Blood Donation Camp</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p>MITS, in association with Rotary Club, Madanapalle &amp; Indian Red Cross
                                                Society, Karnataka, organized a Mega Blood Donation Camp.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/ozone1.JPG" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">World Ozone Day</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">World Ozone Day was organized by Department of
                                                Chemistry at MITS&nbsp;<span dir="auto">with insightful discussions and
                                                    awareness activities&nbsp;</span>on 16th September 2025.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/d7c521613de8217d6de06ae0114a8306.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Induction Programme</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">MITS, hosted MBA Freshers&rsquo; Induction
                                                Programme and emphasized on the need for students to build a powerful
                                                combination of&nbsp;Technical knowledge, Adaptability &amp; foresight,
                                                Digital skills &amp; Industry exposure.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/93d5a1bee60170e33efbe448fcd7b3c8.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">MITS NCC Cadets</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">MITS NCC Cadets have achieved 100% results in the
                                                prestigious &#39;B&#39; and &#39;C&#39; Certificate Examinations for the
                                                Academic Year 2024-25.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/suicide.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Programme</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">An awareness programme on World Suicide Prevention
                                                Day, was organized by the NSS and NCC units of MITS Deemed to be University
                                                to highlight the importance of mental health on 10th September 2025.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/128c07c14e99bc2a09260cceec26db3e.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Guest Lecture</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">The Department of Management Studies hosted&nbsp;
                                                a guest lecture on how AI, Blockchain, Cloud Computing, IoT, 5G, and Big
                                                Data are reshaping the way businesses operate, driving innovation, and
                                                empowering leaders of tomorrow.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/induction.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><span style="color:#990000"><strong>Session</strong></span></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">MITS Deemed to be University hosted a session on
                                                &quot;How to Transform Student Ideas into Business&quot;&nbsp;as part of the
                                                MBA &amp; MCA Induction Program.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/086f0af1a137f3a57edf6ea93356bf0c.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">NIRF Ranking</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">Madanapalle Institute of Technology &amp; Science
                                                - Deemed to be University has secured a position in the 201-300 band under
                                                the Engineering Category in NIRF 2025 Rankings.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/a51f51679f4065e76d0070258de98280.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Session</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">The NSS wing organized a Fire Safety Awareness
                                                Session on campus.The program was graced by Mr. Shivappa, Fire
                                                Sub-Inspector, Madanapalle, who demonstrated essential fire prevention
                                                methods and emergency response protocols for students and staff.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/d516291612c99a0943e0919cefb10d6c.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Awareness Seminar</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">An Awareness Seminar on Job Opportunities for
                                                First Year B.Tech Students, was organized at MITS Deemed to be University.
                                            </p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/inuagaration.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Inauguration</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">Inaugurated the MBA, MCA &amp; M.Tech programs
                                                (Batch 2025) with the presence of distinguished guests including Dr. Siva
                                                Mahesh, Co-founder &amp; Director, International Startup Foundation (ISF),
                                                Bangalore.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/teachers day.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">Teachers&#39; Day</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">Teachers&#39; Day celebrations were held at MITS
                                                Deemed to be University on 5th September 2025.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/54510fd19da1edf9fb480936e864295e.jpg"
                                        alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><span style="color:#990000"><strong>Interaction </strong></span></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">MITS Deemed to be University, hosted a special
                                                interaction with esteemed officers from the Indian Army, including the
                                                distinguished Colonel who addressed our students on career opportunities in
                                                defense services, leadership, discipline, and National service.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>






                            <div class="item d-flex">

                                <div class="new-img">

                                    <img src="https://mits.ac.in/public/uploads/latestnews/singularity.jpg" alt="MITS News">

                                </div>

                                <div class="news-txt new-news-text">

                                    <h3>
                                        <p><strong><span style="color:#990000">INT&#39;L Singularity India Summit -
                                                    2025</span></strong></p>
                                    </h3>

                                    <div class="flex">

                                        <div class="news-date">

                                            <p style="text-align:justify">MITS Students and faculty attended the INT&#39;L
                                                Singularity India Summit-2025 in Association with Xarpie Labs, held on 29th
                                                &amp; 30th August 2025 at the Sheraton Grand, Bangalore.</p>





                                        </div>



                                    </div>

                                </div>

                            </div>













                            <!-- <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                    <img src="https://mits.ac.in/public/uploads/latestnews/orien.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                    <h3>
                                                                                                                                                                                                                                                                                                                                                                                                    <p><strong><span style="color:#990000">Orientation Day</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                    </h3>

                                                                                                                                                                                                                                                                                                                                                                                                    <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                    <p style="text-align:justify">The students had the incredible opportunity to
                                                                                                                                                                                                                                                                                                                                                                                                    engage with renowned motivational speaker and author Yandamuri
                                                                                                                                                                                                                                                                                                                                                                                                    Veerendranath, on orientation day&nbsp;who emphasized the importance of
                                                                                                                                                                                                                                                                                                                                                                                                    self-identity, networking, and above all - the desire to learn.</p>





                                                                                                                                                                                                                                                                                                                                                                                                    </div>



                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                    </div>






                                                                                                                                                                                                                                                                                                                                                                                                    <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                    <img src="https://mits.ac.in/public/uploads/latestnews/ria.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Orientation Programme</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">An inspiring Orientation Program for our freshers,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    featuring a cutting-edge session on AI Robotics, showcasing Ria - a glimpse
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    into the future of innovation.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/human values.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Faculty Development Programme</span></strong>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS organized a Faculty Development Programme on
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Human Values inspiring program focused on nurturing compassion, creativity,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    self-care, and purpose among our educators&mdash;echoing the values.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/ieee.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Orientation Programme</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS organized an inspiring IEEE Student Chapter
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Orientation Programme on QNX-Based Embedded Real-Time Systems&nbsp;to guide
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    and empower young students aspiring to pursue a career in engineering and
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    technology.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/computing.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Faculty Development Programme</strong></span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS organized a Faculty Development Programme
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    (FDP) focused on &ldquo;Future of Computing &ndash; Artificial Intelligence,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Quantum, and Beyond&rdquo;.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/repro.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Awareness Programme</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>MITS hosted a large-scale E-Programming &amp; AI Mindset Awareness Programme
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    that sparked curiosity and innovation among 800+ students.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/rese.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Training Programme</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS organized a Research Methodology Training
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Programme aimed at strengthening academic research culture among faculty.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/70896477fbc4b96b6ec2e0d778638350.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Seminar</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The Institution Innovation Council (IIC) at MITS
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    hosted a seminar on &ldquo;Next New AI Venture Studio,&rdquo; guiding our
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    faculty towards innovation-driven teaching with AI integration.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/90aea6a2466818d4f090ee4a7e4e604e.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Session</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The Department of CSE (AI&amp;DS) conducted an
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    insightful Data Coding session in collaboration with Student Chapter CSI at
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    MITS.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/excel.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">EXCELSIS&ndash;25</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS organized&nbsp;EXCELSIS&ndash;25 inspiring
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    moments of innovation, leadership, and student engagement.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/environment.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Environment Day</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS hosted an impactful Environment Day event
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    featuring insightful sessions on sustainability and environmental
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    protection.&nbsp;</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/fire.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Fire Safety Drill</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS conducted a Fire Safety Drill to train
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    students and staff on emergency response and evacuation procedures.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/ielts.JPG" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Awareness Programme</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS organized an IELTS Awareness Programme for
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    guiding aspiring graduates towards international education and
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    careers.&nbsp;</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/craft.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Craft-2K25</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The Film &amp; Cultural Club at MITS organized
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Cinema Craft-2K25, a vibrant platform where passion for cinema meets student
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    innovation.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/f00c432c8052c4d49ef3aee0a3481795.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Blood Donation Drive</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS organized a Blood Donation Drive on campus,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    where students, faculty, and staff came forward to support this life-saving.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/ambedkar.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Event</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS solemnly commemorated the 134th Birth
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Anniversary of Dr. B.R. Ambedkar with great reverence on campus.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/annual.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Annual Day</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">Madanapalle Institute of Technology &amp; Science
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    celebrated its 27th Annual Day with grandeur and purpose.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/hr.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>HR Connect 2K25</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS hosted HR Connect 2K25, themed &ldquo;Careers
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    for Tomorrow&rdquo; for Students at MITS.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/recent.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Workshop</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A Workshop on &ldquo;Recent Trends in AI &amp;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Robotics&rdquo; was organized by the Department of CSE &amp; IEEE.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/invicta.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">National Level Technical
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Symposium</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A One-Day National Level Technical Symposium on
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    &quot;INVICTA-2K25&quot; was organized by Department of Computer Science and
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Technology.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/cita.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">National Level Technical
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Symposium</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A One-Day National Level Technical Symposium on
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    &quot;CITA-2025&quot; was organized by Department of Civil Engineering.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/aimex.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">National Level Technical
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Symposium</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A One-Day National Level Technical Symposium on
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    &quot;AIMAX-2K25&quot; was organized by Department of CSE (AI &amp; ML).</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/mecho.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">National Level Technical
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Symposium</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A One-Day National Level Technical Symposium on
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    &quot;MECHONANCE-2025&quot; was organized by Department of Mechanical
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Engineering.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/1586923c79904fa2a4a3f0b76452159f.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">MoU</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS has signed a landmark MoU with QNX Pi Square
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Technologies to promote advanced innovation, research, and industry-driven
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    training in Embedded Systems and Automotive Software domains.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/inspire.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">INSPIRE-2025</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">An International Conference-cum-Workshop
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    &ldquo;INSPIRE-2025&rdquo; on Sustainable Practices and Innovations in
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Research &amp; Engineering was organized by Department of CSE-Data Science.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/ip.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">National IP Yatra 2025</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">An inspiring Two-Day Event National IP Yatra 2025
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    on Intellectual Property, sponsored by the Ministry of MSME, Govt. of India
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    was organized at MITS..</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/award.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Award</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>A Faculty Incentive Award Function was organized at MITS to appreciate the
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    outstanding research contributions&nbsp; by our esteemed faculty members
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    during the academic year 2023&ndash;24.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/earth.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">World Water Day</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The NCC unit of MITS organized an awareness event
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    on the occasion of World Water Day, emphasizing the importance of water
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    conservation and sustainable usage.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/inspection.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">NCC Air Wing</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">An official inspection of the NCC Air Wing was
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    held at Madanapalle Institute of Technology &amp; Science.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/drone.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Drone Technology Club</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">Drone Technology Club at MITS aims to inspire
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    innovation, encourage research, and enhance skill development in the dynamic
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    field of drone technology, making it accessible to students across all
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    disciplines.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/yoga.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Seminar</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">An <span dir="auto">Awareness Seminar on
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Meditation &amp; Yoga</span> was organized by the Student Activity
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Centre (SAC) and Yoga &amp; Meditation Club at MITS, for B.Tech students.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/tech.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Tech Club</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The Tech Club of MITS, organized the Tech
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Intellect Challenge an exciting competition designed to test and sharpen the
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    technical and analytical skills of our students.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/657f821c28d0cd42003dbebe584dea5d.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">MoU</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS has signed a prestigious Memorandum of
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Understanding (MoU) with Aizu University, Japan, marking a significant
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    milestone in international academic collaboration.</p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>&nbsp;</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/782f5a5fe7e2fce07780d5dce42ee340.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Workshop </span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The Department of Computer Science and Engineering
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    (Artificial Intelligence and Machine Learning) organized a three-day
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    workshop on AI and ML Product Development.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/women.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">International Women&rsquo;s
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Day</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS celebrated International Women&rsquo;s Day
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    was celebrated at MITS with great enthusiasm and joy.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/rivier.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Visit</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">Ms. Barriga Dey, The Director of Strategic Global
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Engagement from Riviere University, Nashua, New Hampshire, USA, visited
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Madanapalle Institute of Technology &amp; Science.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/3b14b09e619ddb16f4fd3c0d2a27b5b4.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">MoU</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS has taken a significant step towards global
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    academic collaboration by signing a Memorandum of Understanding (MoU) with
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Bowling Green State University (BGSU), USA.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/483906668_626763886775140_7513126776492312671_n.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><span dir="auto">National IP Yatra 2025</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>A Two-Day Event Exploring &quot;How IP Shapes the Future of Innovation&quot;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    was organized by by IPFC, on 21st &amp; 22nd March 2025.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/fd0d53809ba841d8c9039c6e26efbca7.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000"><span dir="auto">Union Ministry of
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Education</span> </span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify"><span dir="auto">The Institutional Innovation
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Council (IIC) at MITS has been awarded the highest 4-star rating (out of
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        5) for its commitment to fostering an innovation-driven
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        ecosystem.</span></p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/mobile.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><span style="color:#990000"><strong>Workshop</strong></span></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A Three-Day Workshop on &quot;Web and Mobile App
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Development: From Basics to Deployment.&quot; was organized by&nbsp;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Department of Computer Science and Engineering - AI &amp; ML.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/6826723ef250dceab64b52669d0ecee9.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">NCC</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The NCC cadets of MITS, successfully completed a
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    trekking expedition to the scenic Horsley Hills as part of their training
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    programme.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/fdp.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Faculty Development Programme</span></strong>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A Five-Day Faculty Development Programme on
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    &ldquo;Advanced Machine Learning and AI Methods Using MATLAB for Engineering
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    and Industry&rdquo; was&nbsp;organized by&nbsp;Department of ECE.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/coding.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Coding Club</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS, has launched a Coding Club under the Student
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Activity Center (SAC) to foster innovation and enhance coding skills among
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    students.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/swayam.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Swayam NPTEL</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS, has achieved a remarkable milestone for
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    NPTEL Online Certification Examinations (July&ndash;December 2024 session)
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    by being ranked among the top 20 institutions at the national level with an
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    AAA rating.</p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>&nbsp;</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/e6bf2b99068363e1edca999646ecbbfd.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Ashv 2025</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p>MITS proudly celebrated Ashv 2025, the National Level Techno-Cultural-Sports
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Fest, with great enthusiasm and grandeur.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/d4951d80ba249fcceebf901eb12b932b.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Blood Donation Camp</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS, in association with&nbsp; Lions Club,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Madanapalle organized a Blood Donation Camp to promote the spirit of
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    generosity and social responsibility.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/b4b4f922c2781c9fac7bd7dbba2c4c95.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Guest Lecture</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">A Guest Lecture on &quot;Career Readiness &amp;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Industry Expectations&quot; featuring Mr. Sunil Deshpande, Regional Manager
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    - Campus Solutions, SHL India Private Limited, as the chief guest.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/cse.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Workshop</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS, in collaboration with Andhra Pradesh State
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Skill Development Corporation (APSSDC), successfully organized a
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    comprehensive workshop on Unity 3D Game Development.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/peda.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Workshop</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">MITS, organized a workshop on &quot;National
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Credit Framework: Revamping Curriculum, Pedagogy, and Evaluation&quot; aimed
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    at enriching academic excellence and innovation.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/voters day.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000"><span dir="auto">National Voters&#39;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Day</span></span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The National Service Scheme (NSS) Unit of MITS
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    organized National Voters&#39; Day to raise awareness about the significance
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    of voting and to encourage young voters to actively participate in the
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    democratic process.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>






                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/iete.jpg" alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">Inauguration </span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The Department of ECE and EEE proudly inaugurated
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    the IETE Student Forum (ISF) at MITS.</p>





                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>



                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->



                            <!-- <div class="item d-flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="new-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/latestnews/MITS Foundation Logo.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alt="MITS News">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="news-txt new-news-text">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p><strong><span style="color:#990000">MITS Foundation Logo</span></strong></p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="flex">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="news-date">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <p style="text-align:justify">The MITS Foundation Logo was officially unveiled
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    at Madanapalle Institute of Technology &amp; Science (MITS) by the College
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Principal, Dr. C. Yuvaraj.</p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>





    <div class="video-part">

        <img src="https://mits.ac.in/public/uploads/homepage/College Image1.jpg" alt="Mits Member">

        <div class="video-icon">

            <a data-fancybox="video-gallery" class="iframe" href="https://www.youtube.com/watch?v=9wWB38Pkkak&t=9s"
                aria-label="Mits">
                <img src="{{ asset('images/video-icon.png') }}" alt=""> <br>

                <span> MITS Campus Tour</span></a>

        </div>

    </div>




    <div class="upc-event">

        <div class="container">

            <div class="heading text-center mb-4">

                Latest <span>Events</span>

            </div>

            <ul class="d-flex flex-wrap">
                <!-- <li class="">

                                                                        <div class="eve-img">

                                                                            <img src="https://mits.ac.in/public/uploads/upcomingevents/alumni2026.jpg" alt="MITS Event">

                                                                        </div>

                                                                        <div class="eventxt">

                                                                            <h3>🎉 A Proud Moment for MITS Alumni!</h3>

                                                                            <div class="d-flex flex-start event-detail">

                                                                                <p>

                                                                                    <i class="fa-solid fa-calendar-days"></i>

                                                                                    2026-10-26

                                                                                </p>

                                                                                <p>

                                                                                    <i class="fa-solid fa-clock"></i>

                                                                                    09:00:00 -
                                                                                    5:00:00

                                                                                </p>

                                                                                <p>

                                                                                    <i class="fa-solid fa-location-dot"></i>

                                                                                    Madanapalle Institute of Technology & Science

                                                                                </p>

                                                                            </div>

                                                                            <div class="text" style="text-align: justify;"> We are delighted to announce the official launch of
                                                                                the MITS Alumni Newsletter 2025–26 by our esteemed Founder & Chancellor, Dr. N. Vijaya Bhaskar
                                                                                Choudary Garu. Heartfelt thanks to all our alumni for their valuable contributions and continued
                                                                                support!
                                                                            </div>


                                                                            <a href="https://publuu.com/flip-book/1203946/2678921" target="_blank" class="readmore"
                                                                                aria-label="Mits">READ
                                                                                MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                                                                             <a href="https://inspire-2026.vercel.app/registration" target="_blank"
                                                                                        class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                                                                            class="fa-solid fa-arrow-right-long"></i></a> 

                                                                        </div>

                                                                    </li> -->

                <li class="">

                    <div class="eve-img">

                        <img src="https://mits.ac.in/public/uploads/upcomingevents/epics-2026.png" alt="MITS Event">

                    </div>

                    <div class="eventxt">

                        <h3>EPICS 2K26 2.O</h3>

                        <div class="d-flex flex-start event-detail">

                            <p>

                                <i class="fa-solid fa-calendar-days"></i>

                                2026-11-04

                            </p>

                            <p>

                                <i class="fa-solid fa-clock"></i>

                                09:00:00 -
                                5:00:00

                            </p>

                            <p>

                                <i class="fa-solid fa-location-dot"></i>

                                Madanapalle Institute of Technology &amp; Science

                            </p>

                        </div>

                        <div class="text" style="text-align: justify;"> A One-Day National Level Technical Symposium &quot;EPICS
                            2K26 2.O&quot; was organized by Department of Computer Science &amp; Engineering &ndash; (Cyber Security) on
                            04th November 2026.
                        </div>


                        <a href="https://mits.ac.in/public/uploads/upcomingevents/epics-2026.pdf" target="_blank" class="readmore" aria-label="Mits">READ
                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                        <a href="https://mits.ac.in/public/uploads/upcomingevents/epics-2026.pdf" target="_blank"
                            class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                class="fa-solid fa-arrow-right-long"></i></a>

                    </div>

                </li>
                <li class="">

                    <div class="eve-img">

                        <img src="https://mits.ac.in/public/uploads/upcomingevents/GMOCS 2K26-2.0.jpg" alt="MITS Event">

                    </div>

                    <div class="eventxt">

                        <h3>GMOCS 2K26-2.0</h3>

                        <div class="d-flex flex-start event-detail">

                            <p>

                                <i class="fa-solid fa-calendar-days"></i>

                                2026-10-31

                            </p>

                            <p>

                                <i class="fa-solid fa-clock"></i>

                                09:00:00 -
                                4:00:00

                            </p>

                            <p>

                                <i class="fa-solid fa-location-dot"></i>

                                Madanapalle Institute of Technology & Science

                            </p>

                        </div>

                        <div class="text" style="text-align: justify;">A One Day National Level Technical Symposium –
                            GMOCS-2K26 (2.0), was organized by Department of Computer Science & Engineering on 31st
                            October 2026 to encourage innovation, creativity, technical excellence, and problem-solving
                            skills.
                        </div>


                        <a href="https://mits.ac.in/public/uploads/upcomingevents/GMOCS 2K26.pdf" target="_blank"
                            class="readmore" aria-label="Mits">READ
                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                        <a href="https://docs.google.com/forms/d/e/1FAIpQLSdLvsbro5zcnQrFqkb2TwX4wqk2kQUQ1CexKYm7AvKKVDB1Lw/viewform"
                            target="_blank" class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                class="fa-solid fa-arrow-right-long"></i></a>

                    </div>

                </li>
                <li class="">

                    <div class="eve-img">

                        <img src="https://mits.ac.in/public/uploads/upcomingevents/polysportsfest.JPG" alt="MITS Event">

                    </div>

                    <div class="eventxt">

                        <h3>MITS NATIONAL POLY SPORTS FEST 2027</h3>

                        <div class="d-flex flex-start event-detail">

                            <p>

                                <i class="fa-solid fa-calendar-days"></i>

                                2027-01-06

                            </p>

                            <p>

                                <i class="fa-solid fa-clock"></i>

                                09:00:00 -
                                5:00:00

                            </p>

                            <p>

                                <i class="fa-solid fa-location-dot"></i>

                                Madanapalle Institute of Technology &amp; Science

                            </p>

                        </div>

                        <div class="text" style="text-align: justify;">MITS &ndash; Deemed to be University presents a
                            National-level inter-collegiate sports meet for Polytechnic students across India, featuring
                            Cricket and Volleyball for boys, and Throwball and Kho-Kho for girls.
                        </div>


                        <a href="https://mits.ac.in/public/uploads/upcomingevents/sports fest 2026-2027.pdf" target="_blank" class="readmore" aria-label="Mits">READ
                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                        <a href="https://forms.cloud.microsoft/r/isdefh2TVK" target="_blank" class="readmore register-btn-event"
                            aria-label="Mits">REGISTER NOW <i class="fa-solid fa-arrow-right-long"></i></a>

                    </div>

                </li>
                <!-- <li class="">

                                                                    <div class="eve-img">

                                                                        <img src="https://mits.ac.in/public/uploads/upcomingevents/anusandhan.JPG" alt="MITS Event">

                                                                    </div>

                                                                    <div class="eventxt">

                                                                        <h3>Seminar</h3>

                                                                        <div class="d-flex flex-start event-detail">

                                                                            <p>

                                                                                <i class="fa-solid fa-calendar-days"></i>

                                                                                2026-08-10

                                                                            </p>

                                                                            <p>

                                                                                <i class="fa-solid fa-clock"></i>

                                                                                09:00:00 -
                                                                                5:00:00

                                                                            </p>

                                                                            <p>

                                                                                <i class="fa-solid fa-location-dot"></i>

                                                                                Madanapalle Institute of Technology & Science

                                                                            </p>

                                                                        </div>

                                                                        <div class="text" style="text-align: justify;"> Three Days National Seminar on
                                                                            “AI Ethics and Responsible Technology:
                                                                            Building Trustworthy and Human-
                                                                            Centered Systems” was organized by Department of CSE
                                                                            (Artificial Intelligence and Machine Learning) sponsored by
                                                                            ANRF, Government of India from 10th to 12th August 2026.
                                                                        </div>


                                                                        <a href="https://mits.ac.in/anrf-aiml-aert" target="_blank" class="readmore" aria-label="Mits">READ
                                                                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                                                                        <a href="https://forms.office.com/Pages/ResponsePage.aspx?id=9sQ3trdX3ES85P7AzSAkYCAQWJYDugJFgWZmyRlP8tJUMlI0T0hFVE4xRFI4TlNGUkk1MDlPWFpJVi4u"
                                                                            target="_blank" class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                                                                class="fa-solid fa-arrow-right-long"></i></a>

                                                                    </div>

                                                                </li> -->
                <!-- <li class="">

                                                                                                                                                                                                                                                                                                                                                                <div class="eve-img">

                                                                                                                                                                                                                                                                                                                                                                    <img src="https://mits.ac.in/public/uploads/upcomingevents/mechonance 2026.JPG" alt="MITS Event">

                                                                                                                                                                                                                                                                                                                                                                </div>

                                                                                                                                                                                                                                                                                                                                                                <div class="eventxt">

                                                                                                                                                                                                                                                                                                                                                                    <h3>Mechonance-2K26</h3>

                                                                                                                                                                                                                                                                                                                                                                    <div class="d-flex flex-start event-detail">

                                                                                                                                                                                                                                                                                                                                                                        <p>

                                                                                                                                                                                                                                                                                                                                                                            <i class="fa-solid fa-calendar-days"></i>

                                                                                                                                                                                                                                                                                                                                                                            2026-04-15

                                                                                                                                                                                                                                                                                                                                                                        </p>

                                                                                                                                                                                                                                                                                                                                                                        <p>

                                                                                                                                                                                                                                                                                                                                                                            <i class="fa-solid fa-clock"></i>

                                                                                                                                                                                                                                                                                                                                                                            09:00:00 -
                                                                                                                                                                                                                                                                                                                                                                            5:00:00

                                                                                                                                                                                                                                                                                                                                                                        </p>

                                                                                                                                                                                                                                                                                                                                                                        <p>

                                                                                                                                                                                                                                                                                                                                                                            <i class="fa-solid fa-location-dot"></i>

                                                                                                                                                                                                                                                                                                                                                                            Madanapalle Institute of Technology & Science

                                                                                                                                                                                                                                                                                                                                                                        </p>

                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                    <div class="text" style="text-align: justify;"> A One Day National Level Technical Symposium
                                                                                                                                                                                                                                                                                                                                                                        Mechonance-2K26 was organized by
                                                                                                                                                                                                                                                                                                                                                                        Department of Mechanical Engineering on 15th April 2026.
                                                                                                                                                                                                                                                                                                                                                                    </div>


                                                                                                                                                                                                                                                                                                                                                                    <a href="https://mits.ac.in/public/uploads/upcomingevents/Mechonance-2k26.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                        class="readmore" aria-label="Mits">READ
                                                                                                                                                                                                                                                                                                                                                                        MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                                                                                                                                                                                                                                                                                                                                                                    <a href="https://mechonancefest2k26.netlify.app/" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                        class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                                                                                                                                                                                                                                                                                                                                                            class="fa-solid fa-arrow-right-long"></i></a>

                                                                                                                                                                                                                                                                                                                                                                </div>

                                                                                                                                                                                                                                                                                                                                                            </li> -->

                <!-- <li class="">

                                                                                                                                                                                                                                                                                                                                                                    <div class="eve-img">

                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/upcomingevents/dfesta2026.JPG" alt="MITS Event">

                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                    <div class="eventxt">

                                                                                                                                                                                                                                                                                                                                                                        <h3>DFesta-2026</h3>

                                                                                                                                                                                                                                                                                                                                                                        <div class="d-flex flex-start event-detail">

                                                                                                                                                                                                                                                                                                                                                                            <p>

                                                                                                                                                                                                                                                                                                                                                                                <i class="fa-solid fa-calendar-days"></i>

                                                                                                                                                                                                                                                                                                                                                                                2026-04-8

                                                                                                                                                                                                                                                                                                                                                                            </p>

                                                                                                                                                                                                                                                                                                                                                                            <p>

                                                                                                                                                                                                                                                                                                                                                                                <i class="fa-solid fa-clock"></i>

                                                                                                                                                                                                                                                                                                                                                                                09:00:00 -
                                                                                                                                                                                                                                                                                                                                                                                5:00:00

                                                                                                                                                                                                                                                                                                                                                                            </p>

                                                                                                                                                                                                                                                                                                                                                                            <p>

                                                                                                                                                                                                                                                                                                                                                                                <i class="fa-solid fa-location-dot"></i>

                                                                                                                                                                                                                                                                                                                                                                                Madanapalle Institute of Technology & Science

                                                                                                                                                                                                                                                                                                                                                                            </p>

                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                        <div class="text" style="text-align: justify;"> A One Day National Level Technical Symposium
                                                                                                                                                                                                                                                                                                                                                                            DFesta-2026 was organized by
                                                                                                                                                                                                                                                                                                                                                                            Department of Computer Science & Engineering - Data Science on 8th April 2026.
                                                                                                                                                                                                                                                                                                                                                                        </div>


                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/public/uploads/upcomingevents/D-Festa-2026.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                            class="readmore" aria-label="Mits">READ
                                                                                                                                                                                                                                                                                                                                                                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/public/uploads/upcomingevents/D-Festa-2026.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                            class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                                                                                                                                                                                                                                                                                                                                                                class="fa-solid fa-arrow-right-long"></i></a>

                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                </li>
                                                                                                                                                                                                                                                                                                                                                                <h1></h1> -->
                <!-- <li class="">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="eve-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <img src="https://mits.ac.in/public/uploads/upcomingevents/Project expo AI-2026.JPG"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        alt="MITS Event">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="eventxt">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <h3>Project Expo</h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="d-flex flex-start event-detail">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <i class="fa-solid fa-calendar-days"></i>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            2026-04-7

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <i class="fa-solid fa-clock"></i>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            09:00:00 -
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            5:00:00

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <i class="fa-solid fa-location-dot"></i>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Madanapallae Institute of Technology & Science

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="text" style="text-align: justify;"> An Innovation driven exhibition titled "AI Powered
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Solution Expo: Demo Day for
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        AI / Industry 4.0 Prototypes" was organized by
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Department of Computer Science & Engineering - Artificial Intelligence on 7th April 2026.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <a href="https://mits.ac.in/assets/pdf/cse/CSE - AI Hackathon poster.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        class="readmore" aria-label="Mits">READ
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <a href="https://mits.ac.in/assets/pdf/cse/CSE - AI Hackathon poster.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            class="fa-solid fa-arrow-right-long"></i></a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li> -->

                <!-- <li class="">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="eve-img">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/upcomingevents/gmocs-2k26.JPG" alt="MITS Event">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="eventxt">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <h3>GMOCS-2K26</h3>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="d-flex flex-start event-detail">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <i class="fa-solid fa-calendar-days"></i>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                2026-04-2

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <i class="fa-solid fa-clock"></i>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                09:00:00 -
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                5:00:00

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <i class="fa-solid fa-location-dot"></i>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Madanapallae Institute of Technology & Science

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="text"> A One Day National Level Technical Symposium GMOCS-2K26 was organized by
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Department of Computer Science & Engineering on 2nd April 2026.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/assets/pdf/cse/GMOCS-2K26.pdf" target="_blank" class="readmore"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            aria-label="Mits">READ
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="https://gmocs.netlify.app/events" target="_blank" class="readmore register-btn-event"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            aria-label="Mits">REGISTER NOW <i class="fa-solid fa-arrow-right-long"></i></a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </li> -->









            </ul>

        </div>

    </div>


    <div class="become-insturctor home-join-sec"
        style="background-image: url('https://mits.ac.in/public/uploads/homepage/ec95ada1c1cf97172749917491f62955.jpg">

        <div class="container flex">

            <div class="cont-left">

                <h3>Advance your knowledge and transform the lives</h3>

                <div class="text">

                    <p>
                    <p style="text-align:justify">With revolutionized education, multidisciplinary research and by
                        facilitating diligent collaboration and broadening perspectives, MITS creates a conductive
                        environment for the students, who come with sparkling ideas and transform them into truly
                        thoughtful, effective global leaders to nurture an impacted society by revitalizing the lives.</p>

                    <p style="text-align:justify">To another century of expanding minds and leading the world forward.</p>
                    </p>

                </div>



            </div>

            <div class="cont-right">



                <a href="https://mits.ac.in/contactus" aria-label="Mits">GET STARTED NOW</a>

            </div>

        </div>

    </div>



    <script type="text/javascript">

        // While you're testing

        Curator.debug = true;



        // Change FEED_ID to your unique FEED_ID

        var widget = new Curator.Waterfall({

            container: '#curator-feed',

            feedId: "68b9a853-f0ff-4369-b268-a07b146db634",

            // feedId: "102babb5-cc20-4061-b623-e8b44138bc12",

            // feedId: "0df65edc-8fdc-4d4b-ae4c-8cf91e57f3f3",

        });

    </script>






    </html>



@endsection