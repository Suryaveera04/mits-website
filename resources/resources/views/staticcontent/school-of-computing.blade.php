@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <style>
        /* ===== Section Styling ===== */
        .programmes-offered {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
            font-family: "Segoe UI", sans-serif;
        }

        .programmes-offered h2 {
            text-align: left;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 40px;
            color: #222;
        }

        .programmes-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* ===== Programme Item ===== */
        .programme-item {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .programme-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .programme-icon {
            flex-shrink: 0;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #990000;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            color: #fff;
            font-size: 28px;
        }

        .programme-info {
            flex: 1;
        }

        .programme-info h3 {
            font-size: 20px;
            font-weight: 600;
            margin: 0 0 8px;
            color: #222;
        }

        .programme-info p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }

        .programme-info a {
            margin-top: 10px;
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            color: #990000;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .programme-info a:hover {
            color: #a52a2a;
        }
    </style>

    <div class="programmes-offered">
        <h2>School of Computing</h2>

        <div class="programmes-list">



            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-computer"></i></div>
                <div class="programme-info">
                    <h3>Computer Science & Engineering</h3>
                    <p>Core computer science programme covering computing, algorithms, and system design.</p>
                    <a href="https://mits.ac.in/department/9">View Details →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-database"></i></div>
                <div class="programme-info">
                    <h3>Computer Science and Engineering - Data Science</h3>
                    <p>Focus on big data, analytics, visualization, and AI-driven decision-making.</p>
                    <a href="https://mits.ac.in/department/26">View Details →</a>
                </div>
            </div>

            <!-- <div class="programme-item">
                    <div class="programme-icon"><i class="fa-solid fa-robot"></i></div>
                    <div class="programme-info">
                        <h3>Computer Science and Engineering - AI & Robotics</h3>
                        <p>Focus on artificial intelligence, machine learning, robotics, automation, and intelligent system
                            design.</p>
                        <a href="#">View Details →</a>
                    </div>
                </div> -->

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="programme-info">
                    <h3>Computer Science and Engineering - Cyber Security</h3>
                    <p>Learn ethical hacking, secure systems, cryptography, and digital defense strategies.</p>
                    <a href="https://mits.ac.in/department/27">View Details →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-code"></i></div>
                <div class="programme-info">
                    <h3>Bachelor of Computer Applications</h3>
                    <p>A strong foundation in computer applications and programming skills designed for careers in
                        information technology.</p>
                    <a href="https://mits.ac.in/department/18">View Details →</a>
                </div>
            </div>


            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-server"></i></div>
                <div class="programme-info">
                    <h3>Master of Computer Applications</h3>
                    <p>Advanced computing, programming, and application development for IT careers.</p>
                    <a href="https://mits.ac.in/department/18">View Details →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-computer"></i></div>
                <div class="programme-info">
                    <h3>M.Tech - Computer Science & Engineering</h3>
                    <p>Core computer science programme covering computing, algorithms, and system design.</p>
                    <a href="https://mits.ac.in/department/9">View Details →</a>
                </div>
            </div>



        </div>
    </div>

@endsection