@extends('layouts.app')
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

    <!--tab-->

    <div class="career-sec pt-3">
        <div class="container">
            <div class="heading mb-3 text-center" style="font-weight: bold; padding-bottom: 5px;">
                Faculty Recruitment Drive for the Academic Year 2025-26
            </div>
            <!-- <div class="heading mb-3">Special Recruitment Drive for the Academic Year 2025-26</div> -->
            <p class="main-text">
            <div style="float:left">
                <a href="https://mits.ac.in/mits-benefits">
                    <p><img style="width:120px;height:50px;display:inline;padding-left:20px" src="assets/arrow.gif"
                            alt="" /><br><img style="width:150px;height:50px;display:inline;" src="assets/benifit.jpg"
                            alt="" />
                    </p>
            </div></a>
            <p style="text-align: justify;">MITS, the Madanapalle Institute of Technology & Science (mits.ac.in) has reached
                an exciting stage in its
                evolution as an institution ever since
                its establishment in 1998. Poised for exponential growth in the next few years, MITS invites applications
                from self-motivated, committed and competent academic
                leaders who can make a difference and add significant value to the learning brand equity of the institution.
            </p>


            <div class="heading">
                <div class="subheading">
                    <div class="program-list">
                        <div class="heading mb-3 text-center" style="font-weight: bold; padding-bottom: 5px;">
                            Faculty Positions
                        </div>

                        <div class="faculty-table">
                            <table class="table table table-bordered table-boxed">
                                <thead>

                                    <tr>
                                        <th style="text-align: center; vertical-align: middle;">Department</th>
                                        <th style="text-align: center; vertical-align: middle;">Positions</th>
                                        <th style="text-align: center; vertical-align: middle;">Qualification, Experience &
                                            Pay</th>

                                    </tr>
                                </thead>
                                <tbody>

                                    <!-- <tr>
                                                                                                            <td rowspan="1"
                                                                                                                style="text-align: center; vertical-align: middle; width: 250px; border: 2px solid #8B0000;">
                                                                                                                <h6><b>School of Computing</b></h6>
                                                                                                            </td>

                                                                                                            <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                                                                                                <h6><b>Dean</b></h6>
                                                                                                            </td>

                                                                                                            <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                                                                                                <p style="text-align: justify;">
                                                                                                                    <b style="color: #8B0000;">Qualification:</b>
                                                                                                                    <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                                                                                        National Importance Institutes / Foreign Universities. (with 1st
                                                                                                                        class
                                                                                                                        at B.Tech. & M.Tech.)</b>
                                                                                                                </p>

                                                                                                                <p style="text-align: justify;">
                                                                                                                    <b style="color: #8B0000;">Experience:</b>
                                                                                                                    <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                                                                                        experience in Academics / Research / Industry.</b>
                                                                                                                </p>
                                                                                                                <p style="text-align: justify;">
                                                                                                                    <b style="color: #8B0000;">Salary:</b>
                                                                                                                    <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                                                                                        minimum of Rs 50 LPA.</b>
                                                                                                                </p>
                                                                                                                <p style="text-align: justify;">
                                                                                                                    <b style="color: #8B0000;">Note:</b>
                                                                                                                    <b style="color:rgb(71, 66, 66);">Applicants for the position of Dean
                                                                                                                        must meet the eligibility
                                                                                                                        criteria as specified in the UGC guidelines.</b>
                                                                                                                </p>
                                                                                                                <p style="text-align: center;">
                                                                                                                    <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                                                                                                </p>
                                                                                                            </td>
                                                                                                        </tr> -->

                                    <tr>
                                        <td rowspan="6"
                                            style="text-align: center; vertical-align: middle; width: 250px; border: 2px solid #8B0000;">
                                            <h6><b>School of Computing</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Dean</b></h6>
                                        </td>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.)</b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 45 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Dean
                                                    must meet the eligibility
                                                    criteria as specified in the UGC guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes /
                                                    Foreign Universities. (with 1st class at B.Tech. & M.Tech.)</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Specialization :</b>
                                                <b style="color:rgb(71, 66, 66);">CSE - Artificial Intelligence / Machine
                                                    Learning / Data
                                                    Science / Cyber Security / Networks</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 12 years of
                                                    experience in Academics /
                                                    Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 33 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility
                                                    criteria as specified in the UGC guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Associate Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes /
                                                    Foreign Universities. (with 1st class at B.Tech. & M.Tech.)</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Specialization :</b>
                                                <b style="color:rgb(71, 66, 66);">CSE - Artificial Intelligence / Machine
                                                    Learning / Data
                                                    Science / Cyber Security / Networks</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 7 years of
                                                    experience in Academics /
                                                    Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                    Professor
                                                    must meet the eligibility
                                                    criteria as specified in the UGC guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Senior Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes /
                                                    Foreign Universities. (with 1st class at B.Tech. & M.Tech.)</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Specialization :</b>
                                                <b style="color:rgb(71, 66, 66);">CSE - Artificial Intelligence / Machine
                                                    Learning / Data
                                                    Science / Cyber Security / Networks</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 2 years of
                                                    experience in Academics /
                                                    Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 15 LPA.</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor - 2</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from a
                                                    reputed university. (with 1st class at B.Tech. & M.Tech.)</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Specialization :</b>
                                                <b style="color:rgb(71, 66, 66);">CSE - Artificial Intelligence / Machine
                                                    Learning / Data
                                                    Science / Cyber Security / Networks</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 2 years of
                                                    experience in Academics /
                                                    Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 12.5 LPA.</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor - 1</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">M.Tech. in appropriate discipline from a
                                                    reputed university. (with 1st class at B.Tech. & M.Tech.)</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Specialization :</b>
                                                <b style="color:rgb(71, 66, 66);">CSE - Artificial Intelligence / Machine
                                                    Learning / Data
                                                    Science / Cyber Security / Networks</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post M.Tech. with a minimum of 2 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs. 7.5 LPA to 10 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Additional increments for National
                                                    Importance Institutes or Foreign Universities applicants.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td rowspan="3"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Computer Applications</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Associate Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 10 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 25 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                    Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 5 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Civil Engineering</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle;">
                                            <h6><b> Associate Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 7 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 25 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                    Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 3 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td rowspan="3"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Electronics & Communication Engineering</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 12 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Associate Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 7 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 25 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                    Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 3 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Electrical & Electronics Engineering</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 12 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 3 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Mechanical Engineering</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 12 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at B.Tech. & M.Tech.) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 3 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td rowspan="2"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Management Studies</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from IIM's
                                                    / National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                    experience in Academics / Research / Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from IIM's
                                                    / National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 5 years of
                                                    experience in Academics or Industry.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="3"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>English</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    EFLU's / National Importance Institutes / Foreign Universities. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Associate Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    EFLU's / National Importance Institutes / Foreign Universities. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 10 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 25 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                    Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    EFLU's / National Importance Institutes / Foreign Universities. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 5 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Mathematics</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 5 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="2"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Physics</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 5 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td rowspan="3"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Chemistry</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 15 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 27.5 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Associate Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 10 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 25 LPA.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Note:</b>
                                                <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                    Professor
                                                    must meet the eligibility criteria as specified in the UGC
                                                    guidelines.</b>
                                            </p>
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Assistant Professor</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. in appropriate discipline from
                                                    National Importance Institutes / Foreign Universities. (with 1st
                                                    class
                                                    at UG & PG) </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Ph.D. with a minimum of 5 years of
                                                    teaching experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the revised AICTE Pay scale at
                                                    minimum of Rs 11 LPA.</b>
                                            </p>
                                            <!-- <p style="text-align: justify;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <b style="color: #8B0000;">Note:</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <b style="color:rgb(71, 66, 66);">Applicants for the position of Associate
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                Professor
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                must meet the eligibility criteria as specified in the UGC
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                guidelines.</b>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </p> -->
                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                                                                    <td rowspan="1"
                                                                                        style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                                                                        <h6><b>Physical Education</b></h6>

                                                                                    </td>
                                                                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                                                                        <h6><b> Physical Director Female</b></h6>
                                                                                    </td>
                                                                                    <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                                                                        <p style="text-align: justify;">
                                                                                            <b style="color: #8B0000;">Qualification:</b>
                                                                                            <b style="color:rgb(71, 66, 66);">Ph.D. M.P.Ed. or M.P.Ed with 1st division
                                                                                                in appropriate discipline from a reputed university </b>
                                                                                        </p>

                                                                                        <p style="text-align: justify;">
                                                                                            <b style="color: #8B0000;">Experience:</b>
                                                                                            <b style="color:rgb(71, 66, 66);">Minimum of 3 years of experience.</b>
                                                                                        </p>
                                                                                        <p style="text-align: justify;">
                                                                                            <b style="color: #8B0000;">Salary:</b>
                                                                                            <b style="color:rgb(71, 66, 66);">As per the AICTE norms.</b>
                                                                                        </p>

                                                                                        <p style="text-align: center;">
                                                                                            <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                                                                        </p>
                                                                                    </td>
                                                                                </tr> -->
                                    <tr>
                                        <td rowspan="8"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Training & Placement </b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Java Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">B.Tech / M.Tech with 1st division from a
                                                    reputed university. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a Java
                                                    Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale at a Minimum of Rs. 9+
                                                    Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Python Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">B.Tech / M.Tech with 1st division from a
                                                    reputed university. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a Python
                                                    Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale at a Minimum of Rs. 9+
                                                    Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> SQL Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">B.Tech / M.Tech with 1st division from a
                                                    reputed university. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a SQL
                                                    Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale at a Minimum of Rs. 9+
                                                    Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> UNIX Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">B.Tech / M.Tech with 1st division from a
                                                    reputed university. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a UNIX
                                                    Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale at a Minimum of Rs. 9+
                                                    Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> AWS Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">B.Tech / M.Tech with 1st division from a
                                                    reputed university. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a AWS
                                                    Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale at a Minimum of Rs. 9+
                                                    Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Aptitude Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">M.Tech. / M.Sc. (Mathematics or
                                                    Statistics) with 1st division from a reputed university. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a
                                                    Aptitude
                                                    Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);"> Pay Scale of Rs. 50,760/-</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Verbal Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">M.A. English with 1st division from a
                                                    reputed university. </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a Verbal
                                                    Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);"> AICTE VII Pay Scale at a Minimum of Rs.
                                                    9+ Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>

                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Soft Skills Trainer</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">M.A. English with 1st division from a
                                                    reputed university.</b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a Soft
                                                    Skills Trainer.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);"> AICTE VII Pay Scale at a Minimum of Rs.
                                                    9+ Lakhs. Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="1"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>English & Foreign Languages</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Trainer<br> (Japanese / German / French)</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">A Bachelor's or Master's degree preferably
                                                    in English Language and a Degree / Certification in German / French /
                                                    Japanese like TDL/CEFR/JUPT etc </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 Years of experience as a
                                                    Japanese / German / French Trainer</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale of a Minimum of Rs.
                                                    10+ Lakhs. Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="3"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Skill Development, Training & Placement office</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Vice Principal </b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D from reputed University.</b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">10 plus years of progressive leadership
                                                    experience in designing and implementing skill development/training
                                                    programs successfully.
                                                    Proven Track record of facilitating internships/placements opportunities
                                                    in premier technical institution.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">The remuneration and benefits will be on
                                                    par with the deemed to be Universities.</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Senior Placement officer </b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Graduation with 1st division from a
                                                    reputed university.</b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 10 years of Placement experience
                                                    with good track record.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale at a Minimum of Rs.
                                                    13+ Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>

                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Placement officer </b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Post Graduation with 1st division from a
                                                    reputed university.</b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum 5 years of Placement experience
                                                    with good track record.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">AICTE VII Pay Scale at a Minimum of Rs.
                                                    9.5+ Lakhs Per Annum</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td rowspan="1"
                                            style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b>Physical Education</b></h6>

                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <h6><b> Physical Director Female</b></h6>
                                        </td>
                                        <td style="text-align: center; vertical-align: middle; border: 2px solid #8B0000;">
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Qualification:</b>
                                                <b style="color:rgb(71, 66, 66);">Ph.D. M.P.Ed. or M.P.Ed with 1st division
                                                    in appropriate discipline from a reputed university </b>
                                            </p>

                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Experience:</b>
                                                <b style="color:rgb(71, 66, 66);">Minimum of 3 years of experience.</b>
                                            </p>
                                            <p style="text-align: justify;">
                                                <b style="color: #8B0000;">Salary:</b>
                                                <b style="color:rgb(71, 66, 66);">As per the AICTE norms.</b>
                                            </p>

                                            <p style="text-align: center;">
                                                <b style="color: #8B0000;">Higher pay for deserving applicants.</b>
                                            </p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>



            <div
                style="display: flex; justify-content: center; align-items: center; min-height: 5vh; background-color:rgb(255, 255, 255);">

                <a href="https://mits.ac.in/mits-benefits">
                    <p><img style="width:120px;height:50px;display:inline;padding-left:20px" src="assets/arrow.gif"
                            alt="" /><br><img style="width:150px;height:50px;display:inline;" src="assets/benifit.jpg"
                            alt="" />
                    </p>
            </div></a>
            <ul
                style="list-style: none; padding: 20px 30px; text-align: center; border: 2px solid #990000; border-radius: 12px; background-color: #ffffff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                <li>
                    <h4 style="color: #1e3a8a; margin-bottom: 15px;">
                        Interested applicants may send their updated resumes to
                        <a href="mailto:jobs@mits.ac.in"
                            style="color: #2563eb; text-decoration: none; font-weight: bold;">jobs@mits.ac.in</a>
                    </h4>
                    <p style="color: #990000; font-size: 20px; margin: 0;">
                        <b>For further details, please contact:</b> <strong style="color: #111827;">9100080999</strong>
                    </p>
                </li>
            </ul>



        </div>
    </div>


@endsection