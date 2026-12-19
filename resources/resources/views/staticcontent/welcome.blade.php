@extends('layouts.app1')

@section('content')

    <style>
        header.header-top {
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        header.header-top ul {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            justify-content: flex-end;
            gap: 0px;
        }

        header.header-top ul li a {
            text-decoration: none;
            color: #990000;
            font-weight: 500;
            font-size: 13px;
            transition: color 0.3s;
        }

        header.header-top ul li a:hover {
            color: #007bff;
        }

        @media (max-width: 767px) {
            header.header-top ul {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
        }

        header,
        .navbar {
            margin: 0 !important;
            padding: 0 !important;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        .welcome-mits {
            margin-top: 0 !important;
            padding: 20px 0 30px;
        }

        .welcome-row {
            display: flex;
            align-items: stretch;
            gap: 24px;
            width: 100%;
        }

        .wel-left-container,
        .wel-right-container {
            min-width: 0;
        }

        .wel-left-container {
            flex: 0 0 45%;
            max-width: 45%;
        }

        .wel-right-container {
            flex: 0 0 55%;
            max-width: 55%;
            overflow: hidden;
        }

        .wel-left,
        .wel-right {
            width: 100%;
            height: 100%;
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

        .wel-left .text a.readmore {
            display: inline-block;
            margin-top: 8px;
            margin-right: 10px;
            margin-bottom: 10px;
            padding: 10px 15px;
            color: #990000;
            border: 1px solid #990000;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .wel-left .text a.readmore:hover {
            background: #990000;
            color: #fff;
        }

        .slider-wrap {
            position: relative;
            width: 100%;
        }

        .banner.owl-carousel {
            width: 100%;
        }

        .banner.owl-carousel .owl-stage-outer {
            overflow: hidden;
        }

        .banner.owl-carousel .item,
        .banner.owl-carousel .item picture,
        .banner.owl-carousel .item img {
            display: block;
            width: 100%;
        }

        .banner.owl-carousel .item img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        .banner.owl-carousel .owl-nav,
        .banner.owl-carousel .owl-dots {
            display: none !important;
        }

        .slide-image-wrap {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 6px;
        }



        /* .bannertxt h3 {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    font-size: 40px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    line-height: 1.4;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    margin-bottom: 10px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    color: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                } */

        .bannertxt {
            position: absolute;
            left: 25px;
            bottom: 25px;
            z-index: 2;
            max-width: 75%;
            color: #fff;
        }

        /* .bannertxt h3 {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            font-size: 42px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            font-weight: 700;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            line-height: 1.2;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            margin-bottom: 4px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            color: #fff;

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        }

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        .bannertxt p {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            font-size: 14px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            line-height: 1.6;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            margin-bottom: 15px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            color: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        } */

        /* Parent (important) */
        .banner {
            position: relative;
        }

        /* Container */
        .bannertxt {
            position: absolute;
            inset: 0;
            z-index: 2;
            color: #fff;
        }

        /* 🔝 TOP HEADING */
        .bannertxt h3 {
            position: absolute;
            top: 10px;
            left: 20px;
            right: 20px;

            font-size: clamp(18px, 4vw, 36px);
            /* reduced size */
            font-weight: 700;
            /* lighter than 700 */
            line-height: 1.2;
            margin: 0;
            color: #fff;
        }

        /* 🔽 BOTTOM TEXT */
        .bannertxt p {
            position: absolute;
            bottom: 110px;
            left: 20px;
            right: 20px;

            font-size: clamp(12px, 2.5vw, 14px);
            line-height: 1.5;
            margin: 0;
            /* remove extra gap */
            color: #fff;
        }

        /* .bannertxt h3 {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    font-size: 42px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    font-weight: 700;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    line-height: 1.1; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    margin-bottom: 6px; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    color: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    position: relative;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    top: -70px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                }

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                .bannertxt p {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    font-size: 14px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    line-height: 1.4; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    margin-bottom: 10px; 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    color: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                } */


        .banner-link {
            position: absolute;
            bottom: 30px;
            /* above paragraph */
            left: 20px;
            display: flex;
            gap: 10px;
        }

        .banner-link a {
            display: inline-block;
            padding: 10px 18px;
            background: linear-gradient(135deg, #990000, #cc0000);
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 30px;
            /* smooth pill shape */
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            white-space: nowrap;
            /* prevents text breaking */
            padding: 10px 22px;
            /* increased width */
        }

        /* Hover effect */
        .banner-link a:hover {
            background: linear-gradient(135deg, #007bff, #3399ff);
            transform: translateY(-2px);
            /* slight lift */
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
        }

        /* .banner-link a {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            display: inline-block;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            padding: 10px 16px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            background: #990000;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            color: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            text-decoration: none;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            font-size: 14px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            font-weight: 600;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            transition: all 0.3s ease;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        }

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        .banner-link a:hover {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            background: #007bff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            color: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        } */

        /* Bottom arrows */
        .custom-nav-bottom {
            position: absolute;
            right: 15px;
            bottom: 15px;
            display: flex;
            gap: 10px;
            z-index: 5;
        }

        .custom-arrow {
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            color: #990000;
            font-size: 22px;
            font-weight: 700;
            line-height: 42px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            transition: all 0.3s ease;
        }

        .custom-arrow:hover {
            background: #990000;
            color: #fff;
        }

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
            max-width: 400px;
            background: #fff;
            border-radius: 12px;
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @media (max-width: 1199px) {
            .wel-left .heading span {
                font-size: 24px;
            }

            .bannertxt {
                max-width: 80%;
            }

            .bannertxt h3 {
                font-size: 24px;
            }
        }

        @media (max-width: 991px) {
            .welcome-row {
                flex-direction: column;
            }

            .wel-left-container,
            .wel-right-container {
                flex: 0 0 100%;
                max-width: 100%;
                width: 100%;
            }

            .bannertxt {
                max-width: 85%;
            }
        }

        @media (max-width: 767px) {
            .welcome-mits {
                padding: 15px 0 20px;
            }

            .wel-left .heading span {
                font-size: 21px;
            }

            .bannertxt {
                left: 15px;
                bottom: 60px;
                max-width: calc(100% - 30px);
            }

            .bannertxt h3 {
                font-size: 18px;
                margin-bottom: 8px;
            }

            .bannertxt p {
                font-size: 12.5px;
                line-height: 1.5;
                margin-bottom: 10px;
            }

            .custom-nav-bottom {
                right: 10px;
                bottom: 10px;
                gap: 8px;
            }

            .custom-arrow {
                width: 36px;
                height: 36px;
                line-height: 36px;
                font-size: 18px;
            }

            .banner-link a,
            .wel-left .text a.readmore {
                font-size: 13px;
                padding: 8px 12px;
            }
        }
    </style>
    <style>
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            margin: -1px;
            padding: 0;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
    </style>

    <div id="popup" class="popup-overlay" onclick="closePopup()">
        <div class="popup-card" onclick="event.stopPropagation()">
            <button class="popup-close" onclick="closePopup()">×</button>
            <img src="https://www.mits.ac.in/cognizant2026.jpeg" alt="Popup Image">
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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     "url": "https://mits.ac.in/",
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     "address": {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       "@type": "PostalAddress",
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       "addressLocality": "Madanapalle",
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       "addressRegion": "Andhra Pradesh",
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       "addressCountry": "India"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </script>

    <div class="welcome-mits">
        <h1 class="sr-only">
            Top Deemed University in Andhra Pradesh
        </h1>
        <h2 class="visually-hidden">Best Engineering College in Andhra Pradesh</h2>
        <div class="container">
            <div class="welcome-row">

                <div class="wel-left-container">
                    <div class="wel-left">
                        <div class="heading mb-3">
                            <span><b>MITS - Deemed to be University</b></span>
                        </div>

                        <div class="text">
                            <p style="text-align:justify"><span style="font-size:14px"><b>Madanapalle Institute of
                                        Technology
                                        &
                                        Science
                                        (MITS) was established in 1998 in the scenic and serene surroundings of Madanapalle.
                                        The
                                        institute is ideally situated on a spacious 26.17-acre campus in the
                                        Madanapalle–Anantapur
                                        Highway (NH-42), near Angallu, approximately 10 km from Madanapalle.

                                        MITS was founded under the Ratakonda Ranga
                                        Reddy Educational Academy, under the leadership of Late Sri N. Krishna Kumar, M.S.
                                        (U.S.A.),
                                        the
                                        then President, and Dr. N. Vijaya Bhaskar Choudary, Ph.D. the visionary leader of
                                        the
                                        Academy.</b></span></p>

                            <p style="text-align:justify"><span style="font-size:14px"><b>With 28 years of academic
                                        excellence,
                                        MITS
                                        has earned NAAC A+ accreditation and NBA recognition for its programs. In
                                        recognition of
                                        its
                                        quality standards and contributions to higher education, the Government of India has
                                        conferred
                                        MITS the status of a Deemed to be University under Section 3 of the UGC Act, 1956.
                                        vide
                                        Notification No. 9-1/2025-U.3(A) dated 15th July, 2025.</b></span></p>


                            <p style="text-align:justify"><span style="font-size:14px"><b>MITS - Deemed to be University is
                                        now
                                        governed by the visionary and proactive leadership of Dr. N. Vijaya Bhaskar
                                        Choudary,
                                        the
                                        founder and Chancellor. Redefining the education in the international standard, MITS
                                        Deemed
                                        to
                                        be University, now continues to strive with a total commitment and dedication to
                                        establish
                                        the
                                        institution as one of the foremost centers of academic excellence in India. With
                                        well-defined
                                        strategies and action plans that align with the evolving needs of the globe, MITS
                                        Deemed
                                        to
                                        be
                                        University has set forth its educational Odyssey.</b></span>
                            </p>

                            <a href="about-us" aria-label="Mits" class="readmore">
                                READ MORE <i class="fa-solid fa-arrow-right-long"></i>
                            </a>

                            <a href="https://www.youtube.com/watch?v=9wWB38Pkkak&t=9s" target="_blank"
                                rel="noopener noreferrer" aria-label="Mits" class="readmore">
                                MITS Campus Video <i class="fa-solid fa-arrow-right-long"></i>
                            </a>

                        </div>
                    </div>
                </div>

                <div class="wel-right-container">
                    <div class="wel-right">
                        <!-- <div class="heading mb-3">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span></span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div> -->
                        <div class="slider-wrap">

                            <div class="banner owl-carousel">

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/College%20Image%20University1.JPG">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/College2026.jpg">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/College%20Image%20University1.JPG"
                                                alt="MITS">
                                        </picture>

                                        <div class="bannertxt">
                                            <h3>A Place for Learning, Expression, Discourse & Innovation.</h3>
                                            <p style="text-align:justify"><b>MITS offers amazing freedom to explore, to
                                                    experiment and to collaborate.
                                                    It’s time to become a big thinker with a real-world perspective
                                                    En-kindle
                                                    the
                                                    innovative spirit for a better tomorrow. Let us imbibe Empathy, inspire
                                                    by
                                                    Humanity, get powered by Technology.</b></p>

                                            <div class="d-flex banner-link">
                                                <a href="https://mits.ac.in/enquiryform" target="_blank"
                                                    rel="noopener noreferrer" aria-label="Mits">GET STARTED NOW</a>
                                                <a href="https://admission.mits.ac.in/" target="_blank"
                                                    rel="noopener noreferrer" aria-label="Mits">VIEW COURSES</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/Placement-University.jpg">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/Placement-University.jpg">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/Placement-University.jpg"
                                                alt="MITS placements and university collaborations showcasing student career opportunities">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/NIRF-UNI.JPG">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/NIRF-UNI.JPG">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/NIRF-UNI.JPG"
                                                alt="MITS Secured NIRF rankings in band 201-300">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/NAAC-Uni.JPG">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/NAAC-Uni.JPG">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/NAAC-Uni.JPG"
                                                alt="MITS is accredited as NAAC A+ grade University">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/dataquest%20-%20Uni-2025-26.JPG">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/dataquest%20-%20Uni-2025-26.JPG">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/dataquest%20-%20Uni-2025-26.JPG"
                                                alt="MITS Ranking in Top T-Schools">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/Career 360 - UNI.JPG">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/Career 360 - UNI.JPG">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/Career 360 - UNI.JPG"
                                                alt="MITS Ranked AAAA by Careers 360 in India">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/7.jpg">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/7.jpg">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/7.jpg"
                                                alt="University Best Principal Award for 2023">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/8.jpg">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/8.jpg">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/8.jpg"
                                                alt="MITS received Excellence award in education sector from Athithi National Telugu Monthly Excellence Award 2024">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/NPTEL-UNI.JPG">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/NPTEL-UNI.JPG">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/NPTEL-UNI.JPG"
                                                alt="MITS achieves Swayam NPTEL AAA rating">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/10.png">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/10.png">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/10.png"
                                                alt="MITS-IPFC sanctioned by Ministry of MSME">
                                        </picture>
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/Alumni Image University.JPG">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/Alumni Image University.JPG">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/Alumni Image University.JPG"
                                                alt="MITS Alumni Meet 2025">
                                        </picture>
                                    </div>
                                </div>

                                <!-- <div class="item">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="slide-image-wrap">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <picture>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <source media="(min-width:767px)"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        srcset="https://mits.ac.in/public/uploads/homepage/newimages/NPTEL Rankings-12.jpg">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <source media="(min-width:320px)"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        srcset="https://mits.ac.in/public/uploads/homepage/newimages/NPTEL Rankings-12.jpg">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <img src="https://mits.ac.in/public/uploads/homepage/newimages/NPTEL Rankings-12.jpg"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        alt="MITS achieves Swayam NPTEL AAA rating">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </picture>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div> -->

                                <div class="item">
                                    <div class="slide-image-wrap">
                                        <picture>
                                            <source media="(min-width:767px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/TIMES Uni.jpg">
                                            <source media="(min-width:320px)"
                                                srcset="https://mits.ac.in/public/uploads/homepage/newimages/TIMES Uni.jpg">
                                            <img src="https://mits.ac.in/public/uploads/homepage/newimages/TIMES Uni.jpg"
                                                alt="MITS achieved Times Engineering Award among 175 Engineering Institutions in India 2025 and 11th Rank in All India Times Engineering Ranking Survey 2026.">
                                        </picture>
                                    </div>
                                </div>

                            </div>

                            <div class="custom-nav-bottom">
                                <button type="button" class="custom-arrow custom-prev"
                                    aria-label="Previous Slide">&#10094;</button>
                                <button type="button" class="custom-arrow custom-next"
                                    aria-label="Next Slide">&#10095;</button>
                            </div>



                        </div>
                    </div>



                </div>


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

                    <p>To serve our region, nation and world through academic excellence, research relevance, and community
                        engagement while emphasizing the importance of the individuals. </p>

                    <a href="https://mits.ac.in/about-vision-mission" aria-label="Mits">READ MORE
                        <i class="fa-solid fa-arrow-right-long"></i></a>


                </li>


                <li class="text-center organe-bg" style="background:#8367b4;">

                    <div class="b-icon">

                        <img src="https://mits.ac.in/public/uploads/homepage/auton-ic.png" alt="Courses">

                    </div>

                    <h3>UGC Affairs</h3>

                    <p> MITS Institutional UGC Affairs</p>

                    <a href="https://mits.ac.in/ugcaffairs" aria-label="Mits">READ MORE
                        <i class="fa-solid fa-arrow-right-long"></i></a>


                </li>


                <li class="text-center organe-bg" style="background:#36c58e;">

                    <div class="b-icon">

                        <img src="https://mits.ac.in/public/uploads/homepage/acred-icon.png" alt="Courses">

                    </div>

                    <h3>Newsletters</h3>

                    <p>MITS Newsletter Issues</p>

                    <a href="https://mits.ac.in/newsletter" aria-label="Mits">READ MORE
                        <i class="fa-solid fa-arrow-right-long"></i></a>


                </li>


            </ul>

        </div>

    </div>


    <div class="popular-course new-popular-course">

        <div class="container">

            <div class="heading text-center">

                UG Programmes <span>Offered</span>

            </div>

            <ul class="d-flex course-item justify-content-start flex-start  ">









                <li class="">

                    <a href="https://mits.ac.in/department/9" class="d-flex" aria-label="Mits">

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

                    <a href="https://mits.ac.in/school-of-artificial-intelligence" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/001cef80bed2b297a9b3e62f633aaf2d.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CSE (AI and DS)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>




                <li class="">

                    <a href="https://mits.ac.in/cse-ai-ml" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/65b5f807ffb65e7a76bc409d38661bee.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CSE (AI and ML)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>

                <li class="">

                    <a href="https://mits.ac.in/school-of-artificial-intelligence" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/ai-researcher.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CSE (AI and Robotics)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>


                <li class="">

                    <a href="https://mits.ac.in/department/26" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/Intelligent-Design.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - CSE (CS)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>

                <li class="">

                    <a href="https://mits.ac.in/electronics-communication-engineering" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/cs.png" alt="Courses">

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

                    <a href="https://mits.ac.in/school-of-engineering" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/b6ad2df951b17fecf7ba00f4786f5bb4.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>B.Tech - Bioinformatics</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>

                <li class="">

                    <a href="https://mits.ac.in/department/6" class="d-flex" aria-label="Mits">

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

                    <a href="https://mits.ac.in/department/8" class="d-flex" aria-label="Mits">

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

                    <a href="https://mits.ac.in/electrical-electronics-engineering" class="d-flex" aria-label="Mits">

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

                    <a href="https://mits.ac.in/department/5" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/mba-icon.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>BBA</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>

                <li class="">

                    <a href="https://mits.ac.in/department/18" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/somuter-science-icon.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>BCA</h3>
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


    <div class="popular-course new-popular-course">

        <div class="container">

            <div class="heading text-center">

                PG Programmes <span>Offered</span>

            </div>

            <ul class="d-flex course-item justify-content-start flex-start  ">


                <li class="">

                    <a href="https://mits.ac.in/electronics-communication-engineering" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/mtech.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>M.Tech - ECE (VLSI Design & ES)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>



                <li class="">

                    <a href="https://mits.ac.in/department/6" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/civil-icon.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>M.Tech - CIVIL (CEM)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>

                <li class="">

                    <a href="https://mits.ac.in/department/8" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/mechanic-engineering.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>M.Tech - MECH (Automation and Robotics)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>

                <li class="">

                    <a href="https://mits.ac.in/electrical-electronics-engineering" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/electronics-engineering.png" alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>M.Tech - EEE (EV Tech)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>



                <li class="">

                    <a href="https://mits.ac.in/department/9" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/computer-science-engi-icon.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>M.Tech - CSE</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>

                <li class="">

                    <a href="https://mits.ac.in/cse-ai-ml" class="d-flex" aria-label="Mits">

                        <div class="course-img">

                            <img src="https://mits.ac.in/public/uploads/courses/65b5f807ffb65e7a76bc409d38661bee.png"
                                alt="Courses">

                        </div>

                        <div class="course-txt">

                            <h3 class="course-title">
                                <h3>M.Tech - CSE (AI and ML)</h3>
                            </h3>

                            <span class="view-more">view more <i class="fa-solid fa-arrow-right-long"></i></span>

                            <!--<a href="progarmmes" class="course-more-btn"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>-->

                        </div>

                    </a>

                </li>



                <li class="">

                    <a href="https://mits.ac.in/department/5" class="d-flex" aria-label="Mits">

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

                    <a href="https://mits.ac.in/department/18" class="d-flex" aria-label="Mits">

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

                            <script type="text/javascript">

                                // While you're testing

                                Curator.debug = true;



                                // Change FEED_ID to your unique FEED_ID

                                var widget = new Curator.Waterfall({

                                    container: '#curator-feed',

                                    feedId: "68b9a853-f0ff-4369-b268-a07b146db634",

                                    //feedId: "102babb5-cc20-4061-b623-e8b44138bc12",

                                    //feedId: "0df65edc-8fdc-4d4b-ae4c-8cf91e57f3f3",

                                });

                            </script>



                        </div>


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
                                        src="https://www.mits.ac.in/public/uploads/latestnews/760434637_1723115651959645_7215776501941081552_n.jpg"
                                        alt="MITS News">
                                </div>
                                <div class="news-txt new-news-text">
                                    <h3>
                                        <p><strong><span style="color:#990000">Induction Programme</span></strong>
                                        </p>
                                    </h3>
                                    <div class="flex">
                                        <div class="news-date">
                                            <p style="text-align:justify">An Induction Programme on Cyber Security and
                                                Physical Security for second year B.Tech students was organized by
                                                Department of Computer Science Engineering - Cyber Security.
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
                            <!-- <div class="item d-flex">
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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Ltd, Bengaluru.</p>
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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">MITS Deemed to be University, has officially
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            signed an MoU with Bellu AI, a pioneering AI company, founded by one of our
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            alumni.</p>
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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            combination of&nbsp;technical knowledge, adaptability &amp; foresight,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            digital skills &amp; industry exposure.</p>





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

                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">MITS NCC Cadets have achieved 100% results in
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            the prestigious &#39;B&#39; and &#39;C&#39; Certificate Examinations for
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            the Academic Year 2024-25.</p>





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

                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">An awareness programme on World Suicide
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Prevention Day, was organized by the NSS and NCC units of MITS Deemed to
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            be University to highlight the importance of mental health on 10th
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            September 2025.</p>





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

                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">The Department of Management Studies
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            hosted&nbsp; a guest lecture on how AI, Blockchain, Cloud Computing,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            IoT, 5G, and Big Data are reshaping the way businesses operate, driving
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            innovation, and empowering leaders of tomorrow.</p>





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

                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">MITS Deemed to be University hosted a session
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            on &quot;How to Transform Student Ideas into Business&quot;&nbsp;as part
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            of the MBA &amp; MCA Induction Program.</p>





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

                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">Madanapalle Institute of Technology &amp;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Science - Deemed to be University has secured a position in the 201-300
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            band under the Engineering Category in NIRF 2025 Rankings.</p>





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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            First Year B.Tech Students, was organized at MITS Deemed to be
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            University.</p>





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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            (Batch 2025) with the presence of distinguished guests including Dr.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Siva Mahesh, Co-founder &amp; Director, International Startup Foundation
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            (ISF), Bangalore.</p>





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

                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">Teachers&#39; Day celebrations were held at
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            MITS Deemed to be University on 5th September 2025.</p>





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
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            distinguished Colonel who addressed our students on career opportunities
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            in defense services, leadership, discipline, and National service.</p>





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

                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <p style="text-align:justify">MITS Students and faculty attended the
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            INT&#39;L Singularity India Summit-2025 in Association with Xarpie Labs,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                            held on 29th &amp; 30th August 2025 at the Sheraton Grand, Bangalore.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </p>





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
                <img src="images/video-icon.png" alt=""> <br>

                <span> MITS Campus Tour</span></a>

        </div>

    </div>




    <div class="upc-event">

        <div class="container">

            <div class="heading text-center mb-4">

                Latest <span>Events</span>

            </div>

            <ul class="d-flex flex-wrap">

                <li class="">

                    <div class="eve-img">

                        <img src="https://mits.ac.in/public/uploads/upcomingevents/inspire2026.JPG" alt="MITS Event">

                    </div>

                    <div class="eventxt">

                        <h3>INSPIRE-2026</h3>

                        <div class="d-flex flex-start event-detail">

                            <p>

                                <i class="fa-solid fa-calendar-days"></i>

                                2026-12-07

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

                        <div class="text" style="text-align: justify;"> An International Conference on Sustainable Practices
                            and Innovations in Research and Engineering "INSPIRE-2026" is being organized by
                            Department of Computer Science & Engineering - Data Science on 07th & 08th December 2026.
                        </div>


                        <a href="https://inspire-2026.vercel.app/" target="_blank" class="readmore" aria-label="Mits">READ
                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                        <a href="https://inspire-2026.vercel.app/registration" target="_blank"
                            class="readmore register-btn-event" aria-label="Mits">REGISTER NOW <i
                                class="fa-solid fa-arrow-right-long"></i></a>

                    </div>

                </li>


                <li class="">

                    <div class="eve-img">

                        <img src="https://mits.ac.in/public/uploads/upcomingevents/insa-aistcrm.JPG" alt="MITS Event">

                    </div>

                    <div class="eventxt">

                        <h3>Science Academies' Lecture Workshop</h3>

                        <div class="d-flex flex-start event-detail">

                            <p>

                                <i class="fa-solid fa-calendar-days"></i>

                                2026-09-07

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

                        <div class="text" style="text-align: justify;">Science Academies' Lecture Workshop on "A1 and Space
                            Technologies for Climate and
                            Resource Monitoring" was organized by Department of CSE - AI and ML from 07th to 08th
                            September, 2026.
                        </div>


                        <a href="https://mits.ac.in/insa-aistcrm" target="_blank" class="readmore" aria-label="Mits">READ
                            MORE <i class="fa-solid fa-arrow-right-long"></i></a>




                        <a href="https://mits.ac.in/insa-aistcrm" target="_blank" class="readmore register-btn-event"
                            aria-label="Mits">REGISTER NOW <i class="fa-solid fa-arrow-right-long"></i></a>

                    </div>

                </li>

                <li class="">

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

                </li>







            </ul>
        </div>

    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function () {

            var owl = $('.banner');

            owl.owlCarousel({
                items: 1,
                loop: true,
                margin: 10,
                nav: false,
                dots: false,
                autoplay: true,
                autoplayTimeout: 5000,
                smartSpeed: 800
            });

            // ✅ FIX: use direct variable + stopPropagation
            $('.custom-prev').click(function (e) {
                e.preventDefault();
                e.stopPropagation();
                owl.trigger('prev.owl.carousel', [500]);
            });

            $('.custom-next').click(function (e) {
                e.preventDefault();
                e.stopPropagation();
                owl.trigger('next.owl.carousel', [500]);
            });

        });
    </script>

@endsection