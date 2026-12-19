@extends('layouts.app3')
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

    <div class="welcome-mits pt-4">



        <div class="container">

            <div class="heading mb-3" style="text-align:justify">Facilities and Infrastructure for MDRF</div>
            <p style="text-align: justify;">The Multidisciplinary Research Forum (MDRF) at MITS is supported by
                comprehensive departmental facilities that
                enable collaborative research across engineering and science domains. The institution provides access to
                well-equipped laboratories, advanced software tools, and shared research infrastructure to support
                interdisciplinary innovation.</p>
            <div class="heading mb-3" style="text-align:justify">Civil Engineering</div>
            <p style="text-align: justify;">The Civil Engineering department has well-equipped laboratories for structural
                engineering and material testing.</p>
            <p style="text-align: justify;">It also includes geotechnical, environmental, and fluid mechanics labs to
                support basic and advanced studies.</p>
            <p style="text-align: justify;">The department supports research in sustainable construction and smart
                infrastructure. It also provides
                surveying and GIS tools for field work and data analysis.</p>

            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/departments/Civil Engineering Labs.pdf"
                            target="_blank">Civil Research
                            Facilities</a>
                    </li>
                </ul>
            </div>

            <div class="heading mb-3" style="text-align:justify">Mechanical Engineering</div>
            <p style="text-align: justify;">The Mechanical Engineering department has well-equipped laboratories for Design,
                Product development. Conventional Manufacturing, Advanced manufacturing, Thermal engineering, Automation and
                Robotics.</p>
            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/mech/Research Labs in the Department ME.pdf"
                            target="_blank">ME Research
                            Facilities</a>
                    </li>
                </ul>
            </div>

            <div class="heading mb-3" style="text-align:justify">Electrical & Electronics Engineering (EEE)</div>
            <p style="text-align: justify;">The Electrical and Electronics Engineering (EEE) department has well-equipped
                laboratories for power systems,
                electrical machines, and control systems. It also includes facilities for power electronics and circuit
                analysis.</p>
            <p style="text-align: justify;">The department supports research in renewable energy and energy management
                systems. Simulation tools and
                practical setups are available for designing and testing electrical systems.</p>

            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/eee/Research & Industry Supported Labs  EEE.pdf"
                            target="_blank">EEE Research
                            Facilities</a>
                    </li>
                </ul>
            </div>

            <div class="heading mb-3" style="text-align:justify">Electronics and Communication Engineering (ECE)</div>
            <p style="text-align: justify;">The Electronics and Communication Engineering (ECE) department has well-equipped
                laboratories for embedded
                systems, communication, and electronics. It includes facilities for signal processing, VLSI, and circuit
                design.</p>
            <p style="text-align: justify;">The department supports research in areas such as IoT, wireless communication,
                and smart systems. Facilities are
                available for hardware development, testing, and real-time applications.</p>

            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/departments/labs.pdf" target="_blank">ECE Research
                            Facilities</a>
                    </li>
                </ul>
            </div>

            <div class="heading mb-3" style="text-align:justify">Computer science & Engineering</div>
            <p style="text-align: justify;">The Computer Science and Engineering (CSE) department has well-equipped computer
                laboratories with advanced
                systems. It provides access to tools and software for programming, data science, artificial intelligence,
                and
                machine learning.</p>
            <p style="text-align: justify;">The department supports research in areas such as AI, Data Analytics, Cloud
                Computing, and Cybersecurity.
                Facilities are available for software development, simulation, and Data analysis.</p>

            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/cse/CSE%20Lab%20Details.pdf" target="_blank">CSE Research
                            Facilities</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/cse/AI LAB DETAILS.pdf" target="_blank">CSE-AI Research
                            Facilities</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/cse/Lab%20Details%20Dept.%20of%20CSE(Cyber%20Security).pdf"
                            target="_blank">CSE-CS Research
                            Facilities</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/departments/8787aafa08f6df23fb7e650ed58d904d.pdf"
                            target="_blank">CST Research
                            Facilities</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/departments/DS_Lab Softwares.pdf" target="_blank">CSE -
                            DS Research
                            Facilities</a>
                    </li>
                    <li>
                        <a href="#" target="_blank">CSE -
                            AI and ML Research
                            Facilities</a>
                    </li>
                </ul>
            </div>


            <div class="heading mb-3" style="text-align:justify">Chemistry</div>
            <p style="text-align: justify;">The Chemistry department has well-equipped laboratories for chemical analysis
                and material synthesis. It
                provides facilities for conducting experiments related to environmental chemistry and material science.</p>
            <p style="text-align: justify;">The department supports research in areas such as energy materials, corrosion
                studies, and sustainability.
                Facilities are available for testing, analysis, and interdisciplinary research applications.</p>


            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/bsh/Research%20Facilities%20-%20Chemistry.pdf"
                            target="_blank">Chemistry Research Facilities</a>
                    </li>
                </ul>
            </div>


            <div class="heading mb-3" style="text-align:justify">Physics</div>
            <p style="text-align: justify;">The Physics department has well-equipped laboratories for experimental
                and
                applied physics. It provides
                facilities for studies in optics, materials, and basic instrumentation.</p>
            <p style="text-align: justify;">The department supports research in areas such as advanced materials and
                nanotechnology. Facilities are
                available for testing, measurement, and interdisciplinary research applications.</p>



            <div class="publication-list">
                <ul>

                    <li>
                        <a href="https://mits.ac.in/assets/pdf/bsh/Research Facilities - Physics.pdf"
                            target="_blank">Physics Research Facilities</a>
                    </li>


                </ul>
            </div>



        </div>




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