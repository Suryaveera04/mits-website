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

                    <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/research/ad-1.JPG">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/research/ad-1.JPG">

                    <img src="https://mits.ac.in/public/uploads/research/ad-1.JPG" alt="MITS">

                </picture>

                <!-- <div class="container">

                                                    <div class="bannertxt">

                                                        <h3>A Place for Learning, Expression, Discourse & Innovation.</h3>

                                                        <p>MITS offers amazing freedom to explore, to experiment and to collaborate.
                                                            It’s time to become a big thinker with Real-World perspective En-kindle the innovate spirit for a
                                                            better tomorrow.
                                                            Let us imbibe Empathy, inspire by Humanity, get powered by Technology</p>

                                                        <div class="d-flex banner-link">


                                                            <a href="https://mits.ac.in/contactus" aria-label="Mits">GET STARTED NOW</a>

                                                            <a href="progarmme" aria-label="Mits">VIEW COURSES</a>


                                                        </div>

                                                    </div>

                                                </div> -->

            </div>


            <div class="item">

                <img src="" alt="">

                <picture>

                    <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/research/ad-2.JPG">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/research/ad-2.JPG">

                    <img src="https://mits.ac.in/public/uploads/research/ad-2.JPG" alt="MITS">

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

                            <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/research/ad-3.JPG">


                            <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/research/ad-3.JPG">

                            <img src="https://mits.ac.in/public/uploads/research/ad-3.JPG" alt="MITS">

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

                    <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/research/ad-4.JPG">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/research/ad-4.JPG">

                    <img src="https://mits.ac.in/public/uploads/research/ad-4.JPG" alt="MITS">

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

                    <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/research/ad-5.JPG">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/research/ad-5.JPG">

                    <img src="https://mits.ac.in/public/uploads/research/ad-5.JPG" alt="MITS">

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

                    <source media="(min-width:767px)" srcset="https://mits.ac.in/public/uploads/research/ad-6.JPG">

                    <!-- <source media="(min-width:320px)" srcset="https://ibeesmedia.com/mits/public/uploads/homepage/mits-mobilebanner.jpg"> -->

                    <source media="(min-width:320px)" srcset="https://mits.ac.in/public/uploads/research/ad-6.JPG">

                    <img src="https://mits.ac.in/public/uploads/research/ad-6.JPG" alt="MITS">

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

        </div>
    </div>
    <div class="welcome-mits pt-4">

        <div class="container d-flex flex-wrap justify-content-between pb-4">

            <div class="wel-left">

                <div class="heading mb-3">

                    <span> Research and Development </span>

                </div>

                <div class="text">

                    <p style="text-align:justify"><span style="font-size:14px"><strong>“Research & Development Cell
                                established at MITS promotes research, innovations, consultancy activities and also
                                facilitates the protection of Intellectual Property (IP) thus generated at MITS.”</p>

                    <div class="heading mb-3">

                        <span> Recognised Research Center </span>

                    </div>

                    <p style="text-align:justify"><span style="font-size:14px"><strong>“MITS- Where your work wins
                                Recognition and Reward as well”<br><br>

                                Approval for a college to establish a Ph.D. Research Centre denotes excellence in academic
                                pursuits. MITS has been recognized as a research centre (First college in the Rayalaseema
                                region) for Doctoral programme admissions allotted by University.</p>


                    <div class="heading mb-3">

                        <span> Enrolled Research Scholar's List </span>

                    </div>

                    <p style="text-align:justify"><span style="font-size:14px"><strong>Admitted students of the Ph.D.
                                Programme will be paid Rs.18,000/-
                                p.m. for engineering disciplines and Rs.10,000/- p.m. for management discipline up to a
                                period of three years.</p>
                    <ul>
                        <li style="text-align:justify"><a
                                href="https://mits.ac.in/assets/pdf/research/Enrolled Research Scholars-List.pdf"
                                target="_blank">List of Enrolled Research Scholars</a></li>
                    </ul>


                </div>




            </div>

            <div class="wel-right">
                <!-- <div class="slider-container">
                                                                        <div class="slider-slide active">
                                                                            <img src="https://mits.ac.in/research22.JPG" alt="Research Image 1">
                                                                            <div class="slider-caption">Innovative Research Projects</div>
                                                                        </div>
                                                                        <div class="slider-slide">
                                                                            <img src="https://mits.ac.in/research33.JPG" alt="Research Image 2">
                                                                            <div class="slider-caption">Faculty & Student Collaboration</div>
                                                                        </div>
                                                                        <div class="slider-slide">
                                                                            <img src="https://mits.ac.in/research44.JPG" alt="Research Image 3">
                                                                            <div class="slider-caption">National Level Achievements</div>
                                                                        </div>
                                                                        <div class="slider-slide">
                                                                            <img src="https://mits.ac.in/images/research5.JPG" alt="Research Image 4">
                                                                            <div class="slider-caption">Industry-Academia Partnerships</div>
                                                                        </div>
                                                                        <div class="slider-dots">
                                                                            <button class="active"></button>
                                                                            <button></button>
                                                                            <button></button>
                                                                            <button></button>
                                                                        </div>
                                                                    </div> -->

                <img src="https://mits.ac.in/public/uploads/homepage/b78a8d1fef4bb249a0defa34237ef8b7.jpg" alt="About Mits">
            </div>



        </div>



    </div>



    <!-- <div class="container">

            <div class="slider">
                <div class="slide-track">

                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/drdipankarroy(1).jpg"
                            alt="Faculty 1"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/e8ce6974dbf830579b5ea7d0adcb2d70.jpg"
                            alt="Faculty 2"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/f8dd76e2193a70ab509f589ac9f34df6.jpg"
                            alt="Faculty 3"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/f8dd76e2193a70ab509f589ac9f34df6.jpg"
                            alt="Faculty 4"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/fc9b84db32042ded85ace96100f6848f.JPG"
                            alt="Faculty 5"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/DSC_7254.JPG" alt="Faculty 6"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/DSC_7256.JPG" alt="Faculty 7"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/DSC_7263.JPG" alt="Faculty 8"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/DSC_7283.JPG" alt="Faculty 9"></div>
                    <div class="slide"><img src="https://mits.ac.in/public/uploads/faculty/DSC_9033.JPG" alt="Faculty 10"></div>


                </div>
            </div>

        </div> -->




    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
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






    <style>
        .slider-container {
            position: relative;
            max-width: 900px;
            height: 420px;
            margin: 40px auto;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        .slider-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
        }

        .slider-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .slider-slide.active {
            opacity: 1;
            z-index: 2;
        }

        /* Caption */
        .slider-caption {
            position: absolute;
            bottom: 25px;
            left: 40px;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Segoe UI', sans-serif;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Dots (fixed visibility) */
        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 5;
            background: rgba(0, 0, 0, 0.3);
            padding: 6px 12px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
        }

        .slider-dots button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 1px solid #fff;
            background: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dots button:hover {
            background: #fff;
            transform: scale(1.1);
        }

        .slider-dots button.active {
            background: #fff;
            border-color: #fff;
            transform: scale(1.2);
        }
    </style>

    <div class="slider-container">
        <div class="slider-slide active">
            <img src="https://mits.ac.in/research22.JPG" alt="Research Image 1">
            <div class="slider-caption">Innovative Research Projects</div>
        </div>
        <div class="slider-slide">
            <img src="https://mits.ac.in/research33.JPG" alt="Research Image 2">
            <div class="slider-caption">Faculty & Student Collaboration</div>
        </div>
        <div class="slider-slide">
            <img src="https://mits.ac.in/research44.JPG" alt="Research Image 3">
            <div class="slider-caption">National Level Achievements</div>
        </div>
        <div class="slider-slide">
            <img src="https://mits.ac.in/images/research5.JPG" alt="Research Image 4">
            <div class="slider-caption">Industry-Academia Partnerships</div>
        </div>
        <div class="slider-dots">
            <button class="active"></button>
            <button></button>
            <button></button>
            <button></button>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const slides = document.querySelectorAll('.slider-slide');
            const dots = document.querySelectorAll('.slider-dots button');
            let index = 0;
            function showSlide(n) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === n);
                    dots[i].classList.toggle('active', i === n);
                });
            }
            dots.forEach((dot, i) => {
                dot.addEventListener('click', () => {
                    index = i;
                    showSlide(index);
                });
            });
            setInterval(() => {
                index = (index + 1) % slides.length;
                showSlide(index);
            }, 5000);
        });
    </script>

    </html>



@endsection