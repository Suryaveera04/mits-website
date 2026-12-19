@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <style>
        .speaker-card {
            background: #fff;
            border-radius: 15px;
            padding: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            transition: .35s;
            height: 100%;
        }

        .speaker-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, .15);
        }

        .speaker-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fdb913;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .speaker-info h5 {
            font-size: 20px;
            font-weight: 700;
            color: #003366;
            margin-bottom: 8px;
        }

        .speaker-info p {
            margin: 0;
            color: #555;
            line-height: 1.6;
            font-size: 15px;
        }

        @media(max-width:768px) {
            .speaker-card {
                flex-direction: column;
                text-align: center;
            }

            .speaker-img {
                margin-right: 0;
                margin-bottom: 15px;
            }
        }

        sup {
            font-size: 60%;
            vertical-align: super;
        }
    </style>
    <div class="inner-banner">
        <img src="images/aise.JPG" alt="">
        <!-- <h1>
                                                                                            Science Academies Lecture
                                                                                            Workshop <br>on<br>
                                                                                            “AI and Space Technologies for Climate and
                                                                                            Resource Monitoring”
                                                                                            <br>
                                                                                            <span style="white-space: nowrap;">
                                                                                                from 07<sup>th</sup> to 08<sup>th</sup> September 2026
                                                                                            </span>
                                                                                            <br>
                                                                                            <span style="color:#FFD700; font-size:0.7em; font-weight:600;">
                                                                                                Indian National Science Academy, New Delhi, The National Academy of Sciences, Prayagraj & Indian Academy of
                                                                                                Sciences, Bangalore
                                                                                            </span>
                                                                                        </h1> -->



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
                        <li><a href="#ug-tab20" data-tab="ug-tab20">About the Workshop <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab52" data-tab="ug-tab52">About the University <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab61" data-tab="ug-tab61">About the Department <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tabsa" data-tab="ug-tabsa">About Science Academies<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab53" data-tab="ug-tab53">Organizing Committee<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <!-- <li><a href="https://mits.ac.in/assets/event/AI%20and%20Space%20Technologies%20for%20Climate%20and%20Resource%20Monitoring.pdf"
                                                                                                                                                        target="_blank" data-tab="ug-tab20">Seminar
                                                                                                                                                        Brochure<i class="fa-solid fa-arrow-right-long  "></i></a></li> -->

                        <li><a href="#ug-tabrp" data-tab="ug-tabrp">Seminar Brochure<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tabks" data-tab="ug-tabks">Keynote Speakers<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <!-- <li><a href="#ug-tabtrc" data-tab="ug-tabtrc">Technical Reviewer Committee<i
                                                                                                                                                                                                                class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <li><a href="#ug-tab23" data-tab="ug-tab23">Topics to be Covered <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <!-- <li><a href="#ug-tabss" data-tab="ug-tabss">Special Sessions <i
                                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                                                        <li><a href="#ug-tabps" data-tab="ug-tabps">Panel Sessions <i
                                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                                                        <li><a href="#ug-tab21" data-tab="ug-tab21">Paper Submission <i
                                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                                                        <li><a href="#ug-tab27" data-tab="ug-tab27">Sponsorship Details <i
                                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <li><a href="#ug-tab24" data-tab="ug-tab24">Registration Details<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab54" data-tab="ug-tab54">Contact <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                    </ul>
                </div>


                <div class="right course-tabs-content" id="ug-tab20">

                    <div class="research-box ">

                        <!-- <div class="heading mb-3">About IQAC</div> -->
                        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/EOMS Policy.pdf" width="100%" height="700"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            style="border:none;"></iframe> -->

                        <div class="heading mb-3"> About the <span> Workshop</span></div>

                        <div class="text">


                            <p style="text-align:justify">The Two-Day Science Academies Lecture Workshop on “AI and Space
                                Technologies for Climate and Resource Monitoring”, organized by the Department of Computer
                                Science and Engineering (Artificial Intelligence & Machine Learning), MITS Deemed to be
                                University, aims to explore the transformative role of Artificial Intelligence and space
                                technologies in addressing environmental and climate-related challenges. The workshop brings
                                together experts from ISRO, IISc, and industry to provide insights into Earth observation
                                systems, satellite data analytics, climate monitoring, natural resource management, and
                                sustainable development. Participants will gain exposure to cutting-edge AI-driven solutions
                                that support climate resilience and informed decision-making for environmental
                                sustainability.

                            </p><br><br>


                            <div class="heading mb-3"> Objectives of the<span> Workshop</span></div>
                            <div class="program-list">

                                <ul>
                                    <li style="text-align:justify">To introduce the fundamentals of AI and Earth Observation
                                        technologies used for climate and environmental monitoring.
                                    </li>

                                    <li style="text-align:justify">To understand the role of space-based technologies and
                                        satellite systems in monitoring natural resources and ecological changes.
                                    </li>

                                    <li style="text-align:justify">To explore AI-driven techniques for analyzing satellite
                                        and remote sensing data for environmental assessment and decision support.
                                    </li>
                                    <li style="text-align:justify">To examine integrated AI-space solutions for climate
                                        resilience and sustainable development, addressing real-world environmental
                                        challenges.
                                    </li>
                                    <li style="text-align:justify">To provide participants with insights into emerging
                                        research, industry practices, and applications in climate science, Earth system
                                        monitoring, and resource management.
                                    </li>
                                </ul>
                            </div>
                        </div>


                    </div>
                </div>




                <div class="right course-tabs-content" id="ug-tab61">
                    <div class="research-box ">
                        <div class="heading mb-3">About the Department of <span> CSE (AI and ML) </span></div>
                        <p style="text-align:justify">
                            The Department of Computer Science and Engineering
                            (Artificial Intelligence and Machine Learning) was
                            established in 2023. The department offers four-year UG
                            and Two-year PG degree program designed to be flexible
                            and aligned with the evolving demands of the information
                            technology industry. The College Academic Council and
                            the department's Board of Studies are committed to
                            deliver a high-quality education with an advanced
                            curriculum, ensuring that students are industry-ready and
                            prepared to excel in the modern business environment.


                        </p>



                        <br>

                    </div>
                    <!-- minar start -->
                    <!-- minar end -->
                </div>


                <div class="right course-tabs-content" id="ug-tab21">
                    <div class="research-box ">
                        <!-- <div class="heading mb-3">Objective & Strategies</div> -->

                        <div class="heading mb-3"> Paper <span>Submission</span></div>


                        <p style="text-align:justify">Details will be Updated Soon</p>


                        <!-- <div class="subheading mb-3">Eligibility</div>
                                                                                                                                                                                                <p style="text-align:justify">Contributions from UG, PG, Research Scholars and faculty members from
                                                                                                                                                                                                AICTE approved institutions.</p>

                                                                                                                                                                                                <div class="subheading mb-3">Publications</div>
                                                                                                                                                                                                <p style="text-align:justify">All accepted papers will be published in conference proceedings with
                                                                                                                                                                                                ISBN number and top selected papers from the conference will be consider for best paper award. The top selected papers will
                                                                                                                                                                                                be decided by review committee members based on quality and origimality of the research article.
                                                                                                                                                                                                </p>

                                                                                                                                                                                                <div class="subheading mb-3">Mode of Conduction</div>
                                                                                                                                                                                                <p style="text-align:justify">
                                                                                                                                                                                                The conference is going to held in hybrid mode. The technical sessions will be conducted at
                                                                                                                                                                                                Seminar Hall A, Madanapalle Institute of Technology and Science.For online participants meeting
                                                                                                                                                                                                View will be shared after registration process.</p> -->


                    </div>
                </div>


                <div class="right course-tabs-content" id="ug-tab27">
                    <div class="research-box ">
                        <!-- <div class="heading mb-3">Objective & Strategies</div> -->

                        <div class="heading mb-3"> Sponsorship <span>Details</span></div>


                        <div class="subheading mb-3">Will be updated shortly </div>

                        <!-- <div class="subheading mb-3">Technical Co Sponsorship </div>
                                                                                                                                                                                                <p style="text-align:justify">Circuits and Systems Education and Outreach (CASEO) Technical
                                                                                                                                                                                                Committee from IEEE Circuits and Systems Society</p> -->
                        <!-- <div class="subheading mb-3">CASEO Logo </div> -->
                        <!-- <h3><img src="https://mits.ac.in/assets/images/cass-logo.gif" style="float:left" /></h3> -->

                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabrp">
                    <div class="research-box ">

                        <iframe src="https://mits.ac.in/assets/event/AI-ML Brochure.pdf" width="100%" height="700"
                            style="border:none;">
                        </iframe>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabks">
                    <div class="research-box">
                        <div class="heading mb-4">Keynote <span>Speakers</span></div>

                        <div class="row g-4">

                            <!-- Speaker 1 -->
                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/nagesh.JPG" class="speaker-img"
                                        alt="Dr. D. Nagesh Kumar">

                                    <div class="speaker-info">
                                        <h5>Dr. D. Nagesh Kumar<br> FNA, FASc, FNASc</h5>
                                        <p>
                                            Professor, Dept. of Civil Engineering<br>
                                            Associate Faculty, Centre for Earth Sciences (CEaS)<br>
                                            Associate Faculty, Divecha Centre for Climate
                                            Change (DCCC),<br>
                                            Indian Institute of Science (IISc), Bangalore
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Speaker 2 -->
                            <!-- <div class="col-lg-6">
                                                                                                <div class="speaker-card d-flex align-items-center">
                                                                                                    <img src="assets/images/speakers/narayana.JPG" class="speaker-img"
                                                                                                        alt="Dr. T. Narayana Rao">

                                                                                                    <div class="speaker-info">
                                                                                                        <h5>Dr. T. Narayana Rao<br> FNA, FASc</h5>
                                                                                                        <p>
                                                                                                            Sci./Engr-G<br>
                                                                                                            Head, Clouds and Convective Systems Group<br>
                                                                                                            National Atmospheric Research Laboratory<br>
                                                                                                            Dept. of Space, Govt. of India<br>
                                                                                                            Gadanki
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div> -->

                            <!-- Speaker 3 -->
                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/kandula.JPG" class="speaker-img"
                                        alt="Dr. Kandula V Subrahmanyam">

                                    <div class="speaker-info">
                                        <h5>Dr. Kandula V Subrahmanyam<br> FRMets</h5>
                                        <p>
                                            Scientist-SF<br>
                                            Associate Fellow of IMS, TAS, APAS<br>
                                            Earth and Climate Sciences Area<br>
                                            National Remote Sensing Centre (NRSC)<br>
                                            Indian Space Research Organisation (ISRO)<br>
                                            Dept. of Space, Govt. of India, Balanagar
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/jyo.JPG" class="speaker-img"
                                        alt="Dr Jyoti Narayan Bhate">

                                    <div class="speaker-info">
                                        <h5>Dr Jyoti Narayan Bhate</h5>
                                        <p>
                                            Scientist/Engineer-SF <br>
                                            Weather and Climate Research Group<br>
                                            National Atmospheric Research Laboratory<br>
                                            Gadanki, Andhra Pradesh.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Speaker 4 -->

                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/kuppuswamy.JPG" class="speaker-img"
                                        alt="Mr. P. Kuppusamy">

                                    <div class="speaker-info">
                                        <h5>Mr. Subash P. Kuppusamy</h5>
                                        <p>
                                            Business Development Manager<br>
                                            R4 Aerospace and Defence Pvt. Ltd.<br>
                                            Tamil Nadu, India
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-lg-6">
                                                                                                                                                            <div class="speaker-card d-flex align-items-center">
                                                                                                                                                                <img src="assets/images/speakers/kathiravan.JPG" class="speaker-img"
                                                                                                                                                                    alt="Dr Kathiravan Thangavel">

                                                                                                                                                                <div class="speaker-info">
                                                                                                                                                                    <h5>Dr Kathiravan Thangavel</h5>
                                                                                                                                                                    <p>
                                                                                                                                                                        Founder and CEO<br>
                                                                                                                                                                        R4 Aerospace and Defence Pvt. Ltd.<br>
                                                                                                                                                                        Tamil Nadu, India
                                                                                                                                                                    </p>
                                                                                                                                                                </div>
                                                                                                                                                            </div>
                                                                                                                                                        </div> -->

                            <!-- Speaker 5 -->
                            <!-- <div class="col-lg-6">
                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="speaker-card d-flex align-items-center">
                                                                                                                                                                                                                                                                                                                                                                                                                        <img src="assets/images/speakers/Sanath-Hegde.jpeg" class="speaker-img"
                                                                                                                                                                                                                                                                                                                                                                                                                            alt="Mr. Sanath Hegde">

                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="speaker-info">
                                                                                                                                                                                                                                                                                                                                                                                                                            <h5>Mr. Sanath Hegde</h5>
                                                                                                                                                                                                                                                                                                                                                                                                                            <p>
                                                                                                                                                                                                                                                                                                                                                                                                                                Professor of Practice<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                Department of CSE (AI and ML)<br>
                                                                                                                                                                                                                                                                                                                                                                                                                                MITS, Madanapalle
                                                                                                                                                                                                                                                                                                                                                                                                                            </p>
                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->

                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabtrc">
                    <div class="research-box ">
                        <div class="heading mb-3">Technical<span> Reviewer Committee</span></div>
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
                                <li style="text-align: justify;">Dr. Krishna Kanth Avalur, Vice chair, IEEE CAS / EDS
                                    Joint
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
                        <div class="heading mb-3"><span> Topics to be Covered</span></div>
                        <div class="program-list">
                            <!-- <div class="subheading mb-3">Topics (but not limited to)</div> -->
                            <ul>
                                <li style="text-align: justify;">AI and Earth Observation for Climate Monitoring</li>
                                <li style="text-align: justify;">Space-Based Technologies for Monitoring Natural
                                    Resources</li>
                                <li style="text-align: justify;">AI-Driven Analysis of Satellite Data for
                                    Environmental Monitoring</li>
                                <li style="text-align: justify;">Integrated AI–Space Solutions for Climate Resilience
                                    and Sustainable Development</li>
                                <li style="text-align: justify;">From Satellites to Insights: AI for Climate and Earth
                                    System Monitoring</li>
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
                        <div class="heading mb-3">Registration <span>Details</span> </div>

                        <div class="program-list">
                            <br>
                            <li style="text-align: justify;">Students, Research Scholars and Faculty Members of
                                Computer Science and its related branches can
                                participate.</li>
                            <li style="text-align: justify;">No registration fee.</li>
                            <li style="text-align: justify;">Participants can register using the QR code</>
                            <li style="text-align: justify;">Limited seats are available.</li>
                            <li style="text-align: justify;">Certificate will be provided to all registered participants
                                upon successful participation.</li>
                            <li style="text-align: justify;">Lunch and refreshments will be provided during the
                                program.</li>

                            <li style="text-align: justify;">Mode of Conduct : Physical</li>
                            <br><br>
                            <h3>QR Code to Scan</h3>
                            <img src="https://mits.ac.in/assets/images/qrcode.JPG" alt=""><br><br>


                        </div>

                    </div>
                </div>












                <div class="right course-tabs-content" id="ug-tab52">
                    <div class="research-box ">
                        <div class="heading mb-3">

                            About <span>MITS Deemed to be University</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">Madanapalle Institute of
                                    Technology &
                                    Science
                                    (MITS) was established in 1998 in the scenic and serene
                                    surroundings of Madanapalle. The institute is ideally
                                    situated on a spacious 26.17-acre campus in the
                                    Madanapalle–Anantapur Highway (NH-42), near
                                    Angallu, approximately 10 km from Madanapalle. MITS
                                    was founded under the Ratakonda Ranga Reddy
                                    Educational Academy, under the leadership of Late Sri N.
                                    Krishna Kumar, M.S. (U.S.A.), the then President, and
                                    Dr. N. Vijaya Bhaskar Choudary, Ph.D. the visionary
                                    leader of the Academy.</span></p>

                            <p style="text-align:justify"><span style="font-size:14px">With 28 years of academic
                                    excellence,
                                    MITS has
                                    earned NAAC A+ accreditation and NBA recognition
                                    for its programs. In recognition of its quality standards
                                    and contributions to higher education, the Government of
                                    India has conferred MITS the status of a Deemed to be
                                    University under Section 3 of the UGC Act, 1956. vide
                                    Notification No. 9-1/2025-U.3(A) dated 15th July, 2025.</span></p>

                            <p style="text-align:justify"><span style="font-size:14px">MITS - Deemed to be University is
                                    now
                                    governed
                                    by the visionary and proactive leadership of Dr. N. Vijaya
                                    Bhaskar Choudary, the founder and Chancellor.
                                    Redefining the education in the international standard,
                                    MITS Deemed to be University, now continues to strive
                                    with a total commitment and dedication to establish the
                                    institution as one of the foremost centers of academic
                                    excellence in India. With well-defined strategies and action
                                    plans that align with the evolving needs of the globe,
                                    MITS Deemed to be University has set forth its
                                    educational Odyssey.</span></p>

                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabsa">
                    <div class="research-box ">
                        <div class="heading mb-3">

                            About <span>Science Academies</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">Indian Academy of Sciences (IAS),
                                    Bangalore founded in 1934 by Sir C.V. Raman, aims at promoting the progress and
                                    upholding the cause of science in the pure and applied branches. Its major activities
                                    include publication of scientific journals and special volumes, organizing meetings of
                                    the Fellowship and discussions on important topics, recognizing scientific talent,
                                    improvement of science education, and taking up other issues of concern to the
                                    scientific community. As part of the science education programmes, the Indian Academy of
                                    Sciences, Bangalore in association with the Indian National Science Academy (INSA), New
                                    Delhi and The National Academy of Sciences, India (NASI), Prayagraj organize programmes
                                    for the improvement of science education in the Universities and Colleges throughout the
                                    country. The Science Academies have been supporting two/three-day lecture workshops and
                                    fifteen-day refresher courses on topics of current interest throughout the country. All
                                    the programmes conducted by the Joint Science Education Panel of the Academies are fully
                                    supported by the Department of Science and Technology, Government of India.</span></p>


                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab53">
                    <div class="research-box ">

                        <div class="heading mb-3">Committee <span>Details</span></div>
                        <h4>Steering Committee Chairs</h4><br>
                        <p><b><span style="color: #a10000;">Dr. N. Vijaya Bhaskar Choudary</span></b> <br>Founder &
                            Chancellor
                            <br>Madanapalle
                            Institute of
                            Technology
                            & Science - Deemed to be University
                        </p>
                        <p><b><span style="color: #a10000;">Shri. N. Dwarakanath</span></b> <br>Pro Chancellor
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>
                        <p><b><span style="color: #a10000;">Mrs. Keerthi Nadella</span></b> <br>Executive Director
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>
                        <p>
                            <b><span style="color: #a10000;">Dr. C. Yuvaraj</span></b> <br>Vice Chancellor
                            <br>Madanapalle
                            Institute of Technology & Science - Deemed
                            to be
                            University
                        </p>
                        <p><b><span style="color: #a10000;">Dr. D. Pradeep Kumar</span></b> <br>Registrar<br>Madanapalle
                            Institute of
                            Technology
                            &
                            Science - Deemed to be University
                        </p>
                        <p><b><span style="color: #a10000;">Dr. P. Ramanathan</span></b> <br>Principal
                            <br>Madanapalle Institute of Technology
                            &
                            Science - Deemed
                            to be University
                        </p>
                        <p><b><span style="color: #a10000;">Dr. D. Nagesh Kumar</span></b> <br>Program Convenor, Professor,
                            Indian
                            Institute
                            of Science (IISc), Bangalore
                        </p>
                        <p><b><span style="color: #a10000;">Dr. S. Padma</span></b> <br>Program Coordinator, Assoc.
                            Professor
                            &
                            Head, CSE (AI and
                            ML)
                            <br>Madanapalle Institute of Technology
                            &
                            Science - Deemed to be University
                        </p>
                        <p><b><span style="color: #a10000;">Dr. Sandhya. E</span> </b><br>Asst. Professor, Program
                            Co-Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>
                        <p><b><span style="color: #a10000;">Mr. BSH. Shayeez Ahamed</span> </b><br>Asst. Professor,
                            Program
                            Co-Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>
                        <p><b><span style="color: #a10000;">Mrs. R. Usha</span> </b><br>Asst. Professor, Program
                            Co-Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>

                        <p><b><span style="color: #a10000;">Mr. G. Nithin</span> </b><br>Asst. Professor, Program
                            Co-Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>



                        <h4>Organizing Committee</h4><br>



                        <p><b><span style="color: #a10000;">Dr. Ramakanta Mohanty</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. M. Rajeswari</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. Kurumalla Suresh</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. D. Sathyanarayanan</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. R. Praveen Kumar</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. Shahnazeer C K</span></b></p>
                        <p><b><span style="color: #a10000;">Mr.V. Sivaraman</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. P. Udayakumar</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. C. Anbarasan</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. Rama Krushna Rath</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. K. Manoj Kumar</span></b></p>
                        <p><b><span style="color: #a10000;">Ms. Nighitha Varghese</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. Subhas Das</span></b></p>
                        <p><b><span style="color: #a10000;">Ms. Harsharani</span></b></p>
                        <p><b><span style="color: #a10000;">Mrs. S. Annapurna Shobitha</span></b></p>

                        <p><b><span style="color: #a10000;">Mr. M. Esakkiraj</span></b></p>
                        <p><b><span style="color: #a10000;">Ms. Shivani Jha</span></b></p>








                        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf" width="100%" height="1200" style="border:none;"></iframe>  -->
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab54">


                    <div class="container">

                        <div class="heading mb-3">Contact <span>Us</span></div>

                        <div class="contact-detail">


                            <p><span>Dr. S. Padma</span>Assoc. Professor & Head, CSE(AI and ML)
                                <br>Contact no : 9154291788<br>
                                Email: aimlhod@mits.ac.in
                            </p>



                            <p><span>How to Reach MITS</span></p>
                            <p><a href="https://maps.app.goo.gl/Wim46nkjnqccRgR88"
                                    target="_blank">https://maps.app.goo.gl/Wim46nkjnqccRgR88</a></p>



                        </div>

                    </div>


                </div>


            </div>




        </div>







    </div>

@endsection