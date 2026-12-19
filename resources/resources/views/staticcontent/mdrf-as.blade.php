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

            <div class="heading mb-3" style="text-align:justify">Administrative Support</div>
            <p style="text-align: justify;">Madanapalle Institute of Technology & Science (MITS) recognizes the growing
                importance of interdisciplinary research in addressing complex real-world challenges and has established a
                supportive administrative framework to promote such collaborations. This framework provides essential
                resources, encourages interaction among departments, and simplifies the research process for faculty and
                students working across disciplines.
            </p>
            <p style="text-align: justify;">At MITS, interdisciplinary research activities are coordinated through the
                Research & Development (R&D) Cell, functioning under the guidance of the institute leadership. The R&D Cell
                provides strategic direction, facilitates collaboration among various departments, and ensures that research
                initiatives are aligned with the institution’s academic goals and societal needs.
            </p><br>
            <div class="heading mb-3" style="text-align:justify">1. Research Clusters</div>

            <p style="text-align: justify;">Madanapalle Institute of Technology & Science (MITS) promotes interdisciplinary
                research through well-defined research clusters. These clusters bring together faculty and researchers from
                different departments to work collaboratively on common research themes, ensuring integration of knowledge
                across disciplines.
            </p>
            <div class="heading mb-3" style="text-align:justify">2. Research Funding</div>
            <p style="text-align: justify;">Madanapalle Institute of Technology & Science (MITS) provides structured
                financial and administrative support to encourage faculty and researchers to secure research funding,
                particularly for interdisciplinary projects. The institute promotes a proactive research culture by offering
                internal funding opportunities.
            </p>


            <div class="program-list">
                <ul>
                    <li style="text-align:justify">R&D Cell Support: The Research & Development (R&D) Cell actively
                        identifies suitable national and international funding opportunities and guides faculty in proposal
                        preparation, submission, and follow-up processes.</li>
                    <li style="text-align:justify">Seed Funding Initiatives: The institution provides internal seed funding
                        to support innovative interdisciplinary research projects, enabling preliminary studies, prototype
                        development, and data collection.
                    </li>
                    <li style="text-align:justify">Institutional Research Grants: MITS encourages faculty to undertake
                        collaborative research by offering internal grants and financial assistance. In recent years, the
                        institute has consistently supported faculty members with funding to initiate and strengthen
                        interdisciplinary research efforts.
                    </li>
                </ul>
            </div><br>


            <div class="heading mb-3" style="text-align:justify">3. Training and Mentorship</div>
            <p style="text-align: justify;">Madanapalle Institute of Technology & Science (MITS) emphasizes continuous
                learning and skill enhancement to promote interdisciplinary research. The institution conducts various
                training and mentoring activities to equip faculty and students with the necessary knowledge and
                competencies. Key initiatives include:
            </p>


            <div class="program-list">
                <ul>
                    <li style="text-align:justify">Workshops and Seminars: Regularly organized sessions focusing on
                        interdisciplinary research methodologies, effective research communication, and collaborative
                        teamwork.</li>
                    <li style="text-align:justify">Mentorship Programs: Senior faculty guide students and early-career
                        researchers in adopting interdisciplinary approaches and developing quality research outcomes.
                    </li>
                    <li style="text-align:justify">Faculty Development Programs (FDPs): Periodic training programs designed
                        to enhance faculty expertise in emerging areas, research tools, and interdisciplinary domains.
                    </li>
                    <li style="text-align:justify">Webinars and Capacity-Building Initiatives: Online and offline sessions
                        addressing research strategies, funding opportunities, proposal development, and project management.
                    </li>
                    <li style="text-align:justify">Proposal Writing Workshops: MITS organizes sessions and mentoring support
                        to help faculty develop strong and competitive research proposals, especially for interdisciplinary
                        themes.
                    </li>
                </ul>
            </div><br>
            <div class="heading mb-3" style="text-align:justify">4. Bridging Interdisciplinary Collaborations</div>
            <p style="text-align: justify;">Madanapalle Institute of Technology & Science (MITS) fosters interdisciplinary
                collaboration by creating platforms and support systems that encourage interaction, joint research, and
                knowledge exchange across domains. Key initiatives include:
            </p>


            <div class="program-list">
                <ul>
                    <li style="text-align:justify">Knowledge Exchange: Organizing interdisciplinary seminars, workshops, and
                        research symposiums to bring together faculty, researchers, and experts from diverse fields.</li>
                    <li style="text-align:justify">Interdepartmental Research Collaboration: Encouraging faculty to initiate
                        cross-departmental research projects with necessary administrative, technical, and logistical
                        support.
                    </li>
                    <li style="text-align:justify">Industry and Institutional Collaborations: Promoting partnerships with
                        industries, research organizations, and academic institutions to address real-world challenges
                        through interdisciplinary approaches.
                    </li>
                    <li style="text-align:justify">International Research Collaborations: Facilitating collaborations with
                        global institutions through joint research initiatives, funding opportunities, and faculty/student
                        exchange programs.
                    </li>

                </ul>
            </div><br>

            <div class="heading mb-3" style="text-align:justify">5. Research Facilities and Infrastructure:</div>
            <p style="text-align: justify;">Madanapalle Institute of Technology & Science (MITS) provides a robust ecosystem
                of shared resources and infrastructure to support interdisciplinary research and innovation. The institution
                ensures that faculty and students have access to advanced facilities, knowledge resources, and innovation
                spaces to carry out high-quality research. Key provisions include:
            </p>


            <div class="program-list">
                <ul>
                    <li style="text-align:justify">Advanced Research Facilities: Well-equipped laboratories across
                        departments to support experimental and interdisciplinary research activities.</li>
                    <li style="text-align:justify">Library and Digital Resources: Access to a wide range of scientific
                        journals, e-books, research databases, and digital repositories that facilitate cross-disciplinary
                        learning and research.
                    </li>
                    <li style="text-align:justify">Intellectual Property and Innovation Support: Guidance and support for
                        patent filing, intellectual property rights (IPR), and technology transfer to promote research
                        commercialization.
                    </li>
                </ul>
            </div><br>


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