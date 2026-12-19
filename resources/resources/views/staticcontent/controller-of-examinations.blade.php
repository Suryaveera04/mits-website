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
            <div>Dr. Sai Kumar. V
                <div
                    style="font-weight: 400; font-size: 12px; color: #800000; text-align: right; line-height: 1.0; margin-bottom: 0;">
                    B.E, M.Tech, Ph.D.
                </div>
            </div>
        </div>

        <div
            style="margin-top: 4px; margin-bottom: 15px; font-family: 'Merriweather', serif; font-weight: 300; font-size: 18px; 
                                                                                                                                background: linear-gradient(45deg, #800000, #b22222); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: 0.0px;">
            Controller of Examinations (I/c)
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
                <img src="https://mits.ac.in/public/uploads/faculty/Sai%20Sir.JPG"
                    alt=" Controller of Examinations of MITS University" />
            </div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">

                <div class="chancellor-message" style="display: flex; flex-wrap: wrap; gap: 20px;">

                    <div style="flex: 1 1 60%;">
                        <!-- <h3> Controller of Examinations’s Message:</h3> -->
                        <p style="font-family: Calibri; color: #2f2b2b;">Dr. Sai Kumar.V is having a professional career
                            with over 18 years of academic and industry
                            experience, of which more than 12 years is in academic administration. He was awarded a Doctor
                            of
                            Philosophy degree from Rayalaseema University, Kurnool, Andhra Pradesh, India. He holds a Master
                            of
                            Technology degree in VLSI Design from Vellore Institute of Technology University, Vellore, Tamil
                            Nadu, and a Bachelor of Engineering degree in Electrical and Electronics Engineering from
                            Periyar
                            University, Salem, Tamil Nadu.<br><br>Dr. Sai Kumar’s areas of expertise include VLSI, Micro and
                            Nano Electronics, IC Fabrication, Image
                            Processing, Neural Networks, and Computer Vision Techniques. Throughout his career, he has made
                            significant contributions to research, having published research papers, filed multiple patents,
                            and
                            participated in various faculty development and management enhancement programs. He has also
                            guided
                            numerous undergraduate and postgraduate students, helping them with their project work and
                            supporting them in publishing their research work.<br><br>In the academic administration
                            contributions, Dr. Sai Kumar has been actively involved in designing
                            curriculum frameworks for various undergraduate and postgraduate programs. He has played a
                            pivotal
                            role in framing academic policies, rules, and regulations for both undergraduate and
                            postgraduate
                            degree programs. During his tenure at MITS, Madanapalle, he served as Assistant Controller of
                            Examinations and Controller of Examinations (I/c) under Autonomous status. In the capacity of
                            the
                            Controller of Examinations(I/c) for the MITS Deemed to be University, Madanapalle, he was
                            instrumental in developing examination policies, bringing several examination reforms and
                            digitalization of various examination procedures.<br><br>He has also been involved in the UGC's
                            initiative for the digitalization of academic credentials, the
                            Academic Bank of Credits (ABC) through the National Academic Depository (NAD) platform. With
                            over 11
                            years of experience in managing the examination process, he has consistently ensured strict
                            compliance with regulatory guidelines while improving examination procedures and safeguarding
                            the
                            integrity and security of examinations.<br><br>He is also the NEP 2020 Cell Coordinator. Through
                            the NEP Cell, various NEP initiatives like multiple
                            entry multiple exit, dual degree programs, Academic Bank of Credits were suggested to be
                            incorporated into the curriculum of various under and post graduate degree programs.
                            Additionally,
                            he is also the NEP SAARTHI (Student Ambassador for Academic Reforms in Transforming Higher
                            Education
                            in India) Coordinator launched by University Grants Commission (UGC) to promote the NEP 2020
                            initiatives. He has coordinated the UGC nominated NEP SAARTHI’s in successfully implementing the
                            monthly activity calendar to promote NEP 2020 Initiatives in the student and faculty
                            fraternity.<br><br>Dr. Sai Kumar is also responsible for providing verification and genuineness
                            services to a variety of
                            stakeholders, including government entities, educational institutions, corporate bodies, and
                            private
                            verification agencies. He can be reached at coeu@mits.ac.in.</p>

                        <div style="flex: 1 1 30%; display: flex; align-items: flex-start; justify-content: flex-end;">
                            <em
                                style="font-style: italic; color: #990000; font-weight: 600; font-size: 1.1rem; text-align: right;">
                                Dr. Sai Kumar. V<br> Controller of Examinations (I/c)<br>coeu@mits.ac.in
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