@extends('layouts.app2')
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

        li {
            text-align: justify;
        }

        .heading {
            text-align: left;
        }
    </style><br><br>
    <div class="cse-section">
        <div class="container">
            <div class="heading">International Conferences</div>

            <div class="program-list">

                <ul>



                    <li><a href="https://mits.ac.in/mits-icrdmnp2025" target="_blank">An International Conference on ”Recent Developments In
                            Microelectronics, Nanoelectronics and Power Electronics” was organized by
                            Departments of ECE & EEE Sponsored by Anusandhan National Research Foundation from
                            23rd to 25th July 2025. </a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/cse/International%20Conference%20on%20Optimization%20Techniques%20for%20Learning%20-%20ICOTL23.pdf" target="_blank">1st International Conference on Optimization Techniques for
                            Learning
                            (ICOTL 2023) held on 7th & 8th December 2023.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/cse/NASA-23.pdf" target="_blank">A Two Days National Conference NASA'23, was organized by
                            Department
                            of Computer Science and Engineering on 19th & 20th April 2023.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/aids/ICCIS2025.pdf" target="_blank">An International Conference on Computing and Intelligent
                            Systems
                            ICCIS - 2025 was organized by Department of Computer Science and Engineering -
                            Artificial Intelligence on 16th & 17th May 2025.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/aids/ICCIS-2024.pdf" target="_blank">A Two-Day International Conference on Computing and
                            Intelligent
                            Systems (ICCIS-2024) was organized by Department of CSE-Artificial Intelligence on
                            3rd & 4th May 2024.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/cse/Sustainable%20Practices%20and%20Innovations%20in%20Research%20&%20Engineering%20-%20INSPIRE-2025.pdf" target="_blank">An International Conference "INSPIRE 2025" was organized by
                            Department of Computer Science & Engineering - Data Science from 4th to 5th April
                            2025.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/bsh/ICWLL%202025.pdf" target="_blank">A Two-Day International Conference and Workshop on "Language
                            and
                            Literature (ICWLL 2025)" was organized by Department of English and Foreign
                            Languages from 29th & 30th May 2025.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/bsh/ChemConvergence2025.pdf" target="_blank">An International Conference "ChemConvergence 2025: Advancing
                            Chemistry Through Multidisciplinary Innovations" was organized by Department of
                            Chemistry from March 4th to 7 th March, 2025.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/bsh/Recent%20Trends%20in%20Energy%20Harvesting%202024%20-%20ICRTEH-2024.pdf" target="_blank"> A 3-Days Virtual International Conference on “Recent Trends
                            in
                            Energy Harvesting 2024 (ICRTEH-2024)” was organized by Department of Physics from
                            23rd to 25th September 2024.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/bsh/Chemistry%20Global%20Trends%20and%20Future%20Directions%202024%20-%20CGTFD-2024.pdf" target="_blank">A Three Day Virtual International Conference on Chemistry:
                            Global
                            Trends & Future Directions, CGTFD-2024 was organised by Department of Chemistry from
                            5th to 7th August 2024.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/bsh/Trends%20in%20Language%20Teaching%20Literature%20Cultural%20Studies%20and%20Linguistics.pdf" target="_blank">A Two Day International Conference cum Workshop on Language
                            and
                            Literature 2023-2024 (ICWLL) was organized by the Department of English & Foreign
                            Language on June 12th & 13th 2024.</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/bsh/MCEEA-2023.pdf" target="_blank">A 3-day Virtual International Conference on "Materials
                            Chemistry for
                            Energy & Environmental Applications 2023 (MCEEA - 2023)" was organized by Department
                            of Chemistry on 7th to 9th August 2023.</a></li>

                </ul>
            </div>
        </div>

    </div>




@endsection