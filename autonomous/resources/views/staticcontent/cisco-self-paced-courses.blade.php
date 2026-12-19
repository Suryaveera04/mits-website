@extends('layouts.app1')
@section('content')

        <style>
                /* =========================================================
               MITS - Cisco Networking Academy
               Self-Paced Courses
               8-Column Version
               ========================================================= */

                .mits-cisco-section {
                        --mits-blue: #002147;
                        --mits-blue-light: #0d6efd;
                        --mits-gold: #fdb913;
                        --mits-bg: #f5f7fb;
                        --mits-border: #e4e9f0;
                        --mits-text: #263238;
                        --mits-muted: #687582;

                        font-family: "Poppins", "Segoe UI", Arial, sans-serif;
                        background: var(--mits-bg);
                        padding: 45px 0;
                        color: var(--mits-text);
                }

                .mits-cisco-container {
                        width: 96%;
                        max-width: 1800px;
                        margin: 0 auto;
                }

                /* ================================
               HEADER
               ================================ */

                .mits-cisco-header {
                        background: linear-gradient(135deg, var(--mits-blue), #06396d);
                        border-radius: 14px 14px 0 0;
                        padding: 30px 35px;
                        position: relative;
                        overflow: hidden;
                        color: #fff;
                }

                .mits-cisco-header::after {
                        content: "";
                        position: absolute;
                        width: 180px;
                        height: 180px;
                        right: -50px;
                        top: -70px;
                        border-radius: 50%;
                        background: rgba(253, 185, 19, 0.14);
                }

                .mits-cisco-header h2 {
                        margin: 0 0 8px;
                        font-size: 28px;
                        font-weight: 700;
                        position: relative;
                        z-index: 2;
                }

                .mits-cisco-header h2 span {
                        color: var(--mits-gold);
                }

                .mits-cisco-header p {
                        margin: 0;
                        font-size: 15px;
                        color: #fff !important;
                        opacity: 0.95;
                        position: relative;
                        z-index: 2;
                }

                .mits-course-deadline {
                        display: inline-block;
                        margin-top: 16px;
                        background: var(--mits-gold);
                        color: #111;
                        padding: 7px 15px;
                        border-radius: 25px;
                        font-size: 13px;
                        font-weight: 700;
                        position: relative;
                        z-index: 2;
                }

                /* ================================
               TABLE WRAPPER
               ================================ */

                .mits-cisco-table-wrapper {
                        background: #fff;
                        border-radius: 0 0 14px 14px;
                        box-shadow: 0 8px 30px rgba(0, 33, 71, 0.08);
                        overflow: hidden;
                }

                .mits-cisco-scroll {
                        overflow-x: auto;
                        -webkit-overflow-scrolling: touch;
                }

                .mits-cisco-table {
                        width: 100%;
                        min-width: 1450px;
                        border-collapse: separate;
                        border-spacing: 0;
                        font-size: 14px;
                }

                /* ================================
               TABLE HEADER
               ================================ */

                .mits-cisco-table thead th {
                        background: var(--mits-blue);
                        color: #fff;
                        padding: 16px 13px;
                        font-size: 13px;
                        font-weight: 600;
                        text-align: left;
                        vertical-align: middle;
                        border-right: 1px solid rgba(255, 255, 255, 0.12);
                        white-space: nowrap;
                }

                .mits-cisco-table thead th:first-child {
                        text-align: center;
                }

                .mits-cisco-table thead th:last-child {
                        border-right: none;
                }

                /* ================================
               TABLE BODY
               ================================ */

                .mits-cisco-table tbody td {
                        padding: 17px 13px;
                        border-bottom: 1px solid var(--mits-border);
                        vertical-align: top;
                        line-height: 1.55;
                        background: #fff;
                }

                .mits-cisco-table tbody tr:nth-child(even) td {
                        background: #fbfcfe;
                }

                .mits-cisco-table tbody tr:hover td {
                        background: #f2f7fd;
                }

                .mits-cisco-table tbody tr:last-child td {
                        border-bottom: none;
                }

                /* Serial Number */

                .mits-sno {
                        width: 50px;
                        min-width: 50px;
                        text-align: center !important;
                        font-weight: 700;
                        color: var(--mits-blue);
                }

                /* Domain */

                .mits-domain {
                        min-width: 150px;
                }

                .mits-domain-badge {
                        display: inline-block;
                        background: #eaf2fb;
                        color: var(--mits-blue);
                        border: 1px solid #d5e3f2;
                        padding: 5px 10px;
                        border-radius: 20px;
                        font-size: 12px;
                        font-weight: 600;
                        line-height: 1.3;
                }

                /* Course Name */

                .mits-course-name {
                        min-width: 230px;
                        font-weight: 700;
                        color: var(--mits-blue);
                        font-size: 14px;
                }

                /* Duration */

                .mits-duration {
                        min-width: 100px;
                        white-space: nowrap;
                        font-weight: 600;
                }

                /* Level */

                .mits-level {
                        display: inline-block;
                        padding: 5px 10px;
                        border-radius: 20px;
                        font-size: 12px;
                        font-weight: 600;
                        white-space: nowrap;
                }

                .mits-level-beginner {
                        background: #edf6ff;
                        color: #1769aa;
                }

                .mits-level-intermediate {
                        background: #fff5dd;
                        color: #9a6800;
                }

                /* Learning Type */

                .mits-learning {
                        min-width: 105px;
                        white-space: nowrap;
                        color: var(--mits-muted);
                        font-weight: 500;
                }

                /* Achievement */

                .mits-achievement {
                        min-width: 430px;
                        max-width: 650px;
                        color: #4c5965;
                        font-size: 13px;
                }

                /* Enrollment */

                .mits-enroll-cell {
                        min-width: 145px;
                        white-space: nowrap;
                }

                .mits-enroll {
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 7px;
                        background: var(--mits-blue);
                        color: #fff !important;
                        padding: 9px 15px;
                        border-radius: 6px;
                        text-decoration: none !important;
                        font-size: 12px;
                        font-weight: 700;
                        white-space: nowrap;
                        transition: all 0.25s ease;
                        border: 1px solid var(--mits-blue);
                }

                .mits-enroll:hover {
                        background: var(--mits-gold);
                        border-color: var(--mits-gold);
                        color: #111 !important;
                        transform: translateY(-1px);
                        box-shadow: 0 4px 10px rgba(0, 33, 71, 0.15);
                }

                .mits-enroll i {
                        font-size: 11px;
                }

                /* ================================
               FOOTER NOTE
               ================================ */

                .mits-cisco-note {
                        padding: 18px 22px;
                        background: #fff;
                        border-top: 1px solid var(--mits-border);
                        color: var(--mits-muted);
                        font-size: 13px;
                        line-height: 1.6;
                }

                .mits-cisco-note strong {
                        color: var(--mits-blue);
                }

                /* ================================
               MOBILE
               ================================ */

                @media (max-width: 767px) {

                        .mits-cisco-section {
                                padding: 25px 0;
                        }

                        .mits-cisco-container {
                                width: 96%;
                        }

                        .mits-cisco-header {
                                padding: 23px 20px;
                        }

                        .mits-cisco-header h2 {
                                font-size: 21px;
                        }

                        .mits-cisco-header p {
                                font-size: 13px;
                        }

                        .mits-course-deadline {
                                font-size: 11px;
                        }

                        .mits-cisco-table {
                                min-width: 1400px;
                        }
                }
        </style>


        <section class="mits-cisco-section">

                <div class="mits-cisco-container">

                        <!-- =====================================================
                     HEADER
                     ===================================================== -->

                        <div class="mits-cisco-header">

                                <h2>
                                        MITS - <span>Cisco Networking Academy</span>
                                </h2>

                                <p>
                                        Self-Paced Courses – Learn at your own pace and build
                                        industry-relevant digital and technical skills.
                                </p>

                                <div class="mits-course-deadline">
                                        <i class="fa fa-calendar"></i>
                                        Last Date to Complete Courses: 31st October 2026
                                </div>

                        </div>


                        <!-- =====================================================
                     TABLE
                     EXACTLY 8 COLUMNS
                     ===================================================== -->

                        <div class="mits-cisco-table-wrapper">

                                <div class="mits-cisco-scroll">

                                        <table class="mits-cisco-table">

                                                <thead>
                                                        <tr>
                                                                <th>S.No.</th>
                                                                <th>Domain</th>
                                                                <th>Name of the Course</th>
                                                                <th>Duration</th>
                                                                <th>Level</th>
                                                                <th>Learning Type</th>
                                                                <th>Achievements Badge and Certifications</th>
                                                                <th>Self Enrollment Link</th>
                                                        </tr>
                                                </thead>

                                                <tbody>

                                                        <!-- 1 -->
                                                        <tr>
                                                                <td class="mits-sno">1</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                AI &amp; Data Science
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Introduction to Data Science
                                                                </td>

                                                                <td class="mits-duration">
                                                                        6 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Cisco verifies the earner of this badge successfully
                                                                        completed the Introduction to Data Science course.
                                                                        The holder has a broad understanding of Data Analytics,
                                                                        Data Engineering, Data Science and AI/ML related job
                                                                        functions.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/introduction-data-science?courseLang=en-US&instance_id=9b3d3434-3679-4626-9d39-1cc8084de60a"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 2 -->
                                                        <tr>
                                                                <td class="mits-sno">2</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                AI &amp; Data Science
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Introduction to Modern AI
                                                                </td>

                                                                <td class="mits-duration">
                                                                        6 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Cisco verifies successful completion of the
                                                                        Introduction to Modern AI course. Learners practice
                                                                        AI-enabled features, prompting chatbots and understand
                                                                        fundamentals of how AI models work.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/introduction-to-modern-ai?courseLang=en-US&instance_id=4d65b373-8f64-46de-b15e-d8aaf4749ae9"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 3 -->
                                                        <tr>
                                                                <td class="mits-sno">3</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                AI &amp; Data Science
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        AI Fundamentals: Foundations for Understanding AI
                                                                </td>

                                                                <td class="mits-duration">
                                                                        9 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Cisco, in collaboration with IBM SkillsBuild,
                                                                        verifies successful completion. Covers AI forms,
                                                                        data types, machine learning, neural networks,
                                                                        deep learning and ethical implications.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/ibm-foundations-understanding-ai?courseLang=en-US&instance_id=e96bc709-3618-4b38-8bc6-51df82a3295c"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 4 -->
                                                        <tr>
                                                                <td class="mits-sno">4</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                AI &amp; Data Science
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        AI Fundamentals: Language and Vision in AI
                                                                </td>

                                                                <td class="mits-duration">
                                                                        10 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Cisco, in collaboration with IBM SkillsBuild,
                                                                        verifies successful completion. Covers AI processing
                                                                        of language and images, intelligent agents,
                                                                        generative AI and ethical and social implications.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/ibm-language-vision-ai?courseLang=en-US&instance_id=65e37781-5073-4e0d-b021-a516bab6b711"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 5 -->
                                                        <tr>
                                                                <td class="mits-sno">5</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                AI &amp; Data Science
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Data Analytics Essentials
                                                                </td>

                                                                <td class="mits-duration">
                                                                        30 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Cisco verifies successful completion. Covers the
                                                                        data analytics process, data characteristics,
                                                                        transformation, statistical and data preparation
                                                                        techniques, Excel, SQL and Tableau.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/data-analytics-essentials?courseLang=en-US&instance_id=d00b8eee-bdbb-47f2-ae3b-147cf5b5ff79"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 6 -->
                                                        <tr>
                                                                <td class="mits-sno">6</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                AI &amp; Data Science
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Data Science Essentials with Python
                                                                </td>

                                                                <td class="mits-duration">
                                                                        40 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Cisco verifies successful completion. Learners use
                                                                        Python and industry-standard libraries to explore,
                                                                        visualize and model data and communicate insights
                                                                        through guided projects.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/data-science-essentials-with-python?courseLang=en-US&instance_id=37e16b92-ab9c-4cb3-bcc3-e00266a46f7d"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 7 -->
                                                        <tr>
                                                                <td class="mits-sno">7</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Cybersecurity
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Introduction to Cybersecurity
                                                                </td>

                                                                <td class="mits-duration">
                                                                        6 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Introductory knowledge of cybersecurity, global
                                                                        implications of cyber threats, vulnerabilities,
                                                                        threat detection and defense, and cybersecurity
                                                                        career opportunities.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/introduction-to-cybersecurity?courseLang=en-US&instance_id=c2fb8382-e31a-46ef-b413-f171871b472b"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 8 -->
                                                        <tr>
                                                                <td class="mits-sno">8</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Cybersecurity
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Cyber Threat Management
                                                                </td>

                                                                <td class="mits-duration">
                                                                        16 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Covers cybersecurity policies and governance,
                                                                        network vulnerability assessment, risk management
                                                                        planning and post-incident response.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/cyber-threat-management?courseLang=en-US&instance_id=eb52f3c3-660e-44b3-9e49-7a0f55f62175"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 9 -->
                                                        <tr>
                                                                <td class="mits-sno">9</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Cybersecurity
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Endpoint Security
                                                                </td>

                                                                <td class="mits-duration">
                                                                        27 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Covers fundamental network security and operating
                                                                        system and endpoint security concepts.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/endpoint-security?courseLang=en-US&instance_id=1cdc9e54-1afc-4f32-9fd9-8754ddd37b05"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 10 -->
                                                        <tr>
                                                                <td class="mits-sno">10</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Cybersecurity
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Network Defense
                                                                </td>

                                                                <td class="mits-duration">
                                                                        27 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Covers network monitoring and protection, access
                                                                        control, firewalls, cloud security, cryptography
                                                                        and security alerts.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/network-defense?courseLang=en-US&instance_id=0f0dbcf7-d019-4219-87f3-7d2e4558e7ee"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 11 -->
                                                        <tr>
                                                                <td class="mits-sno">11</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Cybersecurity
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Ethical Hacker
                                                                </td>

                                                                <td class="mits-duration">
                                                                        70 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Covers legal and compliance requirements,
                                                                        vulnerability assessment, reporting and mitigation
                                                                        strategies with hands-on activities using
                                                                        security tools.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/ethical-hacker?courseLang=en-US&instance_id=a168cf24-54a2-4973-acc8-fc12e22ca1bd"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 12 -->
                                                        <tr>
                                                                <td class="mits-sno">12</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Digital Literacy
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Introduction to IoT and Digital Transformation
                                                                </td>

                                                                <td class="mits-duration">
                                                                        6 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Introductory knowledge of IoT, digital
                                                                        transformation and emerging technologies.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/introduction-iot?courseLang=en-US&instance_id=0b0e2f75-6608-44bf-b72a-2fe2cbbddc76"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 13 -->
                                                        <tr>
                                                                <td class="mits-sno">13</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Information Technology
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Operating Systems Basics
                                                                </td>

                                                                <td class="mits-duration">
                                                                        12 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Fundamental operating system concepts, security,
                                                                        configuration, mobile device connectivity and email.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/operating-systems-basics?courseLang=en-US&instance_id=3bc80278-e6ff-43d5-9226-8895d0311790"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 14 -->
                                                        <tr>
                                                                <td class="mits-sno">14</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Information Technology
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Linux 1
                                                                </td>

                                                                <td class="mits-duration">
                                                                        70 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Linux system architecture, installation and
                                                                        packages, command line, devices and Linux file
                                                                        system with hands-on virtual-machine labs.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/linux-1?courseLang=en-US&instance_id=843966f8-6859-4de4-bf0c-a769392be368"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 15 -->
                                                        <tr>
                                                                <td class="mits-sno">15</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Information Technology
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Linux 2
                                                                </td>

                                                                <td class="mits-duration">
                                                                        70 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Shells, scripting, data management, interfaces,
                                                                        system administration, network fundamentals
                                                                        and security.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/linux-2?courseLang=en-US&instance_id=1edaf7fe-e63b-431c-86ee-4c0483996785"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 16 -->
                                                        <tr>
                                                                <td class="mits-sno">16</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Information Technology
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Linux Essentials
                                                                </td>

                                                                <td class="mits-duration">
                                                                        70 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Covers Linux components, command-line usage,
                                                                        file management, backups, security, permissions
                                                                        and simple scripting through hands-on labs.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/linux-essentials?courseLang=en-US&instance_id=877251bb-aa17-44af-816b-85eace415339"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 17 -->
                                                        <tr>
                                                                <td class="mits-sno">17</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Information Technology
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Linux Unhatched
                                                                </td>

                                                                <td class="mits-duration">
                                                                        8 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Introduces Linux command-line basics,
                                                                        navigation, file management, scripting and
                                                                        file permissions.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/linux-unhatched?courseLang=en-US&instance_id=d0db45e1-8652-456b-b33f-50b9dcc37e09"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 18 -->
                                                        <tr>
                                                                <td class="mits-sno">18</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Networking
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Networking Basics
                                                                </td>

                                                                <td class="mits-duration">
                                                                        22 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Covers network types, devices, data transmission,
                                                                        cabling, IP addressing, transport and applications,
                                                                        wireless networking and Cisco Packet Tracer
                                                                        activities.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/networking-basics?courseLang=en-US&instance_id=5ea169cf-1fe0-4ffd-bf5c-1922df26985b"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 19 -->
                                                        <tr>
                                                                <td class="mits-sno">19</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Professional Skills
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        English for IT: Advice and Time
                                                                </td>

                                                                <td class="mits-duration">
                                                                        15 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Develops English communication skills for IT
                                                                        contexts, including advice, suggestions,
                                                                        obligations, tenses, conditionals and instructions.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/english-advice-and-time?courseLang=en-US&instance_id=cc40c4b5-af28-42fe-a786-ea99f16b6c73"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 20 -->
                                                        <tr>
                                                                <td class="mits-sno">20</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Professional Skills
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        English for IT: Needs and Responsibilities
                                                                </td>

                                                                <td class="mits-duration">
                                                                        15 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Develops IT communication using passive voice,
                                                                        software development vocabulary, modal verbs,
                                                                        relative clauses and responsibility-related
                                                                        language.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/english-for-it-needs-and-responsibilites?courseLang=en-US&instance_id=2d0b52bc-b560-4ddc-b126-64f1ccfaee0d"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 21 -->
                                                        <tr>
                                                                <td class="mits-sno">21</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Professional Skills
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        English for IT: People and Quantities
                                                                </td>

                                                                <td class="mits-duration">
                                                                        15 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Develops communication skills involving pronouns,
                                                                        quantifiers, cybersecurity vocabulary, polite
                                                                        questions and workplace/project performance.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/english-people-and-quantities?courseLang=en-US&instance_id=f69b019b-10bf-45b6-8ef8-20398cb501d3"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 22 -->
                                                        <tr>
                                                                <td class="mits-sno">22</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Professional Skills
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        English for IT: Describing and Comparing
                                                                </td>

                                                                <td class="mits-duration">
                                                                        20 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Develops English skills in determiners, articles,
                                                                        idioms, phrasal verbs and comparative forms for
                                                                        teamwork, project management and data analysis.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/english-for-it-describing-and-comparing?courseLang=en-US&instance_id=528e3900-3ab2-4b2a-8d79-3f4f46fdd050"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 23 -->
                                                        <tr>
                                                                <td class="mits-sno">23</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Professional Skills
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        English for IT 1
                                                                </td>

                                                                <td class="mits-duration">
                                                                        50 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Covers advanced grammar and IT vocabulary related
                                                                        to information security, customer support, UX,
                                                                        networking, software and engineering roles.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/english-for-it1?courseLang=en-US&instance_id=4db28831-1441-4940-bbc3-fce3da8675e7"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 24 -->
                                                        <tr>
                                                                <td class="mits-sno">24</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Professional Skills
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        English for IT 2
                                                                </td>

                                                                <td class="mits-duration">
                                                                        50 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Upper-intermediate English for networking,
                                                                        customer support, software and security
                                                                        engineering contexts, including CEFR B2
                                                                        communication.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/english-for-it2?courseLang=en-US&instance_id=bd7b14a0-88f8-4327-8fb9-745d5b0babb0"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 25 -->
                                                        <tr>
                                                                <td class="mits-sno">25</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        HTML Essentials
                                                                </td>

                                                                <td class="mits-duration">
                                                                        30 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        HTML5 fundamentals including document structure,
                                                                        formatting, hyperlinks, multimedia, forms and
                                                                        accessibility best practices.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/html-essentials?courseLang=en-US&instance_id=a2de375f-114b-4965-9053-f7591ab8b9ba"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 26 -->
                                                        <tr>
                                                                <td class="mits-sno">26</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Python Essentials 1
                                                                </td>

                                                                <td class="mits-duration">
                                                                        30 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Introductory knowledge of computer programming
                                                                        and ability to accomplish basic coding tasks
                                                                        in Python.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/python-essentials-1?courseLang=en-US&instance_id=f539c42a-2bcb-4f37-a603-2be32f573ccf"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 27 -->
                                                        <tr>
                                                                <td class="mits-sno">27</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        Python Essentials 2
                                                                </td>

                                                                <td class="mits-duration">
                                                                        40 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Intermediate Python programming covering modules,
                                                                        packages, exceptions, file processing, coding
                                                                        techniques and object-oriented programming.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/python-essentials-2?courseLang=en-US&instance_id=d38707ff-5cce-41b0-ad7a-a644000d9e85"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 28 -->
                                                        <tr>
                                                                <td class="mits-sno">28</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        JavaScript Essentials 1
                                                                </td>

                                                                <td class="mits-duration">
                                                                        40 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        JavaScript syntax, variables, operators, flow
                                                                        control, functions, data types and development
                                                                        of simple programs.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/javascript-essentials-1?courseLang=en-US&instance_id=7f17902b-f2e9-4f87-8857-f29557e1b427"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 29 -->
                                                        <tr>
                                                                <td class="mits-sno">29</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        JavaScript Essentials 2
                                                                </td>

                                                                <td class="mits-duration">
                                                                        50 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Object-oriented programming, built-in objects,
                                                                        Map and Set data structures and asynchronous
                                                                        programming.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/javascript-essentials-2?courseLang=en-US&instance_id=30ce3d40-edd1-4958-a1be-fb1dfc71a893"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 30 -->
                                                        <tr>
                                                                <td class="mits-sno">30</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        C++ Essentials 1
                                                                </td>

                                                                <td class="mits-duration">
                                                                        42 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        C++ syntax and semantics, data types, flow control,
                                                                        arrays, pointers, memory management, structures
                                                                        and fundamental programming techniques.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/c-plus-plus-essentials-1?courseLang=en-US&instance_id=bd335ca6-3afa-45ad-9bf6-9d88899315e2"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 31 -->
                                                        <tr>
                                                                <td class="mits-sno">31</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        C++ Essentials 2
                                                                </td>

                                                                <td class="mits-duration">
                                                                        42 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-beginner">
                                                                                Beginner
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        C++ syntax and semantics, data types, flow control,
                                                                        arrays, pointers, memory management, structures
                                                                        and standard library fundamentals.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/c-plus-plus-essentials-2?courseLang=en-US&instance_id=6c53230a-65f6-4a97-b459-4bb2c7d98792"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>


                                                        <!-- 32 -->
                                                        <tr>
                                                                <td class="mits-sno">32</td>

                                                                <td class="mits-domain">
                                                                        <span class="mits-domain-badge">
                                                                                Programming
                                                                        </span>
                                                                </td>

                                                                <td class="mits-course-name">
                                                                        C++ Advanced
                                                                </td>

                                                                <td class="mits-duration">
                                                                        70 Hours
                                                                </td>

                                                                <td>
                                                                        <span class="mits-level mits-level-intermediate">
                                                                                Intermediate
                                                                        </span>
                                                                </td>

                                                                <td class="mits-learning">
                                                                        Self-paced
                                                                </td>

                                                                <td class="mits-achievement">
                                                                        Advanced C++ programming covering templates,
                                                                        template functions and classes, third-party
                                                                        templates and STL classes and methods.
                                                                </td>

                                                                <td class="mits-enroll-cell">
                                                                        <a class="mits-enroll"
                                                                                href="https://www.netacad.com/courses/c-plus-plus-advanced?courseLang=en-US&instance_id=aad21b3d-155b-4803-955d-d0aaf3e534f6"
                                                                                target="_blank" rel="noopener noreferrer">
                                                                                Enroll Now
                                                                                <i class="fa fa-external-link"></i>
                                                                        </a>
                                                                </td>
                                                        </tr>

                                                </tbody>

                                        </table>

                                </div>


                                <!-- =====================================================
                         NOTE
                         ===================================================== -->

                                <div class="mits-cisco-note">
                                        <strong>Note:</strong>
                                        All course details, duration, learning type, achievements
                                        and self-enrollment information are based on the MITS Cisco
                                        Networking Academy course list. Students are advised to complete
                                        the courses on or before
                                        <strong>31st October 2026</strong>.
                                </div>

                        </div>

                </div>

        </section>

@endsection