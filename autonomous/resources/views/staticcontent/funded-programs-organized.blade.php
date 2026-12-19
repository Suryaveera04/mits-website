 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Funded Programmes organized</h1>
</div>
<section class="cse-section py-4">
    <div class="container">
        <div class="heading mb-4">Funded Programmes organized</div>
        <div class="faculty-table programs-table">
            <table>
        <tr>
            <th>S.No.</th>
            <th>Department</th>
            <th>Name of the Coordinator</th>
            <th>Title of the Seminar/conference/workshop etc.</th>
            <th>Type of program</th>
            <th>National/International</th>
            <th>Program Dates</th>
            <th>Ref. No.</th>
            <th>Amount (Rs.)</th>
        </tr>
        <tr>
            <td>1</td>
            <td>CSE</td>
            <td>Dr. Kuppusamy</td>
            <td>Modernizing Advanced Computing Laboratory for Artificial Intelligence and Machine Learning applications
            </td>
            <td>MODROBS</td>
            <td>National</td>
            <td>2 Years</td>
            <td>F.No.9-238 /RIFD/MOD/Policy-1/2018-19 dated 04.12.2019</td>
            <td>9,00,000.00</td>
        </tr>
        <tr>
            <td>2</td>
            <td>CSE</td>
            <td>Dr. N. Nidhya</td>
            <td>Modernizing the Internet of Things Laboratory</td>
            <td>MODROBS</td>
            <td>National</td>
            <td>2 Years</td>
            <td>F.No.9- 111 /IDC/MODROB/Policy-1/2019-20 dated 20.07.2020</td>
            <td>5,96,741.00</td>
        </tr>
        <tr>
            <td>3</td>
            <td>MBA</td>
            <td>Dr. Mujahed Ali Mohd</td>
            <td>Empowering Socially Changelled Youth of Rural India Through Entrepreneurship</td>
            <td>Samriddhi</td>
            <td>National</td>
            <td>2 Years</td>
            <td>F.No.73-9/RIFD/Samriddhi/Policy-1/2018-19</td>
            <td>13,14,000.00</td>
        </tr>
        <tr>
            <td>4</td>
            <td>ME</td>
            <td>Dr.S.Baskaran</td>
            <td>Investigation and identification of machinability challenges of Hadfield steel through novel sustainable
                machining approach</td>
            <td>RPS</td>
            <td>National</td>
            <td>3 Years</td>
            <td>File No. 8-118/FDC/RPS (policy-1)/2019-20 dated 14.08.2020</td>
            <td>18,93,922.00</td>
        </tr>
        <tr>
            <td>5</td>
            <td>ME</td>
            <td>Dr. Surya Narayana Raju Pakalapati</td>
            <td>Modernization of lab equipment for fluid mechanics and hydraulics laboratory</td>
            <td>MODROBS</td>
            <td>National</td>
            <td>2 Years</td>
            <td>F.No.9-262 /RIFD/MOD/Policy-1 /2018-19 dated 04.12.2019</td>
            <td>11,00,000.00</td>
        </tr>
        <tr>
            <td>6</td>
            <td>ME</td>
            <td>Dr. S. Thamizhmanii</td>
            <td>Future Trends in Nanomechanics</td>
            <td>STTP</td>
            <td>National</td>
            <td>3 weeks</td>
            <td>Ref. No. 34-65/278/RIFD/STTP/Policy-1/2018-19 dated 21.02.2020</td>
            <td>3,00,000.00</td>
        </tr>
        <tr>
            <td>7</td>
            <td>ME</td>
            <td>Dr. Uday Krishna Ravella</td>
            <td>Materials Science and Engineering Laboratory</td>
            <td>MODROBS</td>
            <td>National</td>
            <td>2 Years</td>
            <td>F.No.84-162/RIFD/MODROB/Rural/Policy -1/2019-20 dated 08.01.2019</td>
            <td>15,86,589.00</td>
        </tr>
        <tr>
            <td>8</td>
            <td>CSE</td>
            <td>Dr. Mahaboob Shaik</td>
            <td>Modernization of secured and Intelligent communications systems through Natural Language Processing and
                Blockchain Technologies</td>
            <td>MODROBS</td>
            <td>National</td>
            <td>2 Years</td>
            <td>F.No.84-111/RIFD/MODROB/Rural/Policy-1/2019-20 dated 08.01.2019</td>
            <td>6,78,464.00</td>
        </tr>
        <tr>
            <td>9</td>
            <td>ECE</td>
            <td>Dr. Kumar Manoj</td>
            <td>Embedded with wireless IoT</td>
            <td>FDP-Faculty Development Program</td>
            <td>National</td>
            <td>2 Weeks</td>
            <td>F.No.34-55/275/RIFD/FDP/Policy-1/2017-2018 dated 10.05.2019</td>
            <td>5,38,000.00</td>
        </tr>
        <tr>
            <td>10</td>
            <td>CSE</td>
            <td>Dr.M.Sreedevi</td>
            <td>PRERANA-Pragramme Center for SC/ST students</td>
            <td>PRERANA</td>
            <td>National</td>
            <td>2 years</td>
            <td>RIFD/72-Policy(1)/PRERANA/2017-18 dated 14.03.2019</td>
            <td>7,43,000.00</td>
        </tr>
        <tr>
            <td>11</td>
            <td>MBA</td>
            <td>Dr.Pradeep Dayadi</td>
            <td>Skill and Personality Development Program Center for SC/ST students</td>
            <td>SPDP</td>
            <td>National</td>
            <td>3 years</td>
            <td>65-5/RIFD/SPDP/Policy-1/2017-2018 dated 28.02.2019</td>
            <td>18,53,000.00</td>
        </tr>
        <tr>
            <td>12</td>
            <td>EEE</td>
            <td>Dr. MD Ansari</td>
            <td>Modernization of Power Systems Lab</td>
            <td>MODROBS</td>
            <td>National</td>
            <td>2 years</td>
            <td>9-98/ RIFD/MODROBS/Policy/2017-2018</td>
            <td>16,16,000.00</td>
        </tr>
        <tr>
            <td>13</td>
            <td>ECE</td>
            <td>Dr.Thamarai M</td>
            <td>Modernization of Microwave and Optical Communication Lab</td>
            <td>MODROBS</td>
            <td>2 years</td>
            <td>9-148/RIFD/MODROB/policy-1/2016-2017</td>
            <td>6,50,000.00</td>
        </tr>
        <tr>
            <td>14</td>
            <td>MBA</td>
            <td>Dr.Mujahed Ali Mohd</td>
            <td>Financial Techno Metrics &ndash; Theory and application</td>
            <td>FDP</td>
            <td>National</td>
            <td>F.No.6-102/RIFD/FDP/P-1/2016-2017 dated 06.06.2017</td>
            <td>7,00,000.00</td>
        </tr>
        <tr>
            <td>15</td>
            <td>CSE</td>
            <td>Dr. Babu Subramani</td>
            <td>A National Seminar on Emerging Trends in Cognitive Technology &amp; Its Application</td>
            <td>Seminar</td>
            <td>National</td>
            <td>11th &amp; 12th October 2017</td>
            <td>F.No. 7-53/RIFD/SG/POL-1/2016-2017 dated 08.06.2017</td>
            <td>1,00,000.00</td>
        </tr>
        <tr>
            <td>15</td>
            <td>MBA</td>
            <td>Dr.D.Pradeep</td>
            <td>2nd International Conference on Innovative Management Strategies</td>
            <td>Conference</td>
            <td>International</td>
            <td>6th to 7th March 2015</td>
            <td>F.No. 7-21/RIFD/SEM/POLICY-1/2014-2015 dated 30.01.2015</td>
            <td>2,00,000.00</td>
        </tr>
        <tr>
            <td>17</td>
            <td>ME</td>
            <td>Dr.C.Yuvaraj</td>
            <td>Fatigue &amp; Fracture Mechanics in FE Analysis</td>
            <td>FDP</td>
            <td>National</td>
            <td>03rd to 19th June 2013</td>
            <td>F.No.6-102/RIFD/FDP/P(2)/2013-2014 dated 18.06.2013</td>
            <td>7,00,000.00</td>
        </tr>
        <tr>
            <td><strong>Total Amount Rs.1,54,69,716/-</strong></td>
        </tr>
    </table>
        </div>
        <div class="heading mb-4">Details of financial support from DST/Others</div>
        <div class="faculty-table programs-table">
            <table>
        <tbody>
        <tr>
            <th>S.No.</th>
            <th>Department</th>
            <th>Name of the Coordinator</th>
            <th>Title of the Seminar/ conference/ workshop etc.</th>
            <th>Type of program</th>
            <th>National/International</th>
            <th>Program Dates</th>
            <th>Sponsoring Agency</th>
            <th>Ref. No.</th>
            <th>Amount (Rs.)</th>
        </tr>
            <tr>
                <td>1</td>
                <td>ME</td>
                <td>Dr. UdayKrishna Ravella</td>
                <td>21th International Conference on Composite Structures (ICCS21), Italy</td>
                <td>Conference</td>
                <td>International</td>
                <td>4th to 7thSeptember 2018</td>
                <td>DST, SERB, New Delhi</td>
                <td>ITS/2018/003770 Dated: 12-11-2018</td>
                <td>1,48,093.00</td>
            </tr>
            <tr>
                <td>2</td>
                <td>EEE</td>
                <td>Dr.Arul Kumar K</td>
                <td>Melaka, Malaysia, 2016 IEEE 6th International Conference on power and energy</td>
                <td>Conference</td>
                <td>International</td>
                <td>28th to 29th November 2016</td>
                <td>DST, SERB, New Delhi</td>
                <td>ITS/3961/2016-17, Dated. 02-02-2017</td>
                <td>52,591.00</td>
            </tr>
            <tr>
                <td>3</td>
                <td>EEE</td>
                <td>Dr.K.V.R.B.Prasad</td>
                <td>Advances in Poser and Energy Systems (NCAPES)</td>
                <td>Conference</td>
                <td>National</td>
                <td>16th to 17th August 2016</td>
                <td>DST, SERB, New Delhi</td>
                <td>Fr.No. SB/SS/366/16-17 dated 25.07.2016</td>
                <td>1,00,000.00</td>
            </tr>
            <tr>
                <td>4</td>
                <td>MBA</td>
                <td>Dr. Neti Subrahmanyam</td>
                <td>Financial Inclusion - Opportunities and Challenges</td>
                <td>Workshop</td>
                <td>National</td>
                <td>24th June 2016</td>
                <td>Bombay Stock Exchange (BSE) &amp; Reserve Bank of India (RBI), Mumbai</td>
                <td>Ref No. IPF/SR/MITS dated 27.07.2016 &amp; Email Ref. from&nbsp;rohinijoshi@rbi.org.in, RBI, Mumbai
                    DRG
                    dated 30.06.2016 to&nbsp;nsubrahmanyam2011@gmail.com</td>
                <td>90,000.00</td>
            </tr>
            <tr>
                <td>5</td>
                <td>ME</td>
                <td>Dr.C.Yuvaraj</td>
                <td>Recent Advances in Additive Manufacturing</td>
                <td>Seminar</td>
                <td>National</td>
                <td>19th to 20th August 2016</td>
                <td>DST, SERB, New Delhi</td>
                <td>Fr.No. SB/SS/1678/15-16 dated 02.02.2016</td>
                <td>1,00,000.00</td>
            </tr>
            <tr>
                <td>6</td>
                <td>CSE</td>
                <td>Dr. S. Murali Krishna</td>
                <td>BDI, DST Sponsored Training Programme on Big Data Analytics</td>
                <td>FTP</td>
                <td>National</td>
                <td>1st to 10th June 2016</td>
                <td>DST, BDI, New Delhi</td>
                <td>Lr. No.BDID/01/22/2014 dated 28.12.2015 Ref. BDID/10/17/2015</td>
                <td>6,00,000.00</td>
            </tr>
            <tr>
                <td>7</td>
                <td>ECE</td>
                <td>Dr.A.R.Reddy</td>
                <td>Wireless Communication Systems</td>
                <td>Conference</td>
                <td>National</td>
                <td>27th to 28th February 2016</td>
                <td>DST, SERB, New Delhi</td>
                <td>Fr.No. SB/SS/380/15-16 dated 30.09.2015</td>
                <td>1,00,000.00</td>
            </tr>
            <tr>
                <td>8</td>
                <td>Physics</td>
                <td>Dr. P. Brahmanandam</td>
                <td>Bankok, Thailand International Reference Ionosphere 2015 Workshop</td>
                <td>Workshop</td>
                <td>International</td>
                <td>2nd to 13th November 2015</td>
                <td>DST, SERB, New Delhi</td>
                <td>ITS/4370/2015-16 Dated 21-01-2016</td>
                <td>40,817.00</td>
            </tr>
            <tr>
                <td>9</td>
                <td>EEE</td>
                <td>Dr.K.V.R.B.Prasad</td>
                <td>National Seminar on Challenges, Approaches and Practical Implementations of Micro Grids</td>
                <td>Seminar</td>
                <td>National</td>
                <td>28th to 30th September 2015</td>
                <td>DST, SERB, New Delhi</td>
                <td>Fr.No. SB/SS/1858/14-15 dated 06.05.2015</td>
                <td>1,00,000.00</td>
            </tr>
            <tr>
                <td>10</td>
                <td>ECE</td>
                <td>Dr.A.R.Reddy</td>
                <td>Recent Trends in Signal Processing</td>
                <td>Conference</td>
                <td>National</td>
                <td>18th to 19th February 2015</td>
                <td>DST, SERB, New Delhi</td>
                <td>Fr.No. SB/SS/1280/14-15 dated 08.12.2014</td>
                <td>1,00,000.00</td>
            </tr>
            <tr>
                <td><strong>Total Amount Rs.14,31,501.00/-</strong></td>
            </tr>
            </tbody>
    </table>
        </div>
    </div>
</section>

@endsection 
