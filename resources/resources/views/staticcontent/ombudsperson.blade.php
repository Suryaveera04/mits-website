@extends('layouts.app1')

@section('content')

    <!-- Import Merriweather font -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: "Calibri", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fdfdfd;
            color: #292929ff;
            margin: 0;
            padding: 0;
        }

        .card {
            background: radial-gradient(circle at top left, #fff0f0, #fff);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 40px 30px;
            max-width: 1100px;
            margin: 40px auto;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transform: translateY(-8px);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chancellor-name {
            font-family: "Merriweather", serif;
            font-weight: 700;
            font-size: 29px;
            background: linear-gradient(45deg, #800000, #b22222);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
            letter-spacing: 0.8px;
        }

        .full-separator {
            width: 100%;
            height: 3px;
            background-color: #800000;
            margin-bottom: 40px;
        }

        .chancellor-flex-row {
            display: flex;
            gap: 36px;
            align-items: stretch;
            margin-bottom: 30px;
        }

        .chancellor-photo {
            flex: 0 0 230px;
            display: flex;
            align-items: flex-start;
        }

        .chancellor-photo img {
            width: 100%;
            max-width: 230px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
            display: block;
            margin-bottom: 0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .chancellor-photo img:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(128, 0, 0, 0.6);
        }

        .chancellor-message {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .chancellor-message h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 0;
            color: #800000;
        }

        .chancellor-message p {
            font-size: 17px;
            margin-bottom: 14px;
            text-align: justify;
        }

        .chancellor-message em {
            display: block;
            color: #444;
            font-style: italic;
            margin-top: 20px;
            font-size: 1.05rem;
            /* Increase size, adjust as needed */
            font-weight: 600;
            /* Optional: make it a bit bolder */
        }

        .profile-section {
            width: 100%;
            background: transparent;
            padding-top: 10px;
            margin-top: 0;
            border-top: 1.5px solid #b22222;
        }

        .profile-section h4 {
            margin-top: 0;
            color: #900000;
        }

        .profile-section p {
            font-size: 17px;
            text-align: justify;
            margin-bottom: 20px;
        }

        @media (max-width: 900px) {
            .chancellor-flex-row {
                gap: 16px;
            }

            .chancellor-photo {
                max-width: 150px;
            }
        }

        @media (max-width: 768px) {
            .chancellor-flex-row {
                flex-direction: column;
                align-items: center;
                margin-bottom: 32px;
            }

            .chancellor-photo,
            .chancellor-message {
                max-width: 100%;
                flex: none;
                width: 100%;
                text-align: center;
            }

            .chancellor-photo img {
                max-width: 70%;
                margin: 0 auto 26px;
            }

            .chancellor-message p,
            .profile-section p {
                text-align: center;
            }
        }

        .attractive-tagline {
            color: #007BFF !important;
            /* Bootstrap blue */
            font-style: italic;
            font-family: 'Merriweather', serif;
            font-size: 20px;
            margin-top: 12px;
            opacity: 1;
            /* Ensure visible */
            visibility: visible;
        }
    </style>

    <div class="card">
        <div
            style="display: flex; justify-content: space-between; align-items: flex-start; font-family: 'Merriweather', serif; font-weight: 700; font-size: 24px; background: linear-gradient(45deg, #800000, #b22222); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: 0.0px; margin-bottom: 0;">
            <div>Prof. Konanki Dasaratha Ramaiah
                <div
                    style="font-weight: 400; font-size: 12px; color: #800000; text-align: right; line-height: 1.0; margin-bottom: 0;">
                    Ph.D.
                </div>
            </div>
        </div>

        <div
            style="margin-top: 4px; margin-bottom: 15px; font-family: 'Merriweather', serif; font-weight: 300; font-size: 18px; 
                                                                                                                                            background: linear-gradient(45deg, #800000, #b22222); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: 0.0px;">
            Ombudsperson
            <!-- <div class="attractive-tagline" style="color: #057cfcff !important;">
                                                                                                                                                                                                                            "Attracting global talent to local village"
                                                                                                                                                                                                                        </div> -->
            <!-- <div style="
                                                                                                                                                                                                          color: darkblue !important;
                                                                                                                                                                                                          -webkit-text-fill-color: initial !important;
                                                                                                                                                                                                          background: none !important;
                                                                                                                                                                                                          font-style: italic;
                                                                                                                                                                                                          font-family: 'Merriweather', serif;
                                                                                                                                                                                                          font-size: 20px;
                                                                                                                                                                                                          margin-top: 12px;
                                                                                                                                                                                                        ">
                                                                                                                                                    "Attracting global talent to local village"
                                                                                                                                                </div> -->
        </div>
        <div class="full-separator"></div>

        <!-- FIRST SECTION: photo/message -->
        <div class="chancellor-flex-row">
            <div class="chancellor-photo">
                <img src="https://mits.ac.in/images/ram.jpg" alt="Ombudsperson of MITS University" />
            </div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">

                <div class="chancellor-message" style="display: flex; flex-wrap: wrap; gap: 20px;">

                    <div style="flex: 1 1 60%;">
                        <!-- <h3>Ombudsperson’s Message:</h3> -->
                        <p style="font-family: Calibri; color: #2f2b2b;">Prof. K. Dasaratha Ramaiah is a distinguished
                            academician and scholar in the field of Economics, with
                            over three decades of experience in teaching, research, and administration. He obtained his
                            B.A.,
                            M.A., and Ph.D. in Economics from Sri Krishnadevaraya University, Ananthapuramu. His doctoral
                            research focused on “Finances of Gram Panchayats in Andhra Pradesh.” His areas of specialization
                            include Public Economics, Local Finance, Agricultural Economics, and Welfare Economics.<br><br>
                            Prof. Ramaiah served at Sri Krishnadevaraya University in several key academic and
                            administrative
                            capacities. He held the positions of Registrar, Director, Directorate of Admissions, Head and
                            Chairman, Board of Studies, Department of Economics & Applied Economics, and Coordinator,
                            University
                            Examinations. He also served as a Project Officer, Sarva Shiksha Abhiyan (SSA), Ananthapuramu
                            District, contributing to community-based educational development.<br><br>
                            Prof. Ramaiah has published 66 research papers in reputed national and international journals.
                            He has
                            authored four books, and edited three books in the field of Economics. He has also presented 43
                            research papers in various academic seminars and conferences, and organized several
                            national-level
                            seminars focusing on rural development, sustainable agriculture, and women empowerment. As a
                            committed research supervisor, he has guided 24 Ph.D. and 11 M.Phil. scholars in the disciplines
                            of
                            Public Economics, Local Finance, and Agricultural Economics. His mentorship has produced several
                            distinguished researchers contributing to academia and policy development.<br><br>
                            Prof. Ramaiah has successfully completed three major research projects funded by the UGC and
                            ICSSR on
                            socio-economic themes: “Financial Resources of Panchayati Raj Institutions,” “Tribal Development
                            through Sericulture,” and “Watershed Development and Sustainable Livelihoods.”<br><br>
                            Throughout his career, he has demonstrated exemplary leadership in both academic governance and
                            social service. He actively participated in various government outreach programs such as Janma
                            Bhoomi, Vanam–Manam, Clean and Green, and Shrama Danam, reflecting his commitment to community
                            welfare and sustainable development.<br><br>
                            In recognition of his outstanding contribution to higher education, Prof. Ramaiah received the
                            State
                            Best Teacher Award (2018) from the Hon’ble Chief Minister of Andhra Pradesh, Sri N. Chandrababu
                            Naidu. He continues to uphold academic integrity and institutional ethics in his current role as
                            the
                            Ombudsperson of MITS (Deemed-to-be University).



                        </p>

                        <div class="publication-list">
                            <ul>
                                <li style="text-align:justify">
                                    <a href="https://mits.ac.in/assets/pdf/admin/Ombudsperson Appointment.pdf"
                                        target="_blank">
                                        <span class="ac-title">Ombudsperson Appointment Order -</span>
                                        <span class="ac-link">Click to View </span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div style="flex: 1 1 30%; display: flex; align-items: flex-start; justify-content: flex-end;">
                            <em
                                style="font-style: italic; color: #990000; font-weight: 600; font-size: 1.1rem; text-align: right;">
                                Prof. Konanki Dasaratha Ramaiah<br> Ombudsperson<br>
                            </em>
                        </div>
                    </div>



                </div>

            </div>
        </div>

        <!-- SECOND SECTION: Full profile -->
        <!-- <div class="profile-section">
                                                                                                                                                    <br>
                                                                                                                                                    <h4>Brief Profile</h4><br>
                                                                                                                                                    <p style="font-family: Calibri; color: #2f2b2b;">Dr. Nadella Vijaya Bhaskar Choudary is a distinguished
                                                                                                                                                        academician, visionary
                                                                                                                                                        entrepreneur, and
                                                                                                                                                        philanthropist deeply committed to the cause of quality education. Hailing from Madanapalle, he has
                                                                                                                                                        dedicated his life to the advancement of knowledge and upliftment of the society. Guided with a resolute
                                                                                                                                                        vision, he aspired to establish a globally acclaimed research and academic institution that contributes
                                                                                                                                                        significantly to the growth of the nation.
                                                                                                                                                    </p>
                                                                                                                                                    <p style="font-family: Calibri; color: #2f2b2b;">He was awarded doctoral degree from Jawaharlal Nehru
                                                                                                                                                        Technological University,
                                                                                                                                                        Anantapur for his seminal work
                                                                                                                                                        on Change Management Practices in the IT Industry. His in-depth analysis of organizational transformation
                                                                                                                                                        and leadership dynamics played a crucial role in shaping his vision. Dr. Choudary’s mission to enhance the
                                                                                                                                                        quality of human life through education, innovation, and continuous learning stands as a true reflection of
                                                                                                                                                        his ideals. This empowers the fraternity of Madanapalle Institute of Technology & Science (MITS) adapt to
                                                                                                                                                        the rapidly evolving global landscape.
                                                                                                                                                    </p>
                                                                                                                                                    <p style="font-family: Calibri; color: #2f2b2b;">Originating from a modest agricultural family, Dr. Choudary
                                                                                                                                                        firmly believes that
                                                                                                                                                        while agriculture is the
                                                                                                                                                        foundation of human existence, technology plays a crucial role in enhancing its productivity and
                                                                                                                                                        sustainability. Dr. Choudary’s noble vision to deliver quality technical and management education began with
                                                                                                                                                        the establishment of MITS in 1998 with an intake of 180 students. In recognition of this perseverance,
                                                                                                                                                        vision, and dedication to educational excellence the UGC conferred MITS with the prestigious Deemed to be
                                                                                                                                                        University in 2025. Dr. Choudary has published numerous research papers in various reputed national and
                                                                                                                                                        international journals and conferences. In pursuit of academic excellence, he has travelled extensively
                                                                                                                                                        across Asia Europe the USA and Africa gaining invaluable insights into diverse educational systems and
                                                                                                                                                        emerging global trends.
                                                                                                                                                    </p>
                                                                                                                                                    <p style="font-family: Calibri; color: #2f2b2b;">Dr. Choudary’s international exposure and intellectual
                                                                                                                                                        curiosity have enriched
                                                                                                                                                        his understanding of emerging
                                                                                                                                                        technologies and academic innovation. Thousands of MITS alumni are now excelling in their respective fields
                                                                                                                                                        worldwide, reflecting the institution’s academic strength and impact. Under his visionary leadership, MITS
                                                                                                                                                        students successfully completed the University Innovation Fellowship program. Stanford University has
                                                                                                                                                        recognized MITS as one of the most happening campuses. It stands as a testament to the vibrant culture of
                                                                                                                                                        innovation and academic excellence that defines MITS.
                                                                                                                                                    </p>
                                                                                                                                                    <p style="font-family: Calibri; color: #2f2b2b;">Beyond his commitment to quality technical education, Dr.
                                                                                                                                                        Choudary actively
                                                                                                                                                        engages in a wide range of social
                                                                                                                                                        initiatives, including free medical camps, community outreach programs, blood donation drives. As a
                                                                                                                                                        pioneering educational entrepreneur, he has emerged as a true change-maker in the field of technical
                                                                                                                                                        education, redefining academic standards through innovation, accessibility, and community engagement.
                                                                                                                                                    </p>
                                                                                                                                                    <p style="font-family: Calibri; color: #2f2b2b;">In recognition of his exemplary contributions to education and
                                                                                                                                                        society, Dr. Choudary was honored with the
                                                                                                                                                        prestigious Paul Harris Award by Rotary International in 2008. He was also conferred the Excellence in
                                                                                                                                                        Education Sector Award by Ravindra Bharathi, Hyderabad. His dedication continues to inspire countless
                                                                                                                                                        students and educators worldwide.
                                                                                                                                                    </p>
                                                                                                                                                </div> -->
    </div>

@endsection