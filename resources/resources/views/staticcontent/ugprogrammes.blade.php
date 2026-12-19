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
            text-align: center;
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
        <h2 style="text-align: left;">UG Programmes Offered</h2>

        <div class="programmes-list">



            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-computer"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - Computer Science & Engineering</h3>
                    <p>Core computer science programme covering computing, algorithms, and system design.</p>

                </div>
            </div>



            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-brain"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - CSE (Artificial Intelligence and Data Science)</h3>
                    <p>Specialized track in AI and Data Science with focus on machine intelligence, reasoning, and
                        automation.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div class="programme-info">
                    <h3>B.Tech. - CSE (Artificial Intelligence and Machine Learning)</h3>
                    <p>Advanced programme in AI & ML focusing on data-driven intelligence and smart applications.</p>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-robot"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - CSE (Artificial Intelligence and Robotics)</h3>
                    <p>Focus on artificial intelligence, machine learning, robotics, automation, and intelligent system
                        design.</p>

                </div>
            </div>



            <!-- <div class="programme-item">
                                                                                                                                                    <div class="programme-icon"><i class="fa-solid fa-database"></i></div>
                                                                                                                                                    <div class="programme-info">
                                                                                                                                                        <h3>B.Tech - CSE (Data Science)</h3>
                                                                                                                                                        <p>Focus on big data, analytics, visualization, and AI-driven decision-making.</p>

                                                                                                                                                    </div>
                                                                                                                                                </div> -->

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - CSE (Cyber Security)</h3>
                    <p>Learn ethical hacking, secure systems, cryptography, and digital defense strategies.</p>

                </div>
            </div>


            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-broadcast-tower"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - Electronics & Communication Engineering </h3>
                    <p>Learn communication systems, embedded electronics, and VLSI technology.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-bolt"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - Electrical and Electronics Engineering </h3>
                    <p>Power systems, electronics, and smart grids with real-world industry applications.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-cogs"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - Mechanical Engineering</h3>
                    <p>Design, manufacturing, and thermal engineering to build future innovations.</p>

                </div>
            </div>



            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-building-columns"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - Civil Engineering</h3>
                    <p>Learn the fundamentals of civil structures, construction, and sustainable development.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-dna"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - Bioinformatics</h3>
                    <p>Explore computational tools and biological data to solve problems in genomics, drug discovery, and
                        personalized medicine.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-user-tie"></i></div>
                <div class="programme-info">
                    <h3>B.B.A. - Management Studies</h3>
                    <p>Develop strong management and leadership skills with an emphasis on modern business practices and
                        strategies.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-code"></i></div>
                <div class="programme-info">
                    <h3>B.C.A. - Computer Applications</h3>
                    <p>A strong foundation in computer applications and programming skills designed for careers in
                        information technology.</p>

                </div>
            </div>




@endsection