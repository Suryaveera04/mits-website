@extends('layouts.app1')
@section('content')

        <style>
                :root {
                        --mits-blue: #002147;
                        --mits-blue-light: #0d6efd;
                        --mits-gold: #fdb913;
                        --bg: #ffffff;
                }

                body {
                        background: var(--bg);
                }

                .inner-banner {
                        position: relative;
                        overflow: hidden;
                }

                .inner-banner img {
                        width: 100%;
                        height: 320px;
                        object-fit: cover;
                        filter: brightness(.55);
                }

                .inner-banner h1 {
                        position: absolute;
                        top: 50%;
                        left: 50%;
                        transform: translate(-50%, -50%);
                        color: #fff;
                        font-size: 42px;
                        font-weight: 700;
                        text-shadow: 0 4px 15px rgba(0, 0, 0, .3);
                }

                .cse-section {
                        padding: 50px 0;
                }

                .sub-subtabs li a {
                        display: block !important;
                        background: #A20000 !important;
                        color: #fff !important;
                        padding: 12px 24px;
                        border-radius: 30px;
                        font-weight: 600;
                        text-decoration: none;
                        border: 2px solid #A20000 !important;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
                }

                .sub-subtabs li a:hover,
                .sub-subtabs li a.active {
                        background: linear-gradient(135deg, #A20000, #D32F2F) !important;
                        color: #fff !important;
                        border-color: #A20000 !important;
                }



                /* .sub-subtabs ul {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                justify-content: left;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                gap: 15px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                flex-wrap: wrap;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        }

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        .sub-subtabs li {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                list-style: none;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        }

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        .sub-subtabs li a {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                display: block;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                background: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                color: #002147;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                padding: 14px 28px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                border-radius: 50px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                font-weight: 600;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                text-decoration: none;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                border: 2px solid #e5e7eb;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        }

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        .sub-subtabs li a:hover,
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        .sub-subtabs li a.active {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                background: #002147;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                color: #fff;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        } */

                .rearch-flex {
                        display: flex;
                        gap: 30px;
                        align-items: flex-start;
                }

                .left {
                        width: 320px;
                        background: #fff;
                        padding: 20px;
                        border-radius: 20px;
                        box-shadow: 0 15px 35px rgba(0, 0, 0, .08);
                }

                .dept-title {
                        background: linear-gradient(135deg, #002147, #003b78);
                        color: #fff;
                        padding: 18px;
                        border-radius: 16px;
                        text-align: center;
                        font-size: 18px;
                        font-weight: 700;
                        margin-bottom: 20px;
                }

                .dept-title i {
                        margin-right: 8px;
                }

                .courses-tab {
                        padding: 0;
                        margin: 0;
                }


                .courses-tab li {
                        list-style: none;
                        margin-bottom: 12px;
                }

                .courses-tab li a {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;

                        padding: 16px 18px;

                        border-radius: 14px;

                        background: #fff;

                        color: #002147;
                        font-weight: 600;
                        text-decoration: none;

                        border: 1px solid #edf0f5;

                        box-shadow:
                                0 4px 12px rgba(0, 0, 0, .04),
                                0 2px 4px rgba(0, 0, 0, .03);

                        transition: .3s;
                }

                .courses-tab li a:hover {
                        background: linear-gradient(135deg, #fdfeff, #60adff);
                        color: #fff;
                        transform: translateX(6px);
                        box-shadow: 0 12px 25px rgba(0, 33, 71, .25);
                }

                .courses-tab li a span {
                        display: flex;
                        align-items: center;
                        gap: 8px;
                }

                .courses-tab li a i.fa-chevron-right {
                        font-size: 12px;
                }

                .research-box {
                        background: #fff;
                        border-radius: 20px;
                        overflow: hidden;
                        box-shadow:
                                0 10px 30px rgba(0, 0, 0, .08),
                                0 2px 6px rgba(0, 0, 0, .04);

                        border: 1px solid #e5e7eb;
                }

                .research-box .heading span {
                        display: block;
                        background: linear-gradient(135deg, #002147, #003b78);
                        color: #fff;
                        padding: 20px 25px;
                        font-size: 22px;
                        font-weight: 600;
                }

                .research-box iframe {
                        width: 100%;
                        height: 1050px;
                        border-top: 3px solid #fdb913;
                        display: block;
                }

                @media(max-width:992px) {

                        .left {
                                width: 100%;
                                margin-bottom: 25px;
                        }

                        .courses-tab {
                                display: grid;
                                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                                gap: 10px;
                        }

                        .courses-tab li {
                                margin: 0;
                        }
                }

                .program-list1 {
                        padding: 6px 0 10px;
                }

                .program-list1 ul {
                        list-style: none;
                        margin: 0;
                        padding: 18px 22px 22px;
                }

                .program-list1 li {
                        list-style: none;
                        padding: 12px 4px;
                        border-bottom: 1px solid #e3e6ec;
                        font-size: 15.5px;
                        font-weight: 500;
                        color: #1f2430;
                        line-height: 1.5;
                        letter-spacing: .1px;
                }

                .program-list1 li:last-child {
                        border-bottom: none;
                }

                .program-list1 li::before {
                        content: "\2022";
                        color: #7a1227;
                        font-weight: 700;
                        font-size: 20px;
                        display: inline-block;
                        width: 20px;
                        vertical-align: -2px;
                }
        </style>

        <!-- HTML Content Add-->
        <div class="inner-banner">
                <img src="images/inner-banner.jpg" alt="">
                <h1>Admissions for Ph.D. Programs July 2026</h1>
        </div>

        <br><br>
        <div class="container">
                <!-- <div class="heading"><span>Ph.D. Research Admissions 2026</span> </div> -->
                <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-tabs">
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/Ph.D.%20Admission-Notification%202026-27.pdf"
                                                target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/Ph.D.%20Admission-Notification%202026-27.pdf"
                                                target="_blank" class="active">MITSDAT
                                                Notification
                                                2026-27</a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/PhD_Regulations.pdf" target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/PhD_Regulations.pdf"
                                                target="_blank">Ph.D. Regulations</a></li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/FeeDetails.pdf" target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/FeeDetails.pdf" target="_blank">Fee
                                                Structure</a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/Monthly Fellowship.pdf" target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/Monthly Fellowship.pdf"
                                                target="_blank">MITS
                                                Research Fellowship</a>
                                </li>
                                <li><a data-tab="https://admission.mits.ac.in/" target="_blank"
                                                href="https://admission.mits.ac.in/" target="_blank">Apply Now</a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/research-areas" target="_blank"
                                                href="https://mits.ac.in/research-areas" target="_blank">Research Areas</a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/MITSDAT Question Paper Pattern 2026-27.pdf"
                                                target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/MITSDAT Question Paper Pattern 2026-27.pdf"
                                                target="_blank">MITSDAT QP Pattern</a>
                                </li>


                        </ul>
                </div>
                <div class="rearch-flex mt-4">
                        <div class="left">

                                <div class="dept-title">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                        Research Areas
                                </div>

                                <ul class="courses-tab">

                                        <!-- <li>
                                                                        <a href="#ug-tab21" data-tab="ug-tab21">
                                                                        <span><i class="fa-solid fa-microscope me-2"></i> Research Methodology
                                                                        <br> (Common to all Disciplines)
                                                                        </span>
                                                                        </a>
                                                                        </li> -->

                                        <li>
                                                <a href="#ug-tab22" data-tab="ug-tab22">
                                                        <span><i class="fa-solid fa-laptop-code me-2"></i> Computer
                                                                Science & Engineering </span>

                                                </a>
                                        </li>
                                        <!-- <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <a href="#ug-tab23" data-tab="ug-tab23">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <span><i class="fa-solid fa-computer me-2"></i> Computer Science
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                & Engineering</span>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->

                                        <li>
                                                <a href="#ug-tab24" data-tab="ug-tab24">
                                                        <span><i class="fa-solid fa-satellite-dish me-2"></i>
                                                                Electronics & Communication
                                                                Engineering</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab25" data-tab="ug-tab25">
                                                        <span><i class="fa-solid fa-bolt me-2"></i> Electrical &
                                                                Electronics Engineering</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab26" data-tab="ug-tab26">
                                                        <span><i class="fa-solid fa-gears me-2"></i> Mechanical
                                                                Engineering</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab33" data-tab="ug-tab33">
                                                        <span>
                                                                <i class="fa-solid fa-building me-2"></i>
                                                                Civil Engineering
                                                        </span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab27" data-tab="ug-tab27">
                                                        <span><i class="fa-solid fa-chart-line me-2"></i>
                                                                Management Studies</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab28" data-tab="ug-tab28">
                                                        <span><i class="fa-solid fa-code me-2"></i> Computer
                                                                Science</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab29" data-tab="ug-tab29">
                                                        <span><i class="fa-solid fa-book-open me-2"></i> English</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab30" data-tab="ug-tab30">
                                                        <span><i class="fa-solid fa-square-root-variable me-2"></i>
                                                                Mathematics</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab31" data-tab="ug-tab31">
                                                        <span><i class="fa-solid fa-atom me-2"></i> Physics</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab32" data-tab="ug-tab32">
                                                        <span><i class="fa-solid fa-flask me-2"></i> Chemistry</span>

                                                </a>
                                        </li>





                                </ul>

                        </div>


                        <!-- <div class="right course-tabs-content" id="ug-tab21">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="research-box ">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="heading"><Span>Ph.D. Entrance Syllabus for Research Methodology
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </Span> </div>


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <iframe src="https://mits.ac.in/assets/pdf/syllabus/Research Methodology for PHD.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        width="100%" height="1000" style="border:none;"></iframe>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->

                        <div class="right course-tabs-content" id="ug-tab22">

                                <div class="research-box">
                                        <div class="heading"><span>Research Areas for Computer Science & Engineering</span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Network Security, Machine Learning</li>
                                                        <li>Wireless Body Area Network, Machine Learning</li>
                                                        <li>Software Process Improvement, ML, IOT</li>
                                                        <li>Image Processing, ML, DL, AI, NL, IOT</li>
                                                        <li>ML, DM & Cyber Security</li>
                                                        <li>Data Analytics, ML, DL</li>
                                                        <li>Cloud Computing</li>
                                                        <li>Artificial Intelligence & Machine Learning, Deep Learning</li>
                                                        <li>Image Processing, Deep Learning</li>
                                                        <li>Deep Learning, Social Network Analysis</li>
                                                        <li>Machine Learning & Computer Vision</li>
                                                        <li>Network Security & Machine Learning</li>
                                                        <li>Internet of Things, AI, ML & Information Security</li>
                                                        <li>Mobile Networks & Machine Learning</li>
                                                        <li>Network Traffic Classification</li>
                                                        <li>Machine Learning & Data Science</li>
                                                        <li>Artificial Intelligence, Deep Learning</li>
                                                        <li>Machine Learning, Image Processing</li>
                                                        <li>Cloud Computing, Optimization Algorithm</li>
                                                        <li>Image Processing, Computer Vision, NLP</li>
                                                        <li>Cyber Security</li>
                                                        <li>Image Processing</li>
                                                        <li>Image Processing and Machine Learning</li>
                                                        <li>Network Security</li>
                                                        <li>Cyber Security</li>
                                                </ul>
                                        </div>
                                </div>
                        </div>

                        <!-- <div class="right course-tabs-content" id="ug-tab23">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="research-box ">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="heading"><Span>Ph.D. Entrance Syllabus for Computer Science &
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Engineering </Span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>


                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <iframe src="https://mits.ac.in/assets/pdf/syllabus/PhD Entrance Syllabus-CSE.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        width="100%" height="1000" style="border:none;"></iframe>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div> -->

                        <div class="right course-tabs-content" id="ug-tab24">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Electronics &
                                                        Communication Engineering </Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Antena Design,Control Systems</li>
                                                        <li>Low power VLSI, Testing of VLSI circuits, QCA &
                                                                Non-Volatile
                                                                Memory circuits.</li>
                                                        <li>VLSI-Biomedical Signal Processing</li>
                                                        <li>VLSI Design</li>
                                                        <li>Antennas And Wireless Communications</li>
                                                        <li>Digital Image Processing, VLSI & Embedded
                                                                Systems</li>
                                                        <li>Perovskite solar cell, 6G and beyond</li>
                                                        <li>Medical Image Analysis & Enhancement</li>
                                                        <li>Semiconductor Optical Deice
                                                                Modelling^G&Beyond</li>
                                                        <li>Wireless Communication & Antenna</li>
                                                </ul>
                                        </div>
                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab25">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Electrical & Electronics
                                                        Engineering </Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Power electronics, Microgrids and Renewable
                                                                Energy</li>
                                                </ul>
                                        </div>

                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab26">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Mechanical Engineering
                                                </Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Turbomachines, CFD Space Tribology Composites, Machining,
                                                                Additive Manufacturing, Sustainable machining techniques </li>
                                                        <li>Solar Thermal Engineering</li>
                                                        <li>Material Science, Tribology with Optimization Techniques
                                                                in
                                                                Mechanical and Manufacturing Systems, Additive Manufacturing /3D
                                                                Printing</li>
                                                        <li>Whole Body Vibration, Biomechanics, Biomechanical Smart
                                                                Materials
                                                                & Smart Structures</li>
                                                        <li>Cooling systems, Energy savings, Advanced
                                                                manufacturing</li>
                                                        <li>Thermal Engineering, Manufacturing and Materials
                                                                Engineering</li>
                                                        <li>Sustainable machining, AI & ML, Robotics</li>
                                                        <li>Tribology; Nano-Hybrid composite; Bio-composite;
                                                                Mechanical,
                                                                Thermal and Physical Characterizations</li>

                                                        <!-- <iframe src="https://mits.ac.in/assets/pdf/syllabus/PhD Entrance Syllabus-Mechanical.pdf#zoom=125"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        width="100%" height="1000" style="border:none;"></iframe> -->
                                                </ul>
                                        </div>
                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab27">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Management Studies</Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Finance & Marketing</li>
                                                        <li>HR & Finance</li>
                                                        <li>Finance</li>
                                                        <li>Human Resource Management</li>
                                                        <li>Marketing & HR</li>

                                                </ul>
                                        </div>

                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab28">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Computer Science </Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Data Mining</li>
                                                        <li>AI & Quantum Computing</li>
                                                        <li>Networks & AI</li>
                                                        <li>Cyber security</li>
                                                        <li>Software Quality Assurance/Computer Networks</li>

                                                        <li>Cloud Computing, Data Mining, Machine leaning</li>
                                                        <li>Cloud Computing, Computer Networks, Machine
                                                                leaning</li>
                                                        <li>Image Processing, ML & DL</li>
                                                        <li>Internet of Things, Machine leaning</li>

                                                </ul>
                                        </div>

                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab29">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for English </Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>

                                                        <li>English Language Teaching & Literature</li>

                                                </ul>
                                        </div>

                                </div>
                        </div>


                        <div class="right course-tabs-content" id="ug-tab30">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Mathematics </Span>
                                        </div>

                                        <div class="program-list1">
                                                <ul>
                                                        <li>Fluid Dynamics</li>
                                                        <li>Stochastic Modeling</li>
                                                        <li>Algebraic Graph Theory</li>
                                                        <li>Fluid Mechanics</li>
                                                        <li>Statistics</li>


                                                </ul>
                                        </div>
                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab31">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Physics </Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Development and Fabrication of Thin Films and
                                                                Nanomaterials for
                                                                Microelectronics and Energy Technologies</li>
                                                        <li>Thin film based Ultraviolet/Broadband Photodetectors/Gas
                                                                Sensors/Schottky Diodes</li>
                                                        <li>Energy storage devices (Polymer batteries)</li>
                                                        <li>Theoretical Nuclear Physics</li>
                                                        <li>Laser spectroscopy, Ferroelectrics</li>
                                                        <li>Experimental Condensed Matter Physics</li>
                                                        <li>Energy storage devices (Supercapacitors &
                                                                battery)</li>
                                                        <li>Semiconductor materials & devices</li>
                                                        <li>Applied Spectroscopy Applied Spectroscopy</li>

                                                </ul>
                                        </div>
                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab32">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Chemistry </Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Organic Chemistry</li>
                                                        <li>Nanotechnology/ Material Chemistry</li>
                                                        <li>Thin filmTechnology, Electroanalysis</li>
                                                        <li>Nanocatalyisis</li>
                                                        <li>Materials Chemistry for Photocatalysis in Environment and
                                                                Energy</li>
                                                        <li>Electrochemistry</li>
                                                        <li>Computational Chemistry & Biology</li>
                                                        <li>Material Science (Nanomaterials, Raman spectroscopy,
                                                                Sensing)</li>
                                                        <li>Supramolecular/Organometallic Chemistry</li>
                                                        <li>Electrocatalysis, Electrochemical biosensor</li>

                                                </ul>
                                        </div>


                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab33">

                                <div class="research-box ">
                                        <div class="heading"><Span>Research Areas for Civil
                                                        Engineering</Span>
                                        </div>
                                        <div class="program-list1">
                                                <ul>
                                                        <li>Structural Engineering</li>
                                                        <li>Advanced Concrete Technology </li>

                                                </ul>
                                        </div>

                                </div>
                        </div>



                </div>
        </div>


@endsection