@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->

    <div class="container py-5" style="min-height:100vh; background:#f8f9fb;">

        <!-- Page Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:#990000">🎓 Academic Timetables</h2>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-pills justify-content-center mb-4" id="examTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview">UG Academic
                    Timetables</button>
            </li>
            <!-- <li class="nav-item">
                                                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#guidelines">PG Academic Timetables
                                                                </button>
                                                        </li> -->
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
                                <h3 style="color:#555555;">Academic Year 2026-27</h3><br>
                                <ul>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B. Tech I Year I Sem Physics Stream-TT - 2026-27-CEM.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable -
                                            Civil, EEE & MECH
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B. Tech I Year I Sem Physics Stream-TT - 2026-27-ECE-A.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable
                                            - ECE
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B. Tech I Year I Sem Physics Stream-TT - 2026-27-Bioinformatics.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable
                                            - Bioinformatics
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B. Tech I Year I Sem Physics Stream-TT - 2026-27-CSE.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable
                                            - CSE
                                        </a>
                                    </li>

                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/I B Tech I Sem (2026-27) CSE-AI&ML.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable
                                            - CSE (AI and ML)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/I B Tech I Sem (2026-27) CSE-AI&DS.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable
                                            - CSE (AI and DS)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/I B Tech I Sem (2026-27) CSE-AI&R.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable
                                            - CSE (AI and Robotics)
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mits.ac.in/public/uploads/ugc/B. Tech I Year I Sem Physics Stream-TT - 2026-27-CSC.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>B.Tech I Year 2026-27 I Semester (R25) Timetable
                                            - CSE (Cyber Security)
                                        </a>
                                    </li>


                                    <!-- <li>
                                                                                    <a href="#"
                                                                                        target="_blank">
                                                                                        <span class="pdf-num"></span>B.B.A. I Year 2026-27 I Semester (R26) Timetable - Bachelor of Business Administration

                                                                                    </a>
                                                                                </li>

                                                                                <li>
                                                                                    <a href="#"
                                                                                        target="_blank">
                                                                                        <span class="pdf-num"></span>B.C.A. I Year 2026-27 I Semester (R26) Timetable - Bachelor of Computer Applications

                                                                                    </a>
                                                                                </li>   -->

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

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech CSE-R25 MITS DTBU.pdf"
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

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech-VLSI-R25-MITS-DTBU.pdf"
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

                                        <a href="https://mits.ac.in/public/uploads/ugc/MBA-R25 MITS DTBU-6.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> Course Structure & Syllabi (R25) For M.B.A Degree
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MCA-R25 MITS-DTBU.pdf"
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