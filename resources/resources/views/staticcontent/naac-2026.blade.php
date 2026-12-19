@extends('layouts.app')
@section('content')

    <style>
        /* Banner */
        .inner-banner {
            position: relative;
        }

        .inner-banner img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            filter: brightness(60%);
        }

        .inner-banner h1 {
            position: absolute;
            bottom: 30px;
            left: 50px;
            color: #fff;
            font-size: 42px;
            font-weight: 700;
        }

        /* Tabs */
        .submenu ul {
            list-style: none;
            padding: 0;
        }

        .submenu ul li {
            position: relative;
        }

        .submenu ul li a {
            display: block;
            padding: 10px 18px;
            color: #333;
            font-weight: 500;
            border-radius: 6px;
            transition: 0.3s;
        }

        .submenu ul li a:hover,
        .submenu ul li a.active {
            background: #0d6efd;
            color: #fff;
        }

        /* Dropdown */
        .dropdown-submenu {
            display: none;
            position: absolute;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            top: 100%;
            left: 0;
            min-width: 250px;
            z-index: 1000;
        }

        .submenu li:hover>.dropdown-submenu {
            display: block;
        }

        .dropdown-submenu li a {
            padding: 10px;
        }

        /* Card Section */
        .exam-section {
            background: #f8f9fa;
        }

        .exam-section .container {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Heading */
        .heading p,
        .heading {
            font-size: 20px;
            font-weight: 600;
            color: #222;
        }

        /* Image */
        .exam-section img {
            width: 100%;
            border-radius: 10px;
            margin-top: 15px;
        }

        /* Document List */
        .publication-list ul {
            list-style: none;
            padding: 0;
        }

        .publication-list li {
            margin-bottom: 12px;
        }

        .publication-list a {
            display: block;
            padding: 12px 15px;
            background: #f1f5ff;
            border-left: 4px solid #0d6efd;
            border-radius: 6px;
            color: #333;
            transition: 0.3s;
        }

        .publication-list a:hover {
            background: #0d6efd;
            color: #fff;
            transform: translateX(5px);
        }
    </style>

    <!-- Banner -->
    <div class="inner-banner">
        <img src="https://mits.ac.in/public/uploads/naac/inner-banner.jpg" alt="">
        <h1>NAAC Accreditation</h1>
    </div>

    <!-- Navigation -->
    <div class="ex-center py-3">
        <div class="container">
            <div class="submenu border-bottom pb-2">
                <ul class="d-flex flex-wrap gap-2">

                    <li><a class="active" href="#tab-1" data-tab="tab-1">Home</a></li>

                    <li><a href="https://mits.ac.in/newiqac1" target="_blank">IQAC</a></li>

                    <li>
                        <a href="#">Cycle ▾</a>
                        <ul class="dropdown-submenu">
                            <li><a href="https://mits.ac.in/public/uploads/naac/9b55cb6cdd40bf4ca955cdd3a5383031.pdf"
                                    target="_blank">NAAC Certificate</a></li>
                            <li><a href="https://mits.ac.in/public/uploads/naac/Peer Team Report.pdf" target="_blank">Peer
                                    Team Report</a></li>
                            <li><a href="https://mits.ac.in/public/uploads/naac/MITS-Updated-SSR-16.pdf"
                                    target="_blank">SSR</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="#">Reassessment 2020 ▾</a>
                        <ul class="dropdown-submenu">
                            <li><a href="https://mits.ac.in/public/uploads/naac/NAAC Institutional_Grade_Sheet.pdf"
                                    target="_blank">Certificate</a></li>
                            <li><a href="https://mits.ac.in/public/uploads/naac/NAAC Revised Advisory Committee.pdf"
                                    target="_blank">Committee</a></li>
                            <li><a href="https://mits.ac.in/public/uploads/naac/IIQA.pdf" target="_blank">IIQA</a></li>
                            <li><a href="https://mits.ac.in/public/uploads/naac/SSR of MITS.pdf" target="_blank">SSR</a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="#">DVV Metrics ▾</a>
                        <ul class="dropdown-submenu">
                            <li><a href="criterion/1" target="_blank">Criterion 1</a></li>
                            <li><a href="criterion/2" target="_blank">Criterion 2</a></li>
                            <li><a href="criterion/3" target="_blank">Criterion 3</a></li>
                            <li><a href="criterion/4" target="_blank">Criterion 4</a></li>
                            <li><a href="criterion/5" target="_blank">Criterion 5</a></li>
                            <li><a href="criterion/6" target="_blank">Criterion 6</a></li>
                            <li><a href="criterion/7" target="_blank">Criterion 7</a></li>
                        </ul>
                    </li>

                    <li><a href="#tab-2" data-tab="tab-2">Extended Profile</a></li>

                </ul>
            </div>
        </div>
    </div>

    <!-- Tab 1 -->
    <div class="exam-section tabs-content active py-4" id="tab-1">
        <div class="container">
            <div class="heading mb-3">
                Welcome to MITS NAAC Accreditation Portal
            </div>

            <p style="text-align:justify;">
                Madanapalle Institute of Technology & Science (MITS) is committed to excellence in education,
                research, and institutional quality. This page provides access to NAAC accreditation reports,
                SSR, DVV clarifications, and institutional data.
            </p>

            <img src="https://mits.ac.in/public/uploads/naac/College Image Autonomous.JPG">
        </div>
    </div>

    <!-- Tab 2 -->
    <div class="exam-section tabs-content py-4" id="tab-2">
        <div class="container">
            <div class="heading mb-3">Extended Profile DVV Clarifications</div>

            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-1.1.pdf" target="_blank">Programs offered (5
                            years)</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-2.1.pdf" target="_blank">Student strength (5
                            years)</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-3.2.pdf" target="_blank">Faculty details</a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-4.4.pdf" target="_blank">Computers in
                            campus</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/dvv/EP-DVV-4.5.pdf" target="_blank">Expenditure
                            details</a></li>
                </ul>
            </div>
        </div>
    </div>

@endsection