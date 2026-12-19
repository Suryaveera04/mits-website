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
        <h2 style="text-align: left;">Programmes Offered</h2>

        <div class="programmes-list">



            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-computer"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - Computer Science & Engineering</h3>
                    <p>Develop a strong foundation in computer science through programming, algorithms, software
                        engineering, cloud computing, artificial intelligence, and cybersecurity while solving real-world
                        computing challenges.</p>
                    <a href="https://mits.ac.in/department/9" target="_blank">Learn More →</a>
                </div>
            </div>

            <!-- <div class="programme-item">
                                                                                                                                                                                                                                <div class="programme-icon"><i class="fa-solid fa-laptop-code"></i></div>
                                                                                                                                                                                                                                <div class="programme-info">
                                                                                                                                                                                                                                <h3>B.Tech - Computer Science & Technology (CST)</h3>
                                                                                                                                                                                                                                <p>Blend of computer science fundamentals with applied software and IT technologies.</p>
                                                                                                                                                                                                                                <a href="https://mits.ac.in/department/4">View Details →</a>
                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                </div> -->

            <!-- <div class="programme-item">
                                                                                                                                                                                                                                                    <div class="programme-icon"><i class="fa-solid fa-brain"></i></div>
                                                                                                                                                                                                                                                    <div class="programme-info">
                                                                                                                                                                                                                                                        <h3>B.Tech - CSE (Artificial Intelligence)</h3>
                                                                                                                                                                                                                                                        <p>Specialized track in AI with focus on machine intelligence, reasoning, and automation.</p>
                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                </div> -->

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-robot"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - CSE (Artificial Intelligence & Machine Learning)</h3>
                    <p>Gain expertise in artificial intelligence, machine learning, deep learning, computer vision, and
                        intelligent systems to build innovative solutions for next-generation industries.</p>
                    <a href="https://mits.ac.in/cse-ai-ml" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-brain"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - CSE (Artificial Intelligence & Data Science)</h3>
                    <p>Combine artificial intelligence with data science to master data analytics, predictive modeling, big
                        data technologies, and intelligent decision-making systems.</p>
                    <a href="#">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-brain"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - CSE (Artificial Intelligence & Robotics)</h3>
                    <p>Integrate artificial intelligence with robotics, automation, embedded systems, and autonomous
                        technologies to design intelligent robotic solutions for modern applications.</p>
                    <a href="#">Learn More →</a>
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
                    <h3>B.Tech - CSE (Cyber Security)</h3>
                    <p>Build expertise in ethical hacking, digital forensics, cryptography, network security, and cyber
                        defense to safeguard critical digital infrastructure and information systems.</p>
                    <a href="https://mits.ac.in/department/27" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-dna"></i></div>
                <div class="programme-info">
                    <h3>B.Tech. - Bioinformatics </h3>
                    <p>Apply computational techniques to biological sciences for genomics, proteomics, drug discovery,
                        healthcare analytics, and personalized medicine.</p>
                    <a href="#">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-broadcast-tower"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - Electronics & Communication Engineering </h3>
                    <p>Explore modern communication systems, VLSI design, embedded systems, IoT, wireless technologies, and
                        signal processing for advanced electronic innovations.</p>
                    <a href="https://mits.ac.in/electronics-communication-engineering" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-bolt"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - Electrical & Electronics Engineering </h3>
                    <p>Learn power systems, renewable energy, electric vehicles, power electronics, automation, and smart
                        grid technologies to drive sustainable electrical solutions.</p>
                    <a href="https://mits.ac.in/electrical-electronics-engineering" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-gears"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - Mechanical Engineering</h3>
                    <p>Develop expertise in mechanical design, manufacturing, thermal engineering, automation, robotics,
                        CAD/CAM, and Industry 4.0 technologies.</p>
                    <a href="https://mits.ac.in/department/8" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-compass-drafting"></i></div>
                <div class="programme-info">
                    <h3>B.Tech - Civil Engineering</h3>
                    <p>Build sustainable infrastructure through structural engineering, transportation systems, geotechnical
                        engineering, environmental engineering, and smart construction practices.</p>
                    <a href="https://mits.ac.in/department/6" target="_blank">Learn More →</a>
                </div>
            </div>

            <!-- <div class="programme-item">
                                                                                                                                                                                                                                                                                                <div class="programme-icon"><i class="fa-solid fa-book-open"></i></div>
                                                                                                                                                                                                                                                                                                <div class="programme-info">
                                                                                                                                                                                                                                                                                                    <h3>Basic Sciences and Humanities</h3>
                                                                                                                                                                                                                                                                                                    <p>Foundation courses in mathematics, physics, chemistry, and communication skills that support core
                                                                                                                                                                                                                                                                                                        engineering programmes.</p>
                                                                                                                                                                                                                                                                                                    <a href="https://mits.ac.in/basic-sciences-humanities">View Details →</a>
                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                            </div> -->

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-briefcase"></i></div>
                <div class="programme-info">
                    <h3>MBA - Master of Business Administration</h3>
                    <p>Develop strategic leadership, analytical thinking, entrepreneurship, financial management, marketing,
                        and decision-making skills for successful careers in business and management.</p>
                    <a href="https://mits.ac.in/department/5" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-code"></i></div>
                <div class="programme-info">
                    <h3>MCA - Master of Computer Applications</h3>
                    <p>Advance your expertise in software engineering, full-stack development, cloud computing, data
                        analytics, artificial intelligence, and enterprise application development.</p>
                    <a href="https://mits.ac.in/department/18" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-server"></i></div>
                <div class="programme-info">
                    <h3>M.Tech - Computer Science & Engineering</h3>
                    <p>Pursue advanced studies in computer science with research opportunities in artificial intelligence,
                        cloud computing, cybersecurity, distributed systems, and high-performance computing.</p>
                    <a href="https://mits.ac.in/department/9" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-network-wired"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Computer Science & Engineering (AI and ML)</h3>
                    <p>Specialize in advanced artificial intelligence, machine learning, deep learning, natural language
                        processing, and intelligent data-driven systems through research and innovation.</p>
                    <a href="https://mits.ac.in/cse-ai-ml" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-microchip"></i></div>
                <div class="programme-info">
                    <h3>M.Tech - Electronics & Communication Engineering (VLSI Design & Embedded Systems)</h3>
                    <p>Gain advanced knowledge in VLSI design, embedded systems, semiconductor technologies, IoT, FPGA
                        design, and integrated circuit development.</p>
                    <a href="https://mits.ac.in/electronics-communication-engineering" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-city"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Civil Engineering (Construction Engineering and Management)</h3>
                    <p>Develop advanced skills in construction planning, project management, sustainable infrastructure,
                        quality control, and modern construction technologies.</p>
                    <a href="https://mits.ac.in/department/6" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-industry"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. Automation and Robotics</h3>
                    <p>Master industrial automation, robotics, intelligent control systems, autonomous technologies, and
                        Industry 4.0 applications through advanced research and innovation.</p>
                    <a href="https://mits.ac.in/department/8" target="_blank">Learn More →</a>
                </div>
            </div>
            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-car"></i></div>
                <div class="programme-info">
                    <h3>M.Tech. - Electrical and Electronics Engineering (Electric Vehicle Technology) </h3>
                    <p>Advanced Industry-oriented training in electric vehicle design, battery management systems, and
                        electric drive technologies.</p>
                    <a href="https://mits.ac.in/electrical-electronics-engineering" target="_blank">Learn More →</a>
                </div>
            </div>
            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Civil Engineering</h3>
                    <p>Advanced research in structural engineering, transportation, water resources, environment systems,
                        and sustainable infrastructure development.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-laptop-code"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Computer Science</h3>
                    <p>Original research in artificial intelligence, data science, and advanced computing architectures.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-server"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Computer Science and Engineering</h3>
                    <p>High-level research in high-performance computing, distributed systems, network security, and the
                        integration of hardware-software architectures for next-generation technology.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-microchip"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Electronics & Communication Engineering</h3>
                    <p>Specialized research in signal processing, wireless communication, VLSI systems, and embedded
                        hardware innovation.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-bolt"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Electrical & Electronics Engineering</h3>
                    <p>In-depth investigation into power systems, renewable energy integration, smart grids, and advanced
                        control electronics.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-gears"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Mechanical Engineering</h3>
                    <p>Doctoral research in thermal sciences, advanced manufacturing, robotics, and computational fluid
                        dynamics.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-briefcase"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - MBA</h3>
                    <p>Scholarly research in organizational behavior, strategic management, finance, marketing, and business
                        analytics.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-atom"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Physics</h3>
                    <p>Fundamental and applied research in materials science, quantum mechanics, astrophysics, and condensed
                        matter physics.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-flask"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Chemistry</h3>
                    <p>Advanced study and laboratory research in organic, inorganic, physical, and analytical chemistry for
                        industrial applications.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-book"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - English</h3>
                    <p>Extensive research in linguistics, contemporary literature, cultural studies, and professional
                        communication methodologies.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-calculator"></i></div>
                <div class="programme-info">
                    <h3>Ph.D - Mathematics</h3>
                    <p>Pure and applied research in mathematical modeling, fluid mechanics, cryptography, and complex
                        statistical analysis.</p>
                    <a href="https://mits.ac.in/phd-admissions" target="_blank">Learn More →</a>
                </div>
            </div>


            <!-- <div class="programme-item">
                                                    <div class="programme-icon"><i class="fa-solid fa-car-side"></i></div>
                                                    <div class="programme-info">
                                                        <h3>M.Tech. Electric Vehicle Technology</h3>
                                                        <p>Specialize in electric mobility, battery technologies, power electronics, electric drives, charging
                                                            infrastructure, and sustainable transportation systems.</p>
                                                        <a href="https://mits.ac.in/electrical-electronics-engineering">View Details →</a>
                                                    </div> -->

            <!-- <div class="programme-item">
                                                                                                                                                                                                                                                    <div class="programme-icon"><i class="fa-solid fa-satellite-dish"></i></div>
                                                                                                                                                                                                                                                    <div class="programme-info">
                                                                                                                                                                                                                                                        <h3>M.Tech. Electric Vehicle Technology</h3>
                                                                                                                                                                                                                                                        <p>Advanced communication, VSLI Design & embedded systems, and signal processing studies.</p>
                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                </div> -->

        </div>
    </div>

@endsection