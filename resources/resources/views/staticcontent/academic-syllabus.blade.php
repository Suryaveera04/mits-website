@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->

    <div class="container py-5" style="min-height:100vh; background:#f8f9fb;">

        <!-- Page Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:#990000">🎓 Curriculum & Academic Syllabus</h2>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-pills justify-content-center mb-4" id="examTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview">UG Curriculum & Academic
                    Syllabus</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#guidelines">PG Curriculum & Academic
                    Syllabus</button>
            </li>
            <!-- <li class="nav-item">
                                                                                                                                                                                                                                                                                                                                                                                                                                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#attempt">Circulars</button>
                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                    <li class="nav-item">
                                                                                                                                                                                                                                                                                                                                                                                                                                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#results">Results</button>
                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li> -->
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content">

            <!-- Overview Tab -->
            <div class="tab-pane fade show active" id="overview">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <div class="exam-section tabs-content py-4 active" id="tab-1">

                        <div class="container">

                            <div class="publication-list mb-4">

                                <ul>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CIVIL-R25-MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Civil Engineering
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech EEE - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Electrical and Electronics Engineering
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech MECH - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Mechanical Engineering
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech ECE - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Electronics & Communication Engineering
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CSE - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Computer Science & Engineering
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CSE (AI) - R25 MITS DTTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Computer Science and Engineering (Artificial Intelligence)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CSE (DS) - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Computer Science and Engineering (Data Science)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CSE (Cyber Security) - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Computer Science and Engineering (Cyber Security)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CSE (AI&ML) - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Computer Science and Engineering (Artificial Intelligence and Machine
                                            Learning)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CSE (AI & DS) - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Computer Science and Engineering (Artificial Intelligence and Data Science)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CSE (AI and Robotics) - R25 MITS DTTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Computer Science and Engineering (Artificial Intelligence and Robotics)
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech Bioinformatics - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R25) B.Tech Programme
                                            - Bioinformatics
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/BBA - R26 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R26) Bachelor of
                                            Business Administration Programme - BBA
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/BCA - R26 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>Course Structure & Syllabi (R26) Bachelor of
                                            Computer Applications Programme - BCA
                                        </a>
                                    </li>

                                </ul>

                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Guidelines Tab -->
            <div class="tab-pane fade" id="guidelines">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <div class="exam-section tabs-content py-4 active" id="tab-1">

                        <div class="container">

                            <div class="publication-list mb-4">

                                <ul>


                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech CSE - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.Tech (CSE)
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech CSE(AI and ML) - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.Tech (CSE -
                                            Artificial Intelligence and Machine
                                            Learning)
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech AAR - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.Tech
                                            (Automation and Robotics)
                                        </a>

                                    </li>
                                    <!-- <li>

                                                                                                                                                                                                                                    <a href="https://mits.ac.in/public/uploads/ugc/M.Tech CSE(AI and ML) - R25 MITS DTBU.pdf"
                                                                                                                                                                                                                                        target="_blank">
                                                                                                                                                                                                                                        <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.Tech (CSE -
                                                                                                                                                                                                                                        Automation and Robotics)
                                                                                                                                                                                                                                    </a>

                                                                                                                                                                                                                                </li> -->
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech VLSI - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.Tech (VLSI
                                            Design and Embedded Systems)
                                        </a>

                                    </li>

                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech CEM - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.Tech
                                            (Construction Engineering and Management )
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech EVT - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.Tech
                                            (Electric Vehicle Technology)
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MBA - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.B.A Degree
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MCA - R25 MITS DTBU.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.C.A Degree
                                        </a>

                                    </li>


                                </ul>

                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Attempt Exam Tab -->
            <div class="tab-pane fade" id="attempt">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <h4 class="fw-bold text-success">Notifications</h4>



                    <div class="container">

                        <div class="publication-list mb-4">

                            <ul>
                                <li>

                                    <a href="https://mits.ac.in/public/uploads/ugc/Last Chance Notification for B.Tech I,II,III,IV Year I &amp; II Semesters End Exams September 2025.pdf"
                                        target="_blank">
                                        <span class="pdf-num">394.</span> Date Extension - Last Chance Notification for
                                        B.Tech I,II,III,IV Year I &amp; II Semesters End Exams September 2025

                                    </a>

                                </li>
                            </ul>

                        </div>
                    </div>

                </div>
            </div>


            <!-- Results Tab -->
            <div class="tab-pane fade" id="results">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <h4 class="fw-bold text-danger">Results</h4>
                    <p class="text-muted">Your results will be displayed here after you complete the exam.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Custom CSS -->
    <style>
        .nav-pills .nav-link {
            border-radius: 30px;
            margin: 0 5px;
            font-weight: 500;
            color: #990000;
            background: #f3e8eb;
            transition: all 0.3s ease;
        }

        .nav-pills .nav-link.active {
            background: #990000;
            color: #fff;
            font-weight: 600;
        }

        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
        }
    </style>

@endsection