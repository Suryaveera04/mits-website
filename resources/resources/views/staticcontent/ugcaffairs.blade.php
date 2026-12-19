@extends('layouts.app')
@section('content')
        <!-- HTML Content Add-->
        <style>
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

        <div class="inner-banner">
                <img src="images/inner-banner.jpg" alt="">
                <h1>Institutional UGC Affairs</h1>
        </div>

        <div class="ex-center">
                <div class="container">
                        <div class="submenu border-bottom pb-3" id="library-tabs">
                                <ul class="d-flex flex-start">
                                        <li><a href="#tab-1" class="active" data-tab="tab-1">Home</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/MITS Deemed to be University Application Form.pdf"
                                                        data-tab="tab-1" target="_blank">Application<i
                                                                class="fa fa-angle-down"></i></a>
                                        </li>
                                        <li><a href="">Undertaking<i class="fa fa-angle-down"></i></a>
                                                <ul class="dropdown-submenu">
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Undertaking from the Principal stating that the uploaded information is correct.pdf"
                                                                        data-tab="tab-1" target="_blank">Principal</a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Undertaking of Sponsoring Society.pdf"
                                                                        data-tab="tab-1" target="_blank">Society</a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Undertaking of the proposed Institution Deemed to be University abiding all provisions of the Act Rules and Regulations.PDF"
                                                                        data-tab="tab-1" target="_blank">Institute
                                                                        Undertaking</a></li>
                                                </ul>
                                        </li>
                                        <li><a href="">DPR<i class="fa fa-angle-down"></i></a>
                                                <ul class="dropdown-submenu">
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Detailed Project Report-MITS.pdf"
                                                                        data-tab="tab-1" target="_blank">DPR</a>
                                                        </li>
                                                        <li><a href="#tab-3" class="" data-tab="tab-3">DPR Annexures</a></li>
                                                </ul>
                                        </li>
                                        <li><a href="#tab-2" class="" data-tab="tab-2">Gazette & others</a></li>
                                        <li><a href="#tab-22" class="" data-tab="tab-22">Committees</a></li>
                                        <li><a href="https://youtu.be/45HDnZPybYs" class="" data-tab="tab-1"
                                                        target="_blank">Campus Tour</a></li>
                                </ul>
                        </div>
                </div>
        </div>

        <!-- <section class="exam-section tabs-content active" id="tab-1">
                                                                                                                <div class="container">

                                                                                                                        <h2>MITS Institutional UGC Affairs</h2>

                                                                                                                        <div class="image-card">
                                                                                                                                <img src="https://mits.ac.in/public/uploads/naac/3f118aff-9c81-4949-bf33-b96aa5a8fc41.jfif"
                                                                                                                                        alt="MITS Institutional UGC Affairs and compliance">
                                                                                                                        </div>


                                                                                                                </div>
                                                                                                        </section> -->
        <div class="exam-section tabs-content active" id="tab-1">
                <div class="container">
                        <div class="heading">MITS Institutional UGC Affairs</div>
                        <img src="https://mits.ac.in/public/uploads/naac/3f118aff-9c81-4949-bf33-b96aa5a8fc41.jfif"
                                class="naac-img">
                </div>
        </div>
        <div class="exam-section tabs-content" id="tab-2">
                <div class="container">
                        <div class="heading">
                                <div class="subheading">
                                        <p class="main-text">
                                        <div class="program-list">
                                                <div class="faculty-table">
                                                        <div class="heading">MITS Institutional UGC Affairs</div>
                                                        <li><a href="https://mits.ac.in/assets/pdf/admin/MITS-%20DTBU%20Orders%20from%20UGC-%20U.3A-150725.pdf"
                                                                        target="_blank">Notifcation by UGC</a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/admin/Gazette%20Notification%20No.%209-1-2025-U.3A%20dated%2015.07.2025-1.pdf"
                                                                        target="_blank">Gazette Notification</a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/NOC.pdf"
                                                                        target="_blank">NOC</a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Details of Sponsoring Body with Aims and Objectives.pdf"
                                                                        target="_blank">Details of Sponsoring Body with Aims and
                                                                        Objectives</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/NBA NAAC Certificates.pdf"
                                                                        target="_blank">NBA & NAAC
                                                                        Certificates</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Financial sustainability_Audited statement.pdf"
                                                                        target="_blank">Financial Sustainability Audited
                                                                        Statement</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Inforation Regarding Existing Academic and Physical Infrastructure.pdf"
                                                                        target="_blank">Information Regarding Existing Academic
                                                                        and Physical Infrastructure</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Land Ownership Documents.pdf"
                                                                        target="_blank">Land
                                                                        Ownership Documents</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Approval of Relevant Statutory Body for Conducting Professional Courses.pdf"
                                                                        target="_blank">Approval of Relevant Statutory Body for
                                                                        Conducting Professional
                                                                        Courses</a>
                                                        </li>

                                                </div>
                                        </div>
                                </div>
                                </p>
                        </div>
                </div>
        </div>

        <div class="exam-section tabs-content" id="tab-22">
                <div class="container">
                        <div class="heading">
                                <div class="subheading">
                                        <p class="main-text">
                                        <div class="program-list">
                                                <div class="faculty-table">
                                                        <div class="heading">Committees</div>
                                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/SC-ST%20CELL-2025.pdf"
                                                                        target="_blank">SC & ST Cell Committee</a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/ICC%20Committee-Order%202025-26.pdf"
                                                                        target="_blank">Internal Complaints
                                                                        Cell Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/public/uploads/wec/Women%20Empowerment%20Cell-5-11-2025.pdf"
                                                                        target="_blank">Women Empowerment
                                                                        Cell Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202025-2026.pdf"
                                                                        target="_blank">Internal Quality Assurance Cell
                                                                        Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/Office%20Order-IIC%20CELL-2025.pdf"
                                                                        target="_blank">Constitution of the Institutions's
                                                                        Innovation Council Committee</a>
                                                        </li>
                                                        <!-- <li><a href="https://mits.ac.in/assets/pdf/assoc/Office%20Order-SDC-5-11-2025.pdf"
                                                                                target="_blank">Skill Development Cell Committee</a>
                                                                </li> -->
                                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/NCC%20Cell%20Committee%202025-26.pdf"
                                                                        target="_blank">NCC Cell Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/NSS-19-11-2025.pdf"
                                                                        target="_blank">NSS Cell Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/NEP%20Cell%202025-26.pdf"
                                                                        target="_blank">NEP Cell Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/admin/IPR%20Committee-17-12-2025.pdf"
                                                                        target="_blank">IPR Cell Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/ICC-Committee-Order%202025-26.pdf"
                                                                        target="_blank">ICC Cell Committee</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/Office order SDG Cell-2025-26.pdf"
                                                                        target="_blank">SDC Cell Committee</a>
                                                        </li>

                                                        <li><a href="https://mits.ac.in/assets/pdf/admin/SSC Cell-2025-26.pdf"
                                                                        target="_blank">Psychological Counselling Committee
                                                                </a>
                                                        </li>
                                                </div>
                                        </div>
                                </div>
                                </p>
                        </div>
                </div>
        </div>


        <div class="exam-section tabs-content" id="tab-3">
                <div class="container">
                        <div class="heading">
                                <div class="subheading">
                                        <p class="main-text">
                                        <div class="program-list">
                                                <div class="faculty-table">
                                                        <div class="heading">DPR Annexures</div>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 1_Society Registration document.pdf"
                                                                        target="_blank"><b>Annexure 1 - Society Registration
                                                                                document</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 2_NoC from affiliating University or the application submitted for obtaining NoC.pdf"
                                                                        target="_blank"><b>Annexure 2 - NoC from affiliating
                                                                                University or the application
                                                                                submitted
                                                                                for obtaining NoC</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 3_Copy of the application acknowledgment.pdf"
                                                                        target="_blank"><b>Annexure 3 - Copy of the application
                                                                                acknowledgment</b></a></li>

                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 4_ Nodal Officer for DU.pdf"
                                                                        target="_blank"><b>Annexure 4 - Nodal Officer for
                                                                                DU</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 5_name of proposed university.pdf"
                                                                        target="_blank"><b>Annexure 5 - Name of proposed
                                                                                university</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 6_ Details of department which will be part of university.pdf"
                                                                        target="_blank"><b>Annexure 6 - Details of department
                                                                                which will be part of
                                                                                university</a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 7 _Details of the sponsoring body.pdf"
                                                                        target="_blank"><b>Annexure 7 - Details of the
                                                                                sponsoring body</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 8_ NBA  NAAC.pdf"
                                                                        target="_blank"><b>Annexure 8 - NBA NAAC</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 9 approval of relevant statutory body.pdf"
                                                                        target="_blank"><b>Annexure 9 - Approval of relevant
                                                                                statutory body</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 10_Details of financial sustainability (last 3 years audited financial statements).pdf"
                                                                        target="_blank"><b>Annexure 10 - Details of financial
                                                                                sustainability (last 3 years
                                                                                audited
                                                                                financial statements)</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 11_Undertaking of sponsoring society.pdf"
                                                                        target="_blank"><b>Annexure 11 - Undertaking of
                                                                                sponsoring society</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 12_Undertaking of the proposed institution deemed to be University abiding all provisions of the act, rules, and regulations.PDF"
                                                                        target="_blank"><b>Annexure 12 - Undertaking of the
                                                                                proposed institution deemed to be
                                                                                University abiding all provisions of the act,
                                                                                rules, and regulations</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 13_Undertaking from the Principal stating that the uploaded information is correct.pdf"
                                                                        target="_blank"><b>Annexure 13 - Undertaking from the
                                                                                Principal stating that the
                                                                                uploaded
                                                                                information is correct</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 14_The Layout of the campus and the Building Plans and Floor Plans of different facilities.pdf"
                                                                        target="_blank"><b>Annexure 14 - The Layout of the
                                                                                campus and the Building Plans and
                                                                                Floor
                                                                                Plans of different facilities</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 15_ Common facilities, Recreational facilities, Details of hostel and other amenities.pdf"
                                                                        target="_blank"><b>Annexure 15 - Common facilities,
                                                                                Recreational facilities, Details of
                                                                                hostel and other amenities</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 16_The Design and layout of campus - Over next 5 years.pdf"
                                                                        target="_blank"><b>Annexure 16 - The Design and layout
                                                                                of campus - Over next 5
                                                                                years</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 17_The additional infrastructure required for enhanced intake.pdf"
                                                                        target="_blank"><b>Annexure 17 - The additional
                                                                                infrastructure required for enhanced
                                                                                intake</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 18_ NPTEL.pdf"
                                                                        target="_blank"><b>Annexure 18 - NPTEL</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 19_The Civil Engineering Laboratories are NABL Accredited (1).pdf"
                                                                        target="_blank"><b>Annexure 19 - The Civil Engineering
                                                                                Laboratories are NABL Accredited
                                                                                (1)</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 20_Academic Council 2023-24.pdf"
                                                                        target="_blank"><b>Annexure 20 - Academic Council
                                                                                2023-24</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 21_Finance Committee.pdf"
                                                                        target="_blank"><b>Annexure 21 - Finance
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 22_RESEARCH ADVISORY BOARD.pdf"
                                                                        target="_blank"><b>Annexure 22 - Research Advisory
                                                                                Board</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 23_ IQAC Committee.pdf"
                                                                        target="_blank"><b>Annexure 23 - IQAC Committee</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 24_Purchase Committee.pdf"
                                                                        target="_blank"><b>Annexure 24 - Purchase
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 25_ Examination Committee.pdf"
                                                                        target="_blank"><b>Annexure 25 - Examination
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 26_Library Information Resource Centre.pdf"
                                                                        target="_blank"><b>Annexure 26 - Library Information
                                                                                Resource Centre</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 27_Grievance Redressal.pdf"
                                                                        target="_blank"><b>Annexure 27 - Grievance
                                                                                Redressal</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 28_Anti-Ragging Committee.pdf"
                                                                        target="_blank"><b>Annexure 28 - Anti-Ragging
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 29_Discipline Committee.pdf"
                                                                        target="_blank"><b>Annexure 29 - Discipline
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 30_Editorial Board Annual Magazine.pdf"
                                                                        target="_blank"><b>Annexure 30 - Editorial Board Annual
                                                                                Magazine</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 31_Extra Curricular.pdf"
                                                                        target="_blank"><b>Annexure 31 - Extra
                                                                                Curricular</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 32_Sports Committee Composition.pdf"
                                                                        target="_blank"><b>Annexure 32 - Sports Committee
                                                                                Composition</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 33_Hostel Committee.pdf"
                                                                        target="_blank"><b>Annexure 33 - Hostel
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 34_Alumni Relations Cell.pdf"
                                                                        target="_blank"><b>Annexure 34 - Alumni Relations
                                                                                Cell</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 35_ IIIC Internship Committee.pdf"
                                                                        target="_blank"><b>Annexure 35 - IIIC Internship
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 36_Canteen Committee.pdf"
                                                                        target="_blank"><b>Annexure 36 - Canteen
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 37_SC-ST Cell.pdf"
                                                                        target="_blank"><b>Annexure 37 - SC-ST Cell</a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 38_MINORITY CELL COMMITTEE.pdf"
                                                                        target="_blank"><b>Annexure 38 - Minority Cell
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 39_Internal Complaint Committee.pdf"
                                                                        target="_blank"><b>Annexure 39 - Internal Complaint
                                                                                Committee</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 40_Preventionof Sexual Harassment POSHC.pdf"
                                                                        target="_blank"><b>Annexure 40 - Preventionof Sexual
                                                                                Harassment POSHC</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 41_Differently Abled Persons.pdf"
                                                                        target="_blank"><b>Annexure 41 - Differently Abled
                                                                                Persons</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 42_Teaching_Learning_Methodologies_Policy.pdf"
                                                                        target="_blank"><b>Annexure 42 - Teaching Learning
                                                                                Methodologies Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 43_ Examination Policy.pdf"
                                                                        target="_blank"><b>Annexure 43 - Examination
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 44_ Human Resource Policy.pdf"
                                                                        target="_blank"><b>Annexure 44 - Human Resource
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 45_IRO Policy.pdf"
                                                                        target="_blank"><b>Annexure 45 - IRO Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 46_Research Development Policy.pdf"
                                                                        target="_blank"><b>Annexure 46 - Research Development
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 47_MITS-IPR-Policy.pdf"
                                                                        target="_blank"><b>Annexure 47 - MITS-IPR-Policy</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 48_Innovation -Policy.pdf"
                                                                        target="_blank"><b>Annexure 48 - Innovation
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 49_Consultancy Policy.pdf"
                                                                        target="_blank"><b>Annexure 49 - Consultancy
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 50_ IT Security - Policy.pdf"
                                                                        target="_blank"><b>Annexure 50 - IT Security
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 51_ Alumni Policy.pdf"
                                                                        target="_blank"><b>Annexure 51 - Alumni Policy</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 52_ Library Policy.pdf"
                                                                        target="_blank"><b>Annexure 52 - Library Policy</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 53_IQAC Policy.pdf"
                                                                        target="_blank"><b>Annexure 53 - IQAC Policy</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 54_ Sports_SOP_policy.pdf"
                                                                        target="_blank"><b>Annexure 54 - Sports SOP
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 55_Training& Placement Cell - Policy.pdf"
                                                                        target="_blank"><b>Annexure 55 - Training& Placement
                                                                                Cell Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 56_Transport Policy.pdf"
                                                                        target="_blank"><b>Annexure 56 - Transport
                                                                                Policy</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 57 _AICTE First approval.pdf"
                                                                        target="_blank"><b>Annexure 57 - AICTE First
                                                                                approval</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 58_Land Doc.pdf"
                                                                        target="_blank"><b>Annexure 58 - Land Doc</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 59_The existing facilities like classrooms, libraries, labs, dormitories, computer centers, cafeteria, auditorium, seminar halls, playground etc.pdf"
                                                                        target="_blank"><b>Annexure 59 - The existing facilities
                                                                                like classrooms, libraries,
                                                                                labs,
                                                                                dormitories, computer centers, cafeteria,
                                                                                auditorium, seminar halls, playground
                                                                                etc</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 60_The details of the outdoor and indoor play facilities.pdf"
                                                                        target="_blank"><b>Annexure 60 - The details of the
                                                                                outdoor and indoor play
                                                                                facilities</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 61_The Library Details.pdf"
                                                                        target="_blank"><b>Annexure 61 - The Library
                                                                                Details</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 62_Health care Centre Details.pdf"
                                                                        target="_blank"><b>Annexure 62 - Health care Centre
                                                                                Details</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 63_ Monitor displaying footage.pdf"
                                                                        target="_blank"><b>Annexure 63 - Monitor displaying
                                                                                footage</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 64_ Rain water Harvesting.pdf"
                                                                        target="_blank"><b>Annexure 64 - Rain water
                                                                                Harvesting</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 65_ Alternate energy sources.pdf"
                                                                        target="_blank"><b>Annexure 65 - Alternate energy
                                                                                sources</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 66_ Ewaste certificate.pdf"
                                                                        target="_blank"><b>Annexure 66 - Ewaste
                                                                                certificate</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 67_ Department wise current student data.pdf"
                                                                        target="_blank"><b>Annexure 67 - Department wise current
                                                                                student data</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 68_List of Journal papers published (SCI SCIE).pdf"
                                                                        target="_blank"><b>Annexure 68 - List of Journal papers
                                                                                published (SCI SCIE)</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 69_List of Journal papers published (Scopus Indexed).pdf"
                                                                        target="_blank"><b>Annexure 69 - List of Journal papers
                                                                                published (Scopus
                                                                                Indexed)</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 70_List of Journal papers published (UGC Care).pdf"
                                                                        target="_blank"><b>Annexure 70 - List of Journal papers
                                                                                published (UGC Care)</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 71_List of Patents.pdf"
                                                                        target="_blank"><b>Annexure 71 - List of Patents</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 72_List of funded research Projects.pdf"
                                                                        target="_blank"><b>Annexure 72 - List of funded research
                                                                                Projects</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 73_List of students who joined in different NITs, State Universities for Master’s program in the AY 2022-23.pdf"
                                                                        target="_blank"><b>Annexure 73 - List of students who
                                                                                joined in different NITs, State
                                                                                Universities for Master’s program in the AY
                                                                                2022-23</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 74_List of faculty Members in the MITS Institute.pdf"
                                                                        target="_blank"><b>Annexure 74 - List of faculty Members
                                                                                in the MITS Institute</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 75_Conferences.pdf"
                                                                        target="_blank"><b>Annexure 75 - Conferences</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 76_MoU with NIT Trichy, NITTTR Chennai.pdf"
                                                                        target="_blank"><b>Annexure 76 - MoU with NIT Trichy,
                                                                                NITTTR Chennai</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 77_MoA between MITS and Asia University Taiwan.pdf"
                                                                        target="_blank"><b>Annexure 77 - MoA between MITS and
                                                                                Asia University Taiwan</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 78_The MoU and Articulation Agreement between MITS and BRNO University of Technology.pdf"
                                                                        target="_blank"><b>Annexure 78 - The MoU and
                                                                                Articulation Agreement between MITS and
                                                                                BRNO
                                                                                University of Technology</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 79_Various International MoUs signed between MITS and other International Universities.pdf"
                                                                        target="_blank"><b>Annexure 79 - Various International
                                                                                MoUs signed between MITS and
                                                                                other
                                                                                International Universities</b></a></li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 80_Consultancy.pdf"
                                                                        target="_blank"><b>Annexure 80 - Consultancy</b></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/assets/pdf/ugcaffairs/Annexure 81_The list of activities organized by the Entrepreneurship Development Cell.pdf"
                                                                        target="_blank"><b>Annexure 81 - The list of activities
                                                                                organized by the
                                                                                Entrepreneurship
                                                                                Development Cell</b></a></li>





                                                </div>
                                        </div>
                                </div>
                                </p>
                        </div>
                </div>
        </div>



@endsection