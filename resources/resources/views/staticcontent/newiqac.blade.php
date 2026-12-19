@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Container for the two columns */
        .two-columns {
            display: flex;
            justify-content: space-between;
            max-width: 1200px;
            /* Adjust the maximum width as needed */
            margin: 0 auto;
            /* Center the content */
        }

        /* Style for the left column (About IQAC) */
        .left-column {
            flex-basis: 48%;
            /* Adjust the percentage as needed */
            padding: 20px;
            box-sizing: border-box;
        }

        /* Style for the right column (E-Notice Board) */
        .right-column {
            flex-basis: 48%;
            /* Adjust the percentage as needed */
            padding: 20px;
            box-sizing: border-box;
        }

        /* Add additional styles for responsiveness if needed */
        .research-box {
            box-sizing: border-box;
            margin-bottom: 20px;
        }

        .right-column {
            flex-basis: 48%;
            padding: 20px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            /* Add border to the right column */
            border-radius: 5px;
            /* Optional: Add border-radius for rounded corners */
        }
    </style>

    <title>Your Page Title</title>
</head>
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>About IQAC</h1>
</div>

<!-- <div class="ex-center">
            <div class="container">
                <div class="submenu border-bottom pb-3" id="library-tabs">        
                    <ul class="d-flex flex-start">               
                                <li><a href="#ug-tab20" data-tab="ug-tab20">About IQAC 
                                <i class=""></i></a></li>
                                <li><a href="#ug-tab50" data-tab="ug-tab50">IQAC Committee <i
                                class=""></i></a></li>
                                <li><a href="#ug-tab51" data-tab="ug-tab51">Functions of IQAC <i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab52">Activities of IQAC <i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab53">QA Initiatives <i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab54">IQAC Policy <i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab55">AQAR<i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab56">Minutes of Meetings<i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab57">Audit Formats <i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab58">Annual Reports <i
                                class=""></i></a></li>
                                <li><a href="#ug-tab52" data-tab="ug-tab59">Student Satisfaction Survey <i
                                class=""></i></a></li>
                    </ul>
                </div>
            </div>
        </div> -->


<div class="cse-section tabs-content" id="tab-2">
    <div class="container">
        <div class="heading">About <span>IQAC</span> </div>
        <div class="rearch-flex mt-4">
            <div class="left">
                <ul class="courses-tab">
                    <li><a href="#ug-tab20" data-tab="ug-tab20">About IQAC <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab50" data-tab="ug-tab50">IQAC Committee <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab51" data-tab="ug-tab51">Functions of IQAC <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab52" data-tab="ug-tab52">Activities of IQAC <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab53" data-tab="ug-tab53">QA Initiatives <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab54" data-tab="ug-tab54">IQAC Policy <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab55" data-tab="ug-tab55">AQAR<i class="fa-solid fa-arrow-right-long  "></i></a>
                    </li>
                    <li><a href="#ug-tab56" data-tab="ug-tab56">Minutes of Meetings<i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab57" data-tab="ug-tab57">Audit Formats <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab58" data-tab="ug-tab58">Annual Reports <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab59" data-tab="ug-tab59">Student Satisfaction Survey <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab61" data-tab="ug-tab61">Milestones <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>

                </ul>
            </div>

            <body>
                <div class="right course-tabs-content" id="ug-tab20">
                    <div class="dce-right">
                        <h2 class="bg-red">E-Notice Board</h2>
                        <div class="boxr news-event-slide owl-carousel ">
                            <div class="item">
                                <h3>Guest Lecture</h3>
                                <p class="text">
                                <p style="text-align:justify">A Guest Lecture on "Enhancing Personality
                                    Skills in the Digital World" was organised by Department of English
                                    &
                                    Foreign Languages on 02nd November 2023.</p>
                                </p>
                            </div>
                            <div class="item">
                                <h3>World Ozone Day</h3>
                                <p class="text">
                                <p style="text-align:justify">A World Ozone Day was organised by
                                    Department
                                    of Chemistry on 16th September 2023.</p>
                                </p>
                            </div>

                        </div>


                    </div>
                    <div class="e-notic-section cse-section tabs-content active pt-2" id="tab-1">
                        <div class="container">
                            <div class="dce-flex">
                                <div class="left">

                                    <div class="sub-tab-content pt-3 active" id="sub-tab-1">
                                        <div class="heading">About <span>Us</span> </div>
                                        <div class="text">
                                            <p style="text-align:justify">In pursuance of its Action Plan for
                                                performance evaluation, assessment
                                                & accreditation & quality up-gradation of institutions of higher
                                                education, NAAC proposes that every accredited
                                                institution should establish an Internal Quality Assurance Cell (IQAC)
                                                as a post-accreditation quality sustenance measure. Since quality
                                                enhancement is a continuous
                                                process, the IQAC will become a part of the institution’s
                                                system & work towards realisation of the goals of quality enhancement &
                                                sustenance. The prime task of the IQAC is to develop a system for
                                                conscious,
                                                consistent & catalytic improvement in the overall performance of
                                                institutions. For this, during the post-accreditation period, it will
                                                channelize all
                                                efforts & measures of the institution towards promoting it's holistic
                                                academic excellence.</p>

                                            <p style="text-align:justify"> The guidelines within the following pages
                                                will direct and support Madanapalle Institute of Technology & Science
                                                (MITS) in establishing and
                                                operating the Internal Quality Assurance Cell (IQAC). The IQAC's role is
                                                the initial phase in
                                                internalizing and institutionalizing quality enhancement initiatives at
                                                MITS. Its success
                                                hinges on its ability to
                                                foster a sense of belonging and active involvement among all the
                                                institution's members. It won't
                                                function as another hierarchical structure or a mere record-keeping
                                                exercise; instead, it will
                                                serve as a facilitating and participatory voluntary entity within MITS.
                                                It possesses the
                                                potential to serve as a catalyst for enhancing quality by implementing
                                                planned interventionist
                                                strategies to address deficiencies and elevate quality, similar to the
                                                concept of "Quality
                                                Circles" in industries.
                                            </p> <br>
                                            <div class="heading mb-3">Vision </div>

                                            <div class="program-list">
                                                <ul>
                                                    <li>
                                                        <p style="text-align:justify"> To make quality the defining
                                                            element of higher education
                                                            in India through a combination of self and external quality
                                                            evaluation, promotion, and sustenance initiatives, while
                                                            simultaneously striving to
                                                            become a globally recognized research and academic
                                                            institution contributing to the technological and
                                                            socio-economic development of the nation.
                                                        </p>
                                                    </li>
                                                </ul>
                                            </div>


                                            <div class="heading mb-3">Mission</div>

                                            <div class="program-list">
                                                <ul>
                                                    <li> Conducting regular assessments and accreditation of higher
                                                        education institutions, their
                                                        units, academic programs, and projects.
                                                    </li>
                                                    <li> Fostering an academic atmosphere that enhances the quality of
                                                        teaching, learning, and
                                                        research in higher education institutions.
                                                    </li>
                                                    <li> Promoting self-evaluation, accountability, autonomy, and
                                                        innovation in higher education.
                                                    </li>
                                                    <li> Engaging in research studies, consultancy, and training
                                                        programs
                                                        related to quality
                                                        assurance.
                                                    </li>
                                                    <li> Collaborating with various stakeholders in the field of higher
                                                        education to ensure the
                                                        evaluation, promotion, and sustainability of quality standards
                                                    </li>
                                                </ul>
                                            </div>

                                            <table class="mce-item-table"
                                                style="-webkit-text-stroke-width:0px; border:1px dashed #bbbbbb; color:#000000; font-family:Verdana,Arial,Helvetica,sans-serif; font-size:11px; font-style:normal; font-variant-caps:normal; font-variant-ligatures:normal; font-weight:400; letter-spacing:normal; orphans:2; text-align:start; text-decoration-color:initial; text-decoration-style:initial; text-decoration-thickness:initial; text-transform:none; white-space:normal; widows:2; word-spacing:0px">
                                                <thead>
                                                    <tr>
                                                        <th>Course</th>
                                                        <th>Specialization</th>
                                                        <th>View</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr style="background-color: #0072d3;">
                                                        <td style="color: #ffffff; text-align: center;" width="5%">Sr.
                                                            No.</td>
                                                        <td style="color: #ffffff; text-align: center;" width="45%">
                                                            Manual /Template / Format / Guidelines</td>
                                                        <td style="color: #ffffff; text-align: center;" width="50%">
                                                            Download</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">1</td>
                                                        <td width="360"><strong>Process &amp; Quality Manual</strong>
                                                        </td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><strong> </strong>IQAC Quality
                                                                    Manual</li>
                                                                <li><strong>• </strong>Process Manual for Academic
                                                                    Planning &amp; Monitoring</li>
                                                                <li><strong>• </strong>Quality Manual for Academic
                                                                    Planning and Monitoring Committee</li>
                                                                <li><strong>• </strong>Process Manual for Slow Learners
                                                                    &amp; Advanced Learners (Identification &amp;
                                                                    Activities)</li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">2</td>
                                                        <td width="360"><strong>Academic Calendar:</strong><br />
                                                             Institute Academic Calendar<br />
                                                             Department Academic Calendar</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/3/1_Institute_Academic_Calender.xls"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Institute Academic
                                                                        Calendar </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/3/2_Department_Academic_Calendar.xls"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Department
                                                                        Academic
                                                                        Calendar </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">3</td>
                                                        <td width="360"><strong>Quality Objective Parameters</strong>
                                                        </td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/4/1_Quality_Objective_Parameters.xls"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Quality Objective
                                                                        Parameters </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">4</td>
                                                        <td width="360"><strong>Course Allocation:</strong><br />
                                                             Teaching Hour Calculation<br />
                                                             Faculty Course Choices<br />
                                                             Faculty Wise Course Allocation<br />
                                                             Class Wise Course Allocation<br />
                                                             Student Elective Choices</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/5/1_Student_Roll_Call_List.xls"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Student Roll Call
                                                                        List
                                                                    </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/5/2_Elective_Subject_Choices_by_Student.xls"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Elective Subject
                                                                        Choices by Student </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/5/3_Course_Allocation.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">Course
                                                                        Allocation </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">5</td>
                                                        <td width="360"><strong>Time Table:</strong><br />
                                                             Class Time Table<br />
                                                             Faculty Time Table<br />
                                                             Class Room Occupancy<br />
                                                             Laboratory Occupancy</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/6/1_All_Time_Tables.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">All
                                                                        Time Tables </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">6</td>
                                                        <td width="360"><strong>Bridge Course:</strong><br />
                                                             Cover Page<br />
                                                             Sample Notice<br />
                                                             Bridge Course Plan<br />
                                                             Bridge Course Attendance Record</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/7/1_Cover_Page_BridgeCourse.doc"
                                                                        target="_blank" rel="noopener noreferrer">Cover
                                                                        Page BridgeCourse </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/7/2_Sample_Notice_Bridge_Course.doc"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Notice Bridge Course </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/7/3_Sample_Notice-Bridge_Course.docx"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Notice-Bridge Course </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/7/4_Bridge_Course.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">Bridge
                                                                        Course </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">7</td>
                                                        <td width="360"><strong>Course Planning:</strong><br />
                                                             Course File Cover Page<br />
                                                             Course File Index<br />
                                                             Course Objective &amp; Outcome Detail<br />
                                                             Correlation Between CO, PSO, PO<br />
                                                             Theory Teaching Plan<br />
                                                             Practical Teaching Plan<br />
                                                             Lesson Plan &amp; Resources<br />
                                                             Rubrics / Performance Parameter for Experiments &amp;
                                                            Sample Rubrics / Performance Parameters<br />
                                                             Class Test Attendance &amp; Question Paper<br />
                                                             Slow &amp; Advanced Learner Identification<br />
                                                             Schedule of Slow Lerner Activities</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/8/1_CourseFile-CoverPage.doc"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">CourseFile-CoverPage
                                                                    </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/8/2_Index_of_Course_File.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">Index
                                                                        of Course File </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/8/3_Course_Planning.xls"
                                                                        target="_blank" rel="noopener noreferrer">Course
                                                                        Planning </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">8</td>
                                                        <td width="360"><strong>Academic Record Book (Blue
                                                                Book)</strong></td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/9/1_Cover_Page_Academic_Record_Book.doc"
                                                                        target="_blank" rel="noopener noreferrer">Cover
                                                                        Page Academic Record Book </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/9/2_Academic_Record_Book_(Blue_Book).xls"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Academic Record
                                                                        Book
                                                                        (Blue Book) </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">9</td>
                                                        <td width="360"><strong>Mentoring Scheme:</strong><br />
                                                             Mentoring Scheme-General Guidelines<br />
                                                             Guidelines and Suggestions for Mentoring Sessions<br />
                                                             List of Mentees<br />
                                                             Mentee /Student Profile<br />
                                                             Mentor-Mentee Session Attendance<br />
                                                             Mentor-Mentee Session Weekly Report<br />
                                                             Phone Call Record<br />
                                                             Student Counseling Record<br />
                                                             Improvement Status of Mentee</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/10/1_Mentoring_Scheme_-_General_Instructions.docx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Mentoring Scheme
                                                                        &#8211; General Instructions </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/10/2_Guidelines_and_Suggestions_for_Mentoring_Sessions-First_Year.docx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Guidelines and
                                                                        Suggestions for Mentoring Sessions-First Year
                                                                    </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/10/3_Guidelines_and_Suggestions_for_Mentoring_Sessions_Second_Year.docx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Guidelines and
                                                                        Suggestions for Mentoring Sessions Second Year
                                                                    </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/10/4_Guidelines_and_Suggestions_for_Mentoring_Sessions_Third_Year.docx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Guidelines and
                                                                        Suggestions for Mentoring Sessions Third Year
                                                                    </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/10/5_Guidelines_and_Suggestions_for_Mentoring_Sessions-Final_Year.docx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Guidelines and
                                                                        Suggestions for Mentoring Sessions-Final Year
                                                                    </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/10/6_Coverpage_Mentor_book(Pink_Book).doc"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Coverpage Mentor
                                                                        book(Pink Book) </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/10/7_Mentoring_Formats.xlsx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Mentoring Formats
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">10</td>
                                                        <td width="360"><strong>Course Monitoring:</strong><br />
                                                             Daily Class Conduction Record<br />
                                                             Course Monitoring (Syllabus Coverage) Record</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/11/1_Daily_Class_Conduction_Report.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">Daily
                                                                        Class Conduction Report </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/11/2_Course_Monitoring_(Syllabus_Coverage)_Record.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">Course
                                                                        Monitoring (Syllabus Coverage) Record </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">11</td>
                                                        <td width="360"><strong>CO PSO PO Attainment for Theory &amp;
                                                                Practical Course:</strong><br />
                                                             Course Objective &amp; Outcome Detail<br />
                                                             Average University Result<br />
                                                             CO Attainment through University Exam<br />
                                                             CO Attainment through Class Test for Theory<br />
                                                             CO Attainment through Continuous Assessment for
                                                            Practical<br />
                                                             CO Attainment through Course End Survey<br />
                                                             PSO &amp; PO Attainment<br />
                                                             Course End Survey</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/12/1_CO-PSO_-PO-Attainment_Formats_Theory_Course.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">CO-PSO
                                                                        -PO-Attainment Formats Theory Course </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/12/2_CO-PSO_-PO-Attainment_Formats_Practical_Course.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">CO-PSO
                                                                        -PO-Attainment Formats Practical Course </a>
                                                                </li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/12/3_CO-PSO-PO-Attainment_Formats_Both_Theory_an_Practical_Combined.xlsx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">CO-PSO-PO-Attainment
                                                                        Formats Both Theory an Practical Combined </a>
                                                                </li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/12/4_CO-PO-Attainment_Formats_First_Year.xlsx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">CO-PO-Attainment
                                                                        Formats First Year</a></li>
                                                                <li><strong>• </strong>Course End Survey</li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">12</td>
                                                        <td width="360"><strong>Stakeholder Feedback</strong>:<br />
                                                             Parent Feedback Form in English &amp; Hindi<br />
                                                             Parent Feedback Analysis<br />
                                                             Alumni Feedback Form<br />
                                                             Alumni Feedback Analysis<br />
                                                             Student Exit Survey<br />
                                                             Student Exit Survey Analysis</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/13/1_Parent_Feedback__in_Hindi_and_English.pdf"
                                                                        target="_blank" rel="noopener noreferrer">Parent
                                                                        Feedback in Hindi and English </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/13/2_Parent_Meet_Registartion_&amp;_Feedback_Analysis_Format_.xls"
                                                                        target="_blank" rel="noopener noreferrer">Parent
                                                                        Meet Registration &amp; Feedback Analysis
                                                                        Format</a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://isquareit.edu.in/NAAC/IQAC/13/Alumni Feedback Form.doc"
                                                                        target="_blank" rel="noopener noreferrer">Alumni
                                                                        Feedback Form</a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://isquareit.edu.in/NAAC/IQAC/13/Alumni_Meet Feedback_Analysis Report.xls"
                                                                        target="_blank" rel="noopener noreferrer">Alumni
                                                                        Feedback Analysis</a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://isquareit.edu.in/NAAC/IQAC/13/Sample Student Exit Survey Form.doc"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Student Exit Survey Form</a></li>
                                                                <li><strong>• </strong>For A.Y 2020-2021</li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">13</td>
                                                        <td width="360"><strong>University Result Analysis</strong></td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/14/1_Sample_University_Result_Analysis.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        University Result Analysis </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">14</td>
                                                        <td width="360"><strong>Remedial Coaching:</strong><br />
                                                             Cover Page<br />
                                                             Sample Notice<br />
                                                             List of Failure Student<br />
                                                             Remedial Coaching Attendance Record<br />
                                                             Report on Performance Improvement after Remedial Coaching
                                                        </td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/15/1_Cover_Page_Conduction_of_Remedial_Coaching.doc"
                                                                        target="_blank" rel="noopener noreferrer">Cover
                                                                        Page Conduction of Remedial Coaching </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/15/2_Sample_Notice-Format.docx"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Notice-Format </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/15/3_List_of_Of_Failure_Student.xlsx"
                                                                        target="_blank" rel="noopener noreferrer">List
                                                                        of Of Failure Student </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/15/4_Remedial_Coaching_Attandance_Reord.xlsx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Remedial Coaching
                                                                        Attandance Reord </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/15/5_Report_on_Performance_Improvement_after_Remedial_Coaching.xls"
                                                                        target="_blank" rel="noopener noreferrer">Report
                                                                        on Performance Improvement after Remedial
                                                                        Coaching </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">15</td>
                                                        <td width="360"><strong>Industrial Visit:</strong><br />
                                                             College Permission<br />
                                                             Industrial Visit Report for Staff and Students</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/16/1_College_Permission.docx"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">College Permission
                                                                    </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/16/2_Industrial_Visit_report_for_Staff_and_Students.doc"
                                                                        target="_blank"
                                                                        rel="noopener noreferrer">Industrial Visit
                                                                        report for Staff and Students </a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;" width="90">16</td>
                                                        <td width="360"><strong>Internal Exam:</strong><br />
                                                             Sample Schedule Notice<br />
                                                             Sample Mock Online Exam Schedule Notice<br />
                                                             Sample Seating Arrangement<br />
                                                             Sample Invigilation Duty Allocation for Mock Online
                                                            Examination<br />
                                                             Sample Invigilation Duty Allocation for Class Test</td>
                                                        <td width="444">
                                                            <ul>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/17/1_Sample_Exam_Schedule_Notice.doc"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Exam Schedule Notice </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/17/2_Sample_Mock_Online_Exam_Schedule_Notice.doc"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Mock Online Exam Schedule Notice </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/17/3_Sample_Seating_Arrangements.doc"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Seating Arrangements </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/17/4_Sample_Invigilation_Duty_Allocation_for_Mock_Online_Exam.doc"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Invigilation Duty Allocation for Mock Online
                                                                        Exam </a></li>
                                                                <li><strong>• </strong><a
                                                                        href="https://www.isquareit.edu.in/NAAC/IQAC/17/5_Sample_Invigilation_Duty_Allocation_for_Class_Test.doc"
                                                                        target="_blank" rel="noopener noreferrer">Sample
                                                                        Invigilation Duty Allocation for Class Test </a>
                                                                </li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>

                                    <!--dep> abouts start end-->
                                </div>

                                <div class="dce-right">
                                    <h2 class="bg-red">E-Notice Board</h2>
                                    <div class="boxr news-event-slide owl-carousel ">
                                        <div class="item">
                                            <h3>Guest Lecture</h3>
                                            <p class="text">
                                            <p style="text-align:justify">A Guest Lecture on "Enhancing Personality
                                                Skills in the Digital World" was organised by Department of English
                                                &
                                                Foreign Languages on 02nd November 2023.</p>
                                            </p>
                                        </div>
                                        <div class="item">
                                            <h3>World Ozone Day</h3>
                                            <p class="text">
                                            <p style="text-align:justify">A World Ozone Day was organised by
                                                Department
                                                of Chemistry on 16th September 2023.</p>
                                            </p>
                                        </div>

                                    </div>


                                </div>


                                <!-- <div class="two-columns"> -->

                                <!-- <div class="left-column">
                                            <div class="research-box">
                                                
                                                <div class="heading mb-3">About IQAC</div>
                                                <p style="text-align:justify">In pursuance of its Action Plan for
                                                    performance
                                                    evaluation,
                                                    assessment
                                                    & accreditation & quality up-gradation
                                                    of institutions of higher education, NAAC proposes that every
                                                    accredited institution
                                                    should
                                                    establish an Internal Quality Assurance Cell (IQAC)
                                                    as a post-accreditation quality sustenance measure. Since quality
                                                    enhancement is a
                                                    continuous
                                                    process, the IQAC will become a part of the institution’s
                                                    system & work towards realisation of the goals of quality
                                                    enhancement & sustenance.
                                                    The
                                                    prime
                                                    task of the IQAC is to develop a system for conscious,
                                                    consistent & catalytic improvement in the overall performance of
                                                    institutions. For
                                                    this,
                                                    during
                                                    the post-accreditation period, it will channelize all
                                                    efforts & measures of the institution towards promoting it's
                                                    holistic academic
                                                    excellence.</p>
                                                <p style="text-align: justify">
                                                   
                                                </p>
                                                
                                            </div>
                                        </div> -->


                                <!-- <div class="right-column">
                                            <div class="research-box">

                                                <h2 class="bg-red">E-Notice Board</h2>

                                                <br><br>
                                                <marquee behavior="scroll" direction="up" style="height:325px;">

                                                    <h5>Guest Lecture</h5>
                                                    <p style=" text-align:justify">A Guest Lecture on "Enhancing
                                                        Personality Skills in
                                                        the Digital World" was organised by Department of English &
                                                        Foreign Languages on
                                                        02nd
                                                        November 2023.</p>
                                                    <h5>World Ozone Day</h5>
                                                    <p class="text">
                                                    <p style="text-align:justify">A World Ozone Day was organised by
                                                        Department of
                                                        Chemistry on 16th September 2023.</p>
                                                    </p>
                                                    <h5>World Ozone Day</h5>
                                                    <p class="text">
                                                    <p style="text-align:justify">A World Ozone Day was organised by
                                                        Department of
                                                        Chemistry on 16th September 2023.</p>
                                                    </p>
                                                </marquee>


                                            </div>

                                        </div> -->
                                <!-- </div> -->




                                <br><br>








                            </div>
                        </div>





                        <div class="right course-tabs-content" id="ug-tab50">
                            <div class="research-box ">
                                <div class="heading mb-3">IQAC Committee</div>
                                <iframe src="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf"
                                    width="100%" height="500" style="border:none;"></iframe>



                                <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->

                                <!-- <p style="text-align:left"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></p> -->

                            </div>
                            <!-- minar start -->
                            <!-- minar end -->
                        </div>


                        <div class="right course-tabs-content" id="ug-tab51">
                            <div class="research-box ">
                                <div class="heading mb-3">Functions of IQAC</div>
                                <iframe src="https://mits.ac.in/public/uploads/naac/Functions%20of%20IQAC.pdf"
                                    width="100%" height="500" style="border:none;"></iframe>

                                <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->

                                <!-- <p style="text-align:left"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></p> -->

                            </div>
                            <!-- minar start -->
                            <!-- minar end -->
                        </div>

                        <div class="right course-tabs-content" id="ug-tab52">
                            <div class="research-box ">
                                <div class="heading mb-3">Activities of IQAC</div>
                                <iframe src="https://mits.ac.in/public/uploads/naac/Activities.pdf" width="100%"
                                    height="500" style="border:none;"></iframe>

                                <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->

                                <!-- <p style="text-align:left"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></p> -->

                            </div>
                            <!-- minar start -->
                            <!-- minar end -->
                        </div>
                        <div class="right course-tabs-content" id="ug-tab53">
                            <div class="research-box ">
                                <div class="heading mb-3">QA Initiatives</div>
                                <iframe src="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf" width="100%"
                                    height="500" style="border:none;"></iframe>

                                <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->

                                <!-- <p style="text-align:left"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></p> -->

                            </div>
                            <!-- minar start -->
                            <!-- minar end -->
                        </div>
                        <div class="right course-tabs-content" id="ug-tab54">
                            <div class="research-box ">
                                <div class="heading mb-3">IQAC Policy</div>
                                <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%"
                                    height="500" style="border:none;"></iframe>

                                <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->

                                <!-- <p style="text-align:left"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></p> -->

                            </div>
                            <!-- minar start -->
                            <!-- minar end -->
                        </div>
                        <div class="right course-tabs-content" id="ug-tab55">
                            <div class="research-box ">
                                <div class="heading mb-3">AQAR</div>
                                <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%" height="500" style="border:none;"></iframe>  -->

                                <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->



                                <div class="dcs-accordian">
                                    <ul class="accordian">


                                        <li>
                                            <h4>AQAR 2021-22</h4>
                                            <div class="text">
                                                <div class="program-list">
                                                    <ul>
                                                        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/AQAR%202021-2022.pdf" width="100%" height="700" style="border:none;"></iframe>
<iframe src="https://mits.ac.in/aqarcriteria" width="100%" height="700" style="border:none;"></iframe> -->

                                                        <li><a href="https://mits.ac.in/public/uploads/naac/AQAR%202021-2022.pdf"
                                                                target="_blank"><strong>AQAR 2021-22
                                                                    Report</strong></a>
                                                        </li>
                                                        <li><a href="https://mits.ac.in/aqarcriteria"
                                                                target="_blank"><strong>CRITERION</strong></a></li>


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
                                            <li><a href="https://mits.ac.in/aqarcriteria"
                                                    target="_blank"><strong>CRITERION</strong></a>
                                            </li>

                            </li>
                        </div>
                    </div>
                    </li>

                    <li>
                        <h4>AQAR 2019-20</h4>
                        <div class="text">
                            <div class="program-list">
                                <ul>
                                    <li><a href="https://mits.ac.in/public/uploads/naac/AQAR2019-20.pdf"
                                            target="_blank"><strong>AQAR
                                                2019-20 Report</strong></a></li>
                                    <li><a href="https://mits.ac.in/aqarcriteria"
                                            target="_blank"><strong>CRITERION</strong></a>
                                    </li>

                    </li>
                </div>
        </div>
        </li>

        <li>
            <h4>AQAR 2018-19</h4>
            <div class="text">
                <div class="program-list">
                    <ul>
                        <li><a href="https://mits.ac.in/public/uploads/naac/AQAR2018-19.pdf"
                                target="_blank"><strong>AQAR
                                    2018-19 Report</strong></a></li>
                        <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>CRITERION</strong></a>
                        </li>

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
                <li><a href="https://mits.ac.in/aqarcriteria" target="_blank"><strong>CRITERION</strong></a> </li>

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
        <div class="heading mb-3">Annual Reports</div>
        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%" height="500" style="border:none;"></iframe>  -->

        <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->
        <div class="program-list">
            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/naac/db689e5eef62bf46b6430dfdf1c0ed07.pdf"
                            target="_blank"><strong>Annual Report IQAC 2020-21 </strong></a>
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

<div class="right course-tabs-content" id="ug-tabformat">
    <div class="research-box ">

        <div class="testimonials-div">
            <div class="container">
                <div class="heading text-center"> Manual / Format / Guidelines <span></span> </div>

                <div class="heading">
                    <div class="subheading">
                        <div class="program-list">
                            <div class="faculty-table">
                                <h3 style="color:#000000; font-style:normal; text-align:start">
                                    <strong>Details of Educational Qualification:</strong>
                                </h3>

                                <table class="mce-item-table"
                                    style="-webkit-text-stroke-width:0px; border:1px dashed #bbbbbb; color:#000000; font-family:Verdana,Arial,Helvetica,sans-serif; font-size:11px; font-style:normal; font-variant-caps:normal; font-variant-ligatures:normal; font-weight:400; letter-spacing:normal; orphans:2; text-align:start; text-decoration-color:initial; text-decoration-style:initial; text-decoration-thickness:initial; text-transform:none; white-space:normal; widows:2; word-spacing:0px">
                                    <thead>
                                        <tr>
                                            <th>Course</th>
                                            <th>Specialization</th>
                                            <th>View</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr style="background-color: #0072d3;">
                                            <td style="color: #ffffff; text-align: center;" width="5%">Sr.
                                                No.</td>
                                            <td style="color: #ffffff; text-align: center;" width="45%">
                                                Manual /Template / Format / Guidelines</td>
                                            <td style="color: #ffffff; text-align: center;" width="50%">
                                                Download</td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">1</td>
                                            <td width="360"><strong>Process &amp; Quality Manual</strong>
                                            </td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><strong> </strong>IQAC Quality
                                                        Manual</li>
                                                    <li><strong>• </strong>Process Manual for Academic
                                                        Planning &amp; Monitoring</li>
                                                    <li><strong>• </strong>Quality Manual for Academic
                                                        Planning and Monitoring Committee</li>
                                                    <li><strong>• </strong>Process Manual for Slow Learners
                                                        &amp; Advanced Learners (Identification &amp;
                                                        Activities)</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">2</td>
                                            <td width="360"><strong>Academic Calendar:</strong><br />
                                                 Institute Academic Calendar<br />
                                                 Department Academic Calendar</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/3/1_Institute_Academic_Calender.xls"
                                                            target="_blank" rel="noopener noreferrer">Institute Academic
                                                            Calendar </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/3/2_Department_Academic_Calendar.xls"
                                                            target="_blank" rel="noopener noreferrer">Department
                                                            Academic
                                                            Calendar </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">3</td>
                                            <td width="360"><strong>Quality Objective Parameters</strong>
                                            </td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/4/1_Quality_Objective_Parameters.xls"
                                                            target="_blank" rel="noopener noreferrer">Quality Objective
                                                            Parameters </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">4</td>
                                            <td width="360"><strong>Course Allocation:</strong><br />
                                                 Teaching Hour Calculation<br />
                                                 Faculty Course Choices<br />
                                                 Faculty Wise Course Allocation<br />
                                                 Class Wise Course Allocation<br />
                                                 Student Elective Choices</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/5/1_Student_Roll_Call_List.xls"
                                                            target="_blank" rel="noopener noreferrer">Student Roll Call
                                                            List
                                                        </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/5/2_Elective_Subject_Choices_by_Student.xls"
                                                            target="_blank" rel="noopener noreferrer">Elective Subject
                                                            Choices by Student </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/5/3_Course_Allocation.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Course
                                                            Allocation </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">5</td>
                                            <td width="360"><strong>Time Table:</strong><br />
                                                 Class Time Table<br />
                                                 Faculty Time Table<br />
                                                 Class Room Occupancy<br />
                                                 Laboratory Occupancy</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/6/1_All_Time_Tables.xlsx"
                                                            target="_blank" rel="noopener noreferrer">All
                                                            Time Tables </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">6</td>
                                            <td width="360"><strong>Bridge Course:</strong><br />
                                                 Cover Page<br />
                                                 Sample Notice<br />
                                                 Bridge Course Plan<br />
                                                 Bridge Course Attendance Record</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/7/1_Cover_Page_BridgeCourse.doc"
                                                            target="_blank" rel="noopener noreferrer">Cover
                                                            Page BridgeCourse </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/7/2_Sample_Notice_Bridge_Course.doc"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Notice Bridge Course </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/7/3_Sample_Notice-Bridge_Course.docx"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Notice-Bridge Course </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/7/4_Bridge_Course.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Bridge
                                                            Course </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">7</td>
                                            <td width="360"><strong>Course Planning:</strong><br />
                                                 Course File Cover Page<br />
                                                 Course File Index<br />
                                                 Course Objective &amp; Outcome Detail<br />
                                                 Correlation Between CO, PSO, PO<br />
                                                 Theory Teaching Plan<br />
                                                 Practical Teaching Plan<br />
                                                 Lesson Plan &amp; Resources<br />
                                                 Rubrics / Performance Parameter for Experiments &amp;
                                                Sample Rubrics / Performance Parameters<br />
                                                 Class Test Attendance &amp; Question Paper<br />
                                                 Slow &amp; Advanced Learner Identification<br />
                                                 Schedule of Slow Lerner Activities</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/8/1_CourseFile-CoverPage.doc"
                                                            target="_blank"
                                                            rel="noopener noreferrer">CourseFile-CoverPage
                                                        </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/8/2_Index_of_Course_File.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Index
                                                            of Course File </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/8/3_Course_Planning.xls"
                                                            target="_blank" rel="noopener noreferrer">Course
                                                            Planning </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">8</td>
                                            <td width="360"><strong>Academic Record Book (Blue
                                                    Book)</strong></td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/9/1_Cover_Page_Academic_Record_Book.doc"
                                                            target="_blank" rel="noopener noreferrer">Cover
                                                            Page Academic Record Book </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/9/2_Academic_Record_Book_(Blue_Book).xls"
                                                            target="_blank" rel="noopener noreferrer">Academic Record
                                                            Book
                                                            (Blue Book) </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">9</td>
                                            <td width="360"><strong>Mentoring Scheme:</strong><br />
                                                 Mentoring Scheme-General Guidelines<br />
                                                 Guidelines and Suggestions for Mentoring Sessions<br />
                                                 List of Mentees<br />
                                                 Mentee /Student Profile<br />
                                                 Mentor-Mentee Session Attendance<br />
                                                 Mentor-Mentee Session Weekly Report<br />
                                                 Phone Call Record<br />
                                                 Student Counseling Record<br />
                                                 Improvement Status of Mentee</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/10/1_Mentoring_Scheme_-_General_Instructions.docx"
                                                            target="_blank" rel="noopener noreferrer">Mentoring Scheme
                                                            &#8211; General Instructions </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/10/2_Guidelines_and_Suggestions_for_Mentoring_Sessions-First_Year.docx"
                                                            target="_blank" rel="noopener noreferrer">Guidelines and
                                                            Suggestions for Mentoring Sessions-First Year
                                                        </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/10/3_Guidelines_and_Suggestions_for_Mentoring_Sessions_Second_Year.docx"
                                                            target="_blank" rel="noopener noreferrer">Guidelines and
                                                            Suggestions for Mentoring Sessions Second Year
                                                        </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/10/4_Guidelines_and_Suggestions_for_Mentoring_Sessions_Third_Year.docx"
                                                            target="_blank" rel="noopener noreferrer">Guidelines and
                                                            Suggestions for Mentoring Sessions Third Year
                                                        </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/10/5_Guidelines_and_Suggestions_for_Mentoring_Sessions-Final_Year.docx"
                                                            target="_blank" rel="noopener noreferrer">Guidelines and
                                                            Suggestions for Mentoring Sessions-Final Year
                                                        </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/10/6_Coverpage_Mentor_book(Pink_Book).doc"
                                                            target="_blank" rel="noopener noreferrer">Coverpage Mentor
                                                            book(Pink Book) </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/10/7_Mentoring_Formats.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Mentoring Formats
                                                        </a>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">10</td>
                                            <td width="360"><strong>Course Monitoring:</strong><br />
                                                 Daily Class Conduction Record<br />
                                                 Course Monitoring (Syllabus Coverage) Record</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/11/1_Daily_Class_Conduction_Report.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Daily
                                                            Class Conduction Report </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/11/2_Course_Monitoring_(Syllabus_Coverage)_Record.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Course
                                                            Monitoring (Syllabus Coverage) Record </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">11</td>
                                            <td width="360"><strong>CO PSO PO Attainment for Theory &amp;
                                                    Practical Course:</strong><br />
                                                 Course Objective &amp; Outcome Detail<br />
                                                 Average University Result<br />
                                                 CO Attainment through University Exam<br />
                                                 CO Attainment through Class Test for Theory<br />
                                                 CO Attainment through Continuous Assessment for
                                                Practical<br />
                                                 CO Attainment through Course End Survey<br />
                                                 PSO &amp; PO Attainment<br />
                                                 Course End Survey</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/12/1_CO-PSO_-PO-Attainment_Formats_Theory_Course.xlsx"
                                                            target="_blank" rel="noopener noreferrer">CO-PSO
                                                            -PO-Attainment Formats Theory Course </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/12/2_CO-PSO_-PO-Attainment_Formats_Practical_Course.xlsx"
                                                            target="_blank" rel="noopener noreferrer">CO-PSO
                                                            -PO-Attainment Formats Practical Course </a>
                                                    </li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/12/3_CO-PSO-PO-Attainment_Formats_Both_Theory_an_Practical_Combined.xlsx"
                                                            target="_blank"
                                                            rel="noopener noreferrer">CO-PSO-PO-Attainment
                                                            Formats Both Theory an Practical Combined </a>
                                                    </li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/12/4_CO-PO-Attainment_Formats_First_Year.xlsx"
                                                            target="_blank" rel="noopener noreferrer">CO-PO-Attainment
                                                            Formats First Year</a></li>
                                                    <li><strong>• </strong>Course End Survey</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">12</td>
                                            <td width="360"><strong>Stakeholder Feedback</strong>:<br />
                                                 Parent Feedback Form in English &amp; Hindi<br />
                                                 Parent Feedback Analysis<br />
                                                 Alumni Feedback Form<br />
                                                 Alumni Feedback Analysis<br />
                                                 Student Exit Survey<br />
                                                 Student Exit Survey Analysis</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/13/1_Parent_Feedback__in_Hindi_and_English.pdf"
                                                            target="_blank" rel="noopener noreferrer">Parent
                                                            Feedback in Hindi and English </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/13/2_Parent_Meet_Registartion_&amp;_Feedback_Analysis_Format_.xls"
                                                            target="_blank" rel="noopener noreferrer">Parent
                                                            Meet Registration &amp; Feedback Analysis
                                                            Format</a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://isquareit.edu.in/NAAC/IQAC/13/Alumni Feedback Form.doc"
                                                            target="_blank" rel="noopener noreferrer">Alumni
                                                            Feedback Form</a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://isquareit.edu.in/NAAC/IQAC/13/Alumni_Meet Feedback_Analysis Report.xls"
                                                            target="_blank" rel="noopener noreferrer">Alumni
                                                            Feedback Analysis</a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://isquareit.edu.in/NAAC/IQAC/13/Sample Student Exit Survey Form.doc"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Student Exit Survey Form</a></li>
                                                    <li><strong>• </strong>For A.Y 2020-2021</li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">13</td>
                                            <td width="360"><strong>University Result Analysis</strong></td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/14/1_Sample_University_Result_Analysis.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            University Result Analysis </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">14</td>
                                            <td width="360"><strong>Remedial Coaching:</strong><br />
                                                 Cover Page<br />
                                                 Sample Notice<br />
                                                 List of Failure Student<br />
                                                 Remedial Coaching Attendance Record<br />
                                                 Report on Performance Improvement after Remedial Coaching
                                            </td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/15/1_Cover_Page_Conduction_of_Remedial_Coaching.doc"
                                                            target="_blank" rel="noopener noreferrer">Cover
                                                            Page Conduction of Remedial Coaching </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/15/2_Sample_Notice-Format.docx"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Notice-Format </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/15/3_List_of_Of_Failure_Student.xlsx"
                                                            target="_blank" rel="noopener noreferrer">List
                                                            of Of Failure Student </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/15/4_Remedial_Coaching_Attandance_Reord.xlsx"
                                                            target="_blank" rel="noopener noreferrer">Remedial Coaching
                                                            Attandance Reord </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/15/5_Report_on_Performance_Improvement_after_Remedial_Coaching.xls"
                                                            target="_blank" rel="noopener noreferrer">Report
                                                            on Performance Improvement after Remedial
                                                            Coaching </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">15</td>
                                            <td width="360"><strong>Industrial Visit:</strong><br />
                                                 College Permission<br />
                                                 Industrial Visit Report for Staff and Students</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/16/1_College_Permission.docx"
                                                            target="_blank" rel="noopener noreferrer">College Permission
                                                        </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/16/2_Industrial_Visit_report_for_Staff_and_Students.doc"
                                                            target="_blank" rel="noopener noreferrer">Industrial Visit
                                                            report for Staff and Students </a></li>
                                                </ul>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="text-align: center;" width="90">16</td>
                                            <td width="360"><strong>Internal Exam:</strong><br />
                                                 Sample Schedule Notice<br />
                                                 Sample Mock Online Exam Schedule Notice<br />
                                                 Sample Seating Arrangement<br />
                                                 Sample Invigilation Duty Allocation for Mock Online
                                                Examination<br />
                                                 Sample Invigilation Duty Allocation for Class Test</td>
                                            <td width="444">
                                                <ul>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/17/1_Sample_Exam_Schedule_Notice.doc"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Exam Schedule Notice </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/17/2_Sample_Mock_Online_Exam_Schedule_Notice.doc"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Mock Online Exam Schedule Notice </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/17/3_Sample_Seating_Arrangements.doc"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Seating Arrangements </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/17/4_Sample_Invigilation_Duty_Allocation_for_Mock_Online_Exam.doc"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Invigilation Duty Allocation for Mock Online
                                                            Exam </a></li>
                                                    <li><strong>• </strong><a
                                                            href="https://www.isquareit.edu.in/NAAC/IQAC/17/5_Sample_Invigilation_Duty_Allocation_for_Class_Test.doc"
                                                            target="_blank" rel="noopener noreferrer">Sample
                                                            Invigilation Duty Allocation for Class Test </a>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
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