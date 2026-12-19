@extends('layouts.app')

@section('content')

    <!-- HTML Content Add-->

    <div class="inner-banner">

        <img src="{{$swc->banner_image ? asset('public/uploads/' . $swc->banner_image) : '' }}" alt="">

        <h1>{{$swc->banner_heading}}</h1>

    </div>

    <div class="dcm">

        <div class="container">

            <div class="submenu border-bottom pb-3">

                <ul class="d-flex flex-start" id="library-tabs">

                    <li><a href="#tab-1" data-tab="tab-1" class="active">Home</a></li>
                    <li><a href="https://pmvidyalaxmi.co.in/StudentLogin.aspx" target="_blank" data-tab="tab-1">Vidya
                            Laxmi Portal</a></li>
                    <li><a href="#tab-2" data-tab="tab-2">Scholarships</a></li>
                    <!-- <li><a href="https://mits.ac.in/studentclubs" target="_blank" data-tab="tab-1">Student Clubs</a></li>
                                                                                                                                                                                                                                                                                                <li><a href="https://mits.ac.in/student-activity-center-sac" target="_blank" data-tab="tab-1">Governing
                                                                                                                                                                                                                                                                                                        Body</a></li> -->

                    <li><a href="#tab-4" data-tab="tab-4">Forms & Documents</a></li>
                    <li><a href="#tab-5" data-tab="tab-5">Events </a></li>
                    <li><a href="#tab-gallery" data-tab="tab-gallery">Gallery </a></li>
                    <!-- <li><a href="#tab-6" data-tab="tab-6">Awards</a></li> -->
                    <li><a href="#tab-8" data-tab="tab-8">Financial Aid </a></li>
                    <!-- <li><a href="https://mits.ac.in/facilities" target="_blank" data-tab="tab-1">Facilities</a></li> -->
                    <!-- <li><a href="pdf/jnanabhumi.pdf" target="_blank" data-tab="tab-1">JnanaBhumi Scholarships</a></li> -->
                    <li><a href="#tab-7" data-tab="tab-7">Contact Us</a></li>

                </ul>

            </div>

        </div>

    </div>

    <div class="cse-section">

        <div class="container">

            <div class="dce-flex">

                <div class="left">

                    <!--Home Content-->

                    <div class="tabs-content active" id="tab-1">

                        <div class="heading">{{$swc->abtUsTitleOne}} </div>

                        <div class="text">

                            {!! $swc->abtContentOne !!}

                        </div>

                        <!-- <div class="heading">{!! $swc->abtUsTitleTwo !!}</div> -->

                        <div class="program-list">

                            {!! $swc->abtContentTwo !!}

                        </div>

                    </div>

                    <!--Ends Here-->



                    <!--Scholarship Content-->

                    <div class="tabs-content" id="tab-2">

                        <div class="sub-subtabs border-bottom pb-2">

                            <ul class="d-flex flex-start" id="sub-tabs">

                                <li>

                                    <a href="#tab1" data-tab="tab1">Scholarships Beneficiaries Data</a>

                                </li>

                                <!-- <li>

                                                                                                            <a href="#tab2" data-tab="tab2">Student Progression</a>

                                                                                                            </li>

                                                                                                                                                                                                                                                            <li>

                                                                                                                                                                                                                                                                <a href="#tab3" data-tab="tab3">Student Quality Assurance Cell</a>

                                                                                                                                                                                                                                                            </li> -->

                            </ul>

                        </div>



                        <div class="sub-tab-content active" id="tab1">

                            <div class="text">

                                The Student Affairs Cell at MITS plays a key role in supporting students by identifying,
                                exploring, and applying for various scholarship schemes offered by government bodies as well
                                as private and NGO sources.<br><br>

                                <!-- <div class="publication-list">
                                                                                                                                                                                                                                    <ul>
                                                                                                                                                                                                                                        <li style="text-align:justify"><a
                                                                                                                                                                                                                                                href="https://mits.ac.in/assets/pdf/swc/Scholarship committee - 2025.pdf"
                                                                                                                                                                                                                                                target="
                                                                                                                                                                                                                                                                                    _blank">Office Order - Scholarship
                                                                                                                                                                                                                                                Committee -
                                                                                                                                                                                                                                                2025</a>
                                                                                                                                                                                                                                        </li>
                                                                                                                                                                                                                                    </ul>
                                                                                                                                                                                                                                </div> -->


                            </div>

                            <!-- <div class="heading">Scholarships Beneficiaries Data</div> -->

                            <div class="faculty-table">

                                <table>

                                    <tbody>

                                        <tr>

                                            <th>Year</th>

                                            <th>No.of Scholarships</th>

                                            <th>No.of Student Beneficiaries</th>

                                        </tr>

                                        @foreach($beneficiaries as $data)

                                            <tr>



                                                <td>{{$data->year}}</td>

                                                <td>{{$data->no_scholarship}}</td>

                                                <td>{{$data->no_student}}</td>



                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                            <div class="program-list">

                                <ul>

                                    @foreach($scbPdf as $data)

                                        <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                                target="_blank" target="_blank">{{$data->title}}</a></li>

                                    @endforeach

                                </ul>

                            </div>

                        </div>



                        <div class="sub-tab-content" id="tab2">

                            <div class="program-list">

                                <ul> @foreach($scpPdf as $data)

                                    <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                            target="_blank" target="_blank">{{$data->title}}</a></li>

                                @endforeach

                                </ul>

                            </div>

                        </div>



                        <div class="sub-tab-content" id="tab3">

                            <div class="heading">

                                Student Quality Assurance Cell

                            </div>

                            <div class="text">

                                The Institution established Student Quality Assurance Cell (SQAC) in the year 2015 which is
                                administered by a student council. It works under IQAC and consists of an advisory, student
                                coordinator and Members. The SQAC works for the quality of students by extending timely
                                support and coordination. The student council of SQAC opens invitation to all students to
                                register themselves to participate in academic and administrative discussion.

                            </div>

                            <p><b>The aim of SQAC</b></p>

                            <div class="text">

                                To improve the academic and administrative performance of the Institution by incorporating
                                student’s perspectives in all academic matters.

                            </div>

                            <p><b>Nominations</b></p>

                            <div class="text">

                                Student Representatives from each class, who enroll themselves voluntarily to the IQAC
                                Coordinator, are nominated as SQAC members after due scrutiny with the respective class
                                teachers and Heads of the Department.

                            </div>

                            <p><b>Functions</b></p>

                            <div class="text">The student members of the SQAC support the institution in all its academic
                                activities. They help to create a learner-centric environment, spread quality culture among
                                the students and institutionalize the best practices of the Institution.</div>

                            <div class="text">

                                The IQAC interacts with members of SQACs in all matters of academics and encourages
                                student’s participation in the quality initiatives of the IQAC department in order to
                                include their voice, views and opinion in matters relating to governance of the institution.
                                More specifically help the Departments in monitoring following activities:

                            </div>

                            <div class="program-list">

                                <ul>

                                    <li>Notes & Assignments</li>

                                    <li>Seminars of Students</li>

                                    <li>Remedial Classes</li>

                                    <li>Help the Departments in the feedback process.</li>

                                    <li>Alumni</li>

                                    <li>Collection of exit feedback from final year students at the end of the academic
                                        year.</li>





                                </ul>

                            </div>

                            <div class="text">The Management and the principal applauded the students for volunteering to
                                participate in the IQAC initiatives. Further, the Principal Dr. C. yuvraj advised the
                                student the significance of their participation in the context of NAAC and other
                                accreditations. Dr. R. Varadarajan, the IQAC coordinator, briefed the students on the key
                                areas of responsibilities of the SQAC members.</div>

                            <div class="text">The Academic Vice Principal, Dr. Rama Kumar, apprised the students about the
                                expectations from the SQAC members. The induction program ended with a small open round of
                                discussions and clarifications between the SQAC members and IQAC team.</div>



                            <div class="program-list">

                                <ul>

                                    <li><a href="pdf/Student-Council.pdf" target="_blank" target="_blank">Student
                                            Council</a></li>

                                    <li><a href="pdf/Minuts-of-meeting.pdf" target="_blank" target="_blank">Minutes of
                                            Meeting</a></li>

                                    <li><a href="pdf/Ashv-The-Race-of-Talent.pdf" target="_blank" target="_blank">College
                                            Fest & Celebrations</a></li>

                                    <li><a href="pdf/2020-21-clscms.pdf" target="_blank" target="_blank">Seniors-Alumni
                                            Career Counseling</a></li>

                                    <li><a href="pdf/Career-Planning.pdf" target="_blank" target="_blank">Career
                                            Planning-Lecture</a></li>

                                    <li><a href="pdf/2-Career-Essence-Program.pdf" target="_blank">Career Essence
                                            Program</a></li>

                                    <li><a href="pdf/3-Career-guidance-and-Competence-building-for-young-aspirants.pdf"
                                            target="_blank" target="_blank">Career guidance and Competence building for
                                            young aspirants</a></li>

                                    <li><a href="pdf/4-2019_20_Guest-Lecture_report _Student-to-Start-Up-A-Motivational-Talk-min.pdf"
                                            target="_blank" target="_blank">Student to Start-Up: A Motivational Talk</a>
                                    </li>

                                    <li><a href="pdf/5-Alumnitalk1-min.pdf" target="_blank">Alumni Talk for right step
                                            towards career</a></li>

                                    <li><a href="pdf/6-Report-on-Alumni-Student-Interaction-min.pdf" target="_blank"
                                            target="_blank">Alumni Student Interaction</a></li>

                                    <li><a href="pdf/7-Operation-and-Application-of-Multi-level-inverter-Guest-Lecture_26-12-2016-min.pdf"
                                            target="_blank" target="_blank">Operation and Application of Multi-level
                                            inverter-Lecture</a></li>

                                    <li><a href="pdf/8-DESIGN-THINKING-WORKSHOP-REPORT-WITH-STILLS-min.pdf" target="_blank"
                                            target="_blank">Design thinking -A discussion by Senior student</a></li>

                                    <li><a href="pdf/9-Entrepreneurship-Awareness-Camp.pdf" target="_blank"
                                            target="_blank">Entrepreneurship Awareness Camp - A discussion by Senior
                                            student</a></li>

                                    <li><a href="pdf/Alumni.pdf" target="_blank" target="_blank">Alumni</a></li>

                                </ul>

                            </div>

                            <p><b>Class Committees & MoU's</b></p>

                            <div class="program-list">

                                <ul>

                                    <li><a href="">Class Committees & MoU's 2020-21</a></li>

                                    <li><a href="pdf/2020-21-clscms.pdf" target="_blank" target="_blank">Class Committees &
                                            MoU's 2020-21</a></li>

                                    <li><a href="pdf/2019-20-clscms.pdf" target="_blank" target="_blank">Class Committees &
                                            MoU's 2019-20</a></li>

                                    <li><a href="pdf/2018-19-clscms.pdf" target="_blank" target="_blank">Class Committees &
                                            MoU's 2018-19</a></li>

                                    <li><a href="pdf/2017-18-clscms.pdf" target="_blank" target="_blank">Class Committees &
                                            MoU's 2018-19</a></li>

                                    <li><a href="pdf/2016-17-clscms.pdf" target="_blank" target="_blank">Class Committees &
                                            MoU's 2016-17</a></li>

                                    <li><a href="pdf/2015-16-clscms.pdf" target="_blank" target="_blank">Class Committees &
                                            MoU's 2015-16</a></li>

                                    <li><a href="pdf/2014-15-clscms.pdf" target="_blank" target="_blank">Class Committees &
                                            MoU's 2014-15</a></li>

                                </ul>

                            </div>



                        </div>



                        <!--Ends Here-->

                    </div>





                    <!--Forms-->

                    <div class="tabs-content" id="tab-4">

                        <h4>

                            After Applying, Please Check Your Mail to Collect Your Document at SWC

                        </h4>

                        <div class="program-list">

                            <ul>

                                <li><a href="pdf/2018-19-Request-Form.docx">Request Form</a></li>

                                <li><a href="pdf/No-due-form.doc">No Dues Form</a></li>

                                <li><a href="pdf/student-affidavit.pdf">Student Affidavit</a></li>

                                <li><a href="pdf/parent-affidavit.pdf">Parent Affidavit</a></li>

                                <li><a href="pdf/DECLARATION-UNDERTAKING-FROM-THE-STUDENT.pdf">Attendance Declaration</a>
                                </li>

                            </ul>

                        </div>

                    </div>

                    <div class="tabs-content" id="tab-gallery">

                        <div class="container">
                            <div class="heading">Gallery</div>
                            <div class="gallery-flex">
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-19 at 8.17.02 AM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-19 at 8.17.02 AM.jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-19 at 8.55.26 AM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-19 at 8.55.26 AM.jpeg"
                                            alt="">
                                    </a>
                                </div>

                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-07 at 10.05.39 AM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-07 at 10.05.39 AM.jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-15 at 8.05.06 AM (1).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-15 at 8.05.06 AM (1).jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-07 at 10.05.39 AM (1).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-07 at 10.05.39 AM (1).jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-15 at 8.05.04 AM (1).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-05-15 at 8.05.04 AM (1).jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/swc-2026.jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/swc-2026.jpg" alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-01 at 3.41.53 PM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-01 at 3.41.53 PM.jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.31 AM (1).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.31 AM (1).jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.31 AM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.31 AM.jpeg"
                                            alt="">
                                    </a>
                                </div>

                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.32 AM (1).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.32 AM (1).jpeg"
                                            alt="">
                                    </a>
                                </div>

                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.32 AM (2).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.32 AM (2).jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.32 AM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.32 AM.jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.33 AM (1).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.33 AM (1).jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.33 AM (2).jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.33 AM (2).jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.33 AM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.33 AM.jpeg"
                                            alt="">
                                    </a>
                                </div>
                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.34 AM.jpeg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-04-06 at 8.07.34 AM.jpeg"
                                            alt="">
                                    </a>
                                </div>

                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/886a22fa-24a3-4f01-897e-2b7c1fa67cc6.jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/886a22fa-24a3-4f01-897e-2b7c1fa67cc6.jpg"
                                            alt="">
                                    </a>
                                </div>


                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/aa98f6e3-3f9b-471d-942f-1594d8244609.jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/aa98f6e3-3f9b-471d-942f-1594d8244609.jpg"
                                            alt="">
                                    </a>
                                </div>


                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-05 at 2.51.59 PM.jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-05 at 2.51.59 PM.jpg"
                                            alt="">
                                    </a>
                                </div>


                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-05 at 2.52.01 PM.jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-05 at 2.52.01 PM.jpg"
                                            alt="">
                                    </a>
                                </div>


                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/111swc.jpg" data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/111swc.jpg" alt="">
                                    </a>
                                </div>

                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-09 at 3.43.27 PM.jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-09 at 3.43.27 PM.jpg"
                                            alt="">
                                    </a>
                                </div>

                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-09 at 3.43.28 PM (3).jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-09 at 3.43.28 PM (3).jpg"
                                            alt="">
                                    </a>
                                </div>

                                <div class="gallery-item">
                                    <a href="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-09 at 3.43.28 PM.jpg"
                                        data-fancybox="gallery3">
                                        <img src="https://mits.ac.in/public/uploads/gallery/WhatsApp Image 2026-03-09 at 3.43.28 PM.jpg"
                                            alt="">
                                    </a>
                                </div>



                            </div>
                        </div>

                    </div>

                    <!--Ends-->





                    <!--Events-->



                    <div class="tabs-content" id="tab-5">

                        <div class="">

                            <div class="heading">Events</div>

                            {!! $swc->eventswc !!}

                            <!--<div class="events-flex swc-evnt">-->

                            <!--     @foreach($event as $data)-->

                            <!--<div class="event-box">-->

                            <!--    <div class="event-img">-->

                            <!--        <img src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}" alt="">-->

                            <!--    </div>-->

                            <!--    <div class="detail">-->

                            <!--        <p>{!! $data->title !!}</p>-->

                            <!--        <div class="date"><i class="fa fa-calendar"></i> {{$data->eventDate}}</div>-->

                            <!--        <a href="{{ $data->pdf ? asset('public/uploads/' . $data->pdf) : '' }}" class="click-link"  target="_blank">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>-->

                            <!--    </div>-->

                            <!--</div>-->



                            <!--@endforeach-->





                            <!--</div>-->

                        </div>

                    </div>

                    <!--Ends Here-->



                    <!--Awards And Incentives-->

                    <div class="tabs-content" id="tab-6">
                        <br>
                        <h4>MITS Academic Policy</h4>

                        <div class="program-list">

                            <ul>

                                <li><a href="pdf/swc/MITS Academic excellence Awards policy.pdf" target="_blank">MITS
                                        Academic Policy</a>
                                </li>

                            </ul>

                        </div>
                        <br>
                        <h4>MITS Extra Co-Curricular Criteria Awards List</h4>

                        <div class="program-list">

                            <ul>

                                <li><a href="pdf/swc/Arts and culture-min.pdf" target="_blank">Best Arts and culture</a>
                                </li>
                                <li><a href="pdf/swc/Best Journal Publication Award-min.pdf" target="_blank">Best Journal
                                        Publication
                                        Award</a>
                                </li>
                                <li><a href="pdf/swc/Best Library utility-min.pdf" target="_blank">Best Library utility
                                        Award</a>
                                </li>
                                <li><a href="pdf/swc/Best NCC Award-min.pdf" target="_blank">Best NCC Award</a>
                                </li>
                                <li><a href="pdf/swc/Best NSS award for  volunteers-min.pdf" target="_blank">Best NSS award
                                        for
                                        volunteers</a>
                                </li>
                                <li><a href="pdf/swc/Best self learner award-min.pdf" target="_blank">Best self learner
                                        award</a>
                                </li>
                                <li><a href="pdf/swc/BIIE_Foramt-min.pdf" target="_blank">Best Innovative Idea for
                                        Entrepreneurship Award</a>
                                </li>
                                <li><a href="pdf/swc/Inspiring leader award-min.pdf" target="_blank">Inspiring Student
                                        Leader
                                        Award</a>
                                </li>
                                <li><a href="pdf/swc/MITS SPORTS EXCELLENCE AWARD CRITERIA-min.pdf" target="_blank">MITS
                                        Sports Excellence
                                        Award Criteria</a></li>

                            </ul>

                        </div>
                        <br>
                        <h4> List of Awards</h4>

                        <div class="program-list">

                            <ul>
                                <li><a href="pdf/swc/2019-20 (II Semester).pdf" target="_blank">List of awards 2019-20 (II
                                        Semester)</a></li>

                                <li><a href="pdf/swc/2019-20 (I Semester).pdf" target="_blank">List of awards 2019-20 (I
                                        Semester)</a></li>

                                <li><a href="pdf/swc/2018-19 (II Semester).pdf" target="_blank">List of awards 2018-19 (II
                                        Semester)</a></li>

                                <li><a href="pdf/swc/2018-19 (I Semester).pdf" target="_blank">List of awards 2018-19 (I
                                        Semester)</a></li>

                                <li><a href="pdf/swc/2017-18 ( II semester).pdf" target="_blank">List of awards 2017-18 ( II
                                        semester)</a></li>

                                <li><a href="pdf/swc/2017-18 ( I semester).pdf" target="_blank">List of awards 2017-18 ( I
                                        semester)</a></li>

                                <li><a href="pdf/swc/2016-17 (II Semester).pdf" target="_blank">List of awards 2016-17 (II
                                        Semester)</a></li>

                                <li><a href="pdf/swc/2016-17 (I Semester).pdf" target="_blank">List of awards 2016-17 (I
                                        Semester)</a></li>

                            </ul>

                        </div>


                        <!-- <div class="program-list">

                                                                                                                                                                                                                                                                                                        <ul>

                                                                                                                                                                                                                                                                                                            @foreach($award as $data)

                                                                                                                                                                                                                                                                                                            <li><a href="pdf/swc/2019-20%20(II%20Semester).pdf">{{$data->title}}</a></li>

                                                                                                                                                                                                                                                                                                            @endforeach

                                                                                                                                                                                                                                                                                                        </ul>

                                                                                                                                                                                                                                                                                                    </div> -->

                    </div>

                    <!--Ends-->

                    <!--Contact-->

                    <div class="tabs-content" id="tab-7">

                        <div class="heading">Contact</div>

                        <div class="swc-contact">

                            <h5>{{$swc->cnt_name}}</h5>

                            <p>{{$swc->cnt_designation}}</p>

                            <p>

                                {!! $swc->cnt_address !!}

                            </p>

                            <h5>Phone:</h5>

                            <p>{{$swc->cnt_phone}}</p>

                            <h5>Email:</h5>

                            <p> {{$swc->cnt_email}}</p>

                        </div>

                        <div class="swc-contact">

                            <h5>{{$swc->cnt_nametwo}}</h5>

                            <p>{{$swc->cnt_designationtwo}}</p>

                            <p>

                                {!! $swc->cnt_addresstwo !!}

                            </p>

                            <h5>Phone:</h5>

                            <p>{{$swc->cnt_phonetwo}}</p>

                            <h5>Email:</h5>

                            <p> {{$swc->cnt_emailtwo}}</p>

                        </div>

                    </div>

                    <!--Ends-->

                    <div class="tabs-content" id="tab-8">

                        <div class="heading mb-4">Financial Aid</div>

                        <iframe src="https://mits.ac.in/assets/pdf/swc/Financial-AID.pdf" height="1000"
                            width="100%">Financial Aid</iframe>



                    </div>

                </div>

                <div class="dce-right">

                    <!--<h2 class="bg-red">News & Events</h2>-->



                    <!--<div class="boxr">-->

                    <!--    <div class="border-bottom bx">-->

                    <!--        @foreach($event as $data)-->

                    <!--        <div class="news-event-slide owl-carousel">-->

                    <!--            <div class="item">-->

                    <!--                <p>{{$data->title}} on-->

                    <!--                    {{$data->eventDate}}<br>-->

                    <!--                    <a href="#" target="_blank">Click here for Event Details</a><br>-->



                    <!--                    <a href="https://bit.ly/cloud0101" target="_blank">Click here for Event Registration-->

                    <!--                    Form</a>-->

                    <!--                </p>-->

                    <!--            </div>-->

                    <!--         </div>-->

                    <!--            @endforeach-->



                    <!--    </div>                                            -->

                    <!--</div>-->

                    <h2 class="bg-red">Contact</h2>

                    <div class="boxr">

                        <h3> {{$swc->cnt_namethree}} </h3>



                        <h4>{{$swc->cnt_designationthree}}</h4>

                        <ul>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-location-dot"></i>

                                <p>

                                    <span>Address : </span>

                                    {!! $swc->cnt_addressthree !!}

                                </p>

                            </li>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-phone"></i>

                                <p>

                                    <span>Phone : </span>

                                    {{$swc->cnt_phonethree}}

                                </p>

                            </li>

                            <li class="d-flex flex-start">

                                <i class="fa-solid fa-envelope"></i>

                                <p>

                                    <span>E Mail : </span>

                                    {{$swc->cnt_emailthree}}

                                </p>

                            </li>

                        </ul>

                    </div>



                    <!-Mr. S.Moulali start--->

                        <h2 class="bg-red">Contact</h2>

                        <div class="boxr">

                            <h3> {{$swc->cnt_namefour}} </h3>



                            <h4>{{$swc->cnt_designationfour}}</h4>

                            <ul>

                                <li class="d-flex flex-start border-bottom">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <p>

                                        <span>Address : </span>

                                        {!! $swc->cnt_addressfour !!}

                                    </p>

                                </li>

                                <li class="d-flex flex-start border-bottom">

                                    <i class="fa-solid fa-phone"></i>

                                    <p>

                                        <span>Phone : </span>

                                        {{$swc->cnt_phonefour}}

                                    </p>

                                </li>

                                <li class="d-flex flex-start">

                                    <i class="fa-solid fa-envelope"></i>

                                    <p>

                                        <span>E Mail : </span>

                                        {{$swc->cnt_emailfour}}

                                    </p>

                                </li>

                            </ul>

                        </div>

                        <!-Mr. S.Moulali end--->



                </div>

            </div>

        </div>

    </div>







@endsection