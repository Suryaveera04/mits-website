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
                        <div class="heading">Technical Events </div>

                        <div class="program-list">

                                <ul>
                                        <li><a href="https://mits.ac.in/assets/pdf/ca/Fundamentals%20and%20Disputes%20in%20IPR,%20WIPO%20Distance%20Learning%20Courses,%20and%20Pitching%20for%20Angel%20Investors-min.pdf"
                                                        target="_blank">
                                                        A One-Day National level Workshop on “Fundamentals and Disputes in IPR,
                                                        WIPO Distance Learning Courses, and Pitching for Angel Investors” was
                                                        organized by Department of Computer Applications in association with
                                                        Research & Development Cell on 20th December 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Advances in Wireless Connectivity Technologies, Systems, and Network Evolution.pdf"
                                                        target="_blank">2025 IEEE ComSoc School Series Virtual Event on
                                                        “Advances
                                                        in Wireless Connectivity:
                                                        Technologies, Systems and Network Evolution” was organized by IEEE
                                                        Communication
                                                        Society
                                                        (ComSoc) Student Chapter - STB64791 & Department of Electronics &
                                                        Communication
                                                        Engineering
                                                        from 08th to 10th December 2025.</a></li>
                                        <li><a href="https://mits.ac.in/public/uploads/upcomingevents/Building%20Smart%20Cities%20using%20IoT%20&%20AI%20A%20Practical%20Approach.pdf"
                                                        target="_blank">A One Week
                                                        Online
                                                        International
                                                        Faculty
                                                        Development Programme on “The Intelligent City: Building Urban Futures
                                                        with IoT &
                                                        AI” was organized by the Department of CSE (AI and ML) from
                                                        8th to 12th December 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/IRP Basics for Innovators and Entrepreneurs.pdf"
                                                        target="_blank">
                                                        An &ldquo;IRP Basics for Innovators and Entrepreneurs&rdquo; was
                                                        organized by Department of Computer Science &amp; Engineering&nbsp;-
                                                        Artificial Intelligence in collaboration with Research &amp; Development
                                                        Cell on 27th November 2025. </a></li>


                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Introduction%20to%20Machine%20Learning%20%E2%80%93%20Roadmap%20and%20Practical%20Demonstration.pdf"
                                                        target="_blank">A Workshop on “Introduction to Machine Learning –
                                                        Roadmap
                                                        and
                                                        Practical
                                                        Demonstration”
                                                        was organized by Department of Computer Science & Engineering –
                                                        Artificial
                                                        Intelligence on
                                                        04th November 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Interdisciplinary%20Approaches%20to%20Innovation%20AI,%20Networks,%20and%20Industry%204.0%20Dynamics.pdf"
                                                        target="_blank">A One Day Workshop on “Interdisciplinary Approaches to
                                                        Innovation:
                                                        AI, Networks,
                                                        and
                                                        Industry 4.0 dynamics” was organized by Department of Computer Science &
                                                        Engineering
                                                        -
                                                        Artificial Intelligence & Machine Learning on 15th November 2025.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Machine%20Learning%20Applications%20in%20Geographic%20Information%20Systems%20(GIS).pdf"
                                                        target="_blank">A One Day Seminar on "Machine Learning Applications in
                                                        Geographic
                                                        Information
                                                        Systems
                                                        (GIS)" was organized by Department of Computer Science & Engineering -
                                                        Artificial
                                                        Intelligence & Machine Learning on 05th November 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Smart%20and%20Sustainable%20Waste%20Management%20Using%20IoT%20and%20Data%20Analytics.pdf"
                                                        target="_blank">An AICTE Sponsored Online 6 Days Faculty Development
                                                        Program
                                                        on
                                                        “Smart and
                                                        Sustainable
                                                        Waste Management Using IoT and Data Analytics” was organized by
                                                        Department of
                                                        Computer
                                                        Science Engineering - Data Science from 15th to 20th Septembert
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Modern%20Tools%20for%20Research%20Methodology%20and%20Academic%20Writing.pdf"
                                                        target="_blank">A One Week Online Faculty Development Programme on
                                                        “Modern
                                                        Tools for
                                                        Research
                                                        Methodology
                                                        and Academic Writing” was organized by Department of Physics from 15th
                                                        to 19th
                                                        September
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/AI%20Impact%20on%20Power%20Electronic%20Controllers%20incorporated%20EVs%20and%20Renewable%20Energy%20Systems.pdf"
                                                        target="_blank">A Five-Day Faculty Development Programme on “AICE 2025:
                                                        Advances in
                                                        Intelligent
                                                        Civil
                                                        Engineering” was organized by Department of Civil Engineering from 10th
                                                        to 14th
                                                        September
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/AI%20Impact%20on%20Power%20Electronic%20Controllers%20incorporated%20EVs%20and%20Renewable%20Energy%20Systems.pdf"
                                                        target="_blank">A Two-day STTP “AI Impact on Power Electronic
                                                        Controllers
                                                        incorporated EVs and
                                                        Renewable
                                                        Energy Systems” was organised by Department of Electrical & Electronics
                                                        Engineering
                                                        in
                                                        Association with BSACIST IEEE Student Branch & IEEE PES Chapter from
                                                        24th to 25th
                                                        September
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Beginner's%20Guide%20to%20Agentic%20AI%20Creating%20Intentional%20AI.pdf"
                                                        target="_blank">A One Day Workshop on “Beginner's Guide to Agentic AI:
                                                        Creating
                                                        Intentional AI”
                                                        was
                                                        organized by Department of Computer Science & Engineering (Artificial
                                                        Intelligence
                                                        and
                                                        Machine Learning) on 22nd August 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/Research%20Methodology-25-7-2025.pdf"
                                                        target="_blank">A
                                                        One Day Seminar on “Research Methodology” was organized by
                                                        Department of
                                                        Electrical
                                                        and Electronics Engineering on 25th July 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Foundations%20of%20Blockchain%20and%20Solidity%20A%20Practical%20Workshop.pdf"
                                                        target="_blank">A Five-Day Faculty Development Program on "Foundations
                                                        of
                                                        Blockchain
                                                        and
                                                        Solidity: A
                                                        Practical Workshop" was organized by Department of Computer Science and
                                                        Engineering
                                                        -
                                                        Artificial Intelligence in association with Department of Computer
                                                        Applications from
                                                        12th to
                                                        16th July 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/CodeCraft%20-%20Company%20Specific%20Coding%20Skills%20Development.pdf"
                                                        target="_blank">A Two-weeks External Training on "CodeCraft - Company
                                                        Specific
                                                        Coding Skills
                                                        Development" was organized by Department of Computer Science and
                                                        Engineering
                                                        -Artificial
                                                        Intelligence from 30th June to 11th July 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Future-Ready%20Skills%20in%20Data%20Science%20&%20AI%20Bridging%20Academia%20with%20Industry%20Practice.pdf"
                                                        target="_blank">A Five-Day Inter-National Level Online Professional
                                                        Development
                                                        Program on
                                                        “Future-Ready
                                                        Skills in Data Science & AI: Bridging Academia with Industry Practice”
                                                        was organized
                                                        by
                                                        Department of Computer Science Engineering - Data Science from 21st to
                                                        25th July
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Quantum%20Neuromorphic%20Computing%20for%20Sustainable%20Generative%20AI.pdf"
                                                        target="_blank">A Five Day Faculty Development Programme on “Quantum
                                                        Neuromorphic
                                                        Computing For
                                                        Sustainable Generative AI” was organized by Department of Computer
                                                        Science &
                                                        Engineering In
                                                        association with Faculty Development Center, Jawaharlal Nehru
                                                        Technological
                                                        University,
                                                        Anantapur from 23rd to 27th June 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/D%E2%80%99Festa-25.pdf" target="_blank">A
                                                        One-day
                                                        National Level Technical Symposium on D’Festa-25
                                                        (Data
                                                        Science
                                                        Festival) was
                                                        organized by Department of Computer Science & Engineering - Data Science
                                                        on 02th May
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Re-programming%20of%20Mind%20to%20the%20I%20B.%20Tech%20Students.pdf"
                                                        target="_blank">A Two-Day Awareness Programme on "Re-programming of Mind
                                                        to
                                                        the I B.
                                                        Tech
                                                        Students" was
                                                        organized by Department of Basic Sciences & Humanities from 22nd & 23rd
                                                        May
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/EMBEDDED%20SYSTEM-11-5-2025.pdf"
                                                        target="_blank">A Six-Day Skill Development Training Program on
                                                        "EMBEDDED
                                                        SYSTEM"
                                                        was organized
                                                        by Skill
                                                        Development Cell In Association with Department of Electrical and
                                                        Electronics
                                                        Engineering
                                                        from 06th to 11th May 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/Embedded%20System%2017-5-2025.pdf"
                                                        target="_blank">A Six-day Skill Development Training Program on
                                                        "Embedded
                                                        System"
                                                        was organized
                                                        by Skill
                                                        Development Cell In Association with Department of Electronics &
                                                        Communication
                                                        Engineering
                                                        from 12th to 17th May 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/EPICS-2K25-Enthusiastic%20Professionals%20in%20Cyber%20Security.pdf"
                                                        target="_blank">A One-Day National Level Symposium on "EPICS-2K25 -
                                                        Enthusiastic
                                                        Professionals
                                                        in Cyber
                                                        Security" was organized by Department of Computer Science and
                                                        Engineering - Cyber
                                                        Security
                                                        on 10th April 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Microsoft%20Azure%20AI%20Engineer%20Associate.pdf"
                                                        target="_blank">A Faculty Development Program on "Microsoft Azure AI
                                                        Engineer
                                                        Associate" was
                                                        organized
                                                        by Department of Computer Science and Engineering (Artificial
                                                        Intelligence and
                                                        Machine
                                                        Learning) in association with ICT ACADEMY 07th to 11th April 2025.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/English%20Language%20Day%20Celebrations%202024-25.pdf"
                                                        target="_blank">A Three-Day event on "English Language Day Celebrations
                                                        2024-25" was
                                                        organized
                                                        by
                                                        Department of English and Foreign Languages from 21st to 23rd April
                                                        2025.</a></li>
                                        <li><a href="#" target="_blank">A National Level Technical Symposium CITA'25 was
                                                        organized
                                                        by
                                                        Department of
                                                        Civil
                                                        Engineering on 17th April 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/Automatic%20Water%20and%20Sump%20Monitoring%20and%20Controlling%20System%20using%20ARM%20Cortex%20Micro%20Controller-min.pdf"
                                                        target="_blank">A Two-Days Workshop on “Automatic Water and Sump
                                                        Monitoring
                                                        and
                                                        Controlling
                                                        System using
                                                        ARM Cortex Micro Controller” was organized by Department of EEE in
                                                        association with
                                                        MITS-IETE Students Forum (ISF) & Department of ECE from 28th & 29th
                                                        April 2025.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/%C2%B5C%20Fusion%20Where%20Hardware%20Meets%20Code.pdf"
                                                        target="_blank">A One-Day Workshop on “µC Fusion: Where Hardware Meets
                                                        Code”
                                                        was
                                                        organized by
                                                        Department
                                                        of Electrical and Electronics Engineering In association with MITS-IETE
                                                        Students
                                                        Forum (ISF)
                                                        on 21st April 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Industry-oriented%20Online%20FDP%20on%20%E2%80%9CThe%20power%20of%20AI%20in%20Industry_%20Automating%20AI%20Development%20and%20Ensuring%20its%20Practices%20sponsored%20by%20IEEE%20Robotics%20and%20automation.pdf"
                                                        target="_blank">A Six-days Industry-oriented Online FDP on “The power of
                                                        AI
                                                        in
                                                        Industry:
                                                        Automating AI
                                                        Development and Ensuring its Practices” sponsored by “IEEE Robotics and
                                                        automation
                                                        society”
                                                        was organized by Department of CSE - Artificial Intelligence from 3rd to
                                                        8th March
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Embedded%20Systems%20with%20C,%20Microcontrollers,%20and%20Networking.pdf"
                                                        target="_blank">A Two-Day Workshop on “Embedded Systems with C,
                                                        Microcontrollers,
                                                        and
                                                        Networking” was
                                                        organized by Department of Electronics & Communication Engineering In
                                                        association
                                                        with MITS
                                                        ISTE on 6th & 7th February 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Modern%20Machine%20Learning%20and%20AI%20Techniques%20Using%20MATLAB%20for%20Engineering%20and%20Industry.pdf"
                                                        target="_blank">A Five-day Faculty Development Programme on "Modern
                                                        Machine
                                                        Learning
                                                        and AI
                                                        Techniques
                                                        Using MATLAB for Engineering and Industry" was organized by Department
                                                        of
                                                        Electronics &
                                                        Communication Engineering and sponsored by MITS IEEE ComSoc Student
                                                        Branch 27th to
                                                        31st
                                                        January 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Hands-On%20EDA%20Tools%20for%20Semiconductor%20Manufacturing.pdf"
                                                        target="_blank">A Five-Day National Level Workshop on "Hands-On EDA
                                                        Tools
                                                        for
                                                        Semiconductor
                                                        Manufacturing" was organized by Department of Electronics and
                                                        Communication
                                                        Engineering
                                                        Sponsored by MITS – IEEE, ComSoc (Hybrid Mode) from 20th to 24 January
                                                        2025.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Empowering%20Educators%20with%20AI%20From%20Research%20Tools%20to%20Generative%20Innovations.pdf"
                                                        target="_blank">A One Week Online International Faculty Development
                                                        Programme (FDP)
                                                        on
                                                        “Empowering
                                                        Educators with AI: From Research Tools to Generative Innovations” was
                                                        organized by
                                                        Department of Computer Science and Engineering - Artificial Intelligence
                                                        & Machine
                                                        Learning
                                                        from 30th December 2024 to 04th January 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Redefining%20the%20Role%20of%20English%20Teachers%20Teaching%20Methodology%20with%20New%20Perspectives.pdf"
                                                        target="_blank">A Five-Day Faculty Development Program on "Redefining
                                                        the
                                                        Role of
                                                        English
                                                        Teachers:
                                                        Teaching Methodology with New Perspectives" was organised by Department
                                                        of English &
                                                        Foreign
                                                        Languages from 20th to 24th January 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Research%20Methodology%20and%20Research%20Writing%20An%20Icebreaking%20Discussion.pdf"
                                                        target="_blank">A Five Day Faculty Development Program on “Research
                                                        Methodology and
                                                        Research
                                                        Writing: An
                                                        Icebreaking Discussion” was organised by Department of Physics from 20th
                                                        to 24th
                                                        January
                                                        2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/Mastering%20Competitive%20Coding%20in%20Python%20An%20Industrial%20Expert%20Training%20Program.pdf"
                                                        target="_blank">A One-week Industrial Expert Training Program on
                                                        “Mastering
                                                        Competitive Coding in
                                                        Python:
                                                        An Industrial Expert Training Program” was organised by Department of
                                                        Computer
                                                        Science &
                                                        Technology from 30th December 2024 to 05th January 2025.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/AI-Driven%20Water%20Management%20Solutions%20for%20Smart%20Cities.pdf"
                                                        target="_blank">A Six-Day Faculty Development Programme on "AI-Driven
                                                        Water
                                                        Management Solutions
                                                        for
                                                        Smart Cities" was organised by Department of Computer Science &
                                                        Engineering - Cyber
                                                        Security
                                                        Sponsored by ATAL from 02nd to 07th December 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/DevOps%20Unleashed%20Tools%20Techniques%20and%20Transformation.pdf"
                                                        target="_blank">A 3-Days Workshop on "DevOps Unleashed: Tools,
                                                        Techniques,
                                                        and
                                                        Transformation"
                                                        was
                                                        organized by Department of Computer Science & Engineering - Data Science
                                                        on 19th to
                                                        21st
                                                        November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/Recent%20Trends%20and%20Predictions%20in%20Cyber%20Security.pdf"
                                                        target="_blank">An One Week Online Faculty Development Programme on
                                                        “Recent
                                                        Trends
                                                        and
                                                        Predictions in
                                                        Cyber Security” was organised by Department of Computer Science &
                                                        Technology In
                                                        Association
                                                        with IIIC-MITS from 11th to 16th November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Mathematical%20Foundations%20for%20Computational%20Intelligence.pdf"
                                                        target="_blank">A One-Week Online Faculty Development Programme on
                                                        "Mathematical
                                                        Foundations for
                                                        Computational Intelligence (MFCI)", was organized by Department of
                                                        Mathematics from
                                                        25th to
                                                        30th November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Report%20for%20Research%20Talk-5%20on%20Application%20of%20Nanomaterials%20in%20Flexible%20pavement%20on%2026.11.2024.pdf"
                                                        target="_blank">A “Research Talk” was organised by Department of Civil
                                                        Engineering
                                                        in
                                                        Collaboration with
                                                        The Research & Development cell on 26th November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Report%20for%20Research%20Talk%20-%204%20on%20From%20Thesis%20to%20Publication%20-%20A%20Step-by-Step%20Approach%20on%2013.11.2024.pdf"
                                                        target="_blank">A “Research Talk” was organised by Department of Civil
                                                        Engineering
                                                        in
                                                        Collaboration with
                                                        The Research & Development cell on 13th November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/3D%20BIM%20Modeling%20using%20Revit%20and%20Navisworks%20Manage.pdf"
                                                        target="_blank">A Five-days Hands on Training on "3D BIM Modeling using
                                                        Revit and
                                                        Navisworks
                                                        Manage" was
                                                        organised by ASCE – MITS Student Chapter & MITS ISTE Student Chapter in
                                                        Association
                                                        with
                                                        Department of Civil Engineering from 06th to 11th November 2024.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/Modelling%20and%20Simulation%20of%20Battery%20Bank%20from%20Cell%20to%20Pack%20for%20Electric%20Vehicle.pdf"
                                                        target="_blank">One-Day Workshop on "Modelling and Simulation of Battery
                                                        Bank from
                                                        Cell to Pack
                                                        for
                                                        Electric Vehicles" was organized by Department of Electrical and
                                                        Electronics
                                                        Engineering and
                                                        MITS ISTE Student Chapter on 16th November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Fundamentals%20and%20Recent%20Trends%20in%20Intellectual%20Property%20Rights%20Startup%20Development%20and%20Research%20Publication.pdf"
                                                        target="_blank">A Three Days International Workshop on "Fundamentals and
                                                        Recent
                                                        Trends in
                                                        Intellectual
                                                        Property Rights, Startup Development, and Research Publication" was
                                                        organised by
                                                        Department
                                                        of Electronics and Communication Engineering in collaboration with MITS
                                                        IPFC & MITS
                                                        IEEE
                                                        Student Branch Chapter (ComSoc) from 27th to 29th November 2024.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Design%20Thinking%20in%20IoT%20Development-20-11-2024.pdf"
                                                        target="_blank">A Three-Days Workshop on "Design Thinking in IoT
                                                        Development" was
                                                        organized by
                                                        Department of Electronics & Communication Engineering in association
                                                        with
                                                        Institution
                                                        Innovation Cell from 20th to 22nd November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Empowering%20Real-time%20Solutions%20through%20IOT%20AI%20and%20Cloud%20Computing.pdf"
                                                        target="_blank">A Two-Days Workshop on "Empowering Real-time Solutions
                                                        through IOT,
                                                        AI, and
                                                        Cloud
                                                        Computing" was organized by Department of Computer Science & Engineering
                                                        in
                                                        association with
                                                        ISTE Student Chapter from 15th to 18th November 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Cyber%20Security%20Essentials%20&%20Digital%20Defense.pdf"
                                                        target="_blank">A Three-Days Workshop on "Cyber Security Essentials &
                                                        Digital
                                                        Défense" was
                                                        organised by
                                                        Department of Computer Science & Engineering - Cyber Security in
                                                        collaboration with
                                                        MITS
                                                        IEEE Student Chapter, IEEE SMC and IIIC from 22nd to 24th October
                                                        2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Artificial%20Intelligence%20and%20Data%20Analytics-2024.pdf"
                                                        target="_blank">A Five-Days National Level Faculty Development Program
                                                        on
                                                        "Artificial
                                                        Intelligence and
                                                        Data Analytics” was organized by Department of CSE-Artificial
                                                        Intelligence from 16th
                                                        to 20th
                                                        September 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Full%20Stack%20Data%20Science%20with%20Generative%20AI.pdf"
                                                        target="_blank">A Five Days International Level Online Faculty
                                                        Development
                                                        Program
                                                        on “Full
                                                        Stack Data
                                                        Science with Generative AI” was organized by Department of Computer
                                                        Science
                                                        Engineering -
                                                        Data Science from 19th to 23rd August 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Research_talk_session-30-08-2024.pdf"
                                                        target="_blank">A “Research Talk” was organised by Department of CIVIL
                                                        Engineering
                                                        in
                                                        Collaboration with
                                                        The Research & Development cell on 30th August 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Research_talk%20session-29-07-2024.pdf"
                                                        target="_blank">A “Research Talk” was organised by Department of CIVIL
                                                        Engineering
                                                        in
                                                        Collaboration with
                                                        The Research & Development cell on 29th July 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Leveraging%20AI%20Human%20Factors%20in%20Cyber%20Security.pdf"
                                                        target="_blank">A Five Day National Level Online Faculty Development
                                                        Programme on
                                                        “Leveraging
                                                        AI: Human
                                                        Factors in Cyber Security” was organized by Department of Computer
                                                        Science &
                                                        Engineering -
                                                        Cyber Security in Association with IEEE Student Branch from 08th to 12th
                                                        July
                                                        2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Research%20Talk_28.06.2024-min.pdf"
                                                        target="_blank">A “Research Talk” was organized by Department of Civil
                                                        Engineering
                                                        in
                                                        Collaboration with
                                                        Research & Development cell on 28th June 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Advances%20in%20Electron%20Device%20Technology%20for%20IoT%20and%20Communication.pdf"
                                                        target="_blank">A Three-days International Workshop on "Advances in
                                                        Electron
                                                        Device
                                                        Technology
                                                        for IoT
                                                        and Communication," in association with MITS IEEE Communication Society,
                                                        sponsored
                                                        by the
                                                        IEEE Communication Society, Hyderabad Section was organized by
                                                        Department of
                                                        Electronics &
                                                        Communication Engineering from 22nd to 24th April 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Latex%20Essentials%20and%20Practices.pdf"
                                                        target="_blank">A Five days International Level Online Workshop on
                                                        “Latex:
                                                        Essentials and
                                                        Practices” was
                                                        organized by Department of Electronics and Communication Engineering in
                                                        association
                                                        with
                                                        MITS – IEEE, ComSoc (Hybrid Mode) Institutions Innovation Council from
                                                        26th February
                                                        2024 to
                                                        01st March 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Impact%20of%20Emerging%20Technologies%20in%20AI-ML%20and%20Data%20Science.pdf"
                                                        target="_blank">A One Week Online National Level Faculty Development
                                                        Programme on
                                                        “Impact of
                                                        Emerging
                                                        Technologies in AI/ML and Data Science” was organized by Department of
                                                        Computer
                                                        Science &
                                                        Engineering In Association with Computer Society of India (CSI) from
                                                        26-02-2024 to
                                                        02-03-2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Emerging%20Tools%20&%20Techniques%20in%20Machine%20Learning%20and%20Data%20Science.pdf"
                                                        target="_blank">One Week Online International Faculty Development
                                                        Programme
                                                        on
                                                        “Emerging Tools &
                                                        Techniques in Machine Learning and Data Science“ was organized by
                                                        Department of CSE
                                                        in
                                                        association with Computer Society of India (CSI) from 5th to 10th
                                                        February 2024.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/Unveiling%20Emerging%20Trends%20in%20Artificial%20Intelligence%20and%20Data%20Renaissance.pdfhttps://mits.ac.in/assets/pdf/aids/Unveiling%20Emerging%20Trends%20in%20Artificial%20Intelligence%20and%20Data%20Renaissance.pdf"
                                                        target="_blank">A 5 Days International Level Online FDP on “Unveiling
                                                        Emerging
                                                        Trends in
                                                        Artificial
                                                        Intelligence and Data Renaissance” was organized by Department of
                                                        Computer Science &
                                                        Engineering - Artificial Intelligence during 19th to 23 February
                                                        2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/aids/SDC%20report%20with%20AI.pdf"
                                                        target="_blank">A Two-day Skill Development Training Program on "Mern
                                                        Stack
                                                        Web
                                                        Development" was
                                                        organized by Skill Development Cell in Association with Department of
                                                        Artificial
                                                        Intelligence From 01.04.2024 to 02.04.2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Data%20Science%20Using%20Python.pdf"
                                                        target="_blank">A Workshop on “Data Science Using Python” was organized
                                                        by
                                                        Department of
                                                        Computer
                                                        Science Engineering - Data Science in association with Brainovision
                                                        Solutions India
                                                        Private
                                                        Limited on 19th February 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Unlocking%20Industry%20Insights%20in%20Data%20Science.pdf"
                                                        target="_blank">A Five Days National Level Online FDP on "Unlocking
                                                        Industry
                                                        Insights in Data
                                                        Science"
                                                        was organized by Department of Computer Science and Engineering - Data
                                                        Science from
                                                        February
                                                        12th to 16th 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/Exploring%20the%20Quantum%20Frontier.pdf"
                                                        target="_blank">A Five Days FDP on “Exploring the Quantum Frontier: An
                                                        In-Depth
                                                        Investigation of
                                                        Quantum
                                                        Computing and its Revolutionary Applications” was organized by
                                                        Department of
                                                        Computer
                                                        Science & Technology from January 29th - February 2, 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Futuristic%20Trends%20of%20Language%20Learning%20Impact%20of%20Artificial%20Intelligence.pdf"
                                                        target="_blank">A Five Day Faculty Development Programme on "Futuristic
                                                        Trends of
                                                        Language
                                                        Learning:
                                                        Impact of AI on 21st Century Learners" was organized by Department of
                                                        English from
                                                        22nd to
                                                        26th January 2024.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Industry%20Grade%20JAVA%20%E2%80%93%20Integrating%20Testing%20Framework%20SonarQube%20with%20a%20Mini%20Project.pdf"
                                                        target="_blank">A Seven Days International online Faculty Development
                                                        Program on
                                                        Industry Grade
                                                        JAVA –
                                                        Integrating Testing Framework, SonarQube with a Mini Project was
                                                        organized By
                                                        Department of
                                                        Computer Science Engineering - Artificial Intelligence In Assocation
                                                        with Inspire
                                                        Softech
                                                        Solutions 27th September to 5th October 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/Python%20Programming-APSSDC.pdf"
                                                        target="_blank">A Six-day Skill Development Training Program on "Python
                                                        Programming"
                                                        was
                                                        organized by
                                                        Skill Development Center in Association with Department of Electrical &
                                                        Electronics
                                                        Engineering from 11.09.2023 to 16.09.2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/PLC%20Report.pdf" target="_blank">A
                                                        Six-day Skill Development Training Program on "Industrial
                                                        Automation with PLC"
                                                        was
                                                        organized by Skill Development Center in Association with Department of
                                                        Electrical &
                                                        Electronics Engineering from 04.09.2023 to 09.09.2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/Smart%20Grid%20and%20Integration%20of%20Distributed%20Generation.pdf"
                                                        target="_blank">A One Week Faculty Development Program on “Smart Grid
                                                        and
                                                        Integration of
                                                        Distributed
                                                        Generation” was organised by Department of Electrical & Electronics
                                                        Engineering from
                                                        28th
                                                        August to 01st September 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/Challenges%20Involving%20Size,%20Weight%20and%20Power%20SWaP%20in%20an%20UAV.pdf"
                                                        target="_blank">A Technical Seminar on “Challenges Involving Size,
                                                        Weight
                                                        and Power
                                                        (SWaP) in an
                                                        UAV”
                                                        was organized by Department of Electrical & Electronics Engineering In
                                                        Association
                                                        with DRDO
                                                        on 21st & 22nd August 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/PLC%20and%20SCADA.pdf" target="_blank">A
                                                        Five Day Faculty Development Program on "PLC and SCADA"
                                                        was
                                                        organised by
                                                        Department of
                                                        ECE & EEE From 01st to 05th August 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Engineering%20Research%20Application%20of%20Artificial%20Intelligence%20AI%20Machine%20Learning%20ML%20and%20Internet%20of%20Things%20IoT%20using%20MATLAB.pdf"
                                                        target="_blank">A Faculty Development Program on "Engineering Research
                                                        Application
                                                        of Artificial
                                                        Intelligence (AI) Machine Learning (ML) and Internet of Things (IoT)
                                                        using MATLAB"
                                                        was
                                                        organized by Department of Electronics and Communication Engineering
                                                        Sponsored by
                                                        IEEE
                                                        Communication Society, Hyderabad Section In Association with MITS IEEE
                                                        Communication
                                                        Society, MITS IEEE Student Branch & MathWorks was conducted from 20th
                                                        November to
                                                        24th
                                                        November 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/IEEE%20ComSoc%20FDP%20MITS%2020-24%20Nov%202023.pdf"
                                                        target="_blank">A Five days Faculty Development Program on “Engineering
                                                        Research
                                                        Application of
                                                        Artificial Intelligence (AI), Machine Learning (ML), and Internet of
                                                        Things (IoT)
                                                        using
                                                        MATLAB” Sponsored by IEEE Communication Society, Hyderabad Section on
                                                        20th to 24th
                                                        November
                                                        2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Report%20on%20FDP%20PLC%20&%20SCADA.pdf"
                                                        target="_blank">A Five Day Faculty Development Program on "PLC and
                                                        SCADA"
                                                        was
                                                        organised by
                                                        Department of
                                                        ECE & EEE From 01st to 05th August 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/assoc/Architectural%20Modelling%20Using%20REVIT.pdf"
                                                        target="_blank">A Five-day Skill Development Training Program on
                                                        "Architectural
                                                        Modelling Using
                                                        REVIT"
                                                        was organized by Skill Development Cell from 10th to 14th August
                                                        2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Recent%20Trends%20in%20Machine%20Learning%20and%20BigData.pdf"
                                                        target="_blank">A 5 Days Online Workshop on Recent Trends in Machine
                                                        Learning and
                                                        BigData in
                                                        association
                                                        with Computer Society of India from 24th to 31st May 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/27.%20Research%20Insights%20on%20Recent%20Revolutions%20and%20Evolutions%20in%20Information%20Technology.pdf"
                                                        target="_blank">One Week Virtual International FDP on "Research Insights
                                                        on
                                                        Recent
                                                        Revolutions
                                                        and
                                                        Evolutions in Information Technology" was organized by Department of
                                                        Computer
                                                        Science &
                                                        Technology from 12th to 17th June 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/Research%20Paper%20Writing%20Proposal%20Drafting%20and%20Patenting%20Strategies.pdf"
                                                        target="_blank">A Comprehensive Five-Day Online Faculty Development
                                                        Programme (FDP)
                                                        was
                                                        organized by
                                                        Department of Computer Science & Technology on "Research Paper Writing,
                                                        Proposal
                                                        Drafting,
                                                        and Patenting Strategies" from May 22nd to 27th, 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Advanced%20Approaches%20and%20Innovative%20Intricacies%20for%20Modern%20Language%20Classrooms-min.pdf"
                                                        target="_blank">A Five Day Faculty Development Programme on "Advanced
                                                        Approaches and
                                                        Innovative
                                                        Intricacies for Modern Language Classrooms" was organized by Department
                                                        of English
                                                        and
                                                        Foreign Languages from 26th to 30th June 2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Mathematics%20and%20Its%20Applications%20in%20Technology%20and%20Science-min.pdf"
                                                        target="_blank">A Five Day Faculty Development Programme on “Mathematics
                                                        and
                                                        Its
                                                        Applications in
                                                        Technology and Science” was organized by Department of Mathematics from
                                                        5th to 9th
                                                        June
                                                        2023.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/bsh/Computational%20Modelling%20of%20Materials.pdf"
                                                        target="_blank">A One Week Faculty Development Programme on
                                                        "Computational
                                                        Modelling
                                                        of
                                                        Materials”
                                                        (Online Mode) was organizd by Department of Physics from 08th to 12th
                                                        May, 2023.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Soft%20Computing%20Techniques%20for%20Civil%20Engineers-min.pdf"
                                                        target="_blank">A Faculty Development Program on "Soft Computing
                                                        Techniques
                                                        for
                                                        Civil Engineers”
                                                        was
                                                        organized by Department of Civil Engineering during 05th to 12nd
                                                        December 2022.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/event/Art%20and%20Painting.pdf" target="_blank">A
                                                        Five Day Workshop on "The Art of Patenting and Drafting"
                                                        was
                                                        organized by
                                                        Department
                                                        of Electronics and Communication Engineering during 25th - 29th April
                                                        2022.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Emerging%20Trends%20&%20Research%20Opportunities%20in%20Computer%20Science.pdf"
                                                        target="_blank">One Week Online International Faculty Development
                                                        Programme
                                                        on
                                                        "Emerging Trends
                                                        and
                                                        Research Opportunities in Computer Science" was organized by Department
                                                        of Computer
                                                        Science
                                                        & Engineering from 31st October to 5th November 2022.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/One%20Week%20Online%20Faculty%20Induction%20Workshop%20on%20Thrust%20Areas.pdf"
                                                        target="_blank">A One Week Online Faculty Induction Workshop on Thrust
                                                        Areas
                                                        Programme was
                                                        conducted
                                                        from 10-10-2022 to 15-10-2022 in virtual mode was organized by
                                                        Department of
                                                        Computer
                                                        Science and Computer Science and Engineering in association with
                                                        IEEE.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Recent%20Tools%20&%20Techniques%20for%20Data%20Science%20and%20Artificial%20Intelligence.pdf"
                                                        target="_blank">One Week Online Faculty Development Programme on "Recent
                                                        Tools &
                                                        Techniques for
                                                        Data
                                                        Science and Artificial Intelligence" was organized by Department of
                                                        Computer Science
                                                        &
                                                        Engineering from 19th to 25th September 2022.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/8.%20FDP%20Report%20(14.11.2022%20to%2018.11.2022).pdf"
                                                        target="_blank">A Five Day Online International Faculty Development
                                                        Programme on
                                                        "Emerging
                                                        Trends and
                                                        Technologies in Cyber Security" was organized by Department of Computer
                                                        Science &
                                                        Technology
                                                        from 14th to 18th November 2022.</a></li>

                                        <li><a href="https://mits.ac.in/assets/pdf/cst/8.%20FDP%20Report%20(14.11.2022%20to%2018.11.2022).pdf"
                                                        target="_blank">87. A Six days workshop on "Revit Architecture" for
                                                        B.Tech III Year Civil students organized by Department of Civil
                                                        Engineering and Collaboration with APSSDC on 17th March 2021.</a></li>

                                        <li><a href="https://mits.ac.in/assets/pdf/aids/APPLICATIONS%20OF%20STATISTICS%20IN%20ARTIFICIALINTELLIGENCE%20AND%20DATA%20SCIENCE.pdf"
                                                        target="_blank">A One Day Workshop On “Applications Of Statistics In
                                                        Artificial
                                                        Intelligence And
                                                        Data
                                                        Science” was organized by Department of AI & DS in association with
                                                        Department of
                                                        Mathematics on 20th October 2022.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/8.%20FDP%20Report%20(14.11.2022%20to%2018.11.2022).pdf"
                                                        target="_blank">A Five Day Online International Faculty Development
                                                        Programme on
                                                        "Emerging
                                                        Trends and
                                                        Technologies in Cyber Security" was organized by Department of Computer
                                                        Science &
                                                        Technology
                                                        from 14th to 18th November 2022.</a></li>
                                        <li><a href="#" target="_blank">A Six days workshop on "Revit Architecture" for B.Tech
                                                        III
                                                        Year
                                                        Civil students
                                                        organized
                                                        by Department of Civil Engineering and Collaboration with APSSDC on 17th
                                                        March 2021.
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/An%20Overview%20of%20Battery%20Management%20System%20(BMS)%20in%20Electric%20Vehicle%20(EV)%20Technology.pdf"
                                                        target="_blank">One-Day Workshop on “An Overview of Battery Management
                                                        System (BMS)
                                                        in Electric
                                                        Vehicle
                                                        (EV) Technology” was organized by Department of Electrical and
                                                        Electronics
                                                        Engineering on
                                                        4th December 2021.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/Report%20FDP%20AREGEVT-2021.pdf"
                                                        target="_blank">A Five-Day International Online Faculty Development
                                                        Program
                                                        (FDP) on
                                                        “Application of
                                                        Renewable Energy in the Growth of Electric Vehicle (EV) Technology
                                                        (AREGEVT-2021)”
                                                        was
                                                        organised by Department of Electrical and Electronics Engineering from
                                                        23rd to 27th
                                                        November
                                                        2021.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/FDP%20Report%20on%20AAIPIVSEE-2021.pdf"
                                                        target="_blank">A Five-Day International Online Faculty Development
                                                        Program
                                                        (FDP) on
                                                        "Application of
                                                        Artificial Intelligence (AI) in Electrical Engineering (EE) for The
                                                        Performance
                                                        Improvement
                                                        of Various Sectors (AAIPIVSEE-2021)", was organized by the Department of
                                                        Electrical
                                                        &
                                                        Electronics Engineering during 24th - 28th August 2021.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Workshop-Report_%20Upendra.pdf"
                                                        target="_blank">Two days Workshop on Modeling, Simulation, and
                                                        Fabrication
                                                        of
                                                        Emerging Electron
                                                        Devices
                                                        and Circuit was organized by the Department of Electronics and
                                                        Communication
                                                        Engineering on
                                                        28th & 29th September 2021.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Dynamic%20System%20Modelling%20and%20Signal%20Processing%20with%20MATLAB-Simulink.pdf"
                                                        target="_blank">A Three Days workshop on "Dynamic System Modelling and
                                                        Signal
                                                        Processing with
                                                        MATLAB /
                                                        Simulink" was organized by Department of Electronics & Communication
                                                        Engineering on
                                                        20th to
                                                        23rd April 2021.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Applications%20of%20Blockchain%20and%20Artificial%20Intelligence%20in%20Diverse%20Domain.pdf"
                                                        target="_blank">Five Day Workshop Report on "Applications Of Blockchain
                                                        And
                                                        Artificial
                                                        Intelligence In
                                                        Diverse Domain”was organized by Department of Computer Science &
                                                        Engineering on 21st
                                                        to 26th
                                                        October 2021.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cst/five%20days%20online%20fdp%20integration%20of%20advance%20technology-09th%20to%2013th%20August%202021.pdf"
                                                        target="_blank">A Five Days Online FDP on "Integration of Advanced
                                                        Technologies to
                                                        Industry 4.0"
                                                        was
                                                        organized by Department of Computer Science & Technology on 09th to 13th
                                                        August
                                                        2021.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/A%20Five-day%20Online%20Faculty%20Development%20Programme.pdf"
                                                        target="_blank">A Five Day Online Faculty Development Programme on Solar
                                                        Photovoltaic Systems :
                                                        Fundamentals and Challenges was organized by Department of Electrical
                                                        and
                                                        Electronics
                                                        Engineering from 20th - 24th July 2020.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Python%20&%20Infytq.pdf"
                                                        target="_blank">A 3 Days National Level Workshop on "Python Programming
                                                        For
                                                        InfyTQ
                                                        Certification"
                                                        organized by Dept.of CSE from 13th - 15th February 2020.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Advance%20Java%20Programming%20An%20Industry%20Perspective.pdf"
                                                        target="_blank">A Report on 2 Day Workshop on “Advance Java Programming,
                                                        An
                                                        Industry
                                                        Perspective” was
                                                        Organised by Department of CSE, on 23th & 24th December 2019.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Recent%20Trend%20in%20Cyber%20Security.pdf"
                                                        target="_blank">The Departments of ECE Madanapalle organized a TEQIP-II
                                                        and
                                                        IEEE-MITS Student
                                                        Branch
                                                        sponsored Workshop on “Recent Trends in Cyber Security” on 17th November
                                                        2018.</a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/VSSC-ISRO-min.pdf" target="_blank">A
                                                        Two-day National level workshop on “VSSC/ISRO’s FEASTSMT
                                                        FEA
                                                        Technology" was
                                                        organized
                                                        by the Department of Civil Engineering at MITS on 17 - 18 December
                                                        2018.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Microcontroller%20Programming%20using%20MSP-430.pdf"
                                                        target="_blank">Two Days Workshop on Microcontroller Programming using
                                                        MSP-430
                                                        organised by
                                                        Department
                                                        of Electronics & Communication Engineering in association with STARCOM &
                                                        TI
                                                        University
                                                        Program on 3rd & 4th March, 2017 under TEQIP-II.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/Programming%20-%20Problem%20Solving%20and%20Data%20Structure%20with%20E-Box%20Portal.pdf"
                                                        target="_blank">A Seven Day Training Programme on "Programming & Problem
                                                        Solving and
                                                        Data
                                                        Structure
                                                        with E-Box Portal" was organized by the Department of CSE from 20th to
                                                        27th July
                                                        2017.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/cse/IoTADC.pdf" target="_blank">One week
                                                        Training Programme on "IoT Application Development
                                                        in Cloud
                                                        Platform
                                                        (IoTADC)"
                                                        under TEQIP - II during 19th - 24th Sep 2016 was organized by Dept. of
                                                        CSE.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/MIMO%20Wireless%20Systems.pdf"
                                                        target="_blank">A Six Day Workshop on "Smart Antenna Design & Analysis
                                                        for
                                                        MIMO
                                                        Wireless
                                                        Systems"
                                                        during 19th to 24th SEP 2016 organized by Dept. of ECE and Sponsored by
                                                        TEQIP-II.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/VLSI%20DESIGN.pdf" target="_blank">A Six
                                                        Day Workshp on VLSI Design was organized by Department
                                                        of
                                                        Electronics &
                                                        Communication Engineering from 30/05/2016 to 04/06/2016.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/Recent%20Developments%20and%20Research%20Challenges%20in%20Distributed%20Generation%20and%20Microgrid.pdf"
                                                        target="_blank">A One Week National Level Workshop on "Recent
                                                        Developments
                                                        and
                                                        Research
                                                        Challenges in
                                                        Distributed Generation and Microgrid" by Dept. of EEE under TEQIP – II
                                                        during 13th –
                                                        17th
                                                        December 2016.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/eee/current%20trends%20in%20smart%20grid.pdf"
                                                        target="_blank">A Three-day Faculty Development Programme on “Current
                                                        Trends
                                                        in
                                                        Smart Grid” was
                                                        organized, in collaboration with IUCEE, under TEQIP-II from 3rd to 5th
                                                        June,
                                                        2013.</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/ece/Recent%20Advances%20in%20Nonvolatile%20Memory%20for%20High-end%20Applications.pdf"
                                                        target="_blank">A Three Day International Workshop on “Wireless
                                                        Networks”
                                                        held on
                                                        18th to 20th June 2013.</a></li>
                                </ul>
                        </div>
                </div>

        </div>


@endsection