@extends('layouts.app1')
@section('content')
<title>Grievance Redressal AY 2026-27 | MITS Deemed to be University</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap');

:root {
    --crimson:       #B20710;
    --crimson-dark:  #8C0509;
    --crimson-light: #fdf1f1;
    --gold:          #EEB311;
    --gold-light:    #FFF8E1;
    --charcoal:      #1E1E2C;
    --slate:         #4A4A5A;
    --mist:          #F6F7FB;
    --white:         #FFFFFF;
    --border:        #E4E7EF;
    --shadow-sm:     0 2px 8px rgba(30,30,44,.06);
    --shadow-md:     0 6px 24px rgba(30,30,44,.10);
    --radius-card:   12px;
    --radius-sm:     6px;
}

*, *::before, *::after { box-sizing: border-box; }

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
    color: rgba(255,255,255,.65);
    margin: 0 0 10px;
    position: relative;
}
.adm-page .adm-hero h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--white);
    margin: 0 0 16px;
    line-height: 1.25;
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

.adm-page .adm-body p {
    margin: 0 0 14px;
    color: var(--slate);
}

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

/* Info cards for committee / contact */
.adm-page .adm-card-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 10px;
    margin: 16px 0 24px;
}
.adm-page .adm-card {
    display: flex;
    align-items: center;
    gap: 16px;
    background: var(--mist);
    border: 1px solid var(--border);
    border-left: 4px solid var(--crimson);
    border-radius: var(--radius-sm);
    padding: 13px 18px;
}
.adm-page .adm-card strong {
    font-size: 11px;
    font-weight: 700;
    color: var(--crimson);
    text-transform: uppercase;
    letter-spacing: .5px;
    min-width: 110px;
    flex-shrink: 0;
}
.adm-page .adm-card span {
    font-size: 14px;
    color: var(--slate);
}

/* Policy items with strong labels */
.adm-page .adm-policy-list {
    margin: 0 0 18px 0;
    padding: 0;
    list-style: none;
}
.adm-page .adm-policy-list li {
    display: flex;
    gap: 12px;
    padding: 12px 16px;
    margin-bottom: 8px;
    background: var(--mist);
    border-radius: var(--radius-sm);
    border-left: 3px solid var(--crimson);
    color: var(--slate);
    font-size: 14.5px;
    align-items: flex-start;
}
.adm-page .adm-policy-list li strong {
    color: var(--crimson-dark);
    white-space: nowrap;
    flex-shrink: 0;
}

.adm-page .adm-note {
    background: var(--gold-light);
    border-left: 4px solid var(--gold);
    border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
    padding: 14px 18px;
    margin: 18px 0;
    color: #5a4800;
    font-size: 14px;
}

.adm-page .adm-divider {
    border: none;
    border-top: 1px dashed var(--border);
    margin: 36px 0;
}

@media (max-width: 700px) {
    .adm-page .adm-hero { padding: 32px 24px 24px; }
    .adm-page .adm-hero h1 { font-size: 1.5rem; }
    .adm-page .adm-body { padding: 24px; }
    .adm-page .adm-wrap { margin: 0; border-radius: 0; }

}
</style>

<div class="adm-page">
    <div class="adm-wrap">

        <!-- Hero -->
        <div class="adm-hero">
            <p class="adm-hero-eyebrow">MITS Deemed to be University · Madanapalle</p>
            <h1>Grievance Redressal</h1>
            <div class="adm-hero-meta">
                <span class="adm-badge">AY 2026-27</span>
            </div>
        </div>

        <!-- Body -->
        <div class="adm-body">

            <div class="adm-section-heading">
                <h2>Grievance Redressal</h2>
            </div>

            <!-- AGRC -->
            <h3 class="adm-subsection">Admissions Grievance Redressal Committee (AGRC)</h3>
            <p>An AGRC is established in compliance with UGC Regulations to resolve disputes regarding the Unified Merit List, score normalization, seat allocation, and scholarship distribution.</p>

            <ul>
                <li>Grievances must be filed via the official portal within <strong>72 hours</strong> of merit list or allotment publication.</li>
                <li>No candidate's admission is finalized or cancelled while their formal grievance is actively under review by the AGRC.</li>
            </ul>

            <p style="margin-bottom:10px;font-weight:600;color:var(--charcoal);">Committee Composition</p>
            <div class="adm-card-grid">
                <div class="adm-card">
                    <strong>Chairperson</strong>
                    <span>Vice-Chancellor</span>
                </div>
                <div class="adm-card">
                    <strong>Convener</strong>
                    <span>Director of Admissions</span>
                </div>
                <div class="adm-card">
                    <strong>Member</strong>
                    <span>Controller of Examinations</span>
                </div>
                <div class="adm-card">
                    <strong>Member</strong>
                    <span>Legal Advisor</span>
                </div>
                <div class="adm-card">
                    <strong>Member</strong>
                    <span>Coordinator of SC &amp; ST Cell</span>
                </div>
            </div>

            <hr class="adm-divider">

            <!-- Administrative Contact -->
            <h3 class="adm-subsection">Administrative Contact</h3>
            <p>To ensure a streamlined process for overseas candidates, all initial assessments, document verification, and equivalence checks will be managed directly through the Director's office.</p>

            <hr class="adm-divider">

            <!-- Legal Policy -->
            <h3 class="adm-subsection">Legal &amp; Administrative Policy</h3>
            <ul class="adm-policy-list">
                <li>
                    <strong>Right of Revocation:</strong>
                    The institution reserves the absolute right to cancel admission and forfeit all fees if a candidate submits forged documents, false information, or engages in malpractice during MITSUCET.
                </li>
                <li>
                    <strong>Jurisdiction:</strong>
                    All admission disputes, including ranking grievances and fee refunds, are subject exclusively to the legal jurisdiction of the courts located in Madanapalle, Andhra Pradesh.
                </li>
            </ul>

            <hr class="adm-divider">

            <!-- Fee Refund -->
            <h3 class="adm-subsection">Fee Refund Policy</h3>
            <div class="adm-note">
                Cancellations and refunds are processed strictly aligned with the prevailing UGC Notification/Circular <strong>(D.O.No.F.2-71/2022 (CPP-II) (c-114546) Dated 12.06.2024)</strong> on the Refund of Fees and Non-Retention of Original Certificates. Standard percentages of fee refunds shall be applicable as per the mandate.
            </div>

        </div>
    </div>
</div>

@endsection
