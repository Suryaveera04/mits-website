@extends('layouts.app1')

@section('content')
    <!-- Inner Banner -->
    <div class="inner-banner">
        <img src="https://mits.ac.in/public/uploads/ugc/inner-banner.jpg" alt="MITS Banner">
        <h1>Deans</h1>
    </div>

    <!-- Introduction / Title & Subtitle -->
    <section class="section-intro text-center py-4">
        <div class="container">
            <!-- <h4 class="section-title">Meet the Deans of MITS who lead with excellence, vision, and dedication across
                                                                                        various academic and administrative domains.</h4> -->
            <!-- <p class="section-subtitle">Meet the Deans of MITS who lead with excellence, vision, and dedication across
                                                                                                            various academic and administrative domains.</p> -->
        </div>
    </section>

    <!-- Deans List -->
    <section class="section-deans pb-5">
        <div class="container">
            <ul class="deans-list flex-row-wrap">

                {{-- Dean 1 --}}
                <!-- <li class="dean-item">
                                <div class="dean-image">
                                    <img src="https://mits.ac.in/public/uploads/faculty/basu(1).jpg" alt="Dr. Sremmant Basu">
                                </div>
                                <div class="dean-details">
                                    <h3>Dr. Sremmant Basu</h3>
                                    <p>Professor &amp; Dean <br> Administration, IR &amp; UGC Affairs</p>
                                    <p>Ph.D. (IIT, Kharagpur)</p>
                                    <a href="https://mits.ac.in/facultyprofile/269" target="_blank" class="btn-profile">View Profile</a>
                                </div>
                            </li> -->

                {{-- Dean 2 --}}
                <!-- <li class="dean-item">
                                <div class="dean-image">
                                    <img src="https://mits.ac.in/public/uploads/faculty/rama.jpg" alt="Dr. Rama S Komaragiri">
                                </div>
                                <div class="dean-details">
                                    <h3>Dr. Rama S Komaragiri</h3>
                                    <p>Professor &amp; Dean <br> Academics</p>
                                    <p>Ph.D. (Technical University of Darmstadt, Germany)</p>
                                    <a href="https://mits.ac.in/facultyprofile/735" target="_blank" class="btn-profile">View Profile</a>
                                </div>
                            </li> -->

                {{-- Dean 3 --}}
                <li class="dean-item">
                    <div class="dean-image">
                        <img src="https://mits.ac.in/public/uploads/faculty/Deepankar%20Roy.JPG" alt="Dr. Dipankar Roy">
                    </div>
                    <div class="dean-details">
                        <h3>Dr. Dipankar Roy</h3>
                        <p>Professor &amp; Dean <br> School of Engineering</p>
                        <p>Ph.D. (University of Pisa, Italy)</p>
                        <a href="https://mits.ac.in/facultyprofile/1" target="_blank" class="btn-profile">View Profile</a>
                    </div>
                </li>

                {{-- Dean 4 --}}
                <li class="dean-item">
                    <div class="dean-image">
                        <img src="https://mits.ac.in/public/uploads/faculty/Dr.%20Chandraprakash%20Guptha.JPG"
                            alt="Dr. Chandra Prakash Gupta">
                    </div>
                    <div class="dean-details">
                        <h3>Dr. Chandra Prakash Gupta</h3>
                        <p>Professor &amp; Dean <br> School of Computing</p>
                        <p>Ph.D. (University of Kota)</p>
                        <a href="https://mits.ac.in/facultyprofile/730" target="_blank" class="btn-profile">View Profile</a>
                    </div>
                </li>

                {{-- Dean 5 --}}
                <li class="dean-item">
                    <div class="dean-image">
                        <img src="https://mits.ac.in/public/uploads/faculty/Bhanu%20Sree%20Reddy.JPG"
                            alt="Dr. Bhanu Sree Reddy">
                    </div>
                    <div class="dean-details">
                        <h3>Dr. Bhanu Sree Reddy</h3>
                        <p>Professor &amp; Dean <br> School of Management</p>
                        <p>Ph.D. (Sri Venkateswara University)</p>
                        <a href="https://mits.ac.in/facultyprofile/701" target="_blank" class="btn-profile">View Profile</a>
                    </div>
                </li>

                {{-- Dean 6 --}}
                <!-- <li class="dean-item">
                                        <div class="dean-image">
                                            <img src="https://mits.ac.in/public/uploads/faculty/brem.jpg" alt="Dr. Bremananth Ramachandran">
                                        </div>
                                        <div class="dean-details">
                                            <h3>Dr. Bremananth Ramachandran</h3>
                                            <p>Professor &amp; Dean <br> Training & Skill Development </p>
                                            <p>Ph.D. (Anna University)</p>
                                            <a href="https://mits.ac.in/facultyprofile/740" target="_blank" class="btn-profile">View Profile</a>
                                        </div>
                                    </li> -->

                {{-- Dean 7 --}}
                <!-- <li class="dean-item">
                                    <div class="dean-image">
                                        <img src="https://mits.ac.in/public/uploads/faculty/4ef6caba3428935531fab2cad4eb9d73.jpg"
                                            alt="Dr. Ravindranath C Cherukuri">
                                    </div>
                                    <div class="dean-details">
                                        <h3>Dr. Ravindranath C Cherukuri</h3>
                                        <p>Professor &amp; Dean <br> Research and Innovation </p>
                                        <p>Ph.D. (University of Texas at San Antonio)</p>
                                        <a href="https://mits.ac.in/facultyprofile/748" target="_blank" class="btn-profile">View Profile</a>
                                    </div>
                                </li> -->

            </ul>
        </div>
    </section>

    <!-- Reach Us / Contact section -->
    <!-- <section class="section-contact bg-light py-5">
                                                                            <div class="container text-center">
                                                                                <h3>Reach Us</h3>
                                                                                <p>Madanapalle Institute of Technology & Science<br>
                                                                                    Deemed to be University<br>
                                                                                    Post Box No: 14, Kadiri Road, Angallu (V), Madanapalle-517325,<br>
                                                                                    Annamayya District, Andhra Pradesh, India</p>
                                                                                <p>Phone: +91-8571-280255 / 280706<br>
                                                                                    Email: <a href="mailto:info@mits.ac.in">info@mits.ac.in</a></p>
                                                                            </div>
                                                                        </section> -->

    <!-- Inline CSS (you can move to your CSS file) -->
    <style>
        .section-intro .section-title {
            font-size: 2rem;
            color: #004aad;
        }

        .section-intro .section-subtitle {
            color: #555;
            margin-top: 10px;
            font-size: 1rem;
        }

        .deans-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .dean-item {
            width: 260px;
            background: white;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .dean-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .dean-image img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .dean-details {
            padding: 15px;
        }

        .dean-details h3 {
            font-size: 1.2rem;
            color: #004aad;
            margin-bottom: 8px;
        }

        .dean-details p {
            margin: 4px 0;
            color: #555;
            font-size: 0.9rem;
        }

        .btn-profile {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 16px;
            background: #004aad;
            color: #fff;
            border-radius: 20px;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background 0.3s;
        }

        .btn-profile:hover {
            background: #002d66;
        }

        .section-contact {
            background: #f7f7f7;
        }

        .section-contact h3 {
            color: #004aad;
            margin-bottom: 15px;
        }

        .section-contact p {
            color: #333;
            line-height: 1.5;
            font-size: 0.95rem;
        }

        @media (max-width: 768px) {
            .deans-list {
                gap: 20px;
            }

            .dean-item {
                width: 100%;
                max-width: 320px;
            }
        }
    </style>

@endsection