@extends('layouts.app1')
@section('content')


    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Public Self Disclosure

        </h1>
    </div>

    <style>
        .public-disclosure {
            font-family: Calibri, sans-serif;
            font-size: 14px;
            margin: 30px;
            background-color: #ffffff;
            color: #333;
        }

        .public-disclosure h2 {
            text-align: center;
            color: #990000;
        }

        .public-disclosure details {
            margin-bottom: 20px;
            border: 1px solid #990000;
            padding: 15px;
            border-radius: 8px;
            background: #fff7f7;
            box-shadow: 0 2px 6px rgba(153, 0, 0, 0.1);
        }

        .public-disclosure summary {
            font-weight: bold;
            font-size: 1.5em;
            color: #990000;
            cursor: pointer;
            padding-bottom: 10px;
        }

        .public-disclosure table {
            width: 100%;
            border-collapse: collapse;
        }

        .public-disclosure th,
        .public-disclosure td {
            border: 1px solid #990000;
            padding: 8px;
            vertical-align: top;
        }

        .public-disclosure th {
            background-color: #990000;
            color: white;
        }

        .public-disclosure a {
            color: #990000;
            text-decoration: none;
            font-weight: 500;
        }

        .public-disclosure a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="ex-center">

        <div class="container">

            <div class="library-flex">

                <div class="left">
                    <br><br><br>
                    <div class="heading">&nbsp;&nbsp;&nbsp;<span>About Public Self Disclosure </span></div>

                </div>

                <div class="right">
                    <br>
                    <a href="https://mits.ac.in/assets/pdf/admin/psd.pdf" target="_blank" class="degital-btn">Download</a>

                </div>

            </div>

            <div class="submenu border-bottom pb-3" id="library-tabs">


                <!-- <h2 style="text-align: center; font-weight: bold; font-size: 1.5em; color: #990000;">Public Self Disclosure</h2> -->


                <div class="public-disclosure">
                    <!-- <details open> -->
                    <details>
                        <summary>1. About HEI</summary>
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>Sr. No.</th>
                                                                                                                                                                        <th>Title</th> -->
                                    <th>Subtitle</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td>1</td>
                                                                                                                                                                                                                <td>About HEI</td> -->
                                    <td>About Us - Overview:</td>
                                    <td><a href="https://www.mits.ac.in/university">View</a></td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Act and Statutes or MoA</td>
                                    <td><a
                                            href="https://mits.ac.in/assets/pdf/admin/MITS-MOA%20signed%2028.07.2025.pdf">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Institutional Development Plan</td>
                                    <td><a
                                            href="https://mits.ac.in/assets/pdf/admin/MITS%20DTBU%20IDP%202025-35.pdf">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Constituent Units / Affiliated Colleges</td>
                                    <td>NA</td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Accreditation / Ranking Status<br>NAAC<br>NBA<br>NIRF<br>MITS - Deemed to be
                                        University - Gazette Notification<br>MITS - Deemed to be
                                        University - Notifcation by UGC</td>
                                    <td><br><a
                                            href="https://mits.ac.in/public/uploads/naac/9b55cb6cdd40bf4ca955cdd3a5383031.pdf">View</a><br>
                                        <a href="https://mits.ac.in/public/uploads/NBA.pdf">View</a><br> <a
                                            href="https://mits.ac.in/nirf">View</a><br>
                                        <a
                                            href="https://mits.ac.in/assets/pdf/admin/Gazette%20Notification%20No.%209-1-2025-U.3A%20dated%2015.07.2025-1.pdf">View</a><br>
                                        <a
                                            href="https://mits.ac.in/assets/pdf/admin/MITS-%20DTBU%20Orders%20from%20UGC-%20U.3A-150725.pdf">View</a><br>
                                    </td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Recognition / Approval (2(f), 12B, etc. as applicable)</td>
                                    <td><a href="https://mits.ac.in/assets/pdf/admin/2f%20&%2012B.pdf">View</a></td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Annual Reports</td>
                                    <td><a href="https://mits.ac.in/annual-reports">View</a></td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Annual Accounts Including Balance Sheet, Income and Expenditure Account,
                                        Receipts
                                        and Payments Account Along with Audit Report</td>
                                    <td><a href="https://mits.ac.in/audit-statements">View</a></td>
                                </tr>
                                <tr>
                                    <!-- <td></td>
                                                                                                                                                                                                                <td></td> -->
                                    <td>Sponsoring Body Details, if any</td>
                                    <td>Ratakonda Ranga Reddy Educational Academy</td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>2. Administration</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Position</th>
                                    <th>Name</th>
                                    <th>Profile</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Chancellor</td>
                                    <td>Dr. N. Vijaya Bhaskar Choudary</td>
                                    <td><a href="https://mits.ac.in/chancellor">View</a></td>
                                </tr>
                                <tr>
                                    <td>Pro Chancellor</td>
                                    <td>Sri. N. Dwarakanath Naidu</td>
                                    <td><a href="https://mits.ac.in/pro-chancellor">View</a></td>
                                </tr>
                                <tr>
                                    <td>Vice-Chancellor</td>
                                    <td>Dr. C. Yuvaraj</td>
                                    <td><a href="https://mits.ac.in/vice-chancellor">View</a></td>
                                </tr>
                                <tr>
                                    <td>Pro Vice-Chancellor</td>
                                    <td>-</td>
                                    <td><a href="#">View</a></td>
                                </tr>
                                <tr>
                                    <td>Registrar</td>
                                    <td>Dr. D. Pradeep Kumar</td>
                                    <td><a href="https://mits.ac.in/registrar">View</a></td>
                                </tr>
                                <tr>
                                    <td>Principal (MITS Autonomous)</td>
                                    <td>Dr. P. Ramanathan</td>
                                    <td><a href="https://mits.ac.in/principal">View</a></td>
                                </tr>
                                <tr>
                                    <td>Finance Officer</td>
                                    <td>Mr. Anil Kumar P</td>
                                    <td><a href="https://mits.ac.in/finance-officer">View</a></td>
                                </tr>
                                <tr>
                                    <td>Controller of Examination</td>
                                    <td>Dr. V. Sai Kumar</td>
                                    <td><a href="https://mits.ac.in/controller-of-examinations">View</a></td>
                                </tr>
                                <tr>
                                    <td>Chief Vigilance Officer</td>
                                    <td>-</td>
                                    <td><a href="#">View</a></td>
                                </tr>
                                <tr>
                                    <td>Ombudsperson</td>
                                    <td>Prof. K. Dasaratha Ramaiah</td>
                                    <td><a href="https://mits.ac.in/ombudsperson">View</a></td>
                                </tr>
                                <tr>
                                    <td>Executive Council/Board of
                                        Governors by whatever name called
                                    </td>
                                    <td></td>
                                    <td><a
                                            href="https://mits.ac.in/assets/pdf/admin/Executive%20Council-Constitution-DTBU-2025.pdf">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Board of Management</td>
                                    <td>Ratakonda Ranga Reddy Educational Academy</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Academic Council</td>
                                    <td></td>
                                    <td><a
                                            href="https://mits.ac.in/assets/pdf/admin/Academic%20Council%20Constitution%20DTBU.pdf">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>BoS</td>
                                    <td></td>
                                    <td><a
                                            href="https://mits.ac.in/assets/pdf/admin/MITS-DTBU-BOS-AY(2025-2026).pdf">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Finance Committee – Composition and Members with Particulars</td>
                                    <td></td>
                                    <td><a
                                            href="https://mits.ac.in/assets/pdf/admin/Finance Committee - Order-DTBU-2025 (1).pdf">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Internal Complaint Committee</td>
                                    <td></td>
                                    <td><a href="https://mits.ac.in/icc">View</a></td>
                                </tr>
                                <tr>
                                    <td>Academic Leadership (Dean/Hod of Schools/Departments/Centres)</td>
                                    <td>Dean - Administration, International Relations & UGC-Affairs<br>
                                        Dean - Academics <br>
                                        Dean - School of Engineering <br>
                                        Dean - School of Computing <br>
                                        Dean - School of Management <br>
                                        Dean - Training & Skill Development <br>

                                    </td>
                                    <td><a href="https://mits.ac.in/deans">View</a><br>
                                        <a href="https://mits.ac.in/deans"></a><br>
                                        <a href="https://mits.ac.in/deans"></a><br>
                                        <a href="https://mits.ac.in/deans"></a><br>
                                        <a href="https://mits.ac.in/deans"></a><br>
                                        <a href="https://mits.ac.in/deans"></a><br>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>3. Academics</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Details of Academic Programs</td>
                                    <td><a href="https://mits.ac.in/progarmme">View</a></td>
                                </tr>
                                <tr>
                                    <td>Academic Calendar</td>
                                    <td><a href="https://mits.ac.in/academic-calenders">View</a></td>
                                </tr>
                                <tr>
                                    <td>Statutes//Ordinances Pertaining to Academics/Examinations
                                    </td>
                                    <td><a href="https://mits.ac.in/academic-regulations">View</a></td>
                                </tr>
                                <tr>
                                    <td>Schools /Departments/ Centres<br>
                                        1. School of Engineering<br>
                                        2. School of Computing<br>
                                        3. School of Management<br>
                                        4. School of Artificial Intelligence
                                    </td>
                                    <td><a href=""></a><br>
                                        <a href="https://mits.ac.in/school-of-engineering">View</a><br>
                                        <a href="https://mits.ac.in/school-of-computing">View</a><br>
                                        <a href="https://mits.ac.in/school-of-management">View</a><br>
                                        <a href="https://mits.ac.in/school-of-artificial-intelligence">View</a>
                                    </td>

                                </tr>
                                <tr>
                                    <td>Department/ School/ Centre Wise Faculty/ Staff Details with Photographs<br>

                                        Civil Engineering<br>
                                        Computer Science & Engineering<br>
                                        Computer Science & Engineering - Data Science<br>
                                        Computer Science & Engineering - Cyber Security<br>
                                        Master of Computer Applications<br>
                                        Electronics & Communication Engineering<br>
                                        Electrical & Electronics Engineering<br>
                                        Mechanical Engineering<br>
                                        Computer Science & Technology<br>
                                        Computer Science & Engineering - Artificial Intelligence<br>
                                        Computer Science and Engineering(AI and ML, CN)<br>
                                        Management Studies<br>
                                        Basic Sciences & Humanities<br>


                                    </td>
                                    <td><a href="#"></a><br>
                                        <a href="https://mits.ac.in/department/6">View</a><br>
                                        <a href="https://mits.ac.in/department/9">View</a><br>
                                        <a href="https://mits.ac.in/department/26">View</a><br>
                                        <a href="https://mits.ac.in/department/27">View</a><br>
                                        <a href="https://mits.ac.in/department/18">View</a><br>
                                        <a href="https://mits.ac.in/electronics-communication-engineering">View</a><br>
                                        <a href="https://mits.ac.in/department/11">View</a><br>
                                        <a href="https://mits.ac.in/department/8">View</a><br>
                                        <a href="https://mits.ac.in/department/4">View</a><br>
                                        <a href="https://mits.ac.in/department/28">View</a><br>
                                        <a href="https://mits.ac.in/cse-ai-ml">View</a><br>
                                        <a href="https://mits.ac.in/department/5">View</a><br>
                                        <a href="https://mits.ac.in/basic-sciences-humanities">View</a><br>
                                    </td>
                                </tr>
                                <tr>
                                    <td>List of UGC-Recognized ODL/Online Programs, if any</td>
                                    <td><a href="#">NA</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>IQAC</td>
                                    <td><a href="https://mits.ac.in/newiqac1">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Library</td>
                                    <td><a href="https://mits.ac.in/lib">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Academic Collaborations</td>
                                    <td><a href="https://mits.ac.in/international-relations">View</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>4. Admissions & Fee</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Prospectus (including fee structure for various programs)</td>
                                    <td><a href="https://mits.ac.in/assets/pdf/admin/Updated%20Prospectus.pdf">View</a></td>
                                </tr>

                                <tr>
                                    <td>Admission Process and Guidelines</td>
                                    <td><a href="https://mits.ac.in/admisson">View</a></td>
                                </tr>
                                <tr>
                                    <td>Fee Refund Policy</td>
                                    <td><a href="https://mits.ac.in/refund-policy">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>5. Research</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Research And Development Cell (Including Research and Consultancy Projects,
                                        Foreign
                                        Collaboration Industry Collaborations)</td>
                                    <td><a href="https://mits.ac.in/research">View</a></td>
                                </tr>
                                <tr>
                                    <td>Incubation Centre</td>
                                    <td><a href="https://mits.ac.in/innovation-center">View</a></td>
                                </tr>
                                <tr>
                                    <td>Start-Up Cell</td>
                                    <td><a href="https://mits.ac.in/nisp">View</a></td>
                                </tr>
                                <tr>
                                    <td>Entrepreneurship Cell</td>
                                    <td><a href="https://mits.ac.in/ed-cell">View</a></td>
                                </tr>
                                <tr>
                                    <td>Central Facilities</td>
                                    <td><a href="https://mits.ac.in/facilities">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>6. Student Life</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sports</td>
                                    <td><a href="https://mits.ac.in/facilities">View</a></td>
                                </tr>
                                <tr>
                                    <td>NSS<br>NCC</td>
                                    <td><a href="https://mits.ac.in/nss">View<br>
                                            <a href="https://mits.ac.in/ncc">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Hostels</td>
                                    <td><a href="#">View</a></td>
                                </tr>
                                <tr>
                                    <td>Placements and Its Activities</td>
                                    <td><a href="https://mits.ac.in/placement">View</a></td>
                                </tr>
                                <tr>
                                    <td>Details Of Student Grievance Redressal Committee (SGRC) And Ombudsperson</td>
                                    <td><a href="https://mits.ac.in/grc">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Health Facilities</td>
                                    <td><a href="https://mits.ac.in/facilities">View</a></td>
                                </tr>
                                <tr>
                                    <td>Internal Complaint Committee</td>
                                    <td><a href="https://mits.ac.in/icc">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Anti-Ragging Cell</td>
                                    <td><a href="https://mits.ac.in/anti-ragging">View</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Equal Opportunity Cell</td>
                                    <td><a href="https://mits.ac.in/eofc">View</a></td>
                                </tr>
                                <tr>
                                    <td>Socio-Economically Disadvantaged Groups Cell (SEDG)
                                    </td>
                                    <td><a href="https://mits.ac.in/sedg-cell">View</a></td>
                                </tr>
                                <tr>
                                    <td>Facilities for Differently Abled (e.g., Barrier-Free Environment)
                                    </td>
                                    <td><a href="https://mits.ac.in/facilities">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>7. Alumni</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Alumni Association</td>
                                    <td><a href="https://alumni.mits.ac.in/">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>8. Information Corner</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>RTI: Details of Central Public Information Officer (CPIO) and Appellate
                                        Authority
                                    </td>
                                    <td><a href="https://mits.ac.in/cpio">View</a></td>
                                </tr>
                                <tr>
                                    <td>Circulars and Notices</td>
                                    <td><a href="https://mits.ac.in/assets/pdf/admin/Circulars.pdf">View</a></td>
                                </tr>
                                <tr>
                                    <td>Announcements</td>
                                    <td><a href="https://mits.ac.in/university">View</a></td>
                                </tr>
                                <tr>
                                    <td>Newsletters</td>
                                    <td><a href="https://mits.ac.in/newsletter">View</a></td>
                                </tr>
                                <tr>
                                    <td>News, Recent Events & Achievements</td>
                                    <td><a href="https://mits.ac.in/university">View</a></td>
                                </tr>
                                <tr>
                                    <td>Job Openings</td>
                                    <td><a href="https://mits.ac.in/positionsoffered">View</a></td>
                                </tr>
                                <tr>
                                    <td>Reservation Roster </td>
                                    <td><a href="https://mits.ac.in/reservation-roster">View</a></td>
                                </tr>
                                <tr>
                                    <td>Study in India</td>
                                    <td><a href="https://studyinindia.gov.in/"></a>https://studyinindia.gov.in/</td>
                                </tr>
                                <tr>
                                    <td>Admission procedure and facilities provided to International Students</td>
                                    <td><a href="https://mits.ac.in/admisson">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>9. Picture Gallery</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Gallery</td>
                                    <td><a href="https://mits.ac.in/gallery">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </details>

                    <details>
                        <summary>10. Contact Us</summary>
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Information</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Address</td>
                                    <td>Madanapalle Institute of Technology & Science
                                        Post Box No: 14, Kadiri Road
                                        Angallu (V), Madanapalle-517325
                                        Annamayya District, Andhra Pradesh, India
                                    </td>
                                </tr>
                                <tr>
                                    <td>Phone</td>
                                    <td>+91-8571-280255; 280706</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>admissions@mits.ac.in</td>
                                </tr>
                                <tr>
                                    <td>Map</td>
                                    <td><a href="https://maps.app.goo.gl/oPC6PUsFf5VY2tbt9">Google Maps</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </details>


                </div>
            </div>
        </div>
    </div>
@endsection