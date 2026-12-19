@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="container py-5" style="min-height:100vh; background:#f8f9fb;">

        <!-- Page Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:#990000">🎓 Academic Regulations</h2>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-pills justify-content-center mb-4" id="examTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview">UG Academic
                    Regulations</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#guidelines">PG Academic Regulations</button>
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

                                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech_R25_AR_MITS_DTBU-3-1.pdf"
                                            target="_blank">
                                            <span class="pdf-num">1.</span> Academic Regulations (R25) For B.Tech.

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/BBA R26_AR_17.10.2026.pdf"
                                            target="_blank">
                                            <span class="pdf-num">2.</span> Academic Regulations (R26) For B.B.A.

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/BCA R26_AR_22.10.2026.pdf"
                                            target="_blank">
                                            <span class="pdf-num">3.</span> Academic Regulations (R26) For B.C.A.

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

                                        <a href="https://mits.ac.in/public/uploads/ugc/MBA_R25_AR_MITS_DTBU_.pdf"
                                            target="_blank">
                                            <span class="pdf-num">1.</span> Academic Regulations R25 For M.B.A.

                                        </a>

                                    </li>

                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MCA_R25_AR_MITS_DTBU_.pdf"
                                            target="_blank">
                                            <span class="pdf-num">2.</span> Academic Regulations R25 For M.C.A.

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech_R25_AR_MITS_DTBU_.pdf"
                                            target="_blank">
                                            <span class="pdf-num">3.</span> Academic Regulations R25 For M.Tech.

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