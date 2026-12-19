@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>SEASONAL SCHOOL ON NEUROMORPHIC COMPUTING and IN MEMORY COMPUTING USING NON-VOLATILE
        MEMORY DEVICES (HYBRID) - 23rd to 25th September 2024</h1>
</div>

<div class="cse-section tabs-content" id="tab-2">
    <div class="container">
        <div class="heading"><span>SSCAS Sponsored by IEEE Circuits & Systems Society & supported by IEEE-Hyderabad
            </span> </div>
        <div class="image"><img src="assets/images/cas.JPG" style="display: block; margin: 0 auto;" /></div>
        <div class="rearch-flex mt-4">
            <div class="left">
                <ul class="courses-tab">
                    <li><a href="#ug-tab20" data-tab="ug-tab20">About the College <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab53" data-tab="ug-tab53">Organizing Committee<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="https://mits.ac.in/ieee" target="_blank" data-tab="ug-tab20">MITS IEEE Student Branch
                            <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab52" data-tab="ug-tab52">About Circuits and Systems Society <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab21" data-tab="ug-tab21">About the Seasonal School <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/sscas/sscas-brochure.pdf" target="_blank"
                            data-tab="ug-tab20">SSCAS Brochure <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/sscas/Speakers-SSCAS-MITS.pdf" target="_blank"
                            data-tab="ug-tab20">Keynote Speakers <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab23" data-tab="ug-tab23">Seasonal School Topics <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab24" data-tab="ug-tab24">Registration <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab54" data-tab="ug-tab54">Contact <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <!-- <li><a href="https://mits.ac.in/iso" target="_blank">ISO <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab52" data-tab="ug-tab52">Activities of IQAC <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab53" data-tab="ug-tab53">IQAC Quality Initiatives <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab61" data-tab="ug-tab61">Milestones <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab56" data-tab="ug-tab56">Minutes of the Meeting & Action Taken Report<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab25" data-tab="ug-tab25">Certifications <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab55" data-tab="ug-tab55">AQAR<i class="fa-solid fa-arrow-right-long  "></i></a>
                    </li>
                    <li><a href="#ug-tab58" data-tab="ug-tab58">Reports <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab26" data-tab="ug-tab26">Feedback System <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab27" data-tab="ug-tab27">AAA & R References <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab28" data-tab="ug-tab28">Strategic Plan <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab29" data-tab="ug-tab29">Best Practice of the Institute <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab30" data-tab="ug-tab30">Distinctive Performance of the Institute <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab59" data-tab="ug-tab59">Student Satisfaction Survey <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab32" data-tab="ug-tab32">e-Content Facility <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab30" data-tab="ug-tab33">PO-PSO-CO of All Departments<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab34" data-tab="ug-tab34">CO-PO Attainment of All Departments<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab35" data-tab="ug-tab35">MITS Annual Report<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab36" data-tab="ug-tab36">Newsletter<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab37" data-tab="ug-tab37">Hand Book<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab38" data-tab="ug-tab38">UGC Quality Mandate<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab39" data-tab="ug-tab39">IQAC Events & Collaborations<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab40" data-tab="ug-tab40">e-IQAC<i class="fa-solid fa-arrow-right-long  "></i></a>
                    </li>
                    <li><a href="#ug-tab41" data-tab="ug-tab41">Downloads<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab42" data-tab="ug-tab42">Gallery<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab43" data-tab="ug-tab43">Contact Us<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li> -->

                </ul>
            </div>


            <div class="right course-tabs-content" id="ug-tab20">

                <div class="research-box ">

                    <!-- <div class="heading mb-3">About IQAC</div> -->
                    <!-- <iframe src="https://mits.ac.in/public/uploads/naac/EOMS Policy.pdf" width="100%" height="700"
                        style="border:none;"></iframe> -->
                    <div class="heading mb-3">

                        Welcome To <span>MITS</span>

                    </div>

                    <div class="text">

                        <p style="text-align:justify"><span style="font-size:14px">Madanapalle Institute of Technology
                                &amp; Science is established in 1998 in the picturesque and pleasant environs of
                                Madanapalle and is ideally located on a sprawling 26.17 acre campus on Madanapalle -
                                Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle.</span></p>

                        <p style="text-align:justify"><span style="font-size:14px">MITS, originated under the auspices
                                of Ratakonda Ranga Reddy Educational Academy under the proactive leadership of Late Sri.
                                N. Krishna Kumar M.S. (U.S.A), the then President and Dr. N. Vijaya Bhaskar Choudary,
                                Ph.D., Secretary &amp; Correspondent of the Academy.</span></p>

                        <p style="text-align:justify"><span style="font-size:14px">MITS is governed by a progressive
                                management that never rests on laurels and has been striving conscientiously to develop
                                it as one of the best centers of Academic Excellence in India. The Institution&#39;s
                                profile is firmly based on strategies and action plans that match changing demands of
                                the nation and the students&rsquo; fraternity. MITS enjoys constant support and
                                patronage of NRI&#39;s with distinguished academic traditions and vast experience in
                                Engineering &amp; Technology.</span></p>

                    </div>
                    <br> <br><br>
                    <!-- <div class="heading"><span>Standard Operating Procedures (SOP) </span> </div>

                            <div class="program-list">
                                <div class="publication-list">
                                    <ul>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/01_ MITS SOP FOR ADMISSION PROCESS.pdf"
                                                target="_blank"><strong>01. MITS SOP for Admission Proces</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/02_MITS SOP FOR ACADEMIC & ADMINISTRATIVE BODIES.pdf"
                                                target="_blank"><strong>02. MITS SOP for Academic & Administrative Bodies</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/03_MITS SOP for ASSIGNMENT OF RESPOSIBILITIES.pdf"
                                                target="_blank"><strong>03. MITS SOP for Assignment of Responsibilities</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/04_MITS SOP FOR BRANDING OF AN INSTITUTION.pdf"
                                                target="_blank"><strong>04. MITS SOP for Branding of an Institution</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/05_MITS SOP for COMPETENCIES.pdf"
                                                target="_blank"><strong>05. MITS SOP for Competencies</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/06_MITS SOP FOR CONDUCTION OF MEETINGS.pdf"
                                                target="_blank"><strong>06. MITS SOP for Conduction of Meetings</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/07_MITS SOP FOR ENVIRONMENT MANAGEMENT SYSTEM.pdf"
                                                target="_blank"><strong>07. MITS SOP for Environment Management System</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/08_MITS SOP FOR FEES COLLECTION.pdf"
                                                target="_blank"><strong>08. MITS SOP for Fees Collection</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/09_MITS SOP INTERNAL ACADEMIC AUDIT.pdf"
                                                target="_blank"><strong>09. MITS SOP Internal Academic Audit</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/10_ MITS SOP FOR INDUSTRY INSTITUTE INTERACTION CELL.pdf"
                                                target="_blank"><strong>10. MITS SOP for Industry Institute Interaction Cell</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/11_MITS  SOP for PREPARATION ON QUARTERLY REPORT.pdf"
                                                target="_blank"><strong>11. MITS SOP for Preparation on Quarterly Report</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/12_MITS  SOP FOR NBA, NAAC & NIRF.pdf"
                                                target="_blank"><strong>12. MITS SOP for NBA, NAAC & NIRF</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/13_MITS  SOP FOR PREPARATION OF INSTITUTIONAL BUDGET.pdf"
                                                target="_blank"><strong>13. MITS SOP for Preparation of Institutional Budget</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/14_MITS  SOP FOR PURCHASE OF CONSUMABLES.pdf"
                                                target="_blank"><strong>14. MITS SOP for Purchase of Consumables</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/15_MITS  SOP FOR PURCHASE OF EQUIPMENT.pdf"
                                                target="_blank"><strong>15. MITS SOP for Purchase of Equipment</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/16_MITS  FOR  RECORD MANAGEMENT POLICY.pdf"
                                                target="_blank"><strong>16. MITS SOP for Record Management Policy</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/17_MITS FOR SOP POSTING ON SOCIAL MEDIA.pdf"
                                                target="_blank"><strong>17. MITS SOP for Posting on Social Media</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/18_MITS SOP FOR STATUTORY COMPLIANCE.pdf"
                                                target="_blank"><strong>18. MITS SOP for Statutory Compliance</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/19_MITS SOP FOR STOCK VERIFICATION.pdf"
                                                target="_blank"><strong>19. MITS SOP for Stock Verification</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/20_MITS  SOP FOR TRAINING AND PLACEMENT CELL.pdf"
                                                target="_blank"><strong>20. MITS SOP for Training and Placement Cell</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/21_MITS SOP FOR WEBSITE UPDATION AND MAINTENANCE.pdf"
                                                target="_blank"><strong>21. MITS SOP for Website Updation and Maintenance</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/22_MITS SOP FOR WHATSAPP GROUP.pdf"
                                                target="_blank"><strong>22. MITS SOP for WHATSAPP Group</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/23_MITS SOP FOR WORK FROM HOME.pdf"
                                                target="_blank"><strong>23. MITS SOP for Work from Home</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/24_MITS  SOP FOR ACADEMIC PERFORMANCE MONITORING.pdf"
                                                target="_blank"><strong>24. MITS SOP for Academic Performance Monitoring</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/25_MITS  SOP FOR ACADEMIC PERFORMANCE INDEX.pdf"
                                                target="_blank"><strong>25. MITS SOP for Academic Performance Index</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/26_ MITS SOP FOR ACADEMIC REVIEW MEETING.pdf"
                                                target="_blank"><strong>26. MITS SOP for Academic Review Meeting</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/27_MITS SOP FOR ATTENDING FDP, SEMINAR, WORKSHOP IN OTHER INSTITUTIONS.pdf"
                                                target="_blank"><strong>27. MITS SOP for Attending FDP, Seminar, Workshop on other Institutions</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/28_MITS  SOP FOR CONDUCTION OF BOARD OF STUDIES MEETING.pdf"
                                                target="_blank"><strong>28. MITS SOP for Conduction of Board of Studies Meeting</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/29_MITS  SOP FOR PREPARATION OF CLASS & INDIVIDUAL TIME TABLE.pdf"
                                                target="_blank"><strong>29. MITS SOP for Preparation of Class & Individual Time Table</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/30_ MITS  SOP FOR CLASSROOM ALLOTMENT.pdf"
                                                target="_blank"><strong>30. MITS SOP for Classroom Allotment</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/31_MITS SOP FOR CONDUCTING REMEDIAL CLASS.pdf"
                                                target="_blank"><strong>31. MITS SOP for Conducting Remedial Class</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/32_MITS SOP FOR COURSE CONTENT DEVELOPMENT.pdf"
                                                target="_blank"><strong>32. MITS SOP for Course Content Development</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/33_MITS  SOP FOR COURSE OUTCOMES.pdf"
                                                target="_blank"><strong>33. MITS for for Course Outcomes</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/34_MITS  SOP FOR CURRICULUM DEVELOPMENT.pdf"
                                                target="_blank"><strong>34. MITS SOP for Curriculum Development</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/35_MITS  SOP FOR ENROLMENT OF STUDENT FOR EXAMINATION.pdf"
                                                target="_blank"><strong>35. MITS SOP for Enrollment of Student for Examination</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/36_MITS SOP FOR FEEDBACK ABOUT FACULTY.pdf"
                                                target="_blank"><strong>36. MITS SOP for Feedback about Faculty</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/37_MITS  SOP FOR PREPARATION OF LAB MANUAL.pdf"
                                                target="_blank"><strong>37. MITS SOP for Preparation of Lab Manual</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/38_ MITS  SOP FOR LIBRARY.pdf"
                                                target="_blank"><strong>38. MITS SOP for Library</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/39_ MITS  SOP FOR ONLINE CERTIFICATION COURSE.pdf"
                                                target="_blank"><strong>39. MITS SOP for Online Certification Course</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/40_MITS  SOP FOR ONLINE CLASROOM CREATION AND MAINTENANCE.pdf"
                                                target="_blank"><strong>40. MITS SOP for Online Classroom Creation and Maintenance</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/41_MITS  SOP FOR PROJECT GUIDES.pdf"
                                                target="_blank"><strong>41. MITS SOP for Project Guides</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/42_MITS  SOP FOR RESEARCH PROPOSAL.pdf"
                                                target="_blank"><strong>42. MITS SOP for Research Proposal</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/43_MITS  SOP FOR SPONSORING FACULTY FOR HIGHER STUDIES & PROGRAM.pdf"
                                                target="_blank"><strong>43. MITS SOP for Sponsoring Faculty for Higher Studies & Program</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/44_MITS SOP FOR SUBJECT ALLOTMENT.pdf"
                                                target="_blank"><strong>44. MITS SOP for Subject Allotment</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/45_MITS  SOP FOR PREPARATION OF SYLLABUS.pdf"
                                                target="_blank"><strong>45. MITS SOP for Preparation of Syllabus</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/46_MITS  SOP FOR ORGANIZING  & CONDUCTING FIRST YEAR'S ORIENTATION PROGRAM.pdf"
                                                target="_blank"><strong>46. MITS SOP for Organizing  & Conducting First Year's Orientation Program</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/47_MITS  SOP FOR ORGANIZING FDP, SEMINAR, WORKSHOP.pdf"
                                                target="_blank"><strong>47. MITS SOP for Organizing FDP, Seminar, Workshop</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/48_MITS  SOP FOR LEADING UP TO DEGREE AWARDING CEREMONY.pdf"
                                                target="_blank"><strong>48. MITS SOP for Leading up to Degree Awarding Ceremony</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/49_ MITS  SOP FOR AWARDS AND APPRECIATION.pdf"
                                                target="_blank"><strong>49. MITS SOP for Awards and Appreciation</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/50_MITS  SOP FOR CONDUCTION OF TECHNICAL SYMPOSIUM.pdf"
                                                target="_blank"><strong>50. MITS SOP for Conduction of Technical Symposium</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/51_MITS  SOP FOR HOSTEL.pdf"
                                                target="_blank"><strong>51. MITS SOP for Hostel</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/52_MITS  SOP FOR HOSTEL QUALITY COMMITTEE MEETING.pdf"
                                                target="_blank"><strong>52. MITS SOP for Hostel Quality Committee Meeting</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/53_MITS  SOP FOR CANTEEN.pdf"
                                                target="_blank"><strong>53. MITS SOP for Canteen</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/54_MITS  SOP FOR  CANTEEN COMMITTEE.pdf"
                                                target="_blank"><strong>54. MITS SOP for Canteen Committee</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/55_MITS  SOP FOR CAMPUS CLEANLINESS.pdf"
                                                target="_blank"><strong>55. MITS SOP for Campus Cleanliness</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/56_ MITS  SOP FOR CLASS ROOM MAINTENANCE.pdf"
                                                target="_blank"><strong>56. MITS SOP for Class Room Maintenance</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/57_ MITS  SOP FOR LABORATORY MAINTENANCE.pdf"
                                                target="_blank"><strong>57. MITS SOP for Laboratory Maintenance</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/58_ MITS  SOP FOR MENTORSHIP.pdf"
                                                target="_blank"><strong>58. MITS SOP for Mentorship</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/59_MITS  SOP FOR COMMUNICATION SKILL ENHANCEMENT.pdf"
                                                target="_blank"><strong>59. MITS SOP for Communication Skill Enhancement</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/60_MITS  SOP FOR MONITORING DUTY.pdf"
                                                target="_blank"><strong>60. MITS SOP for Monitoring DutyUTY</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/61_MITS  SOP FOR CLUB ACTIVITIES.pdf"
                                                target="_blank"><strong>61. MITS SOP for Club Activities</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/62_MITS SOP FOR STUDENTS FEEDBACK.pdf"
                                                target="_blank"><strong>62. MITS SOP for Students Feedback</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/63_ MITS  SOP FOR AMENDMENT TO SOPS.pdf"
                                                target="_blank"><strong>63. MITS  SOP for Amendment tO SOPS</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/64_MITS SOP for Accesibility & Equity.pdf"
                                                target="_blank"><strong>64. MITS SOP for Accesibility & Equity</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/65_ MITS SOP for Data Security and Protection.pdf"
                                                target="_blank"><strong>65. MITS SOP for Data Security and Protection</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/66_MITS SOP for Facilities for Differently able students.pdf"
                                                target="_blank"><strong>66. MITS SOP for Facilities for Differently able students</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/67_MITS SOP FOR SABLA.pdf"
                                                target="_blank"><strong>67. MITS SOP for SABLA</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/68_MITS SOP for Social Resposibility.pdf"
                                                target="_blank"><strong>68. MITS SOP for Social Resposibility</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/69_MITS SOP of ANTI RAGGING REVISED.pdf"
                                                target="_blank"><strong>69. MITS SOP for Anti Ragging Revised</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/70_MITS SOP of Gender Equity.pdf"
                                                target="_blank"><strong>70. MITS SOP for Gender Equity</strong></a>
                                        </li>
                                      
                                    </ul> -->

                    <!-- </div>
                            </div> -->

                </div>
            </div>




            <div class="right course-tabs-content" id="ug-tab61">
                <div class="research-box ">
                    <!-- <div class="heading mb-3">Milestones</div> -->
                    <iframe src="https://mits.ac.in/milestones.html" width="75%" height="700"
                        style="border:none;"></iframe>
                    <iframe src="https://mits.ac.in/milestones2.html" width="75%" height="700"
                        style="border:none;"></iframe>
                </div>
                <!-- minar start -->
                <!-- minar end -->
            </div>


            <div class="right course-tabs-content" id="ug-tab21">
                <div class="research-box ">
                    <!-- <div class="heading mb-3">Objective & Strategies</div> -->
                    <div class="heading mb-3">About Seasonal School </div>
                    <p style="text-align:justify"><b>School Title: Seasonal School on “Neuromorphic Computing and Logic
                            In Memory Computing Using Non Volatile Memory Devices”<br><br>

                            <b>Description of the Seasonal School Technical Theme:</b><br><br>

                            This seasonal school covers variety of topics related to fundamentals, ongoing research and
                            future trends related to Non-Volatile Memories for logic in Memory computing as well as
                            Neuromorphic Computing Applications. Experts from National University of Singapore, Nanyang
                            Technological University-Singapore, Fraunhofer IPMS-Germany, CNRS France, University of
                            Tennessee-United Kingdom, University of Sheffield-United Kingdom, Queen’s University-Canada,
                            University of Edinburgh- United Kingdom, IBM Research Zurich. - Switzerland and Indian
                            Institute of Technology Kanpur – India.<br><br>
                        </b></p>

                    <br>




                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab22">
                <div class="research-box ">
                    <div class="heading mb-3">Functions </div>
                    <p><b>Some of the functions expected of the IQAC are : </b></p>
                    <div class="program-list">
                        <ul>
                            <li style="text-align: justify;">Development and application of quality
                                benchmarks/parameters for various academic and administrative activities of the
                                institution</li>
                            <li style="text-align: justify;">Facilitating the creation of a learner-centric environment
                                conducive to quality education and faculty maturation to adopt the required knowledge
                                and technology for participatory teaching and learning process</li>
                            <li style="text-align: justify;">Arrangement for feedback response from students, parents
                                and other stakeholders on quality-related institutional processes</li>
                            <li style="text-align: justify;">Dissemination of information on various quality parameters
                                of higher education</li>
                            <li style="text-align: justify;">Organization of inter and intra institutional workshops,
                                seminars on quality related themes and promotion of quality circles</li>
                            <li style="text-align: justify;">Documentation of the various programmes/activities leading
                                to quality improvement</li>
                            <li style="text-align: justify;">Acting as a nodal agency of the Institution for
                                coordinating quality-related activities, including adoption and dissemination of best
                                practices</li>
                            <li style="text-align: justify;">Development and maintenance of institutional database
                                through MIS for the purpose of maintaining/enhancing the institutional quality</li>
                            <li style="text-align: justify;">Development of Quality Culture in the institution</li>
                            <li style="text-align: justify;">Preparation of the Annual Quality Assurance Report (AQAR)
                                for the institution is based on the quality parameters and assessment criteria developed
                                by the relevant quality assurance body, such as NAAC, in accordance with the guidelines
                                and parameters set by NAAC. The report is to be submitted to NAAC in the prescribed
                                format</li>
                            <li style="text-align: justify;">Bi-annual development of Quality Radars (QRs) and Ranking
                                of Integral Unites of institution based on the AQAR</li>
                            <li style="text-align: justify;">Interaction with SQACs in the pre and post accreditation
                                quality assessment, sustenance and enhancement endeavours</li>
                        </ul>
                    </div>

                    <div class="heading mb-3">Benefits</div>
                    <p><b>IQAC will facilitate/contribute: </b></p>
                    <div class="program-list">
                        <ul>
                            <li style="text-align: justify;">Ensure heightened level of clarity and focus in
                                institutional functioning towards quality enhancement</li>
                            <li style="text-align: justify;">Ensure internalization of the quality culture</li>
                            <li style="text-align: justify;">Ensure enhancement and coordination among various
                                activities of the institution and institutionalize all good practices</li>
                            <li style="text-align: justify;">Provide a sound basis for decision-making to improve
                                institutional functioning</li>
                            <li style="text-align: justify;">Act as a dynamic system for quality changes in the
                                Institution.</li>
                            <li style="text-align: justify;">Build an organised methodology of documentation and
                                internal communication</li>
                        </ul>
                    </div>

                    <div class="heading mb-3">Follow Up</div>
                    <div class="program-list">
                        <ul>
                            <li style="text-align: justify;">The AQAR shall be approved by the statutory bodies of the
                                institution for the follow up action for necessary quality enhancement measures.</li>
                            <li style="text-align: justify;">The institution shall regularly submit its AQARs to NAAC.
                            </li>
                            <li style="text-align: justify;">The Institution shall submit AQARs and / or Quality Radars
                                (QRs) and follow up reports of AQARs to the UGC as and when called for.</li>
                            <li style="text-align: justify;">The IQAC must create its exclusive window on its
                                institutional website, to regularly report on its activities as well as for hosting the
                                AQAR.</li>

                        </ul>
                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab23">
                <div class="research-box ">
                    <div class="heading mb-3">Seasonal School Topics</div>
                    <div class="program-list">


                        <ul>
                            <li style="text-align: justify;">RRAM Based Logic in Memory Computing</li>
                            <li style="text-align: justify;">STT MRAM based Logic in Memory Computing</li>
                            <li style="text-align: justify;">FEFET based in Memory Computing/li>
                            <li style="text-align: justify;">Neuromorphic computing with nanoscale spintronic
                                oscillators</li>
                            <li style="text-align: justify;">Energy Efficient Neromorphic Devices, Circuits and
                                Systems based on 3D- NAND Flash</li>
                            <li style="text-align: justify;">Spike Based Neuromorphic Computing for Next Generation
                                Computer Vision</li>
                            <li style="text-align: justify;">Neuristor for Advanced Neuromorphic Intelligent Systems
                            </li>
                            <li style="text-align: justify;">Neurmorphic Photonics
                            </li>
                            <li style="text-align: justify;">Digital In-Memory Stochastic Computing Architecture
                                for Vector-Matrix Multiplication
                            </li>
                            <li style="text-align: justify;">Neuromorphic Computing using Ferroelectric Based
                                Devices
                            </li>

                        </ul>




                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab24">
                <div class="research-box ">
                    <div class="heading mb-3">Registration Details</div>
                    <p style="text-align:justify"><span style="font-size:14px">Registration Fees (for Students,
                            Researchers, and Faculty Members),
                            Including the Discount for CAS Society Members:<br>
                            Rs.400 for IEEE CAS Members<br>
                            Rs.500 for IEEE Members<br>
                            Rs.600 for Non-IEEE Members<br>

                            Last Date for Registration 20th September 2024.<br>

                        </span></p><br><br>
                    <iframe src="https://forms.gle/ZDkS1EbuvFsxd9Fq6" width="100%" height="750"
                        style="border:none;"></iframe>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab25">
                <div class="research-box ">
                    <div class="heading mb-3">Assessment, Accreditations, Approvals, and Rankings<br> (AAA & R)
                        Certificates</div>

                    <div class="program-list">
                        <div class="publication-list">
                            <ul>
                                <li><a href="https://mits.ac.in/public/uploads/affiliations/EOA-Report-2023-2024.PDF"
                                        target="_blank"><strong>AICTE Approval for (2023-2024) </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/naac/9b55cb6cdd40bf4ca955cdd3a5383031.pdf"
                                        target="_blank"><strong>NAAC 1st Cycle (Valid from 2021 to 2026) </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/affiliations/NBA-MBA-2022-25.pdf"
                                        target="_blank"><strong>NBA Accreditation for PG Programme (MBA) (2022 - 2025)
                                        </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/affiliations/b6c8a081779294cbbd70a1180dc7746f.pdf"
                                        target="_blank"><strong>NBA Accreditation for UG Programmes (2022 - 2025)
                                        </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/affiliations/NBA-MCA-2022-24.pdf"
                                        target="_blank"><strong>NBA Accreditation for PG Programme (MCA) (2022 - 2024)
                                        </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/admin/UGC-Autonomous%202020-25.pdf"
                                        target="_blank"><strong>UGC-Autonomous 2019-2020 to 2024-2025 </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/admin/UGC-Autonomous%202014-20.pdf"
                                        target="_blank"><strong>UGC-Autonomous 2014-2015 to 2019-2020 </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/scholarship/MITS-RankBand-251-300.pdf"
                                        target="_blank"><strong>MITS ranked in the band 251-300 – NIRF 2022
                                        </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/admin/ISO%20Certificarte.pdf"
                                        target="_blank"><strong>ISO 9001:2015 Quality Management System </strong></a>

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab26">
                <div class="research-box ">
                    <div class="heading mb-3">Stakeholder Feedback </div>
                    <div class="program-list">
                        <div class="publication-list">
                            <ul>
                                <li><a href="#" target="_blank"><strong>Stakeholder Feedback - Policy </strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>Stakeholder Feedback - Questionnaire
                                        </strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>Stakeholder Feedback - Analysis </strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>Stakeholder Feedback - Action Taken Report
                                        </strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>Stakeholder Feedback - Evidences for Action
                                            Taken Report</strong></a>
                                </li>
                        </div>
                    </div>

                    <div class="heading">
                        <div class="subheading">
                            <div class="program-list">
                                <div class="faculty-table">
                                    <!-- <h3><strong>Details of Educational Qualification:</strong></h3> -->

                                    <table class="table table table-bordered table-boxed">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center">Stake Holder </th>
                                                <th style="text-align:center"> Feedback Link</th>
                                            </tr>
                                            <tr>
                                                <td style="text-align:center">Students </td>
                                                <td style="text-align:center"><a href="" target="_blank">View</a></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align:center">Faculty </td>
                                                <td style="text-align:center"><a href="" target="_blank">View</a></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align:center">Parents </td>
                                                <td style="text-align:center"><a href="" target="_blank">View </a></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align:center">Alumni </td>
                                                </td>
                                                <td style="text-align:center"><a href="" target="_blank">View </a></td>
                                            </tr>
                                            <tr>
                                                <td style="text-align:center">Employer </td>
                                                </td>
                                                <td style="text-align:center"><a href="" target="_blank">View </a></td>
                                            </tr>
                                            </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab27">
                <div class="research-box ">
                    <div class="heading mb-3">Assessment, Accreditations, Approvals, and Rankings<br> (AAA & R)
                        References</div>

                    <div class="program-list">
                        <div class="publication-list">
                            <ul>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/AICTE -ExaminationReforms (Nov 2018) (uploaded on 20231102).pdf"
                                        target="_blank"><strong>AICTE - Examination Reforms (Nov 2018)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/AICTE-Model Question Paper (uploaded on 20231102).pdf"
                                        target="_blank"><strong>AICTE - Model Question Paper </strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NAAC (1st Cycle) - Self Study Report (SSR).pdf"
                                        target="_blank"><strong>NAAC (1st Cycle) - Self Study Report (SSR)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NAAC Autonomous_College Benchmarks December 2022.pdf"
                                        target="_blank"><strong>NAAC Autonomous College Benchmarks December
                                            2022</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NAAC Autonomous_College_SOP December 2022.pdf"
                                        target="_blank"><strong>NAAC Autonomous College SOP December 2022</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NAAC Autonomous_College Manual_29-03-2023_Updated_9-8-2023.pdf"
                                        target="_blank"><strong>NAAC Autonomous College Manual 2023</strong></a>
                                </li>
                                <li><a href="http://naac.gov.in/images/docs/Publication/books/QMS_IN_HE_1772022.pdf"
                                        target="_blank"><strong>NAAC- Quality Management System in Higher
                                            Education</strong></a>
                                </li>
                                <li><a href="http://naac.gov.in/images/docs/Publication/EQUAM-BI-NAAC-Project-Document.pdf"
                                        target="_blank"><strong>NAAC (Best Practices) - Internal Quality Assurance
                                            Mechanism: Good Practices of Partner Institutions from Europe and
                                            India</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Comparison of NAAC Criteria and ISO 210012018 EOMS Clauses.pdf"
                                        target="_blank"><strong>Comparison of NAAC Criteria and ISO 21001:2018 EOMS
                                            Clauses</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NBA_Guidelines for Faculty Updated 22-08-2023.pdf"
                                        target="_blank"><strong>NBA Guidelines for Faculty 2023</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NBA_UGEngg_Tier_I_Manual (uploaded on 20231102)-2.pdf"
                                        target="_blank"><strong>NBA UG Engg Tier I Manual</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NIRF 2023 Methodology - Engineering.pdf"
                                        target="_blank"><strong>NIRF 2023 Methodology - Engineering</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NIRF 2023 Methodology - Management.pdf"
                                        target="_blank"><strong>NIRF 2023 Methodology - Management</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NIRF 2023 Methodology - Overall.pdf"
                                        target="_blank"><strong>NIRF 2023 Methodology - Overall</strong></a>

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab28">
                <div class="research-box ">
                    <div class="heading mb-3">Strategic Plan</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab29">
                <div class="research-box ">
                    <div class="heading mb-3">Best Practice of the Institute</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab30">
                <div class="research-box ">
                    <div class="heading mb-3">Distinctive Performance of the Institute</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab32">
                <div class="research-box ">
                    <div class="program-list">
                        <div class="publication-list">

                            <div class="heading mb-3">e-Content Facility</div>
                            <ul>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS e-Content.pdf"
                                        target="_blank"><strong>e-Content Development Center</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/E- Content Facilities in MITS CRS.pdf"
                                        target="_blank"><strong>e-Content Facilities in MITS CRS</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/E- Content Preparation _ Declaration Form.pdf"
                                        target="_blank"><strong>e-Content Preparation Declaration Form</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/E- Content Preparation Standard Operating Procedure-SOP.pdf"
                                        target="_blank"><strong>E- Content Preparation Standard Operating
                                            Procedure-SOP</strong></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="heading mb-3">e-Content Facility</div>
                    <iframe src="https://mits.ac.in/assets/pdf/iqac/MITS e-Content.pdf" width="100%" height="1200"
                        style="border:none;"></iframe>
                    <div class="heading mb-3">e-Content Facilities in MITS CRS</div>
                    <iframe src="https://mits.ac.in/assets/pdf/iqac/E- Content Facilities in MITS CRS.pdf" width="100%"
                        height="1200" style="border:none;"></iframe>
                    <div class="heading mb-3">e-Content Preparation Declaration Form</div>
                    <iframe src="https://mits.ac.in/assets/pdf/iqac/E- Content Preparation _ Declaration Form.pdf"
                        width="100%" height="1200" style="border:none;"></iframe>
                    <div class="heading mb-3">e-Content Preparation Standard Operating Procedure - SOP</div>
                    <iframe
                        src="https://mits.ac.in/assets/pdf/iqac/E- Content Preparation Standard Operating Procedure-SOP.pdf"
                        width="100%" height="1200" style="border:none;"></iframe>
                </div>
            </div> -->

            <div class="right course-tabs-content" id="ug-tab33">
                <div class="research-box ">
                    <div class="heading mb-3">PO-PSO-CO of All Departments</div>
                    <div class="program-list">
                        <div class="publication-list">

                            <div class="heading mb-3">Under Graduate</div>
                            <ul>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/ed46c87d7524601b5488d7516cf131d5.pdf"
                                        target="_blank"><strong>B.Tech - Civil Engineering</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/CSE%20UG%20PEOs%20&%20POs.pdf"
                                        target="_blank"><strong>B.Tech - Computer Science &
                                            Engineering</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/5bd07f16cbebedd4a2ae66f779cb8412.pdf"
                                        target="_blank"><strong>B.Tech - Computer Science &
                                            Technology</strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering
                                            (Artificial Intelligence)</strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering
                                            (Data
                                            Science) </strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering
                                            (Cyber
                                            Security)</strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering
                                            (Networks)</strong></a>
                                </li>
                                <li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering
                                            (Artificial Intelligence & Machine Learning)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/bf5cbf47b24c0038d0214b4c63a286fb.pdf"
                                        target="_blank"><strong>B.Tech - Electronics &amp; Communication
                                            Engineering</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/3085fc5bac5d124dfac551ddc5c04bc4.pdf"
                                        target="_blank"><strong>B.Tech - Electrical &amp; Electronics
                                            Engineering</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/dad4367ee11ac4205b47349921354e98.pdf"
                                        target="_blank"><strong>B.Tech - Mechanical Engineering</strong></a>
                                </li>
                            </ul><br>
                            <div class="heading mb-3">Post Graduate</div>
                            <ul>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/a362fcdaee05429e6c443f6b052b7282.pdf"
                                        target="_blank"><strong>M.B.A. - Master of Business
                                            Administration</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/public/uploads/courseattainment/3246f8050efcce5e4666346725a26690.pdf"
                                        target="_blank"><strong>M.C.A. - Master of Computer
                                            Applications</strong></a>

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab34">
                <div class="research-box ">
                    <div class="heading mb-3">CO-PO Attainment of All Departments</div>


                    <!-- <div class="program-list">
            <div class="publication-list">

            <div class="heading mb-3">Under Graduate</div>
            <ul><li><a href="https://mits.ac.in/public/uploads/courseattainment/ed46c87d7524601b5488d7516cf131d5.pdf" target="_blank"><strong>B.Tech - Civil Engineering</strong></a>
            </li><li><a href="https://mits.ac.in/public/uploads/courseattainment/CSE%20UG%20PEOs%20&%20POs.pdf" target="_blank"><strong>B.Tech - Computer Science & Engineering</strong></a>
            </li><li><a href="https://mits.ac.in/public/uploads/courseattainment/5bd07f16cbebedd4a2ae66f779cb8412.pdf" target="_blank"><strong>B.Tech - Computer Science & Technology</strong></a>
            </li><li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering (Artificial Intelligence)</strong></a>
            </li><li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering (Data Science) </strong></a>
            </li><li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering (Cyber Security)</strong></a>
            </li><li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering (Networks)</strong></a>
            </li><li><a href="#" target="_blank"><strong>B.Tech - Computer Science & Engineering (Artificial Intelligence & Machine Learning)</strong></a>
            </li><li><a href="https://mits.ac.in/public/uploads/courseattainment/bf5cbf47b24c0038d0214b4c63a286fb.pdf" target="_blank"><strong>B.Tech - Electronics &amp; Communication Engineering</strong></a>
            </li><li><a href="https://mits.ac.in/public/uploads/courseattainment/3085fc5bac5d124dfac551ddc5c04bc4.pdf" target="_blank"><strong>B.Tech - Electrical &amp; Electronics Engineering</strong></a>
            </li><li><a href="https://mits.ac.in/public/uploads/courseattainment/dad4367ee11ac4205b47349921354e98.pdf" target="_blank"><strong>B.Tech - Mechanical Engineering</strong></a>
            </li><li><a href="#" target="_blank"><strong>B.Tech - Basic Sciences &amp; Humanities </strong></a></li></ul><br>
            <div class="heading mb-3">Post Graduate</div>
            <ul><li><a href="https://mits.ac.in/public/uploads/courseattainment/a362fcdaee05429e6c443f6b052b7282.pdf" target="_blank"><strong>M.B.A. - Master of Business Administration</strong></a>
            </li><li><a href="https://mits.ac.in/public/uploads/courseattainment/3246f8050efcce5e4666346725a26690.pdf" target="_blank"><strong>M.C.A. - Master of Computer Applications</strong></a>
           
        </li></ul>
</div></div> -->
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab35">
                <div class="research-box ">
                    <div class="heading mb-3">MITS Annual Report</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab36">
                <div class="research-box ">
                    <div class="heading mb-3">Newsletter</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab37">
                <div class="research-box ">
                    <div class="heading mb-3">Hand Book</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab38">
                <div class="research-box ">
                    <div class="heading mb-3">UGC Quality Mandate</div>
                    <div class="program-list">
                        <div class="publication-list">
                            <ul>
                                <li><a href="https://www.ugc.gov.in/e-book/Quality%20Mandate%20E-BOOK.pdf"
                                        target="_blank"><strong>Quality Mandate for Higher Education
                                            Institutions in
                                            India</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/3830821_DeeksharambhEnglish.pdf"
                                        target="_blank"><strong>Deeksharambh - Student Induction Programme
                                            (SIP)</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/locf.pdf" target="_blank"><strong>LOCF
                                            -Learing Outcomes-Based Curriculum Framework</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/4874522_Draft-Curriculum-for-Life-SKill-Jeevan-Kaushal.pdf"
                                        target="_blank"><strong>Jeevan Kaushal -Curriculum for Life
                                            Skills</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/UNNAT%20BHARAT%20ABHIYAN.pdf"
                                        target="_blank"><strong>Social and Industry Connect - Fostering Social
                                            Responsibility & Community Engagement </strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/CARE%20ENGLISH.pdf"
                                        target="_blank"><strong>CARE - Consortium for Academic Research and
                                            Ethics
                                        </strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/2089255_STRIDE_FINAL_BOOK.pdf"
                                        target="_blank"><strong>STRIDE - Scheme for Trans-disciplinary Research
                                            for
                                            India’s Developing Economy </strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/STAT%20ENGLISH/mobile/index.html#p=6"
                                        target="_blank"><strong>SATAT - Framework for Eco-Friendly and
                                            Sustainable
                                            Campus Development </strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/8799370_Mulya-Parvah_Guideline.pdf"
                                        target="_blank"><strong>MULYA PRAVAH - Guidelines for Inculcation of
                                            Human
                                            Values and Professional Ethics </strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/GURU%20DAKSHTA%20English.pdf"
                                        target="_blank"><strong>GURU DAKSHTA - Faculty Induction Programme (FIP)
                                            for
                                            newly appointed faculty members</strong></a>
                                </li>
                                <li><a href="https://paramarsh.ugc.ac.in/" target="_blank"><strong>PARAMARSH -
                                            Scheme
                                            For Mentoring NAAC Accrediation Aspirant Institutions to Promote
                                            Quality
                                            Assurance in Higher Education</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/0899501_IQAC-guidelines-for-University.pdf"
                                        target="_blank"><strong>IQAC Guidelines for University (XII PLAN
                                            GUIDELINES)</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/5172195_Guideline_IQACs.pdf"
                                        target="_blank"><strong>IQAC Guidelines for Colleges (XII PLAN
                                            GUIDELINES)</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/EVALUATION%20ENGLISH.pdf"
                                        target="_blank"><strong>Evaluation Reforms in HEls - Guidelines for
                                            reforms in
                                            evaluation & assessment Systems</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/1031121_Guidelines-Innovative-Pedagogical-Approaches-Evaluation-Reforms.pdf"
                                        target="_blank"><strong>Guidelines for Innovative Pedagogical Approaches
                                            &
                                            Evaluation Reforms</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/2990035_Final-NHEQF.pdf"
                                        target="_blank"><strong>National Higher Education Qualifications
                                            Framework
                                            (NHEQF)</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/9028476_Report-of-National-Credit-Framework.pdf"
                                        target="_blank"><strong>National Credit Framework (NCrF)</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/FYUGP/mobile/index.html"
                                        target="_blank"><strong>Curriculum and Credit Framework for
                                            Undergraduate
                                            Programmes</strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/RDC_Guidelines/mobile/index.html"
                                        target="_blank"><strong>Guidelines for Establishment of Research &
                                            Development
                                            Cell In Higher Education Institutions</strong></a>
                                </li>
                                <li><a href="https://utsah.ugc.ac.in/" target="_blank"><strong>UTSAH
                                            (Undertaking
                                            Transformative Strategies and Actions in Higher
                                            Education)</strong></a>
                                </li>
                                <li><a href="https://www.education.gov.in/sites/upload_files/mhrd/files/NEP_Final_English_0.pdf"
                                        target="_blank"><strong>National Educational Policy (NEP) 2020
                                        </strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/1566510_SAARTHI-GUIDELINES.pdf"
                                        target="_blank"><strong>NEP SAARTHI - Student Ambassador for Academic
                                            Reforms in
                                            Transforming Higher Education in India </strong></a>
                                </li>
                                <li><a href="https://www.ugc.gov.in/e-book/GL%20Multipe%20Entry%20Exit.pdf"
                                        target="_blank"><strong>NEP 2020 - Guidelines for Multiple Entry and
                                            Exit in
                                            Academic Programmes</strong></a>

                                </li>
                                <li><a href="https://www.ugc.gov.in/pdfnews/6769753_UGC-Letter-Implementation-of-NEP.pdf"
                                        target="_blank"><strong>Initiatives undertaken by UGC for implementation of NEP
                                            - 2020</strong></a>

                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab39">
                <div class="research-box ">
                    <div class="heading mb-3">IQAC Events & Collaborations</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab40">
                <div class="research-box ">
                    <div class="heading mb-3">e-IQAC Trackers</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab41">
                <div class="research-box ">
                    <div class="heading mb-3">Downloads</div>

                    <div class="program-list">
                        <div class="publication-list">
                            <ul>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/ADMIN AUDIT FORMAT.pdf"
                                        target="_blank"><strong>Admin Audit Format</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/DEPARTMENT AUDIT FORMAT.pdf"
                                        target="_blank"><strong>Department Audit Format</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/FACULTY AUDIT FORMAT.pdf"
                                        target="_blank"><strong>Faculty Audit Format</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/AQAR_MITS Support Documents.pdf"
                                        target="_blank"><strong>NAAC AQAR’S Support Documents</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Supporting Document Manual - Quantitative Inputs For AQAR.pdf"
                                        target="_blank"><strong>NAAC Supporting Document Manual - Quantitative
                                            Inputs
                                            For AQAR</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS_benchmarks-_IQAC.xlsx"
                                        target="_blank"><strong>NAAC Benchmarks and SOP (Standard Operating
                                            Procedures)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS-AQAR-Benchmarks-SOP.pdf"
                                        target="_blank"><strong>NAAC AQAR Benchmarks & SOP</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Comparison of NAAC Criteria and ISO 210012018 EOMS Clauses.pdf"
                                        target="_blank"><strong>Comparison of NAAC Criteria and ISO 210012018
                                            EOMS
                                            Clauses</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NIRF - Financial_data_template_MITS.xlsx"
                                        target="_blank"><strong>NIRF Department Data Template</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NIRF- Department_data_template_MITS.xlsx"
                                        target="_blank"><strong>NIRF Financial Data Template</strong></a>




                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab42">
                <div class="research-box ">
                    <!-- <div class="heading mb-3">Gallery</div>
<p>The IQAC shall have the following functions:</p> -->
                    <div class="testimonials-div">
                        <div class="container">
                            <div class="heading text-center"> Gallery <span></span> </div>

                            <section class="testimonials">
                                <div class="inner-testimonials">
                                    <div class="owl-carousel custome_slide" id="slide-testimonal">
                                        <div class="test_img">
                                            <div class="main-reviewimage">
                                                <img src="https://mits.ac.in/assets/images/mitslogo.png" alt="">
                                            </div>
                                            <div class="testimonial_detail">

                                                <p>Lorem Ipsum is simply dummy text of the printing and
                                                    typesetting
                                                    industry. Lorem
                                                    Ipsum has been the industry's standard dummy text ever since
                                                    the
                                                    1500s, when an
                                                    unknown printer took a galley of type and scrambled it to
                                                    make a
                                                    type specimen book.
                                                </p>
                                                <div class="starrating">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h4>Siana H</h4>
                                                <h5>Alexis, Parents</h5>
                                            </div>
                                        </div>
                                        <div class="test_img">
                                            <div class="main-reviewimage">
                                                <img src="https://mits.ac.in/assets/images/mitslogo.png" alt="">
                                            </div>
                                            <div class="testimonial_detail">

                                                <p>Lorem Ipsum is simply dummy text of the printing and
                                                    typesetting
                                                    industry. Lorem
                                                    Ipsum has been the industry's standard dummy text ever since
                                                    the
                                                    1500s, when an
                                                    unknown printer took a galley of type and scrambled it to
                                                    make a
                                                    type specimen book.
                                                </p>
                                                <div class="starrating">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h4>Siana H</h4>
                                                <h5>Alexis, Parents</h5>
                                            </div>
                                        </div>
                                        <div class="test_img">
                                            <div class="main-reviewimage">
                                                <img src="https://mits.ac.in/assets/images/mitslogo.png" alt="">
                                            </div>
                                            <div class="testimonial_detail">

                                                <p>Lorem Ipsum is simply dummy text of the printing and
                                                    typesetting
                                                    industry. Lorem
                                                    Ipsum has been the industry's standard dummy text ever since
                                                    the
                                                    1500s, when an
                                                    unknown printer took a galley of type and scrambled it to
                                                    make a
                                                    type specimen book.
                                                </p>
                                                <div class="starrating">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h4>Siana H</h4>
                                                <h5>Alexis, Parents</h5>
                                            </div>
                                        </div>
                                        <div class="test_img">
                                            <div class="main-reviewimage">
                                                <img src="https://mits.ac.in/assets/images/mitslogo.png" alt="">
                                            </div>
                                            <div class="testimonial_detail">

                                                <p>Lorem Ipsum is simply dummy text of the printing and
                                                    typesetting
                                                    industry. Lorem
                                                    Ipsum has been the industry's standard dummy text ever since
                                                    the
                                                    1500s, when an
                                                    unknown printer took a galley of type and scrambled it to
                                                    make a
                                                    type specimen book.
                                                </p>
                                                <div class="starrating">
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                    <i class="fa-solid fa-star"></i>
                                                </div>
                                                <h4>Siana H</h4>
                                                <h5>Alexis, Parents</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                    <!-- <div class="prospects flex mt-5">
                           
                            <div class="right">
                                <img src="https://mits.ac.in/assets/images/mitslogo.png" alt="">
                            </div>
                            <div class="right">
                                <img src="https://mits.ac.in/assets/images/mitslogo.png" alt="">
                            </div>
                        </div>  
                    </div>           -->
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab43">
                <div class="research-box ">
                    <div class="heading mb-3">Contact Us</div>
                    <p>The IQAC shall have the following functions:</p>
                </div>
            </div>


            <div class="right course-tabs-content" id="ug-tab52">
                <div class="research-box ">
                    <div class="heading mb-3">About the Circuits and Systems Society</div>
                    <p>The IEEE Circuits and Systems Society is the leading organization that promotes the advancement
                        of the theory, analysis, design, tools, and implementation of circuits and systems. The field
                        spans their theoretical foundations, applications, and architectures, as well as circuits and
                        systems implementation of algorithms for signal and information processing. <br><br>
                        The Society brings engineers, researchers, scientists and others involved in circuits and
                        systems applications access to the industry’s most essential technical information, networking
                        opportunities, career development tools and many other exclusive benefits.<br><br>
                        Local members with similar technical interests engage in professional exchange through the
                        Society’s 10 regional chapters in the United States, Canada, Europe, the Middle East, Africa,
                        Latin America, Asia, Australia.</p>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab53">
                <div class="research-box ">

                    <div class="heading mb-3">Organizing Committee</div>

                    <h4>Chief Patron</h4><br>
                    <p>Dr. N. Vijya Bhaskar Choudary (Secretary & Correspondent, MITS Madanapalle)</p>

                    <h4>Patron</h4><br>
                    <p>Mrs. N. Keerti Nadella (Executive Director, MITS Madanapalle)</p>
                    <h4>Program Chair</h4><br>
                    <p>Professor C. Yuvaraj (Principal, MITS Madanapalle)</p>

                    <h4>Convener</h4><br>
                    <p>Dr. Nehru Kandasamy (Professor, MITS Madanapalle)</p>

                    <h4>Advisory & Organizing Committee Members :</h4><br>

                    <p>Dr. C. Kamal Basha, VP-Administration</p>
                    <p>Dr. P. Ramanathan, VP-Academics</p>
                    <p>Dr. R. Thulasiram Naidu, R&D Advisor</p>
                    <p>Dr. P.Sivaiah, R&D Associate Dean</p>
                    <p>Dr. A. V. Pavan Kumar, EEE HOD</p>

                    <!-- <iframe src="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf" width="100%" height="1200" style="border:none;"></iframe>  -->
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab54">


                <div class="container">

                    <div class="heading mb-3">Contact <span>Us</span></div>

                    <div class="contact-detail">

                        <p><span>Dr. Nehru Kandasamy</span>Professor<br> Electronics and Communication Engineering <br>

                            Madanapalle Institute of Technology &amp; Science<br />
                            IEEE Senior Member<br />
                            IEEE CAS Member and Faculty Advisor of IEEE MITS CAS <br />
                            Research Fellow, National University of Singapore (2019-2022)</p>
                        </p>

                        <p><span>Phone:</span>+91-9940529189, 8571-280255; 280706</p>

                        <p><span>Email:</span>drnehruk@mits.ac.in, nehrukandasamy@ieee.org</p>

                    </div>

                </div>


            </div>

            <div class="right course-tabs-content" id="ug-tab55">
                <div class="research-box ">
                    <div class="heading mb-3">AQAR</div>

                    <div class="dcs-accordian">
                        <ul class="accordian">

                            <li>
                                <h4>AQAR 2022-23</h4>
                                <div class="text">
                                    <div class="program-list">
                                        <ul>
                                            <li><a href="#" target="_blank"><strong>AQAR 2022-23 Report</strong></a>
                                            </li>
                                            <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>AQAR
                                                        Criterion wise</strong></a> </li>

                            </li>
                    </div>
                </div>
                </li>

                <li>
                    <h4>AQAR 2021-22</h4>
                    <div class="text">
                        <div class="program-list">
                            <ul>
                                <li><a href="https://mits.ac.in/public/uploads/naac/AQAR%202021-2022.pdf"
                                        target="_blank"><strong>AQAR 2021-22 Report</strong></a></li>
                                <!-- <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>AQAR Criterion wise</strong></a>                             </li> -->

                </li>
            </div>
        </div>
        </li>

        <li>
            <h4>AQAR 2020-21</h4>
            <div class="text">
                <div class="program-list">
                    <ul>
                        <li><a href="https://mits.ac.in/public/uploads/naac/AQAR%202020-2021.pdf"
                                target="_blank"><strong>AQAR 2020-21 Report</strong></a></li>
                        <!-- <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>AQAR Criterion wise</strong></a>                             </li> -->

        </li>
    </div>
</div>
</li>

<li>
    <h4>AQAR 2019-20</h4>
    <div class="text">
        <div class="program-list">
            <ul>
                <li><a href="https://mits.ac.in/public/uploads/naac/AQAR2019-20.pdf" target="_blank"><strong>AQAR
                            2019-20 Report</strong></a></li>
                <!-- <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>AQAR Criterion wise</strong></a>                             </li> -->

</li>
</div>
</div>
</li>

<li>
    <h4>AQAR 2018-19</h4>
    <div class="text">
        <div class="program-list">
            <ul>
                <li><a href="https://mits.ac.in/public/uploads/naac/AQAR2018-19.pdf" target="_blank"><strong>AQAR
                            2018-19 Report</strong></a></li>
                <!-- <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>AQAR Criterion wise</strong></a>                             </li> -->

</li>
</div>
</div>
</li>

<li>
    <h4>AQAR 2017-18</h4>
    <div class="text">
        <div class="program-list">
            <ul>
                <li><a href="https://mits.ac.in/public/uploads/naac/AQAR2017-18.pdf" target="_blank"><strong>AQAR
                            2017-18 Report</strong></a></li>
                <!-- <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>AQAR Criterion wise</strong></a>                             </li> -->

</li>
</div>
</div>
</li>



</div>



<!-- <ul>
<li><a href="https://mits.ac.in/public/uploads/naac/AQAR%202021-2022.pdf" target="_blank"><strong>AQAR 2021-22</strong></a>
</li><li><a href="https://mits.ac.in/public/uploads/naac/AQAR%202020-2021.pdf" target="_blank"><strong>AQAR 2020-21</strong></a>
</li><li><a href="https://mits.ac.in/public/uploads/naac/AQAR2019-20.pdf" target="_blank"><strong>AQAR 2019-20</strong></a>
</li><li><a href="https://mits.ac.in/public/uploads/naac/AQAR2018-19.pdf" target="_blank"><strong>AQAR 2018-19</strong></a>
</li><li><a href="https://mits.ac.in/public/uploads/naac/AQAR2017-18.pdf" target="_blank"><strong>AQAR 2017-18</strong></a>
</li></ul> -->

</div>
<!-- minar start -->
<!-- minar end -->
</div>
<div class="right course-tabs-content" id="ug-tab56">
    <div class="research-box ">
        <div class="heading mb-3">Minutes of Meetings</div>
        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%" height="500" style="border:none;"></iframe>  -->

        <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->
        <div class="program-list">
            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/naac/IQAC%20MINUTES%20OF%20MEETING%202021%20-2022.pdf"
                            target="_blank"><strong>MoM 2021-22</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/0fde145546a6c0e9d269571626392b6d.pdf"
                            target="_blank"><strong>MoM 2020-21</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/2dba8e25c77e6c7ac33aa492458bb520.pdf"
                            target="_blank"><strong>MoM 2019-20</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/86b13e657eeba50d11452a0f0f0c54fd.pdf"
                            target="_blank"><strong>MoM 2018-19</strong></a>
                    </li>
                </ul>


            </div>
        </div>
    </div>
    <!-- minar start -->
    <!-- minar end -->
</div>
<div class="right course-tabs-content" id="ug-tab57">
    <div class="research-box ">
        <div class="heading mb-3">Audit Formats</div>
        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%" height="500" style="border:none;"></iframe>  -->

        <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->
        <div class="program-list">
            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/naac/ADMIN%20AUDIT%20FORMAT.pdf"
                            target="_blank"><strong>Admin Audit Format </strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/DEPARTMENT%20AUDIT%20FORMAT.pdf"
                            target="_blank"><strong>Department Audit Format</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/FACULTY%20AUDIT%20FORMAT.pdf"
                            target="_blank"><strong>Faculty Audit Format</strong></a>
                    </li>
                </ul>


            </div>
        </div>
    </div>
    <!-- minar start -->
    <!-- minar end -->
</div>

<div class="right course-tabs-content" id="ug-tab58">
    <div class="research-box ">
        <div class="heading mb-3">Reports</div>
        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%" height="500" style="border:none;"></iframe>  -->

        <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->
        <div class="program-list">
            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/naac/db689e5eef62bf46b6430dfdf1c0ed07.pdf"
                            target="_blank"><strong>Annual Report IQAC 2020-21 </strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/NAAC PEER TEAM REPORT.pdf"
                            target="_blank"><strong>NAAC Peer Team Report</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/NAAC Peer Team Metric wise Score Report.pdf"
                            target="_blank"><strong>Peer Team Metric wise Score Report </strong></a>
                    </li>
                </ul>

            </div>
        </div>
    </div>
    <!-- minar start -->
    <!-- minar end -->
</div>

<div class="right course-tabs-content" id="ug-tab59">
    <div class="research-box ">
        <div class="heading mb-3">Student Satisfaction Survey</div>
        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%" height="500" style="border:none;"></iframe>  -->

        <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->
        <div class="program-list">
            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/naac/Student%20Satisfaction%20Survey%202021-%202022.pdf"
                            target="_blank"><strong>Student Satisfaction Survey 2021-22 </strong></a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
    <!-- minar start -->
    <!-- minar end -->
</div>

</div>






<!-- <section class="cse-section pb-5 ">
    <div class="container">
        <div class="">
            <div class="heading mb-3">About IQAC</div>
            <p class="main-text">The institute has an Internal Quality Assurance Cell (IQAC), established as per the UGC guidelines, to realize the quality policy of the institute through continuous improvement process. The activities of IQAC and the best practices of the institute are guided by its strategic quality plan submitted at the beginning of the academic year. The IQAC Co-ordinator is part of all major committees to extend support to all the academic activities and recommends student centric core procedures. The IQAC has expressively contributed towards improving Curriculum, Academic Excellence, Teaching &amp; Learning Process, Evaluation Methods and Research atmosphere in the institution. The Cell has ensured synchronization in various activities of the institution and institutionalized good practices.</p>
<div class="heading mb-3">Functions of IQAC</div>
<p>The IQAC shall have the following functions:</p>
<div class="program-list"><ul>
<li>Development and application of quality benchmarks/parameters for the various academic and administrative activities of the Colleges;</li>
<li>Facilitating the creation of a learner-centric environment conducive for quality education and faculty maturation to adopt the required knowledge and technology for participatory teaching and learning process;</li>
<li>Arrangement for feedback responses from students, parents and other stakeholders on quality related institutional processes;</li>
<li>Dissemination of information on the various quality parameters of higher education; &bull; Organization of inter and intra institutional workshops, seminars on quality related themes and promotion of quality circles;</li>
<li>Documentation of the various programmes/activities of the College, leading to quality improvement;</li>
<li>Acting as a nodal agency of the college for coordinating quality-related activities, including adoption and dissemination of good practices;</li>
<li>Development and maintenance of institutional database through MIS for the purpose of maintaining / enhancing the institutional quality;</li>
<li>Development of the Annual Quality Assurance Report (AQAR) of the College based on the quality parameters/assessment criteria developed by the relevant quality assurance body (like NAAC, NBA, AB) in the prescribed format;</li>
<li>Bi-annual development of Quality Radars (QRs) and Ranking of Integral Unites of Colleges based on the AQAR;</li>
<li>Interaction with Student&rsquo;s Quality Assurance Cell (SQACs) in the pre and post accreditation quality assessment, sustenance and enhancement endeavours.</li>
</ul></div>
<div class="heading mb-3">IQAC Policy</div>
<div class="program-list"><ul>
<li>To realize the tenets of the institute&rsquo;s quality policy</li>
<li>To establish a quality system to improve the academic and administrative performance of the Institution.</li>
<li>To promote internalization of quality culture and institutionalization of best practices.</li>
</ul></div>
<div class="subheading">1. Role of Management</div>
<div class="program-list"><ul>
<li>The management on its part will create an environment conducive for teaching, learning, and research</li>
<li>The management will provide the infrastructure, time space, and equipment required to conduct teaching-learning and research</li>
</ul></div>
<div class="subheading">2. Role of Faculty</div>
<div class="program-list"><ul>
<li>The faculty will adhere to the standards established for teaching, research, and other academic/administrative activities.</li>
<li>The faculty will motivate, encourage, and inspire students through their capacities such as class teacher, mentor and guide.</li>
</ul></div>
<div class="subheading">3. Role of students</div>
<div class="program-list"><ul>
<li>Students would use the infrastructure, facilities, and equipment to maximise their learning and obtain appropriate placements/higher studies.</li>
<li>The students would maintain decorum of the establishment by adhering to timelines, schedules, and standards of behaviour.</li>
<li>The students would act as ambassadors for promoting the learning culture at MITS not only among the current students but also the prospective students</li>
</ul></div>
<div class="subheading">4. Role of Alumni/ Parents/ Employers</div>
<div class="program-list"><ul>
<li>The institute will maintain seamless communication links with alumni/parents/employers and seek guidance/information regarding trends/needs of the industry.</li>
<li>The institute will invite selected alumni/ employers/ parents to participate in academic/non-academic activities in order to encourage, motivate, and inspire students to take up the challenges of the world.</li>
</ul></div>
<div class="heading">Periodicity of meetings</div>
<p>The IQAC committee will meet once every quarter.</p>
        </div>
    </div> -->

@endsection