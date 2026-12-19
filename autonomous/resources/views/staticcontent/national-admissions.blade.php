@extends('layouts.app1')
@section('content')

        <style>
                .enquiry-button {
                        display: inline-flex;
                        align-items: center;
                        background-color: #990000;
                        color: white;
                        padding: 0.6rem 1.2rem;
                        font-weight: 600;
                        border-radius: 30px;
                        text-decoration: none;
                        transition: background-color 0.3s ease, transform 0.3s ease;
                        box-shadow: 0 3px 8px rgba(153, 0, 0, 0.3);
                }

                .enquiry-button span {
                        margin-left: 0.5rem;
                        display: inline-block;
                        transition: transform 0.3s ease;
                }

                .enquiry-button:hover,
                .enquiry-button:focus {
                        background-color: #cc0000;
                        text-decoration: none;
                        transform: translateY(-2px);
                        box-shadow: 0 8px 20px rgba(204, 0, 0, 0.5);
                }

                .enquiry-button:hover span,
                .enquiry-button:focus span {
                        transform: translateX(6px);
                }
        </style>

        <style>
                .fee-table-2 {
                        width: 100%;
                        border-collapse: collapse;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        box-shadow: 0 4px 15px rgba(153, 0, 0, 0.15);
                        border-radius: 16px;
                        overflow: hidden;
                }

                .fee-table-2 thead {
                        background: linear-gradient(90deg, #990000, #cc0000);
                        color: white;
                        text-align: center;
                }

                .fee-table-2 th,
                .fee-table-2 td {
                        padding: 14px 20px;
                        border-bottom: 1px solid #f4cccc;
                        text-align: center;
                }

                .fee-table-2 tbody tr {
                        background: #fff;
                        transition: background-color 0.3s ease;
                }

                .fee-table-2 tbody tr:hover {
                        background-color: #f7d9d9;
                        color: #990000;
                        cursor: pointer;
                }

                .fee-table-2 tbody tr:last-child td {
                        border-bottom: none;
                }
        </style>
        <div class="inner-banner">
                <img src="images/inner-banner.jpg" alt="">
                <h1>National Admissions</h1>
        </div>
        <div class="dcm">
                <div class="container">
                        <div class="submenu border-bottom pb-3">
                                <div class="flex">
                                        <div class="left">
                                                <ul class="d-flex flex-start" id="library-tabs">
                                                        <li>
                                                                <a href="" class="active" data-tab="tab-1">About</a>
                                                        </li>
                                                        <li>
                                                                <a href="https://mits.ac.in/programmes">Programes Offered</a>
                                                        </li>
                                                        <li>
                                                                <a href="pdf/admission-criteria.pdf" data-tab="tab-2">Admission
                                                                        Criteria</a>
                                                        </li>
                                                        <li>
                                                                <a href="https://mits.ac.in/international-admission"
                                                                        data-tab="tab-3">International Admission</a>
                                                        </li>
                                                </ul>
                                        </div>
                                        <div class="right">
                                                <a href="https://mits.ac.in/admission-form" class="enquiry-button"
                                                        target="_blank" rel="noopener">
                                                        Enquiry Now
                                                        <span class="fa-solid fa-arrow-right"></span>
                                                </a>
                                        </div>
                                </div>

                        </div>
                </div>
        </div>
        <div class="cse-section tabs-content active">
                <div class="container">
                        <div class="dce-flex">
                                <div class="left">
                                        <div class="heading">National Admissions Policy Process </div>
                                        <div class="text">
                                                <p style="text-align:justify">A candidate should possess the eligibility of 10+2
                                                        qualification from the Board of Intermediate, Government of Andhra
                                                        Pradesh &amp; Telangana, or any other equivalent examination recognized
                                                        as equivalent thereto, with Mathematics, Physics and Chemistry as his /
                                                        her optional subjects.</p>

                                                <p style="text-align:justify">In order to step into a four-year degree course in
                                                        Engineering, a student except those from the NRI quota must qualify in
                                                        &ldquo;Engineering, Agricultural Sciences and Pharmacy Common Entrance
                                                        Test&rdquo; (EAPCET), a State-Level Entrance Test conducted by the Govt.
                                                        of Andhra Pradesh. Students who qualify in EAPCET entrance test will be
                                                        admitted, strictly on merit basis.</p>

                                                <p style="text-align:justify">The Convener of EAPCET admits students based on
                                                        the merit secured in Intermediate or an equivalent examination and the
                                                        rank secured in EAPCET.</p>

                                                <p style="text-align:justify">The Convener of ECET admits 10% of the candidates
                                                        from the stream of Diploma holders, who pass in a diploma from Andhra
                                                        Pradesh State Government or an equivalent examination.</p>

                                                <p style="text-align:justify">Fee Particulars are subject to change from time to
                                                        time as per the directions in the Government Order.</p>

                                                <!-- <h3 style="text-align:center"><strong><a
                                                                                                                                                                        href="https://forms.office.com/r/wMDMYVvNjM"
                                                                                                                                                                        target="_blank">Online Payment Mode Link -
                                                                                                                                                                        Convenor</a></strong></h3>

                                                                                                                                                <h3 style="text-align:center"><strong><a href="http://mitsims.in"
                                                                                                                                                                        target="_blank">Online Payment Mode Link -
                                                                                                                                                                        Management</a></strong></h3> -->

                                        </div>

                                        <div class="row g-4 mb-5">
                                                <div class="col-12">
                                                        <div class="card card-animate border-0 shadow-sm h-100 p-4"
                                                                style="background: linear-gradient(135deg, #ffe6e6, #fff); border-radius:1rem;">
                                                                <div class="d-flex align-items-center mb-3"
                                                                        style="color:#990000;">
                                                                        <i class="bi bi-shield-check fs-2 me-3"></i>
                                                                        <h5 class="fw-semibold mb-0">Payment Mode</h5>
                                                                </div>
                                                                <p style="color:#555; text-align: center;">
                                                                        Online Payment Mode Link
                                                                </p>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                                <div class="dce-right">
                                        <h2 class="bg-red">Contact us for Admissions</h2>
                                        <div class="boxr">
                                                <ul>
                                                        <li class="d-flex flex-start">
                                                                <i class="fa-solid fa-envelope"></i>
                                                                <p>
                                                                        <span>E Mail : </span>
                                                                        <a href="/cdn-cgi/l/email-protection"
                                                                                class="__cf_email__"
                                                                                data-cfemail="0f6e6b62667c7c6660617c4f62667b7c216e6c216661">[email&#160;protected]</a>
                                                                </p>
                                                        </li>
                                                        <li class="d-flex flex-start border-bottom">
                                                                <i class="fa-solid fa-mobile"></i>
                                                                <p>
                                                                        <span>Mobile : </span>
                                                                        +91- 8712655132 / 8712655134 / 8712655138 / 9100601116
                                                                </p>
                                                        </li>
                                                        <li class="d-flex flex-start border-bottom">
                                                                <i class="fa-solid fa-phone"></i>
                                                                <p>
                                                                        <span>Phone : </span>
                                                                        +91-8571-280255, 280706, Extn : 102
                                                                </p>
                                                        </li>

                                                </ul>
                                        </div>

                                        <div class="boxr">
                                                <h2 class="bg-red">Admission-B Category</h2>
                                                <ul class="pdf-dowload">
                                                        <li>
                                                                <a href="#" class="d-flex justify-content-between">
                                                                        <span>Download Application Form</span>
                                                                        <i class="fa-solid fa-download"></i></a>
                                                        </li>
                                                </ul>
                                        </div>
                                </div>
                        </div>
                </div>
                <div class="fees-structure">
                        <div class="container">
                                <div class="heading text-center">Fee Structure for B.Tech Programmes
                                        <span class="span-block">Academic Year 2025-26 (per annum)</span>
                                </div>
                                <div class="table-responsive">
                                        <table class="fee-table-2">
                                                <thead>
                                                        <tr>
                                                                <th>Programme</th>
                                                                <th>Tuition Fee (₹ / Year)</th>
                                                                <th>Admission Fee (₹)</th>
                                                                <th>Other Charges (₹)</th>
                                                                <th>Total (₹)</th>
                                                        </tr>
                                                </thead>
                                                <tbody>
                                                        <tr>
                                                                <td>B.Tech Computer Science</td>
                                                                <td>150,000</td>
                                                                <td>25,000</td>
                                                                <td>10,000</td>
                                                                <td>185,000</td>
                                                        </tr>
                                                        <tr>
                                                                <td>M.Tech Data Science</td>
                                                                <td>120,000</td>
                                                                <td>20,000</td>
                                                                <td>9,000</td>
                                                                <td>149,000</td>
                                                        </tr>
                                                        <tr>
                                                                <td>MBA</td>
                                                                <td>110,000</td>
                                                                <td>20,000</td>
                                                                <td>8,000</td>
                                                                <td>138,000</td>
                                                        </tr>
                                                        <tr>
                                                                <td>MCA</td>
                                                                <td>100,000</td>
                                                                <td>18,000</td>
                                                                <td>7,000</td>
                                                                <td>125,000</td>
                                                        </tr>
                                                        <tr>
                                                                <td>Ph.D. Full Time</td>
                                                                <td>60,000</td>
                                                                <td>15,000</td>
                                                                <td>5,000</td>
                                                                <td>80,000</td>
                                                        </tr>
                                                </tbody>
                                        </table>
                                </div>

                                <!-- <img src="https://mits.ac.in/fees25-26.jpg" alt=""> -->
                                <!-- <table class="table">
                                                                                                                                                                                            <thead class="thead-dark">
                                                                                                                                                                                                <tr>
                                                                                                                                                                                                    <th scope="col">Programmes</th>
                                                                                                                                                                                                    <th scope="col">Convernor Quota (Category A)*</th>
                                                                                                                                                                                                    <th scope="col">Management Quota (Category B)</th>
                                                                                                                                                                                                </tr>
                                                                                                                                                                                            </thead>
                                                                                                                                                                                            <tbody>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Computer Science &amp; Engineering</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,99,000/</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Computer Science &amp; Engineering (Artificial Intelligence)</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,99,000/-</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Computer Science &amp; Engineering (AI &amp; ML)</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,99,000/-</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Computer Science &amp; Engineering (Data Science)</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,99,000/-</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Computer Science &amp; Engineering (Cyber Security)</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,99,000/-</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Electronics &amp; Communication Engineering</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,69,000/-</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Electrical &amp; Electronics Engineering</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,26,000/-</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Mechanical Engineering</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,26,000/-</td>
                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>B.Tech - Civil Engineering</td>
                                                                                                                                                                                                        <td>Rs.67,800/-</td>
                                                                                                                                                                                                        <td>Rs.1,26,000/-</td>
                                                                                                                                                                                                    </tr>

                                                                                                                                                                                            </tbody>
                                                                                                                                                                                        </table> -->
                                <!-- <p>* Subject to Govt. Regulations</p> -->
                        </div>
                </div>

                <!-- <div class="fees-structure">
                                                                                                                                                                                    <div class="container">
                                                                                                                                                                                        <div class="heading text-center">Fee Structure for PG Programmes
                                                                                                                                                                                            <span class="span-block">Academic Year 2024-25 (per annum)</span>
                                                                                                                                                                                        </div>
                                                                                                                                                                                        <table class="table">
                                                                                                                                                                                            <thead class="thead-dark">
                                                                                                                                                                                                <tr>
                                                                                                                                                                                                    <th scope="col">Programmes</th>
                                                                                                                                                                                                    <th scope="col">Fee Details</th>

                                                                                                                                                                                                </tr>
                                                                                                                                                                                            </thead>
                                                                                                                                                                                            <tbody>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>Master of Business Administration</td>
                                                                                                                                                                                                        <td>Rs.60,000/-</td>

                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>Master of Computer Applications</td>
                                                                                                                                                                                                        <td>Rs.52,800/-</td>

                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>M.Tech - Computer Science &amp; Engineering (CSE)</td>
                                                                                                                                                                                                        <td>Rs.50,000/-</td>

                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                            <tr>
                                                                                                                                                                                                        <td>M.Tech - VSLI Design &amp; Embedded Systems (ECE)</td>
                                                                                                                                                                                                        <td>Rs.50,000/-</td>

                                                                                                                                                                                                    </tr>

                                                                                                                                                                                            </tbody>
                                                                                                                                                                                        </table>
                                                                                                                                                                                    </div>

                                                                                                                                                                                </div> -->
        </div>

        <!--International Admission-->

        <!--<div class="cse-section tabs-content" id="tab-3">-->
        <!--    <div class="container">-->
        <!--        <div class="dce-flex">-->
        <!--            <div class="left">-->
        <!--                <div class="dcs-accordian">-->
        <!--                <ul class="accordian">-->
        <!--                    <li>-->
        <!--                        <h4 class="">MITS International Admissions </h4>-->
        <!--                        <div class="text" >Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and Pleasant environs of Madanapalle and is ideally located on a sprawling 30 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle.</div>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <h4 class="">Gulf Nations</h4>-->
        <!--                        <div class="text" style="display: none;">-->
        <!--                            <p>For Admissions Contact:<br>-->
        <!--                               Mr. K. MD. Riyaz Ali<br>-->
        <!--                               Asst. Administrative Officer (Admissions)<br>-->
        <!--                               +91-8008570678<br>-->
        <!--                            riyazalikmd@mits.ac.in</p>-->
        <!--                        </div>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <h4 class="">Nepal </h4>-->
        <!--                        <div class="text" style="display: none;">-->
        <!--                            <p>-->
        <!--                                For Admissions Contact:<br>-->
        <!--                                Mr. Surya Bahadur<br>-->
        <!--                                Administrative Officer (Admissions)<br>-->
        <!--                                +91-9100907315<br>-->
        <!--                                suryabahadur@mits.ac.in-->
        <!--                            </p>-->
        <!--                        </div>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <h4 class="">Bhutan</h4>-->
        <!--                        <div class="text" style="display: none;">-->
        <!--                            <p>-->
        <!--                                For Admissions Contact:<br>-->
        <!--                                Mr. G. Sreenivasulu<br>-->
        <!--                                Asst.Administrative Officer (Admissions)<br>-->
        <!--                                +91-8008570076<br>-->
        <!--                                sreenivasulug@mits.ac.in-->
        <!--                            </p>-->
        <!--                        </div>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <h4 class="">Bangladesh</h4>-->
        <!--                        <div class="text" style="display: none;">-->
        <!--                            <p>-->
        <!--                                For Admissions Contact:<br>-->
        <!--                                Administrative Officer (Admissions)<br>-->
        <!--                                +91-8008570069<br>-->
        <!--                                admissions@mits.ac.in-->
        <!--                            </p>-->
        <!--                        </div>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <h4 class="">Srilanka</h4>-->
        <!--                        <div class="text" style="display: none;">-->
        <!--                            <p>-->
        <!--                                For Admissions Contact:<br>-->
        <!--                               Mr. J.T.Drupad<br>-->
        <!--                                Asst.Administrative Officer (Admissions)<br>-->
        <!--                                +91-8008570685<br>-->
        <!--                                drupadjt@mits.ac.in-->
        <!--                            </p>-->
        <!--                        </div>-->
        <!--                    </li>-->
        <!--                    <li>-->
        <!--                        <h4 class="">Port Blair</h4>-->
        <!--                        <div class="text" style="display: none;">-->
        <!--                            <p>-->
        <!--                                For Admissions Contact:<br>-->
        <!--                               Mr. Veerappan Karthikeyan<br>-->
        <!--                                Manager (Overseas Admissions)<br>-->
        <!--                                +91-9100907314<br>-->
        <!--                                karthikeyanv@mits.ac.in-->
        <!--                            </p>-->
        <!--                        </div>-->
        <!--                    </li>-->
        <!--                </ul>-->
        <!--            </div>-->
        <!--            </div>-->
        <!--            <div class="dce-right">-->
        <!--                <h2 class="bg-red">MITS</h2>-->
        <!--                <div class="boxr admission-btn">-->
        <!--                   <a href="admissions" class="">Admission Details</a>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->

@endsection