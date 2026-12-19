 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Facilities</h1>
</div>
        <div class="ex-center">
            <div class="container">
                <div class="submenu border-bottom pb-3" id="library-tabs">        
                    <ul class="d-flex flex-start">               
                        <li>
                            <a href="#tab-1" data-tab="tab-1" class="active">About us</a>
                        </li>
                        <li>
                            <a href="#tab-2" data-tab="tab-2" class="">Sports</a>
                        </li>
                        <li>
                            <a href="#tab-3" data-tab="tab-3" class="">Transport</a>
                        </li>
                        <li>
                        <a href="#tab-4" data-tab="tab-4">Dispensary</a>
                        </li> 
                        <li>
                            <a href="#tab5" data-tab="tab-5">Canteen</a>
                        </li> 
                        <li>
                            <a href="#tab6" data-tab="tab-6">Wi-Fi</a>
                        </li> 
                        <li>
                            <a href="#tab7" data-tab="tab-7">Digital Library</a>
                        </li> 
                        <li>
                            <a href="#tab8" data-tab="tab-8">Yoga Center</a>
                        </li>
                        <li>
                            <a href="#tab9" data-tab="tab-9">Soft Skills </a>
                        </li>  
                        <li>
                            <a href="#tab10" data-tab="tab-10">Language &amp;Communication Skills Lab</a>
                        </li>         
                    </ul>
                </div>
            </div>
        </div>
        <style>
            .facilites-main-sec .facilites-banner-img{
                width:100%;
                margin-bottom:20px;
            }
            .facilites-main-sec .publication-list > ul{
                margin-top: 0;   
            }
            .facilites-main-sec .facilites-banner-img img{
                width:100%;
            }
            .facilites-main-sec .text {
                text-align:justify;
            }
            .facilites-main-sec{
                padding-bottom: 40px;
            }
        </style>
        <!--tab start-->
        <div class="facilites-main-sec cse-section  tabs-content active" id="tab-1">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-3">About <span>Facilities</span></div>
                        <!--<div class="facilites-banner-img">-->
                        <!--    <img src="images/facilities.jpg">-->
                        <!--</div>-->
                        <div class="main-text">With best faculty and facilities, excellent ambience that stimulates learning and located in close proximity to happening IT destinations, the Madanapalle Institute of Technology & Science not only imparts the best education but also ensures all-round development of a student’s personality along with excellent employability skills that will land them good positions in the industry. It may not be an exaggeration to state that the higher education scenario of Madanapalle town has witnessed a sea change with the advent of the Madanapalle Institute & Technology Science (MITS). The campus has aesthetically-designed buildings that are well-networked by WI-FI technology. The computer and Internet facilities, modern workshops and labs, seminar halls and well equipped libraries and sports facilities are all meant to provide the desired inputs for the overall growth and development of the students.
                        </div> 
                    </div>
                </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-2">
            <div class="container">
                <div class="rearch-flex mt-4">
                    <div class="left">
                        <ul class="courses-tab">
                            <li><a href="#aboutsport" data-tab="aboutsport">About<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/facility/Policy%20Guidliness_MITS_Sports.pdf" target="_blank">Policy Guidlines<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20facility%20accessibility.pdf" target="_blank" >Physically Facilities <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="#sportcommetie" data-tab="sportcommetie">Sports Committee<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="#sportcommetie" data-tab="sportcommetie">Sports Club<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/facility/MITS_Sports%20Events%20Participated.pdf" target="_blank" >Events Participated <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/facility/MITS_Sports%20Events%20organized.pdf" target="_blank" >Events Organized <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="#mits-representative" data-tab="mits-representative">MITS Represetatives in JNTUA<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="#sports-incentives" data-tab="sports-incentives">MITS Sports Incentives & Awards<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="#gym" data-tab="sports-incentives">GYM<i class="fa-solid fa-arrow-right-long"></i></a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20Acheivements_Gallery-min.pdf" target="_blank" >Gallery<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                        <li><a href="https://sites.google.com/view/fitindiaoff/home" target="_blank" >Fit India Protocols<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                                    </ul>
                    </div>
                    <div class="right course-tabs-content active" id="aboutsport">
                        <div class="heading mb-3">DEPARTMENT OF PHYSICAL EDUCATION & <span>SPORTS</span> </div>
                        <div class="main-text">The Department of Civil Engineering is started in the year 2014.The Department offers 4 years B.Tech 
                            programme. The course offers a deep insight into the discipline and enables promising engineers to acquire skills required to succeed both individually as well as in Industry.The Department is offering M.Tech - (Structural Engineering) from the academic year 2017 - 2018. Keeping in view of the technological advancement, the department is fortified 
                            by the most qualified and experienced faculty.The department is well equipped with modern laboratories.
                        </div>
                        <div class="dcs-accordian">
                            <ul class="accordian">
                                <li>
                                    <h4 class=""> List of routes 2020-2021</h4>
                                    <div class="text" style="display: none;"> Additional route bus services from different corners of the town will be made available on demand basis.</div>
                                </li>
                                <li>
                                    <h4>Program Outcomes (POs) </h4>
                                    <div class="text">Madanapalle Institute of Technology &amp; Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally located on a sprawling 26.17 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle. <br>
                                    demands of the nation and the students fraternity. MITS enjoys constant support and patronage of NRI's with distinguished academic traditions and vast experience in Engineering &amp; Technology.</div>
                                </li>
                                <li>
                                    <h4>Program Specific Outcomes (PSOs) </h4>
                                    <div class="text">Madanapalle Institute of Technology &amp; Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally located on a sprawling 26.17 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle. <br>
                                    demands of the nation and the students fraternity. MITS enjoys constant support and patronage of NRI's with distinguished academic traditions and vast experience in Engineering &amp; Technology.</div>
                                </li>
                            </ul>
                        </div>
                        <h2 class="bg-red">Sports</h2>
                        <div class="boxr">
                            <h3>Dr. R. Rajesh William</h3>
                            <div class="text">Email : sports@mits.ac.in</div>
                         </div>
                        
                    </div>
                    <div class="right course-tabs-content" id="sportcommetie">
                        <div class="heading">Sports Commettiee</div>
                        <div class="publication-list">
                            <ul>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20committee%20MOM-%202021-2022.pdf" target="_blank">Sports Committee 2021-22</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20committee%20MOM-%202020-2021.pdf" target="_blank">Sports Committee 2020-21</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20committee%20MOM-%202018-2019.pdf" target="_blank">Sports Committee 2018-19</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20committee%20MOM-%202017-2018.pdf" target="_blank">Sports Committee 2017-18</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20committee%20MOM-%202016-2017.pdf" target="_blank">Sports Committee 2016-17</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20committee%20MOM-%202015-2016.pdf" target="_blank">Sports Committee 2015-16</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Sports%20committee%20MOM-%202014-2015.pdf" target="_blank">Sports Committee 2014-15</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="right course-tabs-content" id="sportclub">
                        <div class="heading">Sports Club</div>
                        <div class="publication-list">
                            <ul>
                <li><a href="https://mits.ac.in/assets/pdf/facility/MITS_Sports%20Club_2021-22.pdf" target="_blank">Sports Club Event Details 2021-22</a></li>
                <li><a href="https://mits.ac.in/assets/pdf/facility/MITS_Sports%20Club_2020-21.pdf" target="_blank">Sports Club Event Details 2020-21</a></li>
                <li><a href="https://mits.ac.in/assets/pdf/facility/Events_Sports%20Club_Details%202019-20.pdf" target="_blank">Sports Club Event Details 2019-20</a></li>
                <li><a href="https://mits.ac.in/assets/pdf/facility/Events_Sports%20Club_Details%202018-19.pdf" target="_blank">Sports Club Event Details 2018-19</a></li>
                <li><a href="https://mits.ac.in/assets/pdf/facility/Events_Sports%20Club_Details%202017-18.pdf" target="_blank">Sports Club Event Details 2017-18</a></li>
                <li><a href="https://mits.ac.in/assets/pdf/facility/Events_Sports%20Club_Details%202016-17.pdf" target="_blank">Sports Club Event Details 2016-17</a></li>
                </ul>
                        </div>
                    </div>
                    <div class="right course-tabs-content" id="mits-representative">
                        <div class="heading">MITS Representatives JNTUA</div>
                        <div class="publication-list">
                            <ul>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/JNTUA%20Players_2021-22%20NBA%202022.pdf" target="_blank">JNTUA Players 2021-22</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/JNTUA%20Players_2019-20%20NBA%202022.pdf" target="_blank">JNTUA Players 2019-20</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/JNTUA%20Players_2018-19%20NBA%202022.pdf" target="_blank">JNTUA Players 2018-19</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/JNTUA%20Players%202017-18%20NBA%202022.pdf" target="_blank">JNTUA Players 2017-18</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/JNTUA%20Players%202016-17%20NBA%202022.pdf" target="_blank">JNTUA Players 2016-17</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/JNTUA%20Players%202015-16%20NBA%202022.pdf" target="_blank">JNTUA Players 2015-16</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="right course-tabs-content" id="sports-incentives">
                        <div class="heading"> Sports Incentive Awards</div>
                        <h3 class="subheading"><strong>SPORTS EXCELLENCE AWARD (MEN &amp; WOMEN)</strong></h3>
<p>The basic objective of the award is to serve as an incentive to the achievers and an inspiration to the upcoming sports persons of MITS College. This award goes to an individual (male or female) athlete who has achieved outstanding results in respect to their performances at an International, National and / or state level.<br /><br />The best sports persons (Men &amp; Women) were given cash award, medal &amp; Certificate under this scheme according to the &ldquo;MITS College Sports Awards Criteria Points System&rdquo; during Annual Day celebration.</p>
<div class="faculty-table">
<table>
<thead>
<tr>
<th>S.No</th>
<th>Name</th>
<th>Category</th>
<th>Reg.No.</th>
<th>Dept</th>
<th>Year</th>
<th>Game</th>
<th>Batch</th>
</tr>
</thead>
<tbody>
<tr>
<td>1</td>
<td>E.Suresh</td>
<td>Men</td>
<td>15699A0222</td>
<td>CE</td>
<td>IV</td>
<td>Kho&ndash;Kho</td>
<td>2018-19</td>
</tr>
<tr>
<td>2</td>
<td>V.Sravani</td>
<td>Women</td>
<td>15691A0149</td>
<td>EEE</td>
<td>IV</td>
<td>Tennikoit</td>
<td>2018-19</td>
</tr>
</tbody>
</table>
</div>
<div class="faculty-table">
<table>
<thead>
<tr>
<th>S.No</th>
<th>Name</th>
<th>Category</th>
<th>Reg.No.</th>
<th>Dept</th>
<th>Year</th>
<th>Game</th>
<th>Batch</th>
</tr>
</thead>
<tbody>
<tr>
<td>1</td>
<td>SG.Md.Ashfaq</td>
<td>Men</td>
<td>15699A0315</td>
<td>ME</td>
<td>III</td>
<td>Volley ball</td>
<td>2017-18</td>
</tr>
<tr>
<td>2</td>
<td>G.Bhavyasree</td>
<td>Women</td>
<td>14691A03J6</td>
<td>ME</td>
<td>IV</td>
<td>Basketball</td>
<td>2017-18</td>
</tr>
</tbody>
</table>
</div>
<div class="faculty-table">
<table>
<thead>
<tr>
<th>S.No</th>
<th>Name</th>
<th>Category</th>
<th>Reg.No.</th>
<th>Dept</th>
<th>Year</th>
<th>Game</th>
<th>Batch</th>
</tr>
</thead>
<tbody>
<tr>
<td>1</td>
<td>G.Mahesh</td>
<td>Men</td>
<td>14695A0442</td>
<td>ECE</td>
<td>IV</td>
<td>Volley ball</td>
<td>2016-17</td>
</tr>
<tr>
<td>2</td>
<td>G.Bhavyasree</td>
<td>Women</td>
<td>14691A03J6</td>
<td>ME</td>
<td>III</td>
<td>Basketball</td>
<td>2016-17</td>
</tr>
</tbody>
</table>
</div>
<h3 class="subheading"><strong>MITS RECOGNITION OF SPORTING ACHIEVEMENT</strong></h3>
<p>These Awards are given annually, in recognition of exceptional student achievement in Sports. This is the most prestigious award that we give in recognition of excellence in individual or team sports.<br /><br />International / National / All India University / University sports persons (Men &amp; Women) will be given MITS_Memento under this scheme during the annual Day celebration.</p>
<h3 class="subheading"><strong>MITS Recognition of sporting achievement Award Winners (2011 &ndash;2019)</strong></h3>
<div class="faculty-table">
<table>
<thead>
<tr>
<th>S.No</th>
<th>Name</th>
<th>Dept</th>
<th>Roll.No.</th>
<th>Game/Sport</th>
<th>Organizers</th>
<th>Batch</th>
</tr>
</thead>
<tbody>
<tr>
<td>1</td>
<td>S.T.MADHU SUDHAN RAJU</td>
<td>IV ECE</td>
<td>15699A0450</td>
<td>SOFT BALL</td>
<td>ALL INDIA INTER UNIVERSITY</td>
<td>2018-19</td>
</tr>
<tr>
<td>2</td>
<td>G.NAGA SOWMYA</td>
<td>II ECE</td>
<td>17691A04D1</td>
<td>FENCING</td>
<td>ALL INDIA INTER UNIVERSITY G N D University, Amritsar</td>
<td>2018-19</td>
</tr>
<tr>
<td>3</td>
<td>E.SURESH</td>
<td>IV CE</td>
<td>15691A0149</td>
<td>KHO-KHO</td>
<td>SV UNIVERSITY, ANDHRA</td>
<td>2018-19</td>
</tr>
<tr>
<td>4</td>
<td>K.ARUN KUMAR REDDY</td>
<td>II CSE</td>
<td>17691A0511</td>
<td>KHO-KHO</td>
<td>SV UNIVERSITY, ANDHRA</td>
<td>2018-19</td>
</tr>
<tr>
<td>5</td>
<td>R.SRAVANI</td>
<td>II ECE</td>
<td>16699A0455</td>
<td>VOLLEY BALL</td>
<td>KERALA</td>
<td>2018-19</td>
</tr>
<tr>
<td>6</td>
<td>G.RAJA SHEKAR</td>
<td>II MBA</td>
<td>17691E00D6</td>
<td>VOLLEY BALL</td>
<td>SRM UNIVERSITY, TAMIL NADU</td>
<td>2018-19</td>
</tr>
<tr>
<td>7</td>
<td>K.ROOPESH REDDY</td>
<td>I ME</td>
<td>18691A03A3</td>
<td>HOCKEY</td>
<td>AN UNIVERSITY, GUNTUR</td>
<td>2018-19</td>
</tr>
<tr>
<td>8</td>
<td>DHANIRAM PARAJULI</td>
<td>II CE</td>
<td>17691A0163</td>
<td>Football</td>
<td>Pondicherry University, PY</td>
<td>2018-19</td>
</tr>
<tr>
<td>9</td>
<td>SURAJ KANDAL</td>
<td>I CSE</td>
<td>18691A05E4</td>
<td>Football</td>
<td>Pondicherry University, PY</td>
<td>2018-19</td>
</tr>
<tr>
<td>10</td>
<td>UKESH SHARMA</td>
<td>I CSE</td>
<td>18691A05G0</td>
<td>Football</td>
<td>Pondicherry University, PY</td>
<td>2018-19</td>
</tr>
<tr>
<td>11</td>
<td>G.BHAVYA SREE</td>
<td>IV ME</td>
<td>14691A03J6</td>
<td>BASKETBALL</td>
<td>ANNA UNIVERSITY, TAMIL NADU</td>
<td>2017-18</td>
</tr>
<tr>
<td>12</td>
<td>E.SURESH</td>
<td>III CE</td>
<td>15691A0149</td>
<td>KHO-KHO</td>
<td>UNIVERSITY OF MYSURU, KARNATAKA</td>
<td>2017-18</td>
</tr>
<tr>
<td>13</td>
<td>G. SHIVA KRISHNA</td>
<td>III ECE</td>
<td>15691A04H9</td>
<td>KABADDI</td>
<td>SATHYABAMA UNIVERSITY, TAMIL NADU</td>
<td>2017-18</td>
</tr>
<tr>
<td>14</td>
<td>P.SAHITHI</td>
<td>II ECE</td>
<td>16699A0455</td>
<td>VOLLEYBALL</td>
<td>KANNUR UNIVERSITY, KERALA</td>
<td>2017-18</td>
</tr>
<tr>
<td>15</td>
<td>M.HEMALATHA</td>
<td>III CSE</td>
<td>15691A0547</td>
<td>VOLLEYBALL</td>
<td>KANNUR UNIVERSITY, KERALA</td>
<td>2017-18</td>
</tr>
<tr>
<td>16</td>
<td>SG.Md.ASHFAQ</td>
<td>III ME</td>
<td>15699A0315</td>
<td>VOLLEYBALL</td>
<td>SRM UNIVERSITY,TN</td>
<td>2017-18</td>
</tr>
<tr>
<td>17</td>
<td>G.BHAVYA SREE</td>
<td>III ME</td>
<td>14691A03J6</td>
<td>BASKETBALL</td>
<td>KERALA UNIVERSITY KERALA</td>
<td>2016-17</td>
</tr>
<tr>
<td>18</td>
<td>E.SURESH</td>
<td>II CE</td>
<td>15691A0149</td>
<td>KHO-KHO</td>
<td>KUVEMBU UNIVERSITY KARNATAKA</td>
<td>2016-17</td>
</tr>
<tr>
<td>19</td>
<td>G.SHIVA KRISHNA</td>
<td>II ECE</td>
<td>15691A04H9</td>
<td>KABADDI</td>
<td>VEL TECH UNIVERSITYTAMIL NADU</td>
<td>2016-17</td>
</tr>
<tr>
<td>20</td>
<td>G.SHIVA KRISHNA</td>
<td>I ECE</td>
<td>15691A04H9</td>
<td>KABADDI</td>
<td>KUVEMBU UNIVERSITY, KARNATAKA</td>
<td>2015-16</td>
</tr>
<tr>
<td>21</td>
<td>S.AKBAR ALI</td>
<td>III CSE</td>
<td>13691A0503</td>
<td>CRICKET</td>
<td>SAVITHA UNIVERSITY TAMILNADU</td>
<td>2015-16</td>
</tr>
<tr>
<td>22</td>
<td>G.SAI PRATAP</td>
<td>III EEE</td>
<td>13691A0230</td>
<td>CRICKET</td>
<td>SAVITHA UNIVERSITY TAMILNADU</td>
<td>2015-16</td>
</tr>
<tr>
<td>23</td>
<td>S.CHANDRA SEKAR NAIK</td>
<td>III EEE</td>
<td>11691A0416</td>
<td>KHO-KHO</td>
<td>ANNA UNIVERSITY, TAMIL NADU</td>
<td>2014-15</td>
</tr>
<tr>
<td>24</td>
<td>B.JANARDHAN</td>
<td>II MCA</td>
<td>11691F0048</td>
<td>CRICKET</td>
<td>PONDICHERRY UNIVERSITY</td>
<td>2013-14</td>
</tr>
<tr>
<td>25</td>
<td>S.CHANDRA SEKAR NAIK</td>
<td>III ECE</td>
<td>11691A0416</td>
<td>KHO-KHO</td>
<td>CALICUT UNIVERSITY, KERALA</td>
<td>2013-14</td>
</tr>
<tr>
<td>26</td>
<td>B.JANARDHAN</td>
<td>II MCA</td>
<td>11691F0048</td>
<td>CRICKET</td>
<td>MANIPAL UNIVERSITY</td>
<td>2012-13</td>
</tr>
<tr>
<td>27</td>
<td>T.AZIMUDDIN</td>
<td>II MCA</td>
<td>11691F0005</td>
<td>VOLLEYBALL</td>
<td>SRM UNIVERSITY, TN</td>
<td>2012-13</td>
</tr>
<tr>
<td>28</td>
<td>L. P. PRASAD</td>
<td>II MBA</td>
<td>10691E0022</td>
<td>HANDBALL</td>
<td>SANTHIRAM CE, KURNOOL. AP</td>
<td>2011-12</td>
</tr>
<tr>
<td>29</td>
<td>M. RAJA SEKHAR</td>
<td>II MBA</td>
<td>10691E0025</td>
<td>VOLLEYBALL</td>
<td>PRIYADARSHINI CE, NELLORE, AP</td>
<td>2011-12</td>
</tr>
<tr>
<td>30</td>
<td>B. KUMAR</td>
<td>IV ECE</td>
<td>08691A0538</td>
<td>CHESS</td>
<td>ACE RAJAM PETA, KADAPA, AP</td>
<td>2011-12</td>
</tr>
</tbody>
</table>
</div>
                    </div>
                    <div class="right course-tabs-content" id="gym">
                        <div class="publication-list">
                            <ul>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/gymfacilities-2018-19.pdf" target="_blank">2018-19 Gym Facilities</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/gymfacilities-2017-18.pdf" target="_blank">2017-18 Gym Facilities</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/gymfacilities-2016-17.pdf" target="_blank">2016-17 Gym Facilities</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/gymfacilities-2015-16.pdf" target="_blank">2015-16 Gym Facilities</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/gymfacilities-2014-15.pdf" target="_blank">2014-15 Gym Facilities</a></li>
                            </ul>
                        </div>
                    </div>
                    
                </div> 
            </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-3">
            <div class="container">
                <div class="dce-flex">
                    <div class="left">
                        <div class="heading mb-3">The Transport Division is formed to take care of the smooth <span>operation of Vehicles</span> </div>
                        <div class="main-text">The Department of Civil Engineering is started in the year 2014.The Department offers 4 years B.Tech 
                            programme. The course offers a deep insight into the discipline and enables promising engineers to acquire skills required to succeed both individually as well as in Industry.The Department is offering M.Tech - (Structural Engineering) from the academic year 2017 - 2018. Keeping in view of the technological advancement, the department is fortified 
                            by the most qualified and experienced faculty.The department is well equipped with modern laboratories.
                        </div>
                        <div class="dcs-accordian">
                            <ul class="accordian">
                                <li>
                                    <h4 class=""> List of routes 2020-2021</h4>
                                    <div class="text" style="display: none;"> Additional route bus services from different corners of the town will be made available on demand basis.</div>
                                </li>
                                <li>
                                    <h4>Program Outcomes (POs) </h4>
                                    <div class="text">Madanapalle Institute of Technology &amp; Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally located on a sprawling 26.17 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle. <br>
                                    demands of the nation and the students fraternity. MITS enjoys constant support and patronage of NRI's with distinguished academic traditions and vast experience in Engineering &amp; Technology.</div>
                                </li>
                                <li>
                                    <h4>Program Specific Outcomes (PSOs) </h4>
                                    <div class="text">Madanapalle Institute of Technology &amp; Science is established in 1998 in the picturesque and pleasant environs of Madanapalle and is ideally located on a sprawling 26.17 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle. <br>
                                    demands of the nation and the students fraternity. MITS enjoys constant support and patronage of NRI's with distinguished academic traditions and vast experience in Engineering &amp; Technology.</div>
                                </li>
                            </ul>
                        </div>
                    </div>                   
                    <div class="dce-right">                        
                        <h2 class="bg-red">Transport In charge</h2>
                        <div class="boxr">
                            <h3>Mr. Y. Pradeep Kumar</h3>
                            <p>Manager, Transport</p>
                            <div class="text">transport@mits.ac.in</div>
                         </div>
                        
                    </div>
                </div> 
            </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-4">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-4">Medical <span>Facilities</span></div>
                        <!--<div class="facilites-banner-img">-->
                        <!--    <img src="images/facilities.jpg">-->
                        <!--</div>-->
                        <div class="main-text">An in house Doctor with nurse will always be available round the clock. Besides, facilities exist to take students as well as staff suffering from medical emergencies to nursing homes/ hospitals for treatment.</div>
                         </div>
                        <div class="subheading mt-3 mb-3">Programmes</div>
                        <div class="publication-list">
                            <ul>
                                <li>
                                    <a href="" target="_blank">National Cancer Awareness Day conference and rally organized by NSS CELL MITS on 7th November 2019. </a>
                                </li>
                                <li>
                                    <a href="" target="_blank">An event organized on the occasion of "Swachhata Pakhwada(Hygienic Day)" on 13th September, 2019 at ZPHS- Kurabalakota by MITS NSS Unit.</a>
                                </li>
                                <li>
                                    <a href="" target="_blank">World Aids Day Awareness Rally on 1st December 2018.</a>
                                </li>
                                <li>
                                    <a href="" target="_blank">Blood Donation Camp was organized by NSS Cell on 8th November 2017.</a>
                                </li>
                                
                                <li>
                                    <a href="" target="_blank">Human Immunodeficiency Virus Awareness Rally Organized by NCC & NSS Cell 1st December 2017.</a>
                                </li>
                                <li>
                                    <a href="" target="_blank">“Swachh survekshan 2018” “Swachhata hi seva programme” organized by MITS NSS students MBA &MCA on 21/11/2017.</a>
                                </li>
                                <li>
                                    <a href="" target="_blank">Global Hand Washing Day Celebrations - 2016 Organized by NSS Cell - MITS 15 October 2016.</a>
                                </li>
                                <li>
                                    <a href="" target="_blank">World Aids Day Awareness Rally Organized by NSS Cell - MITS 01 December 2016.</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-5">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-3">Canteen <span>Facilities </span></div>
                        <!--<div class="facilites-banner-img">-->
                        <!--    <img src="https://mits.ac.in/assets/images/slides/canteen.jpg">-->
                        <!--</div>-->
                        <div class="main-text">High quality canteen providing Indian and Continental food in a hygienic setting for both staff and students is available within the campus. Visitors of the campus are also provided high quality food within the canteen at free of cost.</div>
                    </div>
                        
                </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-6">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-3">Wi-Fi <span>Connectivity</span></div>
                        <!--<div class="facilites-banner-img">-->
                        <!--    <img src="https://mits.ac.in/assets/images/slides/slide-5.jpg">-->
                        <!--</div>-->
                        <div class="main-text">The Campus gets connected to the World Wide Web through a High speed 24/7, 200 Mbps, leased line from Airtel. Connection is distributed through the campus network to an intranet connecting various laboratories and subnets inside each lab, departments, workshops, library, office as well as class rooms. All nodes are connected through structured cabling, using cat6 cable. The wireless connectivity in campus is equipped with sufficient indoor access points, through which Wi-Fi internet connection is available inside the campus. These facilities cater to the computing, information processing and multimedia requirements of the entire college.</div>
                    </div>
                </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-7">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-3">About Digital <span>Library </span></div>
                        <!--<div class="facilites-banner-img">-->
                        <!--    <img src="https://mits.ac.in/assets/images/slides/slide-5.jpg">-->
                        <!--</div>-->
                        <div class="main-text">Galileo Integrated Digital Learning Center (GDLC) Digital Library, it supports over 117 different type of devices and over 11 protocols. It has the largest collection of Books, Faculty-Tools, Simulations, Industry Case Studies, Virtual Labs, Language Labs, Animations,Presentations, Videos, Magazines and Journals etc., All these can be accessed using wire and wireless devices.</div>
                        <div class="program-list">
                            <ul>
                                <li>Name of the ILMS Software : Soul (Software for University Libraries)</li>
                                <li>Nature of Automation (fully or partially) : Fully</li>
                                <li>Version : 2.0.0.11</li>
                                <li>Year of Automation : 2013</li>
                                <li>Name of the Digital Library Software : GDLC</li>
                                <li>Remote Access : J – Gate Federated Search Engine</li>
                                <li>Anti-Plagiarism : Urkund</li>
                                <li>National Digital Library : Yes</li>
                                <li>Swayam : Yes</li>
                            </ul>  
                        </div>
                    </div>
                </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-8">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-3">Yoga <span>Center</span></div>
                       <div class="publication-list">
                           <ul>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/Yoga%20and%20Meditation%20Club-20.pdf" target="_blank">2019-20 Yoga Center</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/YOGA%202018-2019.pdf" target="_blank">2018-19 Yoga Center</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/YOGA%202017-2018.pdf" target="_blank">2017-18 Yoga Center</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/YOGA%202015%20-%202016.pdf" target="_blank">2016-17 Yoga Center</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/YOGA%202014-2015.pdf" target="_blank">2015-16 Yoga Center</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/facility/YOGA%202016-2017.pdf" target="_blank">2014-15 Yoga Center</a></li>
                            </ul>
                       </div>
                    </div>
                </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-9">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-3">Soft <span>Skills </span></div>
                       <div class="publication-list">
                           <ul>
                        <li><a href="https://mits.ac.in/assets/pdf/swc/softskills2020-21.pdf" target="_blank">2020-21 Soft Skills</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/swc/softskills2019-20.pdf" target="_blank">2019-20 Soft Skills</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/swc/softskills2018-19.pdf" target="_blank">2018-19 Soft Skills</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/swc/softskills2017-18.pdf" target="_blank">2017-18 Soft Skills</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/swc/softskills2016-17.pdf" target="_blank">2016-17 Soft Skills</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/swc/softskills2015-16.pdf" target="_blank">2015-16 Soft Skills</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/swc/softskills2014-15.pdf" target="_blank">2014-15 Soft Skills</a></li>
                        </ul>
                       </div>
                    </div>
                </div>
        </div>
        <div class="facilites-main-sec cse-section  tabs-content " id="tab-10">
                <div class="container">
                    <div class="research-box"> 
                        <div class="heading mb-3">Language & Communications  <span>LabMITS</span></div>
                       <div class="publication-list">
                           <ul>
                            <li><a href="https://mits.ac.in/assets/pdf/swc/ENGLISH%20LAB-2018-2019.pdf" target="_blank">2018-19 English Communication Lab</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/swc/ENGLISH%20LAB-2017-2018.pdf" target="_blank">2017-18 English Communication Lab</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/swc/ENGLISH%20LAB-2016-2017.pdf" target="_blank">2016-17 English Communication Lab</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/swc/ENGLISH%20LAB-2015-2016.pdf" target="_blank">2015-16 English Communication Lab</a></li>
                            <li><a href="https://mits.ac.in/assets/pdf/swc/ENGLISH%20LAB-2014-2015.pdf" target="_blank">2014-15 English Communication Lab</a></li>
                            </ul>
                       </div>
                    </div>
                </div>
        </div>
        
        
        
        
<!--sub tab-->
<!--<div class="ex-center">-->
<!--        <div class="container">-->
<!--            <div class="submenu border-bottom pb-3">        -->
<!--                <ul class="d-flex flex-start" id="library-tabs">               -->
<!--                    <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-1" class="active">About Us</a>-->
<!--                    </li>-->
<!--                    <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-2"> Sports </a>-->
<!--                    </li>-->
<!--                    <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-3" >Transport</a>-->
<!--                    </li>-->
<!--                    <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-4">Dispensary </a>-->
<!--                    </li> -->
<!--                    <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-5">Canteen</a>-->
<!--                    </li>-->
<!--                    <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-6">Wi-Fi</a>-->
<!--                    </li> -->
<!--                       <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-7">Digital Library</a>-->
<!--                    </li> -->
<!--                       <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-8">Yoga Center</a>-->
<!--                    </li> -->
<!--                      <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-9">Soft Skills</a>-->
<!--                    </li>-->
<!--                     <li>-->
<!--                        <a href="javascript:void(0);" data-tab="tab-10">Language & Communication Skills Lab</a>-->
<!--                    </li>-->
<!--                </ul>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--sub tab end-->
<!--<-->
<!--<div class="cse-section">-->
<!--    <div class="container">-->
<!--        <div class="gallery-section tabs-content active" id="tab-1">-->
<!--            <div class="rearch-flex">-->
<!--                <div class="left">-->
<!--                    <ul class="pg-courses-tab">-->
<!--                        <li><a href="#ug-tab1" data-tab="ug-tab1" class="active">About Us <i class="fa-solid fa-arrow-right-long"></i></a></li>-->
<!--                        <li><a href="#cs-tab1" data-tab="cs-tab1">Sports <i class="fa-solid fa-arrow-right-long"></i></a></li>-->
                        
<!--                    </ul>-->
<!--                </div>-->
<!--                <div class="right pg-course-tabs-content active" id="ug-tab1">    -->
<!--                      <div class="research-box"> -->
<!--                        <div class="heading">About Facilities</div>-->
<!--                        <p><img src="images/facilities.jpg"></p>-->
<!--                            <p>With best faculty and facilities, excellent ambience that stimulates learning and located in close proximity to happening IT destinations, the Madanapalle Institute of Technology & Science not only imparts the best education but also ensures all-round development of a student’s personality along with excellent employability skills that will land them good positions in the industry. It may not be an exaggeration to state that the higher education scenario of Madanapalle town has witnessed a sea change with the advent of the Madanapalle Institute & Technology Science (MITS). The campus has aesthetically-designed buildings that are well-networked by WI-FI technology. The computer and Internet facilities, modern workshops and labs, seminar halls and well equipped libraries and sports facilities are all meant to provide the desired inputs for the overall growth and development of the students.</p>-->
                      
<!--                    </div>          -->
<!--                </div>-->
<!--        </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>    -->


@endsection 
