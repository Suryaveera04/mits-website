 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1> Welcome to MITS Exam Portal</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3" id="library-tabs">        
                <ul class="d-flex flex-start">               
                    <li>
                        <a href="#tab-1" class="active" data-tab="tab-1">Home</a>
                    </li>
                    <li>
                        <a href="pdf/hand-book-ug-&-pg-examination-process.pdf" data-tab="tab-2" target="_blank">Examination Process</a>
                    </li>
                     <li>
                        <a href="pdf/Nominal Rolls-last 5 Years.pdf" data-tab="tab-3" target="_blank">Student Rolls</a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="pdf/nominal-rolls-last-5-years.pdf" data-tab="tab-3">Student Rolls</a>-->
                    <!--</li>-->
                     <li>
                        <a href="#ugc-pro" data-tab="ugc-pro">UG Programmes</a>
                            <ul class="dropdown-submenu">
							    <li><a href="#ugc-pro" data-tab="ugc-pro">Notifications</a></li>
							    <li><a href="#ugc-pro-download" data-tab="ugc-pro-download">Downloads<i class="fa fa-angle-right"></i></a>
                                    <ul class="dropdown-submenu">
    								    <li><a href="#ugc-pro-download" data-tab="ugc-pro-download">B.Tech Question Papers  </a></li>
                                    </ul>
								</li> 
                          </ul>
                    </li>
                     <li>
                        <a href="#pg-pro" data-tab="pg-pro">PG Programmes</a>
                        <ul class="dropdown-submenu">
						     <li><a href="#pg-pro" data-tab="pg-pro">Notifications</a></li>
						     <li><a href="#pg-pro-download" data-tab="pg-pro-download">Downloads<i class="fa fa-angle-right"></i></a>
								 <ul class="dropdown-submenu">
    								 <li><a href="#pg-pro-download" data-tab="pg-pro-download">Formats Downloads (Faculty)</a></li>
    								 <li><a href="pgd1.html">MBA Question Papers</a></li>
    								 <li><a href="pgd2.html">MCA Question Papers</a></li>
    								 <li><a href="pgd3.html">Direct 2nd Year MCA Question Papers</a></li>
    								 <li><a href="pgd4.html">M.Tech Question Papers</a></li>
								 </ul>
							</li>
						</ul>
                    </li>
                    <!--  <li>-->
                    <!--    <a href="#tab-6" data-tab="tab-6">Event calendar</a>-->
                    <!--</li>-->
                    <li>
                        <a href="#tab-7" data-tab="tab-7">Contact Us</a>
                    </li>            
                </ul>
            </div>
        </div>
    </div>
    <div class="exam-section tabs-content active" id="tab-1">
        <div class="container">
            <div class="heading">What is Autonomy?</div>
           <p>Autonomy may be defined as a functional status given to the Institutions, by the University Grants Commission (UGC) by giving greater flexibility towards purely academic development for up-liftment of academic standards and excellence.</p>
           <div class="heading">Benefits of Autonomy</div>
            <h4>An Autonomous Institution carries a prestigious image for the students and the teachers.</h4>
            
                <ol class=""> 
        			<li>It can determine and prescribe its own courses of study and syllabi, restructure and redesign the courses to suit local needs</li>
                    <li>It can also offer need based short term courses for the benefit of the students  </li>
                    <li>It can use modern tools of educational technology to achieve higher standards and greater creativity</li>
                    <li>It can also promote healthy practices such as community service, extension activities, projects for the benefit of the society at large</li>
                    <li>It can award the degrees on behalf of the university by providing more academic and operative freedom to function better with credibility</li>
                </ol>
            
            
            <h4>In Brief, Autonomy reflects:</h4>
           
                <ol class=""> 

					<li>Efforts for Excellence in academic performances</li>

                    <li>Capability of self-governance and</li>

                    <li>Enhancement in the quality of education.</li>
                </ol>
            
            
            <h4>The major stake holders of an autonomous institution are:</h4>
			<ol class=""> 
				<li>Faculty</li>
                <li>Students</li>
                <li>Parent/Guardian</li>
                <li>Alumni</li>
                <li>Local community</li>
            </ol>
        </div>        
    </div>
    
    <!--tab- ugc program -->
     <div class="exam-section tabs-content" id="ugc-pro">
        <div class="container">
            <div class="heading">Notifications</div>
                <div class="publication-list">
                    <ul>
                        <li><a href="pdf/II-B.Tech-I-Sem-CST.pdf" target="_blank">B.Tech (CST) II Year 2020-21 I Sem Class Timetable</a></li>
                        <li><a href="pdf/IV-year-CST-AY-2021-22-Timetable-min.pdf" target="_blank">B.Tech (CST) IV Year 2021-22 I Sem Class Timetable</a></li>
                        <li><a href="pdf/IV-year-CSIT-AY-2021-22-Timetable-min.pdf" target="_blank">B.Tech (CSIT) IV Year 2021-22 I Sem Class Timetable</a></li>
                    </ul>
                </div>
        </div>
    </div>
    <!--ugc-download pdf-->
     <div class="exam-section tabs-content" id="ugc-pro-download">
        <div class="container">
            <div class="heading">B.Tech Question Papers Download</div>
                <div class="publication-list">
                    <ul>
                        <li><a href="pdf/II-B.Tech-I-Sem-CST.pdf" target="_blank">B.Tech Question Papers</a></li>
                    </ul>
                </div>
             
        </div>
    </div>
    <!-ugc end--->
    
     <!--tab- post program -->
     <div class="exam-section tabs-content" id="pg-pro">
        <div class="container">
            <div class="heading">Notifications</div>
                <div class="publication-list">
                    <ul>
                        <li><a href="pdf/II-B.Tech-I-Sem-CST.pdf" target="_blank">B.Tech (CST) II Year 2020-21 I Sem Class Timetable</a></li>
                        <li><a href="pdf/IV-year-CST-AY-2021-22-Timetable-min.pdf" target="_blank">B.Tech (CST) IV Year 2021-22 I Sem Class Timetable</a></li>
                        <li><a href="pdf/IV-year-CSIT-AY-2021-22-Timetable-min.pdf" target="_blank">B.Tech (CSIT) IV Year 2021-22 I Sem Class Timetable</a></li>
                    </ul>
                </div>
            
        </div>
    </div>
    <!--pg-download pdf-->
     <div class="exam-section tabs-content" id="pg-pro-download">
        <div class="container">
            <div class="heading">Formats Downloads (Faculty)</div>
                <div class="publication-list">
                    <ul>
                        <li><a href="pdf/II-B.Tech-I-Sem-CST.pdf" target="_blank">Formats Downloads (Faculty)</a></li>
                    </ul>
                </div>
            
        </div>
    </div>
    <!-pg end--->
    
    <div class="exam-section tabs-content" id="tab-7">
        <div class="container">
            <div class="heading">Contact <span>Us</span></div>
            <div class="contact-detail">
                <p><span>Dr. G. Harinath Gowd</span> Controller of Examinations</p>
                <p> Madanapalle Institute of Technology & Science
                    Post Box No: 14, Kadiri Road, Angallu
                    Madanapalle-517325, Chittoor Dist, Andhra Pradesh</p>
                <p><span>Phone:</span>+91-8571-280255; 280706 (Extn : 119)</p>
                <p><span>Email:</span>coe@mits.ac.in</p>
            </div>
        </div>
    </div>

@endsection 
