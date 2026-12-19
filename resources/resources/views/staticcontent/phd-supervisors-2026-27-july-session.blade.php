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
        </style>

        <!-- HTML Content Add-->
        <div class="inner-banner">
                <img src="images/inner-banner.jpg" alt="">
                <h1>Admissions for Ph.D. Programs July 2026-27</h1>
        </div>

        <br><br>
        <div class="container">
                <!-- <div class="heading"><span>Ph.D. Research Admissions 2026</span> </div> -->
                <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-tabs">
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/MITSDAT-2026-27-January Session.pdf"
                                                target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/MITSDAT-2026-27-January Session.pdf"
                                                target="_blank" class="active"><img
                                                        style="width:30px;height:20px;display:inline;"
                                                        src="https://mits.ac.in/assets/images/new.gif" alt="" />MITSDAT
                                                Notification
                                                2026-27 January Session</a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/PhD_Regulations_23.09.2026.pdf"
                                                target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/PhD_Regulations_23.09.2026.pdf"
                                                target="_blank"><img style="width:30px;height:20px;display:inline;"
                                                        src="https://mits.ac.in/assets/images/new.gif" alt="" />Ph.D.
                                                Regulations</a></li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/FeeDetails.pdf" target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/FeeDetails.pdf"
                                                target="_blank"><img style="width:30px;height:20px;display:inline;"
                                                        src="https://mits.ac.in/assets/images/new.gif" alt="" />Fee
                                                Structure</a>
                                </li>
                                <li><a data-tab="https://admission.mits.ac.in/" target="_blank"
                                                href="https://admission.mits.ac.in/" target="_blank"><img
                                                        style="width:30px;height:20px;display:inline;"
                                                        src="https://mits.ac.in/assets/images/new.gif" alt="" />Apply Now</a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/Monthly Fellowship.pdf" target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/Monthly Fellowship.pdf"
                                                target="_blank"><img style="width:30px;height:20px;display:inline;"
                                                        src="https://mits.ac.in/assets/images/new.gif" alt="" />MITS
                                                Research Fellowship</a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/MITSDAT Question Paper Pattern 2026-27.pdf"
                                                target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/MITSDAT Question Paper Pattern 2026-27.pdf"
                                                target="_blank"><img style="width:30px;height:20px;display:inline;"
                                                        src="https://mits.ac.in/assets/images/new.gif" alt="" />MITSDAT QP
                                                Pattern</a>
                                </li>

                                <!-- <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/MITSDAT PhD Results July 2026 Session 22-07-2026.pdf"
                                                                                                                                                                                                                                                                                                                                                                                         target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                         href="https://mits.ac.in/assets/pdf/syllabus/MITSDAT PhD Results July 2026 Session 22-07-2026.pdf"
                                                                                                                                                                                                                                                                                                                                                                                         target="_blank"><img style="width:30px;height:20px;display:inline;"
                                                                                                                                                                                                                                                                                                                                                                                         src="https://mits.ac.in/assets/images/new.gif" alt="" />Selected
                                                                                                                                                                                                                                                                                                                                                                                         Candidates for Ph.D. Admissions
                                                                                                                                                                                                                                                                                                                                                                                         </a>
                                                                                                                                                                                                                                                                                                                                                                                         </li> -->
                                <!-- <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/MITSDAT PhD Results July 2026 Session 22-07-2026.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/syllabus/MITSDAT PhD Results July 2026 Session 22-07-2026.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">Selected
                                                                                                                                                                                                                                                                                                                                                                                                                                                Candidates for Ph.D. Admissions
                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/Ph.D Qualified List.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/syllabus/Ph.D Qualified List.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">Results
                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/Schedule-PhD1.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/syllabus/Schedule-PhD1.pdf" target="_blank">
                                                                                                                                                                                                                                                                                                                                                                                                                                                Offline
                                                                                                                                                                                                                                                                                                                                                                                                                                                Interview
                                                                                                                                                                                                                                                                                                                                                                                                                                                Schedule
                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/PhD_Regulations.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/syllabus/PhD_Regulations.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">Ph.D. Regulations</a></li>
                                                                                                                                                                                                                                                                                                                                                                                                                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/FeeDetails.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/syllabus/FeeDetails.pdf" target="_blank">Fee
                                                                                                                                                                                                                                                                                                                                                                                                                                                Structure</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </li> -->

                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/CRSA.pdf" target="_blank"
                                                href="https://mits.ac.in/assets/pdf/syllabus/CRSA.pdf" target="_blank"><img
                                                        style="width:30px;height:20px;display:inline;"
                                                        src="https://mits.ac.in/assets/images/new.gif" alt="" />CHANCELLOR’S
                                                RESEARCH SUPERVISION AWARD (CRSA)
                                        </a>
                                </li>
                                <li><a data-tab="https://mits.ac.in/phd-admissions-2026-27-july-session" target="_blank"
                                                href="https://mits.ac.in/phd-admissions-2026-27-july-session" target="_blank"
                                                class="active">MITSDAT
                                                Notification
                                                2026-27 July Session</a>
                                </li>

                                <!-- <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/Monthly Fellowship.pdf" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/syllabus/Monthly Fellowship.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">MITS
                                                                                                                                                                                                                                                                                                                                                                                                                                                Research Fellowship</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </li>

                                                                                                                                                                                                                                                                                                                                                                                                                                <li><a data-tab="https://mits.ac.in/research-areas" target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/research-areas" target="_blank">Research Areas</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                <li><a data-tab="https://mits.ac.in/assets/pdf/syllabus/MITSDAT Question Paper Pattern 2026-27.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank"
                                                                                                                                                                                                                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/syllabus/MITSDAT Question Paper Pattern 2026-27.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">MITSDAT QP Pattern</a>
                                                                                                                                                                                                                                                                                                                                                                                                                                </li> -->


                        </ul>
                </div>
                <div class="rearch-flex mt-4">
                        <div class="left">

                                <div class="dept-title">
                                        <img style="width:30px;height:20px;display:inline;"
                                                src="https://mits.ac.in/assets/images/new.gif" alt="" /><i
                                                class="fa-solid fa-graduation-cap"></i>
                                        Eligible Supervisor's for Ph.D. Admissions 2026-27
                                </div>

                                <ul class="courses-tab">

                                        <li>
                                                <a href="#ug-tab21" data-tab="ug-tab21">
                                                        <span><i class="fa-solid fa-microscope me-2"></i> DEPARTMENT OF CIVIL
                                                                ENGINEERING
                                                        </span>

                                                </a>
                                        </li>



                                        <li>
                                                <a href="#ug-tab22" data-tab="ug-tab22">
                                                        <span><i class="fa-solid fa-laptop-code me-2"></i>DEPARTMENT OF
                                                                ELECTRICAL AND ELCECTRONICS ENGINEERING </span>

                                                </a>
                                        </li>


                                        <li>
                                                <a href="#ug-tab24" data-tab="ug-tab23">
                                                        <span><i class="fa-solid fa-satellite-dish me-2"></i>
                                                                DEPARTMENT OF MECHANICAL
                                                                ENGINEERING</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab25" data-tab="ug-tab24">
                                                        <span><i class="fa-solid fa-bolt me-2"></i> DEPARTMENT OF ELCECTRONICS
                                                                & COMMUNICATION ENGINEERING</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab26" data-tab="ug-tab25">
                                                        <span><i class="fa-solid fa-gears me-2"></i> DEPARTMENT OF COMPUTER
                                                                SCIENCE & ENGINEERING</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab33" data-tab="ug-tab26">
                                                        <span>
                                                                <i class="fa-solid fa-building me-2"></i>
                                                                COMPUTER SCIENCE (MCA)
                                                        </span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab27" data-tab="ug-tab27">
                                                        <span><i class="fa-solid fa-chart-line me-2"></i>
                                                                SCHOOL OF MANAGEMENT</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab28" data-tab="ug-tab28">
                                                        <span><i class="fa-solid fa-code me-2"></i> DEPARTMENT OF
                                                                PHYSICS</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab29" data-tab="ug-tab29">
                                                        <span><i class="fa-solid fa-book-open me-2"></i>DEPARTMENT OF
                                                                CHEMISTRY</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab30" data-tab="ug-tab30">
                                                        <span><i class="fa-solid fa-square-root-variable me-2"></i>
                                                                DEPARTMENT OF ENGLISH</span>

                                                </a>
                                        </li>

                                        <li>
                                                <a href="#ug-tab31" data-tab="ug-tab31">
                                                        <span><i class="fa-solid fa-atom me-2"></i>DEPARTMENT OF
                                                                MATHEMATICS</span>

                                                </a>
                                        </li>

                                        <!-- <li>
                                                                                        <a href="#ug-tab32" data-tab="ug-tab32">
                                                                                                <span><i class="fa-solid fa-flask me-2"></i> DEPARTMENT OF
                                                                                                        MATHEMATICS</span>

                                                                                        </a>
                                                                                </li> -->





                                </ul>

                        </div>


                        <div class="right course-tabs-content" id="ug-tab21">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27
                                                </Span> </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/01-Civil-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>
                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab22">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27
                                                </Span> </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/02-EE-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>

                                </div>
                        </div>



                        <div class="right course-tabs-content" id="ug-tab23">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27</Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/03-ME-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>

                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab24">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27</Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/04-ECE-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>

                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab25">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27
                                                </Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/05-CSE-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>

                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab26">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27</Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/06-MCA-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>



                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab27">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27</Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/07-MBA-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>



                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab28">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27 </Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/08-PHY-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>



                                </div>
                        </div>


                        <div class="right course-tabs-content" id="ug-tab29">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27</Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/09-CHEM-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>



                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab30">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27 </Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/10-ENG-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>



                                </div>
                        </div>

                        <div class="right course-tabs-content" id="ug-tab31">

                                <div class="research-box ">
                                        <div class="heading"><Span>Eligible Supervisors for Ph.D. Admissions 2026-27</Span>
                                        </div>


                                        <iframe src="https://mits.ac.in/assets/pdf/syllabus/11-MATH-July Session 2026.pdf"
                                                width="100%" height="1000" style="border:none;"></iframe>



                                </div>
                        </div>





                </div>
        </div>


@endsection