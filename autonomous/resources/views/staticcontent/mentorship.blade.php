@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="container py-5" style="min-height:100vh; background:#f8f9fb;">

        <!-- Page Title -->
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color:#990000">🎓 Mentoring</h2>
        </div>

        <!-- Tabs Navigation -->
        <ul class="nav nav-pills justify-content-center mb-4" id="examTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active custom-nav-link" data-bs-toggle="pill" data-bs-target="#overview"
                    type="button" role="tab" aria-controls="overview" aria-selected="true">1st Year
                    Physics Stream</button>
            </li>
            <li class="nav-item">
                <button class="nav-link custom-nav-link" data-bs-toggle="pill" data-bs-target="#guidelines" type="button"
                    role="tab" aria-controls="guidelines" aria-selected="false">1st Year
                    Chemistry Stream</button>
            </li>
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content">

            <!-- Overview Tab -->
            <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                <div class="d-flex gap-4 flex-wrap">
                    <!-- Left main content with sub-tabs -->
                    <div class="flex-grow-1 min-w-0">
                        <!-- Sub tabs navigation -->
                        <ul class="nav nav-pills mb-3" id="mentorActivityTab1" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active custom-nav-link" id="activity1-tab" data-bs-toggle="pill"
                                    data-bs-target="#activity1" type="button" role="tab" aria-controls="activity1"
                                    aria-selected="true">Mentor-Mentee List</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link custom-nav-link" id="activity2-tab" data-bs-toggle="pill"
                                    data-bs-target="#activity2" type="button" role="tab" aria-controls="activity2"
                                    aria-selected="false">Mentoring Activity</button>
                            </li>
                        </ul>
                        <!-- Sub tabs content -->
                        <div class="tab-content shadow-sm border-0 rounded-4 p-4">
                            <div class="tab-pane fade show active" id="activity1" role="tabpanel"
                                aria-labelledby="activity1-tab">
                                <div class="publication-list mb-4">
                                    <ul>
                                        <li>
                                            <a href="#" target="_blank" class="custom-link">
                                                B.Tech I Year Mentor-Mentee List Physics Stream
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="activity2" role="tabpanel" aria-labelledby="activity2-tab">
                                <p>Details will be updated soon.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right contact details sidebar -->
                    <aside class="contact-sidebar p-4 shadow-sm border-0 rounded-4 bg-light custom-contact"
                        style="min-width: 280px; max-width: 300px;">
                        <h5 class="fw-bold custom-contact-title">Contact Details</h5>
                        <p><strong>Dr. M. Chandra Sekhar<br>Assoc. Professor <br> HOD - Physics
                        </p>
                        <p><b>Email: <a href="mailto:physicshod@mits.ac.in"
                                    class="custom-link">physicshod@mits.ac.in</a></b></p>
                        <p><b>Phone: 08571-280255; 280706</b></p>


                      <p><b>Madanapalle Institute of Technology & Science<br>
                                                            Deemed to be University <br>Madanapalle-Kadiri Road <br> 
                                                            kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</b></p>
                    </aside>
                </div>
            </div>

            <!-- Guidelines Tab -->
            <div class="tab-pane fade" id="guidelines" role="tabpanel" aria-labelledby="guidelines-tab">
                <div class="d-flex gap-4 flex-wrap">
                    <!-- Left main content with sub-tabs -->
                    <div class="flex-grow-1 min-w-0">
                        <!-- Sub tabs navigation -->
                        <ul class="nav nav-pills mb-3" id="mentorActivityTab2" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active custom-nav-link" id="activity3-tab" data-bs-toggle="pill"
                                    data-bs-target="#activity3" type="button" role="tab" aria-controls="activity3"
                                    aria-selected="true">Mentor-Mentee List</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link custom-nav-link" id="activity4-tab" data-bs-toggle="pill"
                                    data-bs-target="#activity4" type="button" role="tab" aria-controls="activity4"
                                    aria-selected="false">Mentoring Activity</button>
                            </li>
                        </ul>
                        <!-- Sub tabs content -->
                        <div class="tab-content shadow-sm border-0 rounded-4 p-4">
                            <div class="tab-pane fade show active" id="activity3" role="tabpanel"
                                aria-labelledby="activity3-tab">
                                <div class="publication-list mb-4">
                                    <ul>
                                        <li>
                                            <a href="https://mits.ac.in/assets/pdf/bsh/Mentoring Chemistry-2025.pdf"
                                                target="_blank" class="custom-link">
                                                B.Tech I Year Mentor-Mentee List Chemistry Stream
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="activity4" role="tabpanel" aria-labelledby="activity4-tab">
                                <h3>Mentoring Activity Timeline</h3>
                                <h3><img src="https://mits.ac.in/assets/images/mentoring-chem-timeline.png"
                                        style="float:left" /></h3>
                            </div>
                        </div>
                    </div>

                    <!-- Right contact details sidebar -->
                    <aside class="contact-sidebar p-4 shadow-sm border-0 rounded-4 bg-light custom-contact"
                        style="min-width: 280px; max-width: 300px;">
                        <h5 class="fw-bold custom-contact-title">Contact Details</h5>
                        <p><strong>Dr. Renjith Bhaskaran<br>Asst. Professor <br> HOD - Chemistry
                        </p>
                        <p><b>Email: <a href="mailto:chemistryhod@mits.ac.in"
                                    class="custom-link">chemistryhod@mits.ac.in</a></b></p>
                        <p><b>Phone: 08571-280255; 280706</b></p>

                        <p><b>Madanapalle Institute of Technology & Science<br>
                                                            Deemed to be University <br>Madanapalle-Kadiri Road <br> 
                                                            kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</b></p>
                        </p>
                    </aside>
                </div>
            </div>

        </div>
    </div>

    <style>
        .custom-nav-link {
            border-radius: 30px;
            margin: 0 8px;
            font-weight: 600;
            color: #990000;
            background: #fce7e7;
            transition: all 0.3s ease;
        }

        .custom-nav-link.active {
            background: #990000;
            color: #fff;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(153, 0, 0, 0.4);
        }

        .custom-link {
            color: #990000;
            text-decoration: none;
            transition: color 0.25s ease;
        }

        .custom-link:hover {
            color: #6b0000;
            text-decoration: underline;
        }

        .custom-pdf-num {
            font-weight: 700;
            color: #990000;
            margin-right: 6px;
        }

        .custom-contact {
            background: #fef1f1;
            border: 2px solid #990000cc;
        }

        .custom-contact-title {
            color: #990000;
            border-bottom: 2px solid #990000;
            padding-bottom: 6px;
            margin-bottom: 20px;
        }

        .custom-btn {
            border-color: #990000;
            color: #990000;
        }

        .custom-btn:hover {
            background-color: #990000;
            color: #fff;
            border-color: #660000;
            box-shadow: 0 0 11px #990000cc;
        }

        @media (max-width: 768px) {
            .d-flex {
                flex-direction: column !important;
            }

            .contact-sidebar {
                max-width: 100% !important;
                min-width: auto !important;
                margin-top: 20px;
            }
        }
    </style>
    <!-- <style>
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
                            </style> -->

@endsection