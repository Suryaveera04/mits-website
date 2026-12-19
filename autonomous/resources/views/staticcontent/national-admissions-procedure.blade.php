@extends('layouts.app1')
@section('content')
        <title>National Admission Policy AY 2026-27 | MITS Deemed to be University</title>
        <style>
                @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap');

                :root {
                        --crimson: #B20710;
                        --crimson-dark: #8C0509;
                        --crimson-light: #fdf1f1;
                        --gold: #EEB311;
                        --gold-light: #FFF8E1;
                        --charcoal: #1E1E2C;
                        --slate: #4A4A5A;
                        --mist: #F6F7FB;
                        --white: #FFFFFF;
                        --border: #E4E7EF;
                        --shadow-sm: 0 2px 8px rgba(30, 30, 44, .06);
                        --shadow-md: 0 6px 24px rgba(30, 30, 44, .10);
                        --radius-card: 12px;
                        --radius-sm: 6px;
                }

                *,
                *::before,
                *::after {
                        box-sizing: border-box;
                }

                .adm-page {
                        font-family: 'Inter', 'Segoe UI', sans-serif;
                        font-size: 15px;
                        line-height: 1.7;
                        color: var(--charcoal);
                        background: var(--mist);
                        margin: 0;
                        padding: 0;
                }

                .adm-page .adm-wrap {
                        max-width: 980px;
                        margin: 36px auto 60px;
                        background: var(--white);
                        border-radius: var(--radius-card);
                        box-shadow: var(--shadow-md);
                        overflow: hidden;
                }

                /* Hero */
                .adm-page .adm-hero {
                        background: linear-gradient(135deg, var(--crimson-dark) 0%, var(--crimson) 100%);
                        padding: 48px 48px 36px;
                        position: relative;
                        overflow: hidden;
                }

                .adm-page .adm-hero::before {
                        content: '';
                        position: absolute;
                        inset: 0;
                        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
                }

                .adm-page .adm-hero-eyebrow {
                        font-size: 11px;
                        font-weight: 600;
                        letter-spacing: 2px;
                        text-transform: uppercase;
                        color: rgba(255, 255, 255, .65);
                        margin: 0 0 10px;
                        position: relative;
                }

                .adm-page .adm-hero h1 {
                        font-family: 'Playfair Display', Georgia, serif;
                        font-size: 2rem;
                        font-weight: 700;
                        color: var(--white);
                        margin: 0 0 10px;
                        line-height: 1.25;
                        position: relative;
                }

                .adm-page .adm-hero-subtitle {
                        font-size: 13px;
                        color: rgba(255, 255, 255, .75);
                        margin: 0 0 16px;
                        position: relative;
                }

                .adm-page .adm-hero-meta {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        flex-wrap: wrap;
                        position: relative;
                }

                .adm-page .adm-badge {
                        background: var(--gold);
                        color: var(--charcoal);
                        font-size: 11px;
                        font-weight: 700;
                        letter-spacing: 1px;
                        text-transform: uppercase;
                        padding: 4px 12px;
                        border-radius: 20px;
                }

                /* Body */
                .adm-page .adm-body {
                        padding: 40px 48px 48px;
                }

                .adm-page .adm-intro {
                        color: var(--slate);
                        font-size: 15px;
                        border-left: 3px solid var(--gold);
                        padding-left: 16px;
                        margin: 0 0 36px;
                }

                .adm-page .adm-section-heading {
                        display: flex;
                        align-items: center;
                        background: var(--crimson-light);
                        border-left: 5px solid var(--crimson);
                        border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
                        padding: 14px 20px;
                        margin: 44px 0 24px;
                }

                .adm-page .adm-section-heading h2 {
                        font-family: 'Playfair Display', Georgia, serif;
                        font-size: 1.25rem;
                        font-weight: 700;
                        color: var(--crimson);
                        margin: 0;
                }

                .adm-page .adm-subsection {
                        font-size: 1rem;
                        font-weight: 600;
                        color: var(--charcoal);
                        margin: 28px 0 10px;
                        padding-bottom: 6px;
                        border-bottom: 1.5px solid var(--border);
                }

                .adm-page .adm-body h4 {
                        font-size: .85rem;
                        font-weight: 600;
                        color: var(--slate);
                        margin: 20px 0 8px;
                        text-transform: uppercase;
                        letter-spacing: .5px;
                }

                .adm-page .adm-body p {
                        margin: 0 0 14px;
                        color: var(--slate);
                }

                /* Lists */
                .adm-page .adm-body ul,
                .adm-page .adm-body ol {
                        margin: 0 0 18px 0;
                        padding-left: 0;
                        list-style: none;
                        counter-reset: list-counter;
                }

                .adm-page .adm-body ul li {
                        position: relative;
                        padding: 8px 12px 8px 36px;
                        margin-bottom: 6px;
                        background: var(--mist);
                        border-radius: var(--radius-sm);
                        color: var(--slate);
                        font-size: 14.5px;
                }

                .adm-page .adm-body ul li::before {
                        content: '';
                        position: absolute;
                        left: 14px;
                        top: 15px;
                        width: 7px;
                        height: 7px;
                        border-radius: 50%;
                        background: var(--crimson);
                }

                .adm-page .adm-body ol li {
                        position: relative;
                        padding: 10px 12px 10px 44px;
                        margin-bottom: 6px;
                        background: var(--mist);
                        border-radius: var(--radius-sm);
                        color: var(--slate);
                        font-size: 14.5px;
                        counter-increment: list-counter;
                }

                .adm-page .adm-body ol li::before {
                        content: counter(list-counter);
                        position: absolute;
                        left: 10px;
                        top: 9px;
                        width: 22px;
                        height: 22px;
                        background: var(--crimson);
                        color: white;
                        border-radius: 50%;
                        font-size: 11px;
                        font-weight: 700;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                }

                /* Tables */
                .adm-page .adm-body table {
                        width: 100%;
                        border-collapse: separate;
                        border-spacing: 0;
                        margin: 18px 0 24px;
                        border-radius: var(--radius-sm);
                        overflow: hidden;
                        box-shadow: var(--shadow-sm);
                        font-size: 14px;
                }

                .adm-page .adm-body th {
                        background: var(--crimson);
                        color: var(--white);
                        padding: 13px 16px;
                        font-weight: 600;
                        text-align: left;
                        font-size: 13px;
                        letter-spacing: .3px;
                }

                .adm-page .adm-body td {
                        padding: 12px 16px;
                        border-bottom: 1px solid var(--border);
                        color: var(--slate);
                        vertical-align: top;
                }

                .adm-page .adm-body tr:last-child td {
                        border-bottom: none;
                }

                .adm-page .adm-body tbody tr:nth-child(even) td {
                        background: #fafbfd;
                }

                .adm-page .adm-body tbody tr:hover td {
                        background: var(--crimson-light);
                        transition: background .15s;
                }

                /* Cascade arrow highlight */
                .adm-page .adm-cascade {
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        background: var(--crimson-light);
                        border: 1px solid rgba(178, 7, 16, .15);
                        border-radius: 4px;
                        padding: 6px 14px;
                        font-weight: 600;
                        color: var(--crimson-dark);
                        font-size: 14px;
                        margin: 4px 0;
                }

                /* Notes */
                .adm-page .adm-note {
                        background: var(--gold-light);
                        border-left: 4px solid var(--gold);
                        border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
                        padding: 14px 18px;
                        margin: 18px 0;
                        color: #5a4800;
                        font-size: 14px;
                }

                /* Fee refund policy item */
                .adm-page .adm-policy-item {
                        display: flex;
                        gap: 12px;
                        padding: 14px 16px;
                        margin-bottom: 8px;
                        background: var(--mist);
                        border-radius: var(--radius-sm);
                        border-left: 3px solid var(--crimson);
                        color: var(--slate);
                        font-size: 14.5px;
                        align-items: flex-start;
                        flex-wrap: wrap;
                }

                .adm-page .adm-policy-item strong {
                        color: var(--crimson-dark);
                        white-space: normal;
                        flex-shrink: 0;
                }

                .adm-page .adm-divider {
                        border: none;
                        border-top: 1px dashed var(--border);
                        margin: 36px 0;
                }

                /* Responsive table wrapper - enables horizontal scroll on mid-sizes */
                .adm-page .adm-table-wrap {
                        width: 100%;
                        overflow-x: auto;
                        -webkit-overflow-scrolling: touch;
                        border-radius: var(--radius-sm);
                        margin: 18px 0 24px;
                }

                .adm-page .adm-table-wrap table {
                        margin: 0;
                        min-width: 520px;
                }

                @media (max-width: 700px) {
                        .adm-page .adm-hero {
                                padding: 32px 24px 24px;
                        }

                        .adm-page .adm-hero h1 {
                                font-size: 1.5rem;
                        }

                        .adm-page .adm-body {
                                padding: 20px 16px 32px;
                        }

                        .adm-page .adm-wrap {
                                margin: 0;
                                border-radius: 0;
                        }

                        /* Stack table rows as labelled cards on mobile */
                        .adm-page .adm-body table,
                        .adm-page .adm-body thead,
                        .adm-page .adm-body tbody,
                        .adm-page .adm-body th,
                        .adm-page .adm-body td,
                        .adm-page .adm-body tr {
                                display: block;
                                width: 100%;
                        }

                        .adm-page .adm-body thead {
                                display: none;
                        }

                        .adm-page .adm-body tbody tr {
                                background: var(--white);
                                border: 1px solid var(--border);
                                border-left: 4px solid var(--crimson);
                                border-radius: var(--radius-sm);
                                margin-bottom: 12px;
                                padding: 4px 0;
                                box-shadow: var(--shadow-sm);
                        }

                        .adm-page .adm-body tbody tr:nth-child(even) td {
                                background: transparent;
                        }

                        .adm-page .adm-body td {
                                border-bottom: 1px dashed var(--border);
                                padding: 9px 14px;
                                font-size: 13.5px;
                        }

                        .adm-page .adm-body td:last-child {
                                border-bottom: none;
                        }

                        .adm-page .adm-body td[data-label]::before {
                                content: attr(data-label);
                                display: block;
                                font-size: 10px;
                                font-weight: 700;
                                text-transform: uppercase;
                                letter-spacing: .5px;
                                color: var(--crimson);
                                margin-bottom: 3px;
                        }

                        /* Fee refund stacks label above text */
                        .adm-page .adm-policy-item {
                                flex-direction: column;
                                gap: 6px;
                        }

                        .adm-page .adm-table-wrap {
                                overflow-x: visible;
                        }

                        .adm-page .adm-table-wrap table {
                                min-width: unset;
                        }
                }
        </style>

        <div class="adm-page">
                <div class="adm-wrap">

                        <!-- Hero -->
                        <div class="adm-hero">
                                <p class="adm-hero-eyebrow">MITS Deemed to be University · Madanapalle</p>
                                <h1>National Admission Policy</h1>
                                <p class="adm-hero-subtitle">For Academic Programs: B.Tech, BBA, BCA, M.Tech, MBA, MCA</p>
                                <div class="adm-hero-meta">
                                        <span class="adm-badge">AY 2026-27</span>
                                </div>
                        </div>

                        <!-- Body -->
                        <div class="adm-body">

                                <p class="adm-intro">This Admission Policy of Madanapalle Institute of Technology &amp; Science
                                        (MITS) Deemed to be University, Madanapalle covers admissions into the regular programs
                                        offered by the University within the Country and for International Students, and also
                                        the Lateral Entry Admissions into the 2<sup>nd</sup> year of the B.Tech Program.</p>

                                <!-- ── Section A ──────────────────────────── -->
                                <div class="adm-section-heading">
                                        <h2>A. General Policy</h2>
                                </div>

                                <h3 class="adm-subsection">A.1. Admission Procedure</h3>
                                <p>The admission process is merit-based and follows these sequential steps:</p>
                                <ul>
                                        <li><strong>Notification:</strong> An official admission notification will be published
                                                on the institute's website.</li>
                                        <li><strong>Application:</strong> Candidates must submit their applications online via
                                                the admission portal.</li>
                                        <li><strong>Entrance Examination / Merit List:</strong> Admissions will be based on the
                                                rank secured in the applicable Tests.</li>
                                        <li><strong>Direct Merit-Based:</strong> If direct merit-based, a merit list will be
                                                prepared based on the aggregate marks scored in the qualifying
                                                examination/degree.</li>
                                        <li><strong>Counselling:</strong> Shortlisted candidates will be invited for counselling
                                                rounds where branch allocation will be finalized based on merit rank,
                                                category/reservation norms, and seat availability.</li>
                                        <li><strong>Seat Allotment &amp; Fee Payment:</strong> Upon seat allotment, candidates
                                                must secure their admission by paying the stipulated tuition and admission fees
                                                within the given timeframe. Failure to do so will result in the forfeiture of
                                                the seat.</li>
                                </ul>

                                <h3 class="adm-subsection">A.2. Branch Allocation and Change Policy</h3>
                                <p>Once a branch is allotted during admission, <strong>no branch change will be
                                                permitted</strong> under any circumstances.</p>

                                <h3 class="adm-subsection">A.3. Reservation Policy</h3>
                                <p>Reservations for SC, ST, OBC, EWS, and Persons with Disabilities (PwD) categories will be
                                        strictly implemented as per the norms defined by the Central Government.</p>

                                <hr class="adm-divider">

                                <!-- ── Section B ──────────────────────────── -->
                                <div class="adm-section-heading">
                                        <h2>B. National Admission Policy</h2>
                                </div>

                                <h3 class="adm-subsection">B.I. Admissions into the Regular Programmes</h3>

                                <h4>B.I.1. Program Eligibility &amp; Approved Admission Channels</h4>
                                <p>Admissions are granted strictly on merit through recognized entrance examinations and
                                        qualifying degree performance.</p>

                                <div class="adm-table-wrap">
                                        <table>
                                                <thead>
                                                        <tr>
                                                                <th>Program</th>
                                                                <th>Minimum Eligibility (Qualifying Exam)</th>
                                                                <th>Admission Channels</th>
                                                        </tr>
                                                </thead>
                                                <tbody>
                                                        <tr>
                                                                <td data-label="Program"><strong>B.Tech</strong></td>
                                                                <td data-label="Minimum Eligibility">10+2 with Physics,
                                                                        Mathematics, Chemistry (Min. 45% aggregate)<br><br>10+2
                                                                        with Physics, Chemistry, Biology (PCB) for B.Tech in
                                                                        Bioinformatics (Min. 45% aggregate)</td>
                                                                <td data-label="Admission Channels">MITSUCET, JEE, National
                                                                        Level Entrance tests, State level Entrance tests, 10+2
                                                                        Merit</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Program"><strong>BBA &amp; BCA</strong></td>
                                                                <td data-label="Minimum Eligibility">10+2 in any stream (Min.
                                                                        45% aggregate).</td>
                                                                <td data-label="Admission Channels">MITSUCET, 10+2 Merit</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Program"><strong>MBA</strong></td>
                                                                <td data-label="Minimum Eligibility">Bachelor's Degree of
                                                                        minimum 3 years duration (Min. 50% aggregate).</td>
                                                                <td data-label="Admission Channels">National Level Entrance
                                                                        tests, CAT, MAT, State level Entrance tests, MITSUCET,
                                                                        UG Merit</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Program"><strong>MCA</strong></td>
                                                                <td data-label="Minimum Eligibility">BCA/Bachelor Degree in
                                                                        Comp. Sci. OR B.Sc/B.A./B.Com with Math at 10+2 or
                                                                        Undergraduate level (Min. 50%).</td>
                                                                <td data-label="Admission Channels">NIMCET, State level Entrance
                                                                        tests, MITSUCET, UG Merit</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Program"><strong>M.Tech</strong></td>
                                                                <td data-label="Minimum Eligibility">
                                                                        <div style="text-align: justify;">
                                                                                B.E./B.Tech in relevant discipline (Min. 50%
                                                                                aggregate).<br><br>
                                                                                M.Tech. CSE and M.Tech. CSE-AI&ML: Candidates
                                                                                who have completed B.E./B.Tech. In Computer
                                                                                Science & Engineering and allied branches, ECE,
                                                                                EEE, MCA (Master of Computer Applications) M.Sc.
                                                                                Computer Science / IT/Software Engg./Data
                                                                                Science or related branches are eligible.
                                                                        </div>
                                                                </td>
                                                                <td data-label="Admission Channels">GATE, State level Entrance
                                                                        tests, UG Merit</td>
                                                        </tr>
                                                </tbody>
                                        </table>
                                </div>

                                <div class="adm-note">
                                        <strong>Note:</strong> A statutory relaxation of 5% in the qualifying examination marks
                                        is applicable for reserved categories (SC, ST, OBC) as per Government of India norms.
                                </div>

                                <h4>B.I.2. Admission Quota &amp; Seat Matrix</h4>
                                <p>The approved intake for all academic programs is divided into delineated quotas.</p>

                                <div class="adm-table-wrap">
                                        <table>
                                                <thead>
                                                        <tr>
                                                                <th>Quota Category</th>
                                                                <th>Sub-Quota Allocation</th>
                                                                <th>Admission Channel / Applicable Exams</th>
                                                        </tr>
                                                </thead>
                                                <tbody>
                                                        <tr>
                                                                <td data-label="Quota Category"><strong>Category B</strong></td>
                                                                <td data-label="Allocation">10% of Total Intake</td>
                                                                <td data-label="Admission Channel">Management: Exempt from
                                                                        entrance exam mandate; satisfying qualifying criteria.
                                                                </td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Quota Category"><strong>Category A (General
                                                                                Merit Quota)</strong></td>
                                                                <td data-label="Allocation">90% of Total Intake</td>
                                                                <td data-label="Admission Channel">Divided strictly into
                                                                        sub-quotas as detailed below:</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Quota Category">&nbsp;&nbsp;└ <em>Sub-Quota
                                                                                A1</em></td>
                                                                <td data-label="Allocation">25% of Total Intake</td>
                                                                <td data-label="Admission Channel">National Level Exams: JEE
                                                                        Main (B.Tech), CAT/MAT (MBA), NIMCET (MCA), GATE
                                                                        (M.Tech).</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Quota Category">&nbsp;&nbsp;└ <em>Sub-Quota
                                                                                A2</em></td>
                                                                <td data-label="Allocation">45% of Total Intake</td>
                                                                <td data-label="Admission Channel">University Exam: MITSUCET
                                                                        (Proctored CBT or PBT).</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Quota Category">&nbsp;&nbsp;└ <em>Sub-Quota
                                                                                A3</em></td>
                                                                <td data-label="Allocation">10% of Total Intake</td>
                                                                <td data-label="Admission Channel">State Level Exams: State CET
                                                                        (B.Tech), State ICET (MBA/MCA).</td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Quota Category">&nbsp;&nbsp;└ <em>Sub-Quota
                                                                                A4</em></td>
                                                                <td data-label="Allocation">10% of Total Intake</td>
                                                                <td data-label="Admission Channel">Merit/Qualifying Exam: 10+2
                                                                        equivalent (UG) or Bachelor's Degree (PG).</td>
                                                        </tr>
                                                </tbody>
                                        </table>
                                </div>

                                <p><strong>The Cascade Rule (Sliding Mechanism):</strong> To ensure maximum seat occupancy,
                                        vacant seats in any sub-quota automatically cascade to the next in the sequence:</p>
                                <p><span class="adm-cascade">A1 &rarr; A2 &rarr; A3 &rarr; A4</span></p>

                                <h4>B.I.4. Tie-Breaker Rules (Applicable to All Streams)</h4>
                                <p>In the event of identical normalized scores or ranks within any sub-quota, the following
                                        tie-breaking rules are applied strictly in descending order:</p>
                                <ul>
                                        <li><strong>Subject-Specific Performance:</strong> Priority is given to candidates with
                                                higher normalized scores or percentages in core subjects relevant to their
                                                chosen field. For B.Tech admission: higher 10+2 scores in Physics, Chemistry,
                                                and Mathematics/Biology.</li>
                                        <li><strong>Candidate Age:</strong> If a tie persists after reviewing core subject
                                                performance, the older candidate by date of birth is given preference.</li>
                                        <li><strong>Application Chronology:</strong> As a final measure, the candidate with the
                                                lower registration number (i.e., chronologically earlier application
                                                registration number) will be ranked higher.</li>
                                </ul>

                                <hr class="adm-divider">

                                <!-- ── Section B.II ───────────────────────── -->
                                <div class="adm-section-heading">
                                        <h2>B.II. B.Tech Lateral Entry (Direct Second Year)</h2>
                                </div>
                                <p><strong>Applicable Programs:</strong> B.Tech (All Branches) &nbsp;·&nbsp; <strong>Entry
                                                Level:</strong> Second Year (3<sup>rd</sup> Semester)</p>

                                <h3 class="adm-subsection">B.II.1. Intake Capacity</h3>
                                <p>Lateral entry admissions are subject to seat availability and statutory body guidelines:</p>
                                <ul>
                                        <li><strong>Supernumerary Seats:</strong> Up to 10% of the approved intake capacity of
                                                the previous academic year for each branch.</li>
                                        <li><strong>Vacant Seats:</strong> Any unfilled or vacant seats carried forward from the
                                                first year of the respective B.Tech program.</li>
                                </ul>

                                <h3 class="adm-subsection">B.II.2. Minimum Eligibility (Qualifying Exam)</h3>
                                <p>Admissions are granted strictly on merit to eligible candidates seeking direct admission to
                                        the second year of the B.Tech program.</p>
                                <ul>
                                        <li><strong>Diploma Holders:</strong> Passed a minimum 3-year / 2-year (Lateral Entry)
                                                Diploma examination with at least 50% marks in any branch of Engineering and
                                                Technology.</li>
                                        <li><strong>B.Sc. Graduates:</strong> Passed B.Sc. Degree from a recognized University
                                                (as defined by UGC) with at least 50% marks and passed 10+2 examination with
                                                Mathematics as a subject. <em>Note: B.Sc. stream students shall clear
                                                        Engineering Graphics/Engineering Drawing and Engineering Mechanics of
                                                        the First-Year Engineering Programme along with Second-Year
                                                        subjects.</em></li>
                                </ul>

                                <div class="adm-note">
                                        <strong>Statutory Relaxation:</strong> A statutory relaxation of 5% in the qualifying
                                        examination marks is applicable for reserved categories as per Government of India
                                        norms.
                                </div>

                                <h3 class="adm-subsection">B.II.3. Quota Allocation</h3>
                                <p>The approved intake for lateral entry is divided into three legally delineated quotas:</p>

                                <div class="adm-table-wrap">
                                        <table>
                                                <thead>
                                                        <tr>
                                                                <th>Sl. No.</th>
                                                                <th>Quota Category</th>
                                                                <th>Sub-Quota Allocation</th>
                                                                <th>Admission Channel / Criteria</th>
                                                        </tr>
                                                </thead>
                                                <tbody>
                                                        <tr>
                                                                <td data-label="Sl. No.">1.</td>
                                                                <td data-label="Quota Category"><strong>Management
                                                                                Quota</strong></td>
                                                                <td data-label="Allocation">20% of Total LE Intake</td>
                                                                <td data-label="Admission Channel">Exempt from entrance exam
                                                                        mandate; satisfying basic diploma qualifying criteria.
                                                                </td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Sl. No.">2.</td>
                                                                <td data-label="Quota Category"><strong>Entrance Exam Merit
                                                                                Quota</strong></td>
                                                                <td data-label="Allocation">40% of Total LE Intake</td>
                                                                <td data-label="Admission Channel">Ranked strictly based on
                                                                        performance in recognized State Level Lateral Entry
                                                                        Exams (e.g., AP ECET) or the University Entrance Exam.
                                                                </td>
                                                        </tr>
                                                        <tr>
                                                                <td data-label="Sl. No.">3.</td>
                                                                <td data-label="Quota Category"><strong>Diploma Merit
                                                                                Quota</strong></td>
                                                                <td data-label="Allocation">40% of Total LE Intake</td>
                                                                <td data-label="Admission Channel">Ranked strictly based on the
                                                                        academic merit (aggregate percentage) achieved in the
                                                                        qualifying Engineering Diploma.</td>
                                                        </tr>
                                                </tbody>
                                        </table>
                                </div>

                                <h3 class="adm-subsection">B.II.4. The Cascade Rule (Sliding Mechanism)</h3>
                                <p>To ensure maximum seat occupancy, if seats remain vacant in the Entrance Exam Merit Quota
                                        after the final round of counselling, those vacant seats will automatically cascade to
                                        the Diploma Merit Quota.</p>

                                <h3 class="adm-subsection">B.II.5. Tie-Breaker Rule (Applicable to All Lateral Entry Streams)
                                </h3>
                                <p>In the event of identical normalized scores or ranks within any sub-quota, the following
                                        tie-breaking rule is applied:</p>
                                <ul>
                                        <li><strong>Application Chronology:</strong> The candidate with the lower,
                                                chronologically earlier application registration number will be ranked higher.
                                        </li>
                                </ul>

                                <hr class="adm-divider">

                                <!-- Fee Refund -->
                                <div class="adm-policy-item">
                                        <strong>Fee Refund Policy:</strong>
                                        <span>Cancellations and refunds are processed strictly aligned with the prevailing UGC
                                                Notification/Circular <strong>(D.O.No.F.2-71/2022 (CPP-II) (c-114546) Dated
                                                        12.06.2024)</strong> on the Refund of Fees and Non-Retention of Original
                                                Certificates. Standard percentages of fee refunds shall be applicable as per the
                                                mandate.</span>
                                </div>

                        </div>
                </div>
        </div>

@endsection