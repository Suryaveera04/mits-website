@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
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
                    <li><a href="#ug-tab21" data-tab="ug-tab21">Objective & Strategies <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab22" data-tab="ug-tab22">Functions & Benefits <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab23" data-tab="ug-tab23">IQAC Composition <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab24" data-tab="ug-tab24">IQAC Organogram <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <li><a href="#ug-tab54" data-tab="ug-tab54">IQAC Policies <i
                                class="fa-solid fa-arrow-right-long  "></i></a></li>
                    <!-- <li><a href="https://mits.ac.in/iso" target="_blank">ISO <i
                                class="fa-solid fa-arrow-right-long  "></i></a>
                    </li> -->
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
                                class="fa-solid fa-arrow-right-long  "></i></a></li>

                </ul>
            </div>


            <div class="right course-tabs-content" id="ug-tab20">
                <div class="dce-right">
                    <h2 class="bg-red">IQAC E-Notice Board</h2>
                    <div class="boxr news-event-slide owl-carousel ">
                        <div class="item">
                            <h3>NITTTRC Professional Development Program on "NBA Accreditation"</h3>
                            <p class="text">
                            <p style="text-align:justify">February 12th – 17th 2024
                            </p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>IQAC Hours</h3>
                            <p class="text">
                            <p style="text-align:justify">25th January 2024<br>
                                (Last Thursday of Every Month)<br>
                                10:00 AM - 04:00 PM<br>
                            </p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Internal Audit</h3>
                            <p class="text">
                            <p style="text-align:justify">Internal Audit for the Academic Year 2023-24 - I Semester for
                                all the Engineering Departments.
                                <br> Date : 3rd -12th January, 2024
                                <br> Conducted by : PAARC & IQAC Team - MITS
                            </p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Internal Inspection</h3>
                            <p class="text">
                            <p style="text-align:justify">Internal Inspection of Status of Documents maintained by MITS
                                Cells / Committees<br> Date : 22nd December 2023 <br> Conducted by : PAARC & IQAC Team -
                                MITS
                            </p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>ISO Audit 21001 : 2018</h3>
                            <p class="text">
                            <p style="text-align:justify">ISO Audit 21001 : 2018<br> Stage 2 Audit <br> 30th November –
                                01st
                                December 2023</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>IQAC Hours</h3>
                            <p class="text">
                            <p style="text-align:justify">28th December 2023<br>
                                (Last Thursday of Every Month)<br>
                                10:00 AM - 04:00 PM<br>

                            </p>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="research-box ">
                    <div class="heading">About <span>IQAC</span> </div>
                    <!-- <div class="heading mb-3">About IQAC</div> -->
                    <p style="text-align:justify">In pursuance of its Action Plan for performance evaluation, assessment
                        & accreditation & quality up-gradation of institutions of higher education, NAAC proposes that
                        every accredited institution should establish an Internal Quality Assurance Cell (IQAC)
                        as a post-accreditation quality sustenance measure. Since quality enhancement is a continuous
                        process, the IQAC will become a part of the institution’s system & work towards realisation of
                        the goals of quality enhancement & sustenance. The prime
                        task of the IQAC is to develop a system for conscious,
                        consistent & catalytic improvement in the overall performance of institutions. For this, during
                        the post-accreditation period, it will channelize all
                        efforts & measures of the institution towards promoting it's holistic academic excellence.</p>

                    <p style="text-align:justify"> The guidelines within the following pages will direct and support
                        Madanapalle Institute of Technology & Science (MITS) in establishing and operating the Internal
                        Quality Assurance Cell (IQAC). The IQAC's role is the initial phase in internalizing and
                        institutionalizing quality enhancement initiatives at MITS. Its success hinges on its ability to
                        foster a sense of belonging and active involvement among all the institution's members. It won't
                        function as another hierarchical structure or a mere record-keeping exercise; instead, it will
                        serve as a facilitating and participatory voluntary entity within MITS. It possesses the
                        potential to serve as a catalyst for enhancing quality by implementing planned interventionist
                        strategies to address deficiencies and elevate quality, similar to the concept of "Quality
                        Circles" in industries.
                    </p> <br>

                    <div class="heading mb-3">Vision </div>

                    <div class="program-list">
                        <ul>
                            <li>
                                <p style="text-align:justify"> To make quality the defining element of higher education
                                    in India through a combination of self and external quality evaluation, promotion,
                                    and sustenance initiatives, while simultaneously striving to become a globally
                                    recognized research and academic institution contributing to the technological and
                                    socio-economic development of the nation.
                                </p>
                            </li>
                        </ul>
                    </div>

                    <div class="heading mb-3">Mission</div>

                    <div class="program-list">
                        <ul>
                            <li>Conducting regular assessments and accreditation of higher education institutions, their
                                units, academic programs, and projects.</li>
                            <li>Fostering an academic atmosphere that enhances the quality of teaching, learning, and
                                research in higher education institutions.</li>
                            <li>Promoting self-evaluation, accountability, autonomy, and innovation in higher education.
                            </li>
                            <li>Engaging in research studies, consultancy, and training programs related to quality
                                assurance.</li>
                            <li>Collaborating with various stakeholders in the field of higher education to ensure the
                                evaluation, promotion, and sustainability of quality standards.</li>
                        </ul>
                    </div>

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
                    <div class="heading mb-3">OBJECTIVE </div>
                    <p style="text-align:justify"><b>The primary aim of IQAC is</b></p>
                    <div class="program-list">
                        <ul>
                            <li>To develop a quality system for conscious, consistent and catalytic programmed action to
                                improve the academic and administrative performance of the Institution.
                            </li>
                            <li>To promote measures for institutional functioning towards quality enhancement through
                                internationalization of quality culture and institutionalization of best practices
                            </li>
                        </ul>
                    </div>
                    <br>

                    <div class="heading mb-3">STRATEGIES</div>
                    <p style="text-align:justify"><b>IQAC shall evolve mechanisms and procedures for:</b></p>
                    <div class="program-list">
                        <ul>
                            <li>Ensuring timely, efficient and progressive performance of academic, administrative and
                                financial tasks
                            </li>
                            <li>The relevance and quality of academic and research programmes
                            </li>
                            <li>Equitable access to and affordability of academic programmes for various sections of
                                society
                            </li>
                            <li>Optimization and integration of modern methods of teaching and learning
                            </li>
                            <li>The credibility of evaluation procedures
                            </li>
                            <li>Ensuring the adequacy, maintenance and functioning of the support structure and services
                            </li>
                            <li>Research sharing and networking with other institutions in India and abroad
                            </li>
                        </ul>
                    </div>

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
                    <div class="heading mb-3">IQAC Composition</div>
                    <div class="program-list">
                        <ul>
                            <p style="text-align: justify;">IQAC may be constituted in every institution under the
                                Chairmanship of the Head of the institution with heads of important academic and
                                administrative units and a few teachers and a few distinguished educationists and
                                representatives of local management and stakeholders</p>
                            <p><b>The composition of the IQAC may be as follows:</b></p>
                            <ul>
                                <li style="text-align: justify;">Chairperson: Head of the Institution</li>
                                <li style="text-align: justify;">A few senior administrative officers</li>
                                <li style="text-align: justify;">Three to eight teachers</li>
                                <li style="text-align: justify;">One member from the Management</li>
                                <li style="text-align: justify;">One/two nominees from local society, Students and
                                    Alumni</li>
                                <li style="text-align: justify;">One/two nominees from Employers
                                    /Industrialists/stakeholders</li>
                                <li style="text-align: justify;">One of the senior teachers as the coordinator/Director
                                    of the IQAC</li>
                            </ul>
                            <br>
                            <div class="heading mb-3">Composition of Internal Quality Assurance Cell:</div>
                            <!-- <p><b>Composition of Internal Quality Assurance Cell:</b></p> -->
                            <p style="text-align: justify;">Cognizant of MITS College's commitment to quality assurance,
                                the IQAC has been seamlessly integrated as a core element, focused on instituting robust
                                processes that maintain
                                exceptional standards across various critical institutional activities. The composition
                                of the IQAC has been meticulously devised, taking into consideration the counsel
                                and recommendations of accreditation bodies and committees. Here, we present the
                                composition of the IQAC at MITS College:</p>
                            <div class="program-list">
                                <div class="publication-list">
                                    <ul>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202023-2024.pdf"
                                                target="_blank"><strong>Composition of committee members for Year
                                                    2023-2024</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202022-2023.pdf"
                                                target="_blank"><strong>Composition of committee members for Year
                                                    2022-2023</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202021-2022.pdf"
                                                target="_blank"><strong>Composition of committee members for Year
                                                    2021-2022</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202020-2021.pdf"
                                                target="_blank"><strong>Composition of committee members for Year
                                                    2020-2021</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202019-2020.pdf"
                                                target="_blank"><strong>Composition of committee members for Year
                                                    2019-2020</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202018-2019.pdf"
                                                target="_blank"><strong>Composition of committee members for Year
                                                    2018-2019</strong></a>
                                        </li>
                                        <li><a href="https://mits.ac.in/assets/pdf/iqac/Composition%20of%20committee%20members%20for%20Year%202015-2016.pdf"
                                                target="_blank"><strong>Composition of committee members for Year
                                                    2015-2016</strong></a>

                                        </li>
                                    </ul>

                                </div>
                            </div>
                            <br>
                            <div class="heading mb-3">Submission of Annual Quality Assurance Report (AQAR)</div>
                            <!-- <p><b>Submission of Annual Quality Assurance Report (AQAR)</b></p> -->
                            <ul>
                                <li style="text-align: justify;">As per the Guidelines all the HEIS need to submit AQAR
                                    online. Submitting AQAR by e-mail/hard copy is not be accepted w.e.f 1st January
                                    2019.
                                </li>
                                <li style="text-align: justify;">HEIs which have not yet registered to online portal of
                                    NAAC need to follow the registration process and requested to register immediately.
                                    This is applicable to all HEIs which have been accredited by NAAC. Those who not
                                    registered to online portal are not able to submit the AQAR. (For further details of
                                    registration process, kindly refer NAAC Website – Apply online page).
                                </li>
                                <li style="text-align: justify;">After registration the AQAR will be available in HEI
                                    portal, under the Manage AQAR menu.
                                </li>
                                <li style="text-align: justify;">The academic year displayed in the portal under the
                                    Manage AQAR menu for filling AQAR does not consider the reports submitted earlier by
                                    email.
                                </li>
                                <li style="text-align: justify;">After submission of AQAR, it will be verified by NAAC
                                    and clarification may be asked regarding the data/information provided in the AQAR.
                                </li>
                                <li style="text-align: justify;">During clarification period the HEIs can edit their
                                    AQAR based on the clarification requested or may provide the reason for 0/Nil data
                                    for any of the metrics, in the response box and re-submit the AQAR. The last date
                                    for submission of response will be 15 days from date of clarification requested.
                                </li>
                                <li style="text-align: justify;">After re-verification of the response submitted by HEI
                                    the AQAR will be accepted.
                                </li>
                                <li style="text-align: justify;">For each cycle of accreditation with validity period of
                                    5 years, HEIs have to submit only 4 AQARs. In case of extended validity by NAAC for
                                    HEIs with ‘A’ grade in three consecutive cycles, wherein the validity period is
                                    increased to 7, the HEIs have to submit 6 AQARs.
                                </li>
                            </ul>
                            <br>
                            <div class="heading mb-3">Timeline</div>
                            <!-- <p><b>Timeline</b></p> -->
                            <ul>
                                <p style="text-align: justify;">All accredited HEIs have to submit AQAR regularly to
                                    NAAC. On completion of the Academic year, HEIs have to submit the AQAR on or before
                                    31st December of every year, irrespective of their Date of Accreditation.
                                </p>
                                <li style="text-align: justify;">If an HEI is accredited on 16 Sept. 2019, the HEI need
                                    to submit the AQAR of 2018-2019 before December 31, 2019. It means, previous
                                    Completed Academic Year (2018-2019) AQAR needs to be submitted.
                                </li>
                                <li style="text-align: justify;">If an HEI is accredited on 12 March 2020, the HEI need
                                    to submit the AQAR of 2019-2020 before December 31, 2020. It means, previous
                                    Completed Academic Year (2019-2020) AQAR needs to be submitted.
                                </li>
                            </ul>

                        </ul>
                    </div>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab24">
                <div class="research-box ">
                    <div class="heading mb-3">IQAC Organogram</div>
                    <iframe src="https://mits.ac.in/assets/pdf/iqac/IQAC%20Organogram.pdf" width="100%" height="750"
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

                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS Dept_Stakeholders Action Taken Report_format.docx"
                                        target="_blank"><strong>Stakeholders Feedback - Action Taken Report
                                            Format</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS Check List Laboratory Audit.pdf"
                                        target="_blank"><strong>MITS Check List - Laboratory Audit</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check lIst-Value Added Course.pdf"
                                        target="_blank"><strong>MITS Check List - Value Added Course</strong></a>
                                </li>

                                <li><a href="https://mits.ac.in/assets/pdf/iqac/AQAR_MITS Support Documents.pdf"
                                        target="_blank"><strong>NAAC AQAR’S Support Documents</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Supporting Document Manual - Quantitative Inputs For AQAR.pdf"
                                        target="_blank"><strong>NAAC Supporting Document Manual - Quantitative Inputs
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
                                        target="_blank"><strong>Comparison of NAAC Criteria and ISO 210012018 EOMS
                                            Clauses</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NBA Supporting Document Manual - Program Specific Files.pdf"
                                        target="_blank"><strong>NBA Supporting Document Manual - Program Specific
                                            Files</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS EOMS NCR Report ISO 21001.pdf"
                                        target="_blank"><strong>MITS EOMS NCR Report ISO 21001</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS EOMS Department Check List ISO 21001.pdf"
                                        target="_blank"><strong>MITS EOMS Department Check List ISO 21001</strong></a>
                                </li>

                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NIRF - Financial_data_template_MITS.xlsx"
                                        target="_blank"><strong>NIRF Department Data Template</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/NIRF- Department_data_template_MITS.xlsx"
                                        target="_blank"><strong>NIRF Financial Data Template</strong></a> </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS EOMS Internal Audit Notes ISO 21001.pdf"
                                        target="_blank"><strong>MITS EOMS Internal Audit Notes ISO 21001</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS EOMS Course File Audit ISO 21001.pdf"
                                        target="_blank"><strong>MITS EOMS Course File Audit ISO 21001</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- Anti-Ragging Committee (ARC).pdf"
                                        target="_blank"><strong>Check List- Anti-Ragging Committee (ARC)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- Culturals.pdf"
                                        target="_blank"><strong>Check List- Culturals</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- EVENTS ORGANIZED (NSS_NCC).pdf"
                                        target="_blank"><strong>Check List- Events Organized (NSS_NCC)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- Events Organized.pdf"
                                        target="_blank"><strong>Check List- Events Organized</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- Grievances and Redressal Committee (GRC).pdf"
                                        target="_blank"><strong>Check List- Grievances and Redressal Committee
                                            (GRC)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- Internal Complaint Committee (ICC).pdf"
                                        target="_blank"><strong>Check List- Internal Complaint Committee
                                            (ICC)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- Sports.pdf"
                                        target="_blank"><strong>Check List- Sports</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Check List- Stakeholders Feedback.pdf"
                                        target="_blank"><strong>Check List- Stakeholders Feedback</strong></a>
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
                    <div class="heading mb-3">Activities of IQAC</div>
                    <iframe src="https://mits.ac.in/assets/pdf/iqac/Activities%20of%20IQAC1.pdf" width="100%"
                        height="1200" style="border:none;"></iframe>
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab53">
                <div class="research-box ">
                    <div class="heading mb-3">IQAC Quality Initiatives</div>
                    <div class="program-list">
                        <div class="publication-list">
                            <ul>
                                <li><a href="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf"
                                        target="_blank"><strong>QA Initiatives</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/MITS-IQAC Hours.pdf"
                                        target="_blank"><strong>MITS - IQAC Hours</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/TQM in HEIs.pdf"
                                        target="_blank"><strong>Total Quality Management in HEIs (Higher
                                            Education
                                            Institutions)</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Academic Audit Process of IQAC.pdf"
                                        target="_blank"><strong>Academic Audit Process</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Student Feedback Process Flow.pdf"
                                        target="_blank"><strong>Student Feedback Process</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Fish Bone Chart.pdf"
                                        target="_blank"><strong>Fish Bone Chart</strong></a>
                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Faculty Professional Growth Plan.pdf"
                                        target="_blank"><strong>Faculty Professional Growth Plan</strong></a>

                                </li>
                            </ul>


                        </div>
                    </div>

                    <!-- <iframe src="https://mits.ac.in/public/uploads/naac/QA%20Initiatives.pdf" width="100%" height="1200" style="border:none;"></iframe>  -->
                </div>
            </div>

            <div class="right course-tabs-content" id="ug-tab54">
                <div class="research-box ">
                    <div class="heading mb-3">IQAC Policies</div>
                    <div class="program-list">
                        <div class="publication-list">
                            <ul>
                                <li><a href="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf"
                                        target="_blank"><strong>IQAC
                                            Policy</strong></a>

                                </li>

                                <li><a href="https://mits.ac.in/public/uploads/naac/EOMS Policy.pdf"
                                        target="_blank"><strong>EOMS
                                            Policy</strong></a>

                                </li>

                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Central Library Policy.pdf"
                                        target="_blank"><strong>Central Library Policy</strong></a>

                                </li>

                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Consultancy Policy.pdf"
                                        target="_blank"><strong>Consultancy Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Examination Policy.pdf"
                                        target="_blank"><strong>Examination Policy</strong></a>

                                </li>

                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Information Security Policy.pdf"
                                        target="_blank"><strong>Information Security Policy</strong></a>

                                </li>

                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Innovation & Startup Policy.pdf"
                                        target="_blank"><strong>Innovation & Startup Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Intellectual Property Policy.pdf"
                                        target="_blank"><strong>Intellectual Property Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/International Relations Policy.pdf"
                                        target="_blank"><strong>International Relations Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/IPR Policy.pdf"
                                        target="_blank"><strong>IPR
                                            Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Research & Development Policy.pdf"
                                        target="_blank"><strong>Research & Development Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Sports Policy.pdf"
                                        target="_blank"><strong>Sports
                                            Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Teaching - Learning Policy.pdf"
                                        target="_blank"><strong>Teaching - Learning Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Training and Placement Policy.pdf"
                                        target="_blank"><strong>Training and Placement Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Teacher Training Policy.pdf"
                                        target="_blank"><strong>Teacher Training Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Transport Policy.pdf"
                                        target="_blank"><strong>Transport Policy</strong></a>

                                </li>
                                <li><a href="https://mits.ac.in/assets/pdf/iqac/Alumni Policy.pdf"
                                        target="_blank"><strong>Alumni Policy</strong></a>

                                </li>


                            </ul>


                        </div>
                    </div>


                    <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%"
                            height="1200" style="border:none;"></iframe>
                        <br><br><br>
                        <div class="heading mb-3">EOMS Policy</div>
                        <iframe src="https://mits.ac.in/public/uploads/naac/EOMS Policy.pdf" width="100%" height="700"
                            style="border:none;"></iframe> -->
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
        <br><br>
        <div class="heading mb-3">Action Taken Reports</div>
        <!-- <iframe src="https://mits.ac.in/public/uploads/naac/IQAC%20Policy.pdf" width="100%" height="500" style="border:none;"></iframe>  -->

        <!-- <h3 style="text-align:start"><span style="color:#09086f"><a href="https://mits.ac.in/public/uploads/naac/Composition%20of%20IQAC.pdf" target="_blank"><strong>IQAC Committee</strong></a></span></h3> -->
        <div class="program-list">
            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/naac/ATR 2021-22.pdf" target="_blank"><strong>Action
                                Taken Report 2021-22</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/ATR 2020-21.pdf" target="_blank"><strong>Action
                                Taken Report 2020-21</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/ATR 2019-20.pdf" target="_blank"><strong>Action
                                Taken Report 2019-20</strong></a>
                    </li>
                    <li><a href="https://mits.ac.in/public/uploads/naac/ATR 2018-19.pdf" target="_blank"><strong>Action
                                Taken Report 2018-19</strong></a>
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