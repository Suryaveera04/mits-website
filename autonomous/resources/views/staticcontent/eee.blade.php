@extends('layouts.app1')

@section('content')
    @php
        $deptTitle = 'Electrical & Electronics Engineering';
        $deptShort = 'EEE';

        $quickStats = [
            ['label' => 'Established', 'value' => '1998'],
            ['label' => 'Program', 'value' => 'B.Tech'],
            ['label' => 'Intake', 'value' => '60'],
            ['label' => 'Accreditation', 'value' => 'NBA Tier-I'],
        ];

        $primaryNav = [
            ['id' => 'overview', 'label' => 'Overview'],
            ['id' => 'programs', 'label' => 'Programs'],
            ['id' => 'faculty', 'label' => 'Faculty'],
            ['id' => 'research', 'label' => 'Research'],
            ['id' => 'student-life', 'label' => 'Student Life'],
            ['id' => 'resources', 'label' => 'Resources'],
            ['id' => 'contact', 'label' => 'Contact'],
        ];

        $aboutTabs = [
            ['id' => 'department', 'label' => 'Department'],
            ['id' => 'faculty-list', 'label' => 'Faculty List'],
            ['id' => 'bos', 'label' => 'BOS'],
            ['id' => 'iaab', 'label' => 'IAAB'],
            ['id' => 'pac', 'label' => 'PAC'],
            ['id' => 'dab', 'label' => 'DAB'],
            ['id' => 'newsletters', 'label' => 'News Letters'],
        ];

        $programCards = [
            [
                'title' => 'Under Graduate',
                'text' => 'B.Tech in Electrical & Electronics Engineering with focus areas such as power systems, control systems, power electronics, DSP, robotics, smart grids, and electric mobility.',
                'links' => [
                    ['label' => 'Course Syllabus', 'url' => '#'],
                    ['label' => 'Timetables', 'url' => '#tab113'],
                    ['label' => 'OBE Documents', 'url' => '#tab-19'],
                ]
            ],
            [
                'title' => 'Research & Innovation',
                'text' => 'The department supports funded research, journal publications, patents, consultancy, and student projects with industry-oriented outcomes.',
                'links' => [
                    ['label' => 'Research', 'url' => '#tab56'],
                    ['label' => 'Consultancy', 'url' => '#tab57'],
                    ['label' => 'Student Projects', 'url' => '#tab137'],
                ]
            ],
            [
                'title' => 'Student Development',
                'text' => 'Students engage through events, achievements, mentoring, placements, surveys, and hands-on academic support throughout the program.',
                'links' => [
                    ['label' => 'Events', 'url' => '#tab-14'],
                    ['label' => 'Placements', 'url' => '#tab-15'],
                    ['label' => 'Mentor & Mentee', 'url' => '#tab72'],
                ]
            ],
        ];

        $facultyMembers = [
            ['name' => 'Dr. Sanjay Kumar C. Gowre', 'role' => 'Professor & Head', 'qualification' => 'Ph.D.', 'email' => 'hod.eee@mits.ac.in'],
            ['name' => 'Dr. Faculty Member 2', 'role' => 'Professor', 'qualification' => 'Ph.D.', 'email' => 'faculty2@mits.ac.in'],
            ['name' => 'Dr. Faculty Member 3', 'role' => 'Associate Professor', 'qualification' => 'Ph.D.', 'email' => 'faculty3@mits.ac.in'],
            ['name' => 'Mr. Faculty Member 4', 'role' => 'Assistant Professor', 'qualification' => 'M.Tech., (Ph.D)', 'email' => 'faculty4@mits.ac.in'],
        ];

        $events = [
            ['title' => 'Technical Symposium', 'date' => 'Recent Activity', 'desc' => 'Department-level technical events, guest lectures, workshops, and symposiums for student and faculty development.'],
            ['title' => 'Industry Interaction', 'date' => 'Ongoing', 'desc' => 'Industrial visits, consultancy exposure, and skill-based engagement for industry readiness.'],
            ['title' => 'Research Activities', 'date' => 'Continuous', 'desc' => 'Research-driven culture with publications, patents, and externally funded work.'],
        ];

        $resourceCards = [
            ['title' => 'Stock Register', 'url' => asset('assets/pdf/stock-registers/EEE Stock Register.pdf'), 'type' => 'PDF'],
            ['title' => 'Faculty List 2024-25', 'url' => asset('assets/pdf/eee/EEE Faculty List AY 2024-25.pdf'), 'type' => 'PDF'],
            ['title' => 'Faculty List 2023-24', 'url' => asset('assets/pdf/eee/EEE Faculty List AY 2023-24.pdf'), 'type' => 'PDF'],
            ['title' => 'Faculty List 2022-23', 'url' => asset('assets/pdf/eee/EEE Faculty List AY 2022-23.pdf'), 'type' => 'PDF'],
            ['title' => 'Timetables', 'url' => '#tab113', 'type' => 'Section'],
            ['title' => 'Survey', 'url' => '#tab88', 'type' => 'Section'],
            ['title' => 'Publications', 'url' => '#tab-9', 'type' => 'Section'],
            ['title' => 'OBE', 'url' => '#tab-19', 'type' => 'Section'],
        ];

        $facilities = [
            'Well-equipped laboratories for Electrical Machines, Power Electronics, Control Systems, Networks, and Measurements.',
            'Classrooms, seminar support, and academic infrastructure for undergraduate learning.',
            'Support for projects, technical events, and department-level academic mentoring.',
        ];
    @endphp

    <style>
        :root {
            --mits-maroon: #7b1e2b;
            --mits-maroon-dark: #5d1520;
            --mits-gold: #c79b3b;
            --mits-gold-soft: #efe1bd;
            --mits-cream: #f7f3ee;
            --mits-white: #ffffff;
            --mits-text: #2d2a26;
            --mits-muted: #6e665f;
            --mits-border: #e5d8c7;
            --mits-shadow: 0 10px 30px rgba(71, 33, 33, 0.08);
            --radius: 18px;
        }

        .eee-page {
            background: var(--mits-cream);
            color: var(--mits-text);
        }

        .eee-container {
            width: min(1200px, 92%);
            margin: 0 auto;
        }

        .eee-hero {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(123, 30, 43, .92), rgba(93, 21, 32, .94)),
                url('{{ asset('uploads/departments/EEE.png') }}') center/cover no-repeat;
            color: #fff;
            padding: 72px 0 56px;
        }

        .eee-hero::after {
            content: "";
            position: absolute;
            inset: auto 0 0 0;
            height: 100px;
            background: linear-gradient(to top, var(--mits-cream), transparent);
        }

        .eee-hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1.3fr .8fr;
            gap: 32px;
            align-items: end;
        }

        .eee-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            font-size: 14px;
            margin-bottom: 18px;
        }

        .eee-title {
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 1.12;
            margin-bottom: 14px;
            font-weight: 700;
        }

        .eee-subtitle {
            max-width: 760px;
            font-size: 16px;
            line-height: 1.8;
            color: rgba(255, 255, 255, .88);
        }

        .eee-stat-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .eee-stat {
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 16px;
            padding: 18px;
            backdrop-filter: blur(4px);
        }

        .eee-stat span {
            display: block;
            font-size: 13px;
            color: rgba(255, 255, 255, .75);
            margin-bottom: 6px;
        }

        .eee-stat strong {
            font-size: 18px;
            font-weight: 700;
        }

        .eee-nav-wrap {
            position: sticky;
            top: 0;
            z-index: 99;
            background: #fff;
            border-bottom: 1px solid var(--mits-border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, .03);
        }

        .eee-nav {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            white-space: nowrap;
            padding: 14px 0;
            scrollbar-width: thin;
        }

        .eee-nav a {
            text-decoration: none;
            color: var(--mits-maroon);
            border: 1px solid rgba(123, 30, 43, .15);
            background: #fff;
            padding: 10px 16px;
            border-radius: 999px;
            font-weight: 600;
            transition: .25s ease;
        }

        .eee-nav a:hover,
        .eee-nav a.active {
            background: var(--mits-maroon);
            color: #fff;
            border-color: var(--mits-maroon);
        }

        .eee-section {
            padding: 56px 0;
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .section-kicker {
            color: var(--mits-maroon);
            font-size: 13px;
            letter-spacing: .14em;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: clamp(1.65rem, 2.6vw, 2.35rem);
            color: var(--mits-text);
            margin: 0;
            line-height: 1.2;
        }

        .section-desc {
            color: var(--mits-muted);
            max-width: 720px;
            line-height: 1.8;
            margin-top: 10px;
        }

        .about-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 28px;
            align-items: start;
        }

        .subnav-card,
        .content-card,
        .vision-card,
        .info-card,
        .faculty-card,
        .event-card,
        .resource-card,
        .contact-card {
            background: var(--mits-white);
            border: 1px solid var(--mits-border);
            border-radius: var(--radius);
            box-shadow: var(--mits-shadow);
        }

        .subnav-card {
            padding: 18px;
            position: sticky;
            top: 84px;
        }

        .subnav-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .subnav-list li+li {
            margin-top: 10px;
        }

        .subnav-list a {
            display: block;
            text-decoration: none;
            color: var(--mits-text);
            background: #faf8f5;
            border: 1px solid #efe7dc;
            padding: 12px 14px;
            border-radius: 12px;
            font-weight: 600;
            transition: .25s ease;
        }

        .subnav-list a:hover,
        .subnav-list a.active {
            background: var(--mits-gold-soft);
            color: var(--mits-maroon-dark);
            border-color: #e0c98d;
        }

        .content-card {
            padding: 28px;
        }

        .content-card p {
            color: var(--mits-muted);
            line-height: 1.9;
            margin-bottom: 16px;
            text-align: justify;
        }

        .vision-mission {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            margin-top: 26px;
        }

        .vision-card {
            padding: 24px;
            border-top: 4px solid var(--mits-gold);
        }

        .vision-card h3 {
            color: var(--mits-maroon);
            margin-bottom: 14px;
            font-size: 1.25rem;
        }

        .program-grid,
        .faculty-grid,
        .event-grid,
        .resource-grid,
        .facility-grid {
            display: grid;
            gap: 22px;
        }

        .program-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .info-card {
            padding: 26px;
        }

        .info-card h3 {
            color: var(--mits-maroon);
            margin-bottom: 12px;
            font-size: 1.2rem;
        }

        .info-card p {
            color: var(--mits-muted);
            line-height: 1.8;
            margin-bottom: 14px;
        }

        .inline-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .inline-links a {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: var(--mits-maroon);
            background: #fbf7f1;
            border: 1px solid #eadbc6;
            padding: 9px 13px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
        }

        .faculty-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .faculty-card {
            padding: 22px;
        }

        .faculty-card h4 {
            margin: 0 0 8px;
            color: var(--mits-maroon);
            font-size: 1.08rem;
        }

        .faculty-card p {
            margin: 0 0 6px;
            color: var(--mits-muted);
            line-height: 1.6;
        }

        .faculty-card a {
            color: var(--mits-maroon-dark);
            text-decoration: none;
            font-weight: 600;
            word-break: break-word;
        }

        .event-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .event-card {
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .event-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--mits-maroon), var(--mits-gold));
        }

        .event-meta {
            color: var(--mits-gold);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .event-card h4 {
            margin: 0 0 10px;
            color: var(--mits-maroon);
        }

        .event-card p {
            margin: 0;
            color: var(--mits-muted);
            line-height: 1.8;
        }

        .resource-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .resource-card {
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 190px;
        }

        .resource-type {
            display: inline-block;
            align-self: flex-start;
            margin-bottom: 14px;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--mits-gold-soft);
            color: var(--mits-maroon-dark);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .resource-card h4 {
            margin-bottom: 16px;
            color: var(--mits-text);
            font-size: 1.04rem;
            line-height: 1.5;
        }

        .resource-card a {
            text-decoration: none;
            color: var(--mits-maroon);
            font-weight: 700;
        }

        .facility-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .facility-item {
            background: #fff;
            border: 1px solid var(--mits-border);
            border-radius: 16px;
            padding: 22px;
            box-shadow: var(--mits-shadow);
            color: var(--mits-muted);
            line-height: 1.8;
        }

        .contact-card {
            padding: 32px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }

        .contact-block h4 {
            color: var(--mits-maroon);
            margin-bottom: 14px;
        }

        .contact-block p,
        .contact-block a {
            color: var(--mits-muted);
            line-height: 1.85;
            text-decoration: none;
        }

        .contact-highlight {
            background: linear-gradient(135deg, #fcfaf6, #f5ecdf);
            border: 1px solid #eadbc6;
            border-radius: 16px;
            padding: 22px;
        }

        @media (max-width: 1100px) {

            .program-grid,
            .event-grid,
            .resource-grid,
            .faculty-grid,
            .facility-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 900px) {

            .eee-hero-grid,
            .about-layout,
            .contact-card {
                grid-template-columns: 1fr;
            }

            .vision-mission {
                grid-template-columns: 1fr;
            }

            .subnav-card {
                position: static;
            }
        }

        @media (max-width: 640px) {

            .program-grid,
            .event-grid,
            .resource-grid,
            .faculty-grid,
            .facility-grid,
            .eee-stat-grid {
                grid-template-columns: 1fr;
            }

            .eee-hero {
                padding: 54px 0 44px;
            }

            .content-card,
            .info-card,
            .faculty-card,
            .event-card,
            .resource-card,
            .contact-card {
                padding: 20px;
            }
        }
    </style>

    <div class="eee-page">

        <section class="eee-hero">
            <div class="eee-container">
                <div class="eee-hero-grid">
                    <div>
                        <div class="eee-badge">{{ $deptShort }} Department • MITS</div>
                        <h1 class="eee-title">{{ $deptTitle }}</h1>
                        <p class="eee-subtitle">
                            The Department of Electrical & Electronics Engineering was established in 1998 and offers an
                            undergraduate program with a strong academic foundation in power systems, control systems, power
                            electronics, DSP, robotics, renewable energy, smart grids, and electric vehicles.
                        </p>
                    </div>

                    <div class="eee-stat-grid">
                        @foreach($quickStats as $stat)
                            <div class="eee-stat">
                                <span>{{ $stat['label'] }}</span>
                                <strong>{{ $stat['value'] }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <div class="eee-nav-wrap">
            <div class="eee-container">
                <nav class="eee-nav" id="eeeNav">
                    @foreach($primaryNav as $item)
                        <a href="#{{ $item['id'] }}" class="{{ $loop->first ? 'active' : '' }}">{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            </div>
        </div>

        <section class="eee-section" id="overview">
            <div class="eee-container">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Department</div>
                        <h2 class="section-title">Overview and academic profile</h2>
                        <p class="section-desc">
                            The page is reorganized to make department information easier to scan while preserving the
                            institutional tone and content categories already used across MITS department pages.
                        </p>
                    </div>
                </div>

                <div class="about-layout">
                    <aside class="subnav-card">
                        <ul class="subnav-list">
                            @foreach($aboutTabs as $tab)
                                <li>
                                    <a href="#{{ $tab['id'] }}"
                                        class="{{ $loop->first ? 'active' : '' }}">{{ $tab['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>

                    <div>
                        <div class="content-card" id="department">
                            <h3 class="section-title" style="font-size:1.55rem; margin-bottom:16px;">About the Department
                            </h3>

                            <p>
                                The Department of Electrical and Electronics Engineering was established in the year 1998
                                and has been playing a vital role in producing value-based professionals. The department
                                offers an undergraduate program in Electrical and Electronics Engineering with an intake of
                                60 to serve the growing needs of technical education and innovation.
                            </p>

                            <p>
                                The academic areas include Power Systems, Control Systems, Power Electronics, Digital Signal
                                Processing, Robotics & Drones, Renewable Power Generation, Smart Grids, and Electric &
                                Hybrid Vehicles. The program has been continuously accredited and re-accredited by NBA,
                                including Tier-I accreditation.
                            </p>

                            <p>
                                The department regularly conducts seminars, guest lectures, workshops, and technical
                                symposiums. It also promotes research culture, funded projects, publications, patents,
                                consultancy, and student engagement with emerging technologies.
                            </p>

                            <div class="vision-mission">
                                <div class="vision-card">
                                    <h3>Vision</h3>
                                    <p style="margin-bottom:0;">
                                        To become a department recognized for quality education, research proficiency, and
                                        ethics in Electrical and Electronics Engineering, while preparing students to
                                        address the challenges of society.
                                    </p>
                                </div>

                                <div class="vision-card">
                                    <h3>Mission</h3>
                                    <p>M1: To impart quality education and academic advancement for producing engineers with
                                        scientific temperament and moral values.</p>
                                    <p>M2: To create and strengthen research culture with commitment so industries can
                                        benefit from research outputs.</p>
                                    <p style="margin-bottom:0;">M3: To enhance technical dexterity so students can provide
                                        suitable solutions in their domain for the welfare of society.</p>
                                </div>
                            </div>
                        </div>

                        <div class="content-card" id="faculty-list" style="margin-top:22px;">
                            <h3 class="section-title" style="font-size:1.45rem; margin-bottom:16px;">Faculty List</h3>
                            <div class="inline-links">
                                <a href="{{ asset('assets/pdf/eee/EEE Faculty List AY 2024-25.pdf') }}" target="_blank">AY
                                    2024-25</a>
                                <a href="{{ asset('assets/pdf/eee/EEE Faculty List AY 2023-24.pdf') }}" target="_blank">AY
                                    2023-24</a>
                                <a href="{{ asset('assets/pdf/eee/EEE Faculty List AY 2022-23.pdf') }}" target="_blank">AY
                                    2022-23</a>
                            </div>
                        </div>

                        <div class="content-card" id="bos" style="margin-top:22px;">
                            <h3 class="section-title" style="font-size:1.45rem; margin-bottom:16px;">Board of Studies</h3>
                            <p>Place year-wise BOS documents or linked PDF records here.</p>
                        </div>

                        <div class="content-card" id="iaab" style="margin-top:22px;">
                            <h3 class="section-title" style="font-size:1.45rem; margin-bottom:16px;">Industry Alumni
                                Advisory Board</h3>
                            <p>Place IAAB proceedings, annual advisory records, or PDF archives here.</p>
                        </div>

                        <div class="content-card" id="pac" style="margin-top:22px;">
                            <h3 class="section-title" style="font-size:1.45rem; margin-bottom:16px;">Program Assessment
                                Committee</h3>
                            <p>Use this section for year-wise PAC details, outcome review records, and academic quality
                                documents.</p>
                        </div>

                        <div class="content-card" id="dab" style="margin-top:22px;">
                            <h3 class="section-title" style="font-size:1.45rem; margin-bottom:16px;">Department Advisory
                                Board</h3>
                            <p>Use this area for DAB members, meetings, reports, and department-level strategic academic
                                planning documents.</p>
                        </div>

                        <div class="content-card" id="newsletters" style="margin-top:22px;">
                            <h3 class="section-title" style="font-size:1.45rem; margin-bottom:16px;">News Letters</h3>
                            <p>Use card blocks or year-wise document chips to publish departmental newsletters in a cleaner
                                archive format.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="eee-section" id="programs">
            <div class="eee-container">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Academics</div>
                        <h2 class="section-title">Programs and learning pathways</h2>
                        <p class="section-desc">
                            The department offers an undergraduate program and academic support areas that can be grouped
                            into curriculum, outcomes, schedules, mentoring, and project work for easier access.
                        </p>
                    </div>
                </div>

                <div class="program-grid">
                    @foreach($programCards as $card)
                        <div class="info-card">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['text'] }}</p>

                            <div class="inline-links">
                                @foreach($card['links'] as $link)
                                    <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="eee-section" id="faculty">
            <div class="eee-container">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">People</div>
                        <h2 class="section-title">Faculty and academic leadership</h2>
                        <p class="section-desc">
                            Faculty information is better presented in responsive profile cards rather than buried within
                            large tab panels or long unstructured lists.
                        </p>
                    </div>
                </div>

                <div class="faculty-grid">
                    @foreach($facultyMembers as $faculty)
                        <div class="faculty-card">
                            <h4>{{ $faculty['name'] }}</h4>
                            <p>{{ $faculty['role'] }}</p>
                            <p>{{ $faculty['qualification'] }}</p>
                            <a href="mailto:{{ $faculty['email'] }}">{{ $faculty['email'] }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="eee-section" id="research">
            <div class="eee-container">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Research</div>
                        <h2 class="section-title">Research, consultancy, and scholarly output</h2>
                        <p class="section-desc">
                            The current department content includes research, consultancy, publications, and
                            project-oriented academic work, so these should sit together in one focused block rather than
                            being scattered as isolated tabs.
                        </p>
                    </div>
                </div>

                <div class="program-grid">
                    <div class="info-card">
                        <h3>Research</h3>
                        <p>Highlight funded projects, doctoral support, laboratory-driven research, patents, and innovation
                            clusters in electrical engineering domains.</p>
                        <div class="inline-links">
                            <a href="#tab56">View Research</a>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3>Consultancy</h3>
                        <p>Use this section for consultancy assignments, technical services, industry projects, and
                            collaborations with external organizations.</p>
                        <div class="inline-links">
                            <a href="#tab57">View Consultancy</a>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3>Publications</h3>
                        <p>Organize publications year-wise with filters for journals, conferences, patents, and faculty
                            research contributions.</p>
                        <div class="inline-links">
                            <a href="#tab-9">View Publications</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="eee-section" id="student-life">
            <div class="eee-container">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Student life</div>
                        <h2 class="section-title">Events, achievements, mentoring, and placements</h2>
                        <p class="section-desc">
                            Student-facing information is easier to discover when events, achievements, placements,
                            mentoring, and projects are presented as a dedicated section rather than scattered among many
                            tabs.
                        </p>
                    </div>
                </div>

                <div class="event-grid">
                    @foreach($events as $event)
                        <div class="event-card">
                            <div class="event-meta">{{ $event['date'] }}</div>
                            <h4>{{ $event['title'] }}</h4>
                            <p>{{ $event['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="program-grid" style="margin-top:22px;">
                    <div class="info-card">
                        <h3>Achievements</h3>
                        <p>Group student and faculty achievements by academic year for better scanning and archival clarity.
                        </p>
                        <div class="inline-links">
                            <a href="#tab-8">Open Achievements</a>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3>Mentor & Mentee</h3>
                        <p>Publish mentor allocation, mentoring workflows, and academic guidance records with simple yearly
                            filters.</p>
                        <div class="inline-links">
                            <a href="#tab72">Open Mentoring</a>
                        </div>
                    </div>

                    <div class="info-card">
                        <h3>Placements</h3>
                        <p>Show placement reports, recruiting companies, internships, and outcome highlights in one
                            outcome-driven block.</p>
                        <div class="inline-links">
                            <a href="#tab-15">Open Placements</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="eee-section" id="resources">
            <div class="eee-container">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Resources</div>
                        <h2 class="section-title">Documents, facilities, and academic access</h2>
                        <p class="section-desc">
                            The current site includes many PDFs and utility pages, which are better handled as document
                            cards and grouped access panels instead of mixed navigation items.
                        </p>
                    </div>
                </div>

                <div class="resource-grid">
                    @foreach($resourceCards as $resource)
                        <div class="resource-card">
                            <div>
                                <span class="resource-type">{{ $resource['type'] }}</span>
                                <h4>{{ $resource['title'] }}</h4>
                            </div>
                            <a href="{{ $resource['url'] }}" @if(Str::startsWith($resource['url'], ['http', '/']))
                            target="_blank" @endif>
                                Open Resource
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="section-head" style="margin-top:38px;">
                    <div>
                        <div class="section-kicker">Infrastructure</div>
                        <h2 class="section-title">Facilities</h2>
                    </div>
                </div>

                <div class="facility-grid">
                    @foreach($facilities as $facility)
                        <div class="facility-item">{{ $facility }}</div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="eee-section" id="contact">
            <div class="eee-container">
                <div class="section-head">
                    <div>
                        <div class="section-kicker">Contact</div>
                        <h2 class="section-title">Department contact details</h2>
                        <p class="section-desc">
                            MITS department pages include formal institutional contact details, so the redesigned page keeps
                            that information in a more readable two-column layout.
                        </p>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="contact-block">
                        <h4>Head of the Department</h4>
                        <p><strong>Dr. Sanjay Kumar C. Gowre</strong></p>
                        <p>Professor & Head, Department of Electrical & Electronics Engineering</p>
                        <p>
                            Madanapalle Institute of Technology & Science<br>
                            Deemed to be University<br>
                            Madanapalle-Kadiri Road, Angallu<br>
                            Madanapalle, Andhra Pradesh, India
                        </p>
                        <p>
                            Phone: +91-9160020781 / +91-8571-280255
                        </p>
                        <p>
                            Email: <a href="mailto:hod.eee@mits.ac.in">hod.eee@mits.ac.in</a>
                        </p>
                    </div>

                    <div class="contact-highlight">
                        <h4 style="color:var(--mits-maroon); margin-bottom:12px;">Department focus areas</h4>
                        <p style="color:var(--mits-muted); line-height:1.85; margin-bottom:10px;">
                            Power Systems, Control Systems, Power Electronics, Digital Signal Processing, Robotics & Drones,
                            Renewable Energy, Smart Grids, and Electric & Hybrid Vehicles.
                        </p>
                        <p style="color:var(--mits-muted); line-height:1.85; margin-bottom:0;">
                            This redesigned layout is intended to improve content discoverability while preserving the
                            institutional tone and academic emphasis used across MITS departmental pages.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navLinks = document.querySelectorAll('#eeeNav a');
            const sections = document.querySelectorAll('.eee-section');

            function setActiveLink() {
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 130;
                    if (window.scrollY >= sectionTop) {
                        current = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + current) {
                        link.classList.add('active');
                    }
                });
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function () {
                    navLinks.forEach(item => item.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            window.addEventListener('scroll', setActiveLink);
            setActiveLink();
        });
    </script>
@endsection