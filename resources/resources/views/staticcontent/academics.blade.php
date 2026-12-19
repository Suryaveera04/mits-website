@extends('layouts.app1')

@section('content')
    <div class="programs-page">

        <!-- Header Section -->
        <div class="container py-5 text-center">
            <h1 class="fw-bold" style="color:#990000;">Programs Offered</h1>
            <p class="text-secondary fs-5">Explore our Undergraduate, Postgraduate, and Research Programmes</p>
            <div style="width:60px; height:3px; background:#990000; margin:10px auto 0; border-radius:2px;"></div>
        </div>

        <!-- Accordion with Card-Style Departments -->
        <div class="container py-4">
            <div class="accordion" id="programsAccordion">

                <!-- Undergraduate Programs -->
                <div class="accordion-item mb-3 rounded">
                    <h2 class="accordion-header" id="headingUG">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseUG" aria-expanded="true" aria-controls="collapseUG">
                            Undergraduate Programs (B.Tech)
                        </button>
                    </h2>
                    <div id="collapseUG" class="accordion-collapse collapse show" aria-labelledby="headingUG"
                        data-bs-parent="#programsAccordion">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Computer Science & Engineering</h6>
                                        <p class="mb-0">Focus on AI, ML, Data Science, Cyber Security, and Networks.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Electronics & Communication Engineering</h6>
                                        <p class="mb-0">Specialized in communication systems, VLSI, and signal processing.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Mechanical Engineering</h6>
                                        <p class="mb-0">Design, manufacturing, and thermal systems expertise.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Civil Engineering</h6>
                                        <p class="mb-0">Structural, environmental, and infrastructure projects.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Postgraduate Programs -->
                <div class="accordion-item mb-3 rounded">
                    <h2 class="accordion-header" id="headingPG">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapsePG" aria-expanded="false" aria-controls="collapsePG">
                            Postgraduate Programs (M.Tech, MBA, MCA)
                        </button>
                    </h2>
                    <div id="collapsePG" class="accordion-collapse collapse" aria-labelledby="headingPG"
                        data-bs-parent="#programsAccordion">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">M.Tech - Computer Science & Engineering</h6>
                                        <p class="mb-0">Advanced research in computing, AI, and software systems.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">M.Tech - Electronics & Communication Engineering
                                        </h6>
                                        <p class="mb-0">Research in VLSI, communication, and embedded systems.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">MBA - Master of Business Administration</h6>
                                        <p class="mb-0">Business management, finance, marketing, and leadership.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">MCA - Master of Computer Applications</h6>
                                        <p class="mb-0">Software development, programming, and IT management.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Research Programs -->
                <div class="accordion-item mb-3 rounded">
                    <h2 class="accordion-header" id="headingResearch">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseResearch" aria-expanded="false" aria-controls="collapseResearch">
                            Research Programs (Ph.D.)
                        </button>
                    </h2>
                    <div id="collapseResearch" class="accordion-collapse collapse" aria-labelledby="headingResearch"
                        data-bs-parent="#programsAccordion">
                        <div class="accordion-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Computer Science</h6>
                                        <p class="mb-0">Research in AI, Data Science, Cyber Security, and software systems.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Electronics & Communication</h6>
                                        <p class="mb-0">Advanced research in communication systems and VLSI.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Mechanical Engineering</h6>
                                        <p class="mb-0">Research in design, robotics, and thermal systems.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card program-card p-3 h-100">
                                        <h6 class="fw-bold text-danger">Civil Engineering</h6>
                                        <p class="mb-0">Structural and environmental research projects.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Custom Styles -->
    <style>
        /* Accordion Buttons */
        .accordion-button {
            background-color: #fff;
            color: #990000;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(153, 0, 0, 0.15);
            /* subtle #990000 shadow */
        }

        .accordion-button:not(.collapsed) {
            background-color: #ffe6e6;
            color: #990000;
            box-shadow: 0 4px 12px rgba(153, 0, 0, 0.2);
            /* stronger #990000 shadow when expanded */
        }

        .accordion-item {
            border: none;
        }

        /* Department Cards */
        .program-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(153, 0, 0, 0.15);
            /* subtle #990000 shadow */
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(153, 0, 0, 0.3);
            /* stronger #990000 shadow on hover */
        }

        /* List markers */
        .accordion-body li::marker {
            color: #990000;
        }

        @media (max-width: 767px) {
            .accordion-body .card {
                text-align: center;
            }
        }
    </style>
@endsection