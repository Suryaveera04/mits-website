@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Careers</h1>
    </div>

    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li>
                        <a href="{{url('career')}}">Careers</a>
                    </li>
                    <!-- <li>
                            <a href="https://mits.ac.in/vcpositionoffered">VC Position offered</a>
                        </li> -->
                    <li>
                        <a href="https://mits.ac.in/positionsoffered" data-tab="tab-1"> Faculty Positions Offered </a>
                    </li>
                    <!-- <li>
                                <a href="{{url('mits-positions-offered')}}"> Positions Offered </a>
                            </li> -->
                    <!--<li>-->
                    <!--    <a href="{{url('internationalfaculty')}}"  >International Faculty</a>-->
                    <!--</li>-->
                    <!--<li>-->
                    <!--    <a href="#tab-4" data-tab="tab-4">Visiting Faculty </a>-->
                    <!--</li> -->
                    <li>
                        <a href="#">JRF</a>
                    </li>
                    <li>
                        <a href="{{url('mits-benefits')}}" class="active">Benefits</a>
                    </li>
                    <li>
                        <a href="#">Apply</a>
                    </li>
                    <li>
                        <a href="{{url('press')}}">Press Release</a>
                    </li>
                    <li>
                        <a href="#">HR Consultancy</a>
                    </li>
                    <!-- <li>-->
                    <!--    <a href="#tab-8" data-tab="tab-8">Contact</a>-->
                    <!--</li>-->
                </ul>
            </div>
        </div>
    </div>
    <div class="career-sec">
        <div class="container">
            <div class="heading mb-4">MITS offers the following opportunities and attractive Employee Benefits</div>
            <h4>Research Publications:</h4>
            <div class="program-list benifits-hr">
                <ul>
                    <li>
                        <p><b>Criteria I:</b> Incentive amount for High quality journals such as Nature communications,
                            IEEE, ISME etc.</p>
                        <p>The incentive amount shall be Rs.25,000/- per publication which will be distributed in the ratio
                            of 60:40. The 1st author necessarily be from MITS shall be eligible for
                            60% of Rs.25,000/- and the balance amount shall be distributed amongst the remaining authors
                            from MITS. There shall be no limit to number of authors.</p>
                        <p>The 2nd publication from the same author shall be rewarded with Rs.40,000/-, and the 1st author
                            shall be eligible for 60% of Rs.40,000/- and the balance amount shall be distributed amongst the
                            remaining authors from MITS.</p>

                        <p>The 3rd publication from the same author shall be rewarded with Rs.50,000/- and the 1st author
                            shall be eligible for 60% of Rs.50,000/- and the balance shall be distributed amongst the
                            remaining authors from MITS.</p>
                        <hr>
                        <p> <b>Note</b> The following conditions are to be fulfilled for providing incentives under
                            criterion I</p>
                        <p>1. Impact factor of the journal should be 4 and above (5-year average)</p>
                        <p>2. The H-index of the journal should be greater than 150</p>
                        <p>3. The volume (annual) of the journal should be greater than 15</p>
                    </li>
                    <li>
                        <p><b>Criteria II:</b> Incentive amount for Science Citation Index (SCI), Science Citation index
                            Expanded, Web of Science, ABDC listed journal having A* and IIM listed A journals</p>
                        <p>The incentive amount shall be Rs.15,000/- per publication, which will be distributed in the ratio
                            of 60:40. The 1st author necessarily be from MITS shall be eligible for 60% amount and the
                            balance amount shall be distributed amongst the reaming authors from MITS.</p>
                    </li>
                    <hr>
                    <li>
                        <p><b>Criteria III:</b> Incentive amount for Scopus index journals, ABDC listed journal having B&C
                            ratings and IIM listed B&C Criteria journals</p>
                        <p>The incentive amount shall be Rs.10,000/- per publication, which will be distributed in the ratio
                            of 60:40. The 1st author necessarily be from MITS shall be eligible for 60% amount and the
                            balance amount shall be distributed amongst the renaming authors from MITS.</p>
                    </li>
                    <hr>
                    <li>
                        <p><b>Criteria IV:</b> Incentive amount for UGC Care listed Journals:</p>
                        <p>The incentive amount shall be Rs.5,000/- per publication and the 1st author necessarily be from
                            MITS.</p>
                    </li>
                    <hr>
                    <li>
                        <p><b>Criteria V:</b> If 1st author is not from “Madanapalle Institute of Technology & Science</p>
                        <p>The incentive amount shall be Rs.5,000/- per publication in the journals mentioned in criteria I
                            to III, which will be distributed equally amongst all the authors from MITS.</p>
                    </li>
                    <hr>
                    <li>
                        <p><b>Criteria VI</b></p>
                        <p>(i) The incentive amount shall be Rs.5,000/- for the 1st author of the book published by renowned
                            and standard publishers.</p>
                        <p>(ii) The incentive amount shall be Rs.3,000/- for the author from MITS of the book chapter
                            published by renowned and standard publishers.</p>
                    </li>
                </ul>

                <h4>Consultancy Projects</h4>
                <div class="program-list">
                    <ul>
                        <li>If there is a substantial contribution by the faculty member and the staff in the consultancy
                            project and no resources of the College (like laboratory, computer, software etc.
                            utilized), the members involved in the consultancy project will take 70% of the total net amount
                            so received by the Institution and 30% will go to the College.
                            If OD has been utilized to execute the Consultancy work than the Incentive will be limited to
                            50% net of all expenses. If there are more than 1 person involved in the
                            consultancy project, the amount will be equally distributed.</li>
                        <li>If the resource of the College such as laboratory facilities, computing facilities, drafting and
                            other facilities like OD etc. have been utilized in the consultancy project,
                            the share of the College will be 50% of the net amount so received from the consultancy work and
                            50% will go to the faculty and other staff involved in the consultancy work.</li>
                    </ul>
                </div>

                <h4>Funded Project Proposals</h4>
                <div class="program-list">
                    <ul>
                        <li>Incentive will be paid to the team of investigators of research projects with external funding
                            in an amount equal to 10% of the total non-recurring grant. This incentive will be paid in two
                            parts – 5% after receipt of the 70% of the project amount and the other 5% on completion of the
                            project and receipt of the balance amount of the project. The incentive amount is divided
                            equally among all the investigators.</li>
                    </ul>
                </div>
                <h4>Conferences / Seminars / Workshops / Symposia</h4>
                <div class="program-list">
                    <ul>
                        <li>Full sponsorship (limited to Rs.15,000/- each) is also provided to all faculty members after
                            completion of the probation period for a maximum of two conferences / seminars / workshops /
                            symposiums per year held within India and during the vacation time at IITs, NITs. Beyond the
                            stipulated two opportunities, only registration fee may be payable at the discretion of
                            Management.</li>
                    </ul>
                </div>

                <h4>Hospitalization Benefits</h4>
                <div class="program-list">
                    <ul>
                        <li>Contributory Cashless Medical Health Insurance Scheme limited to Rs. 5 Lakhs on Family floater
                            scheme.</li>
                    </ul>
                </div>
                <h4>Other Benefits</h4>
                <div class="program-list">
                    <ul>
                        <li>Sports and Gym facilities in the Campus.</li>
                        <li>Casual leave for 15 days in a year on prorate basis based on date of joining in the 1st year.
                        </li>
                        <li>Vacation of 3 days, 1 week and 2 weeks depending on service.</li>
                        <li>Flexi work hours of 8 hours between 8am to 6 pm. 2nd &amp; 4th Saturdays are holidays.</li>
                        <li>Paid vacation during summer as per institution norms.</li>
                        <li>Research seed fund support.</li>
                        <li>Leaves available (CL, ML etc.,)</li>
                    </ul>
                </div>
                <h4>Special Benefits for Ph.D. holders</h4>
                <div class="program-list">
                    <ul>
                        <li>Mobile Sim with 4G data card.</li>
                        <li>News Paper will be provided at the residence</li>
                    </ul>
                </div>
            </div>
        </div>
</div @endsection