@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="container py-5" style="min-height:100vh; background:#f8f9fb;">

        <!-- Page Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:#990000">🎓 Academic Calendars</h2>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-pills justify-content-center mb-4" id="examTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview">UG Academic
                    Calendars</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#guidelines">PG Academic Calendars</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#attempt">Ph.D. Academic Calendar</button>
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

                                        <a href="https://mits.ac.in/public/uploads/ugc/B. Tech-1st Year 2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> 5. Academic Calendar 2026-27 For B.Tech I Year I
                                            &
                                            II
                                            Semesters
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/BBA-1ST Year 2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> 4. Academic Calendar 2026-27 For BBA I Year I
                                            &
                                            II
                                            Semesters
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/BCA-1ST Year 2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> 3. Academic Calendar 2026-27 For BCA I Year I
                                            &
                                            II
                                            Semesters
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/Academic Calendar 2026-27 For B.Tech II Year I & II Semesters.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> 2. Academic Calendar 2026-27 For B.Tech II Year I
                                            &
                                            II
                                            Semesters
                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MITS DTBU - 2025-26- BTech Academic Calender.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span> 1. Academic Calendar 2025-26 For B.Tech I Year I &
                                            II
                                            Semesters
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

                                        <a href="https://mits.ac.in/public/uploads/ugc/Academic Calendar 2026-27 M. Tech I Year I & II Semesters.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>9. Academic Calendar 2026-27 For M.Tech. I Year I &
                                            II
                                            Semesters

                                        </a>

                                    </li>

                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MITS DTBU_I Year I & II Semester_M.B.A_Academic Calendar_2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>8. Academic Calendar 2026-27 For M.B.A. I Year I &
                                            II
                                            Semesters

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MITS DTBU_I Year I & II Semester_M.C.A_Academic Calendar_2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>7. Academic Calendar 2026-27 For M.C.A. I Year I &
                                            II
                                            Semesters

                                        </a>

                                    </li>

                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MBA-2nd Year 2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>6. Academic Calendar 2026-27 For M.B.A. II Year I &
                                            II
                                            Semesters

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MCA-2nd Year 2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>5. Academic Calendar 2026-27 For M.C.A. II Year I &
                                            II
                                            Semesters

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/M. Tech-2nd Year 2026-27.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>4. Academic Calendar 2026-27 For M.Tech. II Year I
                                            &
                                            II
                                            Semesters

                                        </a>

                                    </li>

                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MITS DTBU - 2025-26- MBA Academic Calender.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>3. Academic Calendar 2025-26 For M.B.A. I Year I &
                                            II
                                            Semesters

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MITS DTBU - 2025-26- MCA Academic Calender.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>2. Academic Calendar 2025-26 For M.C.A. I Year I &
                                            II
                                            Semesters

                                        </a>

                                    </li>
                                    <li>

                                        <a href="https://mits.ac.in/public/uploads/ugc/MITS DTBU - 2025-26- MTech Academic Calender.pdf"
                                            target="_blank">
                                            <span class="pdf-num"></span>1. Academic Calendar 2025-26 For M.Tech I Year I &
                                            II
                                            Semesters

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
                    <h4 class="fw-bold text-success"></h4>



                    <div class="container">

                        <div class="publication-list mb-4">

                            <ul>
                                <li>

                                    <a href="https://mits.ac.in/assets/pdf/syllabus/MITS%20DTBU_Ph.D_July%202026%20Session_I%20&%20II%20Semester_Academic%20Calender.pdf"
                                        target="_blank">
                                        <span class="pdf-num">1.</span> Ph.D Academic Calendar July Session - 2026-27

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