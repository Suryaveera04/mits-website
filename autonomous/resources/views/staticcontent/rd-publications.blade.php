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
        <div class="banner owl-carousel">



            <div class="item">

                <img src="" alt="">

                <picture>

                    <source media="(min-width:767px)"
                        srcset="https://mits.ac.in/public/uploads/research/Scopus Indexed Publications.jpg">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)"
                        srcset="https://mits.ac.in/public/uploads/research/Scopus Indexed Publications.jpg">

                    <img src="https://mits.ac.in/public/uploads/research/Scopus Indexed Publications.jpg" alt="MITS">

                </picture>



            </div>


            <div class="item">

                <img src="" alt="">

                <picture>

                    <source media="(min-width:767px)"
                        srcset="https://mits.ac.in/public/uploads/research/WoS Indexed Publications.jpg">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)"
                        srcset="https://mits.ac.in/public/uploads/research/WoS Indexed Publications.jpg">

                    <img src="https://mits.ac.in/public/uploads/research/WoS Indexed Publications.jpg" alt="MITS">

                </picture>



            </div>
            <div class="item">

                <img src="" alt="">

                <picture>

                    <source media="(min-width:767px)"
                        srcset="https://mits.ac.in/public/uploads/research/Publications AY.jpg">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)"
                        srcset="https://mits.ac.in/public/uploads/research/Publications AY.jpg">

                    <img src="https://mits.ac.in/public/uploads/research/Publications AY.jpg" alt="MITS">

                </picture>


            </div>
        </div>
        <div class="heading mb-3">Student Publication in the Academic Year 2024-25</div>


        <iframe src="https://mits.ac.in/assets/pdf/research/Student%20Publications%202024-25.pdf" width="100%" height="1000"
            style="border:none;">
        </iframe>



    </div>
    </div>




@endsection