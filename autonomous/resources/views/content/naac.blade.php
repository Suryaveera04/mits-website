@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <style>
        .naac-section {
            background: #f9fbfd;
            padding: 20px 20px;
            border-radius: 10px;
        }

        .naac-heading {
            font-size: 28px;
            font-weight: 700;
            color: #8B0000;
            margin-bottom: 0px;
        }

        .naac-img {
            width: 100%;
            max-height: 320px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 25px;

            /* New Effects */
            transition: all 0.4s ease;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
            filter: brightness(0.95);
        }

        /* Hover Effects */
        .naac-img:hover {
            transform: scale(1.04);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
            filter: brightness(1);
        }

        /* .naac-img {
                                                                                                                                width: 100%;
                                                                                                                                max-height: 320px;
                                                                                                                                object-fit: cover;
                                                                                                                                border-radius: 10px;
                                                                                                                                margin-bottom: 25px;
                                                                                                                            } */

        /* .naac-card {
                                                                                                                                                                                                background: #fff;
                                                                                                                                                                                                padding: 25px;
                                                                                                                                                                                                border-radius: 10px;
                                                                                                                                                                                                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
                                                                                                                                                                                                margin-bottom: 20px;
                                                                                                                                                                                            } */

        .naac-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        /* Hover Lift Effect */
        .naac-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        /* Top Border Accent Animation */
        .naac-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: #8B0000;
            transition: width 0.4s ease;
        }

        .naac-card:hover::before {
            width: 100%;
        }

        /* Soft Glow Effect */
        .naac-card:hover {
            background: linear-gradient(180deg, #ffffff 0%, #fffafa 100%);
        }

        /* Optional subtle border */
        .naac-card {
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .naac-highlight {
            background: #fff5f5;
            border-left: 5px solid #8B0000;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }

        .naac-list li {
            margin-bottom: 10px;
            padding-left: 5px;
        }

        .naac-list li::marker {
            color: #8B0000;
            font-weight: bold;
        }
    </style>
    <style>
        .iqac-contact-card {
            background: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.07);
        }

        /* Contact Persons */
        .contact-person {
            display: flex;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #eeeeee;
        }

        .contact-person:last-of-type {
            margin-bottom: 10px;
        }

        .person-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #990000, #b30000);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            margin-right: 15px;
        }

        .person-details h5 {
            margin: 0 0 5px;
            font-size: 17px;
            font-weight: 600;
            color: #002147;
        }

        .person-details p {
            margin: 0;
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Contact Items */
        .contact-item {
            display: flex;
            align-items: flex-start;
            padding: 16px 0;
            border-bottom: 1px solid #eeeeee;
        }

        .contact-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .contact-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 8px;
            background: #f7eeee;
            color: #990000;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 17px;
        }

        .contact-content span {
            display: block;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #990000;
            margin-bottom: 5px;
        }

        .contact-content p {
            margin: 0;
            color: #555;
            font-size: 14px;
            line-height: 1.7;
        }

        .contact-content a {
            color: #333;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .contact-content a:hover {
            color: #990000;
            text-decoration: underline;
        }

        /* Mobile */
        @media (max-width: 576px) {

            .iqac-contact-card {
                padding: 18px;
                border-radius: 10px;
            }

            .person-icon {
                width: 42px;
                height: 42px;
                min-width: 42px;
                font-size: 16px;
            }

            .person-details h5 {
                font-size: 16px;
            }

            .person-details p,
            .contact-content p {
                font-size: 13px;
            }

            .contact-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
                margin-right: 12px;
            }
        }
    </style>

    <div class="inner-banner">
        <img src="https://mits.ac.in/public/uploads/naac/inner-banner.jpg" alt="">
        <h1>NAAC</h1>
    </div>

    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li>
                        <a class="active" href="#tab-1" data-tab="tab-1">Home</a>

                    </li>



                    <li>
                        <a href="https://mits.ac.in/newiqac1" data-tab="tab-1" target="_blank">IQAC </a>

                    </li>


                    <li>
                        <a href="#tab-1" data-tab="tab-1">Cycle <i class="fa fa-angle-down"></i></a>
                        <ul class="dropdown-submenu">

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/9b55cb6cdd40bf4ca955cdd3a5383031.pdf"
                                    data-tab="tab-1" target="_blank">NAAC Certificate</a>

                            </li>
                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/NAAC_notification_public_notice_BAF_MBGL_22nd_April_2026.pdf"
                                    data-tab="tab-1" target="_blank">Validity Extension Public Notification - NAAC</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/Peer Team Report.pdf" data-tab="tab-1"
                                    target="_blank">Peer
                                    Team Report</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/MITS-Updated-SSR-16.pdf" data-tab="tab-1"
                                    target="_blank">SSR</a>

                            </li>

                            <li>
                                <a href="#">MITS-NAAC visit Video<i class="fa fa-angle-right"></i></a>
                                <ul class="dropdown-submenu">
                                    <li><a href="https://mits.ac.in/assets/videos/MITS-NAAC.mp4" data-tab="tab-1"
                                            target="_blank">MITS NAAC
                                            Visit Video</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>


                    <li>
                        <a href="">REASSESSMENT 2020 - (Cycle: 1)<i class="fa fa-angle-down"></i></a>
                        <ul class="dropdown-submenu">

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/9b55cb6cdd40bf4ca955cdd3a5383031.pdf"
                                    data-tab="tab-1" target="_blank">NAAC Certificate</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/Institutional_Grade_Sheet.pdf"
                                    data-tab="tab-1" target="_blank">NAAC Institutional Grade Sheet</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/NAAC%20PEER%20TEAM%20REPORT.pdf"
                                    data-tab="tab-1" target="_blank">NAAC Peer Team Report</a>

                            </li>

                            <li>
                                <a href=" https://mits.ac.in/public/uploads/naac/NAAC%20Peer%20Team%20Metric%20wise%20Score%20Report.pdf"
                                    data-tab="tab-1" target="_blank">Peer Team Metric wise Score Report</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/NAAC Revised Advisory Committee.pdf"
                                    data-tab="tab-1" target="_blank">NAAC Committee</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/NAAC Undertaking.pdf" data-tab="tab-1"
                                    target="_blank">NAAC
                                    Undertaking</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/NAAC  Declaration.pdf" data-tab="tab-1"
                                    target="_blank">NAAC
                                    Declaration</a>

                            </li>

                            <li>
                                <a href="#">AISHE<i class="fa fa-angle-right"></i></a>

                                <ul class="dropdown-submenu">
                                    <li><a href="https://mits.ac.in/public/uploads/naac/AISHE Certificate 2024-25.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2024-25</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/AISHE Certificate 2023-24.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2023-24</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/AISHE Certificate 2022-23.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2022-23</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/AISHE Certificate 2021-22.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2021-22</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/AISHE_Certificate 2020-21.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2020-21</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/AISHE Certificate-2019-20.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2019-20</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/f5af7fa3126e73f5849448285357c15b.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2018-19</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/abb32c1c49e24a4aa4cc09776ea9f0e5.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2017-18</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/b888a17d471e9045000bf6179deb334b.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2016-17</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/3ea2b62d7c31398763fa3b97008d33ec.pdf"
                                            data-tab="tab-1" target="_blank">AISHE 2015-16</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/IIQA.pdf" data-tab="tab-1"
                                    target="_blank">IIQA</a>

                            </li>

                            <li>
                                <a href="https://mits.ac.in/public/uploads/naac/SSR of MITS.pdf" data-tab="tab-1"
                                    target="_blank">SSR</a>

                            </li>
                        </ul>
                    </li>

                    <li><a href="#tab-1" data-tab="tab-1">DVV Clarifications Quantitative Metrics <i
                                class="fa fa-angle-right"></i></a>

                        <ul class="dropdown-submenu">

                            <li><a href="criterion/1" data-tab="tab-1" target="_blank">Criterion 1</a></li>


                            <li><a href="criterion/2" data-tab="tab-1" target="_blank">Criterion 2</a></li>


                            <li><a href="criterion/3" data-tab="tab-1" target="_blank">Criterion 3</a></li>


                            <li><a href="criterion/4" data-tab="tab-1" target="_blank">Criterion 4</a></li>


                            <li><a href="criterion/5" data-tab="tab-1" target="_blank">Criterion 5</a></li>


                            <li><a href="criterion/6" data-tab="tab-1" target="_blank">Criterion 6</a></li>


                            <li><a href="criterion/7" data-tab="tab-1" target="_blank">Criterion 7</a></li>



                        </ul>

                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">DVV Clarifications Extended Profile</a>

                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="exam-section tabs-content active py-4" id="tab-1">
        <div class="container">
            <div class="heading mb-3">
                <!-- <p>Welcome to MITS National Assessment and Accreditation Council (NAAC) Details Page!</p> -->
                <!-- <div class="heading mb-3">Welcome to MITS National Assessment and Accreditation Council (NAAC) Details Page!
                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                        <img src="https://mits.ac.in/public/uploads/naac/College Image Autonomous.JPG"> -->

                <div class="naac-section">

                    <div class="naac-heading">
                        Welcome to MITS National Assessment and Accreditation Council (NAAC) Details Page!
                    </div>
                </div>
                <!-- <img src="https://mits.ac.in/public/uploads/naac/College Image Autonomous.JPG" class="naac-img"> -->
                <img src="https://mits.ac.in/public/uploads/naac/3f118aff-9c81-4949-bf33-b96aa5a8fc41.jfif"
                    class="naac-img">

                <div class="naac-card">
                    <p style="text-align: justify;">Madanapalle Institute of Technology & Science (MITS), established in
                        1998,
                        is a premier institution with a strong legacy of academic excellence. In recognition of its
                        sustained
                        quality in higher education, MITS has been conferred the status of a<b> Deemed to be University</b>
                        by
                        the
                        Government of India under Section 3 of the UGC Act, 1956 (Notification dated 15th July 2025).</p>

                    <p style="text-align: justify;">MITS is committed to excellence in higher education through continuous
                        quality enhancement, innovation, and institutional best practices.</p>

                    <p style="text-align: justify;">The institution is accredited by the <b>National Assessment and
                            Accreditation
                            Council (NAAC),</b> which serves as a hallmark of quality in teaching-learning processes,
                        research,
                        infrastructure, governance, and student support systems. NAAC accreditation reflects the
                        institution’s
                        adherence to well-defined standards and its commitment to fostering a culture of academic and
                        administrative excellence.</p>

                    <p style="text-align: justify;">MITS has successfully undergone its <b>first cycle of NAAC
                            accreditation,</b>
                        achieving an <b>A+ Grade,</b> which signifies its strong foundation in quality education, research
                        output, and
                        holistic student development. The institution is now progressing towards its next cycle of
                        accreditation, with a focus on strengthening outcome-based education, research impact, innovation
                        ecosystems, and global engagement.</p>

                    <p style="text-align: justify;">Through its <b>Internal Quality Assurance Cell (IQAC),</b> MITS
                        continuously
                        monitors and enhances academic and administrative performance by implementing quality benchmarks,
                        collecting stakeholder feedback, and ensuring systematic documentation and compliance with NAAC
                        criteria.</p>


                    <p><b>The university emphasizes:</b></p>
                    <div class="program-list">
                        <ul>
                            <li style="text-align: justify;">Student-centric learning and outcome-based education </li>
                            <li style="text-align: justify;">Research, innovation, and consultancy </li>
                            <li style="text-align: justify;">Industry interaction and skill development </li>
                            <li style="text-align: justify;">Inclusive practices and social responsibility </li>
                            <li style="text-align: justify;">Sustainable and green campus initiatives </li>

                        </ul>


                    </div>

                    <div class="naac-highlight">
                        <h6 style="text-align: justify;"><b>MITS</b> is dedicated to maintaining the highest standards
                            of
                            <b>quality, accountability, and
                                continuous
                                improvement</b>, aligned with national and global educational benchmarks.
                        </h6>
                    </div>

                    <div class="publication-list">
                        <ul>
                            <li><a href="https://mits.ac.in/assets/pdf/iqac/NAAC%20Coordinator%20Order.pdf"
                                    target="_blank"><strong>NAAC Coordinator Office Order</strong></a>
                            </li>
                            <li><a href="https://mits.ac.in/assets/pdf/iqac/Office Order-78-NAAC Criterion-Coordinator.pdf"
                                    target="_blank"><strong>University-wise NAAC Criterion Coordinators </strong></a>
                            </li>

                        </ul>


                    </div>

                    <div class="heading mb-4">Contact Us</div>

                    <div class="iqac-contact-card">

                        <!-- Coordinators -->
                        <div class="contact-person">
                            <div class="person-icon">
                                <i class="fa fa-user"></i>
                            </div>
                            <div class="person-details">
                                <h5>Dr. K. Sathesh</h5>
                                <p>IQAC &amp; NAAC Coordinator</p>
                            </div>
                        </div>

                        <div class="contact-person">
                            <div class="person-icon">
                                <i class="fa fa-user"></i>
                            </div>
                            <div class="person-details">
                                <h5>Mr. T. Manivannan</h5>
                                <p>Accreditation Compliance &amp; Data Validation Associate</p>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div class="contact-content">
                                <h3>Address</h3>
                                <p>
                                    Room No: SRB211A<br>
                                    Madanapalle Institute of Technology &amp; Science<br>
                                    Deemed to be University<br>
                                    Madanapalle–Kadiri Road<br>
                                    Kurabalakota Mandal, Madanapalle–517325<br>
                                    Andhra Pradesh, India
                                </p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="contact-content">
                                <h3>Phone</h3>
                                <p>
                                    <a href="tel:+918571280255">+91 08571 280255</a>,
                                    <a href="tel:+919100973388">9100973388</a>
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="contact-content">
                                <h3>Email</h3>
                                <p>
                                    <a href="mailto:naaccell@mits.ac.in">naaccell@mits.ac.in</a><br>
                                    <a href="mailto:compliance.datavalidation@mits.ac.in">
                                        compliance.datavalidation@mits.ac.in
                                    </a>
                                </p>
                            </div>
                        </div>

                    </div>




                    <!-- <p style="text-align: justify;">MITS remains dedicated to achieving higher standards in NAAC
                                                                                                                                                                                                    accreditation
                                                                                                                                                                                                    by fostering a culture of <b>quality, accountability, and continuous improvement,</b> aligning with
                                                                                                                                                                                                    national
                                                                                                                                                                                                    priorities and global educational standards.</p> -->
                </div>
            </div>

            <!-- <div class="naac-section">

                                                                                                                                                    <div class="naac-heading">Welcome to MITS National Assessment and Accreditation Council (NAAC) Details Page!
                                                                                                                                                    </div>

                                                                                                                                                    <img src="https://mits.ac.in/public/uploads/naac/College Image Autonomous.JPG" class="naac-img">

                                                                                                                                                    <div class="naac-card">
                                                                                                                                                    <p style="text-align: justify;">
                                                                                                                                                    <strong>Madanapalle Institute of Technology & Science (MITS)</strong>, established in 1998, is a
                                                                                                                                                    premier institution with a strong legacy of academic excellence.
                                                                                                                                                    It has been conferred the status of a <b>Deemed to be University</b> by the Government of India
                                                                                                                                                    under Section 3 of the UGC Act, 1956 (Notification dated 15th July 2025).
                                                                                                                                                    </p>

                                                                                                                                                    <p style="text-align: justify;">
                                                                                                                                                    MITS is committed to excellence in higher education through continuous quality enhancement,
                                                                                                                                                    innovation, and institutional best practices.
                                                                                                                                                    </p>
                                                                                                                                                    </div>

                                                                                                                                                    <div class="naac-card">
                                                                                                                                                    <p style="text-align: justify;">
                                                                                                                                                    The institution is accredited by the <b>National Assessment and Accreditation Council (NAAC)</b>, a
                                                                                                                                                    hallmark of quality in teaching-learning processes, research, infrastructure, governance, and
                                                                                                                                                    student support.
                                                                                                                                                    </p>

                                                                                                                                                    <p style="text-align: justify;">
                                                                                                                                                    MITS has successfully completed its <b>first cycle of NAAC accreditation</b> with an <b>A+
                                                                                                                                                    Grade</b>, reflecting strong academic quality, research output, and holistic student
                                                                                                                                                    development.
                                                                                                                                                    </p>

                                                                                                                                                    <p style="text-align: justify;">
                                                                                                                                                    The institution is progressing towards its next accreditation cycle with focus on outcome-based
                                                                                                                                                    education, innovation, research impact, and global engagement.
                                                                                                                                                    </p>
                                                                                                                                                    </div>

                                                                                                                                                    <div class="naac-card">
                                                                                                                                                    <p style="text-align: justify;">
                                                                                                                                                    Through its <b>Internal Quality Assurance Cell (IQAC)</b>, MITS continuously enhances academic and
                                                                                                                                                    administrative performance by implementing quality benchmarks and stakeholder feedback systems.
                                                                                                                                                    </p>
                                                                                                                                                    </div>

                                                                                                                                                    <div class="naac-card">
                                                                                                                                                    <p><b>Key Focus Areas:</b></p>
                                                                                                                                                    <ul class="naac-list">
                                                                                                                                                    <li>Student-centric learning and outcome-based education</li>
                                                                                                                                                    <li>Research, innovation, and consultancy</li>
                                                                                                                                                    <li>Industry interaction and skill development</li>
                                                                                                                                                    <li>Inclusive practices and social responsibility</li>
                                                                                                                                                    <li>Sustainable and green campus initiatives</li>
                                                                                                                                                    </ul>
                                                                                                                                                    </div>

                                                                                                                                                    <div class="naac-highlight">
                                                                                                                                                    MITS is dedicated to maintaining the highest standards of <b>quality, accountability, and continuous
                                                                                                                                                    improvement</b>, aligned with national and global educational benchmarks.
                                                                                                                                                    </div>
                                                                                                                                                    </div> -->
            <!-- <img src="https://mits.ac.in/public/uploads/naac/College Image Autonomous.JPG"> -->
            <!-- <img src="https://mits.ac.in/public/uploads/naac/slide-4.jpg"> -->

        </div>
    </div>
    <div class="exam-section tabs-content py-4" id="tab-2">
        <div class="container">
            <div class="heading mb-3">Extended Profile DVV Clarifications</div>
            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-1.1.pdf" target="_blank">Number of programs
                            offered year-wise for last five years? </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-1.2.pdf" target="_blank">Number of departments
                            offering academic programmes. </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-2.1.pdf" target="_blank">Number of students
                            year-wise during last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-2.2.pdf" target="_blank">Number of outgoing /
                            final year students year-wise during last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-2.3.pdf" target="_blank">Number of students
                            appeared in the examination conducted by the Institution, year-wise during the last five years
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-2.4.pdf" target="_blank">Number of revaluation
                            applications year-wise during last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-3.1.pdf" target="_blank">Number of courses in
                            all programs year-wise during last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-3.2.pdf" target="_blank">Number of full time
                            teachers year-wise during the last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-3.3.pdf" target="_blank">Number of sanctioned
                            posts year-wise during last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-4.1.pdf" target="_blank">Number of eligible
                            applications received for admissions to all the programs year-wise during last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-4.2.pdf" target="_blank">Number of seats
                            earmarked for reserved category as per GOI/State Govt rule year-wise during last five years </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-4.3.pdf" target="_blank">Total number of
                            classrooms and seminar halls </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-4.4.pdf" target="_blank">Total number of
                            computers in the campus for academic purpose </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-4.5.pdf" target="_blank">Total Expenditure
                            excluding salary year-wise during last five years ( INR in Lakhs) </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

@endsection