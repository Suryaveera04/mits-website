@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <style>
        .speaker-card {
            width: 260px;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .speaker-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin: 0 auto 10px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }

        .modal-content {
            background: #fff;
            margin: 8% auto;
            padding: 25px;
            width: 70%;
            border-radius: 8px;
            line-height: 1.6;
        }

        .close {
            float: right;
            font-size: 28px;
            cursor: pointer;
        }

        button {
            background-color: #1a237e;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            font-size: 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0d47a1;
        }

        .speakers-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .speaker-card {
            background: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .speaker-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin: 0 auto 10px auto;
        }
    </style>

    <script>

        function openModal(id) {
            document.getElementById(id).style.display = "block";
        }

        function closeModal(id) {
            document.getElementById(id).style.display = "none";
        }

        window.onclick = function (event) {
            var modals = document.getElementsByClassName("modal");

            for (var i = 0; i < modals.length; i++) {

                if (event.target == modals[i]) {
                    modals[i].style.display = "none";
                }

            }
        }

    </script>
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>IEEE EDS SOCIETY SUMMER SCHOOL <br>
            "Devices, Integrated Circuits and Semiconductor Technologies<br> towards Green Computing and Sustainability <br>
            23rd to 27th June 2026

        </h1>
    </div>

    <div class="cse-section tabs-content" id="tab-2">
        <div class="container">
            <!-- <div class="heading"><span>Recent Developments In Microelectronics, Nanoelectronics and Power Electronics
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </span> </div> -->
            <!-- <div class="image"><img src="assets/images/cas.JPG" style="display: block; margin: 0 auto;" /></div> -->
            <div class="rearch-flex mt-4">
                <div class="left">
                    <ul class="courses-tab">
                        <li><a href="#ug-tab20" data-tab="ug-tab20">About MITS <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab61" data-tab="ug-tab61">About MITS EDS Summer School <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tabks" data-tab="ug-tabks">Eminent Speakers<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>

                        <li><a href="#ug-tab53" data-tab="ug-tab53">Eminent Speakers Profile<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tabrp" data-tab="ug-tabrp">Organizing Team<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>

                        <li><a href="#ug-tabtrc" data-tab="ug-tab24">Registration Details<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <!-- <li><a href="#ug-tab23" data-tab="ug-tab23">Call for Papers <i
                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                            <li><a href="#ug-tabss" data-tab="ug-tabss">Special Sessions <i
                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                            <li><a href="#ug-tabps" data-tab="ug-tabps">Panel Sessions <i
                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                            <li><a href="#ug-tab21" data-tab="ug-tab21">Paper Submission <i
                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                            <li><a href="#ug-tab27" data-tab="ug-tab27">Sponsorship Details <i
                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                            <li><a href="#ug-tab24" data-tab="ug-tab24">Important Dates<i
                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <li><a href="#ug-tab54" data-tab="ug-tab54">Contact <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                    </ul>
                </div>


                <div class="right course-tabs-content" id="ug-tab20">

                    <div class="research-box ">

                        <!-- <div class="heading mb-3">About IQAC</div> -->
                        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/EOMS Policy.pdf" width="100%" height="700"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        style="border:none;"></iframe> -->

                        <div class="heading mb-3">

                            Welcome To <span>MITS Deemed to be University</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">Madanapalle Institute of Technology &
                                    Science (MITS) was established in 1998 in the scenic and serene surroundings of
                                    Madanapalle. The institute is ideally situated on a spacious 26.17-acre campus in the
                                    Madanapalle–Anantapur Highway (NH-205), near Angallu, approximately 10 km from
                                    Madanapalle. </span></p>

                            <p style="text-align:justify"><span style="font-size:14px">MITS was founded under the Ratakonda
                                    Ranga Reddy Educational Academy, under the leadership of Late Sri N. Krishna Kumar, M.S.
                                    (U.S.A.), the then President, and Dr. N. Vijaya Bhaskar Choudary, Ph.D. the visionary
                                    leader of the Academy.</span></p>

                            <p style="text-align:justify"><span style="font-size:14px">With 27 years of academic excellence,
                                    MITS has earned NAAC A+ accreditation and NBA recognition for its programs. In
                                    recognition of its quality standards and contributions to higher education, the
                                    Government of India has conferred MITS the status of a Deemed to be University under
                                    Section 3 of the UGC Act, 1956. vide Notification No. 9-1/2025-U.3(A) dated 15th July,
                                    2025.</span></p>

                            <p style="text-align:justify"><span style="font-size:14px">MITS - Deemed to be University is now
                                    governed by the visionary and proactive leadership of Dr. N. Vijaya Bhaskar Choudary,
                                    the founder and Chancellor. Redefining the education in the international standard, MITS
                                    Deemed to be University, now continues to strive with a total commitment and dedication
                                    to establish the institution as one of the foremost centers of academic excellence in
                                    India. With well-defined strategies and action plans that align with the evolving needs
                                    of the globe, MITS Deemed to be University has set forth its educational Odyssey.</span>
                            </p>

                        </div>


                        <div class="heading mb-3">

                            <span>Vision</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">To serve our region, nation and world
                                    through academic excellence, research relevance, and community engagement while
                                    emphasizing the importance of the individuals. </span></p>

                        </div>


                        <div class="heading mb-3">

                            <span>Mission</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">The MITS Deemed to be University is
                                    committed to providing a dynamic and inclusive learning environment that nurtures
                                    intellectual curiosity, promotes critical thinking, and cultivates ethical leadership.
                                    Our mission is to empower students with the knowledge, skills, and values necessary to
                                    thrive in a rapidly changing global society. </span></p>

                        </div>
                        <div class="heading mb-3">

                            <span>EOMS Policy</span>

                        </div>
                        <div class="text">


                            <p style="text-align:justify">MITS - Deemed to be University is committed to bring out and
                                nurture the talents and skills of youth in the fields of Engineering and Management to cater
                                to the challenging needs of society and industry by</p>

                            <div class="program-list">

                                <ul>
                                    <li style="text-align:justify">Contributing to the academic standards and overall
                                        knowledge development of the students
                                    </li>

                                    <li style="text-align:justify">Providing excellent infrastructure and conducive
                                        learning environment.
                                    </li>

                                    <li style="text-align:justify">Enhancing the competence of faculty and promoting R & D
                                        Programs
                                    </li>

                                    <li style="text-align:justify">Collaborating with institutions and industries.
                                    </li>

                                    <li style="text-align:justify">Ensuring continual improvement of Quality Management
                                        System.
                                    </li>

                                </ul>
                            </div>

                            <p style="text-align:justify">We identify, understand and consider the needs & expectation of
                                all the stakeholders and are committed to fulfill all applicable statutory requirements. We
                                are also conscious and committed towards our social responsibility and towards securing the
                                intellectual property. </p>

                        </div>


                    </div>
                </div>




                <div class="right course-tabs-content" id="ug-tab61">
                    <div class="research-box ">
                        <div class="heading mb-3">About <span>MITS EDS Summer School </span></div>

                        <div class="text">


                            <div class="program-list">

                                <ul>
                                    <li style="text-align:justify">Semiconductor Device Progression and Challenges towards
                                        Nano Era
                                    </li>

                                    <li style="text-align:justify">TCAD and Mixed-Mode Simulation Supporting the
                                        Development of Contact Controlled Thin Film Transistors and Circuits
                                    </li>

                                    <li style="text-align:justify">Demonstration and Device Modelling and Simulation for
                                        Next Generation Semiconductor Devices
                                    </li>

                                    <li style="text-align:justify">Bioinspired Electronics with Oxides
                                    </li>

                                    <li style="text-align:justify">Memristive Devices in Neuromorphic Applications
                                    </li>

                                    <li style="text-align:justify">Modelling and Simulation of GaN FET for Biosensor
                                        Application
                                    </li>
                                    <li style="text-align:justify">Fabrication and Characterization of Semiconducting Thin
                                        Film for Optoelectronic Devices
                                    </li>
                                    <li style="text-align:justify">Nanowire FETs for Low Power Applications
                                    </li>
                                    <li style="text-align:justify">Open PDK/FOSS TCAD and EDA Tools for Semiconductor Device
                                        Modelling and Chip Design
                                    </li>
                                    <li style="text-align:justify">2D Materials for Energy and Electronic Applications
                                    </li>
                                    <li style="text-align:justify">Emerging Semiconductor Technologies for Sustainable AI
                                    </li>
                                    <li style="text-align:justify">Avalanche Photodiodes Modelling and Applications
                                    </li>

                                </ul>
                            </div>
                        </div>

                        <div class="heading mb-3"> <span>Summer School Objectives </span></div>

                        <div class="text">


                            <div class="program-list">

                                <ul>
                                    <li style="text-align:justify">Enhance the practical knowledge and explore the modern
                                        technologies for computing towards sustainable.
                                    </li>

                                    <li style="text-align:justify">Insights into device modelling and applications in the
                                        field of integrated circuits and semiconductors
                                    </li>

                                    <li style="text-align:justify">Practical demonstration of semiconductor technologies
                                        and strengthen the institute industry partnership.
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <div class="heading mb-3"> <span>Benefits </span></div>
                        <div class="text">


                            <div class="program-list">

                                <ul>
                                    <li style="text-align:justify">The summer school strengthens institute industry
                                        partnerships, leading to internships, startups, projects and career opportunities in
                                        the field of semiconductor and IC computing and sustainability.
                                    </li>

                                    <li style="text-align:justify">Participants will explore and work cutting edge
                                        semiconductor technologies and IC design, enhancing their skills in sustainable
                                        computing.
                                    </li>
                                </ul>
                            </div>
                        </div>



                    </div>
                    <!-- minar start -->
                    <!-- minar end -->
                </div>


                <div class="right course-tabs-content" id="ug-tab21">
                    <div class="research-box ">
                        <!-- <div class="heading mb-3">Objective & Strategies</div> -->

                        <div class="heading mb-3"> Paper <span>Submission</span></div>


                        <p style="text-align:justify">Details will be Updated Soon
                        </p>

                        <!-- <div class="subheading mb-3">Eligibility</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p style="text-align:justify">Contributions from UG, PG, Research Scholars and faculty members from
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            AICTE approved institutions.</p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="subheading mb-3">Publications</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p style="text-align:justify">All accepted papers will be published in conference proceedings with
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            ISBN number and top selected
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            papers from the conference will be consider for best paper award. The top selected papers will
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            be decided by review committee members based on quality and origimality of the research article.
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="subheading mb-3">Mode of Conduction</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p style="text-align:justify">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            The conference is going to held in hybrid mode. The technical sessions will be conducted at
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Seminar Hall A, Madanapalle Institute of Technology and Science.For online participants meeting
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            View will be shared after registration process. </p> -->

                    </div>
                </div>


                <div class="right course-tabs-content" id="ug-tab27">
                    <div class="research-box ">
                        <!-- <div class="heading mb-3">Objective & Strategies</div> -->

                        <div class="heading mb-3"> Sponsorship <span>Details</span></div>


                        <div class="subheading mb-3">Will be updated shortly </div>

                        <!-- <div class="subheading mb-3">Technical Co Sponsorship </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <p style="text-align:justify">Circuits and Systems Education and Outreach (CASEO) Technical
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Committee from IEEE Circuits and Systems Society
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p> -->
                        <!-- <div class="subheading mb-3">CASEO Logo </div> -->

                        <!-- <h3><img src="https://mits.ac.in/assets/images/cass-logo.gif" style="float:left" /></h3> -->


                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabrp">
                    <div class="research-box ">
                        <div class="heading mb-3">Organizing<span> Team</span></div>
                        <div class="program-list">

                            <ul>
                                <li style="text-align: justify;">Chief Patron - Dr. N. Vijaya Bhaskar Choudary, Founder &
                                    Chancellor
                                </li>
                                <li style="text-align: justify;">Patron – Mr. N. Dwarakanath, Pro Chancellor</li>
                                <li style="text-align: justify;">Patron – Mrs. Keerthi Nadella, Executive Director
                                </li>
                                <li style="text-align: justify;">Program Chair – Dr. C. Yuvaraj, Vice Chancellor
                                    (I/c)</li>
                                <li style="text-align: justify;">Program Co-Chair – Dr. D. Pradeep Kumar, Registrar
                                    (I/c)</li>
                                <li style="text-align: justify;">Program Co-Chair – Dr. P. Ramanathan, Principal</li>
                                <li style="text-align: justify;">Program Co-Chair – Dr. C. Kamal Basha, Vice Principal
                                    Administration</li>
                                <li style="text-align: justify;">Program Co-Chair – Dr. Rama S Komaragiri, Professor &
                                    Dean Academics</li>
                                <li style="text-align: justify;">Program Co-Chair – Dr. A. V. Pavan Kumar, Professor &
                                    Assistant Dean Academics</li>
                                <li style="text-align: justify;">Convenor – Dr. Manavaalan Gunasekaran, Professor & HOD,
                                    EEE</li>
                                <li style="text-align: justify;">Convenor – Dr. Sanjay Kumar C.Gowre, Professor & HOD,
                                    ECE</li>
                                <li style="text-align: justify;">Coordinator – Dr. Nehru Kandasamy, Professor, ECE</li>
                                <li style="text-align: justify;">Co-Coordinator – Dr. Grande Naga Jyothi, Associate
                                    Professor, ECE</li>
                                <li style="text-align: justify;">Co-Coordinator – Dr. C. Kumar, Assistant Professor,
                                    ECE</li>
                                <li style="text-align: justify;">Co-Coordinator – Dr. E. Aravindraj, Assistant Professor,
                                    ECE</li>
                                <li style="text-align: justify;">Co-Coordinator – Mr. T. Manivannan, Assistant Professor,
                                    ECE</li>
                                <li style="text-align: justify;">Co-Coordinator – Mr. V. S. Prasanth, Assistant
                                    Professor, ECE</li>
                                <li style="text-align: justify;">Co-Coordinator – Mrs. K. Revathi, Assistant Professor,
                                    ECE</li>
                                <li style="text-align: justify;">Co-Coordinator – Mrs. V. Sai Anusha, Assistant
                                    Professor, ECE</li>
                                <li style="text-align: justify;">Student Volunteer – Bathula Udayasree, ECE</li>
                                <li style="text-align: justify;">Student Volunteer – Tharun, ECE</li>

                            </ul>


                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabks">
                    <div class="research-box ">
                        <div class="heading mb-3">Eminent<span> Speakers</span></div>




                        <div class="program-list">

                            <ul>


                                <li style="text-align: justify;"><b>Professor Jo Shien Ng,</b> School of Electrical
                                    Engineering and
                                    Electronic Engineering, Professor of Semiconductor Devices, School Director of Research
                                    & Innovation, University of Sheffield
                                    Email: j.s.ng@sheffield.ac.uk,
                                    Phone: +441142225173,
                                    Topic: Avalanche Photodiodes

                                </li>

                                <li style="text-align: justify;"><b>Professor Themis Prodromakis,</b> Regius Chair of
                                    Engineering,
                                    RAEng Chair in Emerging Technologies, School of Engineering, The University of Edinburgh
                                    Email: t.prodromakis@ed.ac.uk,
                                    Personal Page: https://twitter.com/themispr,
                                    Topic:Emerging Semiconductor Technologies for Sustainable AI

                                </li>
                                <li style="text-align: justify;"><b>Professor Judy Cha,</b> Rick and Betty Tsai Ph.D. 1981
                                    Professor in Materials Science and Engineering, Lester B. Knight Director of the Cornell
                                    NanoScale Science and Technology Facility, Department of Materials Science and
                                    Engineering, Cornell University,
                                    Email: judy.cha@cornell.edu,
                                    Topic: 2D Materials for Energy and Electronic Applications

                                </li>
                                <li style="text-align: justify;"><b>Professor Wladyslaw Grabinski,</b> IEEE EDS Region 8 SRC
                                    Chair,
                                    IEEE EDS Distinguished Lecturer, IEEE EPFL SB Intern Branch Counselor
                                    Email: wladek@grabinski.ch,
                                    Topic: Open PDK/FOSS TCAD and EDA tools for Semiconductor Device Modelling and Chip
                                    Design

                                </li>
                                <li style="text-align: justify;"><b>Professor Patrick Fay,</b> Stinson Professor of
                                    Nanotechnology,
                                    Electrical Engineering, College of Engineering, University of Notre Dame,
                                    Email: pfay@nd.edu,
                                    Phone: 574-631-5693,
                                    Topic: Nanowire FETs for Low Power Applications


                                </li>
                                <li style="text-align: justify;"><b>Professor Merlyne De Souza,</b> School of Electrical and
                                    Electronic Engineering, Chair in Micro Electronics, University of Sheffield
                                    Email:m.desouza@sheffield.ac.uk,
                                    Phone: +441142225167,
                                    Topic: Memristive Devices in Neuromorphic Applications

                                </li>
                                <li style="text-align: justify;"><b>Professor Radu Sporea,</b> Associate Professor in
                                    Semiconductor
                                    Devices, Advanced Technology Institute, School of Computer Science and Electronic
                                    Engineering, Institute for Sustainability, University of Surrey.
                                    Email: r.a.sporea@surrey.ac.uk,
                                    Phone: +44(0)1483 686086,
                                    Topic: TCAD and Mixed Mode Simulation Supporting the Development of Contact Controlled
                                    Thin Film Transistors and Circuits

                                </li>
                                <li style="text-align: justify;"><b>Professor Dr. Laura Begon-Lours,</b> Assistant Professor
                                    at the
                                    Department of Information Technology and Electrical Engineering, ETH Zurich, Switzerland
                                    Email: lbegon@ethz.ch,
                                    Phone: +41446320338,
                                    Topic: Bio Inspired Electronics with Oxides

                                </li>
                                <li style="text-align: justify;"><b>Professor MK Radhakrishnan,</b> IEEE EDS Distinguished
                                    Lecturer, Secretary IEEE EDS (2020-2023), Vice President IEEE EDS (2016-2019)
                                    Email: radhakrishnan@ieee.org,
                                    Phone: +919447663869,
                                    Topic: Semiconductor Device Progression and Challenges towards Nano Era

                                </li>
                                <li style="text-align: justify;"><b>Professor Dr. Rudra Sankar Dhar,</b> Ex-Dean Academics,
                                    Department of Electronics and Communication Engineering, National Institute of
                                    Technology Mizoram, 796012, India
                                    Email: rudra.ece@nitmz.ac.in,
                                    Phone: +919774652745,
                                    Topic: Modelling and Simulation of GaN FET for Biosensor Application

                                </li>
                                <li style="text-align: justify;"><b>Professor Amit Saini,</b> Director of Cadre Design
                                    Systems (TCAD
                                    Consulting Company).
                                    Email: amit@cadredesign.co.in,
                                    Phone: +919999686355,
                                    Topic: Demonstration on Device Modelling and Simulation for Next Generation
                                    Semiconductor Devices

                                </li>
                                <li style="text-align: justify;"><b>Professor Dr. P. V. Chandrasekar,</b> Associate
                                    Professor,
                                    Department of Physics, Madanapalle Institute of Technology and Science Deemed to be
                                    University.
                                    Email: drchandrasekarpv@mits.ac.in,
                                    Phone: +919944749391,
                                    Topic: Fabrication and Characterization of Semiconducting Thin Films for Optoelectronic
                                    Devices

                                </li>



                            </ul>




                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabtrc">
                    <div class="research-box ">
                        <div class="heading mb-3">Registration<span> Details</span></div>
                        <div class="program-list">

                            <ul>



                                <li style="text-align: justify;">Prof.Dr.Eng. Ahmed Kadhim Hussein, IRAQ
                                </li>
                                <li style="text-align: justify;">Dr. Sivaraman Eswaran, Malaysia
                                </li>
                                <li style="text-align: justify;">Dr. Fabio Frustaci, University of Calabria-ITALY
                                </li>
                                <li style="text-align: justify;">Dr. Mariya Aleksandrova, University of Sofia
                                </li>
                                <li style="text-align: justify;">Dr. Ankur Garg, CGC-J, Mohali, India</li>
                                <li style="text-align: justify;">Dr. Renu Kumawat, Manipal University Jaipur, India
                                </li>
                                <li style="text-align: justify;">Dr. Vaishali Dhare, Nirma University, India
                                </li>
                                <li style="text-align: justify;">Dr. L. Nirmala Devi, Osmania University, India
                                </li>
                                <li style="text-align: justify;">Dr. Balwinder Raj, NIT Jalender, India
                                </li>
                                <li style="text-align: justify;">Dr. Nagarjuna Telagam, GITAM University, India
                                </li>
                                <li style="text-align: justify;">Dr. Krishna Kanth Avalur, Vice chair, IEEE CAS / EDS Joint
                                    Chapter, India
                                </li>
                                <li style="text-align: justify;">Dr. Sourav Das, NIT Durgapur, India
                                </li>
                                <li style="text-align: justify;">Dr. Aruna Pavate, Thakur College of Engineering and
                                    Technology,India
                                </li>
                            </ul>




                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab23">
                    <div class="research-box ">
                        <div class="heading mb-3"><span> Call for Papers</span></div>
                        <div class="program-list">
                            <div class="subheading mb-3">Topics (but not limited to)</div>
                            <ul>
                                <li style="text-align: justify;">Education in Circuit and Systems
                                </li>
                                <li style="text-align: justify;">Low Power VLSI Systems
                                </li>
                                <li style="text-align: justify;">Electronic Design Automation
                                </li>
                                <li style="text-align: justify;">Analog, Digital and Mixed Signal IC Circuits
                                </li>
                                <li style="text-align: justify;">Cyber Physical Systems
                                </li>
                                <li style="text-align: justify;">Testing of VLSI Circuits
                                </li>
                                <li style="text-align: justify;">Quantum Cellular Automata based circuits
                                </li>
                                <li style="text-align: justify;">Sensor Circuits and Systems
                                </li>
                                <li style="text-align: justify;">Non-Volatile Memory Devices
                                </li>
                                <li style="text-align: justify;">In Memory Computing
                                </li>
                                <li style="text-align: justify;">VLSI Circuits and Systems for EV
                                </li>
                                <li style="text-align: justify;">AI & Machine Learning for Electrical
                                </li>
                                <li style="text-align: justify;">AI & Machine Learning for Electronics
                                </li>
                                <li style="text-align: justify;">Circuits, Devices and Systems for Agriculture and Medical
                                    Applications
                                </li>
                                <li style="text-align: justify;">AI Hardware
                                </li>
                                <li style="text-align: justify;">Electrical Circuit Topologies and Energy Systems
                                </li>
                                <li style="text-align: justify;">Electric Generators/Drivers
                                </li>
                                <li style="text-align: justify;">Converter Topologies
                                </li>
                                <li style="text-align: justify;">Power Electronic Circuits and Systems
                                </li>
                                <li style="text-align: justify;">Renewable Energy Technologies
                                </li>
                                <li style="text-align: justify;">Energy Storage Technologies and Systems
                                </li>
                                <li style="text-align: justify;">Smart Transmission Grids
                                </li>
                                <li style="text-align: justify;">Electric Vehicles
                                </li>
                                <li style="text-align: justify;">Nanogrids and Microgrids
                                </li>
                                <li style="text-align: justify;">Automated Mechanical Devices
                                </li>
                                <li style="text-align: justify;">Sustainability & Agriculture Automation
                                </li>
                                <li style="text-align: justify;">Manufacturing Automation
                                </li>
                                <li style="text-align: justify;">Robotic Technologies
                                </li>
                                <li style="text-align: justify;">Robots for Education
                                </li>
                                <li style="text-align: justify;">Women in Science and Technology
                                </li>
                                <li style="text-align: justify;">Women in Education
                                </li>
                            </ul>




                        </div>
                    </div>
                </div>


                <div class="right course-tabs-content" id="ug-tabss">
                    <div class="research-box ">
                        <div class="heading mb-3"><span> Special Sessions</span></div>
                        <div class="program-list">
                            <!-- <div class="subheading mb-3"></div> -->
                            <ul>
                                <li style="text-align: justify;">Hands on Approaches in Circuits and Systems Education
                                </li>
                                <li style="text-align: justify;">Role of AI Tools in Circuits and Systems Education
                                </li>

                            </ul>




                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabps">
                    <div class="research-box ">
                        <div class="heading mb-3"><span> Panel Sessions</span></div>
                        <div class="program-list">
                            <div class="subheading mb-3">Education and AI</div>
                            <ul>
                                <h5>Panel Speakers</h5>

                                <li style="text-align: justify;">Dr. Ljiljana Trajkovic, Simon Fraser University, Canada
                                </li>
                                <li style="text-align: justify;">Dr. Sakthivel R, VIT University, India
                                </li>
                                <li style="text-align: justify;">Dr. Nidya, MITS Deemed to be University, India
                                </li>
                                <li style="text-align: justify;">Dr. Ng Tsz Kit Davy, The Education University of Hong
                                    Kong
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab24">
                    <div class="research-box ">
                        <div class="heading mb-3">Registration <span>Fees</span> </div>

                        <div class="subheading mb-3">National Participants</div>
                        <br>
                        <p style="text-align:justify">
                            For IEEE Member & EDS Member = 300 INR<br>
                            For IEEE Member & Non-EDS Member = 700 INR (It covers 2026 IEEE EDS registration fee during time
                            of event)<br>
                            For Non-IEEE Member – 900 INR<br>
                            <br>
                        </p>

                        <div class="subheading mb-3">International Participants</div>
                        <br>
                        <p style="text-align:justify">
                            For IEEE Member & EDS Member = 10 USD<br>
                            For IEEE Member & Non-EDS Member = 15 USD (It covers 2026 IEEE EDS registration fee during time
                            of event)
                            <br>
                            For Non-IEEE Member – 20 USD<br>
                            <br>
                        </p>

                        <p style="text-align:justify">The selection is based on field of study and research related to
                            semiconductor devices, Integrated circuits and Modelling approaches. The confirmation mail
                            received from committee after registration with payment link will be shared to registered
                            participants.</p>

                        <div class="subheading mb-3">Registration Link</div>
                        <!-- <p><a href="https://forms.gle/pZzJXcaDBnzC4ajG9"
                                        target="_blank">https://forms.gle/pZzJXcaDBnzC4ajG9</a></p><br> -->
                        <iframe src="https://forms.gle/pZzJXcaDBnzC4ajG9" width="100%" height="700" style="border:none;">
                        </iframe>

                        <!-- <div class="subheading mb-3">Registration View</div>
            <p><a href="https://forms.gle/DFFcgGDWjMXGSn9b8"
                                                                                                                                                                target="_blank">https://forms.gle/DFFcgGDWjMXGSn9b8</a></p><br>
            <div class="subheading mb-3">QR Code</div>
            <img src="https://mits.ac.in/images/qrcode.jpg" alt=""><br><br> -->

                        <!-- <div class=" subheading mb-3">Important Dates</div>


            <p style="text-align:justify">
                                                                                                                                                        Abstract Submission: 23/12/2025<br>
            Full Paper Submission: 25/12/2025<br>
                                                                                                                                                        Notification of Acceptance Date: 23/02/2026<br>
            Full Paper Submission Date: 23/4/2026<br> -->

                        <!-- Acceptance Notification: 23/02/2026<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Registration Deadline: 23/03/2026<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        CRC Submission Deadline: 23/04/2026<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        Conference Dates: 23/06/2026 to 25/06/2026 (3 Days)<br> -->
                        </p>


                    </div>
                </div>












                <div class="right course-tabs-content" id="ug-tab52">
                    <div class="research-box ">
                        <div class="heading mb-3">

                            Welcome To <span>MITS Deemed to be University</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">Madanapalle Institute of Technology &
                                    Science Deemed to be University is established in 1998 in the picturesque and pleasant
                                    environs of Madanapalle and is ideally located on a sprawling 26.17 acre campus on
                                    Madanapalle -
                                    Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle.</span></p>

                            <p style="text-align:justify"><span style="font-size:14px">MITS, originated under the auspices
                                    of Ratakonda Ranga Reddy Educational Academy under the proactive leadership of Late Sri.
                                    N. Krishna Kumar M.S. (U.S.A), the then President and Dr. N. Vijaya Bhaskar Choudary,
                                    Ph.D., Secretary &amp; Correspondent of the Academy.</span></p>

                            <p style="text-align:justify"><span style="font-size:14px">MITS is governed by a progressive
                                    management that never rests on laurels and has been striving conscientiously to develop
                                    it as one of the best centers of Academic Excellence in India. The Institution&#39;s
                                    profile is firmly based on strategies and action plans that match changing demands of
                                    the nation and the students&rsquo; fraternity. MITS enjoys constant support and
                                    patronage of NRI&#39;s with distinguished academic traditions and vast experience in
                                    Engineering &amp; Technology.</span></p>

                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab53">
                    <div class="speakers-container">
                        <div class="speaker-card">

                            <img src="images/jo-shien-ng.jpg" class="speaker-img">

                            <h3>Prof. Jo Shien Ng</h3>

                            <!-- <p class="topic">Avalanche Photodiodes</p> -->

                            <button onclick="openModal('ngModal')">View Profile</button>

                        </div>
                        <div id="ngModal" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('ngModal')">&times;</span>

                                <h2>Professor Jo Shien Ng</h2>

                                <p>
                                    I received my BEng degree and PhD degrees in electronic engineering
                                    from the University of Sheffield in 1999 and 2003.
                                </p>

                                <p>
                                    I held a postdoctoral position responsible for III-V material and
                                    device characterization (2003–2006) within the EPSRC National Centre
                                    for III–V Technologies.
                                </p>

                                <p>
                                    I became a Royal Society Research Fellow (2006–2016) before joining
                                    the department as Reader in Semiconductor Devices in 2016 and was
                                    promoted to Professor of Semiconductor Devices in 2017.
                                </p>

                                <p>
                                    My research topics include infrared photodiodes, avalanche photodiodes
                                    (APDs), Single Photon Avalanche Diodes (SPADs) and material
                                    characterization on novel avalanche materials.
                                </p>

                                <p>
                                    These have received funding from EPSRC, Innovate UK, STFC,
                                    Horizon 2020 and the European Space Agency with research
                                    grants exceeding £4M.
                                </p>

                                <p>
                                    I am co-author of more than 100 peer-reviewed international
                                    journal articles.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/prodromakis.JPG" class="speaker-img">

                            <h3>Prof. Themis Prodromakis</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Emerging Semiconductor Technologies for Sustainable AI
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('themis')">View Profile</button>

                        </div>
                        <div id="themis" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('themis')">&times;</span>

                                <h2>Professor Themis Prodromakis</h2>

                                <p>
                                    Themis holds the Regius Chair of Engineering at the University of Edinburgh and
                                    is Director of the Centre for Electronics Frontiers. His work focuses on
                                    developing metal-oxide Resistive Random-Access Memory technologies and related
                                    applications.
                                </p>

                                <p>
                                    He leads an interdisciplinary team of around 30 researchers working on
                                    materials processing, electron devices, circuits, and embedded systems.
                                </p>

                                <p>
                                    He holds a Royal Academy of Engineering Chair in Emerging Technologies and a
                                    Royal Society Industry Fellowship.
                                </p>

                                <p>
                                    He is Adjunct Professor at UTS Australia, Visiting Professor at Tsinghua
                                    University, and Honorary Fellow at Imperial College London.
                                </p>

                                <p>
                                    He is Fellow of the Royal Society of Chemistry, the British Computer Society,
                                    the IET, and the Institute of Physics and is also Senior Member of IEEE.
                                </p>

                                <p>
                                    In 2015 he founded ArC Instruments Ltd providing high-performance testing
                                    infrastructure for nanodevice characterization, and in 2019 founded SoneT.ai
                                    developing power-efficient AI hardware solutions.
                                </p>

                                <p>
                                    His work in memristive technologies was recognised with the
                                    2021 Blavatnik Award UK Honoree in Physical Sciences and Engineering.
                                </p>

                            </div>
                        </div>


                        <div class="speaker-card">

                            <img src="images/judy.JPG" class="speaker-img">

                            <h3>Prof. Judy J. Cha</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    2D Materials for Energy and Electronic Applications
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('judy')">View Profile</button>

                        </div>

                        <div id="judy" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('judy')">&times;</span>

                                <h2>Professor Judy J. Cha</h2>

                                <p>
                                    Judy J. Cha is a Professor in the Department of Materials Science and Engineering
                                    at Cornell University. She received her Ph.D. in Applied Physics from
                                    Cornell University in 2009 under the supervision of Prof. David A. Muller.
                                </p>

                                <p>
                                    She conducted her postdoctoral research in Prof. Yi Cui’s group in the
                                    Department of Materials Science and Engineering at Stanford University.
                                </p>

                                <p>
                                    In 2013, she joined the faculty at Yale University in the Department of
                                    Mechanical Engineering and Engineering Science, where she served for
                                    nine years before joining Cornell University in 2022.
                                </p>

                                <p>
                                    Research in her laboratory focuses on the synthesis and transport properties
                                    of topological and 2D nanomaterials and their phase transformations to
                                    understand structure–electronic property relationships in quantum nanomaterials.
                                </p>

                                <p>
                                    Her work on topological and 2D nanomaterials began in 2010 during her
                                    postdoctoral research at Stanford University.
                                </p>

                                <p>
                                    Her research group studies nanowires of topological superconductors and
                                    topological metals, which have important implications for robust
                                    quantum computing and low-dissipation electronic devices.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/waldy.JPG" class="speaker-img">

                            <h3>Prof. Wladyslaw Grabinski</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Open PDK / FOSS TCAD and EDA Tools for Semiconductor Device Modelling and Chip Design
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('grabinski')">View Profile</button>

                        </div>

                        <div id="grabinski" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('grabinski')">&times;</span>

                                <h2>Professor Wladyslaw Grabinski</h2>

                                <p>
                                    Wladyslaw (Wladek) Grabinski received his Ph.D. degree from the
                                    Institute of Electron Technology, Warsaw, Poland, in 1991.
                                </p>

                                <p>
                                    From 1991 to 1998 he worked as a Research Assistant at the
                                    Integrated Systems Laboratory, ETH Zürich, Switzerland,
                                    supporting CMOS and BiCMOS technology development through
                                    electrical characterization of processes and devices.
                                </p>

                                <p>
                                    Between 1999 and 2000 he worked at LEG, EPF Lausanne,
                                    contributing to compact MOSFET model development supporting
                                    numerical device simulation and parameter extraction.
                                </p>

                                <p>
                                    He later worked as a Technical Staff Engineer at Motorola
                                    and subsequently at Freescale Semiconductor’s Geneva Modeling Center.
                                </p>

                                <p>
                                    Currently he works as an independent consultant specializing in
                                    modeling, characterization, and parameter extraction of MOS
                                    transistors for RF CMOS circuit design.
                                </p>

                                <p>
                                    His research interests include high-frequency characterization,
                                    compact modeling, Verilog-A standardization, and numerical
                                    simulation of MOSFET devices for analog and RF low-power applications.
                                </p>

                                <p>
                                    He has authored or co-authored more than 50 technical papers
                                    and edited the reference book
                                    "Transistor Level Modeling for Analog/RF IC Design."
                                </p>

                                <p>
                                    He has served on committees for IEEE EDS Compact Modeling,
                                    ESSDERC, SBMicro, SISPAD and MIXDES conferences and reviews
                                    for journals including IEEE TED and IEEE MWCL.
                                </p>

                                <p>
                                    He is also active in the MOS-AK compact modeling group and has
                                    served as coordinating manager since 1999.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/patrick.JPG" class="speaker-img">

                            <h3>Prof. Patrick Fay</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Nanowire FETs for Low Power Applications
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('fay')">View Profile</button>

                        </div>

                        <div id="fay" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('fay')">&times;</span>

                                <h2>Professor Patrick Fay</h2>

                                <p>
                                    Professor Patrick Fay is the Stinson Professor of Nanotechnology in the
                                    Department of Electrical Engineering at the University of Notre Dame.
                                </p>

                                <p>
                                    He is a Fellow of the IEEE and serves as an
                                    IEEE Electron Devices Society Distinguished Lecturer.
                                </p>

                                <p>
                                    Professor Fay has published more than
                                    400 articles in scientific journals and conference proceedings
                                    and has authored 11 book chapters.
                                </p>

                                <p>
                                    He also holds seven patents related to semiconductor
                                    devices and nanotechnology.
                                </p>

                                <p>
                                    He received the Department of Electrical Engineering’s
                                    Outstanding Teaching Award in 1998 and 2018.
                                </p>

                                <p>
                                    He was also honored with the
                                    College of Engineering Outstanding Teaching Award in 2015.
                                </p>

                            </div>

                        </div>

                        <div class="speaker-card">

                            <img src="images/souza.JPG" class="speaker-img">

                            <h3>Prof. Merlyne De Souza</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Memristive Devices in Neuromorphic Applications
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('merlyne')">View Profile</button>

                        </div>

                        <div id="merlyne" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('merlyne')">&times;</span>

                                <h2>Professor Merlyne De Souza</h2>

                                <p>
                                    Professor Merlyne De Souza graduated with a BSc in Physics and Mathematics
                                    from the University of Mumbai (1985), a BE in Electronics and Communications
                                    Engineering from the Indian Institute of Science, Bangalore (1988),
                                    and a PhD from the University of Cambridge in 1994.
                                </p>

                                <p>
                                    She joined as a Junior Research Fellow in 1995, became Senior Research Fellow
                                    in 1998 and was appointed Professor in Electronics and Materials at the
                                    Emerging Technologies Research Centre, De Montfort University in 2003.
                                </p>

                                <p>
                                    In 2007 she joined the Department of Electrical and Electronic Engineering
                                    at the University of Sheffield as Professor of Microelectronics.
                                </p>

                                <p>
                                    Her research focuses on multidisciplinary work involving the physics
                                    of devices, materials and microelectronic applications in computing,
                                    communications and energy conversion.
                                </p>

                                <p>
                                    Her work has explored various aspects of CMOS technology including
                                    reliability, high-k gate oxides and indium for retrograde channels,
                                    introduced in production at the 65 nm node.
                                </p>

                                <p>
                                    As conventional transistor scaling approaches its limits,
                                    her research investigates alternative materials and
                                    device architectures for future semiconductor technologies.
                                </p>

                                <p>
                                    Her team has demonstrated ZnO/Ta2O5 solid-electrolyte thin-film
                                    transistors with synaptic capabilities for neuromorphic systems.
                                </p>

                                <p>
                                    Her interests include memristive devices for neuromorphic computing,
                                    electrochemical storage, flexible electronics for health,
                                    and efficient semiconductor systems.
                                </p>

                                <p>
                                    She also researches GaN devices for power and RF applications
                                    and has worked on technologies such as IGBT and RF LDMOSFET
                                    for applications in automotive, aerospace, renewable energy,
                                    telecommunications and industrial electronics.
                                </p>

                                <p>
                                    Her recent work includes high-efficiency harmonic RF power amplifiers
                                    using commercial GaN devices and the development of
                                    p-type MOSHFET and magnetic thin films for “CMOS in GaN”
                                    power management integrated circuits and current sensors.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/radu.JPG" class="speaker-img">

                            <h3>Prof. Radu Sporea</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    TCAD and Mixed Mode Simulation Supporting the Development of Contact Controlled Thin Film
                                                                                                                                                                                                                                                                                                                                                                    Transistors and Circuits
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('radu')">View Profile</button>

                        </div>
                        <div id="radu" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('radu')">&times;</span>

                                <h2>Professor Radu Sporea</h2>

                                <p>
                                    Dr Radu Sporea is a Senior Lecturer in Power Electronics and Semiconductor Devices
                                    at the Advanced Technology Institute (ATI), University of Surrey.
                                </p>

                                <p>
                                    Prior to this appointment he served as a Royal Academy of Engineering
                                    Academic Research Fellow (2011–2016), EPSRC PhD+ Fellow (2010–2011),
                                    and PhD researcher (2006–2010) in the same centre.
                                </p>

                                <p>
                                    Before joining Surrey, he studied Computer Systems Engineering at
                                    Politehnica University of Bucharest, Romania, and worked as a Design
                                    Engineer for Catalyst Semiconductor Romania (now part of ON Semiconductor),
                                    developing ultra-low-power CMOS analog circuits.
                                </p>

                                <p>
                                    His current research focuses on advanced large-area semiconductor devices,
                                    including transistors with increased tolerance to fabrication variability,
                                    improved energy efficiency and high gain.
                                </p>

                                <p>
                                    His work also explores hardware for analog, bio-inspired and neuromorphic
                                    computation.
                                </p>

                                <p>
                                    Another area of research includes large-area sensors and sensor arrays
                                    for smart environments, wearables and autonomous sensing, with emphasis
                                    on low-cost integration in commercial manufacturing platforms.
                                </p>

                                <p>
                                    He also investigates paper-based electronics and physical-digital
                                    interaction technologies.
                                </p>

                                <p>
                                    Beyond research, Radu is actively involved in public engagement in science.
                                    He produces short science films on YouTube and his electronics engineering
                                    podcast has been featured on Pod Academy.
                                </p>

                                <p>
                                    He has presented talks at the Cheltenham Festival and the British Science
                                    Festival and received the I. K. Brunel Award and Lecture for Engineering
                                    and Technology from the British Science Association in 2015.
                                </p>

                                <p>
                                    He has also served as a scientific advisor for the BBC series
                                    “Shock and Awe: The Story of Electricity”.
                                </p>

                                <p>
                                    Radu frequently participates in public science events such as
                                    Pint of Science, Café Scientifique, Science Showoff, Bright Club,
                                    and Pecha Kucha Guildford, and occasionally performs improvised
                                    science comedy under the title “Just Enough Doctorate to Perform”.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/laura.JPG" class="speaker-img">

                            <h3>Prof. Dr. Laura Begon-Lours</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Neuromorphic Electronics with Oxides
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('laura')">View Profile</button>

                        </div>
                        <div id="laura" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('laura')">&times;</span>

                                <h2>Professor Dr. Laura Begon-Lours</h2>

                                <p>
                                    Professor Dr. Laura Begon-Lours works in the field of neuromorphic
                                    electronics with oxide materials. Her research focuses on ferroelectric
                                    and semiconducting oxide thin films, materials growth, device
                                    characterisation, and neuromorphic hardware development.
                                </p>

                                <p>
                                    An ESPCI-PSL trained engineer, she works at the interface between
                                    academia and industry and is known for tackling conceptual and
                                    technological challenges in advanced electronic materials.
                                </p>

                                <p>
                                    Her research career began with her PhD at CNRS-Thales in 2012,
                                    where she studied ferroelectric field-effects in oxide materials.
                                </p>

                                <p>
                                    Afterward, she received a prestigious Marie-Curie Individual
                                    Fellowship and conducted research at IBM Research Zurich,
                                    where she led work on ferroelectric synapses for analog AI hardware.
                                </p>

                                <p>
                                    Currently she is an Assistant Professor at ETH Zurich.
                                    Her work focuses on developing ferroelectric superlattices
                                    for bio-inspired computing and neuromorphic systems.
                                </p>

                                <p>
                                    Her research program on neuromorphic materials and devices
                                    has received funding from the Swiss National Science Foundation
                                    through a Starting Grant.
                                </p>

                                <p>
                                    Her work contributes to the development of next-generation
                                    energy-efficient artificial intelligence hardware inspired
                                    by the functioning of the human brain.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/radha.JPG" class="speaker-img">

                            <h3>Prof. M. K. Radhakrishnan</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Semiconductor Device Reliability and Failure Analysis
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('radhakrishnan')">View Profile</button>

                        </div>
                        <div id="radhakrishnan" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('radhakrishnan')">&times;</span>

                                <h2>Professor M.K. Radhakrishnan</h2>

                                <p>
                                    Dr. M.K. Radhakrishnan is the Founder of NanoRel LLP – Technical Consultants,
                                    Singapore, providing analysis-based solutions to micro and nano electronic
                                    industries to improve design and process reliability of semiconductor devices.
                                </p>

                                <p>
                                    With more than 40 years of experience in semiconductor device physics and
                                    analysis, he has held several senior positions in academia and industry.
                                </p>

                                <p>
                                    He served as Director and Principal Consultant at Philips Electronics
                                    Singapore/Netherlands (2001–2004) and Senior Member of Technical Staff at the
                                    Institute of Microelectronics, Singapore (1993–2001).
                                </p>

                                <p>
                                    Earlier in his career he worked as Device Program Leader at ST Microelectronics
                                    (1991–1993) and as a Scientist at the Indian Space Research Organisation (ISRO)
                                    from 1985 to 1991.
                                </p>

                                <p>
                                    Dr. Radhakrishnan has also contributed extensively to academia, serving as
                                    Adjunct Professor at the National University of Singapore (1994–2007) and
                                    Visiting Professor at the Indian Institute of Science, Bangalore.
                                </p>

                                <p>
                                    He served as a United Nations Expert on device reliability and analysis under
                                    UNDP for the International Telecommunication Union (ITU), Geneva during
                                    1995–1997.
                                </p>

                                <p>
                                    Within the IEEE Electron Devices Society (EDS), he currently serves as
                                    Secretary (since 2020) and previously served as Vice-President
                                    (2016–2019) and elected member of the Board of Governors (2011–2016).
                                    He has been an IEEE EDS Distinguished Lecturer since 1997.
                                </p>

                                <p>
                                    He is also actively involved in scientific publishing and serves as Editor of
                                    the IEEE Journal of Electron Devices Society (IEEE JEDS) and Editorial Board
                                    Member of the Microelectronics Reliability Journal (UK).
                                </p>

                                <p>
                                    Dr. Radhakrishnan has delivered numerous plenary and keynote lectures at major
                                    international conferences and has presented more than 120 IEEE EDS
                                    Distinguished Lectures worldwide.
                                </p>

                                <p>
                                    He is a Life Fellow of IETE, Life Senior Member of IEEE, and a member of
                                    EDFAS and ESDA.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/rudra.JPG" class="speaker-img">

                            <h3>Prof. Dr. Rudra Sankar Dhar</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Semiconductor Device Physics and Nanomaterials Technology
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('dhar')">View Profile</button>

                        </div>
                        <div id="dhar" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('dhar')">&times;</span>

                                <h2>Professor Dr. Rudra Sankar Dhar</h2>

                                <p>
                                    Dr. Rudra Sankar Dhar obtained his B.E. in Electronics and
                                    Telecommunication Engineering in 2002. He completed his M.S in
                                    Microelectronics Engineering from the University of Newcastle
                                    upon Tyne, UK and his Ph.D. in Nanotechnology Engineering
                                    from the University of Waterloo, Canada.
                                </p>

                                <p>
                                    He worked as a Postdoctoral Research Fellow at the University of
                                    Alberta, Canada in the area of nanomaterials technology and
                                    smart electronics for the development of green technology-based
                                    nanodevices.
                                </p>

                                <p>
                                    Dr. Dhar has more than 20 years of teaching, research and
                                    industrial experience across several international institutions
                                    and industries including Chipworks Inc., Canada, Nanyang
                                    Technological University, Singapore, and Thapar Institute.
                                </p>

                                <p>
                                    He is currently Associate Professor and former Dean (Academics)
                                    at the National Institute of Technology Mizoram. He also served
                                    as the founding Head of the Centre of Interdisciplinary Research
                                    and former Head of the Department of Electronics and
                                    Communication Engineering at NIT Mizoram.
                                </p>

                                <p>
                                    He has supervised 19 PhD scholars to completion and several
                                    M.Tech students, with around 10 additional PhD scholars
                                    currently pursuing research under his guidance.
                                </p>

                                <p>
                                    Dr. Dhar has authored four books, several international book
                                    chapters indexed in Scopus, and has published more than
                                    150 research papers in international peer-reviewed journals
                                    and conferences worldwide.
                                </p>

                                <p>
                                    He also serves as reviewer and editor for several international
                                    journals and conference proceedings.
                                </p>

                                <p>
                                    He is an elected Fellow and Life Member of IETE and IEI,
                                    and a Senior Member of IEEE and INAE.
                                </p>

                                <p>
                                    His research interests include semiconductor device physics,
                                    nanomaterials technology, renewable hybrid and green energy
                                    design, solar photovoltaics, microelectronics, and applications
                                    of 1D, 2D, and 3D quantum structures.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/amit.JPG" class="speaker-img">

                            <h3>Prof. Amit Saini</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    TCAD / EDA Solutions and Semiconductor Device Applications
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('saini')">View Profile</button>

                        </div>
                        <div id="saini" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('saini')">&times;</span>

                                <h2>Professor Amit Saini</h2>

                                <p>
                                    Professor Amit Saini is a highly motivated semiconductor professional
                                    with more than 17 years of experience in the semiconductor industry.
                                    His expertise includes technical marketing, application engineering,
                                    and solution development for advanced semiconductor technologies.
                                </p>

                                <p>
                                    He has worked extensively with high-performance solutions in
                                    TCAD, EDA, OLED technologies, and Radiation Hardened IPs,
                                    supporting semiconductor design and device development.
                                </p>

                                <p>
                                    Earlier in his career he worked as a Consultant Engineer for
                                    SpringSoft EDA tools and as an Application Engineer for
                                    Silvaco TCAD and EDA tools, supporting device simulation
                                    and semiconductor design solutions.
                                </p>

                                <p>
                                    He also worked as a Project Research Fellow in Embedded
                                    Systems at the Indian Institute of Technology Delhi
                                    between 2006 and 2008.
                                </p>

                                <p>
                                    Professor Saini completed his B.Tech in Electronics and
                                    Communication Engineering from Uttar Pradesh Technical
                                    University during 2001–2005.
                                </p>

                                <p>
                                    His professional interests include semiconductor device
                                    simulation, TCAD modeling, electronic design automation,
                                    and advanced semiconductor applications.
                                </p>

                            </div>

                        </div>
                        <div class="speaker-card">

                            <img src="images/chandrasekhar.JPG" class="speaker-img">

                            <h3>Prof. Dr. P. V. Chandrasekar</h3>

                            <!-- <p class="topic">
                                                                                                                                                                                                                                                                                                                                                                    Nanomaterials for Optoelectronic and Memory Devices
                                                                                                                                                                                                                                                                                                                                                                </p> -->

                            <button onclick="openModal('chandrasekar')">View Profile</button>

                        </div>
                        <div id="chandrasekar" class="modal">

                            <div class="modal-content">

                                <span class="close" onclick="closeModal('chandrasekar')">&times;</span>

                                <h2>Professor Dr. P. V. Chandrasekar</h2>

                                <p>
                                    Dr. P. V. Chandrasekar received his M.Sc. in Physics in 2002 from
                                    Bharathiar University, India, and obtained his Ph.D. in Materials
                                    Science and Engineering from Chungnam National University,
                                    South Korea in 2011.
                                </p>

                                <p>
                                    He worked as a Postdoctoral Research Fellow at Fuzhou University,
                                    China from 2013 to 2017 and later at Beijing Institute of Technology,
                                    China from 2017 to 2020.
                                </p>

                                <p>
                                    Following this, he served as an Associate Professor (Research) at
                                    Minzu University of China from 2020 to 2023.
                                </p>

                                <p>
                                    Currently, he is working as an Associate Professor in the
                                    Department of Physics at Madanapalle Institute of Technology
                                    and Science (MITS).
                                </p>

                                <p>
                                    His research focuses on the synthesis of nanomaterials for
                                    applications in optoelectronic devices and bi-stable
                                    memory devices.
                                </p>

                            </div>

                        </div>
                        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf" width="100%" height="1200" style="border:none;"></iframe>  -->
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab54">




                    <div class="heading mb-3">Contact <span>Us</span></div>


                    <div style="max-width:1100px;margin:auto;font-family:Arial, sans-serif;line-height:1.6;">

                        <h4 style="color:#a10000;">Venue</h4>

                        <div
                            style="border:1px solid #ddd;padding:20px;border-radius:8px;margin-bottom:25px;background:#fafafa;">

                            <strong>Madanapalle Institute of Technology & Science</strong><br>
                            Deemed to be University<br><br>

                            Madanapalle – Kadiri Road<br>
                            Kurabalakota Mandal<br>
                            Madanapalle – 517325<br>
                            Annamayya District<br>
                            Andhra Pradesh, India<br><br>

                            <strong>Phone:</strong> +91-8571-280255, +91-8571-280706

                        </div>


                        <h4 style="color:#a10000;">Contact Details</h4>

                        <div
                            style="border:1px solid #ddd;padding:20px;border-radius:8px;margin-bottom:25px;background:#fafafa;">

                            <strong>Dr. Nehru Kandasamy</strong><br>
                            IEEE Senior Member | MITS IEEE EDS Advisor<br><br>

                            Professor<br>
                            Department of Electronics and Communication Engineering<br>
                            Madanapalle Institute of Technology & Science<br>
                            Deemed to be University<br><br>

                            Madanapalle – Kadiri Road<br>
                            Kurabalakota Mandal<br>
                            Madanapalle – 517325<br>
                            Annamayya District<br>
                            Andhra Pradesh, India<br><br>

                            <strong>Mobile:</strong> +91-9940529189<br>
                            <strong>Office:</strong> +91-8571-280255, +91-8571-280706<br><br>

                            <strong>Email:</strong><br>
                            <a href="mailto:nehrukandasamy@ieee.org">nehrukandasamy@ieee.org</a><br>
                            <a href="mailto:drnehruk@mits.ac.in">drnehruk@mits.ac.in</a>

                        </div>


                        <h4 style="color:#a10000;">How to Reach MITS</h4>

                        <div style="border:1px solid #ddd;border-radius:8px;overflow:hidden;margin-bottom:15px;">

                            <iframe
                                src="https://maps.google.com/maps?q=Madanapalle%20Institute%20of%20Technology%20and%20Science&t=&z=13&ie=UTF8&iwloc=&output=embed"
                                width="100%" height="350" style="border:0;" loading="lazy">
                            </iframe>

                        </div>

                        <p>
                            <a href="https://maps.app.goo.gl/Wim46nkjnqccRgR88" target="_blank"
                                style="display:inline-block;background:#0b3d91;color:white;padding:10px 18px;border-radius:5px;text-decoration:none;">
                                View on Google Maps
                            </a>
                        </p>

                    </div>

                    <!-- <h4>Venue</h4><br>

                                                    <p>Madanapalle Institute of Technology & Science <br>Deemed to be University
                                                        Madanapalle-Kadiri Road<br>
                                                        kurabalakota Mandal, Madanapalle-517325<br />
                                                        Andhra Pradesh, India <br />
                                                        +91-8571-280255; 280706<br />
                                                        Andhra Pradesh, India<br />

                                                    </p>

                                                    <h4>Contact Details</h4><br>

                                                    <p><span>Dr. Nehru Kandasamy</span>IEEE Senior Member and MITS IEEE EDS Advisor<br>Professor<br>
                                                        Electronics and Communication Engineering <br>
                                                        Madanapalle Institute of Technology &amp; Science<br />
                                                        Deemed to be University <br />
                                                        Post Box No: 14, Kadiri Road<br />
                                                        Angallu (V), Madanapalle-517325<br />
                                                        Annamayya District, Andhra Pradesh, India<br />

                                                    </p>

                                                    <p><span>Phone:</span>+91-9940529189, 8571-280255; 280706</p>

                                                    <p><span>Email:</span>nehrukandasamy@ieee.org, drnehruk@mits.ac.in</p>




                                                    <p><span>How to Reach MITS</span></p>
                                                    <p><a href="https://maps.app.goo.gl/Wim46nkjnqccRgR88"
                                                            target="_blank">https://maps.app.goo.gl/Wim46nkjnqccRgR88</a></p>

                                 -->



                </div>





            </div>




        </div>







    </div>
    <script>
        function openModal(id) {
            document.getElementById(id).style.display = "block";
        }

        function closeModal(id) {
            document.getElementById(id).style.display = "none";
        }

        window.onclick = function (event) {
            let modals = document.getElementsByClassName("modal");
            for (let i = 0; i < modals.length; i++) {
                if (event.target == modals[i]) {
                    modals[i].style.display = "none";
                }
            }
        }
    </script>
@endsection