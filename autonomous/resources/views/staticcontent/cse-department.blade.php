@extends('layouts.app1')
<style>
    /* Enhanced Card Style */
    .styled-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #eee;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        position: relative;
        height: 100%;
    }

    /* Subtle top border accent in brand color */
    .styled-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: #990000;
        border-radius: 6px 6px 0 0;
    }

    /* Hover Effect: Lift & Deeper Shadow */
    .styled-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 30px rgba(153, 0, 0, 0.15);
        border-color: #ffeaea;
    }

    .styled-card .card-body {
        padding: 1.8rem;
    }

    .styled-card h2 {
        color: #990000;
        font-weight: 700;
        font-size: 1.25rem;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 0.5rem;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .styled-card p,
    .styled-card ul {
        color: #444;
        font-size: 0.98rem;
        line-height: 1.6;
    }

    .styled-card ul li {
        margin-bottom: 0.5rem;
    }

    /* Optional: Soft background on hover */
    .styled-card:hover::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0.9), rgba(255, 245, 245, 0.8));
        z-index: 0;
        backdrop-filter: blur(2px);
    }

    .styled-card .card-body {
        position: relative;
        z-index: 1;
    }
</style>

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sticky Navigation -->
            <div class="col-md-3">
                <nav class="sticky-top" style="top: 100px;">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <ul class="nav flex-column" id="nav-menu">
                                <li class="nav-item">
                                    <a href="#about" class="nav-link px-3 py-3" style="color: #990000;">About</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#programmes" class="nav-link px-3 py-3" style="color: #990000;">Programmes</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#faculty" class="nav-link px-3 py-3" style="color: #990000;">Faculty</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#research" class="nav-link px-3 py-3" style="color: #990000;">Research</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#contact" class="nav-link px-3 py-3" style="color: #990000;">Contact</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Content Sections -->
            <div class="col-md-9">
                <section id="about" class="mb-5">
                    <h2 style="color: #990000;">About Us</h2>
                    <p>Welcome to the Department of Computer Science – a hub for academic excellence, pioneering research,
                        and student innovation.</p>
                </section>

                <section id="programmes" class="mb-5">
                    <h2 style="color: #990000;">Programmes</h2>
                    <ul>
                        <li>B.Tech in Computer Science and Engineering</li>
                        <li>M.Tech in Data Science and Artificial Intelligence</li>
                        <li>Ph.D. in Computer Science</li>
                    </ul>
                </section>

                <section id="faculty" class="mb-5">
                    <h2 style="color: #990000;">Faculty</h2>
                    <p><strong>Prof. John Doe</strong> – Head of Department</p>
                    <p><strong>Dr. Jane Smith</strong> – Associate Professor</p>
                    <p><strong>Dr. Alan Kick</strong> – Assistant Professor</p>
                </section>

                <section id="research" class="mb-5">
                    <h2 style="color: #990000;">Research</h2>
                    <p>We push boundaries in AI, cybersecurity, and interdisciplinary innovation. Our research shapes the
                        technology of tomorrow.</p>
                </section>

                <section id="contact" class="mb-5">
                    <h2 style="color: #990000;">Contact</h2>
                    <p><strong>Phone:</strong> +91-1234567890</p>
                    <p><strong>Address:</strong> MITS Campus, Madanapalle</p>
                </section>
            </div>
        </div>
    </div>

    <!-- Smooth Scroll Script -->
    <script>
        document.querySelectorAll('#nav-menu a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>

    <style>
        .nav-link:hover {
            background-color: #990000;
            color: white !important;
            border-radius: 8px;
        }
    </style>
@endsection