@extends('layouts.app3')
@section('content')
    <!-- HTML Content Add-->


    <style>
        body {
            margin: 0;
            background: #FFFFFF;
            font-family: Arial, sans-serif;
        }

        .slider {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            background: #fff;
            border: 1px solid #ccc;
            padding: 10px 0;
        }

        .slide-track {
            display: flex;
            width: calc(250px * 10 * 2);
            /* image width * number of images * 2 */
            animation: scroll 40s linear infinite;
        }

        .slide {
            width: 250px;
            margin: 0 15px;
            flex-shrink: 0;
        }

        .slide img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        /* Animation for continuous scroll */
        @keyframes scroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(calc(-250px * 10));
            }
        }

        .slider::before,
        .slider::after {
            content: "";
            position: absolute;
            top: 0;
            width: 120px;
            height: 100%;
            z-index: 2;
        }

        .slider::before {
            left: 0;
            background: linear-gradient(to right, #fff 0%, transparent 100%);
        }

        .slider::after {
            right: 0;
            background: linear-gradient(to left, #fff 0%, transparent 100%);
        }
    </style>

    <div class="welcome-mits pt-4">

        <div class="container">

            <div class="heading mb-3" style="text-align:justify">Thrust Areas</div>

            <div class="program-list">
                <ul>
                    <li style="text-align:justify">High performance materials for Defense Applications</li>
                    <li style="text-align:justify">Bio Materials & devices</li>
                    <li style="text-align:justify">Electrical Vehicle Technology</li>
                    <li style="text-align:justify">Sustainable and Green Technologies</li>
                    <li style="text-align:justify">Semi conductor technologies</li>
                    <li style="text-align:justify">Nano materials and devices</li>
                    <li style="text-align:justify">Smart Technologies</li>

                </ul>
            </div><br>








        </div>

    </div>

    <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script type="text/javascript">

        // While you're testing

        Curator.debug = true;



        // Change FEED_ID to your unique FEED_ID

        var widget = new Curator.Waterfall({

            container: '#curator-feed',

            feedId: "68b9a853-f0ff-4369-b268-a07b146db634",

            // feedId: "102babb5-cc20-4061-b623-e8b44138bc12",

            // feedId: "0df65edc-8fdc-4d4b-ae4c-8cf91e57f3f3",

        });

    </script>






    <style>
        .slider-container {
            position: relative;
            max-width: 900px;
            height: 420px;
            margin: 40px auto;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        .slider-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
        }

        .slider-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .slider-slide.active {
            opacity: 1;
            z-index: 2;
        }

        /* Caption */
        .slider-caption {
            position: absolute;
            bottom: 25px;
            left: 40px;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Segoe UI', sans-serif;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Dots (fixed visibility) */
        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 5;
            background: rgba(0, 0, 0, 0.3);
            padding: 6px 12px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
        }

        .slider-dots button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 1px solid #fff;
            background: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dots button:hover {
            background: #fff;
            transform: scale(1.1);
        }

        .slider-dots button.active {
            background: #fff;
            border-color: #fff;
            transform: scale(1.2);
        }
    </style>



    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const slides = document.querySelectorAll('.slider-slide');
            const dots = document.querySelectorAll('.slider-dots button');
            let index = 0;
            function showSlide(n) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === n);
                    dots[i].classList.toggle('active', i === n);
                });
            }
            dots.forEach((dot, i) => {
                dot.addEventListener('click', () => {
                    index = i;
                    showSlide(index);
                });
            });
            setInterval(() => {
                index = (index + 1) % slides.length;
                showSlide(index);
            }, 5000);
        });
    </script>

    </html>



@endsection