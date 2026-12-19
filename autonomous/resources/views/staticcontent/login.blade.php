@extends('layouts.app1')

@section('content')

    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: Calibri, "Segoe UI", Tahoma, sans-serif;
            background: #fdfdfd;
            color: #222;
        }

        .fee-wrapper {
            max-width: 1500px;
            margin: 30px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .fee-title {
            text-align: center;
            font-family: 'Merriweather', serif;
            font-size: 26px;
            font-weight: 700;
            color: #800000;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            margin-bottom: 30px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 7px 8px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background: #d8ec7a;
            font-weight: 700;
        }

        .school {
            background: #dfead1;
            font-weight: 700;
            text-align: left;
            color: #000;
        }

        .program {
            text-align: left;
            font-weight: 600;
        }

        .base-fee {
            background: #f3f3f3;
            font-weight: 700;
        }

        .final-fee {
            font-weight: 700;
            font-size: 16px;
        }

        .divider {
            background: #555;
            height: 8px;
        }

        .contact {
            text-align: right;
            font-size: 22px;
            color: #e66a00;
            font-weight: 700;
        }

        .waiver-table {
            width: 260px;
            font-size: 14px;
        }

        .waiver-table th {
            background: #f2f2f2;
        }
    </style>

    <div class="fee-wrapper">

        <div class="fee-title">Fee Structure for AY 2026–27</div>

        <table>
            <tr>
                <th>Schools</th>
                <th>Program Name</th>
                <th>Base Fee<br>Fee/Sem</th>
                <th>10+2 (%)</th>
                <th>CBSE / ICSE</th>
                <th>Any State CETs</th>
                <th>JEE</th>
                <th>Final Fee<br>Fee/Sem</th>
            </tr>

            <!-- School of Engineering -->
            <tr>
                <td class="school" rowspan="8">School of Engineering</td>
                <td class="program">B.Tech. Electronics & Communication Engineering</td>
                <td class="base-fee" rowspan="4">99,000</td>
                <td>90–100</td>
                <td>9 and above</td>
                <td>≤10000</td>
                <td>≤30000</td>
                <td class="final-fee">80,000</td>
            </tr>

            <tr>
                <td class="program" rowspan="4">B.Tech. Bioinformatics</td>

                <td>85–89.99</td>
                <td>8 and above</td>
                <td>10001–15000</td>
                <td>30001–50000</td>
                <td class="final-fee">85,000</td>
            </tr>
            <tr>
                <td>80–84.99</td>
                <td>7 and above</td>
                <td>15001–25000</td>
                <td>50001–70000</td>
                <td class="final-fee">90,000</td>
            </tr>
            <tr>
                <td>70–79.99</td>
                <td>6 and above</td>
                <td>25001–40000</td>
                <td>70001–90000</td>
                <td class="final-fee">95,000</td>
            </tr>
            <tr>
                <td colspan="5">Other eligible candidates</td>
                <td class="final-fee">99,000</td>
            </tr>

            <tr>
                <td class="program">B.Tech. Civil Engineering</td>
                <td class="base-fee" rowspan="3">65,000</td>
                <td>85–100</td>
                <td>8 and above</td>
                <td>≤10000</td>
                <td>≤50000</td>
                <td class="final-fee">50,000</td>
            </tr>

            <tr>
                <td class="program">B.Tech. Mechanical Engineering</td>
                <td>75–84.99</td>
                <td>7 and above</td>
                <td>≤30000</td>
                <td>50001–80000</td>
                <td class="final-fee">55,000</td>
            </tr>

            <tr>
                <td class="program">B.Tech. Electrical & Electronics Engineering</td>
                <td>65–74.99</td>
                <td>6 and above</td>
                <td>≤50000</td>
                <td>80001–120000</td>
                <td class="final-fee">60,000</td>
            </tr>

            <tr>
                <td colspan="7">Other eligible candidates</td>
                <td class="final-fee">65,000</td>
            </tr>
        </table>

        <!-- School of Computing -->
        <table>
            <tr>
                <th>Schools</th>
                <th>Program Name</th>
                <th>Fee/Sem</th>
                <th>10+2 (%)</th>
                <th>CBSE / ICSE</th>
                <th>Any State CETs</th>
                <th>JEE</th>
                <th>Fee/Sem</th>
            </tr>

            <tr>
                <td class="school" rowspan="5">School of Computing</td>
                <td class="program">B.Tech. Computer Science & Engineering</td>
                <td class="base-fee" rowspan="4">1,25,000</td>
                <td>95–100</td>
                <td>9 and above</td>
                <td>≤10000</td>
                <td>≤30000</td>
                <td class="final-fee">99,000</td>
            </tr>

            <tr>
                <td class="program">B.Tech. CSE (AI & Data Science)</td>
                <td>90–94.99</td>
                <td>8 and above</td>
                <td>10001–15000</td>
                <td>30001–50000</td>
                <td class="final-fee">1,07,500</td>
            </tr>

            <tr>
                <td class="program">B.Tech. CSE (AI & ML)</td>
                <td>85–89.99</td>
                <td>7 and above</td>
                <td>15001–25000</td>
                <td>50001–70000</td>
                <td class="final-fee">1,12,500</td>
            </tr>

            <tr>
                <td class="program">B.Tech. CSE (Cyber Security)</td>
                <td>75–84.99</td>
                <td>6 and above</td>
                <td>25001–40000</td>
                <td>70001–90000</td>
                <td class="final-fee">1,17,500</td>
            </tr>

            <tr>
                <td colspan="6">Other eligible candidates</td>
                <td class="final-fee">1,25,000</td>
            </tr>
        </table>

        <!-- School of Business & School of Sciences – UG -->
        <table>
            <tr>
                <th>Schools</th>
                <th>Program Name</th>
                <th>Base Fee<br>Fee/Sem</th>
                <th>Qualifying Exam (%)</th>
                <th>Final Fee<br>Fee/Sem</th>
            </tr>

            <tr>
                <td class="school" rowspan="2">School of Business <br>School of Sciences</td>
                <td class="program">BBA – Bachelor of Business Administration</td>
                <td class="base-fee">45,000</td>
                <td>75–100</td>
                <td class="final-fee">37,500</td>
            </tr>

            <tr>
                <td class="program">BCA – Bachelor of Computer Applications</td>
                <td class="base-fee">45,000</td>
                <td>75–100</td>
                <td class="final-fee">37,500</td>
            </tr>

            <tr>
                <td colspan="4">Other eligible candidates</td>
                <td class="final-fee">1,25,000</td>
            </tr>
        </table>
        <!-- M.Tech – School of Engineering & School of Computing -->
        <table>
            <tr>
                <th>Schools</th>
                <th>Program Name</th>
                <th>Base Fee<br>Fee/Sem</th>
                <th>UG CGPA</th>
                <th>PGECET / Other CET Rank</th>
                <th>GATE</th>
                <th>Final Fee<br>Fee/Sem</th>
            </tr>

            <tr>
                <td class="school" rowspan="6">School of Engineering /<br>School of Computing</td>
                <td class="program">M.Tech. VLSI Design &amp; Embedded Systems</td>
                <td class="base-fee">35,000</td>
                <td>9 and above</td>
                <td>&lt;100</td>
                <td>Qualified with any rank</td>
                <td class="final-fee">0</td>
            </tr>

            <tr>
                <td class="program">M.Tech. Civil Engineering (Construction Engineering and Management)</td>
                <td class="base-fee">35,000</td>
                <td>8 and above</td>
                <td>&lt;300</td>
                <td>--</td>
                <td class="final-fee">10,000</td>
            </tr>

            <tr>
                <td class="program">M.Tech. Automation and Robotics</td>
                <td class="base-fee">35,000</td>
                <td>7 and above</td>
                <td>&lt;500</td>
                <td>--</td>
                <td class="final-fee">20,000</td>
            </tr>

            <tr>
                <td class="program">M.Tech. Electric Vehicle Technology</td>
                <td class="base-fee">35,000</td>
                <td colspan="3">Other eligible candidates</td>
                <td class="final-fee">35,000</td>
            </tr>

            <tr>
                <td class="program">M.Tech. Computer Science &amp; Engineering</td>
                <td class="base-fee">35,000</td>
                <td colspan="3">As per eligibility</td>
                <td class="final-fee">35,000</td>
            </tr>

            <tr>
                <td class="program">M.Tech. Computer Science &amp; Engineering (AI &amp; ML)</td>
                <td class="base-fee">35,000</td>
                <td colspan="3">As per eligibility</td>
                <td class="final-fee">35,000</td>
            </tr>
        </table>
        <!-- MCA – School of Sciences -->
        <table>
            <tr>
                <th>Schools</th>
                <th>Program Name</th>
                <th>Base Fee<br>Fee/Sem</th>
                <th>Qualifying
                    Exam(%)</th>
                <th>ICET / Other CET Rank</th>
                <th>CAT/MAT
                    Percentile</th>
                <th>Final Fee<br>Fee/Sem</th>
            </tr>

            <tr>
                <td class="school" rowspan="2">School of Business <br> School of Sciences</td>
                <td class="program">MBA - Master of Business Administration
                <td class="base-fee">60,000</td>
                <td>75–100</td>
                <td>&lt;500</td>
                <td>&lt;75 and above </td>
                <td class="final-fee">50,000</td>
            </tr>

            <tr>
                <td class="program">MCA - Master of Computer Applications
                <td class="base-fee">60,000</td>
                <td>75–100</td>
                <td>&lt;500</td>
                <td></td>
                <td class="final-fee">50,000</td>
            </tr>
            <tr>
                <td colspan="6">Other eligible candidates</td>
                <td class="final-fee">60,000</td>
            </tr>

        </table>

        <!-- MITSUCET Fee Waiver -->
        <table class="mitsucet-table">
            <tr>
                <th colspan="2">MITSUCET Fee Waiver</th>
            </tr>
            <tr>
                <td>Rank 1</td>
                <td>100.00%</td>
            </tr>
            <tr>
                <td>Rank 2–5</td>
                <td>75.00%</td>
            </tr>
            <tr>
                <td>Rank 6–10</td>
                <td>50.00%</td>
            </tr>
            <tr>
                <td>Rank 10–20</td>
                <td>25.00%</td>
            </tr>
        </table>

        <div class="contact">
            For Further Details Contact:<br>
            7330 803 555 / 7330 852 555<br>
            www.mits.ac.in
        </div>


    </div>





@endsection