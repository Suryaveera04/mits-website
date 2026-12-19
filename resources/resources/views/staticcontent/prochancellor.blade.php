@extends('layouts.app1')

@section('content')

    <!-- Import Merriweather font -->
    <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet" />

    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fdfdfd;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .card {
            background: radial-gradient(circle at top left, #fff0f0, #fff);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 40px 30px;
            max-width: 1100px;
            margin: 40px auto;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transform: translateY(-8px);
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-container {
            width: 100%;
        }

        .chancellor-name {
            font-family: "Merriweather", serif;
            font-weight: 700;
            font-size: 32px;
            background: linear-gradient(45deg, #800000, #b22222);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 6px;
            letter-spacing: 0.8px;
        }

        .full-separator {
            width: 100%;
            height: 3px;
            background-color: #800000;
            margin-bottom: 40px;
        }

        .content-flex {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        .chancellor-photo {
            flex: 1 1 320px;
        }

        .chancellor-photo img {
            width: 100%;
            max-width: 320px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
            display: block;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .chancellor-photo img:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(128, 0, 0, 0.6);
        }

        .chancellor-text {
            flex: 2 1 600px;
        }

        .chancellor-text h4 {
            color: #555;
            font-weight: 500;
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 22px;
            position: relative;
            padding-bottom: 6px;
        }

        .chancellor-text h4::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 80px;
            height: 3px;
            background-color: #800000;
            border-radius: 2px;
        }

        .chancellor-text p {
            font-size: 17px;
            text-align: justify;
            margin-bottom: 18px;
        }

        .chancellor-text em {
            display: block;
            margin-top: 30px;
            color: #444;
            font-style: italic;
            transition: text-shadow 0.3s ease;
            cursor: default;
        }

        .chancellor-text em:hover {
            text-shadow: 0 0 10px #800000aa;
        }

        @media (max-width: 768px) {
            .content-flex {
                flex-direction: column;
                align-items: center;
            }

            .chancellor-photo,
            .chancellor-text {
                max-width: 100%;
                flex: none;
                width: 100%;
                text-align: center;
            }

            .chancellor-photo img {
                max-width: 70%;
                margin: 0 auto 30px;
            }

            .chancellor-text p {
                text-align: center;
            }
        }

        /* Custom scrollbar for small screens */
        @media (max-width: 480px) {
            .chancellor-text {
                max-height: 300px;
                overflow-y: auto;
            }

            .chancellor-text::-webkit-scrollbar {
                width: 6px;
            }

            .chancellor-text::-webkit-scrollbar-track {
                background: #f1f1f1;
            }

            .chancellor-text::-webkit-scrollbar-thumb {
                background-color: #800000;
                border-radius: 10px;
            }
        }
    </style>

    <div class="card">
        <div class="profile-container">
            <div class="chancellor-name">
                Sri. Nadella Dwarakanath <br /> Pro-Chancellor
            </div>
            <div class="full-separator"></div>
            <div class="content-flex">
                <div class="chancellor-photo">
                    <img src="#" alt="Pro-Chancellor of MITS University" />
                </div>
                <div class="chancellor-text">
                    <!-- <h4>Chancellor, MITS University</h4> -->
                    <p>Sri. Nadella Dwarakanath is widely respected for his dedication to empowering communities through
                        education and with the intention of serving the common good. In recognition of the decades of
                        leadership in education and public service, he was formally appointed as the Pro-Chancellor of MITS
                        Deemed to be University on 26th July 2025. As Pro-Chancellor, now he plays a pivotal role in
                        steering the university's strategic direction in extending his great support to the leadership team.
                    </p>
                    <p>Sri. Nadella Dwarakanath is a renowned public figure and a leader. With over 25 years of experience
                        across education, he has consistently championed progress through integrity and local empowerment.
                        He began his journey in the service of people as an elected ZPTC Member (Zilla Parishad Territorial
                        Constituency Member) from 1995 to 2000. During this tenure he played a crucial role in rural
                        development initiatives and positively impacted local population.
                    </p>
                    <p>In 2004, he founded Indian Public School and served as the Founder and Correspondent until 2018. As a
                        firm believer in the transformative power of education, under his dynamic leadership, the school
                        earned a reputation for academic excellence and holistic development, nurturing many young minds.
                    </p>
                    <p>He assumed educational leadership from 1998 to 2021 and served as President of Ratakonda Ranga Reddy
                        Academy contributing to institutional growth of Madanapalle Institute of technology & Science.
                        Further, he extended his venerable services as an Estate Manager of Beasant Theosophical Collage in
                        Madanapalle from 2017 to 2021.
                    </p>
                    <p>As Pro-Chancellor, with diverse experience he reflects a deep-rooted dedication to governance and
                        institutional development with a special focus on the community impact.
                    </p>


                    <p><em>Sri. Nadella Dwarakanath, Pro-Chancellor<br>MITS Deemed to be University</em>
                    </p>
                </div>
            </div>
        </div>
    </div>

@endsection