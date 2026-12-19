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
                    @if($department['0']->labPDF != null)
                    <li>
                        <a href="{{ $department['0']->labPDF ? asset('public/uploads/'.$department['0']->labPDF) : '' }}" data-tab="tab-4" target="_blank">Lab</a>
                    </li>
                    @endif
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
                    <div class="text">{{$department['0']->abtContent}} </div>
                    <div class="flex vismis text-center mt-4">
                        <div class="vision">
                            <div class="icon">
                                <img src="{{ $department['0']->box_icon_one ? asset('public/uploads/'.$department['0']->box_icon_one) : '' }}" alt="">
                            </div>
                            <h2>{{$department['0']->box_title_one}}</h2>
                            <p>{{$department['0']->box_content_one}}</p>
                        </div>
                        <div class="mission">
                            <div class="icon">
                            <img src="{{ $department['0']->box_icon_two ? asset('public/uploads/'.$department['0']->box_icon_two) : '' }}" alt="">
                            </div>
                            <h2>Mission</h2>
                            <h2>{{$department['0']->box_title_two}}</h2>
                            <p>{{$department['0']->box_content_two}}</p>
                        </div>
                    </div>   
                </div>                   
                <div class="dce-right">                        
                    <h2 class="bg-red">E-Notice Board</h2>
                    <div class="boxr">
                        <h3>{{$department['0']->entcNoticeTitle}}</h3>
                        <p class="text">{{$department['0']->entcContent}}</p>                      
                    </div>
                    <h2 class="bg-red">Courses <a href="">View All Courses</a></h2>
                    <div class="boxr">
                        <div class="border-bottom bx">
                            <h3>{{$department['0']->crsViewAllCoursesLink}}</h3>
                            @foreach($course as $data)
                            <p class="text">{{$data->heading}}</p> 
                            @endforeach 
                            <a href="">Click here for PEOs &amp; PSOs <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>                                            
                    </div>
                    <h2 class="bg-red">Contact Us</h2>
                    <div class="boxr">
                        <h3>{{$department['0']->cntusheading}}</h3>
                        <h4>{{$department['0']->cntusdesign}}</h4>                      
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    {{$department['0']->cntusAddress}}
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone :  </span>
                                    {{$department['0']->cntusPhone}}
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail :   </span>
                                    {{$department['0']->cntusEmail}}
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
                        @foreach($departmentUgContent as $data)
                        <li><a href="#ug-tab{{$data->id}}" data-tab="ug-tab{{$data->id}}" >{{$data->title}}  <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                        @endforeach
                    </ul>
                </div>
                @foreach($departmentUgContent as $data)
               
                <div class="right course-tabs-content {{ $loop->first ? 'active' : '' }}" id="ug-tab{{$data->id}}">    
                    <div class="research-box "> 
                         {!! $data->content !!}
                             </div>             
                </div>
                @endforeach
       
                  
               
               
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
            @foreach($event as $data)
        <div class="event-tabs">
                <div class="events-flex">
                    <div class="event-box">
                        <div class="event-img">
                            <img src="{{ $data->image ? asset('public/uploads/'.$data->image) : '' }}" alt="">
                        </div>
                        <div class="detail">
                            <p>{{$data->title}}</p>
                            <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>{{$data->eventDate}}</div>
                            <a href="#" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div> 
            @endforeach
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-8">
        <div class="container">
           <div class="faculty-achievment">
                <div class="heading">Faculty <span>Achievements</span></div>
                <ul>
                    @foreach($facultyachievements as $data)
                    <li>
                        <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->heading}}</a>
                    </li>
                   @endforeach
                </ul>
           </div>
           <div class="faculty-achievment">
                <div class="heading">Student <span>Achievements</span></div>
                <ul>
                @foreach($studentachievement as $data)
                    <li>
                        <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->heading}}</a>
                    </li>
                   @endforeach
                </ul>
           </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-9">
        <div class="container">
            <div class="heading">List of Publications</div>
            <div class="publication-list">
                <ul>
                @foreach($publication as $data)
                    <li>
                        <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->heading}}</a>
                    </li>
                   @endforeach
                </ul>              
            </div>
            <!-- <div class="publication-list">
            <div class="heading">Conferences</div>
                <ul>
                    <li>
                        <a href="images/Conference Details-CST-department 2018-2019.pdf" target="_blank">Conferences 2018-19</a>
                    </li>
                </ul>
            </div> -->
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-10">
        <div class="container">
            <div class="heading">Surveys from <span>Stakeholders</span></div>
            <div class="publication-list">
                <ul>
                @foreach($survey as $data)
                    <li>
                        <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->heading}}</a>
                    </li>
                   @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-11">
        <div class="container">
            <div class="heading">Mentoring <span>List</span></div>
            <div class="publication-list">
            <ul>
            @foreach($menteementor as $data)
                    <li>
                        <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->heading}}</a>
                    </li>
                   @endforeach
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
