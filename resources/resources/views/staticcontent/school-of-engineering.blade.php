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
        <h2>School of Engineering</h2>

        <div class="programmes-list">

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-building-columns"></i></div>
                <div class="programme-info">
                    <h3>Civil Engineering</h3>
                    <p>Learn the fundamentals of civil structures, construction, and sustainable development.</p>
                    <a href="https://mits.ac.in/department/6">View Details →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-bolt"></i></div>
                <div class="programme-info">
                    <h3>Electrical and Electronics Engineering </h3>
                    <p>Power systems, electronics, and smart grids with real-world industry applications.</p>
                    <a href="https://mits.ac.in/electrical-electronics-engineering">View Details →</a>
                </div>
            </div>
            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-cogs"></i></div>
                <div class="programme-info">
                    <h3>Mechanical Engineering</h3>
                    <p>Design, manufacturing, and thermal engineering to build future innovations.</p>
                    <a href="https://mits.ac.in/department/8">View Details →</a>
                </div>
            </div>
            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-broadcast-tower"></i></div>
                <div class="programme-info">
                    <h3>Electronics & Communication Engineering</h3>
                    <p>Learn communication systems, embedded electronics, and VLSI technology.</p>
                    <a href="https://mits.ac.in/electronics-communication-engineering">View Details →</a>
                </div>
            </div>


            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-dna"></i></div>
                <div class="programme-info">
                    <h3>Bioinformatics</h3>
                    <p>Explore computational tools and biological data to solve problems in genomics, drug discovery, and
                        personalized medicine.</p>
                    <a href="#">View Details →</a>
                </div>
            </div>


            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-broadcast-tower"></i></div>
                <div class="programme-info">
                    <h3>M.Tech - Electronics & Communication Engineering (VLSI Design and Embedded Systems)</h3>
                    <p>Learn communication systems, embedded electronics, and VLSI technology.</p>
                    <a href="https://mits.ac.in/electronics-communication-engineering">View Details →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-building"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Civil Engineering (Construction Engineering and Management) </h3>
                    <p>Advanced learning in construction engineering and management for efficient planning, execution, and
                        control of infrastructure projects.</p>
                    <a href="https://mits.ac.in/department/6">View Details →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-robot"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Mechanical Engineering (Automation and Robotics) </h3>
                    <p>Advanced study of automation systems and robotics technologies for intelligent industrial
                        applications.</p>
                    <a href="https://mits.ac.in/department/8">View Details →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-car"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Electrical and Electronics Engineering (Electric Vehicle Technology) </h3>
                    <p>Advanced Industry-oriented training in electric vehicle design, battery management systems, and
                        electric drive
                        technologies.</p>
                    <a href="https://mits.ac.in/electrical-electronics-engineering">View Details →</a>
                </div>
            </div>



        </div>
    </div>

@endsection