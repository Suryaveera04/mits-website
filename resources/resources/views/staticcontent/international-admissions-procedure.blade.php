@extends('layouts.app1')
@section('content')
    <title>International Admissions AY 2026-27 | MITS Deemed to be University</title>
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

        /* Category pill tags */
        .adm-page .adm-pill-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 10px 0 20px;
            padding: 0;
            list-style: none;
        }

        .adm-page .adm-pill-list li {
            background: var(--crimson-light);
            border: 1px solid rgba(178, 7, 16, .2);
            color: var(--crimson-dark);
            font-size: 13px;
            font-weight: 500;
            padding: 5px 13px;
            border-radius: 20px;
        }

        .adm-page .adm-pill-list li::before {
            display: none;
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

        /* Equivalence grid */
        .adm-page .adm-equiv-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 12px 0 20px;
        }

        .adm-page .adm-equiv-item {
            text-align: center;
            background: var(--mist);
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            padding: 12px 8px;
        }

        .adm-page .adm-equiv-item .eq-foreign {
            font-size: 12px;
            font-weight: 600;
            color: var(--crimson);
            margin-bottom: 4px;
        }

        .adm-page .adm-equiv-item .eq-arrow {
            font-size: 16px;
            color: var(--gold);
            line-height: 1;
            margin: 2px 0;
        }

        .adm-page .adm-equiv-item .eq-indian {
            font-size: 12px;
            color: var(--slate);
        }

        .adm-page .adm-divider {
            border: none;
            border-top: 1px dashed var(--border);
            margin: 36px 0;
        }

        @media (max-width: 700px) {
            .adm-page .adm-hero {
                padding: 32px 24px 24px;
            }

            .adm-page .adm-hero h1 {
                font-size: 1.5rem;
            }

            .adm-page .adm-body {
                padding: 24px;
            }

            .adm-page .adm-wrap {
                margin: 0;
                border-radius: 0;
            }

            .adm-page .adm-equiv-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>

    <div class="adm-page">
        <div class="adm-wrap">

            <!-- Hero -->
            <div class="adm-hero">
                <p class="adm-hero-eyebrow">MITS Deemed to be University · Madanapalle</p>
                <h1>International Admission Policy</h1>
                <p class="adm-hero-subtitle">For Academic Programs: B.Tech, BBA, BCA, M.Tech, MBA, MCA</p>
                <div class="adm-hero-meta">
                    <span class="adm-badge">AY 2026-27</span>
                </div>
            </div>

            <!-- Body -->
            <div class="adm-body">

                <p class="adm-intro">This Admission Policy of Madanapalle Institute of Technology &amp; Science (MITS)
                    Deemed to be University, Madanapalle covers admissions into regular programs for International Students,
                    including Lateral Entry Admissions into the 2<sup>nd</sup> year of the B.Tech program.</p>

                <!-- Section -->
                <div class="adm-section-heading">
                    <h2>International Admissions Policy Framework</h2>
                </div>

                <h3 class="adm-subsection">Preamble &amp; Regulatory Compliance</h3>
                <p>This framework governs the admission of international applicants to ensure a transparent, merit-based,
                    and equitable process.</p>

                <h3 class="adm-subsection">Applicable Academic Programs</h3>
                <ul class="adm-pill-list">
                    <li>B.Tech (UG)</li>
                    <li>BBA (UG)</li>
                    <li>BCA (UG)</li>
                    <li>MBA (PG)</li>
                    <li>MCA (PG)</li>
                    <li>M.Tech (PG)</li>
                </ul>

                <h3 class="adm-subsection">Category Definitions: Who Can Apply</h3>
                <p>MITS admits candidates under the Foreign / NRI category (International) strictly on fulfilling the
                    designated eligibility requirements. Seats under this category are exclusively available for:</p>
                <ul>
                    <li>Foreign Nationals</li>
                    <li>Candidates with NRI status</li>
                    <li>Candidates sponsored by relatives with NRI status</li>
                    <li>Overseas Citizen of India (OCI)</li>
                    <li>Persons of Indian Origin (PIO)</li>
                </ul>

                <hr class="adm-divider">

                <h3 class="adm-subsection">Seat Allocation and Admission Process</h3>
                <ul>
                    <li><strong>Allocation:</strong> MITS allocates <strong>15%</strong> of seats under the Foreign / NRI
                        category.</li>
                    <li><strong>NRI Sponsorship:</strong> Sponsored candidates may be backed by parents, siblings of
                        parents, siblings of the candidate, grandparents, or the spouse of the candidate. The sponsor must
                        be a foreign national or hold verified NRI status.</li>
                    <li><strong>Process:</strong> All admissions to UG and PG programs under this category will be processed
                        on a first-come-first-serve merit basis, subject to the applicant's performance in the 10+2 (for UG)
                        or Bachelor's Degree (for PG) or equivalent examination.</li>
                    <li><strong>Entrance Exams:</strong> There will be <strong>NO entrance examinations</strong> for this
                        category.</li>
                    <li><strong>Exclusivity Rule:</strong> Candidates confirming admission here by paying the first-year fee
                        cannot simultaneously hold an admission under the General Merit category.</li>
                </ul>

                <hr class="adm-divider">

                <h3 class="adm-subsection">General Qualifications &amp; Equivalence</h3>
                <p>Applicants seeking admission to UG or PG programs must have obtained their qualifications from a
                    recognized Board or University. For PG programs (MBA, MCA, M.Tech), candidates <strong>MUST</strong>
                    possess a Bachelor's degree of a minimum 3 years' duration from a recognized University. Candidates with
                    foreign qualifications must submit an equivalency certificate from the <strong>Association of Indian
                        Universities (AIU), New Delhi</strong>.</p>

                <h3 class="adm-subsection">Undergraduate (UG) Admission Qualifications</h3>
                <p>The following Boards/Qualifications are recognized:</p>
                <ul>
                    <li>10+2 of India obtained from recognized Central (CBSE / ISC) or State Boards.</li>
                    <li>GCE 'A' Levels &amp; International Baccalaureate (IB).</li>
                    <li>12 Year High School Diploma from accredited Schools of USA.</li>
                    <li>12 years General Secondary Education Certificate of the Ministry of Education — Bahrain, Egypt,
                        Jordan, Kuwait, Oman, Saudi Arabia, UAE, and other Gulf countries.</li>
                    <li>Intermediate / Senior Secondary / Higher Secondary examinations of approved Boards in Bangladesh,
                        Bhutan, Nepal, etc.</li>
                </ul>

                <h4>British &amp; Cambridge GCE 'A' Levels Equivalence</h4>
                <div class="adm-equiv-grid">
                    <div class="adm-equiv-item">
                        <div class="eq-foreign">IGCSE / GCSE / GCE 'O' Levels</div>
                        <div class="eq-arrow">↓</div>
                        <div class="eq-indian">10<sup>th</sup> Grade (Indian Board)</div>
                    </div>
                    <div class="adm-equiv-item">
                        <div class="eq-foreign">Advanced Subsidiary (AS) Level</div>
                        <div class="eq-arrow">↓</div>
                        <div class="eq-indian">11<sup>th</sup> Grade (Indian Board)</div>
                    </div>
                    <div class="adm-equiv-item">
                        <div class="eq-foreign">GCE 'A' Levels</div>
                        <div class="eq-arrow">↓</div>
                        <div class="eq-indian">12<sup>th</sup> Grade (Indian Board)</div>
                    </div>
                </div>
                <div class="adm-note">
                    <strong>Requirements:</strong> Candidates must have a minimum of 5 passes at IGCSE / GCSE / GCE 'O'
                    Levels (including English), plus a minimum of 2–3 subjects at the GCE Advanced Level, depending on
                    specific program prerequisites (e.g., 3 subjects including Physics and Math for B.Tech).
                </div>

                <h4>International Baccalaureate (IB) Diploma &amp; Certificate</h4>
                <p>Candidates must take a minimum of 3 subjects at the Higher Level (HL) and 3 subjects at the Standard
                    Level (SL). Candidates must secure an overall minimum of <strong>24 points</strong> (12 points in HL and
                    12 points in SL for Diploma holders), with a minimum of 3 points in each subject, and should meet the
                    subject-wise eligibility laid down by statutory bodies.</p>

                <hr class="adm-divider">

                <h3 class="adm-subsection">Post Graduate (PG) Admission</h3>
                <p>A candidate shall be eligible for admission to a Master's degree program on successfully completing the
                    prescribed Under Graduate (UG) program of minimum three years' duration from a recognized University and
                    is eligible for the award of degree.</p>

                <hr class="adm-divider">

                <h3 class="adm-subsection">Visa, Registration &amp; Legal Compliance</h3>
                <ul>
                    <li><strong>Visa:</strong> International students must enter and reside on campus exclusively on a valid
                        Student Visa. Admissions will not be granted to international students on a Tourist Visa.</li>
                    <li><strong>e-FRRO Registration:</strong> All international students must register online through the
                        e-FRRO portal within <strong>14 days</strong> of their arrival in India. OCI cardholders are exempt
                        from FRRO registration but must secure Form C (from the accommodation provider) and Form S (from the
                        college office).</li>
                    <li><strong>Residential Permit (RP):</strong> RPs are issued by the concerned FRRO. Renewals or
                        extensions must be applied for at least one month prior to the expiry of the current RP or stay
                        visa.</li>
                    <li><strong>Travel:</strong> Students must produce their RP during travel and surrender it to the
                        immigration officer at the airport upon final departure after course completion.</li>
                    <li><strong>Legal Adherence:</strong> Students must obey the law of the land. If a passport is lost, a
                        complaint must be registered immediately at the concerned police station. Overstaying beyond the
                        permissible visa limit is strictly prohibited.</li>
                </ul>

            </div>
        </div>
    </div>

@endsection