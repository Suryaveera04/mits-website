@extends('layouts.app')
@section('content')

    <div class="inner-banner">
        <img src="https://mits.ac.in/public/uploads/departments/CE.png" alt="">
        <!-- <h1>Civil Engineering</h1> -->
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

                    <!-- Works both UG and PG -->
                    <!--         <li>
                    <a href="#tab-2" data-tab="tab-2">Under Graduate</a>
                </li>

             -->
                    <li>
                        <a href="#tab-3" data-tab="tab-3">Faculty</a>
                    </li>

                    <li>
                        <a href="#tab-7" data-tab="tab-7">Labs</a>

                    </li>
                    <!--<li>-->
                    <!--    <a href="#tab-5" data-tab="tab-5">Events </a>-->
                    <!--</li>-->

                    <li>
                        <a href="#tab-14" data-tab="tab-14"> Events</a>
                    </li>
                    <li>
                        <a href="#tab-8" data-tab="tab-8">Achievements</a>
                    </li>


                    <li>
                        <a href="#tab-9" data-tab="tab-9">Publications</a>
                    </li>
                    <!-- <li>
                                                                                                                    <a href="#tab-10" data-tab="tab-10">Survey</a>
                                                                                                                </li> -->
                    <!-- <li>
                                                                                                                    <a href="#tab-11" data-tab="tab-11">Mentor & Mentee</a>
                                                                                                                </li> -->
                    <!--<li>-->
                    <!--    <a href="#tab-12" data-tab="tab-12">Remedial Class</a>-->
                    <!--</li>-->
                    <li>
                        <a href="#tab2" data-tab="tab2">Consultancy</a>
                    </li>
                    <li>
                        <a href="#tab150" data-tab="tab150">Civil Engineering Notes</a>
                    </li>
                    <li>
                        <a href="#tab39" data-tab="tab39">Course Attainment</a>
                    </li>
                    <li>
                        <a href="#tab69" data-tab="tab69">Mentor &amp; Mentee</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/assets/pdf/stock-registers/Civil%20Stock%20Register.pdf"
                            data-tab="tab-1" target="_blank">Stock Register</a>
                    </li>
                    <li>
                        <a href="#tab81" data-tab="tab81">Survey</a>
                    </li>
                    <li>
                        <a href="#tab108" data-tab="tab108">Timetables</a>
                    </li>
                    <li>
                        <a href="#tab119" data-tab="tab119">Alumni</a>
                    </li>
                    <li>
                        <a href="#tab124" data-tab="tab124">Internships</a>
                    </li>
                    <li>
                        <a href="#tab136" data-tab="tab136">MoU</a>
                    </li>

                </ul>
            </div>
        </div>
    </div>

    <div class="e-notic-section cse-section tabs-content active pt-2" id="tab-1">
        <div class="container">
            <div class="dce-flex">
                <div class="left">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-tabs">
                            <li><a data-tab="sub-tab-1" href="#sub-tab-1" class="active">Department</a></li>

                            <li><a data-tab="sub-tab-24" href="#sub-tab-24">Faculty List </a>
                            </li>

                            <li><a data-tab="sub-tab-254" href="#sub-tab-254">BOS </a>
                            </li>

                            <li><a data-tab="sub-tab-232" href="#sub-tab-232">DAB </a>
                            </li>

                            <li><a data-tab="sub-tab-234" href="#sub-tab-234">PAC </a>
                            </li>

                            <li><a data-tab="sub-tab-265" href="#sub-tab-265">News Letter </a>
                            </li>

                            <li><a data-tab="sub-tab-266" href="#sub-tab-266">Magazine - TERRA </a>
                            </li>
                        </ul>
                    </div>
                    <div class="sub-tab-content pt-3 active" id="sub-tab-1">
                        <div class="heading">About <span>Us</span> </div>
                        <div class="text">
                            <p style="text-align:justify">The Department of Civil Engineering was established &nbsp;in the
                                year 2014.The Department offers 4-year B.Tech programme with a deep insight into the
                                discipline which enables the promising engineers to acquire the skills required to succeed
                                both individually as well as in Industry. Keeping in view of the technological advancement,
                                the department is fortified by the most qualified and experienced faculty. The department is
                                also well equipped with the modern laboratories.&nbsp;</p>

                            <p style="text-align:justify">The B.Tech. Programme under Department of Civil Engineering was
                                accredited by the National Board of Accreditation (NBA) of All India Council for Technical
                                Education (AICTE)</p>
                        </div>
                        <div class="flex vismis text-center mt-4">
                            <div class="vision">
                                <div class="icon">
                                    <img src="https://mits.ac.in/public/uploads/departments/94e7c1a3f0e8a232f6bea9405801ff8d.png"
                                        alt="">
                                </div>
                                <h2>Vision</h2>
                                <p>
                                <p style="text-align:justify">To grow as a globally recognized Civil Engineering Department
                                    through cutting-edge education and research to bring sustainable cultural, economic and
                                    social growth in the nation.</p>
                                </p>
                            </div>
                            <div class="mission">
                                <div class="icon">
                                    <img src="https://mits.ac.in/public/uploads/departments/vis.png" alt="">
                                </div>
                                <h2>Mission</h2>
                                <p>
                                <p style="text-align:justify">To provide modern educational tools and techniques to the
                                    students in order to enrich them to solve complex civil engineering problems.</p>

                                <p style="text-align:justify">To develop sustainable technologies and solutions for various
                                    organizations involved in developmental activities through consultancy and research
                                    services.</p>

                                <p style="text-align:justify">To foster the socio-economic and cultural upliftment in the
                                    region through formal and informal education.</p>
                                </p>
                            </div>
                        </div>
                        <div class="heading mt-4">Career Prospects </div>
                        <div class="text">
                            <p style="text-align:justify">All the engineering departments set very high aims for graduate
                                teaching. Our goal is to shape your professional future as engineers, to be creative and
                                innovative and to excel in your chosen field. Our degrees will also put you on the right
                                career path in sectors such as manufacturing, engineering consultancies, R&amp;D or
                                investment banking. An impressive proportion of graduates also go on to further education.
                            </p>
                        </div>
                    </div>
                    <!--dep> abouts start end-->

                    <div class="sub-tab-content" id="sub-tab-24">
                        <div class="research-box ">
                            <div class="publication-list">
                                <ul>
                                    <li><a href="https://mits.ac.in/public/uploads/departments/34609776fc6d3d8390a9657b4aa23f5a.pdf"
                                            target="_blank">Faculty List for the Academic Year 2024-25</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/departments/e69d899abe97fd5e36ed6550f0483aea.pdf"
                                            target="_blank">Faculty List for the Academic Year 2023-24</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/departments/824fd42977ce4aaacf2bb00033567041.pdf"
                                            target="_blank">Faculty List for the Academic Year 2022-23</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="publication-list">
                            <ul class="courses-tab">
                            </ul>
                        </div>
                        <!-- <div class="publication-list">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <ul class="courses-tab">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </ul>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->
                    </div>
                    <div class="sub-tab-content" id="sub-tab-254">
                        <div class="research-box ">
                            <div class="heading">
                                <div class="subheading">
                                    <div class="program-list">
                                        <div class="faculty-table">
                                            <h3>BoS</h3>

                                            <div class="publication-list">
                                                <ul>
                                                    <li><a href="https://mits.ac.in/public/uploads/departments/5ebd8d1eccab5799909d40d4136d8f51.pdf"
                                                            target="_blank">BoS 2024-25</a></li>
                                                    <li><a href="https://mits.ac.in/public/uploads/departments/94cd2c24256628213ab83695f17dd91d.pdf"
                                                            target="_blank">BoS 2023-24</a></li>
                                                    <li><a href="https://mits.ac.in/public/uploads/departments/37f010e623c44a947cb8707c492638b9.pdf"
                                                            target="_blank">BoS 2021-22</a></li>
                                                    <li><a href="https://mits.ac.in/public/uploads/departments/8ff87e720735b4f72d24c4345730eba3.pdf"
                                                            target="_blank">BoS 2019-20</a></li>
                                                    <li><a href="https://mits.ac.in/public/uploads/departments/bc33d1be7144127a3e4ffe62cf23c916.pdf"
                                                            target="_blank">BoS 2018-19</a></li>
                                                    <li><a href="https://mits.ac.in/public/uploads/departments/e78f50832c37e1fdb0fe53dd70b07d24.pdf"
                                                            target="_blank">BoS 2017-18</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <p>&nbsp;</p>
                                </div>
                            </div>
                        </div>
                        <div class="publication-list">
                            <ul class="courses-tab">
                            </ul>
                        </div>
                        <!-- <div class="publication-list">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <ul class="courses-tab">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </ul>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->
                    </div>
                    <div class="sub-tab-content" id="sub-tab-232">
                        <div class="research-box ">
                            <h3>Departmental Advisory Board</h3>
                        </div>
                        <div class="publication-list">
                            <ul class="courses-tab">
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/fb5e44d7665f44ca9232cc905fbad821.pdf"
                                        data-tab="tab-4" target="_blank">DAB 2023-24<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/93a33481b9901ab358ec8fc50aecbdb6.pdf"
                                        data-tab="tab-4" target="_blank">DAB 2022-23<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/a30e2a00c25317dd815ef1e313a75d95.pdf"
                                        data-tab="tab-4" target="_blank">DAB 2021-22<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/335fef3421ea7e7f789d04a2eb5eed55.pdf"
                                        data-tab="tab-4" target="_blank">DAB 2020-21<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/4092546250940eeed0e87e4bcf7bbdb8.pdf"
                                        data-tab="tab-4" target="_blank">DAB 2019-20<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/dee03e43857ae3ebf135d6dbc1acc99f.pdf"
                                        data-tab="tab-4" target="_blank">DAB 2018-19<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/778fecafab6da179a1c0f9b639185b35.pdf"
                                        data-tab="tab-4" target="_blank">DAB 2017-18<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                            </ul>
                        </div>

                    </div>
                    <div class="sub-tab-content" id="sub-tab-234">
                        <div class="research-box ">
                            <h3>Program Assessment Committee</h3>
                        </div>
                        <div class="publication-list">
                            <ul class="courses-tab">
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/4db1e62d5dd87a0209d5e9125d4244da.pdf"
                                        data-tab="tab-4" target="_blank">PAC 2024-25<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/e8a356e163801d10d94352a3b5e5b57a.pdf"
                                        data-tab="tab-4" target="_blank">PAC 2023-24<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/0532180613e8f28c29bcf6352279166e.pdf"
                                        data-tab="tab-4" target="_blank">PAC 2021-22<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/7e3a61f4830902ed330a46893e2cc8cc.pdf"
                                        data-tab="tab-4" target="_blank">PAC 2020-21<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/e856aab8a4b1ba4fa1458e82f6ed583a.pdf"
                                        data-tab="tab-4" target="_blank">PAC 2019-20<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/aa285dfcf2f99ad381b67ebb684c8694.pdf"
                                        data-tab="tab-4" target="_blank">PAC 2018-19<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                                <li>
                                    <a href="https://mits.ac.in/public/uploads/departments/52fad3d88a8c82febf2e77106fc7c143.pdf"
                                        data-tab="tab-4" target="_blank">PAC 2017-18<i
                                            class="fa-solid fa-arrow-right-long  "></i></a>
                                </li>
                            </ul>
                        </div>

                    </div>
                    <div class="sub-tab-content" id="sub-tab-265">
                        <div class="research-box ">
                            <div class="research-box">
                                <h3>News Letter</h3>

                                <div class="publication-list">
                                    <ul>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Ranchana News letter_2024-25.pdf"
                                                target="_blank">News Letter 2024-25</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Ranchana News letter_2023-24.pdf"
                                                target="_blank">News Letter 2023-24</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Ranchana News letter_2022-23.pdf"
                                                target="_blank">News Letter 2022-23</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/Ranchana News letter_2021-22.pdf"
                                                target="_blank">News Letter 2021-22</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="publication-list">
                            <ul class="courses-tab">
                            </ul>
                        </div>
                        <!-- <div class="publication-list">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <ul class="courses-tab">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </ul>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->
                    </div>
                    <div class="sub-tab-content" id="sub-tab-266">
                        <div class="research-box ">
                            <div class="research-box">
                                <h3>Magazine - TERRA</h3>

                                <div class="publication-list">
                                    <ul>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/TERRA-2023-24.pdf"
                                                target="_blank">TERRA 2023-2024</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/TERRA-2022-23.pdf"
                                                target="_blank">TERRA 2022-2023</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/TERRA-2021-22.pdf"
                                                target="_blank">TERRA 2021-2022</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/TERRA 2020-2021.pdf"
                                                target="_blank">TERRA 2020-2021</a></li>
                                        <li><a href="https://mits.ac.in/assets/pdf/civil/TERRA 2019-2020.pdf"
                                                target="_blank">TERRA 2019-2020</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="publication-list">
                            <ul class="courses-tab">
                            </ul>
                        </div>
                        <!-- <div class="publication-list">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <ul class="courses-tab">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </ul>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div> -->
                    </div>





                </div>

                <div class="dce-right">
                    <h2 class="bg-red">E-Notice Board</h2>
                    <div class="boxr news-event-slide owl-carousel ">
                        <div class="item">
                            <h3>Hands-on Training</h3>
                            <p class="text">
                            <p style="text-align:justify">A Hands-on Training on &quot;PRIMAVERA P6&quot; was organized by
                                Department of Civil Engineering Under the aegis of ASCE MITS Student Chapter from 25th May
                                to 06th June 2026.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Civil Engineering</h3>
                            <p class="text">
                            <p style="text-align:justify">The &quot;World Earth Day 2026&quot; was organized by Department
                                of Civil Engineering In Association with ASCE MITS Student Chapter, Department of Civil
                                Engineering in collaboration with IRC and Waste to Wealth Research Centre on 18th April
                                2026.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>World Water Day</h3>
                            <p class="text">
                            <p style="text-align:justify">&quot;World Water Day&quot; was organized by Department of Civil
                                Engineering in association with ED Cell &amp; Builders Club Under the aegis of ASCE MITS
                                Student Chapter on 23rd March 2026.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>CITA&#039;26</h3>
                            <p class="text">
                            <p style="text-align:justify">A National Level Technical Symposium CITA&#39;26 was organized by
                                ASCE MITS Student Chapter In association with Department of Civil Engineering on 7th March
                                2026.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Workshop</h3>
                            <p class="text">
                            <p style="text-align:justify">A Workshop on &quot;Design Thinking, Critical Thinking &amp;
                                Innovation Design&quot; was organized by Department of Civil Engineering in association with
                                ASCE MITS Student Chapter, Institution&rsquo;s Innovation Council (IIC), ED Cell &amp;
                                Builders club on 31st January 2026.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Guest Lecture</h3>
                            <p class="text">
                            <p style="text-align:justify">A Guest Lecture on &quot;Hydraulics&quot; was organized by
                                Department of Civil Engineering in Association with ASCE Student Chapter in Collaboration
                                with IIIC on 6th January 2026.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Workshop</h3>
                            <p class="text">
                            <p style="text-align:justify">A Three-Day Workshop on &ldquo;Advancing Civil Engineering Careers
                                Through Research, Innovation, Industry Engagement and Global Opportunities&rdquo; was
                                organized by Department of Civil Engineering In collaboration with MITS Alumni Welfare
                                Association &amp; ASCE MITS Student Chapter from 22nd to 24th December 2025.<br />
                                &nbsp;</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Alumni Guest Lecture</h3>
                            <p class="text">
                            <p style="text-align:justify">An Alumni Guest Lecture on &ldquo;AI-Driven Metamaterials for
                                Advanced Civil Engineering Applications&rdquo; was organized by Department of Civil
                                Engineering In collaboration with MITS Alumni Welfare Association &amp; ASCE MITS Student
                                Chapter on 17th December 2025.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Civil Alumni Meet-2025</h3>
                            <p class="text">
                            <p style="text-align:justify">The &quot;Civil Alumni Meet-2025&quot; was organized by Department
                                of Civil Engineering in association with MITS Alumni Welfare Association on 01st November
                                2025.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Guest Lecture</h3>
                            <p class="text">
                            <p style="text-align:justify">A Guest Lecture on &quot;(Bio) Electrochemical Solutions for
                                Environmental Sustainability: Water Remediation, Biohydrogen Production and Soil
                                Enhancement&quot; was organized by Department of Civil Engineering in association with ASCE
                                MITS Student Chapter and Builders Club on 10th October 2025.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Faculty Development Programme</h3>
                            <p class="text">
                            <p style="text-align:justify">A Five-Day Faculty Development Programme on &ldquo;AICE 2025:
                                Advances in Intelligent Civil Engineering&rdquo; was organized by Department of Civil
                                Engineering from 10th to 14th September 2025.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>World Ozone Day</h3>
                            <p class="text">
                            <p style="text-align:justify">An awareness programme on &quot;World Ozone Day&quot; was
                                organized by Department of Chemistry on 16th September 2025.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Hands-on Training Session</h3>
                            <p class="text">
                            <p style="text-align:justify">A Hands-on Training on &quot;CRM and PRIMAVERA&quot; was organized
                                by Department of Civil Engineering In Collaboration with Training and Placement Cell, MITS
                                from 18th to 23rd August 2025.</p>
                            </p>
                        </div>
                        <div class="item">
                            <h3>Guest Lecture</h3>
                            <p class="text">
                            <p style="text-align:justify">A Guest Lecture on &ldquo;World Environment Day&rdquo; was
                                organized by Department of Civil Engineering in Collaboration with MITS- NSS Unit &amp; IIC
                                on 05th June 2025.&nbsp;</p>
                            </p>
                        </div>
                    </div>

                    <h2 class="bg-red">Courses <a href="">View All Courses</a></h2>
                    <div class="boxr">

                        <div class="border-bottom bx">


                            <h3>B.Tech - Four year program</h3>
                            <p class="text">Civil Engineering</p>
                            <div class="course-pdf">

                                <a
                                    href="https://mits.ac.in/public/uploads/courseattainment/ed46c87d7524601b5488d7516cf131d5.pdf">PEOs
                                    &amp; PSOs<i class="fa-solid fa-arrow-right-long"></i></a>

                            </div>
                        </div>
                    </div>

                    <h2 class="bg-red">Contact Us</h2>
                    <div class="boxr">
                        <h3>Dr. Vijayakumar Natesan</h3>
                        <h4>Head of the Department - Civil</h4>
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                <p>Madanapalle Institute of Technology &amp; Science<br />
                                    Deemed to be University<br />
                                    Madanapalle-Kadiri Road<br />
                                    kurabalakota Mandal, Madanapalle-517325<br />
                                    Andhra Pradesh, India</p>
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone : </span>
                                    +91-9100973371; 8571-280255; 280706
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                        data-cfemail="aac9c3dcc3c6c2c5ceeac7c3ded984cbc984c3c4">[email&#160;protected]</a>
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>




        </div>
    </div>

    <!--dep> abouts tab end-->
    <div class="cse-section tabs-content" id="tab-2">
        <div class="container">
            <div class="heading">Under <span>Graduate</span> </div>
            <div class="rearch-flex mt-4">
                <div class="left">
                    <ul class="courses-tab">
                        <li><a href="#ug-tab7" data-tab="ug-tab7">UG <i class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab9" data-tab="ug-tab9">Time Table <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab78" data-tab="ug-tab78">Academic Syllabus <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                    </ul>
                </div>
                <div class="right course-tabs-content" id="ug-tab7">
                    <div class="research-box ">
                        <div class="research-box">
                            <h3>Bachelor of Technology (B.Tech) Program</h3>

                            <p style="text-align:justify">The Department has the best undergraduate program required for the
                                Civil Industry. The course curriculum for&nbsp;the undergraduate&nbsp;program gives the
                                flexibility to the students to prepare for advanced specializations. The department commits
                                to offer a set of electives so that students can plan their academic program in
                                advance.&nbsp;The course structure provides a right mix of compulsory and elective courses.
                            </p>

                            <h3>Curriculum</h3>

                            <p style="text-align:justify">The B.Tech Program is divided into two distinct parts. A student
                                has to go through a common program called Core Curriculum. Most of the core curriculum is
                                completed in the first four semesters. The last four semesters have many professional
                                courses to initiate the students &nbsp;towards the topics in Information Technology.</p>

                            <p style="text-align:justify">The Core Curriculum is a &nbsp;package of compulsory courses in
                                Physics, Chemistry, Mathematics, Engineering Sciences and Technical Arts.</p>

                            <p style="text-align:justify">The Professional Curriculum consists of courses and Project Work.
                                There are some compulsory courses along with a significant number of professional electives
                                as well.<br />
                                &nbsp;</p>
                        </div>
                    </div>
                    <!-- minar start -->
                    <!-- minar end -->
                </div>
                <div class="right course-tabs-content" id="ug-tab9">
                    <div class="research-box ">
                        <h3 style="text-align:start"><span style="font-size:20px"><span style="color:#27435a">Master Time
                                    Tables</span></span></h3>

                        <div class="heading">
                            <div class="subheading">
                                <div class="program-list">
                                    <div class="faculty-table">
                                        <ul>
                                            <li style="text-align:left"><span style="color:#09086f"><a
                                                        href="https://mits.ac.in/assets/pdf/civil/B.Tech II Year 2025-26 I Semester Timetable.pdf"
                                                        target="_blank"><strong>B.Tech II Year 2025-26 I Semester
                                                            Timetable</strong></a></span></li>
                                            <li style="text-align:left"><span style="color:#09086f"><a
                                                        href="https://mits.ac.in/assets/pdf/civil/B.Tech III Year 2025-26 I Semester Timetable.pdf"
                                                        target="_blank"><strong>B.Tech III Year 2025-26 I Semester
                                                            Timetable</strong></a></span></li>
                                            <li style="text-align:left"><span style="color:#09086f"><a
                                                        href="https://mits.ac.in/assets/pdf/civil/B.Tech IV Year 2025-26 I Semester Timetable.pdf"
                                                        target="_blank"><strong>B.Tech IV Year 2025-26 I Semester
                                                            Timetable</strong></a></span></li>
                                        </ul>

                                        <p>&nbsp;</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h3 style="text-align:start"><span style="font-size:20px"><span style="color:#27435a">Individual
                                    Faculty Time Tables</span></span></h3>

                        <div class="heading">
                            <div class="subheading">
                                <div class="program-list">
                                    <div class="faculty-table">
                                        <ul>
                                            <li style="text-align:left"><span style="color:#09086f"><a
                                                        href="https://mits.ac.in/assets/pdf/civil/Individual TT for II Sem for AY 2023-24 Time Table.pdf"
                                                        target="_blank"><strong>Individual Faculty
                                                            Timetables</strong></a></span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p>&nbsp;</p>
                    </div>
                    <!-- minar start -->
                    <!-- minar end -->
                </div>
                <div class="right course-tabs-content" id="ug-tab78">
                    <div class="research-box ">
                        <div class="heading">
                            <div class="subheading">
                                <p>&nbsp;</p>

                                <div class="program-list">
                                    <div class="faculty-table">
                                        <p><a href="https://mits.ac.in/public/uploads/ugc/B.Tech CIVIL-R23.pdf"
                                                target="_blank">Course Structure &amp; Syllabi (R23) B.Tech Programmes -
                                                Civil Engineering </a></p>

                                        <p><a href="https://mits.ac.in/public/uploads/ugc/154a65e3ffc9de61dcdd86f25e35f324.pdf"
                                                target="_blank">Course Structure &amp; Syllabi (R20) B.Tech Programmes -
                                                Civil Engineering </a></p>
                                    </div>
                                </div>

                                <p>&nbsp;</p>
                            </div>
                        </div>
                    </div>
                    <!-- minar start -->
                    <!-- minar end -->
                </div>
            </div>
        </div>
    </div>



    <div class="cse-section tabs-content" id="tab-18">
        <div class="container">
            <div class="heading">Post <span>Graduate</span> </div>
            <div class="rearch-flex mt-4">
                <div class="left">
                    <ul class="courses-tab">
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <div class="cse-section tabs-content faculty-sec department-faculty" id="tab-3">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-start fac-dec">
                <div class="heading">Faculty</div>

            </div>



            <div class="fac-content-dec">

                <ul class="d-flex flex-wrap justify-content-start">
                    <li>
                        <div class="place-icon">
                            <img src="https://mits.ac.in/public/uploads/faculty/Deepankar Roy.JPG" alt="">
                        </div>
                        <div class="fac-dec">
                            <h3>Dr. Dipankar Roy</h3>
                            <p> Professor &amp; Dean - School of Engineering <br>
                                Ph.D. (University of Pisa, Italy)<br>
                                Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                    data-cfemail="325640565b42535c595340405d4b725f5b46411c53511c5b5c">[email&#160;protected]</a>
                            </p>
                            <a href="https://mits.ac.in/facultyprofile/1" target="_blank">View Profile</a>
                        </div>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="https://mits.ac.in/public/uploads/faculty/Dr. Sudheer Kumar.JPG" alt="">
                        </div>
                        <div class="fac-dec">
                            <h3>Dr. Sudheer Kumar Yantrapalli</h3>
                            <p> Assoc. Professor <br>
                                Ph.D. (NIT, Warangal)<br>
                                Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                    data-cfemail="d6a5a3b2beb3b3a4bda3bbb7a4af96bbbfa2a5f8b7b5f8bfb8">[email&#160;protected]</a>
                            </p>
                            <a href="https://mits.ac.in/facultyprofile/5" target="_blank">View Profile</a>
                        </div>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="https://mits.ac.in/public/uploads/faculty/Dr. Ashok.JPG" alt="">
                        </div>
                        <div class="fac-dec">
                            <h3>Dr. Ashok Julaganti</h3>
                            <p> Sr. Assistant Professor <br>
                                Ph.D. (IIT, Guwahati)<br>
                                Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                    data-cfemail="1c786e7d6f747377765c7175686f327d7f327572">[email&#160;protected]</a>
                            </p>
                            <a href="https://mits.ac.in/facultyprofile/1131" target="_blank">View Profile</a>
                        </div>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="https://mits.ac.in/public/uploads/faculty/Dr. Vijayakumar Natesan.JPG" alt="">
                        </div>
                        <div class="fac-dec">
                            <h3>Dr. Vijayakumar Natesan</h3>
                            <p> Asst. Professor &amp; Head <br>
                                Ph.D. (IIT, Hyderabad)<br>
                                Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                    data-cfemail="cfabbdb9a6a5aeb6aea4baa2aebda18fa2a6bbbce1aeace1a6a1">[email&#160;protected]</a>
                            </p>
                            <a href="https://mits.ac.in/facultyprofile/7" target="_blank">View Profile</a>
                        </div>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="https://mits.ac.in/public/uploads/faculty/Venkatesh Verma.JPG" alt="">
                        </div>
                        <div class="fac-dec">
                            <h3>Dr. T. Venkatesh Varma</h3>
                            <p> Asst. Professor <br>
                                Ph.D. (IIT, Indore)<br>
                                Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                    data-cfemail="04607672616a6f657061776c72657669657044696d70772a65672a6d6a">[email&#160;protected]</a>
                            </p>
                            <a href="https://mits.ac.in/facultyprofile/1067" target="_blank">View Profile</a>
                        </div>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="https://mits.ac.in/public/uploads/faculty/Dr. Imran Kuttagola.JPG" alt="">
                        </div>
                        <div class="fac-dec">
                            <h3>Dr. Imran Kuttagola</h3>
                            <p> Asst. Professor <br>
                                Ph.D. (NIT, Karnataka)<br>
                                Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                    data-cfemail="7e17130c1f10150b0a0a1f1911121f3e13170a0d501f1d501710">[email&#160;protected]</a>
                            </p>
                            <a href="https://mits.ac.in/facultyprofile/680" target="_blank">View Profile</a>
                        </div>
                    </li>
                </ul>

                <div class="d-flex flex-wrap justify-content-start fac-dec">
                    <div class="heading">Technical Staff</div>

                </div>



                <div class="fac-content-dec">

                    <ul class="d-flex flex-wrap justify-content-start">


                        <li>
                            <div class="place-icon">
                                <img src="https://mits.ac.in/public/uploads/faculty/Mrs.Anitha.png" alt="">
                            </div>
                            <div class="fac-dec">
                                <h3>Mrs. Kandukuri Anitha</h3>
                                <p> Asst. Professor <br>
                                    M.Tech., (Ph.D.) (Mohan Babu University)<br>
                                    Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                        data-cfemail="0667686f726e676d466b6f7275286765286f68">[email&#160;protected]</a>
                                </p>
                                <a href="https://mits.ac.in/facultyprofile/13" target="_blank">View Profile</a>
                            </div>
                        </li>
                        <li>
                            <div class="place-icon">
                                <img src="https://mits.ac.in/public/uploads/faculty/Mr. P. Sabarishkumar.JPG" alt="">
                            </div>
                            <div class="fac-dec">
                                <h3>Mr. P. Sabarishkumar</h3>
                                <p> Asst. Professor <br>
                                    M.E.<br>
                                    Email: <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                        data-cfemail="2457454645564d574c4f514945565464494d50570a45470a4d4a">[email&#160;protected]</a>
                                </p>
                                <a href="https://mits.ac.in/facultyprofile/517" target="_blank">View Profile</a>
                            </div>
                        </li>

                    </ul>
                </div>


            </div>
        </div>
    </div>
    <!--tab 7 starts here-->

    <div class="cse-section tabs-content" id="tab-7">
        <div class="container">
            <div class="heading mb-4">Lab</div>
            <iframe src="https://mits.ac.in/public/uploads/departments/Civil Engineering Labs.pdf" height="700"
                width="100%">Lab</iframe>
        </div>
    </div>

    <!--end-->

    <div class="cse-section tabs-content" id="tab-5">
        <div class="container">
            <div class="heading">Event</div>
            <div class="d-flex flex-wrap event-update">
                <div class="program-list">
                    <ul style="list-style-type:disc">
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering organized
                                &ldquo;ENGINEERS&rsquo; DAY&rdquo; on 15 September 2022, commemorating the birth
                                Anniversary
                                of Sir M.Visvesvaraya.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/ENGINEERS%20DAY%20CELEBRATION%202022.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A National Level Student Symposium Civil Engineering Technical
                                Augury (CITA&rsquo;22) was organized by Dept of Civil Engineering MITS on 30th May
                                2022<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/A%20Report%20on%20National%20Level%20Student%20Symposium%20CITA.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">&quot;An Industrial Visit to ROOF INDIA Exhibition was
                                organized
                                by the Dept. of Civil on 21 - 23 April 2022.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Report%20on%20industry%20visit%20civil.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">&quot;World Water Day&quot; was organized by Department of
                                Civil
                                Engineering on 22nd March 2022.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/WORLD%20WATER%20DAY%202022-min.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">Alumni webinar on Path to Higher Studies in USA was organized
                                by
                                Department of Civil Engineering on 16th March 2022.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Alumni%20webinar%20on%20Path%20to%20Higher%20Studies%20in%20USA.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;Climate Change And Its Impact on
                                Environment&quot; was organized by Department of Civil Engineering on 3rd March
                                2022.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Climate%20change%20and%20its%20impact%20on%20environment-min.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">World Water Day was organized by Department of Civil
                                Engineering
                                on 22nd March 2021.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/WORLD%20WATER%20DAY%202021.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Six days workshop on &quot;Revit Architecture&quot; for
                                B.Tech
                                III Year Civil students organized by Department of Civil Engineering and Collaboration
                                with
                                APSSDC on 17th March 2021.</p>
                        </li>
                        <li>
                            <p style="text-align:justify">Industrial Visit to Mettur Dam, Salem, Tamil Nadu was
                                organized by
                                Department of Civil Engineering on 08 February 2020.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Industrial%20Visit%20to%20Mettur%20Dam-min.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">An Awareness Programme on &ldquo;Water Supply and Wastewater
                                Engineering&rdquo; for B.Tech students was organized by Department of Civil on 25th
                                October
                                2019.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Guest%20lecture_water%20supply.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">World Water Monitoring Day was organized by Department of
                                Civil on
                                18th September 2019.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/World%20Water%20Monitoring%20Day.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering organized
                                &ldquo;ENGINEERS&rsquo; DAY&rdquo; on 15th September 2019 commemorating the Birth
                                Anniversary of Sir M.Visvesvaraya.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Engineers'%20Day%20Report.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">An Awareness program on &ldquo;Jal Shakti Abhiyan Jal
                                Divas&rdquo;
                                was organized by Department of Civil Engineering on 22nd July 2019.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Jal%20Shakti%20Abhiyan.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A One Day National Level Students&#39; Technical Symposium
                                CITA -
                                2K19 was organized by Department of Civil Engineering on 04th April 2019.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/CITA-19-min.pdf" target="_blank">Click
                                    Here
                                    For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;Geo-technical Aspects in Ground
                                Improvement&quot; organized by Department of Civil Engineering on 22nd February
                                2019.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Geotechnical%20Aspects%20in%20Ground%20Improvement.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">An Industrial Visit to Polavaram Dam Project was organized by
                                the
                                Dept. of Civil on 28 - 29 January 2019.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Polavaram%20Dam%20Project-min.pdf"
                                    target="_blank">Click Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Two-day National level workshop on &ldquo;VSSC/ISRO&rsquo;s
                                FEASTSMT FEA Technology&quot; was organized by the Department of Civil Engineering at
                                MITS
                                on 17 - 18 December 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/VSSC-ISRO-min.pdf" target="_blank">Click
                                    Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on Condition Assessment &amp; Non Destruction
                                Testing of Concrete: Basics, Importance and Methods was organized by Dept. of Civil on
                                20th
                                December 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Condition%20Assessment%20and%20Non-Destructive%20Testing%20of%20Concrete-min.pdf"
                                    target="_blank">Click Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">An Awareness Programme on &ldquo;PRE Engineering
                                buildings&rdquo;
                                was organized by the Department of Civil Engineering at MITS on 5th December 2018.</p>
                        </li>
                        <li>
                            <p style="text-align:justify">A seminar on &quot;Career Planning and Opportunities in
                                Building
                                Information and modelling (BIM) Industry&quot; Department of Civil Engineering on 26th
                                September 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Career%20Planning%20and%20Opportunities%20in%20Building%20Information%20and%20modelling%20(BIM)%20Industry.pdf"
                                    target="_blank">Click Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering organized
                                &ldquo;ENGINEERS&rsquo; DAY&rdquo; on 15th September 2018 commemorating the birth
                                Anniversary of Sir M.Visvesvaraya.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/engineersday2018-min.pdf"
                                    target="_blank">Click Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering organized One-day Guest
                                Lecture on &ldquo;Construction Project Management&rdquo; on 4th August 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Construction%20Project%20Management-min.pdf"
                                    target="_blank">Click Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering organized a two day hands
                                on
                                training on Total Station to B.Tech- III Year II semester students on 21 - 22 April
                                2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Training%20on%20Total%20Station-min.pdf"
                                    target="_blank">Click Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &ldquo;Design of Tall Structures&rdquo; was
                                organized by the Department of Civil Engineering for M.Tech and B.Tech students in the
                                forenoon session on 7 April 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Design%20of%20Tall%20Structures-min.pdf"
                                    target="_blank">Click Here For Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A One Day National Level Technical Symposium CITA&#39;18
                                organized
                                by Department of Civil Engineering on 27th March 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/CITA-18-min.pdf" target="_blank">Click
                                    Here
                                    For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &ldquo;Shell Structures&rdquo; was
                                organized by
                                the Department of Civil Engineering for M.Tech and B.Tech students in the forenoon
                                session
                                on 28 March 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/One%20Day%20Guest%20Lecture%20on%20Shell%20Structures-min.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &ldquo;Concrete Technology and Field
                                Issues&rdquo; was organized by the Department of Civil Engineering for M.Tech and B.Tech
                                students, in the forenoon session on 07th March, 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Concrete%20Technology%20and%20Field%20Issues%20by%20UltraTech%20Cement.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &ldquo;Orientation and Career Guidance to
                                Civil
                                Engineering Students&rdquo; organized by Department of Civil Engineering on 09th
                                February
                                2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Orientation%20and%20Career%20Guidance%20to%20Civil%20Engineering%20Students-min.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on Conceptual Design of Earthquake Resistant
                                Structures for B.Tech &amp; M.Tech Civil students organized by Dept. of Civil on
                                19-01-2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Conceptual%20Design%20of%20Earthquake%20Resistant%20Structures.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">Inauguration of Advanced Concrete Technology Laboratory was
                                organised by Department of Civil Engineering on 1st January 2018.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Advanced%20Concrete%20Technology.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">An Industrial Visit to &ldquo;Architecture, Construction and
                                Engineering (ACE) Tech-2017&rdquo; held at Bangalore International Exhibition Center,
                                Tumkur
                                Road, Bangalore, Karnataka on 8th October 2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/ACE%20Tech-2017.pdf" target="_blank">Click
                                    Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A One Day National Level Workshop on &ldquo;REPAIR AND
                                REHABILITATION OF STRUCTURES&rdquo; was organized by Department of Civil Engineering on
                                26th
                                September 2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/REPAIR%20AND%20REHABILITATION%20OF%20STRUCTURES.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;Steel concrete composite high rise
                                building construction&quot; was organized by Dept. of Civil on 15th September
                                2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Steel%20Concrete%20Composite%20High%20Rise%20Building%20Construction.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering organised
                                &ldquo;ENGINEERS&rsquo; DAY&rdquo; was organized by Dept. of Civil on 15th September
                                2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/ENGINEERS%20DAY%20CELEBRATION%202017.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">Industrial Visit to Ready Mix Concrete Plant, Tar Plant at
                                Piler
                                &amp; Bahuda Dam at Nimmanapalle was organized by Dept. of Civil Engineering on 9th
                                September 2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Bahuda%20Dam.pdf">Click Here For Report
                                    on
                                    Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">One Day Hands-on Training on &quot;Advanced Non-Destructive
                                Testing for In-Situ Concrete&quot; was organized by Dept. of Civil on 1st Sepetember
                                2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Advanced%20Non-Destructive%20Testing%20For%20In-Situ%20Concrete.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">An Interaction Programme on &ldquo;Neeru Pragathi
                                Udyamam&rdquo;
                                was organized by Dept.of Civil Engineering on 24th May 2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/NEERU%20PRAGATHI%20UDYAMAM.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A One Day National Level Technical Symposium CITA&#39;17 was
                                organized by Department of Civil Engineering on 12th April 2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/CITA%E2%80%9917.pdf" target="_blank">Click
                                    Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;Structural Analysis - An
                                Overview&quot;
                                by Dr. M. Sunil Kumar for B.Tech II &amp; III year students was organized by Dept. of
                                Civil
                                on 30th March 2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Guest%20Lecture%20on%20Structural%20Analysis%20-%20An%20Overview.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;New Construction Materials for Roads
                                and
                                Buildings&quot; for B.Tech Students was organized by Dept. of Civil on 28th February
                                2017.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/New%20Construction%20Materials%20for%20Roads%20And%20Buildings.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering conducted &ldquo;Building
                                Materials Day&rdquo; was organized by Dept. of Civil on 02nd November 2016.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Building%20Materials%20Day%20Exhibition.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;Recent Advances in Concrete
                                Technology&quot; was organized by Dept. of Civil on 05-10-2016 by resource person Dr. N.
                                Krishna Murthy organized by Dept. of Civil on 05-10-2016.</p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;Sustainability in Road Infrastructure
                                &amp; Career Opportunities in Transportation Engg.&quot; by resource person Prof.
                                Amaranatha
                                Reddy organized by Dept. of Civil on 17-09-2016.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Sustainability%20in%20Road%20Infrastructure.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A Guest Lecture on &quot;Smart City Development&quot; by
                                resource
                                person Dr. Majumdar Pradeep Kumar was organized by Dept. of Civil on 09-08-2016.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Smart%20City%20Development.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A One Day National Level Students Technical Symposium
                                CITA&#39;16
                                was organized by Department of Civil Engineering on 12th of April 2016.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/CITA%E2%80%9916.pdf" target="_blank">Click
                                    Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">A One day workshop on &quot;Advanced Surveying Methods&quot;
                                was
                                organized by Department of Civil on 04-04-16.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Advanced%20Surveying%20Methods.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Department of Civil Engineering conducted &ldquo;Building
                                Materials Day 2K15&rdquo; on 17th November 2015.<br />
                                <a href="https://mits.ac.in/Building%20Materials%20Day/" target="_blank">Click Here For
                                    Event Details</a>
                            </p>
                        </li>
                        <li>
                            <p style="text-align:justify">The Engineer&#39;s Day Celebrations 2015 was Organized by
                                Department of Civil Engineering on 15th September 2015.<br />
                                <a href="https://www.mits.ac.in/assets/pdf/civil/Engineers%20day%20celebrations%20report%202015-min.pdf"
                                    target="_blank">Click Here For Report on Event</a>
                            </p>
                        </li>
                    </ul>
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
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/Faculty Achievement AY 2024-25.pdf"
                            target="_blank">Civil Faculty Achievements 2024-25</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/8cef9ab146b2536bbd9e9df39911fbdb.pdf"
                            target="_blank">Civil Faculty Achievements 2023-24</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/Faculty achievement AY 2022-23.pdf"
                            target="_blank">Civil Faculty Achievements 2022-23</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/b3a5434456c61bdef9f3b6f6c61881fb.pdf"
                            target="_blank">Civil Faculty Achievements 2021-22</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/1b875ca6317302cade374a47da794de7.pdf"
                            target="_blank">Civil Faculty Achievements 2020-21</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/7a1de28bb33192200a79f2c9cefbd7bb.pdf"
                            target="_blank">Civil Faculty Achievements 2019-20</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/f500cec70cb8ded01c728f2e2f58eb8e.pdf"
                            target="_blank">Civil Faculty Achievements 2018-19</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/facultyachievement/760ef8f699bd3b18336dbcda31c3d45b.pdf"
                            target="_blank">Civil Faculty Achievements 2017-18</a>
                    </li>
                </ul>

            </div>
            <div class="faculty-achievment">
                <div class="heading">Student <span>Achievements</span></div>
                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Student Achievement AY 2024-25.pdf"
                            target="_blank">Civil Student Achievements 2024-25</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Civil Student Achievements 2023-24-min.pdf"
                            target="_blank">Civil Student Achievements 2023-24</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Civil Student Achievements 2022-23-min.pdf"
                            target="_blank">Civil Student Achievements 2022-23</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Civil Student Achievements 2021-22-min.pdf"
                            target="_blank">Civil Student Achievements 2021-22</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Civil Student Achievements 2020-21-min.pdf"
                            target="_blank">Civil Student Achievements 2020-21</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Civil Student Achievements 2019-20-min.pdf"
                            target="_blank">Civil Student Achievements 2019-20</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Civil Student Achievements 2018-19-min.pdf"
                            target="_blank">Civil Student Achievements 2018-19</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/studentachievement/Civil Student Achievements 2017-18-min.pdf"
                            target="_blank">Civil Student Achievements 2017-18</a>
                    </li>
                </ul>

            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-9">
        <div class="container">
            <div class="heading">List of Publications</div>
            <div class="publication-list">
                <div class="subheading mt-5"> </div>

                <ul>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Civil Publications 2024-2025.pdf"
                                target="_blank"><strong>Faculty Publications 2024-2025</strong></a></span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Civil-2023-2024.pdf"
                                target="_blank"><strong>Faculty Publications 2023-2024</strong></a></span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Civil-2022-2023.pdf"
                                target="_blank"><strong>Faculty Publications 2022-2023</strong></a></span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Civil-2021-2022.pdf"
                                target="_blank"><strong>Faculty Publications 2021-2022</strong></a></span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Civil-2020-2021.pdf"
                                target="_blank"><strong>Faculty Publications 2020-2021</strong></a></span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Faculty Publication 19-20.pdf"
                                target="_blank"><strong>Faculty Publications 2019-2020 </strong></a> </span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Faculty Publication 18-19.pdf"
                                target="_blank"><strong>Faculty Publications 2018-2019</strong></a> </span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Faculty Publication 17-18.pdf"
                                target="_blank"><strong>Faculty Publications 2017-2018</strong></a> </span></li>
                    <li style="text-align:left"><span style="color:#09086f"><a
                                href="https://mits.ac.in/assets/pdf/civil/Faculty Publication 16-17.pdf"
                                target="_blank"><strong>Faculty Publications 2016-2017</strong></a> </span></li>
                </ul>

                <div class="subheading mt-5">Patents </div>

                <div class="heading">
                    <div class="subheading">
                        <p>&nbsp;</p>

                        <div class="program-list">
                            <div class="faculty-table">
                                <ul>
                                    <li style="text-align:left"><span style="color:#09086f"><a
                                                href="https://mits.ac.in/assets/pdf/civil/civil patent 24-25.pdf"
                                                target="_blank"><strong>Patents 2024-2025</strong></a></span></li>
                                    <li style="text-align:left"><span style="color:#09086f"><a
                                                href="https://mits.ac.in/assets/pdf/civil/civil patent 23-24.pdf"
                                                target="_blank"><strong>Patents 2023-2024</strong></a></span></li>
                                    <li style="text-align:left"><span style="color:#09086f"><a
                                                href="https://mits.ac.in/assets/pdf/civil/civil patent 22-23.pdf"
                                                target="_blank"><strong>Patents 2022-2023</strong></a></span></li>
                                </ul>
                            </div>
                        </div>

                        <p>&nbsp;</p>
                    </div>
                </div>

                <!--<ul>-->
                <!--    -->
                <!--    <li>-->
                <!--        <a href="https://mits.ac.in/public/uploads/publications/Faculty Publication 19-20.pdf"-->
                <!--            target="_blank"></a>-->
                <!--    </li>-->
                <!--    -->
                <!--    <li>-->
                <!--        <a href=""-->
                <!--            target="_blank">Patents</a>-->
                <!--    </li>-->
                <!--    -->
                <!--</ul>-->
            </div>

        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-10">
        <div class="container">
            <div class="heading">Surveys from <span>Stakeholders</span></div>
            <div class="publication-list">
                <ul>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/surveys/employer feedback.pdf" target="_blank">2019-20
                            Academic Year Surveys from Employer Feedback</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/surveys/faculty feedback.pdf" target="_blank">2019-20
                            Academic Year Surveys from Faculty Feedback</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/surveys/parent feedback.pdf" target="_blank">2019-20
                            Academic Year Surveys from Parent Feedback</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/surveys/curriculum by students.pdf"
                            target="_blank">2019-20 Academic Year Surveys from Curriculum by Students</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/public/uploads/surveys/alumni 2019.pdf" target="_blank">2019-20
                            Academic
                            Year Surveys from Alumni 2019</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <!--new tab-->
    <div class="cse-section tabs-content" id="tab2">
        <div class="container">
            <p>&nbsp;</p>

            <div class="heading">
                <div class="subheading">
                    <div class="program-list">
                        <div class="faculty-table">
                            <div class="publication-list">
                                <ul>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/Consultancy for AY 2023-24.pdf"
                                            target="_blank">Consultancy for AY 2023-24</a></li>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/Consultancy for AY 2022-23.pdf"
                                            target="_blank">Consultancy for AY 2022-23</a></li>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/Consultancy for AY 2021-22.pdf"
                                            target="_blank">Consultancy for AY 2021-22</a></li>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/Consultancy for AY 2019-20.pdf"
                                            target="_blank">Consultancy for AY 2019-20</a></li>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/Consultancy for AY 2018-19.pdf"
                                            target="_blank">Consultancy for AY 2018-19</a></li>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/Consultancy for AY 2017-18.pdf"
                                            target="_blank">Consultancy for AY 2017-18</a></li>
                                </ul>
                            </div>
                        </div>

                        <p>&nbsp;</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab150">
        <div class="container">
            <div class="heading">
                <div class="subheading">
                    <div class="program-list">
                        <div class="faculty-table">
                            <div class="common-table py-3">
                                <h3><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Department of Civil
                                        Engineering<br />
                                        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Five-Day Faculty
                                        Development Programme (Hybrid Mode)<br />
                                        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&ldquo;AICE
                                        2025: Advances in Intelligent Civil Engineering&rdquo;</strong></h3>

                                <table cellspacing="0" class="MsoTableGrid"
                                    style="border-collapse:collapse; border:medium; height:1504px; width:951px">
                                    <tbody>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:56px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt">S.No.</span></strong></span>
                                                </p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:359px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt">Resource
                                                                Person</span></strong></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt">Link</span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">10-Sep-2025, Wednesday (Time:
                                                                    2.30-4.30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">1</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr. Dipankar
                                                                    Roy</span></strong><br />
                                                            <span style="font-size:12.0pt">Dept. of Civil Eng.,
                                                                MITS<br />
                                                                <strong>Topic:</strong> AI applications in Civil
                                                                Engineering</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/BKbv6dv1wAg?si=JdF_aPlrG9AO47GX"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/BKbv6dv1wAg?si=JdF_aPlrG9AO47GX</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">11-Sep-2025, Thursday. (Time:
                                                                    2.30-4.30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">2</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr. Arkopal Kishore
                                                                    Goswami</span></strong><br />
                                                            <span style="font-size:12.0pt">RCGSIDM, IIT Kharagpur<br />
                                                                <strong>Topic:</strong> Transport &amp; Environment -
                                                                The
                                                                Role of Urban Transport
                                                                Electrification</span></span></span>
                                                </p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/KAaBtYsWbT0?si=1xFe-cZ5OIMwIze1"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/KAaBtYsWbT0?si=1xFe-cZ5OIMwIze1</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">12-Sep-2025, Friday (Time:
                                                                    10:30
                                                                    AM -12:30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">3</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr. Roshni
                                                                    T</span></strong><br />
                                                            <span style="font-size:12.0pt">Dept. of Civil Eng., NIT
                                                                Patna<br />
                                                                <strong>Topic:</strong> Application of AI in water
                                                                resources</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/XfDCAhaGGRg?si=oyOdrbrrrQ_q6MHG"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/XfDCAhaGGRg?si=oyOdrbrrrQ_q6MHG</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">12-Sep-2025, Friday (Time:
                                                                    2.30-4.30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">4</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr.Chandan M
                                                                    C</span></strong><br />
                                                            <span style="font-size:12.0pt">Dept. of Water resources and
                                                                Ocean Eng., NITK Surathkal<br />
                                                                <strong>Topic:</strong> Applications of Geoinformatics
                                                                and
                                                                SWAT+ for Hydrological Modelling: A special focus on
                                                                Urban
                                                                Centers</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/sGTHL32D0iE?si=dmK1tJzMAFOSNhKq"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/sGTHL32D0iE?si=dmK1tJzMAFOSNhKq</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">13-Sep-2025, Saturday (Time:
                                                                    10:30
                                                                    AM -12:30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">5</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr. Eeshan
                                                                    Bhaduri</span></strong><br />
                                                            <span style="font-size:12.0pt">Institute for Transport
                                                                Studies -
                                                                University of Leeds, UK<br />
                                                                <strong>Topic:</strong> Travel Behavioral
                                                                Modelling</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/nuy_voW_2R8?si=PwW5XIX4XkbBHHbJ"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/nuy_voW_2R8?si=PwW5XIX4XkbBHHbJ</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">13-Sep-2025, Saturday (Time:
                                                                    2.30-4.30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">6</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr. Prasanna Kumar
                                                                    Behera</span></strong><br />
                                                            <span style="font-size:12.0pt">Dept. of Civil Eng., IIT
                                                                Tirupati<br />
                                                                <strong>Topic:</strong> Health Monitoring of Civil
                                                                Structures</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/0wUjCHzdXUA?si=-dNfT4cyr4yKTKX2"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/0wUjCHzdXUA?si=-dNfT4cyr4yKTKX2</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">14-Sep-2025, Sunday (Time:
                                                                    10:30
                                                                    AM -12:30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">7</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr. Sudeep
                                                                    Banad</span></strong><br />
                                                            <span style="font-size:12.0pt">WELL LABS, Bengaluru<br />
                                                                <strong>Topic:</strong> Water security indicators using
                                                                open-source geospatial data</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p style="text-align:center"><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/EUr729x6BCs?si=3ZgvvWG4o1ilxLFX"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/EUr729x6BCs?si=3ZgvvWG4o1ilxLFX</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:623px">
                                                <p style="text-align:center"><span style="font-size:11pt"><strong><span
                                                                style="font-size:12.0pt"><span
                                                                    style="color:#ee0000">14-Sep-2025, Sunday (Time:
                                                                    2.30-4.30 PM)</span></span></strong></span></p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td
                                                style="border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; width:56px">
                                                <p style="text-align:center"><span style="color:#2c3e50"><span
                                                            style="font-size:11pt"><span
                                                                style="font-size:12.0pt">8</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:359px">
                                                <p><span style="color:#2c3e50"><span style="font-size:11pt"><strong><span
                                                                    style="font-size:12.0pt">Dr.Bharath H
                                                                    Aithal</span></strong><br />
                                                            <span style="font-size:12.0pt">RCGSIDM, IIT Kharagpur<br />
                                                                <strong>Topic:</strong> Remote Sensing and Machine
                                                                Learning
                                                                Applications</span></span></span></p>
                                            </td>
                                            <td
                                                style="border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; width:208px">
                                                <p><span style="font-size:11pt"><a
                                                            href="https://www.youtube.com/live/IS2ltOGXi9Y?si=DyuZFYas0pCQBOnw"
                                                            style="color:#0563c1; text-decoration:underline"><span
                                                                style="font-size:12.0pt">https://www.youtube.com/live/IS2ltOGXi9Y?si=DyuZFYas0pCQBOnw</span></a></span>
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <p>&nbsp;</p>

                                <table style="height:250px; width:950px">
                                    <tbody>
                                        <tr>
                                            <th style="text-align:center">S.No</th>
                                            <th style="text-align:justify">Course Name</th>
                                            <th style="text-align:left">Topic Name</th>
                                            <th>Course Material</th>
                                            <th>Feedback</th>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">1</td>
                                            <td>Surveying</td>
                                            <td style="text-align:left">Basic Surveying</td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Basic Surveying.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Basic
                                                    Surveying.pdf</a></td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">2</td>
                                            <td>Strength of Materials</td>
                                            <td style="text-align:left">Simple Stress and Strains</td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Simple stress and strains.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Simple stress
                                                    and
                                                    strains.pdf</a></td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">3</td>
                                            <td>Strength of Materials</td>
                                            <td style="text-align:left">Compound Stresses and Strains</td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Compound Stresses and Strains.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Compound
                                                    Stresses
                                                    and Strains.pdf</a></td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">4</td>
                                            <td>Strength of Materials</td>
                                            <td style="text-align:left">Shear Stress</td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Shear Stress.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Shear
                                                    Stress.pdf</a>
                                            </td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">5</td>
                                            <td>Strength of Materials</td>
                                            <td style="text-align:left">Bending Stress</td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Bending Stress.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Bending
                                                    Stress.pdf</a></td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">6</td>
                                            <td>Strength of Materials</td>
                                            <td style="text-align:left">Torsion</td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Torsion.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Torsion.pdf</a>
                                            </td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">7</td>
                                            <td>Strength of Materials</td>
                                            <td style="text-align:left">Slope and Deflection</td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Slope and Deflection.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Slope and
                                                    Deflection.pdf</a></td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                        <tr>
                                            <td style="text-align:center">8</td>
                                            <td>Engineering Mechanics</td>
                                            <td style="text-align:left">Introduction to Engineering Mechanics and
                                                Frictions
                                            </td>
                                            <td style="text-align:left"><a
                                                    href="https://mits.ac.in/assets/pdf/civil/Introduction to Engineering Mechanics and Frictions.pdf"
                                                    target="_blank">https://mits.ac.in/assets/pdf/civil/Introduction to
                                                    Engineering Mechanics and Frictions.pdf</a></td>
                                            <td style="text-align:left"><a href="https://forms.office.com/r/A1ziCVn7iE"
                                                    target="_blank">https://forms.office.com/r/A1ziCVn7iE</a></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <h3 style="text-align:center">&nbsp;</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab39">
        <div class="container">
            <div class="heading mb-3">Course Attainment</div>

            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Batch 2020-2024.pdf" target="_blank">2020-24 -
                            Course
                            Attainment</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Batch 2019-2023.pdf" target="_blank">2019-23 -
                            Course
                            Attainment</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Batch 2018-2022.pdf" target="_blank">2018-22 -
                            Course
                            Attainment</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/PO attainment 2022-23.pdf" target="_blank">2022-23
                            -
                            Course Attainment</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Course_Attainment_2016_2020.pdf"
                            target="_blank">2016-20 - Course Attainment</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Couse_Attainment_2015_2019.pdf" target="_blank">2015-19
                            - Course Attainment</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Couse_Attainment_2014_2018.pdf" target="_blank">2014-18
                            - Course Attainment</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab69">
        <div class="container">
            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/public/uploads/menteementors/Civil Engineering Mentor Mentee List AY 2025-26.pdf"
                            target="_blank">2025-26 - Mentor &amp; Mentee List for Civil</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/menteementors/2024-25 - Mentor &amp; Mentee List for Civil.pdf"
                            target="_blank">2024-25 - Mentor &amp; Mentee List for Civil</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/menteementors/Civil-Mentor Metee List AY 2023-24.pdf"
                            target="_blank">2023-24 - Mentor &amp; Mentee List for Civil</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/menteementors/Civil-Mentor Mentee List AY 2022-23.pdf"
                            target="_blank">2022-23 - Mentor &amp; Mentee List for Civil</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/menteementors/Mentor_list_2020_2021.pdf"
                            target="_blank">2020-21 - Mentor &amp; Mentee List for Civil</a></li>
                    <li><a href="https://mits.ac.in/public/uploads/menteementors/Mentor_list _2019_2020.pdf"
                            target="_blank">2019-20 - Mentor &amp; Mentee List for Civil</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab93">
        <div class="container">

        </div>
    </div>
    <div class="cse-section tabs-content" id="tab81">
        <div class="container">
            <div class="heading">
                <div class="subheading">
                    <p>&nbsp;</p>

                    <div class="program-list">
                        <div class="faculty-table">
                            <h3>Surveys from Stakeholders</h3>

                            <div class="publication-list">
                                <ul>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/AY 2024-25.pdf" target="_blank">2024-25
                                            Academic Year Surveys</a></li>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/AY 2023-24.pdf" target="_blank">2023-24
                                            Academic Year Surveys</a></li>
                                    <li><a href="https://mits.ac.in/assets/pdf/civil/AY 2022-23.pdf" target="_blank">2022-23
                                            Academic Year Surveys</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/surveys/employer feedback.pdf"
                                            target="_blank">2019-20 Academic Year Surveys from Employer Feedback</a>
                                    </li>
                                    <li><a href="https://mits.ac.in/public/uploads/surveys/faculty feedback.pdf"
                                            target="_blank">2019-20 Academic Year Surveys from Faculty Feedback</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/surveys/parent feedback.pdf"
                                            target="_blank">2019-20 Academic Year Surveys from Parent Feedback</a></li>
                                    <li><a href="https://mits.ac.in/public/uploads/surveys/curriculum by students.pdf"
                                            target="_blank">2019-20 Academic Year Surveys from Curriculum by
                                            Students</a>
                                    </li>
                                    <li><a href="https://mits.ac.in/public/uploads/surveys/alumni 2019.pdf"
                                            target="_blank">2019-20 Academic Year Surveys from Alumni 2019</a></li>
                                </ul>
                            </div>
                        </div>

                        <p>&nbsp;</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab108">
        <div class="container">
            <h3 style="text-align:start"><span style="font-size:20px"><span style="color:#27435a">Master Time
                        Tables</span></span></h3>

            <div class="heading">
                <div class="subheading">
                    <div class="program-list">
                        <div class="faculty-table">
                            <ul>
                                <li style="text-align:left"><span style="color:#09086f"><a
                                            href="https://mits.ac.in/assets/pdf/civil/B.Tech II Year 2025-26 I Semester Timetable.pdf"
                                            target="_blank"><strong>B.Tech II Year 2025-26 I Semester
                                                Timetable</strong></a></span></li>
                                <li style="text-align:left"><span style="color:#09086f"><a
                                            href="https://mits.ac.in/assets/pdf/civil/B.Tech III Year 2025-26 I Semester Timetable.pdf"
                                            target="_blank"><strong>B.Tech III Year 2025-26 I Semester
                                                Timetable</strong></a></span></li>
                                <li style="text-align:left"><span style="color:#09086f"><a
                                            href="https://mits.ac.in/assets/pdf/civil/B.Tech IV Year 2025-26 I Semester Timetable.pdf"
                                            target="_blank"><strong>B.Tech IV Year 2025-26 I Semester
                                                Timetable</strong></a></span></li>
                            </ul>

                            <p>&nbsp;</p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 style="text-align:start"><span style="font-size:20px"><span style="color:#27435a">Individual Faculty
                        Time
                        Tables</span></span></h3>

            <div class="heading">
                <div class="subheading">
                    <div class="program-list">
                        <div class="faculty-table">
                            <ul>
                                <li style="text-align:left"><span style="color:#09086f"><a
                                            href="https://mits.ac.in/assets/pdf/civil/Individual TT for II Sem for AY 2023-24 Time Table.pdf"
                                            target="_blank"><strong>Individual Faculty Timetables</strong></a></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="heading">
                <div class="subheading">
                    <div class="program-list">
                        <div class="faculty-table">
                            <h3>&nbsp;</h3>

                            <p>&nbsp;</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab119">
        <div class="container">
            <div class="heading">
                <div class="subheading">
                    <div class="program-list">
                        <div class="faculty-table">
                            <h3>Academic Year 2024-25</h3>

                            <ul>
                                <li>Alumni Guest Lecture by Finishers in Residential Buildings - 2024-10-30</li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/Finishers in Residential Buildings.pdf">Click
                                    here for Report on Event</a><br />
                                &nbsp;</p>

                            <ul>
                                <li>Alumni Guest Lecture Tunnelling by TBM and NATM - 2024-07-22</li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/Tunneling%20by%20TBM%20and%20NATM.pdf">Click
                                    here for Report on Event</a><br />
                                &nbsp;</p>

                            <ul>
                                <li>Alumni Guest Lecture&nbsp; Alumni talk on How to Reinforce the Stuctured Career -
                                    2024-09-20</li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/How%20to%20reinforce%20the%20Structured%20Career.pdf">Click
                                    here for Report on Event</a><br />
                                &nbsp;</p>

                            <ul>
                                <li>Alumni Guest Lecture&nbsp; Alumni Talk on Manufacturing of Cement: Theory to the
                                    Reality
                                    - 2024-10-15</li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/Manufacturing%20of%20Cement%20Theory%20to%20the%20Reality.pdf">Click
                                    here for Report on Event</a><br />
                                &nbsp;</p>

                            <h3>Academic Year 2023-24</h3>

                            <ul>
                                <li>Alumni Guest Lecture&nbsp; on&nbsp; Career Prospects for Civil Engineering Graduates
                                    After B. Tech. - 2023-10-07</li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/07-10-2023%20Career%20Prospects%20for%20Civil%20Engineering%20Graduates%20After%20B.%20Tech..pdf">Click
                                    here for Report on Event</a></p>

                            <ul>
                                <li>Alumni Guest Lecture on Career Opportunities in Civil Engineering - 2023-11-01</li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/01-11-2023%20Alumin%20Guest%20Lecture%20Interaction.pdf">Click
                                    here for Report on Event</a><br />
                                &nbsp;</p>

                            <ul>
                                <li>Alumni Guest Lecture The Path of Higher Education Abroad&nbsp; -&nbsp; 2024-02-03
                                </li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/The%20Path%20of%20Higher%20Education%20Abroad.pdf">Click
                                    here for Report on Event</a><br />
                                &nbsp;</p>

                            <h3>Academic Year 2021-22</h3>

                            <ul>
                                <li>Alumni Webinar on Path to Higher Studies in USA - 2022-03-16</li>
                            </ul>

                            <p style="margin-left:40px"><a
                                    href="https://mits.ac.in/assets/pdf/civil/Alumni%20webinar%20on%20Path%20to%20Higher%20Studies%20in%20USA.pdf">Click
                                    here for Report on Event</a><br />
                                &nbsp;</p>
                        </div>
                    </div>

                    <p>&nbsp;</p>
                </div>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab124">
        <div class="container">
            <h3>Internships</h3>

            <div class="publication-list">
                <ul>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/2024-25 - Civil Internships.pdf"
                            target="_blank">2024-25 - Civil Internships</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/AQAR_Civil_Internship_2023-24.pdf"
                            target="_blank">2023-24 - Civil Internships</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Internship Data 2022-23.pdf" target="_blank">2022-23 -
                            Civil Internships</a></li>
                    <li><a href="https://mits.ac.in/assets/pdf/civil/Internship Data 2021-22.pdf" target="_blank">2021-22 -
                            Civil Internships</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab136">
        <div class="container">
            <div class="container">
                <div class="publication-list">
                    <ul>
                        <li><a href="https://mits.ac.in/assets/pdf/civil/Civil MoU 2024-25.pdf" target="_blank">MoU
                                2024-2025</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/civil/Civil MoU 2023-24.pdf" target="_blank">MoU
                                2023-2024</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/civil/Civil MoU 2022-23.pdf" target="_blank">MoU
                                2022-2023</a></li>
                        <li><a href="https://mits.ac.in/assets/pdf/civil/Civil MoU 2018-19.pdf" target="_blank">MoU
                                2018-2019</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!--end new tab-->



    <div class="cse-section tabs-content" id="tab-12">
        <div class="container">
            <div class="heading">Remedial <span>Schedule</span></div>
            <div class="publication-list">
                <div class="subheading">2019-20 Odd Semester</div>
                <ul>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-III-Year-I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CSIT III Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-A-&-B-II-Year I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CSIT A &amp; B II Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CST-II-Year-I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CST II Year I Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-IT-III-Year-I-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-IT III Year I Semester 2019-2020</a></li>
                </ul>
            </div>
            <div class="publication-list">
                <div class="subheading">2019-20 Even Semester</div>
                <ul>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-III-Year-II-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CSIT III Year II Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-CSIT-A-&-B-II-Year-II-Semester-2019-2020"
                            target="_blank">B.Tech-Remedial Classes-CSIT A &amp; B II Year II Semester 2019-2020</a>
                    </li>
                    <li><a href="images/B.Tech-Remedial-Classes-CST-II-Year II-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-CST II Year II Semester 2019-2020</a></li>
                    <li><a href="images/B.Tech-Remedial-Classes-IT-III-Year-II-Semester-2019-2020.pdf"
                            target="_blank">B.Tech-Remedial Classes-IT III Year II Semester 2019-2020</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="cse-section tabs-content" id="tab-13">
        <div class="container">

        </div>
    </div>


    <div class="e-notic-section cse-section tabs-content pt-2" id="tab-14">
        <div class="container">
            <div class="">
                <div class="">
                    <div class="sub-subtabs pt-3 pb-2">
                        <ul class="d-flex flex-start" id="sub-event-tab">
                            <li><a data-tab="event-tabb26" href="#event-tabb26" class="">Events</a></li>
                        </ul>
                    </div>


                    <div class="event-tab-content pt-3" id="event-tabb26">
                        <div class="heading">Events </div>
                        <div class="gallery-flex">

                        </div>
                        <div class="text">
                            <div class="program-list">
                                <ul>
                                    <li>
                                        <p style="text-align:justify">A Hands-on Training on &quot;PRIMAVERA P6&quot;
                                            was
                                            organized by Department of Civil Engineering Under the aegis of ASCE MITS
                                            Student Chapter from 25th May to 06th June 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/PRIMAVERA P6-compressed.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The &quot;World Earth Day 2026&quot; was organized
                                            by
                                            Department of Civil Engineering In Association with ASCE MITS Student
                                            Chapter,
                                            Department of Civil Engineering in collaboration with IRC and Waste to
                                            Wealth
                                            Research Centre on 18th April 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Earth Day 2026.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The &quot;World Water Day&quot; was organized by
                                            Department of Civil Engineering in association with ED Cell &amp; Builders
                                            Club
                                            Under the aegis of ASCE MITS Student Chapter on 23rd March 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/WORLD WATER DAY 2026.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A National Level Technical Symposium CITA&#39;26
                                            was
                                            organized by ASCE MITS Student Chapter In association with Department of
                                            Civil
                                            Engineering on 7th March 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CITA 2K26-compressed.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Tech Debate on &ldquo;An Initiative for
                                            Strategic
                                            Placement&rdquo; was organized by Builders Club in collaboration with ASCE
                                            MITS
                                            Student Chapter, Department of Civil Engineering on 24th February
                                            2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Event No.5.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Project Expo Visit on &ldquo;Bridging
                                            Institutions,
                                            Sharing Knowledge, Inspiring Innovation&rdquo; was organized by Builders
                                            Club
                                            &amp; Outreach Program of AICTE in collaboration with ASCE MITS Student
                                            Chapter,
                                            Department of Civil Engineering on 20th February 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Event No.4.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Lepakshi, CG Project and
                                            Gollapalli reservoir was organized by ASCE MITS Student Chapter, Department
                                            of
                                            Civil Engineering In association with IRC and Waste to Wealth Research
                                            Centre on
                                            08th February 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Event No.2.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Webinar on &ldquo;Generative AI - A Choice
                                            between
                                            Becoming Truly Intelligent or Comfortably Ignorant&rdquo; was organized by
                                            Builders Club &amp; ED Cell in collaboration with ASCE MITS Student Chapter,
                                            Department of Civil Engineering on 05th February 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Event No.3.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Workshop on &quot;Design Thinking, Critical
                                            Thinking
                                            &amp; Innovation Design&quot; was organized by Department of Civil
                                            Engineering
                                            in association with ASCE MITS Student Chapter, Institution&rsquo;s
                                            Innovation
                                            Council (IIC), ED Cell &amp; Builders club on 31st January 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Design Thinking, Critical Thinking Innovation Design.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Hydraulics&quot; was
                                            organized by Department of Civil Engineering in Association with ASCE
                                            Student
                                            Chapter in Collaboration with IIIC on 6th January 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Hydraulics.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Five-day Skill Development Training Program on
                                            &quot;Domain Specific Workshop on Structural Analysis and Design Using
                                            Staad.Pro&quot; was organized by Skill Development Cell from 29th December
                                            to
                                            3rd January 2026.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 1 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                </ul>

                                <ul>
                                    <li>
                                        <p style="text-align:justify">A Three-Day Workshop on &ldquo;Advancing Civil
                                            Engineering Careers Through Research, Innovation, Industry Engagement and
                                            Global
                                            Opportunities&rdquo; was organized by Department of Civil Engineering In
                                            collaboration with MITS Alumni Welfare Association &amp; ASCE MITS Student
                                            Chapter from 22nd to 24th December 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Advancing Civil Engineering Careers Through Research, Innovation, Industry Engagement and Global Opportunities.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Guest Lecture on &ldquo;AI-Driven
                                            Metamaterials for Advanced Civil Engineering Applications&rdquo; was
                                            organized
                                            by Department of Civil Engineering In collaboration with MITS Alumni Welfare
                                            Association &amp; ASCE MITS Student Chapter on 17th December 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/AI-Driven Metamaterials for Advanced Civil Engineering Applications.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Awareness Program on &ldquo;Career
                                            Opportunities
                                            for Civil Engineering Students through UPSC, SSC &amp; GATE: Preparation
                                            Strategy&rdquo; was organized by ASCE MITS Student Chapter, Department of
                                            Civil
                                            Engineering In association with Builder&rsquo;s Club on 17th November
                                            2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 2 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &quot;Survey Camp 2025&quot; was organized by
                                            ASCE
                                            MITS Student Chapter, Department of Civil Engineering In association with
                                            Builder&rsquo;s Club on 15th November 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 3 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An official website launch on
                                            &ldquo;StudiSwap&rdquo;
                                            was organized by ED Cell and Builder&rsquo;s Club in collaboration with ASCE
                                            MITS Student Chapter, Department of Civil Engineering on 3rd November
                                            2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 4 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Five-day Skill Development Training Program on
                                            &quot;Architectural Modelling Using REVIT&quot; was organized by Skill
                                            Development Cell from 27th October to 1st November 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 5 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The &quot;Civil Alumni Meet-2025&quot; was
                                            organized
                                            by Department of Civil Engineering in association with MITS Alumni Welfare
                                            Association on 01st November 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Civil Alumni Meet-2025.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An &quot;Entrepreneurship Talk&quot; was organized
                                            by
                                            ASCE MITS Student Chapter, Department of Civil Engineering In association
                                            with
                                            Builder&rsquo;s Club on 14th October 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 6 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to &quot; Kalyani Dam&quot;
                                            was
                                            organized by ASCE Student Chapter in Collaboration with IIIC, Department of
                                            Civil Engineering on 12th October 2025<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 7 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;(Bio) Electrochemical
                                            Solutions for Environmental Sustainability: Water Remediation, Biohydrogen
                                            Production and Soil Enhancement&quot; was organized by Department of Civil
                                            Engineering in association with ASCE MITS Student Chapter and Builders Club
                                            on
                                            10th October 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Bio Electrochemical Solutions for Environmental Sustainability Water Remediation, Biohydrogen Production and Soil Enhancement.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Guest Lecture on &ldquo;Sustainable
                                            Practices in Preparation of Concrete&rdquo; was organized by Alumni Cell in
                                            collaboration with ASCE MITS Student Chapter, Department of Civil
                                            Engineering on
                                            19th September 2025<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 8 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Socio-Cultural Event on &ldquo;Vishwakarma
                                            Pooja&rdquo; was organized by ASCE MITS Student Chapter, Department of Civil
                                            Engineering in collaboration with Student Activity Center (SAC) on 17th
                                            September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 9 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                </ul>

                                <ul>
                                    <li>
                                        <p style="text-align:justify">An &ldquo;Engineers&rsquo; Day 2025&rdquo; was
                                            organised by Department of Civil Engineering In association with ASCE MITS
                                            Student Chapter, Department of Civil Engineering on 15th September
                                            2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 10 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Five-day Faculty Development Programme on
                                            &ldquo;AICE 2025: Advances in Intelligent Civil Engineering&rdquo; was
                                            organized
                                            by the Department of Civil Engineering from 10th September 2025 to 14th
                                            September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Event No.1.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Model Competition for school students on &quot;
                                            Smart Infrastructure Model&quot; was organized by ASCE MITS Student Chapter,
                                            IIC
                                            &amp; Research and Development Cell Department of Civil Engineering on 11th
                                            September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 11 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &quot;Smart India Hackathon&quot; was organized
                                            by
                                            ASCE MITS Student Chapter &amp; Institution&rsquo;s Innovation Council
                                            (IIC),
                                            Department of Civil Engineering on 9th September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 12 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Awareness Program on &ldquo;GATE-2026 INDUCTION
                                            PROGRAMME&rdquo; was organized by ASCE MITS Student Chapter, Department of
                                            Civil
                                            Engineering on 8th September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 13 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Guest Lecture on &ldquo;Emerging Trends
                                            in
                                            Special Concrete for Modern Structures&rdquo; was organized by Alumni Cell
                                            in
                                            collaboration with ASCE MITS Student Chapter, Department of Civil
                                            Engineering on
                                            8th September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 14 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An &ldquo;Outreach Program - Dr. B. R Ambedkar
                                            Gurukulam Girls Burakayalakota&rdquo; was visited by Department of Civil
                                            Engineering on 08th September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Outreach Program - Dr.B.R Ambedkar Gurukulam Girls Burakayalakota.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to &quot;Pincha Dam&quot; was
                                            organized by ASCE Student Chapter in Collaboration with IIIC, Department of
                                            Civil Engineering on 7th September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 15 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &quot;GOOGLE EARTH PRO WORKSHOP&quot; was
                                            organized
                                            by ASCE MITS Student Chapter &amp; Institution&rsquo;s Innovation Council
                                            (IIC),
                                            Department of Civil Engineering on 4th September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 16 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Guest Lecture on &ldquo;From GATE to
                                            great:
                                            Navigating the future with confidence&rdquo; was organized by Alumni Cell in
                                            collaboration with ASCE MITS Student Chapter, Department of Civil
                                            Engineering on
                                            1st September 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 17 (AY 2025-2026).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Hands-on Training on &quot;CRM and
                                            PRIMAVERA&quot;
                                            was organized by Department of Civil Engineering In Collaboration with
                                            Training
                                            and Placement Cell, MITS from 18th to 23rd August 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CRM and PRIMAVERA.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;World Environment
                                            Day&rdquo;
                                            was organized by Department of Civil Engineering in Collaboration with MITS-
                                            NSS
                                            Unit &amp; IIC on 05th June 2025.&nbsp;<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Environment Day 2025.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to &quot;Gandi Reservoir&quot;
                                            was
                                            organized by Department of Civil Engineering In Association With ASCE
                                            Student
                                            Chapter on 18th May 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Industrial Visit to Gandi Reservoir.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A National Level Technical Symposium CITA&#39;25
                                            was
                                            organized by ASCE MITS Student Chapter, Department of Civil Engineering In
                                            association with Institution&rsquo;s Innovation Council (IIC) on 17th April
                                            2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 2-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                </ul>

                                <ul>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Farewell Day&rdquo; was organized by
                                            Department of Civil Engineering in Collaboration with ASCE MITS Student
                                            Chapter
                                            on 7th May 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 1-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Professional Talk On &ldquo;WORKPLACE
                                            ETIQUETTES&rdquo; was organized by ASCE MITS Student Chapter, Department of
                                            Civil Engineering on 5th March 2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 3-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Professional Talk On &ldquo;TRANSFORMING CIVIL,
                                            INTERIOR AND ARCHITECTURAL DESIGN WITH UNREAL ENGINE, AR &amp; VR&rdquo; was
                                            organized by ASCE MITS Student Chapter, Department of Civil Engineering In
                                            association with Builder&rsquo;s Club on 10th February2025.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 4-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Research Talk&rdquo; was organised by
                                            Department of Civil Engineering in Collaboration with The Research &amp;
                                            Development cell on 26th November 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Report for Research Talk-5 on Application of Nanomaterials in Flexible pavement on 26.11.2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Talk on &quot;Career opportunities in
                                            Civil
                                            Engineering&quot; was organised by Department of Civil Engineering in
                                            association with MITS Alumni Welfare Association on 25th November
                                            2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Career opportunities in Civil Engineering-25-11-2023.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                </ul>

                                <ul>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Research Talk&rdquo; was organised by
                                            Department of Civil Engineering in Collaboration with The Research &amp;
                                            Development cell on 13th November 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Report for Research Talk - 4 on From Thesis to Publication - A Step-by-Step Approach on 13.11.2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Engineering the Future: A
                                            Journey from Defence to Digital Transformation&quot; was organised by
                                            Department
                                            of Civil Engineering In Association with ASCE &ndash; MITS Student Chapter
                                            &amp;
                                            MITS ISTE Student Chapter on 11th November 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Engineering the Future A Journey from Defence to Digital Transformation.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Five-days Hands on Training on &quot;3D BIM
                                            Modeling
                                            using Revit and Navisworks Manage&quot; was organised by ASCE &ndash; MITS
                                            Student Chapter &amp; MITS ISTE Student Chapter in Association with
                                            Department
                                            of Civil Engineering from 06th to 11th November 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/3D BIM Modeling using Revit and Navisworks Manage.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Professional Talk on &ldquo;Auto Plotter and
                                            Road
                                            Estimate Software&rdquo; was organized by ASCE MITS Student Chapter,
                                            Department
                                            of Civil Engineering In association with IIIC on 4th November 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 5-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Parents Meeting&rdquo; was organised by
                                            Department of Civil Engineering in Association with ASCE MITS Student
                                            Chapter on
                                            04th November 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Parents Meeting 4-11-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Talk on &quot;Finishers in Residential
                                            Buildings&quot; was organised by ASCE MITS Student Chapter, Department of
                                            Civil
                                            Engineering In association with Alumni Cell on 30th October 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 6-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Professional Talk on &ldquo;Quality Control in
                                            Construction&rdquo; was organized by Builders Club in Association with ASCE
                                            MITS
                                            Students Chapter, IIIC and SAC on 30th October 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Quality Control in Construction.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Professional talk on &quot;Recent trends in
                                            Ground
                                            Improvement Techniques&quot; was organised by Department of Civil
                                            Engineering in
                                            Association with ASCE MITS Student Chapter &amp; IIC on 15th October
                                            2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Recent trends in Ground Improvement Techniques.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Guest Lecture was &ldquo;Manufacturing
                                            of
                                            Cement : Theory to the Reality&rdquo; was organized by Department of Civil
                                            Engineering on 15th October 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Manufacturing of Cement Theory to the Reality.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Professional Talk on &quot;Role of Civil
                                            Engineer at
                                            the Construction Site&quot; was organized by ASCE MITS Student Chapter in
                                            association with Department of Civil Engineering and Industry Institute
                                            Interaction Cell (IIIC) on 10th October 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Role of Civil Engineer at the Construction Site.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A One Day visit to &ldquo;CSIR - Structural
                                            Engineering Research Centre&rdquo; visited by Department of Civil
                                            Engineering on
                                            26th September 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CSIR - Structural Engineering Research Centre.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Talk on &quot;How to reinforce the
                                            Structured Career&quot; was organised by Department of Civil Engineering in
                                            association with ASCE MITS Student Chapter and ED Cell on 20th Sepemtember
                                            2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/How to reinforce the Structured Career.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Ideathon Competition on &quot;Innovative Ideas
                                            for
                                            Climate Protection behalf of Engineer&rsquo;s Day&quot; was organised by
                                            Department of Civil Engineering in association with ASCE MITS Student
                                            Chapter on
                                            17th September 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Innovative Ideas for Climate Protection behalf of Engineers Day.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An &ldquo;Engineers&rsquo; Day&rdquo; was
                                            organised by
                                            Department of Civil Engineering In association with ASCE MITS Student
                                            Chapter on
                                            15th September 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Engineers Day-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Empowering Future Civil
                                            Engineers with Insights and Essential Skills&rdquo; was organized by ASCE
                                            MITS
                                            Student Chapter, Department of Civil Engineering on 17th August 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 7-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Research Talk&rdquo; was organised by
                                            Department of CIVIL Engineering In Collaboration with The Research &amp;
                                            Development cell on 30th August 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Research_talk_session-30-08-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;ASCE India Section
                                            Southern
                                            Region Leadership Training Program&quot; was organised by Department of
                                            Civil
                                            Engineering in association with ASCE MITS Student Chapter on 17th August
                                            2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/ASCE India Section Southern Region Leadership Training Program.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Awareness Program on &quot;World Organ Donation
                                            Day&quot; was organized by Builder&#39;s Club under the ASCE Student Chapter
                                            and
                                            in Collaboration with NSS Unit on 13th August 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Organ Donation Day-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Recent software&rsquo;s
                                            in
                                            Civil Industries&rdquo; was organized by Department of Civil Engineering in
                                            association with ASCE MITS Student Chapter&nbsp;on 12th August 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Recent software’s in Civil Industries.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to &quot;Penukonda Fort&quot;
                                            was
                                            organized by Department of Civil Engineering in Association with ASCE
                                            Student
                                            Chapter on 10th August 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 8-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Research Talk&rdquo; was organised by
                                            Department of CIVIL Engineering In Collaboration with The Research &amp;
                                            Development cell on 29th July 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Research_talk session-29-07-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Three-Day Workshop on &ldquo;The Role of AI in
                                            Mobility and Smart Cities (TRAMS 2024)&rdquo; was organized by Department of
                                            Civil Engineering In collaboration with AICTE under &ldquo;AICTE-Vibrant
                                            Advocacy for Advancement and Nurturing of Indian&rdquo; from 25th&nbsp; to
                                            27th
                                            July 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/EVENT 9-(AY 2024-2025).pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Awareness Program on &quot;Road Safety: Role of
                                            Road User&quot; was organised by Builder&#39;s Club in association with ASCE
                                            MITS Student Chapter on 25th July 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Road Safety - Role of Road User.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Guest Lecture on &ldquo;Tunneling by TBM
                                            and
                                            NATM&rdquo; was organized by Department of Civil Engineering in association
                                            with
                                            ASCE MITS Student Chapter on 22nd July 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Tunneling by TBM and NATM.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Research Talk&rdquo; was organized by
                                            Department of Civil Engineering In Collaboration with Research &amp;
                                            Development
                                            cell on 28th June 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Research Talk_28.06.2024-min.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">&ldquo;World Environment Day&rdquo; was organized
                                            by
                                            Department of Civil Engineering in association with ASCE MITS Student
                                            Chapter
                                            and NSS Unit on 05th June 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Environment Day-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;Farewell Day&rdquo; was organized by
                                            Department of Civil Engineering In Collaboration with ASCE MITS Student
                                            Chapter
                                            on 18th May 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Farewell Day Civil Engineering 2K24-min.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest lecture on &quot;Thermal Analysis in
                                            Building&quot; was organized by Department of Civil Engineering In
                                            association
                                            with ASCE MITS Student Chapter on 19th April 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Thermal Analysis in Building.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Webinar on &ldquo;Application of IOT in Civil
                                            Engineering&rdquo; was organized by Department of Civil Engineering in
                                            association with ASCE INDIA Section Southern Region, DSoI Edu Connect and
                                            ASCE
                                            MITS Student Chapter on 23rd April 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Application of IOT in Civil Engineering.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A National Level Technical Symposium CITA&#39;24
                                            was
                                            organized by ASCE MITS Student Chapter Department of Civil Engineering In
                                            association with Institution&rsquo;s Innovation Council (IIC) on 3rd May
                                            2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CITA 2K24.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">&quot;World Water Day&quot; was organized by
                                            Department of Civil Engineering in association with ASCE MITS Student
                                            Chapter,
                                            IIIC, MITS-NCC &amp; MITS-NSS on 22nd March 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Water Day-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An &ldquo;International Day of Action for
                                            Rivers&rdquo; was organized by Department of Civil Engineering in
                                            collaboration
                                            with AICTE, ASCE MITS Student Chapter on 14th March 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/International Day of Action for Rivers.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A &ldquo;World Engineering Day - 2024&rdquo; was
                                            organized by Department of Civil Engineering in association with ASCE MITS
                                            Student Chapter on 04 March 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Engineering Day-2024.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Lepakshi Temple was
                                            organized
                                            by Department of Civil Engineering In association with Industry Institute
                                            Interaction Cell (IIIC) on 02 March 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Industrial Visit to Lepakshi Temple.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Guest Lecture on &ldquo;The Path of
                                            Higher
                                            Education Abroad&rdquo; was organized by Department of Civil Engineering in
                                            association with Builders Club on 03 February 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/The Path of Higher Education Abroad.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Understanding Quality
                                            control and Quality Management in Construction Activities&rdquo; was
                                            organized
                                            by Department of Civil Engineering in association with Builder&#39;s Club on
                                            02nd February 2024.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Understanding Quality control and Quality Management in Construction Activities.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The &ldquo;National Pollution Control Day&rdquo;
                                            was
                                            organized by Department of Civil Engineering In association with Institution
                                            Innovation Council Cell (IIC) on 02nd December 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/National Pollution Control Day.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A World Soil Day was organized by Department of
                                            Civil
                                            Engineering in assocciation with ASCE MITS Student Chapter on 05th December
                                            2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Soil Day-2023.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Krishnapatnam Port, Andhra
                                            Pradesh organized by MITS Industry-Institute Interaction Cell (IIIC)
                                            &amp;&nbsp;ASCE Student Chapter, &amp; Department of Civil Engineering on
                                            20th
                                            November 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/20.10.2023 Industrial Visit to Krishnapatnam Port_IIIC-Civil.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Traffic Flow Models for
                                            Urban Roads Under Indian Traffic Condition&rdquo; &amp;&nbsp;&ldquo;Waste
                                            water
                                            Source and Their Characteristics Impacts on Environment and Sustainable
                                            Treatment Approach&rdquo; was organized by Department of Civil Engineering
                                            on
                                            16th November 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/12.11.2023 Traffic Flow Models for Urban Roads under indian traffic.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Interaction on &ldquo;Career Prospects
                                            for
                                            Civil Engineering Graduates after B. Tech&rdquo; was organized by Department
                                            of
                                            Civil Engineering on 01st November 2023.&nbsp;<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/01-11-2023 Alumin Guest Lecture Interaction.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Alumni Interaction on &ldquo;Career Prospects
                                            for
                                            Civil Engineering Graduates after B. Tech&rdquo; was organized by Department
                                            of
                                            Civil Engineering on 07th October 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/07-10-2023 Career Prospects for Civil Engineering Graduates After B. Tech..pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Emerging Technologies in
                                            Civil Engineering&rdquo; was organized by Department of Civil Engineering
                                            on&nbsp;25th September 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/25.09.2023 Emerging Technologies in Civil Engineering.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Bridging the gap between
                                            theoretical and practical applications in Civil Engineering&rdquo; was
                                            organized
                                            by Builders Club In Association with Department of Civil Engineering &amp;
                                            ASCE
                                            MITS Student Chapter on 22nd September 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Bridging the gap between theoretical and practical applications in Civil Engineering.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A National Webinar on &ldquo;Inclination of
                                            Construction Industries Towards Geospatial Technology&rdquo; was organised
                                            by
                                            Department of Civil Engineering, ASCE &ndash; Student Chapter, MITS In
                                            Collaboration with Entrepreneurship Development Cell-MITS on 20th September
                                            2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/assoc/Inclination of Construction Industries Towards Geospatial Technology.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">Engineer&rsquo;s Day was&nbsp; organized by
                                            &ldquo;MITS Civil Engineering Society&rdquo; on 15th September 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Engineers Day 2023.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Check Dam leveling
                                            works&nbsp;at Chipili, Madanapalle organized by ASCE MITS Student Chapter
                                            Under
                                            the Department of Civil Engineering on 18th August 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Check Dam.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Five-day Skill Development Training Program on
                                            &quot;Architectural Modelling Using REVIT&quot; was organized by Skill
                                            Development Cell from 10th to 14th August 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/assoc/Architectural%20Modelling%20Using%20REVIT.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">&quot;World Environment Day&quot; was organized by
                                            Department of Civil Engineering In Association with MITS ASCE Student
                                            Chapter
                                            05th June 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World Environment Day.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Home Expo 2023 &ndash;
                                            Building
                                            materials &amp; Allied Products Event held at Madanapalle under MITS ASCE
                                            Student Chapter was organized by Department of Civil Engineering during 26
                                            &ndash; 28 May 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/HOME EXPO-2023.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Chandragiri fort &amp;
                                            Kalyani
                                            Dam, Tirupati was organized by Department of Civil Engineering on 21st May
                                            2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/INDUSTRIAL Visit to Tirupati-21 May 2023.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A National Level Technical Symposium CITA&#39;23
                                            was
                                            organized by Department of Civil Engineering on 26th April 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Civil%20Engineering%20Technical%20Augury.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on Scope of Engineering Graduates
                                            as
                                            &quot;Techno-Managers&quot; was organized by Department of Civil Engineering
                                            on
                                            17th April 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Techno-Managers.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Krishna Raja Sagara Dam,
                                            Mysore
                                            was organized by Department of Civil Engineering on 12 March 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Industrial Visit to Krishna Raja Sagara Dam-12 March 2023.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Gandikota Reservoir Project
                                            located between Gandikota village and Kondapur village of Kadapa district
                                            was
                                            organized by Department of Civil Engineering on 02 February 2023.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Industrial Visit to Gandikota Reservoir Project-02 February 2023.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;A talk on
                                            Entrepreneurship
                                            Skill, Attitude and Behavior Development&rdquo; was organized by Department
                                            of
                                            Civil Engineering in association with Institution&rsquo;s Innovation Council
                                            (IIC) and Entrepreneurship Development Cell (ED) on 27th December
                                            2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/A talk on Entrepreneurship Skill-27th December 2022.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Faculty Development Program on&nbsp; &quot;Soft
                                            Computing Techniques for Civil Engineers&rdquo; was organized by Department
                                            of
                                            Civil Engineering during 05th to 12nd December 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Soft Computing Techniques for Civil Engineers-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering organized a
                                            Guest
                                            Lecture on &quot;Low-Cost Housing&rdquo; on 15th December 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Low-Cost Housing-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Pedderu Dam was organized
                                            by
                                            Department of Civil Engineering on 04th December 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Industrial Visit to Pedderu Dam-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;My Story &ndash;
                                            Motivational Session by a Start-up Founder&rdquo; was organized by
                                            Department of
                                            Civil Engineering on 26th November 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Final Report_GuestLecture_IIIC_26122022.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering organized a
                                            Guest
                                            Lecture on &quot;Sustainable Construction Practices&rdquo; on 10th November
                                            2022
                                            by Dr. T.S.Viswanatha, Professor from Vellore Institute of Technology,
                                            Vellore.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Guest Lecture on Sustainable Construction Practices.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Kalyani Dam at Tirupati was
                                            organized by Department of Civil Engineering on 12 November 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Industrial Visit to Kalyani Dam at Tirupati-12 November 2022-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An &quot;Engineers&#39; Day&quot; Celebration was
                                            organized by Department of Civil Engineering on 15th September 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Engineers Day report 15-09-2022.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on the latest trends in
                                            waterproofing
                                            and repair of concrete structures was organized by Department of Civil
                                            Engineering on 26th August 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Guest Lecture on the latest trends in waterproofing and repair of concrete structures -min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on Civil Non-destructive Test
                                            (NDT)
                                            was organized by Department of Civil Engineering on 26th July 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Guest Lecture on Civil Non-destructive Test.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A National Level Student Symposium Civil
                                            Engineering
                                            Technical Augury (CITA&rsquo;22) was organized by Dept of Civil Engineering
                                            MITS
                                            on 30th May 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/A%20Report%20on%20National%20Level%20Student%20Symposium%20CITA.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">&quot;An Industrial Visit to ROOF INDIA Exhibition
                                            was
                                            organized by the Dept. of Civil on 21 - 23 April 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Report%20on%20industry%20visit%20civil.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">&quot;World Water Day&quot; was organized by
                                            Department of Civil Engineering on 22nd March 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/WORLD%20WATER%20DAY%202022-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">Alumni webinar on Path to Higher Studies in USA
                                            was
                                            organized by Department of Civil Engineering on 16th March 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Alumni%20webinar%20on%20Path%20to%20Higher%20Studies%20in%20USA.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Climate Change And Its
                                            Impact
                                            on Environment&quot; was organized by Department of Civil Engineering on 3rd
                                            March 2022.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Climate%20change%20and%20its%20impact%20on%20environment-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">World Water Day was organized by Department of
                                            Civil
                                            Engineering on 22nd March 2021.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/WORLD%20WATER%20DAY%202021.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Six days workshop on &quot;Revit
                                            Architecture&quot;
                                            for B.Tech III Year Civil students organized by Department of Civil
                                            Engineering
                                            and Collaboration with APSSDC on 17th March 2021.</p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">Industrial Visit to Mettur Dam, Salem, Tamil Nadu
                                            was
                                            organized by Department of Civil Engineering on 08 February 2020.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Industrial%20Visit%20to%20Mettur%20Dam-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Awareness Programme on &ldquo;Water Supply and
                                            Wastewater Engineering&rdquo; for B.Tech students was organized by
                                            Department of
                                            Civil on 25th October 2019.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Guest%20lecture_water%20supply.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">World Water Monitoring Day was organized by
                                            Department
                                            of Civil on 18th September 2019.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/World%20Water%20Monitoring%20Day.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering organized
                                            &ldquo;ENGINEERS&rsquo; DAY&rdquo; on 15th September 2019 commemorating the
                                            Birth Anniversary of Sir M.Visvesvaraya.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Engineers'%20Day%20Report.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Awareness program on &ldquo;Jal Shakti Abhiyan
                                            Jal
                                            Divas&rdquo; was organized by Department of Civil Engineering on 22nd July
                                            2019.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Jal%20Shakti%20Abhiyan.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A One Day National Level Students&#39; Technical
                                            Symposium CITA - 2K19 was organized by Department of Civil Engineering on
                                            04th
                                            April 2019.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CITA-19-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Geo-technical Aspects in
                                            Ground Improvement&quot; organized by Department of Civil Engineering on
                                            22nd
                                            February 2019.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Geotechnical%20Aspects%20in%20Ground%20Improvement.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to Polavaram Dam Project was
                                            organized by the Dept. of Civil on 28 - 29 January 2019.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Polavaram%20Dam%20Project-min.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Two-day National level workshop on
                                            &ldquo;VSSC/ISRO&rsquo;s FEASTSMT FEA Technology&quot; was organized by the
                                            Department of Civil Engineering at MITS on 17 - 18 December 2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/VSSC-ISRO-min.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on Condition Assessment &amp; Non
                                            Destruction Testing of Concrete: Basics, Importance and Methods was
                                            organized by
                                            Dept. of Civil on 20th December 2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Condition%20Assessment%20and%20Non-Destructive%20Testing%20of%20Concrete-min.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Awareness Programme on &ldquo;PRE Engineering
                                            buildings&rdquo; was organized by the Department of Civil Engineering at
                                            MITS on
                                            5th December 2018.</p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A seminar on &quot;Career Planning and
                                            Opportunities
                                            in Building Information and modelling (BIM) Industry&quot; Department of
                                            Civil
                                            Engineering on 26th September 2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Career%20Planning%20and%20Opportunities%20in%20Building%20Information%20and%20modelling%20(BIM)%20Industry.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering organized
                                            &ldquo;ENGINEERS&rsquo; DAY&rdquo; on 15th September 2018 commemorating the
                                            birth Anniversary of Sir M.Visvesvaraya.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/engineersday2018-min.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering organized
                                            One-day
                                            Guest Lecture on &ldquo;Construction Project Management&rdquo; on 4th August
                                            2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Construction%20Project%20Management-min.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering organized a
                                            two
                                            day hands on training on Total Station to B.Tech- III Year II semester
                                            students
                                            on 21 - 22 April 2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Training%20on%20Total%20Station-min.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Design of Tall
                                            Structures&rdquo; was organized by the Department of Civil Engineering for
                                            M.Tech and B.Tech students in the forenoon session on 7 April 2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Design%20of%20Tall%20Structures-min.pdf"
                                                target="_blank">Click Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A One Day National Level Technical Symposium
                                            CITA&#39;18 organized by Department of Civil Engineering on 27th March
                                            2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CITA-18-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Shell Structures&rdquo;
                                            was
                                            organized by the Department of Civil Engineering for M.Tech and B.Tech
                                            students
                                            in the forenoon session on 28 March 2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/One%20Day%20Guest%20Lecture%20on%20Shell%20Structures-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Concrete Technology and
                                            Field Issues&rdquo; was organized by the Department of Civil Engineering for
                                            M.Tech and B.Tech students, in the forenoon session on 07th March,
                                            2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Concrete%20Technology%20and%20Field%20Issues%20by%20UltraTech%20Cement.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &ldquo;Orientation and Career
                                            Guidance to Civil Engineering Students&rdquo; organized by Department of
                                            Civil
                                            Engineering on 09th February 2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Orientation%20and%20Career%20Guidance%20to%20Civil%20Engineering%20Students-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on Conceptual Design of Earthquake
                                            Resistant Structures for B.Tech &amp; M.Tech Civil students organized by
                                            Dept.
                                            of Civil on 19-01-2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Conceptual%20Design%20of%20Earthquake%20Resistant%20Structures.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">Inauguration of Advanced Concrete Technology
                                            Laboratory was organised by Department of Civil Engineering on 1st January
                                            2018.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Advanced%20Concrete%20Technology.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Industrial Visit to &ldquo;Architecture,
                                            Construction and Engineering (ACE) Tech-2017&rdquo; held at Bangalore
                                            International Exhibition Center, Tumkur Road, Bangalore, Karnataka on 8th
                                            October 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/ACE%20Tech-2017.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A One Day National Level Workshop on &ldquo;REPAIR
                                            AND
                                            REHABILITATION OF STRUCTURES&rdquo; was organized by Department of Civil
                                            Engineering on 26th September 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/REPAIR%20AND%20REHABILITATION%20OF%20STRUCTURES.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Steel concrete composite
                                            high
                                            rise building construction&quot; was organized by Dept. of Civil on 15th
                                            September 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Steel%20Concrete%20Composite%20High%20Rise%20Building%20Construction.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering organised
                                            &ldquo;ENGINEERS&rsquo; DAY&rdquo; was organized by Dept. of Civil on 15th
                                            September 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/ENGINEERS%20DAY%20CELEBRATION%202017.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">Industrial Visit to Ready Mix Concrete Plant, Tar
                                            Plant at Piler &amp; Bahuda Dam at Nimmanapalle was organized by Dept. of
                                            Civil
                                            Engineering on 9th September 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Bahuda%20Dam.pdf">Click Here
                                                For
                                                Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">One Day Hands-on Training on &quot;Advanced
                                            Non-Destructive Testing for In-Situ Concrete&quot; was organized by Dept. of
                                            Civil on 1st Sepetember 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Advanced%20Non-Destructive%20Testing%20For%20In-Situ%20Concrete.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">An Interaction Programme on &ldquo;Neeru Pragathi
                                            Udyamam&rdquo; was organized by Dept.of Civil Engineering on 24th May
                                            2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/NEERU%20PRAGATHI%20UDYAMAM.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A One Day National Level Technical Symposium
                                            CITA&#39;17 was organized by Department of Civil Engineering on 12th April
                                            2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CITA%E2%80%9917.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Structural Analysis - An
                                            Overview&quot; by Dr. M. Sunil Kumar for B.Tech II &amp; III year students
                                            was
                                            organized by Dept. of Civil on 30th March 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Guest%20Lecture%20on%20Structural%20Analysis%20-%20An%20Overview.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;New Construction
                                            Materials
                                            for Roads and Buildings&quot; for B.Tech Students was organized by Dept. of
                                            Civil on 28th February 2017.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/New%20Construction%20Materials%20for%20Roads%20And%20Buildings.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering conducted
                                            &ldquo;Building Materials Day&rdquo; was organized by Dept. of Civil on 02nd
                                            November 2016.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Building%20Materials%20Day%20Exhibition.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Recent Advances in
                                            Concrete
                                            Technology&quot; was organized by Dept. of Civil on 05-10-2016 by resource
                                            person Dr. N. Krishna Murthy organized by Dept. of Civil on 05-10-2016.</p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Sustainability in Road
                                            Infrastructure &amp; Career Opportunities in Transportation Engg.&quot; by
                                            resource person Prof. Amaranatha Reddy organized by Dept. of Civil on
                                            17-09-2016.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Sustainability%20in%20Road%20Infrastructure.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A Guest Lecture on &quot;Smart City
                                            Development&quot;
                                            by resource person Dr. Majumdar Pradeep Kumar was organized by Dept. of
                                            Civil on
                                            09-08-2016.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Smart%20City%20Development.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A One Day National Level Students Technical
                                            Symposium
                                            CITA&#39;16 was organized by Department of Civil Engineering on 12th of
                                            April
                                            2016.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/CITA%E2%80%9916.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">A One day workshop on &quot;Advanced Surveying
                                            Methods&quot; was organized by Department of Civil on 04-04-16.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Advanced%20Surveying%20Methods.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Department of Civil Engineering conducted
                                            &ldquo;Building Materials Day 2K15&rdquo; on 17th November 2015.<br />
                                            <a href="https://mits.ac.in/Building%20Materials%20Day/" target="_blank">Click
                                                Here For Event Details</a>
                                        </p>
                                    </li>
                                    <li>
                                        <p style="text-align:justify">The Engineer&#39;s Day Celebrations 2015 was
                                            Organized
                                            by Department of Civil Engineering on 15th September 2015.<br />
                                            <a href="https://mits.ac.in/assets/pdf/civil/Engineers%20day%20celebrations%20report%202015-min.pdf"
                                                target="_blank">Click Here For Report on Event</a>
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>


                    <!--dep> abouts start end-->





                </div>


            </div>




        </div>
    </div>
























@endsection