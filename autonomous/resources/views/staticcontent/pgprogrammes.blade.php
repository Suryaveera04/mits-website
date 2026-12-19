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
        <h2 style="text-align: left;">PG Programmes Offered</h2>

        <div class="programmes-list">

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-laptop-code"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Computer Science & Engineering</h3>
                    <p>Advanced postgraduate education with a strong research focus in modern computer science technologies.
                    </p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-brain"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Computer Science & Engineering (AI and ML)</h3>
                    <p>Advanced Postgraduate specialization and research in cutting-edge artificial intelligence and machine
                        learning
                        technologies.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-microchip"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. -  Electronics & Communication Engineering (VLSI Design & Embedded Systems)</h3>
                    <p>Advanced study of VLSI design and embedded systems for high-performance and intelligent electronic
                        applications.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-building"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Civil Engineering (Construction Engineering and Management) </h3>
                    <p>Advanced learning in construction engineering and management for efficient planning, execution, and
                        control of infrastructure projects.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-robot"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. Automation and Robotics </h3>
                    <p>Advanced study of automation systems and robotics technologies for intelligent industrial
                        applications.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-car"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. Electric Vehicle Technology </h3>
                    <p>Advanced Industry-oriented training in electric vehicle design, battery management systems, and
                        electric drive
                        technologies.</p>

                </div>
            </div>


            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-briefcase"></i></div>
                <div class="programme-info">
                    <h3>MBA - Master of Business Administration</h3>
                    <p>Advanced management education focused on leadership, strategic thinking, and business
                        decision-making.</p>

                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-code"></i></div>
                <div class="programme-info">
                    <h3>MCA - Master of Computer Applications</h3>
                    <p>Advanced computing, programming, and application development for IT careers.</p>

                </div>
            </div>



        </div>
    </div>

@endsection