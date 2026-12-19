@extends('layouts.app1')
@section('content')
        <!-- HTML Content Add-->
        <!-- <div class="inner-banner">
                                                                                                                                                                                                                                                                                                                                                                                                        <img src="images/inner-banner.jpg" alt="">
                                                                                                                                                                                                                                                                                                                                                                                                        <h1>Ph.D. Research Admissions 2026</h1>
                                                                                                                                                                                                                                                                                                                                                                                                </div> -->





        <head>

                <title>Fee Structure – AY 2026-27</title>
                <style>
                        :root {
                                --primary: #1a3c6e;
                                --secondary: #2e6da4;
                                --accent: #af0505;
                                --light-bg: #f0f5fb;
                                --stripe: #dceaf7;
                                --section-bg: #e4eff9;
                                --border: #5f7388;
                                --text: #1c2b3a;
                                --bg: #ffffff;
                        }

                        * {
                                box-sizing: border-box;
                                margin: 0;
                                padding: 0;
                        }

                        body {
                                background: var(--bg);
                        }


                        body {
                                font-family: 'Segoe UI', Arial, sans-serif;
                                background: #ffffff;
                                color: var(--text);
                                padding: 4px 0px 0px;
                        }

                        h1.page-title {
                                text-align: center;
                                background: var(--primary);
                                color: #fff;
                                padding: 22px 16px;
                                border-radius: 10px 10px 0 0;
                                font-size: 1.6rem;
                                letter-spacing: 0.5px;
                        }

                        .subtitle {
                                text-align: center;
                                background: var(--accent);
                                color: #fff;
                                padding: 8px;
                                font-size: 0.95rem;
                                font-weight: 600;
                                margin-bottom: 32px;
                                border-radius: 0 0 10px 10px;
                        }

                        .section {
                                margin-bottom: 40px;
                                border-radius: 10px;
                                overflow: hidden;
                                box-shadow: 0 3px 12px rgba(26, 60, 110, 0.13);
                        }

                        .section-header {
                                background: var(--secondary);
                                color: #fff;
                                padding: 13px 20px;
                                font-size: 1.15rem;
                                font-weight: 700;
                                letter-spacing: 0.3px;
                        }

                        .school-label {
                                background: var(--section-bg);
                                color: var(--primary);
                                padding: 9px 20px;
                                font-weight: 700;
                                font-size: 0.95rem;
                                border-bottom: 1px solid var(--border);
                                border-top: 1px solid var(--border);
                        }

                        table {
                                width: 100%;
                                border-collapse: collapse;
                                font-size: 0.88rem;
                                background: #fff;
                        }

                        thead th {
                                background: var(--primary);
                                color: #fff;
                                padding: 11px 12px;
                                text-align: center;
                                border: 1px solid var(--border);
                                font-size: 0.85rem;
                        }

                        thead th.group-header {
                                background: var(--primary);
                        }

                        tbody td {
                                padding: 9px 12px;
                                border: 1px solid var(--border);
                                vertical-align: middle;
                        }

                        tbody tr:nth-child(even) td {
                                background: var(--stripe);
                        }

                        td.program-cell {
                                font-weight: 600;
                                color: var(--primary);
                                background: #eaf2fb !important;
                                font-size: 0.85rem;
                                line-height: 1.5;
                        }

                        td.fee-cell {
                                text-align: center;
                                font-weight: 700;
                                color: var(--primary);
                                white-space: nowrap;
                        }

                        td.base-fee {
                                text-align: center;
                                font-weight: 700;
                                color: var(--secondary);
                        }

                        td.center {
                                text-align: center;
                        }

                        .note {
                                font-size: 0.8rem;
                                color: #444;
                                padding: 8px 20px;
                                background: #e8f1fb;
                                border-top: 2px solid var(--secondary);
                        }

                        @media (max-width: 700px) {
                                table {
                                        font-size: 0.77rem;
                                }

                                thead th,
                                tbody td {
                                        padding: 7px 6px;
                                }
                        }
                </style>
        </head>
        <div class="container">

                <body>

                        <h1 class="page-title">Fee Structure – AY 2026-27</h1>
                        <div class="subtitle">Scholarship criteria: Any one condition is sufficient to qualify</div>

                        <!-- ═══════════════════════════════════════════ UG FEE STRUCTURE ═══ -->
                        <div class="section">
                                <div class="section-header">🎓 UG Fee Structure</div>

                                <div class="school-label">School of Engineering, Computing</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th rowspan="2" style="width:34%">Program Name</th>
                                                        <th rowspan="2">Base Fee / Sem (₹)</th>
                                                        <th colspan="4" class="group-header">Scholarship Criteria (Any One)</th>
                                                        <th rowspan="2">Final Fee / Sem (₹)</th>
                                                </tr>
                                                <tr>
                                                        <th class="group-header">10+2 %</th>
                                                        <th class="group-header">CBSE/ICSE GPA</th>
                                                        <th class="group-header">State CET Rank</th>
                                                        <th class="group-header">JEE Rank</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="4">1. B.Tech. Civil Engineering<br>2.
                                                                B.Tech. Mechanical Engineering<br>3. B.Tech. Electrical &amp;
                                                                Electronics Engineering</td>
                                                        <td class="base-fee" rowspan="4">₹ 50,000</td>
                                                        <td class="center">75 – 100</td>
                                                        <td class="center">≥ 7 </td>
                                                        <td class="center">≤ 10,000</td>
                                                        <td class="center">≤ 50,000</td>
                                                        <td class="fee-cell">₹ 45,000</td>
                                                </tr>

                                                <tr>
                                                        <td class="center" colspan="4">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 50,000</td>
                                                </tr>
                                        </tbody>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="5">1. B.Tech. Bioinformatics<br>
                                                                2. B.Tech. CSE (AI &amp; Robotics)</td>
                                                        <td class="base-fee" rowspan="5">₹ 80,000</td>
                                                        <td class="center">90 – 100</td>
                                                        <td class="center">≥ 8</td>
                                                        <td class="center">≤ 25,000</td>
                                                        <td class="center">≤ 50,000</td>
                                                        <td class="fee-cell">₹ 65,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">80 – 89.99</td>
                                                        <td class="center">≥ 7</td>
                                                        <td class="center">25,001 – 50,000</td>
                                                        <td class="center">50,001 – 70,000</td>
                                                        <td class="fee-cell">₹ 70,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">70 – 79.99</td>
                                                        <td class="center">≥ 6</td>
                                                        <td class="center">50,001 – 70,000</td>
                                                        <td class="center">70,001 – 90,000</td>
                                                        <td class="fee-cell">₹ 75,000</td>
                                                </tr>

                                                <tr>
                                                        <td class="center" colspan="4">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 80,000</td>
                                                </tr>

                                        </tbody>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="5">1.
                                                                B.Tech. Computer Science Engineering<br>2. B.Tech. Electronics
                                                                &amp;
                                                                Communication Engineering </td>
                                                        <td class="base-fee" rowspan="5">₹ 99,000</td>
                                                        <td class="center">90 – 100</td>
                                                        <td class="center">≥ 9</td>
                                                        <td class="center">≤ 10,000</td>
                                                        <td class="center">≤ 30,000</td>
                                                        <td class="fee-cell">₹ 80,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">85 – 89.99</td>
                                                        <td class="center">≥ 8</td>
                                                        <td class="center">10,001 – 15,000</td>
                                                        <td class="center">30,001 – 50,000</td>
                                                        <td class="fee-cell">₹ 85,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">80 – 84.99</td>
                                                        <td class="center">≥ 7</td>
                                                        <td class="center">15,001 – 25,000</td>
                                                        <td class="center">50,001 – 70,000</td>
                                                        <td class="fee-cell">₹ 90,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">70 – 79.99</td>
                                                        <td class="center">≥ 6</td>
                                                        <td class="center">25,001 – 40,000</td>
                                                        <td class="center">70,001 – 90,000</td>
                                                        <td class="fee-cell">₹ 95,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center" colspan="4">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 99,000</td>
                                                </tr>
                                        </tbody>
                                </table>

                                <div class="school-label">School of Computing</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th rowspan="2" style="width:34%">Program Name</th>
                                                        <th rowspan="2">Base Fee / Sem (₹)</th>
                                                        <th colspan="4" class="group-header">Scholarship Criteria (Any One)</th>
                                                        <th rowspan="2">Final Fee / Sem (₹)</th>
                                                </tr>
                                                <tr>
                                                        <th class="group-header">10+2 %</th>
                                                        <th class="group-header">CBSE/ICSE GPA</th>
                                                        <th class="group-header">State CET Rank</th>
                                                        <th class="group-header">JEE Rank</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="5"> 1. B.Tech.
                                                                CSE (AI &amp; Data Science)<br>2. B.Tech. CSE (AI &amp; ML)
                                                                <br> 3. B.Tech. CSE
                                                                (Cyber Security)
                                                        </td>
                                                        <td class="base-fee" rowspan="5">₹ 1,25,000</td>
                                                        <td class="center">95 – 100</td>
                                                        <td class="center">≥ 9</td>
                                                        <td class="center">≤ 10,000</td>
                                                        <td class="center">≤ 30,000</td>
                                                        <td class="fee-cell">₹ 99,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">90 – 94.99</td>
                                                        <td class="center">≥ 8</td>
                                                        <td class="center">10,001 – 15,000</td>
                                                        <td class="center">30,001 – 50,000</td>
                                                        <td class="fee-cell">₹ 1,07,500</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">85 – 89.99</td>
                                                        <td class="center">≥ 7</td>
                                                        <td class="center">15,001 – 25,000</td>
                                                        <td class="center">50,001 – 70,000</td>
                                                        <td class="fee-cell">₹ 1,12,500</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">75 – 84.99</td>
                                                        <td class="center">≥ 6</td>
                                                        <td class="center">25,001 – 40,000</td>
                                                        <td class="center">70,001 – 90,000</td>
                                                        <td class="fee-cell">₹ 1,17,500</td>
                                                </tr>
                                                <tr>
                                                        <td class="center" colspan="4">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 1,25,000</td>
                                                </tr>
                                        </tbody>
                                </table>

                                <div class="school-label">School of Business &amp; School of Sciences</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th style="width:50%">Program Name</th>
                                                        <th>Base Fee / Sem (₹)</th>
                                                        <th>10+2 %</th>
                                                        <th>Final Fee / Sem (₹)</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="2">1. BBA – Bachelor of Business
                                                                Administration<br>2. BCA – Bachelor of Computer Applications
                                                        </td>
                                                        <td class="base-fee" rowspan="2">₹ 45,000</td>
                                                        <td class="center">75 – 100</td>
                                                        <td class="fee-cell">₹ 37,500</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 45,000</td>
                                                </tr>
                                        </tbody>
                                </table>
                        </div>


                        <div class="section">
                                <div class="section-header">🏆 Scholarships (Applicable to B.Tech. Regular Admission)</div>

                                <div class="school-label">Via MITSUCET (MITSU Common Entrance Test)</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th rowspan="2">Rank in MITSUCET</th>
                                                        <th rowspan="2">Tuition Fee Waiver</th>
                                                        <th colspan="3" class="group-header">Tuition Fee / Semester (₹)</th>
                                                </tr>
                                                <tr>
                                                        <th class="group-header">CSE (AI and ML) / CSE (AI & DS) / CSE (CS)</th>
                                                        <th class="group-header">Civil / EEE / Mech</th>
                                                        <th class="group-header">ECE / Bioinformatics / CSE / CSE (AI& Robotics)
                                                        </th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="center">Rank 1</td>
                                                        <td class="center">100%</td>
                                                        <td class="fee-cell">₹ 0</td>
                                                        <td class="fee-cell">₹ 0</td>
                                                        <td class="fee-cell">₹ 0</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">Rank 2 – 5</td>
                                                        <td class="center">75%</td>
                                                        <td class="fee-cell">₹ 31,250</td>
                                                        <td class="fee-cell">₹ 16,250</td>
                                                        <td class="fee-cell">₹ 24,750</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">Rank 6 – 10</td>
                                                        <td class="center">50%</td>
                                                        <td class="fee-cell">₹ 62,500</td>
                                                        <td class="fee-cell">₹ 32,500</td>
                                                        <td class="fee-cell">₹ 49,500</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">Rank 11 – 20</td>
                                                        <td class="center">25%</td>
                                                        <td class="fee-cell">₹ 93,750</td>
                                                        <td class="fee-cell">₹ 48,750</td>
                                                        <td class="fee-cell">₹ 74,250</td>
                                                </tr>
                                        </tbody>
                                </table>



                        </div>

                        <!-- ═══════════════════════════════════════════ PG FEE STRUCTURE ═══ -->
                        <div class="section">
                                <div class="section-header">🎓 PG Fee Structure</div>

                                <div class="school-label">School of Engineering &amp; School of Computing</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th rowspan="2" style="width:38%">Program Name</th>
                                                        <th rowspan="2">Base Fee / Sem (₹)</th>
                                                        <th colspan="3" class="group-header">Scholarship Criteria (Any One)</th>
                                                        <th rowspan="2">Final Fee / Sem (₹)</th>
                                                </tr>
                                                <tr>
                                                        <th class="group-header">UG CGPA</th>
                                                        <th class="group-header">PGECET / Other CET Rank</th>
                                                        <th class="group-header">GATE</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="4">
                                                                1. M.Tech. VLSI Design &amp; Embedded Systems<br>
                                                                2. M.Tech. Civil Engg. (Construction Engg. &amp; Mgmt.)<br>
                                                                3. M.Tech. Automation and Robotics<br>
                                                                4. M.Tech. Electric Vehicle Technology<br>
                                                                5. M.Tech. Computer Science &amp; Engineering<br>
                                                                6. M.Tech. CSE (AI &amp; ML)
                                                        </td>
                                                        <td class="base-fee" rowspan="4">₹ 35,000</td>
                                                        <td class="center">≥ 9.0</td>
                                                        <td class="center">&lt; 100</td>
                                                        <td class="center">Qualified (any rank)</td>
                                                        <td class="fee-cell">₹ 0</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">≥ 8.0</td>
                                                        <td class="center">&lt; 300</td>
                                                        <td class="center">—</td>
                                                        <td class="fee-cell">₹ 10,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center">≥ 7.0</td>
                                                        <td class="center">&lt; 500</td>
                                                        <td class="center">—</td>
                                                        <td class="fee-cell">₹ 20,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center" colspan="3">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 35,000</td>
                                                </tr>
                                        </tbody>
                                </table>

                                <div class="school-label">School of Business</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th rowspan="2" style="width:30%">Program Name</th>
                                                        <th rowspan="2">Base Fee / Sem (₹)</th>
                                                        <th colspan="3" class="group-header">Scholarship Criteria (Any One)</th>
                                                        <th rowspan="2">Final Fee / Sem (₹)</th>
                                                </tr>
                                                <tr>
                                                        <th class="group-header">Qualifying Exam %</th>
                                                        <th class="group-header">ICET / Other CET Rank</th>
                                                        <th class="group-header">CAT / MAT Percentile</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="2">MBA – Master of Business
                                                                Administration</td>
                                                        <td class="base-fee" rowspan="2">₹ 60,000</td>
                                                        <td class="center">75 – 100</td>
                                                        <td class="center">&lt; 500</td>
                                                        <td class="center">≥ 75</td>
                                                        <td class="fee-cell">₹ 50,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center" colspan="3">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 60,000</td>
                                                </tr>
                                        </tbody>
                                </table>

                                <div class="school-label">School of Sciences</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th rowspan="2" style="width:30%">Program Name</th>
                                                        <th rowspan="2">Base Fee / Sem (₹)</th>
                                                        <th colspan="2" class="group-header">Scholarship Criteria (Any One)</th>
                                                        <th rowspan="2">Final Fee / Sem (₹)</th>
                                                </tr>
                                                <tr>
                                                        <th class="group-header">Qualifying Exam %</th>
                                                        <th class="group-header">ICET / Other CET Rank</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell" rowspan="2">MCA – Master of Computer
                                                                Applications</td>
                                                        <td class="base-fee" rowspan="2">₹ 60,000</td>
                                                        <td class="center">75 – 100</td>
                                                        <td class="center">&lt; 500</td>
                                                        <td class="fee-cell">₹ 50,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center" colspan="2">Other eligible candidates</td>
                                                        <td class="fee-cell">₹ 60,000</td>
                                                </tr>
                                        </tbody>
                                </table>
                        </div>

                        <!-- ═══════════════════════════ B.TECH LATERAL ENTRY ═══ -->
                        <div class="section">
                                <div class="section-header">📋 B.Tech. Lateral Entry Fee Structure (Diploma Holders)</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th style="width:75%">Program Name</th>
                                                        <th>Fee / Sem (₹)</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell">1. B.Tech. Civil Engineering (CIV)<br>
                                                                2. B.Tech. Electrical &amp; Electronics Engineering
                                                                (EEE)<br> 3. B.Tech. Mechanical Engineering (MEC)<br>4. B.Tech.
                                                                CSE <br> 5. B.Tech. CSE (Artificial
                                                                Intelligence)<br>
                                                                6. B.Tech. CSE (Data
                                                                Science)
                                                        </td>
                                                        <td class="fee-cell">₹ 45,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="program-cell">1. B.Tech. Electronics &amp; Communication
                                                                Engineering (ECE)</td>
                                                        <td class="fee-cell">₹ 50,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="program-cell">

                                                                1. B.Tech. CSE (AI &amp; ML) <br> 2. B.Tech. CSE (Cyber
                                                                Security)
                                                        </td>
                                                        <td class="fee-cell">₹ 60,000</td>
                                                </tr>
                                        </tbody>
                                </table>

                                <div class="note">⭐ 100% Scholarship offered to the <strong>topper of each Diploma
                                                College</strong>. Regular fee applies to candidates who do not qualify any of
                                        the above criteria.</div>
                        </div>
                        <div class="section">
                                <div class="section-header">🏆 Scholarships for Diploma Holders</div>


                                <table>
                                        <thead>
                                                <tr>
                                                        <th>Tuition Fee Waiver</th>
                                                        <th>% of Marks in Diploma</th>
                                                        <th>Rank in ECET / Any CET</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="center fee-cell">75%</td>
                                                        <td class="center">&gt; 95%</td>
                                                        <td class="center">&lt; 500</td>
                                                </tr>
                                                <tr>
                                                        <td class="center fee-cell">50%</td>
                                                        <td class="center">&gt; 90%</td>
                                                        <td class="center">&lt; 1,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="center fee-cell">25%</td>
                                                        <td class="center">&gt; 80%</td>
                                                        <td class="center">&lt; 3,000</td>
                                                </tr>
                                        </tbody>
                                </table>

                        </div>


                        <!-- ═══════════════════════════ SAARC FEE ═══ -->
                        <div class="section">
                                <div class="section-header">🌏 Discounted Fee Structure for SAARC Countries (AY 2026-27)</div>

                                <div class="school-label">UG Programs</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th style="width:38%">Program Name</th>
                                                        <th>Actual Total Fee (₹)</th>
                                                        <th>Year 1 (₹)</th>
                                                        <th>Year 2 (₹)</th>
                                                        <th>Year 3 (₹)</th>
                                                        <th>Year 4 (₹)</th>
                                                        <th>Total (After Concession) (₹)</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell">1. B.Tech. ECE <br>
                                                                2. B.Tech. Bioinformatics</td>
                                                        <td class="base-fee center">₹ 7,92,000</td>
                                                        <td class="center">₹ 1,69,000</td>
                                                        <td class="center">₹ 1,00,000</td>
                                                        <td class="center">₹ 1,00,000</td>
                                                        <td class="center">₹ 1,00,000</td>
                                                        <td class="fee-cell">₹ 4,69,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="program-cell">1. B.Tech. Civil <br>
                                                                2. B.Tech. Mechanical <br> 3. B.Tech.
                                                                EEE</td>
                                                        <td class="base-fee center">₹ 5,20,000</td>
                                                        <td class="center">₹ 1,26,000</td>
                                                        <td class="center">₹ 88,200</td>
                                                        <td class="center">₹ 88,200</td>
                                                        <td class="center">₹ 88,200</td>
                                                        <td class="fee-cell">₹ 3,90,600</td>
                                                </tr>
                                                <tr>
                                                        <td class="program-cell">1. B.Tech. CSE <br>
                                                                2. B.Tech. CSE (AI &amp; DS)<br>3.
                                                                B.Tech. CSE (AI &amp; ML) <br> 4.
                                                                B.Tech. CSE (AI &amp; Robotics)<br>5.
                                                                B.Tech. CSE (Cyber Security)</td>
                                                        <td class="base-fee center">₹ 10,00,000</td>
                                                        <td class="center">₹ 1,99,000</td>
                                                        <td class="center">₹ 1,25,000</td>
                                                        <td class="center">₹ 1,25,000</td>
                                                        <td class="center">₹ 1,25,000</td>
                                                        <td class="fee-cell">₹ 5,74,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="program-cell">1. BBA <br> 2. BCA
                                                        </td>
                                                        <td class="base-fee center">₹ 2,70,000</td>
                                                        <td class="center">₹ 60,000</td>
                                                        <td class="center">₹ 40,000</td>
                                                        <td class="center">₹ 40,000</td>
                                                        <td class="center">—</td>
                                                        <td class="fee-cell">₹ 1,40,000</td>
                                                </tr>
                                        </tbody>
                                </table>

                                <div class="school-label">PG Programs</div>
                                <table>
                                        <thead>
                                                <tr>
                                                        <th style="width:38%">Program Name</th>
                                                        <th>Actual Total Fee (₹)</th>
                                                        <th>Year 1 (₹)</th>
                                                        <th>Year 2 (₹)</th>
                                                        <th>Total (After Concession) (₹)</th>
                                                </tr>
                                        </thead>
                                        <tbody>
                                                <tr>
                                                        <td class="program-cell">M.Tech. (All Specializations)</td>
                                                        <td class="base-fee center">₹ 1,40,000</td>
                                                        <td class="center">₹ 50,000</td>
                                                        <td class="center">₹ 40,000</td>
                                                        <td class="fee-cell">₹ 90,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="program-cell">MBA – Master of Business Administration</td>
                                                        <td class="base-fee center">₹ 2,40,000</td>
                                                        <td class="center">₹ 1,00,000</td>
                                                        <td class="center">₹ 70,000</td>
                                                        <td class="fee-cell">₹ 1,70,000</td>
                                                </tr>
                                                <tr>
                                                        <td class="program-cell">MCA – Master of Computer Applications</td>
                                                        <td class="base-fee center">₹ 2,40,000</td>
                                                        <td class="center">₹ 1,00,000</td>
                                                        <td class="center">₹ 70,000</td>
                                                        <td class="fee-cell">₹ 1,70,000</td>
                                                </tr>
                                        </tbody>
                                </table>
                        </div>


                </body>


        </div>






@endsection