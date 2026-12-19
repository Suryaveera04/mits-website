@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <style>
        /* ============================================================
                                                               Cisco Networking Academy — elegant page theme
                                                               Scoped under .cisco-elegant so nothing outside this page
                                                               is affected, and no existing class/id/JS hook is renamed.
                                                               ============================================================ */

        .cisco-elegant {
            --cisco-navy: #003366;
            --cisco-navy-light: #0a4a8f;
            --cisco-gold: #fdb913;
            --cisco-ink: #2b2f36;
            --cisco-muted: #5c6470;
            --cisco-bg: #f6f8fb;
            --cisco-line: #e6ebf2;
            --radius-lg: 18px;
            --radius-md: 12px;
            --shadow-soft: 0 10px 30px rgba(15, 35, 65, .08);
            --shadow-hover: 0 16px 40px rgba(15, 35, 65, .14);
            /* Nav-specific yellow theme */
            --nav-red: #d4a017;
            --nav-red-light: #fdb913;
            --nav-red-bg: #fff8e6;
            font-family: inherit;
            color: var(--cisco-ink);
        }

        .cisco-elegant .container {
            max-width: 1440px;
        }

        /* ---------- Navigation (left sidebar) ---------- */
        .cisco-elegant .rearch-flex {
            flex-direction: row;
            gap: 32px;
            align-items: flex-start;
        }

        .cisco-elegant .left {
            position: sticky;
            top: 24px;
            flex: 0 0 375px;
        }

        .cisco-elegant .courses-tab {
            list-style: none;
            margin: 0;
            padding: 10px;
            display: block;
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--cisco-line);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
        }

        .cisco-elegant .courses-tab li {
            border-bottom: 1px solid var(--cisco-line);
        }

        .cisco-elegant .courses-tab li:last-child {
            border-bottom: none;
        }

        .cisco-elegant .courses-tab li a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            font-size: 14.5px;
            font-weight: 600;
            color: var(--cisco-navy);
            text-decoration: none;
            border-radius: 10px;
            border: 1.5px solid transparent;
            background: transparent;
            transition: background .2s ease, border-color .2s ease, padding-left .2s ease;
        }

        .cisco-elegant .courses-tab li a i {
            font-size: 12px;
            color: var(--nav-red);
            transition: transform .2s ease;
        }

        /* Feedback comes from background/border only — never from text color,
                                                               so a theme rule that forces link color on :hover has nothing to fight. */
        .cisco-elegant .courses-tab li a:hover {
            background: var(--nav-red-bg);
            border-color: var(--nav-red-light);
            padding-left: 20px;
        }

        .cisco-elegant .courses-tab li a:hover i {
            transform: translateX(4px);
        }

        .cisco-elegant .courses-tab li a.active {
            background: linear-gradient(135deg, var(--nav-red), var(--nav-red-light));
            border-color: transparent;
            color: #fff;
            box-shadow: 0 8px 20px rgba(192, 57, 43, .3);
        }

        .cisco-elegant .courses-tab li a.active i {
            color: #fff;
        }

        @media (max-width: 992px) {
            .cisco-elegant .rearch-flex {
                flex-direction: column;
            }

            .cisco-elegant .left {
                position: static;
                width: 100%;
                flex-basis: auto;
            }

            .cisco-elegant .research-box {
                padding: 26px 22px;
            }
        }

        /* ---------- Content cards ---------- */
        .cisco-elegant .research-box {
            background: #fff;
            border-radius: var(--radius-lg);
            padding: 36px 40px;
            box-shadow: var(--shadow-soft);
            border: 1px solid var(--cisco-line);
        }

        .cisco-elegant .heading {
            font-size: 26px;
            font-weight: 700;
            color: var(--cisco-ink);
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--cisco-line);
            position: relative;
        }

        .cisco-elegant .heading::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 64px;
            height: 3px;
            background: var(--cisco-gold);
            border-radius: 3px;
        }

        .cisco-elegant .heading span {
            color: var(--cisco-navy);
        }

        .cisco-elegant .subheading {
            font-size: 18px;
            font-weight: 700;
            color: var(--cisco-navy);
            margin: 28px 0 14px;
            padding-left: 14px;
            border-left: 4px solid var(--cisco-gold);
        }

        .cisco-elegant .text p,
        .cisco-elegant .program-list p {
            color: var(--cisco-muted);
            line-height: 1.85;
            font-size: 15.5px;
        }

        /* ---------- Lists ---------- */
        .cisco-elegant .program-list ul {
            list-style: none;
            margin: 0 0 8px;
            padding: 0;
            display: grid;
            gap: 10px;
        }

        .cisco-elegant .program-list ul li {
            position: relative;
            padding: 12px 18px 12px 42px;
            background: var(--cisco-bg);
            border-radius: 10px;
            color: var(--cisco-ink);
            font-size: 15px;
            line-height: 1.6;
            border: 1px solid transparent;
            transition: border-color .2s ease, transform .2s ease, background .2s ease;
        }

        .cisco-elegant .program-list ul li:hover {
            border-color: var(--cisco-gold);
            background: #fff;
            transform: translateX(4px);
        }

        .cisco-elegant .program-list ul li::before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 16px;
            top: 12px;
            color: var(--cisco-gold);
            font-size: 12px;
            width: 18px;
            height: 18px;
            line-height: 18px;
            text-align: center;
            background: var(--cisco-navy);
            border-radius: 50%;
            color: #fff;
        }

        .cisco-elegant .program-list h5 {
            grid-column: 1 / -1;
            font-size: 16px;
            font-weight: 700;
            color: var(--cisco-navy);
            margin: 4px 0 2px;
        }

        /* ---------- Org / flow chart ---------- */
        .cisco-elegant .club-structure {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0;
            padding: 28px 10px 6px;
        }

        .cisco-elegant .club-structure .flow-box {
            width: 100%;
            max-width: 560px;
            background: linear-gradient(135deg, var(--cisco-navy), var(--cisco-navy-light));
            color: #fff;
            text-align: center;
            font-weight: 600;
            font-size: 14.5px;
            padding: 14px 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 51, 102, .25);
        }

        .cisco-elegant .club-structure .flow-box.accent {
            background: #fff;
            color: var(--cisco-navy);
            border: 2px solid var(--cisco-gold);
            box-shadow: none;
        }

        .cisco-elegant .club-structure .flow-arrow {
            color: var(--cisco-gold);
            font-size: 20px;
            line-height: 1;
            margin: 10px 0;
        }

        .cisco-elegant .club-structure .flow-goal {
            margin-top: 22px;
            text-align: center;
            font-style: italic;
            color: var(--cisco-navy);
            font-size: 16px;
            font-weight: 600;
            padding: 14px 24px;
            border-radius: 12px;
            background: #fff8e6;
            border: 1px dashed var(--cisco-gold);
        }

        /* ---------- PDF / flyer viewers ---------- */
        .cisco-elegant .pdf-card {
            background: #fff;
            border-radius: var(--radius-md);
            border: 1px solid var(--cisco-line);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            margin-bottom: 26px;
        }

        .cisco-elegant .pdf-card .pdf-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 20px;
            background: var(--cisco-bg);
            border-bottom: 1px solid var(--cisco-line);
            font-weight: 700;
            color: var(--cisco-navy);
            font-size: 15px;
        }

        .cisco-elegant .pdf-card .pdf-card-title i {
            color: #d64545;
        }

        .cisco-elegant .pdf-card iframe {
            display: block;
        }

        /* ---------- Contact section ---------- */
        .cisco-elegant .contact-detail {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 20px;
        }

        .cisco-elegant .contact-card {
            position: relative;
            display: block;
            background: linear-gradient(180deg, #ffffff 0%, var(--cisco-bg) 100%);
            border-radius: var(--radius-lg);
            padding: 32px 16px 15px;
            border: 1px solid var(--cisco-line);
            border-top: 4px solid var(--cisco-gold);
            box-shadow: var(--shadow-soft);
            transition: box-shadow .25s ease, transform .25s ease, border-top-color .25s ease;
            overflow: hidden;
        }

        .cisco-elegant .contact-card::before {
            content: "";
            position: absolute;
            top: -30px;
            right: -30px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(253, 185, 19, .12), transparent 70%);
        }

        .cisco-elegant .contact-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-4px);
            border-top-color: var(--cisco-navy);
        }

        .cisco-elegant .contact-card .contact-icon {
            position: relative;
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: var(--cisco-navy);
            color: var(--cisco-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px;
            box-shadow: 0 8px 18px rgba(0, 51, 102, .25);
        }

        .cisco-elegant .contact-card .contact-text {
            position: relative;
        }

        .cisco-elegant .contact-card .contact-title {
            display: block;
            font-size: 18px;
            font-weight: 700;
            color: var(--cisco-navy);
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px dashed var(--cisco-line);
        }

        .cisco-elegant .contact-card .contact-body {
            color: var(--cisco-muted);
            font-size: 15.5px;
            line-height: 1.9;
        }

        .cisco-elegant .contact-card .contact-body a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding: 8px 16px;
            border-radius: 999px;
            background: var(--cisco-navy);
            color: #fff !important;
            font-weight: 600;
            text-decoration: none !important;
            font-size: 14px;
            transition: background .2s ease, transform .2s ease;
        }

        .cisco-elegant .contact-card .contact-body a:hover {
            background: var(--cisco-gold);
            color: var(--cisco-navy) !important;
            transform: translateY(-2px);
        }

        sup {
            font-size: 60%;
            vertical-align: super;
        }
    </style>



    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>About Cisco Networking Academy</h1>
    </div>

    <div class="cse-section tabs-content cisco-elegant" id="tab-2">
        <div class="container">
            <!-- <div class="heading"><span>Recent Developments In Microelectronics, Nanoelectronics and Power Electronics
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </span> </div> -->
            <!-- <div class="image"><img src="assets/images/cas.JPG" style="display: block; margin: 0 auto;" /></div> -->
            <div class="rearch-flex mt-4">
                <div class="left">
                    <ul class="courses-tab">
                        <li><a href="#ug-tab20" data-tab="ug-tab20">About Cisco <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab52" data-tab="ug-tab61">Cisco Networking Academy @ MITS <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab61" data-tab="ug-tab52">Cisco CCNA Training<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tabsa" data-tab="ug-tabsa">Cisco Networking Club <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab53" data-tab="ug-tab53">Cisco Networking Club Activities<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <!-- <li><a href="https://mits.ac.in/assets/event/MITS%20-%20Cisco%20Self-paced%20Courses%20List%20and%20their%20Self%20Enrollment%20Link.pdf"
                                                                                                        target="_blank" data-tab="ug-tab20">Cisco Self-paced Courses List<i
                                                                                                            class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <li><a href="https://mits.ac.in/cisco-self-paced-courses" target="_blank" data-tab="ug-tab20">Cisco
                                Self-Paced Courses List<i class="fa-solid fa-arrow-right-long  "></i></a></li>

                        <li><a href="#ug-tabrp" data-tab="ug-tabrp">Cisco CCNA Flyer<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <!-- <li><a href="#ug-tabks" data-tab="ug-tabks">Cisco Self-Paced Courses<i
                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <!-- <li><a href="#ug-tabtrc" data-tab="ug-tabtrc">Technical Reviewer Committee<i
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <!-- <li><a href="#ug-tab23" data-tab="ug-tab23">Topics to be Covered <i
                                                                                                                                                        class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <!-- <li><a href="#ug-tabss" data-tab="ug-tabss">Special Sessions <i
                                                                                                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                    <li><a href="#ug-tabps" data-tab="ug-tabps">Panel Sessions <i
                                                                                                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                    <li><a href="#ug-tab21" data-tab="ug-tab21">Paper Submission <i
                                                                                                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                                                                                                                    <li><a href="#ug-tab27" data-tab="ug-tab27">Sponsorship Details <i
                                                                                                                    class="fa-solid fa-arrow-right-long  "></i></a></li> -->
                        <!-- <li><a href="#ug-tab24" data-tab="ug-tab24">Registration Details<i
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

                        <div class="heading mb-3"> About <span> Cisco</span></div>

                        <div class="text">


                            <p style="text-align:justify">Cisco is a global technology company that enables people and
                                organizations to connect securely, communicate, and transform the way they work and learn.
                                Cisco is a leading provider of networking, cybersecurity, collaboration, cloud, and digital
                                technologies.<br><br>
                                Cisco develops innovative solutions that help organizations build secure, reliable, and
                                intelligent digital infrastructure. Its technologies are widely used across enterprises,
                                educational institutions, government organizations, service providers, and other industries
                                worldwide.


                            </p><br><br>


                            <div class="heading mb-3"> Cisco<span> Key Technology Areas</span></div>
                            <div class="program-list">

                                <ul>
                                    <li style="text-align:justify">Networking & Connectivity
                                    </li>

                                    <li style="text-align:justify">Cybersecurity
                                    </li>

                                    <li style="text-align:justify">Cloud & Data Centre Technologies
                                    </li>
                                    <li style="text-align:justify">Artificial Intelligence
                                    </li>
                                    <li style="text-align:justify">Internet of Things (IoT)
                                    </li>
                                    <li style="text-align:justify">Collaboration & Communication
                                    </li>
                                    <li style="text-align:justify">Automation & Programmability
                                    </li>
                                    <li style="text-align:justify">Digital Transformation
                                    </li>
                                </ul>
                            </div>
                        </div>


                    </div>
                </div>




                <div class="right course-tabs-content" id="ug-tab61">
                    <div class="research-box ">
                        <div class="heading mb-3"><span>Cisco Networking Academy @ MITS </span></div>
                        <p style="text-align:justify">
                            Cisco Networking Academy at MITS is an industry-oriented skill development initiative aimed at
                            equipping students with practical knowledge and skills in Computer Networking, Cybersecurity,
                            Artificial Intelligence, Programming, Data Science, and Information Technology.
                            <br><br> The academy provides students with access to Cisco Networking Academy courses, learning
                            resources, hands-on training, assessments, and industry-recognized digital badges, helping them
                            strengthen their technical competencies and improve their career readiness.

                        </p>



                        <br>

                        <div class="heading mb-3"> Key<span> Objectives</span></div>
                        <div class="program-list">

                            <ul>
                                <li style="text-align:justify">To provide industry-oriented technical training to
                                    engineering students.
                                </li>

                                <li style="text-align:justify">To develop practical skills in networking and emerging
                                    technologies.
                                </li>

                                <li style="text-align:justify">To provide opportunities for hands-on learning using
                                    networking equipment and simulation tools.
                                </li>
                                <li style="text-align:justify">To enhance students' employability and professional
                                    competencies.
                                </li>
                                <li style="text-align:justify">To encourage students to pursue Cisco certifications and
                                    industry-recognized credentials.
                                </li>
                                <li style="text-align:justify">To promote continuous learning through self-paced and
                                    instructor-led courses.
                                </li>

                            </ul>
                        </div>

                        <div class="heading mb-3"> Major<span> Areas of Learning</span></div>
                        <div class="program-list">

                            <ul>
                                <li style="text-align:justify">Computer Networking</li>
                                <li style="text-align:justify">Cybersecurity</li>
                                <li style="text-align:justify">Artificial Intelligence & Data Science</li>
                                <li style="text-align:justify">Programming</li>
                                <li style="text-align:justify">Internet of Things (IoT)</li>
                                <li style="text-align:justify">Information Technology</li>
                                <li style="text-align:justify">Cloud and Emerging Technologies</li>

                            </ul>
                        </div>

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

                        <div class="pdf-card">
                            <div class="pdf-card-title"><i class="fa-solid fa-file-pdf"></i> Cisco CCNA Flyer</div>
                            <iframe src="https://mits.ac.in/assets/event/Cisco CCNA Flyer.pdf" width="100%" height="700"
                                style="border:none;">
                            </iframe>
                        </div>
                        <div class="pdf-card">
                            <div class="pdf-card-title"><i class="fa-solid fa-file-pdf"></i> MITS Cisco Networking
                                Academy Flyer</div>
                            <iframe src="https://mits.ac.in/assets/event/MITS Cisco Networking Academy Flyer.pdf"
                                width="100%" height="700" style="border:none;">
                            </iframe>
                        </div>
                        <div class="pdf-card">
                            <div class="pdf-card-title"><i class="fa-solid fa-file-pdf"></i> MITS Cisco Networking
                                Academy Flyer (2)</div>
                            <iframe src="https://mits.ac.in/assets/event/MITS Cisco Networking Academy Flyer_1.pdf"
                                width="100%" height="700" style="border:none;">
                            </iframe>
                        </div>
                    </div>
                </div>

                <!-- <div class="right course-tabs-content" id="ug-tabks">
                                                                                <div class="research-box">




                                                                                </div>
                                                                            </div> -->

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

                            About <span>Cisco CCNA Training</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">The Academy offers Cisco Certified
                                    Network Associate (CCNA)-oriented training covering fundamental and advanced networking
                                    concepts, including:</span></p>
                            <div class="program-list">

                                <ul>


                                    <li style="text-align: justify;">Introduction to Networks
                                    </li>
                                    <li style="text-align: justify;">Network Access
                                    </li>
                                    <li style="text-align: justify;">IP Connectivity
                                    </li>
                                    <li style="text-align: justify;">IP Services
                                    </li>
                                    <li style="text-align: justify;">Security Fundamentals
                                    </li>
                                    <li style="text-align: justify;">Automation and Programmability
                                    </li>
                                    <li style="text-align: justify;">Routing and Switching
                                    </li>
                                    <li style="text-align: justify;">Network Troubleshooting
                                    </li>
                                    <li style="text-align: justify;">Hands-on configuration using routers and
                                        switches
                                    </li>
                                    <li style="text-align: justify;">Network simulation using Cisco Packet Tracer
                                        switches
                                    </li>
                                </ul>
                            </div>

                            <div class="program-list">
                                <div class="subheading mb-3">Student Benefits</div>
                                <p style="text-align:justify"><span style="font-size:14px">Students enrolled through the
                                        Cisco Networking Academy can benefit from:</span></p>
                                <ul>


                                    <li style="text-align: justify;">Access to Cisco online learning resources
                                    </li>
                                    <li style="text-align: justify;">Instructor-led and self-paced learning
                                    </li>
                                    <li style="text-align: justify;">Practical networking exercises
                                    </li>
                                    <li style="text-align: justify;">Online assessments and examinations
                                    </li>
                                    <li style="text-align: justify;">Cisco digital badges/certificates for eligible
                                        courses
                                    </li>
                                    <li style="text-align: justify;">Exposure to industry-relevant technologies
                                    </li>
                                    <li style="text-align: justify;">Opportunities to participate in workshops,
                                        internships, boot camps and technical events
                                    </li>
                                    <li style="text-align: justify;">Preparation for professional certification pathways
                                        such as CCNA
                                    </li>
                                </ul>
                            </div>


                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tabsa">
                    <div class="research-box ">
                        <div class="heading mb-3">

                            Cisco Networking Club <span>Importance, Roles & Responsibilities</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">The Cisco Networking Club can serve
                                    as a student-led extension of the Cisco Networking Academy, creating a continuous
                                    platform where students learn networking skills, gain hands-on experience, work on
                                    real-world projects, and develop professional and leadership capabilities.
                                    <br><br>
                                    The Club provides students with opportunities to apply classroom knowledge through
                                    hands-on activities, technical sessions, workshops, competitions, projects, internships,
                                    and industry interactions.</span></p>
                            <div class="program-list">
                                <div class="subheading mb-3">Importance of the Cisco Networking Club</div>

                                <ul>
                                    <li style="text-align: justify;">Provides a platform for practical, hands-on
                                        learning beyond the classroom. </li>
                                    <li style="text-align: justify;">Helps students develop strong fundamentals in
                                        computer networking. </li>
                                    <li style="text-align: justify;">Encourages students to work with Cisco Packet
                                        Tracer, routers, switches, and other networking technologies. </li>
                                    <li style="text-align: justify;">Promotes peer-to-peer learning and knowledge
                                        sharing. </li>
                                    <li style="text-align: justify;">Encourages participation in technical
                                        competitions, hackathons, workshops, and internships. </li>
                                    <li style="text-align: justify;">Supports students preparing for Cisco
                                        certifications such as CCNA. </li>
                                    <li style="text-align: justify;">Develops leadership, teamwork, communication,
                                        and problem-solving skills. </li>
                                    <li style="text-align: justify;">Connects students with industry experts,
                                        professionals and technology communities. </li>
                                    <li style="text-align: justify;">Encourages innovative networking and IoT-based
                                        projects.</li>
                                    <li style="text-align: justify;">Helps improve students' employability and
                                        career readiness.</li>

                                </ul>
                            </div>

                            <div class="program-list">
                                <div class="subheading mb-3">Student Team – Roles & Responsibilities</div>
                                <p style="text-align:justify"><span style="font-size:14px">The Cisco Networking Club can be
                                        managed by a Student Executive Committee under the guidance of the Faculty
                                        Coordinator / Cisco Networking Academy Coordinator.</span></p>

                                <div class="subheading mb-3">Student Club President / Chairperson</div>
                                <ul>
                                    <li style="text-align: justify;">Lead and coordinate the activities of the Cisco
                                        Networking Club. </li>
                                    <li style="text-align: justify;">Prepare the annual activity plan in consultation with
                                        the faculty coordinator. </li>
                                    <li style="text-align: justify;">Coordinate with student team members and department
                                        representatives. </li>
                                    <li style="text-align: justify;">Conduct regular club meetings and review activities.
                                    </li>
                                    <li style="text-align: justify;">Represent the club during institutional and external
                                        events. </li>



                                </ul>
                            </div>
                            <div class="program-list">


                                <div class="subheading mb-3">Vice President / Vice Chairperson</div>
                                <ul>
                                    <li style="text-align: justify;">Support the President in planning and executing
                                        activities. </li>
                                    <li style="text-align: justify;">Coordinate student volunteers and technical teams.
                                    </li>
                                    <li style="text-align: justify;">Take responsibility for activities in the absence of
                                        the President. </li>
                                    <li style="text-align: justify;">Monitor the progress of club initiatives. </li>


                                </ul>
                            </div>

                            <div class="program-list">


                                <div class="subheading mb-3">Technical Coordinator</div>
                                <ul>
                                    <li style="text-align: justify;">Coordinate technical workshops, hands-on sessions, and
                                        demonstrations. </li>
                                    <li style="text-align: justify;">Encourage students to practice networking using Cisco
                                        Packet Tracer and physical networking equipment. </li>
                                    <li style="text-align: justify;">Organize peer-learning sessions on networking and
                                        cybersecurity. </li>
                                    <li style="text-align: justify;">Support students working on networking-related
                                        projects. </li>



                                </ul>
                            </div>
                            <div class="program-list">


                                <div class="subheading mb-3">Training & Certification Coordinator</div>
                                <ul>
                                    <li style="text-align: justify;">Promote relevant Cisco Networking Academy courses among
                                        students. </li>
                                    <li style="text-align: justify;">Encourage students to complete assigned courses and
                                        assessments.</li>
                                    <li style="text-align: justify;">Create awareness about CCNA and other relevant
                                        certification pathways. </li>
                                    <li style="text-align: justify;">Maintain participation and course-completion records.
                                    </li>

                                </ul>
                            </div>
                            <div class="program-list">


                                <div class="subheading mb-3">Events & Activities Coordinator</div>
                                <ul>
                                    <li style="text-align: justify;">Plan and coordinate technical events, workshops,
                                        seminars, competitions, and hackathons. </li>
                                    <li style="text-align: justify;">Coordinate logistics, venues, registrations, and
                                        student volunteers. </li>
                                    <li style="text-align: justify;">Encourage participation in external technical events
                                        and competitions. </li>


                                </ul>
                            </div>
                            <div class="program-list">


                                <div class="subheading mb-3">Projects & Innovation Coordinator</div>
                                <ul>
                                    <li style="text-align: justify;">Identify and promote innovative student projects. </li>
                                    <li style="text-align: justify;">Encourage projects in Networking, IoT, Cybersecurity,
                                        Cloud, AI and Automation. </li>
                                    <li style="text-align: justify;">Facilitate team formation and peer collaboration. </li>
                                    <li style="text-align: justify;">Showcase successful student projects through
                                        exhibitions and technical events. </li>

                                </ul>
                            </div>
                            <div class="program-list">


                                <div class="subheading mb-3">Communication & Media Coordinator</div>
                                <ul>
                                    <li style="text-align: justify;">Maintain communication with club members. </li>
                                    <li style="text-align: justify;">Prepare announcements, newsletters, reports, and event
                                        updates. </li>
                                    <li style="text-align: justify;">Promote club activities through the college website and
                                        approved social media channels. </li>
                                    <li style="text-align: justify;">Maintain photographs and documentation of club
                                        activities. </li>


                                </ul>
                            </div>
                            <div class="program-list">


                                <div class="subheading mb-3">Student Volunteers / Department Representatives</div>
                                <ul>
                                    <li style="text-align: justify;">Promote Cisco Networking Academy activities among their
                                        classmates. </li>
                                    <li style="text-align: justify;">Assist in organizing workshops and technical events.
                                    </li>
                                    <li style="text-align: justify;">Encourage peer learning and participation. </li>
                                    <li style="text-align: justify;">Support faculty coordinators during training programs
                                        and assessments. </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab53">
                    <div class="research-box ">

                        <div class="heading mb-3"> <span>Major Activities of the Cisco Networking Club</span></div>
                        <div class="program-list">
                            <p style="text-align:justify"><span style="font-size:14px">The club may organize:</span></p>

                            <div class="subheading mb-3">Technical Activities</div>
                            <ul>

                                <li style="text-align: justify;">Cisco Packet Tracer workshops </li>
                                <li style="text-align: justify;">Networking hands-on sessions </li>
                                <li style="text-align: justify;">Router and switch configuration practice </li>
                                <li style="text-align: justify;">Cybersecurity awareness sessions </li>
                                <li style="text-align: justify;">Network troubleshooting challenges </li>
                                <li style="text-align: justify;">Technical quizzes and competitions</li>



                            </ul>

                            <div class="subheading mb-3">Career & Industry Activities</div>
                            <ul>
                                <li style="text-align: justify;">CCNA awareness and preparation sessions </li>
                                <li style="text-align: justify;">Industry expert talks </li>
                                <li style="text-align: justify;">Alumni interaction sessions </li>
                                <li style="text-align: justify;">Internship awareness programs </li>
                                <li style="text-align: justify;">Certification guidance </li>
                                <li style="text-align: justify;">Career development sessions </li>

                            </ul>

                            <div class="subheading mb-3">Suggested Club Structure</div>
                            <div class="club-structure">
                                <div class="flow-box">Faculty Coordinator / Cisco Networking Academy Coordinator</div>
                                <div class="flow-arrow"><i class="fa-solid fa-arrow-down"></i></div>

                                <div class="flow-box">Student President / Chairperson</div>
                                <div class="flow-arrow"><i class="fa-solid fa-arrow-down"></i></div>

                                <div class="flow-box">Vice President</div>
                                <div class="flow-arrow"><i class="fa-solid fa-arrow-down"></i></div>

                                <div class="flow-box accent">Technical | Training &amp; Certification | Projects |
                                    Events | Industry &amp; Alumni | Media Coordinators</div>
                                <div class="flow-arrow"><i class="fa-solid fa-arrow-down"></i></div>

                                <div class="flow-box">Department Representatives &amp; Student Volunteers</div>

                                <div class="flow-goal">Overall Goal: “Learn – Practice – Innovate – Collaborate –
                                    Certify – Lead”</div>
                            </div>
                        </div>





                        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf" width="100%" height="1200" style="border:none;"></iframe>  -->
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab54">


                    <div class="container">

                        <div class="heading mb-3">

                            <span>For Course Enrolment / Further Information:</span>

                        </div>

                        <div class="text">

                            <p style="text-align:justify"><span style="font-size:14px">Students may contact the MITS–Cisco
                                    Networking Academy Coordinator / Centre Head – Cisco Centre of Excellence or visit the
                                    Academy office for details regarding available courses, batches, registration and
                                    training schedules.</span></p>


                        </div>

                        <div class="contact-detail">

                            <div class="contact-card">
                                <div class="contact-icon"><i class="fa-solid fa-user-tie"></i></div>
                                <div class="contact-text">
                                    <span class="contact-title">Dr. V. Jayaprakasan</span>
                                    <div class="contact-body">
                                        Associate Professor <br>
                                        Department of ECE <br>
                                        Cisco CCNA Trained Instructor – since 2006<br>
                                        Centre Head – Cisco Centre of Excellence<br>
                                        MITS–Cisco Networking Academy
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="contact-card">
                                                                            <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
                                                                            <div class="contact-text">
                                                                                <span class="contact-title">How to Reach MITS</span>
                                                                                <div class="contact-body">
                                                                                    Madanapalle Institute of Technology &amp; Science<br>
                                                                                    <a href="https://maps.app.goo.gl/Wim46nkjnqccRgR88" target="_blank">
                                                                                        <i class="fa-solid fa-map-location-dot"></i> Open location on Google Maps
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div> -->

                        </div>

                    </div>


                </div>


            </div>




        </div>







    </div>

@endsection