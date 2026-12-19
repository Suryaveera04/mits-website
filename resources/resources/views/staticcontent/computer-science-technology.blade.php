 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

 <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Computer Science & Technology</h1>
    </div>
    <div class="dcm">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs">                  
                    <li>
                        <a href="#tab-1" data-tab="tab-1" class="active">About</a>
                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">Under Graduate</a>
                    </li>                    
                    <li>
                        <a href="#tab-3" data-tab="tab-3">Faculty</a>
                    </li>
                    <li>
                        <a href="images/CST-labs.pdf" data-tab="tab-4" target="_blank">Lab</a>
                    </li>
                    <li>
                        <a href="#tab-5" data-tab="tab-5">Events </a>
                    </li>
                    <li>
                        <a href="#tab-8" data-tab="tab-8">Achievements</a>
                    </li>
                    <li>
                        <a href="#tab-9" data-tab="tab-9">Publications</a>
                    </li>
                    <li>
                        <a href="#tab-10" data-tab="tab-10">Survey</a>
                    </li>
                    <li>
                        <a href="#tab-11" data-tab="tab-11">Mentor & Mentee</a>
                    </li>
                    <li>
                        <a href="#tab-12" data-tab="tab-12">Remedial Class</a>
                    </li>
                    <li>
                        <a href="#tab-13" data-tab="tab-13">Downloads</a>
                    </li>
                </ul>
            </div>           
        </div>
    </div>
    <div class="cse-section tabs-content active" id="tab-1">
        <div class="container">
            <div class="dce-flex">
                <div class="left">
                    <div class="heading">About <span>Us</span> </div>
                    <div class="text">The Department of Computer Science & Technology (CST) was established in the year 2018 and plays a vital role in producing value-based professionals to cater to the ever challenging needs of technical excellence in the emerging areas of CST. The department offers one UG program with an intake of 60 students and the intake was enhanced to 180 seats in the year 2019. Department has adequate infrastructural facilities required for imparting high quality education and the department is fully structured to meet the contemporary needs of the industry. Imparting high quality education is supported by well qualified and experienced faculty members with rich academic and industry exposure, who have pursued Masters/Ph.D degree from prestigious institutions like NITs, IITs, and Central Universities within India and abroad. Seminars, Workshops, and Technical Symposia are conducted in the department to keep faculty and students updated with latest developments in various technologies.</div>
                    <div class="flex vismis text-center mt-4">
                        <div class="vision">
                            <div class="icon">
                                <img src="images/vision-icon.png" alt="">
                            </div>
                            <h2>Vision</h2>
                            <p>To become a prominent department in academic and research endeavors in the field of Computer Science and current Technologies.</p>
                        </div>
                        <div class="mission">
                            <div class="icon">
                                <img src="images/mission-icon.png" alt="">
                            </div>
                            <h2>Mission</h2>
                            <p>To Impart high quality education and competence among the students in the field of Computer Science & Technology by providing highly qualified faculty and facilities.</p>
                            <p>To produce globally promising Scientific Professionals in Computer Science & Technology who can contribute to the industry and research</p>
                            <p>To provide computer professionals to the community for mitigating the societal problems and challenges.</p>
                        </div>
                    </div>   
                </div>                   
                <div class="dce-right">                        
                    <h2 class="bg-red">E-Notice Board</h2>
                    <div class="boxr">
                        <h3>Guest Lecture</h3>
                        <p class="text">An Awareness Programme on “Succeeding at Coding Interviews” was held on 11th February 2019</p>                      
                    </div>
                    <h2 class="bg-red">Courses <a href="">View All Courses</a></h2>
                    <div class="boxr">
                        <div class="border-bottom bx">
                            <h3>B.Tech - Four year program</h3>
                            <p class="text">Computer Science & Technology</p>  
                            <a href="">Click here for PEOs &amp; PSOs <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>                                            
                    </div>
                    <h2 class="bg-red">Contact Us</h2>
                    <div class="boxr">
                        <h3>Dr. M. Sreedevi</h3>
                        <h4>Head of the Department - CST, CSIT & IT</h4>                      
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    Madanapalle Institute of Technology & Science Post Box No: 14, Kadiri Road, Angallu Madanapalle-517325, Andhra Pradesh
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone :  </span>
                                    +91-8571-280255 (Extn: 151)
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail :   </span>
                                    cst-hod@mits.ac.in
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-2">
        <div class="container">
            <div class="heading">Under <span>Graduate</span> </div>
            <div class="rearch-flex">
                <div class="left">
                    <ul class="courses-tab">
                        <li><a href="#ug-tab" data-tab="ug-tab" class="active">UG <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#cs-tab" data-tab="cs-tab">Course Syllabus <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#tb-tab" data-tab="tb-tab">Time Table<i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#tb-tab" data-tab="ac-tab">Academic Calender<i class="fa-solid fa-arrow-right-long"></i></a></li>
                    </ul>
                </div>
                <div class="right course-tabs-content active" id="ug-tab">    
                    <div class="research-box"> 
                        <div class="heading">Bachelor of Technology (B.Tech) Program</div>
                            <p>The Department has the best undergraduate program required for the IT industry. The course curriculum for the undergraduate program gives the flexibility to the students to prepare for advanced specializations. The department commits to offer a set of electives so that students can plan their academic program in advance. The course structure provides a right mix of compulsory and elective courses.</p>

                        <div class="heading">Curriculum</div>
                        <p>The B.Tech Program is divided in to two distinct parts. A student has to go through a common program called Core Curriculum. Most of the core curriculum is completed in the first four semesters. The last four semesters has a large number of professional courses, that initiates the student to topics in Computer Science & Technology. The Core Curriculum consists of a package of compulsory courses in Physics, Chemistry, Mathematics, Engineering Sciences and Technical Arts.</p>

                        <p>The Professional Curriculum consists of courses and Project Work. There are some compulsory courses, but there is a significant number of professional electives as well.</p>
                        <div class="heading">Department Information:</div>
                        <p>The Department of Computer Science & Technology (CST) was established in the year 2018 and plays a vital role in producing value-based professionals to cater to the ever challenging needs of technical excellence in the emerging areas of CST. The department offers one UG program with an intake of 60 students and the intake was enhanced to 180 seats in the year 2019.</p>
                        <div class="heading">Dept Activities:</div>
                        <p>To train up the students to increase their managerial skills on par with Industry. Conducting IT games to bring up the creative thoughts and conducting classes to improve their personality</p>
                        <div class="heading">Computer Lab:</div>
                        <p>The computer center is located in three floor circular building with centralized A/c and it is equipped with 575 P – IV systems with latest configuration and 3 servers. Internet facility is provided to all the students. Each student is provided with an independent workstation.</p>
                    </div>             
                </div>
                <div class="right course-tabs-content" id="cs-tab">    
                    <div class="research-box"> 
                        <div class="slybuss-table">
                            <div class="heading">CST - FIRST YEAR I SEMESTER - R20</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of  the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>                        
                                <tr>
                                    <td> 1</td>
                                    <td>Professional English</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Engineering Calculus</td>
                                    <td>Theory</td>
                                    <td>4</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Engineering Chemistry</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Engineering Graphics</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Programming for Problem Solving (Python)</td>
                                    <td>Theory</td>
                                    <td>3.5</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>Chemistry Laboratory</td>
                                    <td>Lab</td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>Engineering and IT Workshop</td>
                                    <td>Lab</td>
                                    <td>1.5</td>
                                </tr>
                            </table>
                        </div>
                        <div class="slybuss-table">
                            <div class="heading">First Year II Semester - R20</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>                       
                                <tr>
                                    <td>1</td>
                                    <td>Linear Algebra</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Applied Physics</td>
                                    <td>Theory</td>
                                    <td>4</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Basic Electrical Engineering</td>
                                    <td>Theory</td>
                                    <td>4</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>C Programming and Data Structures</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>English for Professional Purposes Laboratory </td>
                                    <td>Theory</td>
                                    <td>1</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>Physics Laboratory</td>
                                    <td>lab</td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>Electrical Engineering Laboratory</td>
                                    <td>lab</td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>C Programming and Data Structures Laboratory</td>
                                    <td>lab</td>
                                    <td>1.5</td>
                                </tr>
                            </table>
                        </div>
                        <div class="slybuss-table">
                            <div class="heading">Second Year I Semester - R18</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/lab</th>
                                    <th>Credits</th>
                                </tr>
                        
                                <tr>
                                    <td>1 </td>
                                    <td>Principles of Management </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>2 </td>
                                    <td>Probability Models and Statistics</td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                <tr>
                                    <td>3 </td>
                                    <td>Data Structures </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                               <tr>
                                    <td>4</td>
                                    <td>Object Oriented Programming using JAVA </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr> 												
                                <tr>
                                    <td>5 </td>
                                    <td>Database Management Systems  </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Data Structures Laboratory </td>
                                    <td>Lab </td>
                                    <td>1.5 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Object Oriented Programming Using Java Laboratory  </td>
                                    <td>Lab </td>
                                    <td>1.5 </td>
                                </tr>
                                <tr>
                                    <td>8 </td>
                                    <td>Database Management Systems Laboratory </td>
                                    <td>Lab </td>
                                    <td>1.5 </td>
                                </tr>
                                <tr>
                                    <td>9 </td>
                                    <td>Mandatory Course – I </td>
                                    <td></td>
                                    <td>0</td>
                                </tr>
                               
                            </table>
                        </div>
                        <div class="slybuss-table">
                            <div class="heading">Second Year II Semester - R18</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Economics and Financial Accounting for Engineers</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Discrete Mathematical Structures </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Life Sciences for Engineers Theory </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Digital Logic Design </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>5 </td>
                                    <td>Design and Analysis of Algorithms </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Operating Systems</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>English Communication – Listening and Speaking Laboratory </td>
                                    <td>Lab </td>
                                    <td>1.5 </td>
                                </tr>
                                <tr>
                                    <td>8 </td>
                                    <td>Design and Analysis of Algorithms Laboratory  </td>
                                    <td>Lab </td>
                                    <td>1.5 </td>
                                </tr>
                                <tr>
                                    <td>9 </td>
                                    <td>Operating Systems Laboratory</td>
                                    <td>Lab </td>
                                    <td>1.5</td>
                                </tr>		
                                <tr>
                                    <td>10</td>
                                    <td>Mandatory Course – II</td>
                                    <td> </td>
                                    <td>0</td>
                                </tr>	
                            </table>
                        </div>
                     <div class="slybuss-table">
                            <div class="heading">CST - Third YEAR I SEMESTER - R18</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Computer Organization and Architecture</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Computer Networks </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Formal Language Automata and Compiler Design </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>AI Tools, Techniques and Applications </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>5 </td>
                                    <td>Discipline Elective–I </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Open Elective -I</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Corporate Communication Laboratory </td>
                                    <td>Lab </td>
                                    <td>1</td>
                                </tr>
                                <tr>
                                    <td>8 </td>
                                    <td>Computer Networks Laboratory  </td>
                                    <td>Lab </td>
                                    <td>1.5 </td>
                                </tr>
                                <tr>
                                    <td>9 </td>
                                    <td>AI Tools, Techniques and Applications Laboratory</td>
                                    <td>Lab </td>
                                    <td>1.5</td>
                                </tr>		
                                <tr>
                                    <td>10</td>
                                    <td>Mandatory Course – III</td>
                                    <td>Theory </td>
                                    <td>0</td>
                                </tr>	
                            </table>
                        </div>
        
                     <div class="slybuss-table">
                            <div class="heading">CST - Third YEAR II SEMESTER - R18</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>English Communication -Reading and Writing</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Internet of Things </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Software Engineering </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Discipline Elective – II </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>5 </td>
                                    <td>Discipline Elective – III </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Open Elective - II</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Internet of Things Laboratory </td>
                                    <td>Lab </td>
                                    <td>1.5</td>
                                </tr>
                                <tr>
                                    <td>8 </td>
                                    <td>Software Engineering Laboratory </td>
                                    <td>Lab </td>
                                    <td>1.5 </td>
                                </tr>
                                <tr>
                                    <td>9 </td>
                                    <td>Virtual Laboratory</td>
                                    <td>Lab </td>
                                    <td>0</td>
                                </tr>		
                                <tr>
                                    <td>10</td>
                                    <td>Mandatory Course – IV</td>
                                    <td>Theory </td>
                                    <td>0</td>
                                </tr>	
                            </table>
                        </div>
                        <div class="slybuss-table">
                            <div class="heading">CSIT - Fourth YEAR I SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Web Programming</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Big Data Technologies </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Cyber Security </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Discipline Elective – II </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>5 </td>
                                    <td>Discipline Elective – III </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Open Elective – III</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Big Data & Web Programming Practicals </td>
                                    <td>Lab </td>
                                    <td>2</td>
                                </tr>
                                <tr>
                                    <td>8 </td>
                                    <td>Cyber Security Practicals</td>
                                    <td> Lab</td>
                                    <td>2</td>
                                </tr>
                                <tr>
                                    <td>9 </td>
                                    <td>Mini Project</td>
                                    <td></td>
                                    <td>0</td>
                                </tr>		
                              
                            </table>
                        </div>
                          <div class="slybuss-table">
                            <div class="heading">CSIT - Fourth YEAR II SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Discipline Elective-IV</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Open Elective-IV </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Project Work </td>
                                    <td> </td>
                                    <td>14 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Technical Seminar </td>
                                    <td> </td>
                                    <td>2 </td>
                                </tr>
                                
                            </table>
                        </div>
                         <div class="slybuss-table">
                            <div class="heading">IT - FIRST YEAR I SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Functional English</td>
                                    <td>Theory</td>
                                    <td>4</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Advanced Calculus </td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Engineering Chemistry </td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Environmental Science </td>
                                    <td>Theory </td>
                                    <td>2 </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Engineering Graphics </td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Engineering Chemistry Practicals </td>
                                    <td>Lab </td>
                                    <td>2 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Computing Practicals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                            </table>
                        </div>
                        <div class="slybuss-table">
                            <div class="heading">IT - FIRST YEAR II SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Technical Report Writing</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Linear Algebra & Complex Analysis </td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Engineering Physics </td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Computer Programming </td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Basic Electrical & Electronics Engineering </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Engineering Physics Practicals </td>
                                    <td>Lab </td>
                                    <td>2 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Computer Programming Practicals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                                  <tr>
                                    <td>8 </td>
                                    <td>Workshop Practice </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                            </table>
                        </div>
                         <div class="slybuss-table">
                            <div class="heading">IT - Second YEAR I SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Differential Equations & Laplace Transforms</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Principles of Economics </td>
                                    <td>Theory </td>
                                    <td>4 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Data Structures and Algorithms </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Object Oriented Programming </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Digital Design</td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Mathematical Foundations of Computer Science </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Audit Course –I </td>
                                    <td></td>
                                    <td> </td>
                                </tr>
                                  <tr>
                                    <td>8 </td>
                                    <td>Data Structures and Algorithms Practicals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                                 <tr>
                                    <td>9 </td>
                                    <td>Object Oriented Programming Practicals</td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                            </table>
                        </div>
                        <div class="slybuss-table">
                            <div class="heading">IT - Second YEAR II SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Probability & Statistics</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Probability & Statistics </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Database Management Systems </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Software Engineering </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Computer Architecture and Organization</td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Design and Analysis of Algorithms </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Database Management SystemsPracticals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                                  <tr>
                                    <td>8 </td>
                                    <td>Design and Analysis of Algorithms Practicals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                            </table>
                        </div>
                          <div class="slybuss-table">
                            <div class="heading">IT - Third YEAR I SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Software Testing</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Operating Systems </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Object Oriented Analysis & Design Patterns </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Information Theory and Coding </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Computer Networks</td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Open Elective -I </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Audit Course -II </td>
                                    <td></td>
                                    <td> </td>
                                </tr>
                                  <tr>
                                    <td>8 </td>
                                    <td>Operating Systems Practicals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                                 <tr>
                                    <td>9</td>
                                    <td>UML & CN Practicals</td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                            </table>
                        </div>
                         <div class="slybuss-table">
                            <div class="heading">IT - Fourth YEAR I SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Shell Programming</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>	Scripting Languages </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Network Administration </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>	Formal Languages and Automata Theory </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Discipline Elective -I</td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Open Elective -II </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Shell Programming Practicals </td>
                                    <td>Lab</td>
                                    <td> 2</td>
                                </tr>
                                  <tr>
                                    <td>8 </td>
                                    <td>Scripting Languages Practicals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                            </table>
                        </div>
                         <div class="slybuss-table">
                            <div class="heading">IT - Fourth YEAR I SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Cyber Security</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Web Technologies</td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Mobile Application Development </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Discipline Elective - II </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Discipline Elective - III</td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>6 </td>
                                    <td>Open Elective – III </td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                <tr>
                                    <td>7 </td>
                                    <td>Web Technologies Practicals </td>
                                    <td>Lab</td>
                                    <td> 2</td>
                                </tr>
                                  <tr>
                                    <td>8 </td>
                                    <td>Mobile Application Development Practicals </td>
                                    <td>Lab</td>
                                    <td>2 </td>
                                </tr>
                                 <tr>
                                    <td>9 </td>
                                    <td>Mini Project </td>
                                    <td></td>
                                    <td> </td>
                                </tr>
                            </table>
                        </div>
                        <div class="slybuss-table">
                            <div class="heading">IT - Fourth YEAR II SEMESTER - R14</div>
                            <table>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name of the Subject</th>
                                    <th>Theory/Lab</th>
                                    <th>Credits</th>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>Discipline Elective-IV</td>
                                    <td>Theory</td>
                                    <td>3</td>
                                </tr>                                                                                                  
                                <tr>
                                    <td>2 </td>
                                    <td>Open Elective-IV</td>
                                    <td>Theory </td>
                                    <td>3 </td>
                                </tr>
                                
                                <tr>
                                    <td>3 </td>
                                    <td>Project Work</td>
                                    <td> </td>
                                    <td>14 </td>
                                </tr>
                                <tr>
                                    <td>4 </td>
                                    <td>Technical Seminar </td>
                                    <td> </td>
                                    <td>2</td>
                                </tr>
                              
                            </table>
                        </div>
                    </div>     
                  
                   
                </div>
                <div class="right course-tabs-content" id="tb-tab">    
                    <div class="research-box"> 
                        <div class="time-table">
                            <div class="heading">Time Tables</div>
                            <ul>
                                <li> <a href="images/II-B.Tech-I-Sem-CST.pdf" target="_blank">B.Tech (CST) II Year 2020-21 I Sem Class Timetable</a> </li>
                                <li><a href="images/IV-year-CST-AY-2021-22-timetable-min.pdf" target="_blank">B.Tech (CST) IV Year 2021-22 I Sem Class Timetable</a></li>
                                <li><a href="images/IV-year-cSIT-AY-2021-22-Timetable-min.pdf" target="_blank">B.Tech (CSIT) IV Year 2021-22 I Sem Class Timetable</a></li>
                            </ul>
                        </div>
                    </div>             
                </div>
                <div class="right course-tabs-content" id="ac-tab">    
                    <div class="research-box"> 
                        <div class="time-table">
                            <div class="heading">Academic Docket</div>
                            <ul>
                                <li> <a href="images/Academic-Calender-2018-2019-EVEN-Semester.pdf" target="_blank">B.Tech Academic Calender 2018-2019 EVEN Semester</a> </li>
                                <li><a href="images/Academic-Calender-2018-2019-ODD-Semester.pdf" target="_blank">B.Tech Academic Calender 2018-2019 ODD Semester</a></li>
                                <li><a href="images/Academic-Calender-2019-2020-EVEN-Semester.pdf" target="_blank">B.Tech Academic Calender 2019-2020 EVEN Semester</a></li>
                                <li><a href="images/Academic-Calender-2019-2020-ODD-Semester.pdf">B.Tech Academic Calender 2019-2020 ODD Semester</a></li>
                            </ul>
                        </div>
                    </div>             
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-3">
        <div class="container">
            <div class="faculty-table">
                <div class="heading"> Faculty</div>
                <p>Department of Civil Engineering offers 4-year degree, which is established in the year 2014. The course is flexible and has been structured to meet the evolving needs of the industry. The Department is offering B.Tech - (Civil Engineering) from the academic year 2014 with an in take of 60.</p>
                <div class="subheading">Department of Computer Science & Technology</div>
                <table>
                    <tr>
                        <th >S.No</th>
                        <th>Name of  the Faculty</th>
                        <th >Designation</th>
                        <th >Qualification</th>
                        <th >H-Index (scopus)</th>
                        <th >Profile</th>
                    </tr>
                    <tr>
                        <td >1</td>
                        <td>Dr.  Basabi Chakraborty</td>
                        <td >Professor &amp; Dean</td>
                        <td >Ph.D. (Tohoku University Japan)</td>
                        <td ><a href="https://www.scopus.com/authid/detail.uri?authorId=22333246700" target="_blank">14</a></td>
                        <td ><a href="basabi-chakraborty.html" target="_blank">View Profile</a></td></tr>

                    <tr>
                        <td >2</td>
                        <td>Dr. M. Sreedevi</td>
                        <td >Professor &amp; HOD</td>
                        <td >Ph.D. (S V University)</td>
                        <td ><a href="https://www.scopus.com/authid/detail.uri?authorId=57201334144" target="_blank">0</a></td>
                        <td ><a href="sreedevi.html" target="_blank">View Profile</a></td></tr>


                    <tr>
                        <td >3</td>
                        <td>Dr. K. Dinesh</td>
                        <td >Assoc. Professor </td>
                        <td >Ph.D. (Pondicherry Central University)</td>
                        <td ><a href="https://www.scopus.com/authid/detail.uri?authorId=57196469479" target="_blank">3</a></td>
                        <td ><a href="dineshk.html" target="_blank">View Profile</a></td></tr>	

                    <tr>
                        <td >4</td>
                        <td>Dr. Rajakumar R</td>
                        <td >Assoc. Professor</td>
                        <td >Ph.D. (Pondicherry University)</td>
                        <td ><a href="https://www.scopus.com/authid/detail.uri?authorId=57193855884" target="_blank">4</a></td>
                        <td ><a href="rajkumarr.html" target="_blank">View Profile</a></td></tr>

                    <tr>
                        <td >5</td>
                        <td>Dr. S Shanthi</td>
                        <td >Sr. Asst. Professor</td>
                        <td >Ph.D. (Anna University) </td>
                        <td ><a href="#" target="_blank"></a></td>
                        <td ><a href="shanthi-s.html" target="_blank">View Profile</a></td></tr>


                    <tr>
                        <td >6</td>
                        <td>Dr. S. Padma</td>
                        <td >Asst. Professor</td>
                        <td >Ph.D. (Bharathiar University) </td>
                        <td ><a href="https://www.scopus.com/authid/detail.uri?authorId=57421746300" target="_blank">0</a></td>
                        <td ><a href="padmas.html" target="_blank">View Profile</a></td></tr>

                    <tr>
                        <td >7</td>
                        <td>Dr. R. Manikandan</td>
                        <td >Asst. Professor</td>
                        <td >Ph.D. (Annamalai University) </td>
                        <td ><a href="#" target="_blank"></a></td>
                        <td ><a href="manikandanr.html" target="_blank">View Profile</a></td></tr>

                    <tr>
                        <td >8</td>
                        <td>Dr. R. Sendhil</td>
                        <td >Asst. Professor</td>
                        <td >Ph.D. (Pondicherry University)</td>
                        <td ><a href="https://www.scopus.com/authid/detail.uri?authorId=57215668060" target="_blank">1</a></td>
                        <td ><a href="sendhil.html" target="_blank">View Profile</a></td></tr>

                    <tr>
                        <td >9</td>
                        <td>Dr. N. Praveena</td>
                        <td >Asst. Professor </td>
                        <td >Ph.D. (Pondicherry University)</td>
                        <td ><a href="" target="_blank"></a></td>
                        <td ><a href="praveenan.html" target="_blank">View Profile</a></td>
                    </tr>

                    <tr>
                        <td >10</td>
                        <td>Dr. Karthikeyan N</td>
                        <td >Asst. Professor </td>
                        <td >Ph.D.</td>
                        <td ><a href="" target="_blank"></a></td>
                        <td ><a href="karthikeyan-n.html" target="_blank">View Profile</a></td>
                    </tr>

                    <tr>
                        <td >11</td>
                        <td>Mr. N. Magesh Kumar</td>
                        <td >Asst. Professor </td>
                        <td >M.Tech., (pursuing Ph.D. in Sathyabama University)</td>
                        <td ><a href="" target="_blank"></a></td>
                        <td ><a href="mageshkumarn.html" target="_blank">View Profile</a></td></tr>

                    <tr>
                        <td >12</td>
                        <td>Mr. Sivakumar M</td>
                        <td >Asst. Professor </td>
                        <td >M.E., (Pursuing Ph.D. in Anna University)</td>
                        <td ><a href="" target="_blank"></a></td>
                        <td ><a href="sivakumar-m.html" target="_blank">View Profile</a></td></tr>

                            <tr><td >13</td>
                            <td>Mr. P Lakshmiramana </td>
                            <td >Asst. Professor </td>
                            <td >M.Tech., (Pursuing Ph.D. in GITAM University)</td>
                            <td ><a href="" target="_blank"></a></td>
                            <td ><a href="lakshmiramana-p.html" target="_blank">View Profile</a></td></tr>

                            <tr><td >14
                            </td><td>Mr. Amit Arya </td>
                            <td >Asst. Professor </td>
                            <td >M.Tech.</td>
                            <td ><a href="#" target="_blank"></a></td>
                            <td ><a href="amitarya.html" target="_blank">View Profile</a></td>
                            </tr>

                            <tr><td >15</td>
                            <td>Mr. V. Maruthi Prasad</td>
                            <td >Asst. Professor</td>
                            <td >M.E., (pursuing Ph.D. in Sathyabama University)</td>
                            <td ><a href="#" target="_blank"></a></td>
                            <td ><a href="maruthiprasad.html" target="_blank">View Profile</a></td></tr>


                            <tr><td >16
                            </td><td>Mr. Prakash N</td>
                            <td >Asst. Professor </td>
                            <td >M.Tech.</td>
                            <td ><a href="#" target="_blank"></a></td>
                            <td ><a href="prakashn.html" target="_blank">View Profile</a></td></tr>

                            <tr><td >17</td>
                            <td>Mr. V Naveen</td>
                            <td >Asst. Professor </td>
                            <td >M.Tech.</td>
                            <td ><a href="" target="_blank"></a></td>
                            <td ><a href="naveen-v.html" target="_blank">View Profile</a></td></tr>

                            <tr><td >18</td>
                                <td>Mr. M Shankar</td>
                                <td >Asst. Professor</td>
                                <td >M.E., (Pursuing Ph.D. in K S Rangasamy College of Technology, Tiruchengode) </td>
                                <td ><a href="#" target="_blank"></a></td>
                                <td ><a href="shankar-m.html" target="_blank">View Profile</a></td>
                            </tr>

                    <tr><td >19</td>
                    <td>Mr. Aravind Balakrishnan </td>
                    <td >Asst. Professor </td>
                    <td >M.E., (pursuing Ph.D. in MS University)</td>
                    <td ><a href="" target="_blank"></a></td>
                    <td ><a href="aravindbalakrishnan.html" target="_blank">View Profile</a></td>
                    </tr>

                    <tr><td >20</td>
                    <td>Mr. Soumya Ranjan Jena</td>
                    <td >Asst. Professor </td>
                    <td >M.Tech.</td>
                    <td ><a href="" target="_blank"></a></td>
                    <td ><a href="soumyaranjanjeena.html" target="_blank">View Profile</a></td></tr>

                    <tr><td >21</td>
                    <td>Mr. Srikantarao S</td>
                    <td >Asst. Professor </td>
                    <td >M.Tech.</td>
                    <td ><a href="" target="_blank"></a></td>
                    <td ><a href="srikantarao-s.html" target="_blank">View Profile</a></td></tr>

                    <tr><td >22</td>
                        <td>Mr. Serin V Simpson</td>
                        <td >Asst. Professor</td>
                        <td >M.Tech., (pursuing Ph.D in Sathyabama Institute of Science and Technology)</td>
                        <td ><a href="#" target="_blank"></a></td>
                        <td ><a href="serin-v-simpson.html" target="_blank">View Profile</a></td>
                    </tr> 


                    <tr><td >23</td>
                    <td>Mr. Abdul Jaleel D</td>
                    <td >Asst. Professor </td>
                    <td >M.E.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td ><a href="abduljaleel.html" target="_blank">View Profile</a></td></tr> 

                    <tr><td >24</td>
                    <td>Mr. Junnubabu Noorbhasha</td>
                    <td >Asst. Professor </td>
                    <td >M.Tech.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td > <a href="junnubabunoorbasha.html" target="_blank">View Profile</a></td></tr> 

                    <tr><td >25</td>
                    <td>Mr. Firoze khan Pathan</td>
                    <td >Asst. Professor </td>
                    <td >M.Tech.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td > <a href="firoze-khan-pathan.html" target="_blank">View Profile</a></td></tr>

                    <tr><td >26</td>
                    <td>Ms. Lakshmi B</td>
                    <td >Asst. Professor</td>
                    <td >M.Tech.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td ><a href="lakshmi-b.html" target="_blank">View Profile</a></td></tr>	

                    <tr><td >27</td>
                    <td>Mr. Suresh D</td>
                    <td >Asst. Professor </td>
                    <td >M.Tech.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td ><a href="sureshd.html" target="_blank">View Profile</a></td></tr>	

                    <tr><td >28</td>
                    <td>Ms. Gopika Venu</td>
                    <td >Asst. Professor</td>
                    <td >M.Tech.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td ><a href="gopika-venu.html" target="_blank">View Profile</a></td></tr>

                    <tr><td >29</td>
                    <td>Ms. G. Gowthami</td>
                    <td >Asst. Professor</td>
                    <td >M.Tech.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td ><a href="gowthami.html" target="_blank">View Profile</a></td></tr>

                    <tr><td >30</td>
                    <td>Ms. Devika C.J Nair</td>
                    <td >Asst. Professor</td>
                    <td >M.E.</td>
                    <td ><a href="#" target="_blank"></a></td>
                    <td ><a href="devika-cj-nair.html" target="_blank">View Profile</a></td></tr>
            </table>
            </div>
        </div>
    </div>
    
    <div class="cse-section tabs-content" id="tab-5">
        <div class="container">
            <div class="heading">Event</div>
        <div class="event-tabs">
                <div class="events-flex">
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img1.png" alt="">
                        </div>
                        <div class="detail">
                            <p>A Guest Lecture on "Data Science" was organized by Department of Computer Science & Technology</p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>26th March 2022.</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img2.png" alt="">
                        </div>
                        <div class="detail">
                            <p>ACM sponsored International Colloquium - Distinguished Speaker Programme on "Perspectives on Big data, Machine learning and AI" was organized by Department of Computer Science & Technology</p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i> 5th February 2022.</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img3.png" alt="">
                        </div>
                        <div class="detail">
                            <p>A Virtual Guest Lecture on "Busting Myths in writing a Technical Manuscript" was organized by Department of Computer Science & Technology </p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>14th December 2021</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img1.png" alt="">
                        </div>
                        <div class="detail">
                            <p>Science Academies' Virtual Lecture Workshop on "Scientific Computations" was organized by the Department of Computer Science & Technology</p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>8th & 9th October 2021.</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img2.png" alt="">
                        </div>
                        <div class="detail">
                            <p>One day virtual International Webinar on "An Overview of Evolutionary Multi-Objective Optimization" was organized by the Department of Computer Science and Technology </p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>17th August 2021</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img3.png" alt="">
                        </div>
                        <div class="detail">
                            <p>A National Webinar on "Changing Talent Landscape in the IT Industry" was organized by Department of Computer Science & Technology and Industry Institute Interaction Cell in collaboration with Society for Human Resource Development (SHRD)</p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>17th July 2021.</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img3.png" alt="">
                        </div>
                        <div class="detail">
                            <p>A Virtual Guest Lecture on "Optimization problems and algorithms", was organized by Department of Computer Science & Technology </p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>26th March 2021.</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img3.png" alt="">
                        </div>
                        <div class="detail">
                            <p>A National Webinar on "Cloud Computing Security" was organized by the Department of Computer Science and Technology </p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>20th July 2021.</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="event-box">
                        <div class="event-img">
                            <img src="images/event-img3.png" alt="">
                        </div>
                        <div class="detail">
                            <p>ACM sponsored International Colloquium - Distinguished Speaker Programme on "Mobile Persuasion for Health and Safety Promotion" was organized by Department of Computer Science & Technology</p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>9th June 2021.</div>
                            <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-8">
        <div class="container">
           <div class="faculty-achievment">
                <div class="heading">Faculty <span>Achievements</span></div>
                <ul>
                    <li>
                        <a href="images/Faculty-Achievement-2020-21.pdf" target="_blank">Faculty  Achievements 2020-21</a>
                    </li>
                    <li>
                        <a href="images/Faculty-Achievement-2019-20.pdf" target="_blank">Faculty  Achievements 2019-20</a>
                    </li>
                    <li>
                        <a href="images/Faculty-Achievement-2018-19.pdf" target="_blank">Faculty  Achievements 2018-19</a>
                    </li>
                </ul>
           </div>
           <div class="faculty-achievment">
                <div class="heading">Student <span>Achievements</span></div>
                <ul>
                    <li>
                        <a href="images/Student-Achievements-2020-2021.pdf" target="_blank">Student  Achievements 2020-21</a>
                    </li>
                    <li>
                        <a href="images/Student-Achievements 2019-2020.pdf" target="_blank">Student  Achievements 2019-20</a>
                    </li>
                    <li>
                        <a href="images/Student-Achievements-2018-2019.pdf" target="_blank">Student  Achievements 2018-19</a>
                    </li>
                </ul>
           </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-9">
        <div class="container">
            <div class="heading">List of Publications</div>
            <div class="publication-list">
                <ul>
                    <li>
                        <a href="images/CST-Faculty-Publications-2020-2021.pdf" target="_blank">Faculty Publications 2020-21</a>
                    </li>
                    <li>
                        <a href="images/Publications-CST-department-2019-20.pdf" target="_blank">Faculty Publications 2019-20</a>
                    </li>
                    <li>
                        <a href="images/Publications-CST-department-2018-19.pdf" target="_blank">Faculty Publications 2018-19</a>
                    </li>
                </ul>              
            </div>
            <div class="publication-list">
            <div class="heading">Conferences</div>
                <ul>
                    <li>
                        <a href="images/Conference Details-CST-department 2018-2019.pdf" target="_blank">Conferences 2018-19</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-10">
        <div class="container">
            <div class="heading">Surveys from <span>Stakeholders</span></div>
            <div class="publication-list">
                <ul>
                    <li>
                        <a href="images/2018-19-Academic-Year-Surveys-from-various-Stakeholders.pdf" target="_blank">2018-19 Academic Year Surveys from Stakeholders</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-11">
        <div class="container">
            <div class="heading">Mentoring <span>List</span></div>
            <div class="publication-list">
            <ul>
                <li><a href="images/2020-21-II-Year-Mentor-Mentee-Allocation-List-for-CST.pdf" target="_blank">2020-21 - II Year Mentor Mentee Allocation List for CST</a></li>
                <li><a href="images/2020-21-III-Year-Mentor-Mentee-Allocation-List-for-CST.pdf" target="_blank">2020-21 - III Year Mentor Mentee Allocation List for CST</a></li>
                <li><a href="images/2020-21-III-Year-Mentor-Mentee-Allocation-List-for-CSIT.pdf" target="_blank">2020-21 - III Year Mentor Mentee Allocation List for CSIT</a></li>
                <li><a href="images/2020-21-IV Year-Mentor-Mentee-Allocation-List-for-CSIT.pdf" target="_blank">2020-21 - IV Year Mentor Mentee Allocation List for CSIT</a></li>
                <li><a href="images/2020-21-IV-Year-Mentor-Mentee-Allocation-List-for-IT.pdf" target="_blank">2020-21 - IV Year Mentor Mentee Allocation List for IT</a></li>
                <li><a href="images/CST-CSIT-&-IT-Mentor-Mentee-Allocation-List-Semester-I-2019-2020.pdf" target="_blank">2019-20 - I Semester Mentor Mentee Allocation List for CST, CSIT &amp; IT</a></li>
                <li><a href="images/CST-CSIT-&-IT-Mentor-Mentee-Allocation-List-Semester-II-2019-2020.pdf" target="_blank">2019-20 - II Semester Mentor Mentee Allocation List for CST, CSIT &amp; IT</a></li>
                <br>
            </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-12">
        <div class="container">
            <div class="heading">Remedial <span>Schedule</span></div>
            <div class="publication-list">
                <div class="subheading">2019-20 Odd Semester</div>
                <ul>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-III-Year-I-Semester-2019-2020.pdf" target="_blank">B.Tech-Remedial Classes-CSIT  III Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-A-&-B-II-Year I-Semester-2019-2020.pdf" target="_blank">B.Tech-Remedial Classes-CSIT A &amp; B II Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CST-II-Year-I-Semester-2019-2020.pdf" target="_blank">B.Tech-Remedial Classes-CST  II Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-IT-III-Year-I-Semester-2019-2020.pdf" target="_blank">B.Tech-Remedial Classes-IT  III Year I Semester 2019-2020</a></li>
                </ul>
            </div>
            <div class="publication-list">
                <div class="subheading">2019-20 Even Semester</div>
                    <ul>
                        <li><a href="images/B.Tech-Remedial-Classes-CSIT-III-Year-II-Semester-2019-2020.pdf" target="_blank">B.Tech-Remedial Classes-CSIT  III Year II Semester 2019-2020</a></li>
                        <li><a href="images/B.Tech-Remedial-Classes-CSIT-A-&-B-II-Year-II-Semester-2019-2020" target="_blank">B.Tech-Remedial Classes-CSIT A &amp; B II Year II Semester 2019-2020</a></li>
                        <li><a href="images/B.Tech-Remedial-Classes-CST-II-Year II-Semester-2019-2020.pdf" target="_blank">B.Tech-Remedial Classes-CST  II Year II Semester 2019-2020</a></li>
                        <li><a href="images/B.Tech-Remedial-Classes-IT-III-Year-II-Semester-2019-2020.pdf" target="_blank">B.Tech-Remedial Classes-IT  III Year II Semester 2019-2020</a></li>
                    </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-13">
        <div class="container">
            <div class="heading">Time Tables</div>
            <div class="publication-list">
                <ul>
                    <li><a href="pdf/II-B.Tech-I-Sem-CST.pdf" target="_blank">B.Tech (CST) II Year 2020-21 I Sem Class Timetable</a></li>
                    <li><a href="pdf/IV-year-CST-AY-2021-22-Timetable-min.pdf" target="_blank">B.Tech (CST) IV Year 2021-22 I Sem Class Timetable</a></li>
                    <li><a href="pdf/IV-year-CSIT-AY-2021-22-Timetable-min.pdf" target="_blank">B.Tech (CSIT) IV Year 2021-22 I Sem Class Timetable</a></li>
                </ul>
            </div>
            <div class="subheading">Academic Regulations and Course Structure & Syllabi for B.Tech Programmes

            </div>
            <div class="time-table">
                <ul>
                    <li><a href="" target="blank">UGC-Autonomous Syllabi (R20) For B.Tech (CSE) - Cyber Security</a></li>
                    <li><a href="" target="blank">UGC-Autonomous Syllabi (R20) For B.Tech (CST) Computer Science & Technology</a></li>
                    <li><a href="" target="blank">UGC-Autonomous Syllabi (R18) For B.Tech (CST) Computer Science & Technology</a></li>
                    <li><a href="" target="blank">UGC-Autonomous Syllabi (R18) For B.Tech (CSIT) Computer Science & Information Technology</a></li>
                    <li><a href="" target="blank">UGC-Autonomous Syllabi (R14) For B.Tech (CSIT) Computer Science & Information Technology</a></li>
                    <li><a href="" target="blank">UGC-Autonomous Syllabi (R14) For B.Tech (IT) Information Technology</a></li>
                    
                </ul>
            </div>
        </div>
    </div>
    <div class="become-insturctor">
        <div class="container flex">
            <div class="cont-left">
                <h3>Like to become an instructor?</h3>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p>
            </div>
            <div class="cont-right">
              <a href="#">GET STRATED NOW</a>
            </div>  
        </div>
    </div>

@endsection 
