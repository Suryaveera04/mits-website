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
        <img src="images/inner-banner.jpg" alt="">
        <h1>
            Three Days National Seminar on
            “AI Ethics and Responsible Technology:
            Building Trustworthy and Human Centered Systems”
            <br>
            <span style="white-space: nowrap;">
                10<sup>th</sup> to 12<sup>th</sup> August 2026
            </span>
            <br>
            <span style="color:#FFD700; font-size:0.7em; font-weight:600;">
                Sponsored by ANRF
            </span>
        </h1>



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
                        <li><a href="#ug-tab20" data-tab="ug-tab20">About Seminar <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab52" data-tab="ug-tab52">About Institution <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab61" data-tab="ug-tab61">About the Department <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab53" data-tab="ug-tab53">Organizing Committee<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="https://mits.ac.in/assets/event/ANRF-AIML-Seminar.pdf" target="_blank"
                                data-tab="ug-tab20">Seminar
                                Brochure<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <!-- <li><a href="#ug-tabrp" data-tab="ug-tabrp">TPC Members<i
                                                                                                                                                                                                                                                                                                                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li> -->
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

                        <div class="heading mb-3"> About the<span> Seminar</span></div>


                        <div class="text">


                            <p style="text-align:justify">A Three-Day National Seminar on “AI Ethics and Responsible
                                Technology: Building Trustworthy and Human-Centered Systems” is sponsored by the Anusandhan
                                National Research Foundation (ANRF), Government of India. Established under the ANRF Act,
                                2023, ANRF serves as the apex national agency for promoting research, innovation, and
                                entrepreneurship across diverse disciplines. It fosters collaboration among academia,
                                industry, research institutions, and government organizations to strengthen India's research
                                ecosystem and advance scientific excellence in alignment with the vision of Viksit Bharat
                                2047. Through initiatives such as this seminar, ANRF supports knowledge dissemination,
                                interdisciplinary collaboration, and responsible innovation that addresses national
                                priorities and global challenges.<br><br>
                                The Department of Computer Science and Engineering (Artificial Intelligence and Machine
                                Learning), Madanapalle Institute of Technology & Science (MITS) – Deemed to be University,
                                is organizing this National Seminar from 10–12 August 2026. The seminar aims to bring
                                together Researchers, Academicians, Young Scientists and Industry Professionals to
                                deliberate on the ethical, societal, and technological dimensions of Artificial Intelligence
                                and its responsible adoption.<br><br>
                                The seminar will provide a vibrant platform for exchanging ideas and discussing emerging
                                challenges in developing trustworthy AI systems. The technical program will feature keynote
                                lectures, invited talks, expert panel discussions, and interactive knowledge-sharing
                                sessions covering themes such as Human-Centered AI, Bias and Fairness in AI Systems,
                                Transparency and Explainability, Accountability in AI, Ethical Challenges in Generative AI,
                                AI Governance and Emerging Regulations, AI for Social Good, Privacy and Security, and
                                Responsible Technology Development.<br><br>
                                By bringing together experts from academia, research organizations, industry, and
                                government, the seminar seeks to promote ethical AI practices, encourage interdisciplinary
                                collaborations, and inspire innovative research that contributes to building transparent,
                                inclusive, sustainable, and human-centered AI systems for the benefit of society.
                            </p><br><br>
                            <div class="heading mb-3"> Objectives of the<span> Seminar</span></div>
                            <div class="program-list">

                                <ul>
                                    <li style="text-align:justify">To enhance awareness of AI ethics by exploring key
                                        issues such as fairness, transparency, accountability,
                                        privacy, and bias in AI-driven systems.
                                    </li>

                                    <li style="text-align:justify">To promote responsible AI development and
                                        deployment by discussing ethical frameworks,
                                        regulatory guidelines, and best practices for trustworthy
                                        technology.
                                    </li>

                                    <li style="text-align:justify">To encourage interdisciplinary collaboration among
                                        researchers, academicians, industry professionals,
                                        policymakers, and students for addressing ethical
                                        challenges in AI.
                                    </li>
                                    <li style="text-align:justify">To foster human-centered innovation by emphasizing
                                        the design and implementation of AI technologies that
                                        respect human values, rights, safety, and societal well-
                                        being.
                                    </li>
                                    <li style="text-align:justify">To strengthen understanding of AI ethics and
                                        governance for creating fair, accountable, and inclusive
                                        intelligent systems.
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
                        <div class="heading mb-3">TPC<span> Members</span></div>
                        <div class="program-list">

                            <ul>
                                <li style="text-align: justify;">Dr. Ljiljana Trajkovic, Simon Fraser University, Canada
                                </li>
                                <li style="text-align: justify;">Dr. Kelvin Fong, National University of Singapore
                                </li>
                                <li style="text-align: justify;">Dr. Laura Begon Lours, ETH Zurich
                                </li>
                                <li style="text-align: justify;">Dr. Mariya Aleksandrova, Technical University Sofia
                                </li>
                                <li style="text-align: justify;">Dr. Fabio Frustaci, University of Calabria-Italy
                                </li>
                                <li style="text-align: justify;">Dr. Celia Shahnaz, Bangladesh University of Engineering and
                                    Technology
                                </li>
                                <li style="text-align: justify;">Dr. T. Nandhakumar, University of Nortingham Malaysia
                                </li>
                                <li style="text-align: justify;">Dr. Sreelal Sreedhar Pillai, Indian Space Research
                                    Organization, India
                                </li>
                                <li style="text-align: justify;">Dr. Shubham Sahay, Indian Institute of Technology, Jaipur
                                </li>
                                <li style="text-align: justify;">Dr. Balwinder Raj, NIT Jalandhar, India
                                </li>
                                <li style="text-align: justify;">Dr. Koushik Guha, NIT Silchar, India
                                </li>
                                <li style="text-align: justify;">Dr. Adil Usman, R&D Tech Lead, VARROC ENGINEERING LIMITED,
                                    India
                                </li>
                                <li style="text-align: justify;">Dr. Shravani Mathur, Vice Chair, IEEE Educational
                                    Activities, MP Section, India
                                </li>
                                <li style="text-align: justify;">Dr. V. Ramesh Kumar, Indian Institute of Information
                                    Technology, India
                                </li>
                                <li style="text-align: justify;">Dr, V. Shankar, JNTU Anantapur, India
                                </li>
                                <li style="text-align: justify;">Dr. Nishant Kumar, IIT Jodhpur
                                </li>
                                <li style="text-align: justify;">Dr. D. Suresh, IIIT Tiruchirupalli, India
                                </li>
                                <li style="text-align: justify;">Dr. Nirmal D, Karunya Institute of Technology and Science,
                                    India
                                </li>
                                <li style="text-align: justify;">Dr. Abdul Raheem, Chairman, IEEE CAS/EDS Joint Chapter
                                    Hyderabad
                                </li>
                                <li style="text-align: justify;">Dr. Suresh Mikkili, National Institute of Technology, Goa,
                                    India
                                </li>

                            </ul>


                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabks">
                    <div class="research-box">
                        <div class="heading mb-4">Keynote <span>Speakers</span></div>

                        <div class="row g-4">

                            <!-- Speaker 1 -->
                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/Somitra-Kr-Sanadhya.jpg" class="speaker-img"
                                        alt="Prof. Somitra Kumar Sanadhya">

                                    <div class="speaker-info">
                                        <h5>Prof. Somitra Kumar Sanadhya</h5>
                                        <p>
                                            Professor<br>
                                            Wadhwani School of AI & Intelligent Systems (WSAIS)<br>
                                            IIT Kanpur
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Speaker 2 -->
                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/Soundra-Pandian.jpeg" class="speaker-img"
                                        alt="Dr. K K Soundra Pandian">

                                    <div class="speaker-info">
                                        <h5>Dr. K K Soundra Pandian</h5>
                                        <p>
                                            Scientist 'E'<br>
                                            Ministry of Electronics & Information Technology<br>
                                            Office of Controller of Certifying Authorities<br>
                                            Government of India
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Speaker 3 -->
                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/Kumar-Rajamani.jpeg" class="speaker-img"
                                        alt="Dr. Kumar Rajamani">

                                    <div class="speaker-info">
                                        <h5>Dr. Kumar Rajamani</h5>
                                        <p>
                                            Head of AI<br>
                                            Wekan Enterprise Solutions<br>
                                            Bengaluru
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Speaker 4 -->
                            <div class="col-lg-6">
                                <div class="speaker-card d-flex align-items-center">
                                    <img src="assets/images/speakers/kumar-gangwani.jpg" class="speaker-img"
                                        alt="Mr. Kumar Gangwani">

                                    <div class="speaker-info">
                                        <h5>Mr. Kumar Gangwani</h5>
                                        <p>
                                            Vice President<br>
                                            BDB.ai<br>
                                            Bengaluru, Karnataka
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Speaker 5 -->
                            <div class="col-lg-6">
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
                            </div>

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
                        <div class="heading mb-3"><span> Topics to be Covered</span></div>
                        <div class="program-list">
                            <!-- <div class="subheading mb-3">Topics (but not limited to)</div> -->
                            <ul>
                                <li style="text-align: justify;">Human-Centered AI & Future Directions</li>
                                <li style="text-align: justify;">Bias, Fairness, and Transparency in AI Systems</li>
                                <li style="text-align: justify;">Ethical Challenges in Generative AI and Autonomous
                                    Systems</li>
                                <li style="text-align: justify;">AI for Social Good and Sustainable Development</>
                                <li style="text-align: justify;">Future Directions in Ethical AI and Responsible
                                    Technology</li>
                                <li style="text-align: justify;">Foundations of AI Ethics & Responsible Technology</li>
                                <li style="text-align: justify;">Governance, Accountability & Legal Frameworks</li>
                                <li style="text-align: justify;">AI Governance and Emerging Global Regulations</li>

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
                            <li style="text-align: justify;">Young Scientists / Faculty members from
                                recognized Institutes / Universities / Research
                                Institutes are eligible to register.</li>
                            <li style="text-align: justify;">No registration fee.</li>
                            <li style="text-align: justify;">Participants can register using the QR code</>
                            <li style="text-align: justify;">Limited seats are available.</li>
                            <li style="text-align: justify;">A certificate will be provided to all registered
                                participants upon successful participation.</li>
                            <li style="text-align: justify;"> Lunch and refreshments will be provided during
                                the programme.</li>

                            <li style="text-align: justify;">Mode of Conduct : Physical</li>
                            <br><br>
                            <h3>QR Code to Scan</h3>
                            <img src="https://mits.ac.in/images/aiqrcode.JPG" alt=""><br><br>


                        </div>

                    </div>
                </div>












                <div class="right course-tabs-content" id="ug-tab52">
                    <div class="research-box ">
                        <div class="heading mb-3">

                            Welcome To <span>MITS Deemed to be University</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">Madanapalle Institute of Technology &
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

                            <p style="text-align:justify"><span style="font-size:14px">With 28 years of academic excellence,
                                    MITS has
                                    earned NAAC A+ accreditation and NBA recognition
                                    for its programs. In recognition of its quality standards
                                    and contributions to higher education, the Government of
                                    India has conferred MITS the status of a Deemed to be
                                    University under Section 3 of the UGC Act, 1956. vide
                                    Notification No. 9-1/2025-U.3(A) dated 15th July, 2025.</span></p>

                            <p style="text-align:justify"><span style="font-size:14px">MITS - Deemed to be University is now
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
                            <b><span style="color: #a10000;">Dr. C. Yuvaraj</span></b> <br>Vice Chancellor <br>Madanapalle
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
                        <p><b><span style="color: #a10000;">Dr. S Padma</span></b> <br>Program Convener, Assoc. Professor &
                            Head, CSE (AI and
                            ML)
                            <br>Madanapalle Institute of Technology
                            &
                            Science - Deemed to be University
                        </p>
                        <p><b><span style="color: #a10000;">Dr. Ramakanta Mohanty</span> </b><br>Professor, Program
                            Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>
                        <p><b><span style="color: #a10000;">Dr. M. Rajeswari</span> </b><br>Assoc. Professor, Program
                            Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>
                        <p><b><span style="color: #a10000;">Mr. Subhas Das</span> </b><br>Asst. Professor, Program
                            Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>
                        <p><b><span style="color: #a10000;">Mr.V. Sivaraman</span> </b><br>Asst. Professor, Program
                            Coordinator
                            <br>Madanapalle Institute of Technology &
                            Science - Deemed
                            to
                            be University
                        </p>



                        <h4>Organizing Committee</h4><br>



                        <p><b><span style="color: #a10000;">Dr. Kurumalla Suresh</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. Sandhya. E</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. R. Praveen Kumar</span></b></p>
                        <p><b><span style="color: #a10000;">Dr. Shahnazeer C K</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. P. Udayakumar</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. C. Anbarasan</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. BSH. Shayeez Ahamed</span></b></p>
                        <p><b><span style="color: #a10000;">Mrs. R. Usha</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. K. Manoj Kumar</span></b></p>
                        <p><b><span style="color: #a10000;">Ms. Nighitha Varghese</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. C. Anbarasan</span></b></p>
                        <p><b><span style="color: #a10000;">Mrs. N. Geethanjali</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. Tharakeswara Raju B</span></b></p>
                        <p><b><span style="color: #a10000;">Mrs. S. Annapurna Shobitha</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. G. Nithin</span></b></p>
                        <p><b><span style="color: #a10000;">Mr. M. Esakkiraj</span></b></p>








                        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf" width="100%" height="1200" style="border:none;"></iframe>  -->
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab54">


                    <div class="container">

                        <div class="heading mb-3">Contact <span>Us</span></div>

                        <div class="contact-detail">


                            <p><span>Mr. Subhas Das</span>Asst. Professor<br>
                                Department of CSE (AI and ML)<br>Contact no : 7551817633<br>
                                Email: subhasdas@mits.ac.in </p>

                            <p><span>Mr. V. Sivaraman</span>Asst. Professor<br>
                                Department of CSE (AI and ML) <br>Contact no : 9629590800<br>
                                Email: sivaramanv@mits.ac.in</p>

                            <p><span>Address</span></p>
                            <p> Madanapalle Institute of Technology &amp; Science<br />
                                Deemed to be University <br />
                                Post Box No: 14, Kadiri Road<br />
                                Angallu (V), Madanapalle-517325<br />
                                Annamayya District, Andhra Pradesh, India<br />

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