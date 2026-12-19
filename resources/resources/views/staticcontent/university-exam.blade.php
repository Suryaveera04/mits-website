@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->


    <div class="inner-banner">

        <img src="https://mits.ac.in/public/uploads/ugc/inner-banner.jpg" alt="">

        <h1> Office of Controller of Examinations (CoE)</h1>

    </div>

    <div class="ex-center">

        <div class="container">

            <div class="submenu border-bottom pb-3" id="library-tabs">

                <ul class="d-flex flex-start">

                    <li>

                        <a href="#tab-1" class="active" data-tab="tab-1">Home</a>

                    </li>

                    <li>

                        <a href="#ugc-pro" data-tab="tab-1">UG Programmes<i class="fa fa-angle-right"></i></a>

                        <ul class="dropdown-submenu">


                            <li><a href="#ugc-pro1" data-tab="ugc-pro1">Notifications</a>
                            </li>


                            <li><a href="#ugc-pro2" data-tab="ugc-pro2">Circulars</a>
                            </li>


                            <!-- <li><a href="#ugc-pro3" data-tab="ugc-pro3">Exam Time Tables</a></li> -->
                            <li><a href="#ugc-pro-download" data-tab="ugc-pro-download">Exam Time Tables

                                    <i class="fa fa-angle-right"></i>

                                </a>

                                <ul class="dropdown-submenu">


                                    <li><a href="#ugc-pro3" data-tab="ugc-pro3">Mid Term Tests </a></li>
                                    <li><a href="#ugc-proend" data-tab="ugc-proend">End Semester Exams </a></li>


                                </ul>

                            </li>


                    </li>


                    <li><a href="#ugc-pro11" data-tab="ugc-pro11">Formats Downloads (Faculty)</a>
                    </li>

                    <li><a href="#ugc-profs" data-tab="ugc-profs">Formats Downloads (Students)</a>
                    </li>
                    <li><a href="#ugdownload" data-tab="ugdownload">Downloads </a>
                    </li>

                </ul>

                </li>

                <li>
                    <a href="#pg-pro" data-tab="tab-1">PG Programmes<i class="fa fa-angle-right"></i></a>
                    <ul class="dropdown-submenu">
                        <li><a href="#pg-pro1" data-tab="pg-pro1">Notifications</a></li>
                        <li><a href="#pg-pro2" data-tab="pg-pro2">Circulars</a></li>
                        <!-- <li><a href="#pg-pro3" data-tab="pg-pro3">Exam Time Tables</a></li> -->
                        <li><a href="#ugc-pro-download" data-tab="ugc-pro-download">Exam Time Tables
                                <i class="fa fa-angle-right"></i>
                            </a>
                            <ul class="dropdown-submenu">
                                <li><a href="#pg-pro3" data-tab="pg-pro3">Mid Term Tests </a></li>
                                <li><a href="#pg-proend" data-tab="pg-proend">End Semester Exams </a></li>
                            </ul>
                        </li>

                        <li><a href="#pg-pro11" data-tab="pg-pro11">Formats Downloads (Faculty)</a></li>

                        <li><a href="#pg-profs" data-tab="pg-profs">Formats Downloads (Students)</a></li>

                        <li><a href="#pgdownload" data-tab="pgdownload">Downloads
                                <i class="fa fa-angle-right"></i>
                            </a>
                            <ul class="dropdown-submenu">
                                <li><a href="#mba-qp" data-tab="mba-qp">MBA Question Papers</a></li>
                                <li><a href="#mca-qp" data-tab="mca-qp">MCA Question Papers</a></li>
                                <li><a href="#mtech-qp" data-tab="mtech-qp">M.Tech Question Papers</a></li>
                            </ul>
                        </li>

                    </ul>


                </li>

                <!-- <li><a href="#" data-tab="pgdownload">Downloads
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <i class="fa fa-angle-right"></i>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <ul class="dropdown-submenu">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <li><a href="#mba-qp" data-tab="mba-qp">MBA Question Papers</a></li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <li><a href="#mca-qp" data-tab="mca-qp">MCA Question Papers</a></li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <li><a href="#mtech-qp" data-tab="mtech-qp">M.Tech Question Papers</a></li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </ul>
                                                                                    </li> -->

                <li><a href="#pg-pro-download" data-tab="pg-pro-download">Results
                        <i class="fa fa-angle-right"></i>
                    </a>
                    <ul class="dropdown-submenu">
                        <li><a href="https://studentportal.universitysolutions.in/" data-tab="tab-1" target="_blank">UG
                                Results</a></li>
                        <li><a href="https://studentportal.universitysolutions.in/" data-tab="tab-1" target="_blank">PG
                                Results</a></li>
                    </ul>
                </li>

                <li><a href="#pg-pro-download" data-tab="pg-pro-download">APAAR/ABC
                        <i class="fa fa-angle-right"></i>
                    </a>
                    <ul class="dropdown-submenu">
                        <li><a href="#ug-results" data-tab="ug-results1">Circulars</a></li>
                        <li><a href="#pg-results" data-tab="pg-results1">Downloads</a></li>
                    </ul>
                </li>

                <li>
                    <a href="#tab-9" data-tab="tab-9">Committee</a>
                </li>
                <li>
                    <a href="#tab-7" data-tab="tab-7">Contact Us</a>
                </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="exam-section tabs-content py-4 active" id="tab-1">

        <div class="container">

            <div class="heading mb-3" style="text-align:justify">About</div>

            <p style="text-align:justify">The office of the Controller of Examinations is vital to the University. The O/o
                CoE is responsible for the entire examination system, including preparation, scheduling, and the conduct
                of Continuous Internal Assessments and End Semester Examinations. Key functions include ensuring the
                integrity and fairness of the evaluation process, processing and publishing results, managing examination
                records, handling student grievances, and ensuring compliance with academic regulations. The O/o CoE works
                closely with various academic departments to ensure the smooth functioning of the overall examination
                process.</p>
            <br>



            <div class="heading mb-3" style="text-align:justify">Key Responsibilities</div>

            <div class="program-list">
                <ul>
                    <li style="text-align:justify">Releasing of examination related Notifications, Circulars and Time
                        Tables for all the degree programs offered by the University.</li>
                    <li style="text-align:justify">Managing the registration process for students appearing for end
                        semester examinations.</li>
                    <li style="text-align:justify">Issuing of Hall Tickets for all the eligible students.</li>
                    <li style="text-align:justify">Acquiring mid-term test and end semester question papers confidentially.
                    </li>
                    <li style="text-align:justify">Conducting continuous internal assessments and end semester examinations.
                    </li>
                    <li style="text-align:justify">Organizing the logistics for smooth and efficient conduction of
                        examinations like procuring the required stationary, identifying examination venues, allotment of
                        exam hall supervisors and systematic seating arrangements for students. </li>
                    <li style="text-align:justify">Appointment of examiners for conduction and evaluation of practical end
                        semester examinations.</li>
                    <li style="text-align:justify">Appointment of examiners for seamless conduction of spot evaluation for
                        theory based courses.</li>
                    <li style="text-align:justify">Implementing measures to prevent cheating and other forms of academic
                        dishonesty. </li>
                    <li style="text-align:justify">Ensuring the security and confidentiality of all examination materials.
                    </li>
                    <li style="text-align:justify">Compiling marks, processing results, and ensuring the accuracy and
                        integrity of the final grades.</li>
                    <li style="text-align:justify">Processing and publishing student results accurately and in a timely
                        manner.</li>
                    <li style="text-align:justify">Awarding the Class for all the students who have satisfied all the
                        academic norms.</li>
                    <li style="text-align:justify">Issue of Grade cards, Transcripts, Provisional Certificates, Degree
                        certificates, Migration certificates, and Duplicate certificates.</li>
                    <li style="text-align:justify">Issue of CGPA to percentage conversion, Medium of Instruction etc.</li>
                    <li style="text-align:justify">Maintaining detailed records of examination-related matters for audits
                        and future reference. </li>
                    <li style="text-align:justify">Acting as the central point of contact for exam-related matters,
                        including student and faculty grievances.</li>
                    <li style="text-align:justify">The O/o CoE takes organizes the Graduation Day Ceremony for the award of
                        degrees to the successful candidates.</li>
                    <li style="text-align:justify">In addition, we provide genuineness and verification services to various
                        stakeholders such as Government entities, Educational institutions, Corporate bodies, and Private
                        verification agencies.</li>
                </ul>
            </div>





        </div>

    </div>



    <!--tab- ugc program -->






    <div class="exam-section tabs-content py-4" id="ugc-pro1">

        <div class="container">

            <div class="heading mb-3">Notifications</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for -B.Tech I Year I Semester (R25) Regular End Semester  Exams January 2027.pdf"
                            target="_blank">
                            <span class="pdf-num">13.</span> Notification for B.Tech I Year I Semester (R25) Regular End
                            Semester Exams January 2027
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for -B.Tech I Year I Semester (R25) Supplementary End Semester  Exams January 2027.pdf"
                            target="_blank">
                            <span class="pdf-num">12.</span> Notification for B.Tech I Year I Semester (R25) Supplementary
                            End Semester Exams January 2027
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for -B.Tech I Year II Semester (R25) Supplementary End Semester  Exams January 2027.pdf"
                            target="_blank">
                            <span class="pdf-num">11.</span> Notification for B.Tech I Year II Semester (R25) Supplementary
                            End Semester Exams January 2027
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for BCA I Year I Semestere (R26) Regular End Semester Examinations January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">10.</span> Notification for BCA I Year I Semestere (R26) Regular End
                            Semester Examinations January 2027
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for BBA I Year I Semester (R26) Regular End Semester Examinatins January 2027.pdf"
                            target="_blank">
                            <span class="pdf-num">9.</span> Notification for BBA I Year I Semester (R26) Regular End
                            Semester Examinatins January 2027
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification - B.Tech. II Year I Semester (R25) Regular End Semester Examinations - December 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">8.</span> Notification - B.Tech. II Year I Semester (R25) Regular End
                            Semester Examinations - December 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Re-Evaluation Notification for B.Tech I-II(R25) Regular, B.Tech I-I(R25) Supplementary End Semester Examinations June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">7.</span> Re-Evaluation Notification for B.Tech I Year II Semester (R25)
                            Regular, B.Tech I Year I Semester (R25) Supplementary End Semester Examinations June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Re-Counting Notification for B.Tech I-II(R25) Regular and B.Tech I-I(R25) Supplementary End Semester Examinations June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">6.</span> Re-Counting Notification for B.Tech I Year II Semester (R25)
                            Regular and B.Tech I Year I Semester (R25) Supplementary End Semester Examinations June 2026
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for B.Tech I Year I Semester (R25) Supplementary End Semester Examinations June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">5.</span> Notification for B.Tech I Year I Semester (R25) Supplementary
                            End Semester Examinations June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for B.Tech I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">4.</span> Notification for B.Tech I Year II Semester (R25) Regular End
                            Semester Examinations June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Recounting Notification for B.Tech I year I Semester (R25) Regular End Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">3.</span> Recounting Notification for B.Tech I Year I Semester (R25)
                            Regular End Exams January 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Re-Evaluation Notification for B.Tech I Year I Semester (R25) Regular End Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span> Re-Evaluation Notification for B.Tech I Year I Semester (R25)
                            Regular End Exams January 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for B.Tech I Year I Semester (R25) Regular End Semester Examinations January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span> Notification for B.Tech I year I Semester (R25) Regular End
                            Semester Exams January 2026
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </div>






    <div class="exam-section tabs-content py-4" id="ugc-pro2">

        <div class="container">

            <div class="heading mb-3">Circulars</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Re-evaluation Results for -B.Tech I Year II Semester (R25) Regular & I Semester Supplementary End Exams June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">4.</span>Re-Evaluation Results for B.Tech I Year II Semester (R25) Regular
                            & I Semester Supplementary End Exams June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Recounting Results for -B.Tech I Year II Semester (R25) Regular End Exams June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">3.</span>Recounting Results for B.Tech I Year II Semester (R25) Regular
                            End Exams June 2026
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Results Announcement Ciruclar for -B.Tech I Year II Semester Regular & I Semester (R25) Supplementary ,MBA,MCA I Year I Semester (R25) Supplementary Exams June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span> Results Announcement Ciruclar for B.Tech I Year II Semester
                            Regular & I Semester (R25) Supplementary, MBA, MCA I Year I Semester (R25) Supplementary Exams
                            June 2026
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Re Evaluation Results for B.Tech I Year I Semester (R25) Regular End Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span> Re-Evaluation Results for B.Tech I Year I Semester (R25) Regular
                            End Exams January 2026
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="ugdownload">

        <div class="container">

            <div class="heading mb-3">Downloads</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech I year II Semester (R25) Regular & I Semester Supplementary Exams June 2026 -Questions Papers.pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span>B.Tech I Year II Semester (R25) Regular & I Semester
                            Supplementary Exams Questions Papers June 2026
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Question Papers for -B.Tech I Year I Semester (R25) Regular End Semester Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span>B.Tech I Year I Semester (R25) Regular End Semester Exams
                            Question Papers January 2026
                        </a>
                    </li>
                    <!-- <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <a href="https://mits.ac.in/public/uploads/ugc/ES_Invigilation_Substitute_Letter.docx"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        target="_blank">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <span class="pdf-num">1.</span>End Semester Examinations - Invigilation Duty Substitution Letter
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </li> -->
                    <!-- <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <a href="https://mits.ac.in/public/uploads/ugc/Circular - post pone Exam dates.pdf" target="_blank">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="pdf-num">27.</span> Circular - Post Pone Exam dates December 2023
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li> -->
                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="pgdownload">

        <div class="container">

            <div class="heading mb-3">Downloads</div>

            <div class="publication-list mb-4">



                <ul>


                    <!-- <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <a href="https://mits.ac.in/public/uploads/ugc/ES_Invigilation_Substitute_Letter.docx"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    target="_blank">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="pdf-num">1.</span>End Semester Examinations - Invigilation Duty Substitution Letter
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li> -->

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/ugc/Circular - post pone Exam dates.pdf" target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">27.</span> Circular - Post Pone Exam dates December 2023

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->

                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="ug-results">

        <div class="container">

            <div class="heading mb-3">UG Results</div>

            <div class="publication-list mb-4">



                <ul>


                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/ugc/Circular - post pone Exam dates.pdf" target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">27.</span> Circular - Post Pone Exam dates December 2023

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->

                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="mba-qp">

        <div class="container">

            <div class="heading mb-3">MBA Question Papers</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/MBA I Year I Semester (R25) Supplementary End Semester Examinations July2026.pdf"
                            target="_blank">

                            <span class="pdf-num">3.</span> MBA I Year I Semester (R25) Supplementary End Semester
                            Examinations July2026-compressed

                        </a>
                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/MBA I Year II Semester (R25) Reguar End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">2.</span> MBA I Year II Semester (R25) Reguar End Semester Examinations
                            June 2026

                        </a>
                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/MBA I Year I Semester (R25) Regular End Semester Examinations January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">1.</span> MBA I Year I Semester (R25) Regular End Semester Examinations
                            January 2026

                        </a>
                    </li>
                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="mca-qp">

        <div class="container">

            <div class="heading mb-3">MCA Question Papers</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/MCA I Year I Semester (R25) Supplementary End Semestere Examinations July 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">3.</span> MCA I Year I Semester (R25) Supplementary End Semestere
                            Examinations July 2026


                        </a>
                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/MCA I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">2.</span> MCA I Year II Semester (R25) Regular End Semester Examinations
                            June 2026


                        </a>
                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/MCA I Year I Semester (R25) Regular End Semester Examinations  January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">1.</span> MCA I Year I Semester (R25) Regular End Semester Examinations
                            January 2026


                        </a>
                    </li>
                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="mtech-qp">

        <div class="container">

            <div class="heading mb-3">M.Tech Question Papers</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech(CSE) I Year I Semester (R25) Supplementary End Semester Examinations July 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">5.</span>M.Tech (CSE) I Year I Semester (R25) Supplementary End Semester
                            Examinations July 2026


                        </a>
                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech (VLSI Design & ES) I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">4.</span>M.Tech (VLSI Design & ES) I Year II Semester (R25) Regular End
                            Semester Examinations June 2026


                        </a>
                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech (CSE) I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">3.</span> M.Tech (CSE) I Year II Semester (R25) Regular End Semester
                            Examinations June 2026


                        </a>
                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech (CSE) I Year I Semester Regular End Semester Examinations January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">2.</span> M.Tech (CSE) I Year I Semester Regular End Semester Examinations
                            January 2026


                        </a>
                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/M.Tech (VLSI  ES) I Year I Semester (R25) Regular End Semester Examinations January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">1.</span> M.Tech (VLSI ES) I Year I Semester (R25) Regular End Semester
                            Examinations January 2026


                        </a>
                    </li>
                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="ug-results1">

        <div class="container">

            <div class="heading mb-3">Circulars</div>

            <div class="publication-list mb-4">



                <ul>


                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/public/uploads/ugc/Circular - post pone Exam dates.pdf" target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <span class="pdf-num">27.</span> Circular - Post Pone Exam dates December 2023

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->

                </ul>

            </div>

        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-results">

        <div class="container">

            <div class="heading mb-3">PG Results</div>

            <div class="publication-list mb-4">



                <ul>


                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/ugc/Circular - post pone Exam dates.pdf" target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">27.</span> Circular - Post Pone Exam dates December 2023

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->

                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="pg-results1">

        <div class="container">

            <div class="heading mb-3">Downloads</div>

            <div class="publication-list mb-4">



                <ul>


                    <li>

                        <a href="assets/pdf/exam/APAAR%20ID%20Creation.pdf" target="_blank">

                            <span class="pdf-num"></span> Manual for APAAR/ABC ID Creation

                        </a>

                    </li>

                    <!-- <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/ugc/Circular - post pone Exam dates.pdf" target="_blank">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class="pdf-num">27.</span> Circular - Post Pone Exam dates December 2023
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li> -->

                </ul>

            </div>

        </div>

    </div>






    <div class="exam-section tabs-content py-4" id="ugc-pro3">

        <div class="container">

            <div class="heading mb-3">Exam Time Tables</div>

            <div class="publication-list mb-4">



                <ul>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Time Table - B.Tech. II Year I Semester - (R25) - II Mid Term Test - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>34. B.Tech II Year I Semester (R25) II Mid Term Test November 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/B. Tech II Year I Semester (R25) SEC -  I Mid Term Test -II  - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>33. B.Tech II Year I Semester (R25) SEC I Mid Term Test II November
                            2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Civil - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>32. Civil - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations November 2026


                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/CSE - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>31. CSE - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations November 2026


                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/CSE ( AI &ML ) - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>30. CSE (AI & ML) - B.Tech II Year I Semester (R25) Model
                            Laboratory
                            Examinations November 2026


                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/CSE ( AI ) - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>29.CSE (AI) - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations - November 2026


                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/CSE ( CS ) - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>28. CSE (CS) - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations November 2026


                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/CSE (DS) - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>27. CSE (DS) - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations November 2026


                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/ECE - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>26. ECE - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations
                            November 2026


                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/EEE - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>25. EEE - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations November 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/ME - B. Tech II Year I Semester (R25) Model Laboratory Examinations - November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>24. ME - B.Tech II Year I Semester (R25) Model Laboratory
                            Examinations
                            November 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/BBA I Year I Semester (R26) AEC I Mid Term Test I October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>23. BBA I Year I Semester (R26) AEC I Mid Term Test I October 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Revised BCA I Year I Semester (R26) SEC I Mid Term Test I Time Table October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>22. Revised BCA I Year I Semester (R26) SEC I Mid Term Test Time
                            Table October 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/BBA I Year I Semester (R26) I Mid Term Test Schedule October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>21. BBA I Year I Semester (R26) I Mid Term Test Schedule October
                            2026

                    </li>
                    <!-- <li>

                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/exam/BCA I Year I Semeste (R26) SEC I Mid term Test I Schedule October 2026.pdf"
                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                <span class="pdf-num"></span>20. BCA I Year I Semester (R26) SEC I Mid Term Test Schedule
                                                                                                                                                                                                                                                                                                October 2026

                                                                                                                                                                                                                                                                                        </li> -->
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/BCA I Year I Semester (R26) I Mid Term Test  Schedule October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>19. BCA I Year I Semester (R26) I Mid Term Test Schedule October
                            2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Engineering Graphics Time Table for B.Tech I Year I Semester (R25) I Mid Exams November 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>18. Engineering Graphics Time Table for B.Tech I Year I Semester
                            (R25) I Mid Exams November 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Time Table for-B.Tech I Year I Semester (R25) I Mid Exams October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>17. Time Table for B.Tech I Year I Semester (R25) I Mid Exams
                            October 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Schedule for B. Tech II Year I Semester (R25) Skill Enhancement Course - I - Mid Term Test -I September 2026-1.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>16. B. Tech II Year I Semester (R25) Skill Enhancement Course I Mid
                            Term Test I September 2026

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Time Table for-B.Tech. II Year I Semester (R25) - I Mid Term Test - September 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>15. B.Tech II Year I Semester (R25) I Mid Exams September 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/B.Tech I Year II Semester (R25) I Mid Exams June 2025 (NCC Students only).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>14. B.Tech I Year II Semester (R25) I Mid Exams June 2026 (NCC
                            Students only)
                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/B.Tech I Year II Semester (R25) II Mid Exams June 2026 (NCC Students only).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>13. B.Tech I Year II Semester (R25) II Mid Exams June 2026 (NCC
                            Students only)
                        </a>

                    </li>


                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Engineering Graphics Mid Time Table for B.Tech I year II Semester (R25) Exams June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>12. Time Table for B.Tech I Year II
                            Semester (R25) Engineering Graphics II Mid Exams June 2026

                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Model Lab Time Table for B.Tech I Year II Semester (R25) Regular Exams June 2026 (Physics Stream).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>11. Model Lab Time Table for B.Tech I Year II Semester (R25)
                            Regular
                            Exams June 2026 (Physics Stream)

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Model Lab Time Table for B.Tech I Year II Semester (R25) Regular Exams June 2026 (Chemistry Stream).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>10. Model Lab Time Table for B.Tech I Year II Semester (R25)
                            Regular
                            Exams June 2026 (Chemistry Stream)

                        </a>

                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Mid Exam Time Table for B.Tech I Year II Semester (R25) Exams June 2026-1.pdf"
                            target="_blank">
                            <span class="pdf-num">9.</span>Time Table for B.Tech I Year II Semester (R25) II Mid Exams June
                            2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Engineering Graphics Time Table for B.Tech I Year II Semester (R25) I Mid Exams April 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">8.</span> Time Table for Engineering Graphics Time Table for B.Tech I
                            Year II Semester (R25) I Mid Exams April 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Time Table for B.Tech I Year II Semester (R25) I Mid Exams April 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">7.</span> Time Table for B.Tech I year II Semester (R25) I Mid Exams
                            April 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Time Table for B.Tech I Year I Semester (R25) II Mid Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">6.</span> Time Table for B.Tech I Year I Semester (R25) II Mid Exams
                            January 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Model Lab Time Table for B.Tech I year I Semester (R25) Regular Exams Dec-Jan 2025-26 (Physics Stream).pdf"
                            target="_blank">
                            <span class="pdf-num">5.</span> Model Lab Time Table for B.Tech I year I Semester (R25) Regular
                            Exams December / January 2025-26 (Physics Stream)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Model Lab Time Table for B.Tech I year I Semester (R25) Regular Exams Dec-Jan 2025-26 (Chemistry Stream).pdf"
                            target="_blank">
                            <span class="pdf-num">4.</span> Model Lab Time Table for B.Tech I year I Semester (R25) Regular
                            Exams December / January 2025-26 (Chemistry Stream)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Engineering Graphics Time Table for B.Tech I Year I Semester (R25) II Mid Exams December-January-2025-2026.pdf"
                            target="_blank">
                            <span class="pdf-num">3.</span> Time Table for Engineering Graphics Mid Time Table for B.Tech
                            I Year I Semester
                            (R25) II Mid Exams December / January 2026
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Engineering Graphics Mid Time Table for B.Tech I Year I Semester (R25) November 2025.pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span> Engineering Graphics Mid Time Table for B.Tech I Year I Semester
                            (R25) I Mid Exams November 2025
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Time Table for-B.Tech I Year I Semester (R25) I Mid Term Exams November 2025.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span> Time Table for B.Tech I Year I Semester (R25) I Mid Term Exams
                            November 2025
                        </a>
                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/ugc/B.Tech II Year II Semester (R14) Supplementary (Last Chance ) End Semester Examinations - October 2025.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">1098.</span> B.Tech II Year II Semester (R14) Supplementary
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                (Last Chance ) End Semester Examinations October 2025

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->


                </ul>

            </div>

        </div>

    </div>






    <div class="exam-section tabs-content py-4" id="ugc-pro5">

        <div class="container">

            <div class="heading mb-3">Academic Syllabus</div>

            <div class="publication-list mb-4">



                <ul>



                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech CIVIL-R23.pdf" target="_blank">

                            <span class="pdf-num">35.</span> Course Structure &amp; Syllabi (R23) B.Tech
                            Programmes - Civil Engineering

                        </a>

                    </li>


                </ul>

            </div>

        </div>

    </div>






    <div class="exam-section tabs-content py-4" id="ugc-pro6">

        <div class="container">

            <div class="heading mb-3">Academic calendars</div>

            <div class="publication-list mb-4">



                <ul>



                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/UGC-Autonomous Academic Calendar 2025-26 For B.Tech II Year I &amp; II Semesters.pdf"
                            target="_blank">

                            <span class="pdf-num">63.</span> UGC-Autonomous Academic Calendar 2025-26 For B.Tech
                            II Year I &amp; II Semesters

                        </a>

                    </li>



                </ul>

            </div>

        </div>

    </div>






    <div class="exam-section tabs-content py-4" id="ugc-pro8">

        <div class="container">

            <div class="heading mb-3">Academic Regulations</div>

            <div class="publication-list mb-4">



                <ul>



                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/B.Tech R23 Regulations.pdf" target="_blank">

                            <span class="pdf-num">3.</span> Academic Regulations R23

                        </a>

                    </li>


                </ul>

            </div>

        </div>

    </div>






    <div class="exam-section tabs-content py-4" id="ugc-pro10">

        <div class="container">

            <div class="heading mb-3">Formats Downloads (Students)</div>

            <div class="publication-list mb-4">



                <ul>



                    <li>

                        <a href="https://mits.ac.in/public/uploads/ugc/B. Tech II Year II Semester (R23) End Semester Examinations Applications.rar"
                            target="_blank">

                            <span class="pdf-num">116.</span> B.Tech II Year II Semester (R23) End Semester
                            Examinations Applications

                        </a>

                    </li>



                </ul>

            </div>

        </div>

    </div>






    <div class="exam-section tabs-content py-4" id="ugc-pro11">

        <div class="container">

            <div class="heading mb-3">Formats Downloads (Faculty)</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/ES_Invigilation_Substitute_Letter.docx"
                            target="_blank">
                            <span class="pdf-num">1.</span>End Semester Examinations - Invigilation Duty Substitution Letter
                        </a>
                    </li>




                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="ugc-profs">

        <div class="container">

            <div class="heading mb-3">Formats Downloads (Students)</div>

            <div class="publication-list mb-4">

                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Recounting-MITS DTBU_Application.pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span>Recounting Application form
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Re Valuation-MITS DTBU_Application Form.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span>Re-Evaluation Applicaton Form
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="pg-profs">

        <div class="container">

            <div class="heading mb-3">Formats Downloads (Students)</div>

            <div class="publication-list mb-4">

                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Recounting-MITS DTBU_Application.pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span>Recounting Application form
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Re Valuation-MITS DTBU_Application Form.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span>Re-Evaluation Applicaton Form
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </div>




    <div class="exam-section tabs-content py-4" id="ugc-proend">

        <div class="container">

            <div class="heading mb-3">End Semester Exams</div>

            <div class="publication-list mb-4">

                <ul>


                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Time Table - B.Tech. II Year I Semester - (R25) - Regular End Semester Examinations - December 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>10. B.Tech II Year I Semester (R25) Regular End Semester
                            Examinations December 2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Time Table for-B.Tech I Year I Semester (R25) Supplementary End Practical Exams June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>9. B.Tech I Year I Semester (R25) Supplementary End Practical Exams
                            June 2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Revised Time Table for B.Tech I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>8. Revised Time Table for B.Tech I Year II Semester (R25) Regular
                            End Semester
                            Exams June
                            2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/B.Tech I Year I Semester (R25) Supplementary End Semester Exams June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>7. B.Tech I Year I Semester (R25) Supplementary End Semester Exams
                            June 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/End Semester Practical Exams for B.Tech I Year II Semester (R25) Regular Exams June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>6. B.Tech I Year II Semester (R25) End Semester Practical Regular
                            Exams June 2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Engineering Graphics Time Table for B.Tech I Year I Semester (R25) Regular End Exams January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num"></span>5. Engineering Graphics Time Table for B.Tech I Year I Semester
                            (R25)
                            Regular End Exams January 2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Time Table for B.Tech I Year I Semester (R25) Regular End Exams January 2026 (Chemistry Stream).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>4. Time Table for B.Tech I Year I Semester (R25) Regular End
                            Exams
                            January 2026 (Chemistry Stream)

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/Time Table for B.Tech I Year I Semester (R25) Regular End Exams January 2026 (Physics Stream).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>3. Time Table for B.Tech I Year I Semester (R25) Regular End
                            Exams January 2026 (Physics Stream)

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/B.Tech I Year I Semester (R25) Regular End Semester Practical Exams January 2026(Chemistry Stream).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>2. B.Tech I Year I Semester (R25) Regular End Semester Practical
                            Exams January 2026 (Chemistry Stream)

                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/exam/B.Tech I Year I Semester (R25) Regular End Semester Practical Exams January 2026(Physics Stream).pdf"
                            target="_blank">

                            <span class="pdf-num"></span>1. B.Tech I Year I Semester (R25) Regular End Semester Practical
                            Exams January 2026 (Physics Stream)

                        </a>

                    </li>


                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <a href="https://mits.ac.in/public/uploads/ugc/UG_Ext_Lab_Award Format_R23.xlsx"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="pdf-num">16.</span> UG External Lab Award Format - R23

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li> -->



                </ul>

            </div>

        </div>

    </div>




    <!--ugc-download pdf-->




    <div class="exam-section tabs-content py-4" id="ugc-pro-download1">

        <div class="container">

            <div class="heading mb-3">B.Tech Autonomous Question Papers</div>

            <div class="publication-list mb-4">





                <ul>

                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/ugc/B. Tech II Year II Semester (R23) Regular End Semester Examnations Question Papers - June 2025.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">136.</span> B. Tech II Year II Semester (R23) Regular End
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Semester Examnations Question Papers June 2025

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->



                </ul>

            </div>



        </div>

    </div>


    <!-- ugc end--->



    <!--tab- post program -->


    <div class="exam-section tabs-content py-4" id="pg-pro1">

        <div class="container">

            <div class="heading mb-3">Notifications</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MCA II Year I Semester (R25) Regular End Semeste Examinations December 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">19.</span>Notification for MCA II Year I Semester (R25) Regular End
                            Semeste Examinations December 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for M.Tech II Year I Semester (R25) Regular End Semester Examinations December 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">18.</span>Notification for M.Tech II Year I Semester (R25) Regular End
                            Semester Examinations December 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MBA II Year I Semester (R25) Regular End Semester Examinations December 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">17.</span>Notification for MBA II Year I Semester (R25) Regular End
                            Semester Examinations December 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Re-Counting Notification for MBA, MCA I-I(R25) Supplementary End Semester Examinations July 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">16.</span>Re-Counting Notification for MBA, MCA I Year I Semester (R25)
                            Supplementary End Semester Examinations July 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Re-Evaluation Notification for MBA, MCA I-I(R25) Supplementary End Semester Examinations  July 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">15.</span>Re-Evaluation Notification for MBA, MCA I Year I Semester (R25)
                            Supplementary End Semester Examinations July 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Recounting Notification for MBA I-I,I-II,II-I(R22), MBA I-I, I-II, II-I(R24), MCA II-I(R22), MCA I-I, I-II, II-I(R24) Supplementary End Semester Exams June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">14.</span>Recounting Notification for MBA I-I,I-II,II-I (R22), MBA I-I,
                            I-II, II-I (R24), MCA II-I (R22), MCA I-I, I-II, II-I (R24) Supplementary End Semester Exams
                            June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Re-Evaluation Notification for MBA, MCA, M.Tech I Year II Semester (R25) Regular and M.Tech I-I(R25) Supplementary End Exams June_July 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">13.</span>Re-Evaluation Notification For MBA, MCA, M.Tech I Year II
                            Semester (R25) Regular End Exams June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Recounting Notification for MBA, MCA, M.Tech I Year II Semester (R25) Regular and M.Tech I-I(R25) Supplementary End Semester Exams June_July 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">12.</span>Recounting Notification for MBA, MCA, M.Tech I Year II Semester
                            (R25) Regular End Semester Exams June 2026
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for M.Tech I Year I Semester (R25) Supplementary End Semester Examinations June 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">11.</span>Notification for M.Tech I Year I Semester (R25) Supplementary
                            End
                            Semester Examinations June 2026 (For 2025 Admitted batch Only)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for M.Tech I Year II Semester (R25) Regular End Semester Examination June 2026 (For 2025 admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">10.</span>Notification for M.Tech I Year II Semester (R25) Regular End
                            Semester Examination June 2026 (For 2025 Admitted batch Only)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MBA I Year I Semester (R25) Supplementary End Semester Examinations June 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">9.</span>Notification for MBA I Year I Semester (R25) Supplementary End
                            Semester Examinations June 2026 (For 2025 Admitted batch Only)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MBA I Year II Semester (R25) Regular End Semester Examinations June 2026 (For 2025 Admitted batch) .pdf"
                            target="_blank">
                            <span class="pdf-num">8.</span>Notification for MBA I Year II Semester (R25) Regular End
                            Semester Examinations June 2026 (For 2025 Admitted batch Only)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MCA I Year I Semester (R25) Supplementary End Semester Examinations June 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">7.</span>Notification for MCA I Year I Semester (R25) Supplementary End
                            Semester Examinations June 2026 (For 2025 Admitted batch Only)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MCA I Year II Semester (R25) Regular End Semester Examination June 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">6.</span>Notification for MCA I Year II Semester (R25) Regular End
                            Semester Examinations June 2026 (For 2025 Admitted batch Only)
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Recounting Notification for M.Tech,MBA,MCA I year I Semester (R25) Regular End Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">5.</span>Recounting Notification for M.Tech, MBA, MCA I Year I Semester
                            (R25) Regular End Exams January 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Re-Evaluation Notification for M.Tech,MBA,MCA I Year I Semester (R25) Regular End Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">4.</span>Re-Evaluation Notification for M.Tech, MBA, MCA I Year I Semester
                            (R25) Regular End Exams January 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for M.Tech I Year I Semester (R25) Regular End Semester Examinations January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">3.</span>M.Tech I Year I Semester (R25) Regular End Semester Examinations
                            January 2026 (2025 Admitted batch)
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MBA I Year I Semester (R25) Regular End Semester Examinations January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span>MBA I Year I Semester (R25) Regular End Semester Examinations
                            January 2026 (For 2025 Admitted batch)
                        </a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/files/Notification for MCA I Year I Semester (R25) Regular End Semester Examinations January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span>MCA I Year I Semester (R25) Regular End Semester Examinations
                            January 2026 (For 2025 Admitted batch)
                        </a>
                    </li>
                </ul>

            </div>



        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro2">

        <div class="container">

            <div class="heading mb-3">Circulars</div>

            <div class="publication-list mb-4">



                <ul>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Re Evaluation Results for MCA, M.Tech I Year II Semester (R25) Regular End Semester Exams June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">4.</span>Re-Evaluation Results for MCA, M.Tech I Year II Semester (R25)
                            Regular End Semester Exams June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Results Announcement Ciruclar for -B.Tech I Year II Semester Regular & I Semester (R25) Supplementary ,MBA,MCA I Year I Semester (R25) Supplementary Exams June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">3.</span> Results Announcement Ciruclar for B.Tech I Year II Semester
                            Regular & I Semester (R25) Supplementary, MBA, MCA I Year I Semester (R25) Supplementary Exams
                            June 2026
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Result Announcement Circular June 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">2.</span>Result Announcement Circular for M.Tech, M.B.A & M.C.A. I Year II
                            Semester (R25) Regular End Semester Examinations June 2025 & <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            M.Tech I
                            Year I Semester (R25)
                            Supplementary End Semester Examinations June 2025
                        </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Re Evaluation Results for M.Tech,MCA I Year I Semester (R25) Regular End Exams January 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span>Re-Evaluation Results for M.Tech, MCA I Year I Semester (R25)
                            Regular End Exams January 2026
                        </a>
                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/Circular-Revised dates of Postponement of B.Tech and MBA End Semester &amp; Mid Term Examinations March 2023.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">27.</span> Circular-Postponement of B.Tech , MBA End Semester
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                &amp; Mid Term Examinations March 2023

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->


                </ul>

            </div>



        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro3">

        <div class="container">

            <div class="heading mb-3">Exam Time Tables</div>

            <div class="publication-list mb-4">



                <ul>
                    <!-- <li>

                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/MBA 1 Year 1 Semester (R24) 1 Mid - Term Test Schedule October - 2026.pdf"
                                                                                                                                                                                                                                                target="_blank">
                                                                                                                                                                                                                                                <span class="pdf-num">30.</span> MBA 1 Year 1 Semester (R24) 1 Mid Term Test Schedule October
                                                                                                                                                                                                                                                2026
                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                        </li>
                                                                                                                                                                                                                                        <li>

                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/MCA 1 Year I Semester (R24) Mid - Term Test Schedule October - 2026.pdf"
                                                                                                                                                                                                                                                target="_blank">
                                                                                                                                                                                                                                                <span class="pdf-num">29.</span> MCA 1 Year I Semester (R24) Mid Term Test Schedule October 2026
                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                        </li> -->
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech I Year I Semester (CSE-AI &ML) SEC I Mid Term Test I Schedule December 2026 .pdf"
                            target="_blank">
                            <span class="pdf-num">34.</span> M.Tech I Year I Semester (CSE-AI &ML) SEC I Mid Term Test I
                            Schedule December 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech I Year I Semester (R25) I Mid Term Test Schedule November 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">33.</span> M.Tech I Year I Semester (R25) I Mid Term Test Schedule
                            November 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech I Year I Semester (R25) I Mid Term Test Schedule November 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">33.</span> M.Tech I Year I Semester (R25) I Mid Term Test Schedule
                            November 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech I Year I Semester (R25) SEC I Mid Term Test I Schedule November 2026 .pdf"
                            target="_blank">
                            <span class="pdf-num">32.</span> M.Tech I Year I Semester (R25) SEC I Mid Term Test I Schedule
                            November 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year I Semester (R25) I Mid Term Test Schedule November 2026 (For 2026 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">31.</span> MBA I Year I Semester (R25) I Mid Term Test Schedule November
                            2026 (For 2026 Admitted batch)
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year I Semester (R25) I Mid Term Test Schedule November 2026 (For 2026 Admitted batch).pdf"
                            target="_blank">
                            <span class="pdf-num">30.</span> MCA I Year I Semester (R25) I Mid Term Test Schedule November
                            2026 (For 2026 Admitted batch)
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year I Semester (R25) SEC I Mid Term Test I Schedule November 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">29.</span> MBA I Year I Semester (R25) SEC I Mid Term Test I Schedule
                            November 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech(VES) II Year I Semester (R25) SEC III Mid Term Test I Time Table October 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">28.</span> M.Tech (VES) II Year I Semester (R25) SEC III Mid Term Test I
                            Time Table October 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech (CSE) II Year I Semester (R25) SEC III Mid Term Test I Schedule October 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">27.</span> M. Tech (CSE) II Year I Semester SEC Mid Term Test I Time Table
                            October 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA II Year I Semester (R25) SEC III Mid Term Test I Schedule October 2026.pdf"
                            target="_blank">
                            <span class="pdf-num">26.</span> MCA II Year I Semester (R25) SEC III Mid Term Test I Schedule
                            October 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M. Tech II Year I Semester (R25) I Mid Term Test Schedule October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">25.</span> M. Tech II Year I Semester (R25) I Mid Term Test Schedule
                            October 2026


                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA II Year I Semester (R25) I Mid Term Test Schedule October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">25.</span> MBA II Year I Semester (R25) I Mid Term Test Schedule October
                            2026


                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA II Year I Semester (R25) I Mid Term Schedule October 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">24.</span> MCA II Year I Semester (R25) I Mid Term Schedule October 2026


                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech I Year II Semester (R25) SEC II Mid Term Test -II Schedule June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">23.</span> M.Tech I Year II Semester (R25) SEC II Mid Term Test-II
                            Schedule June 2026


                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year II Semester SEC-II  Mid Term Test-II Schedule June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">22.</span> MCA I Year II Semester SEC-II Mid Term Test-II Schedule June
                            2026


                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year II Semester (R25) SEC II Mid Term Test Schedule June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">21.</span> MBA I Year II Semester (R25) SEC II Mid Term Test Schedule June
                            2026


                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year II Semester (R25) II Mid Term Test Schedule June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">21.</span>MBA I Year II Semester (R25) II Mid Term Test Schedule June 2026


                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year II Semester (R25) II Mid Term Test Schedule June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">20.</span>MCA I Year II Semester (R25) II Mid Term Test Schedule June 2026


                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M. Tech I Year II Semester (R25) II Mid Term Test Schedule June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">19.</span>M. Tech I Year II Semester (R25) II Mid Term Test Schedule June
                            2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year II Semester (R25) SEC-II Mid Term Test -I Schedule April 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">18.</span>MBA I Year II Semester (R25) SEC-II Mid Term Test -I Schedule
                            April 2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year II Semester (R25) SEC-II Mid Term Test-I Schedule April 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">17.</span>MCA I Year II Semester (R25) SEC-II Mid Term Test-I Schedule
                            April 2026

                        </a>

                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/M.Tech-(VLSI & ES) I Year II Semester (R25) SEC II I Mid Exam Schedule April 2026.pdf"
                            target="_blank"><span class="pdf-num">16.</span>M.Tech (VLSI & ES) I Year II Semester (R25)
                            SEC-II I Mid Exam Schedule April 2026
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/M.Tech (CSE) I Year II Semester (R25) SEC-II, Mid Term Test -I Schedule April 2026.pdf"
                            target="_blank"><span class="pdf-num">15.</span>M.Tech (CSE) I Year II Semester (R25) SEC-II I
                            Mid
                            Term Test Schedule April 2026
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/M.Tech (CSE & VES) I Year II Semester (R25) I Mid Term Test Schedule  April 2026.pdf"
                            target="_blank"><span class="pdf-num">14.</span>M.Tech (CSE & VES) I Year II Semester (R25) I
                            Mid Term Test Schedule April 2026
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/MBA I Year II Semester (R25) I Mid Term Test Schedule  April 2026.pdf"
                            target="_blank"><span class="pdf-num">13.</span>MBA I Year II Semester (R25) I Mid Term Test
                            Schedule April 2026
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/MCA I Year II Semester (R25) I Mid Term Test Schedule April 2026.pdf"
                            target="_blank"><span class="pdf-num">12.</span>MCA I Year II Semester (R25) I Mid Term Test
                            Schedule April 2026
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/M.Tech I Year I Semester (R25) II Mid Term Test Schedule January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank"><span class="pdf-num">11.</span>M.Tech I Year I Semester (R25) II Mid Term Test
                            Schedule January 2026 (For 2025 Admitted batch)
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/MBA I Year I Semester (R25)  II Mid Term Test Schedule January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank"><span class="pdf-num">10.</span>MBA I Year I Semester (R25) II Mid Term Test
                            Schedule January 2026 (For 2025 Admitted batch)
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/MCA I Year I Semester (R25) II Mid Term Test Schedule January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank"><span class="pdf-num">9.</span>MCA I Year I Semester (R25) II Mid Term Test
                            Schedule January 2026 (For 2025 Admitted batch)
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/M.Tech I-I(R25) SEC-I Mid Term Test -II Schedule December_January  2025 -26 .pdf"
                            target="_blank"><span class="pdf-num">8.</span> M.Tech I Year I Semester (R25) SEC-I Mid Term
                            Test II Schedule December / January 2025-26
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/ugc/MBA I Year I Semester (R25)  SEC- I  Mid Term Test -II Schedule January 2026.pdf"
                            target="_blank"><span class="pdf-num">7.</span> MBA I Year I Semester (R25) SEC-I Mid Term Test
                            II Schedule January 2026
                        </a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/files/MCA I Year I Semester SEC-I Mid Term Test II Schedule December 2025.pdf"
                            target="_blank"><span class="pdf-num">6.</span> MCA I Year I Semester SEC-I Mid Term Test II
                            Schedule December 2025
                        </a>
                    </li>

                    <li><a href="https://mits.ac.in/public/uploads/files/M.Tech (CSE, VES) I Year I Semester SEC-I Mid- I Term Test Schedule November 2025.pdf"
                            target="_blank"><span class="pdf-num">5.</span> M.Tech (CSE, VES) I Year I Semester SEC-I I Mid
                            Term Test Schedule November 2025
                        </a>
                    </li>

                    <li><a href="https://mits.ac.in/public/uploads/files/MBA I Year I Semester SEC-I Mid- I Term Test Schedule November 2025.pdf"
                            target="_blank"><span class="pdf-num">4.</span> MBA I Year I Semester SEC-I I Mid Term Test
                            Schedule 2025
                        </a>
                    </li>

                    <li><a href="https://mits.ac.in/public/uploads/files/MCA I Year I Semester SEC-I Mid Term Test -I Schedule November 2025.pdf"
                            target="_blank"><span class="pdf-num">3.</span> MCA I Year I Semester SEC-I Mid Term Test I
                            Schedule November 2025
                        </a>
                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year I Semester  I Mid Term Test Schedule November 2025.pdf"
                            target="_blank">

                            <span class="pdf-num">3.</span> MCA I Year I Semester I Mid Term Test Schedule November 2025

                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year I Semester  I Mid  Term Test Schedule November 2025.pdf"
                            target="_blank">

                            <span class="pdf-num">2.</span> MBA I Year I Semester I Mid Term Test Schedule November 2025

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech (CSE, VES) I Year I Semester I Mid Term Test Schedule November 2025.pdf"
                            target="_blank">

                            <span class="pdf-num">1.</span> M.Tech (CSE, VES) I Year I Semester I Mid Term Test Schedule
                            November 2025

                        </a>

                    </li>




                </ul>

            </div>



        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="pg-proend">

        <div class="container">

            <div class="heading mb-3">End Semester Exams</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year I Semester (R25) Supplementary Practical End Semester Examinations Schedule July 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">19.</span>MCA I Year I Semester (R25) Supplementary Practical End Semester
                            Examinations Schedule July 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year I Semester (R25) Supplementary Practical End Semester Examinations Schedule July 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">18.</span>MBA I Year I Semester (R25) Supplementary Practical End Semester
                            Examinations Schedule July 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/Revised Time Table - MCA I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">17.</span>Revised Time Table for MCA I Year II Semester (R25) Regular End
                            Semester Examinations June 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/Revised Time Table - MCA I Year I Semester (R25) Supplementary End Semester Examinations July 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">16.</span>Revised Time Table for MCA I Year I Semester (R25) Supplementary
                            End Semester Examinations July 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/Revised Time Table - MBA I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">15.</span>Revised Time Table for MBA I Year II Semester (R25) Regular End
                            Semester Examinations June 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/Revised Time Table - MBA I Year I Semester (R25) Supplementary End Semester Examinations July 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">14.</span>Revised Time Table for MBA I Year I Semester (R25) Supplementary
                            End Semester Examinations July 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/Revised Time Table - M.Tech I Year II Semester (R25) Regular End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">13.</span>Revised Time Table for M.Tech I Year II Semester (R25) Regular
                            End Semester Examinations June 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/Revised Time Table - M.Tech I Year I Semester (R25) Supplementary End Semester Examinations July 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">12.</span>Revised Time Table for M.Tech I Year I Semester (R25)
                            Supplementary End Semester Examinations July 2026
                        </a>

                    </li>



                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech (CSE) I Year II Semester (R25) Regular Practical End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">11.</span>M.Tech (CSE) I Year II Semester (R25) Regular Practical End
                            Semester Examinations June 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech (VLSI & Embedded Systems) I Year II Semester (R25) Regular Practical End Semester Examinations June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">10.</span>M.Tech (VLSI & Embedded Systems) I Year II Semester (R25)
                            Regular Practical End Semester Examinations June 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year II Semester (R25) Regular Practical End Semester Examinations Schedule  June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">9.</span>MCA I Year II Semester (R25) Regular Practical End Semester
                            Examinations Schedule June 2026
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year II Semester (R25) Regular Practical End Semester Examinations Schedule June 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">8.</span>MBA I Year II Semester (R25) Regular Practical End Semester
                            Examinations Schedule June 2026
                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech I Year I Semester (R25) Regular End Semester Examinations January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">

                            <span class="pdf-num">7.</span>M.Tech I Year I Semester (R25) Regular End Semester Examinations
                            January 2026 (For 2025 Admitted batch)
                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year I Semester (R25) Regular End Semester Examinations January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">

                            <span class="pdf-num">6.</span>MBA I Year I Semester (R25) Regular End Semester Examinations
                            January 2026 (For 2025 Admitted batch)

                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA I Year I Semester (R25) Regular End Semester Examinations January 2026 (For 2025 Admitted batch).pdf"
                            target="_blank">

                            <span class="pdf-num">5.</span>MCA I Year I Semester (R25) Regular End Semester Examinations
                            January 2026 (For 2025 Admitted batch)

                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech (CSE) I Year I Semester (R25) Regular End Semester Practical Exams January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">4.</span>M.Tech (CSE) I Year I Semester (R25) Regular End Semester
                            Practical Exams January 2026

                        </a>

                    </li>
                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/M.Tech (VLSI Design & Embedded Systems ) (R25) Regular End Semester Practical Exams January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">3.</span>M.Tech (VLSI Design & Embedded Systems ) (R25) Regular End
                            Semester Practical Exams January 2026

                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA I Year I Semester (R25) Regular End Semester Practical Exams January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">2.</span>MBA I Year I Semester (R25) Regular End Semester Practical Exams
                            January 2026

                        </a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MCA  I Year I Semester (R25) Regular End Semester Practical Exams  January 2026.pdf"
                            target="_blank">

                            <span class="pdf-num">1.</span>MCA I Year I Semester (R25) Regular End Semester Practical Exams
                            January 2026

                        </a>

                    </li>
                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/548bf25b37cffe2b78cd6f5202411ba5.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">14.</span> UGC-Autonomous Syllabi (R24) For M.Tech (CSE)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->



                </ul>

            </div>



        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro5">

        <div class="container">

            <div class="heading mb-3">Academic Syllabus</div>

            <div class="publication-list mb-4">



                <ul>


                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>
                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/548bf25b37cffe2b78cd6f5202411ba5.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">14.</span> UGC-Autonomous Syllabi (R24) For M.Tech (CSE)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->



                </ul>

            </div>



        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro6">

        <div class="container">

            <div class="heading mb-3">Academic Calendars</div>

            <div class="publication-list mb-4">



                <ul>


                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>
                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/M.Tech II Year I &amp; II Semester AC 2025-26.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">74.</span> M.Tech II Year I &amp; II Semesters 2025-2026 (2024
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Admitted Batch)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->



                </ul>

            </div>



        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro9">

        <div class="container">

            <div class="heading mb-3">Academic Regulations</div>

            <div class="publication-list mb-4">



                <ul>



                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/MBA_R24_Regulation.pdf" target="_blank">

                            <span class="pdf-num">23.</span> Academic Regulations R24 For M.B.A.

                        </a>

                    </li>


                    <li>

                        <a href="https://mits.ac.in/public/uploads/files/7824b52b8cca123305b74af9734ade55.pdf"
                            target="_blank">

                            <span class="pdf-num">22.</span> Academic Regulations R24 For M.C.A.

                        </a>

                    </li>

                </ul>

            </div>



        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro10">

        <div class="container">

            <div class="heading mb-3">Formats Downloads (Students)</div>

            <div class="publication-list mb-4">



                <ul>

                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/MBA I Year II Semester (R24) Regular End Semester Application Form (For 2024 Admitted batch).pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">50.</span> MBA I Year II Semester (R24) Regular End Semester
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Application Form (For 2024 Admitted batch)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->



                </ul>

            </div>



        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro11">

        <div class="container">

            <div class="heading mb-3">Formats Downloads (Faculty)</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/ES_Invigilation_Substitute_Letter.docx"
                            target="_blank">
                            <span class="pdf-num">1.</span>End Semester Examinations - Invigilation Duty Substitution Letter
                        </a>
                    </li>

                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <a href="https://mits.ac.in/public/uploads/exam/Invigilation Duty_Substitute.docx" target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="pdf-num"></span> Invigilation Duty Substitute Letter

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li> -->
                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <a href="https://mits.ac.in/public/uploads/files/Invigilation Duty_Substitute.docx" target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="pdf-num">9.</span> Invigilation Duty Substitute Letter

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </li> -->


                </ul>

            </div>



        </div>

    </div>


    <!--pg-download pdf-->


    <div class="exam-section tabs-content py-4" id="pg-pro-download1">

        <div class="container">

            <div class="heading mb-3">MBA Question Papers</div>

            <div class="publication-list mb-4">



                <ul>
                    <li>

                        <a href="#" target="_blank">

                            <span class="pdf-num"></span> Will be Updated Shortly

                        </a>

                    </li>

                    <!-- 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/public/uploads/files/MBA II Year I Semester (R22) Supplementary End Semester Examinations July 2025 (For 2022 &amp;2023 Admitted batch).pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class="pdf-num">107.</span> MBA II Year I Semester (R22) Supplementary End
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Semester Examinations July 2025 (For 2022 &amp; 2023 Admitted batch)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li> -->



                </ul>

            </div>

        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro-download2">

        <div class="container">

            <div class="heading mb-3">MCA Question Papers</div>

            <div class="publication-list mb-4">



                <ul>



                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/public/uploads/files/MCA II Year I Semester (R22) Supplementary End Semester Examinations July 2025 (For 2022 &amp;2023 admitted batch).pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class="pdf-num">105.</span> MCA II Year I Semester (R22) Supplementary End
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Semester Examinations July 2025 (For 2022 &amp; 2023 admitted batch)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li> -->




                </ul>

            </div>

        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro-download3">

        <div class="container">

            <div class="heading mb-3">Direct 2nd Year MCA Question Papers</div>

            <div class="publication-list mb-4">



                <ul>



                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/public/uploads/files/MCA (2 Years) I Year II Semester (R18) Supplementary End Semester Examinations July 2022.pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class="pdf-num">48.</span> MCA (2 Years) I Year II Semester (R18)
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Supplementary End Semester Examinations July 2022

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li> -->




                </ul>

            </div>

        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="pg-pro-download7">

        <div class="container">

            <div class="heading mb-3">M.Tech Question Papers</div>

            <div class="publication-list mb-4">



                <ul>



                    <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <a href="https://mits.ac.in/public/uploads/files/M.Tech (CSE) I Year I Semester  (R24) Regular End Semester Examinations March 2025 (For 2024 Admitted batch).pdf"
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            target="_blank">

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class="pdf-num">23.</span> M.Tech (CSE) I Year I Semester (R24) Regular End
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            Semester Examinations March 2025 (For 2024 Admitted batch)

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </a>

                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </li> -->







                </ul>

            </div>

        </div>

    </div>


    <!--pg end--->

    <div class="exam-section tabs-content py-4" id="tab-4">

        <div class="container">

            <!-- <div class="heading mb-3">Academic Bank of Credits (ABC)</div> -->

            <iframe src="https://mits.ac.in/results" width="100%" height="500" style="border:none;">
            </iframe>

        </div>

    </div>


    <div class="exam-section tabs-content py-4" id="tab-3">

        <div class="container">

            <!-- <div class="heading mb-3">Academic Bank of Credits (ABC)</div> -->

            <iframe src="https://mits.ac.in/abc" width="100%" height="500" style="border:none;">
            </iframe>

        </div>

    </div>



    <div class="exam-section tabs-content py-4" id="tab-9">

        <div class="container">

            <div class="heading mb-3"><span>Committee </span></div>

            <div class="publication-list mb-4">



                <ul>

                    <li>
                        <a href="https://mits.ac.in/public/uploads/ugc/Office Order No - 60 - Constitution of Examination Committee.pdf"
                            target="_blank">
                            <span class="pdf-num">1.</span> Office Order - Constitution of Examination Committee
                        </a>
                    </li>

                </ul>

            </div>

        </div>

    </div>

    <div class="exam-section tabs-content py-4" id="tab-7">

        <div class="container">

            <div class="heading mb-3">Contact <span>Us</span></div>

            <div class="contact-detail">

                <p><span>Dr. Sai Kumar.V</span>Controller of Examinations</p>

                <p>
                <p><b>Madanapalle Institute of Technology & Science</b><br>
                    Deemed to be University <br>Madanapalle-Kadiri Road <br>
                    kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>
                </p>

                <p><span>Phone:</span>+91-8571-280255; 280706</p>

                <p><span>Email:</span>coeu@mits.ac.in</p>

            </div>

        </div>

    </div>










    </html>



@endsection