@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Positions Offered</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li style="display:none">
                        <a href="https://mits.ac.in/career">test</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/career">Careers</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/positionsoffered"> Positions Offered </a>
                    </li>
                    <!-- <li>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                <a href="https://mits.ac.in/special-recruitment-drive"> Special Recruitment Drive </a>
                                                                                                                                                                                                                                                                                                                                                                                                                                                            </li> -->
                    <!--<li>-->
                    <!--    <a href="https://mits.ac.in/internationalfaculty"  >International Faculty</a>-->
                    <!--</li>-->
                    <!--<li>-->
                    <!--    <a href="#tab-4" data-tab="tab-4">Visiting Faculty </a>-->
                    <!--</li> -->
                    <!--<li>-->
                    <!--    <a href="#"  >JRF</a>-->
                    <!--</li>-->
                    <li>
                        <a href="https://mits.ac.in/mits-benefits">Benefits</a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/press">Press Release</a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/career-contact">Contact</a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="#"  >Contact</a>-->
                    <!--</li> -->
                    <!--  <li>-->
                    <!--    <a href="#">HR Consultancy</a>-->
                    <!--</li>-->
                    <!-- <li>-->
                    <!--    <a href="#tab-8" data-tab="tab-8">Contact</a>-->
                    <!--</li>-->
                </ul>
                <!-- 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        <style>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            table tr:hover {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                background-color: #f9e6e6;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                /* light pink highlight */
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                cursor: pointer;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            }
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </style> -->


            </div>
        </div>
    </div>
    <style>
        /* Add this once at the top of your HTML file */
        .tight-lines p {
            line-height: 2;
            margin: 4px 0;
        }

        .tight-lines h6 {
            margin: 4px 0;
        }
    </style>
    <!--tab-->

    <div class="career-sec pt-3">
        <div class="container">
            <div class="heading mb-3 text-center" style="font-weight: bold; padding-bottom: 5px;">
                Faculty Recruitment Drive for the Academic Year 2026-27
            </div>
            <!-- <div class="heading mb-3">Special Recruitment Drive for the Academic Year 2025-26</div> -->
            <p class="main-text">
            <div style="float:left">
                <a href="https://mits.ac.in/mits-benefits">
                    <p><img style="width:120px;height:50px;display:inline;padding-left:20px" src="assets/arrow.gif"
                            alt="" /><br><img style="width:150px;height:50px;display:inline;" src="assets/benifit.jpg"
                            alt="" />
                    </p>
                </a>
            </div>
            <p style="text-align: justify;">MITS, the Madanapalle Institute of Technology & Science (mits.ac.in) has reached
                an exciting stage in its
                evolution as an institution ever since
                its establishment in 1998. Poised for exponential growth in the next few years, MITS invites applications
                from self-motivated, committed and competent academic
                leaders who can make a difference and add significant value to the learning brand equity of the institution.
            </p>
        </div>
    </div>

    <div class="container">


    <div class="heading">
            <div class="subheading">
                <div class="program-list">
                    <div class="heading mb-3 text-left" style="font-weight: bold; padding-bottom: 5px;">
                        1. Training & Placements
                    </div>

                    <div class="faculty-table">
                        <table class="table table table-bordered table-boxed">
                            <thead>

                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">
                                        Department</th>
                                    <th style="text-align: center; vertical-align: middle;">
                                        Positions</th>
                                    <th style="text-align: center; vertical-align: middle;">
                                        Qualification,
                                        Experience &
                                        Pay</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr class="tight-lines">
                                    <td rowspan="2"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Training & Placement</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Sr. Placement Officer </b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum Post Graduation with 1st division from a reputed university.</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum 8 years of experience with good track record in Placement.</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">Upto Rs. 15 LPA. based on the proven experience.</b>
                                        </p>

                                       
                                    </td>
                                </tr>
                                <tr class="tight-lines">

                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Placement Officer </b>
                                        </h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum Post Graduation with 1st division from a reputed university.</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum 5 years of experience with good track record in Placement.</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">Upto Rs. 12 LPA. based on the proven experience.</b>
                                        </p>

                                       
                                    </td>
                                </tr>

 </tbody>
                        </table>

        <div class="heading">
            <div class="subheading">
                <div class="program-list">
                    <div class="heading mb-3 text-left" style="font-weight: bold; padding-bottom: 5px;">
                        2. Student Admission Managers
                    </div>

                    <div class="faculty-table">
                        <table class="table table table-bordered table-boxed">
                            <thead>

                                <tr>

                                    <th style="text-align: center; vertical-align: middle;">Position</th>
                                    <th style="text-align: center; vertical-align: middle;">Qualification,
                                        Experience &
                                        Pay</th>

                                </tr>
                            </thead>
                            <tbody>

                                <tr>

                                    <td
                                        style="vertical-align: middle; width:50%; line-height:1.4; padding:8px; text-align:center;">
                                        <div
                                            style="display:flex; align-items:center; justify-content:center; height:100%; text-align:center;">
                                            General Manager – Student Admissions <br>(from each of the state)
                                        </div>
                                    </td>

                                    <td
                                        style="vertical-align:top; width:50%; padding:8px; line-height:1.6; text-align: justify;">
                                        <b>We are expanding our national outreach and inviting applications for General
                                            Manager – Student Admissions at each state level.<br><br>


                                            <b style="color: #8B0000;">Role Summary:</b> Lead student Admissions across the
                                            state, build networks, manage outreach events, and drive admissions.<br><br>

                                            <b style="color: #8B0000;">Compensation:</b> Salary negotiable & incentives
                                            based on performance <br><br>

                                            <b style="color: #8B0000;">Eligibility:</b> Graduate/Postgraduate with 07 years
                                            of experience in student admissions or education marketing; strong
                                            communication and leadership skills; willingness to travel.
                                            <b>Local language proficiency and being a native of the state is preferred.</b>
                                            <br><br>
                                            <b>Consultants or agencies are also welcome to apply.<br><br></b>
                                            <b style="color: #8B0000;">Apply:</b> Send your resume with the subject line “GM
                                            - Student Admissions – [mention State]” to <b>jobs@mits.ac.in</b>
                                            <br><br>


                                    </td>
                                </tr>

                                <tr>
                                    <td
                                        style="vertical-align: middle; width:50%; line-height:1.4; padding:8px; text-align:center;">
                                        <div
                                            style="display:flex; align-items:center; justify-content:center; height:100%; text-align:center;">
                                            Manager – Student Admissions <br>(from each of the district)
                                        </div>
                                    </td>

                                    <!-- <td style="vertical-align:top; width:50%; line-height:1.4; padding:8px;">
                                                            2. Manager – Student Admissions (from each of the district)

                                                        </td> -->

                                    <td
                                        style="vertical-align:top; width:50%; padding:8px; line-height:1.6; text-align: justify;">
                                        <b>We are expanding our national outreach and inviting applications for Manager –
                                            Student Admissions at each district level.<br><br>


                                            <b style="color: #8B0000;">Role Summary:</b> Lead student
                                            Admissions across the district, build networks, manage outreach events, and
                                            drive admissions.<br><br>

                                            <b style="color: #8B0000;">Compensation:</b> Salary negotiable & incentives
                                            based on performance <br><br>

                                            <b style="color: #8B0000;">Eligibility:</b> Graduate/Postgraduate with 03 years
                                            of experience in student admissions or education marketing; strong
                                            communication and leadership skills; willingness to travel.
                                            <b>Local language proficiency and being a native of the district is
                                                preferred.</b>
                                            <br><br>
                                            <b>Consultants or agencies are also welcome to apply.<br><br></b>
                                            <b style="color: #8B0000;">Apply:</b> Send your resume with the subject line
                                            “Manager - Student Admissions – [mention district]” to <b>jobs@mits.ac.in</b>
                                            <br><br>


                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>





        <div class="heading">
            <div class="subheading">
                <div class="program-list">
                    <div class="heading mb-3 text-left" style="font-weight: bold; padding-bottom: 5px;">
                        3. Dean Positions
                    </div>

                    <div class="faculty-table">
                        <table class="table table table-bordered table-boxed">
                            <thead>

                                <tr>

                                    <th style="text-align: center; vertical-align: middle;">Positions</th>
                                    <th style="text-align: center; vertical-align: middle;">Qualification,
                                        Experience &
                                        Pay</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="vertical-align:top; width:50%; line-height:1.4; padding:8px;">
                                        Dean - Artificial Intelligence &amp; Machine Learning
                                        <hr style="margin:5px 0; border:0; border-top:1px solid #800000;">
                                        Dean - Computer Applications
                                        <hr style="margin:5px 0; border:0; border-top:1px solid #800000;">
                                        <!-- Dean - Research &amp; Development
                                                                                                                    <hr style="margin:5px 0; border:0; border-top:1px solid #800000;"> -->
                                        <!-- Dean - Training &amp; Skill Development
                                            <hr style="margin:5px 0; border:0; border-top:1px solid #800000;"> -->
                                        Dean - Placements
                                        <hr style="margin:5px 0; border:0; border-top:1px solid #800000;">
                                        Dean - International Relations
                                        <hr style="margin:5px 0; border:0; border-top:1px solid #800000;">
                                        Dean - Accreditations &amp; Rankings
                                        <hr style="margin:5px 0; border:0; border-top:1px solid #800000;">
                                        Dean - Admissions
                                        <hr style="margin:5px 0; border:0; border-top:1px solid #800000;">
                                        Dean - Distance Education
                                        <hr style="margin:5px 0; border:0; border-top:1px solid #800000;">
                                        <!-- Dean - Student Affairs &amp; Alumni
                                                                                                            <hr style="margin:5px 0; border:0; border-top:1px solid #800000;"> -->
                                    </td>

                                    <td style="vertical-align:top; width:50%; padding:8px; line-height:1.6;">
                                        <b style="color: #8B0000;">Qualification:</b> Ph.D. in appropriate discipline
                                        from IIT / NIT
                                        / IIM / Foreign University<br>
                                        (with 1st class at B.Tech. &amp; M.Tech.)<br><br>

                                        <b style="color: #8B0000;">Experience:</b> Minimum 15 years of Post Ph.D.
                                        experience in
                                        Academics / Research / Industry
                                        and relevant experience in the offered positions<br><br>

                                        <b style="color: #8B0000;">Salary:</b> As per the revised AICTE Pay scale at a
                                        minimum of Rs
                                        30 - 36 LPA based on the Credentials<br><br>

                                        <b style="color: #8B0000;">Note:</b> Applicants for the positions must meet the
                                        eligibility
                                        criteria as specified in the UGC guidelines<br><br>

                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <div class="heading">
            <div class="subheading">
                <div class="program-list">
                    <div class="heading mb-3 text-left" style="font-weight: bold; padding-bottom: 5px;">
                        4. Faculty Positions
                    </div>

                    <div class="faculty-table">
                        <table class="table table table-bordered table-boxed">
                            <thead>

                                <tr>
                                    <th style="text-align: center; vertical-align: middle;">
                                        Department</th>
                                    <th style="text-align: center; vertical-align: middle;">
                                        Positions</th>
                                    <th style="text-align: center; vertical-align: middle;">
                                        Qualification,
                                        Experience &
                                        Pay</th>

                                </tr>
                            </thead>
                            <tbody>

                                <tr class="tight-lines">
                                    <td rowspan="5"
                                        style="text-align: center; vertical-align: middle; width: 250px; border: 2px solid #8B0000;">
                                        <h6><b>School of Computing</b></h6>

                                    </td>
                                </tr>
                                <tr class="tight-lines">

                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.)</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization
                                                :</b>
                                            <b style="color:rgb(71, 66, 66);">CSE
                                                - Artificial Intelligence
                                                / Machine
                                                Learning / Data
                                                Science / Cyber Security /
                                                Networks</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                12 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 33 LPA</b>
                                        </p>
                                        <!-- <p style="text-align: justify;">
                                                                                                            <b style="color: #8B0000;">Note:</b>
                                                                                                            <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                                                                            must meet the eligibility
                                                                                                            criteria as specified in the UGC guidelines.</b>
                                                                                                            </p> -->
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>


                                <tr class="tight-lines">
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Associate Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.)</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization
                                                :</b>
                                            <b style="color:rgb(71, 66, 66);">CSE
                                                - Artificial Intelligence
                                                / Machine
                                                Learning / Data
                                                Science / Cyber Security /
                                                Networks</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                7 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 27.5 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Senior Assistant
                                                Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.)</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization
                                                :</b>
                                            <b style="color:rgb(71, 66, 66);">CSE
                                                - Artificial Intelligence
                                                / Machine
                                                Learning / Data
                                                Science / Cyber Security /
                                                Networks</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                2 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 16 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Assistant Professor with
                                                M.Tech Qualification</b>
                                        </h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">M.Tech.
                                                in appropriate
                                                discipline from a
                                                reputed university. (with
                                                1st class at B.Tech. &
                                                M.Tech.)</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization
                                                :</b>
                                            <b style="color:rgb(71, 66, 66);">CSE
                                                - Artificial Intelligence
                                                / Machine
                                                Learning / Data
                                                Science / Cyber Security /
                                                Networks</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                2 Years of Post
                                                M.Tech. experience in
                                                Academics / Research /
                                                Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 8 LPA to 10
                                                LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td rowspan="1"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Computer Applications</b>
                                        </h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at UG &
                                                M.Tech. / M.C.A. / M.Sc.
                                                (Computers)) </b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                15 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 33 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="tight-lines">
                                    <td rowspan="2"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Civil Engineering</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Associate Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.) </b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization:</b>
                                            <b style="color:rgb(71, 66, 66);">Structural Engineering / Environmental
                                                Engineering / Geotechnical Engineering / Construction Engineering &
                                                Management</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                7 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 25 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>


                                <tr class="tight-lines">

                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Assistant Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.) </b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization:</b>
                                            <b style="color:rgb(71, 66, 66);">Structural Engineering / Environmental
                                                Engineering / Geotechnical Engineering / Construction Engineering &
                                                Management</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                3 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 11.5 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td rowspan="3"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Electronics & Communication
                                                Engineering</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.) </b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization:</b>
                                            <b style="color:rgb(71, 66, 66);">Signal Processing / Embedded Systems
                                                / VLSI Design / Antenna Microwave</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                12 Years of Post
                                                Ph.D. experience in
                                                Academics / Research /
                                                Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 30 LPA</b>
                                        </p>
                                        <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                            <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                            <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                        </p> -->
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="tight-lines">

                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Associate Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.) </b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization:</b>
                                            <b style="color:rgb(71, 66, 66);">Signal Processing / Embedded Systems
                                                / VLSI Design / Antenna Microwave</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                7 Years of Post
                                                Ph.D. experience in
                                                Academics / Research /
                                                Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 27 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="tight-lines">

                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Assistant Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.) </b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization:</b>
                                            <b style="color:rgb(71, 66, 66);">Signal Processing / Embedded Systems
                                                / VLSI Design / Antenna Microwave</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                3 Years of Post
                                                Ph.D. experience in
                                                Academics / Research /
                                                Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 12 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td rowspan="1"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Electrical & Electronics
                                                Engineering</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Assistant Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from
                                                IIT / NIT / Foreign
                                                University. (with 1st class
                                                at B.Tech. &
                                                M.Tech.) </b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Specialization:</b>
                                            <b style="color:rgb(71, 66, 66);">Control Systems / Power Systems
                                                / Electrical Vehicle Technology</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                3 Years of Post
                                                Ph.D. experience in
                                                Academics / Research /
                                                Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 12 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td rowspan="1"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Management Studies</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Assistant Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from IIM / IIT /
                                                NIT / Foreign university.
                                                (with
                                                1st
                                                class at UG & PG in
                                                Management) </b>
                                        </p>


                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                2 Years of Post
                                                Ph.D. experience in
                                                Academics / Research /
                                                Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE Pay
                                                scale at
                                                minimum of Rs. 12 LPA</b>
                                        </p>
                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td rowspan="1"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>English & Foreign
                                                Languages</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Assistant Professor</b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from EFLU / IIT /
                                                NIT / Foreign University
                                                (with
                                                1st Class at UG & PG). </b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                5 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per revised AICTE Pay Scale
                                                of a Minimum of Rs.
                                                12 LPA</b>
                                        </p>

                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td rowspan="2"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Mathematics</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Professor </b></h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from IIT / NIT /
                                                Foreign University (with 1st
                                                Class at UG & PG).</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                15 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per revised AICTE Pay Scale
                                                of a Minimum of Rs.
                                                30 LPA</b>
                                        </p>

                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="tight-lines">

                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Assistant Professor </b>
                                        </h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">Ph.D.
                                                in appropriate
                                                discipline from IIT / NIT /
                                                Foreign University (with 1st
                                                Class at UG & PG).</b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                5 Years of Post Ph.D.
                                                experience in Academics /
                                                Research / Industry</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per revised AICTE Pay Scale
                                                of a Minimum of Rs.
                                                12 LPA</b>
                                        </p>

                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                                <tr class="tight-lines">
                                    <td rowspan="1"
                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b>Physical Education</b></h6>

                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <h6><b> Physical Director Female</b>
                                        </h6>
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Qualification:</b>
                                            <b style="color:rgb(71, 66, 66);">M.P.Ed. with 1st division from a reputed
                                                university preferably with a Ph.D. in appropriate discipline.
                                            </b>
                                        </p>

                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Experience:</b>
                                            <b style="color:rgb(71, 66, 66);">Minimum
                                                5 years of post
                                                Ph.D. experience</b>
                                        </p>
                                        <p style="text-align: justify;">
                                            <b style="color: #8B0000;">Salary:</b>
                                            <b style="color:rgb(71, 66, 66);">As
                                                per the revised AICTE pay
                                                scale at a minimum of Rs. 11
                                                LPA</b>
                                        </p>

                                        <p style="text-align: center;">
                                            <b style="color: #8B0000;">Higher
                                                pay for deserving
                                                applicants.</b>
                                        </p>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <h5 style="color: #1e3a8a; margin-bottom: 15px;">
                            Note: Applicants for the above mentioned positions must meet the
                            eligibility criteria as
                            specified in the UGC guidelines.

                        </h5>
                    </div>
                </div>
            </div>
        </div>



        <div
            style="display: flex; justify-content: center; align-items: center; min-height: 5vh; background-color:rgb(255, 255, 255);">

            <a href="https://mits.ac.in/mits-benefits">
                <p><img style="width:120px;height:50px;display:inline;padding-left:20px" src="assets/arrow.gif"
                        alt="" /><br><img style="width:150px;height:50px;display:inline;" src="assets/benifit.jpg" alt="" />
                </p>
        </div></a>
        <div>
            <ul
                style="list-style: none; padding: 20px 30px; text-align: center; border: 2px solid #990000; border-radius: 12px; background-color: #ffffff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                <li>
                    <h4 style="color: #1e3a8a; margin-bottom: 15px;">
                        Interested applicants may send their updated resumes to
                        <a href="mailto:jobs@mits.ac.in"
                            style="color: #2563eb; text-decoration: none; font-weight: bold;">jobs@mits.ac.in</a>
                    </h4>
                    <p style="color: #990000; font-size: 20px; margin: 0;">
                        <b>For further details, please contact:</b> <strong style="color: #111827;">9160020744 /
                            9100973274</strong>
                    </p>
                </li>
            </ul>
        </div>
        <br><br><br>
    </div>
    </div>
    </div>
    </div>

@endsection