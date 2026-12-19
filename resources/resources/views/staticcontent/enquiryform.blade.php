@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Registration Page</h1>
    </div>



    @section('content')

        <!-- Import Merriweather font -->
        <link href="https://fonts.googleapis.com/css2?family=Merriweather&display=swap" rel="stylesheet" />

        <style>
            body {
                font-family: "Calibri", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                background-color: #fdfdfd;
                color: #292929ff;
                margin: 0;
                padding: 0;
            }

            .card {
                background: radial-gradient(circle at top left, #fff0f0, #fff);
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                padding: 80px 60px;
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

            .chancellor-name {
                font-family: "Merriweather", serif;
                font-weight: 700;
                font-size: 29px;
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

            .chancellor-flex-row {
                display: flex;
                gap: 36px;
                align-items: stretch;
                margin-bottom: 30px;
            }

            .chancellor-photo {
                flex: 0 0 230px;
                display: flex;
                align-items: flex-start;
            }

            .chancellor-photo img {
                width: 100%;
                max-width: 230px;
                border-radius: 10px;
                box-shadow: 0 0 8px rgba(0, 0, 0, 0.15);
                display: block;
                margin-bottom: 0;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .chancellor-photo img:hover {
                transform: scale(1.05);
                box-shadow: 0 0 20px rgba(128, 0, 0, 0.6);
            }

            .chancellor-message {
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .chancellor-message h3 {
                font-size: 1.5rem;
                font-weight: 600;
                margin-top: 0;
                color: #800000;
            }

            .chancellor-message p {
                font-size: 17px;
                margin-bottom: 14px;
                text-align: justify;
            }

            .chancellor-message em {
                display: block;
                color: #444;
                font-style: italic;
                margin-top: 20px;
                font-size: 1.05rem;
                /* Increase size, adjust as needed */
                font-weight: 600;
                /* Optional: make it a bit bolder */
            }

            .profile-section {
                width: 100%;
                background: transparent;
                padding-top: 10px;
                margin-top: 0;
                border-top: 1.5px solid #b22222;
            }

            .profile-section h4 {
                margin-top: 0;
                color: #900000;
            }

            .profile-section p {
                font-size: 17px;
                text-align: justify;
                margin-bottom: 20px;
            }

            @media (max-width: 900px) {
                .chancellor-flex-row {
                    gap: 16px;
                }

                .chancellor-photo {
                    max-width: 150px;
                }
            }

            @media (max-width: 768px) {
                .chancellor-flex-row {
                    flex-direction: column;
                    align-items: center;
                    margin-bottom: 32px;
                }

                .chancellor-photo,
                .chancellor-message {
                    max-width: 100%;
                    flex: none;
                    width: 100%;
                    text-align: center;
                }

                .chancellor-photo img {
                    max-width: 70%;
                    margin: 0 auto 26px;
                }

                .chancellor-message p,
                .profile-section p {
                    text-align: center;
                }
            }

            .attractive-tagline {
                color: #007BFF !important;
                /* Bootstrap blue */
                font-style: italic;
                font-family: 'Merriweather', serif;
                font-size: 20px;
                margin-top: 12px;
                opacity: 1;
                /* Ensure visible */
                visibility: visible;
            }

            .registration-card {
                max-width: 900px;
                margin: 40px auto;
                padding: 30px 35px;
                border-radius: 14px;
                background: #ffffff;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                border: 1px solid #f0f0f0;
            }

            .registration-title {
                display: flex;
                justify-content: center;
                align-items: center;
                font-family: 'Merriweather', serif;
                font-weight: 700;
                font-size: 26px;
                background: linear-gradient(45deg, #800000, #b22222);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 10px;
            }

            .title-divider {
                width: 80px;
                height: 3px;
                margin: 10px auto 25px;
                border: none;
                border-radius: 5px;
                background: linear-gradient(45deg, #800000, #b22222);
            }
        </style>

        <div class="card registration-card">

            <!-- Title -->
            <div class="registration-title">
                Enquiry Form
            </div>

            <!-- Divider -->
            <!-- <hr class="title-divider"> -->

            <!-- NoPaperForms Widget -->
            <div class="npf_wgts" data-height="650px" data-w="49f6118323332eaa9075783c5cfcb383">
            </div>

            <!-- Widget Script -->
            <script type="text/javascript">
                var s = document.createElement("script");
                s.type = "text/javascript";
                s.async = true;
                s.src = "https://widgets.in4.nopaperforms.com/emwgts.js";
                document.body.appendChild(s);
            </script>

            <!-- Tracking Script -->
            <script type="text/javascript">
                var npf_d = '[https://admission.mits.ac.in';]https://admission.mits.ac.in';
                var npf_c = '6939';
                var npf_m = '1';
                var s = document.createElement("script");
                s.type = "text/javascript";
                s.async = true;
                s.src = "https://track.nopaperforms.com/js/track.js";
                document.body.appendChild(s);
            </script>
            <!-- <script type="text/javascript">
                                                                var npf_d = 'https://admission.mits.ac.in';
                                                                var npf_c = '6939';
                                                                var npf_m = '1';
                                                                var s = document.createElement("script");
                                                                s.type = "text/javascript";
                                                                s.async = true;
                                                                s.src = "https://track.nopaperforms.com/js/track.js";
                                                                document.body.appendChild(s);
                                                            </script> -->

        </div>

    @endsection



@endsection