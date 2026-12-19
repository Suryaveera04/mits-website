@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Admissions</h1>
    </div>
    <!-- <div class="dcm">
                    <div class="container">
                        <div class="submenu border-bottom pb-3">
                            <div class="flex">
                                <div class="left">
                                    <ul class="d-flex flex-start" id="library-tabs">
                                        <li>
                                            <a href="" class="active" data-tab="tab-1">About</a>
                                        </li>
                                        <li>
                                            <a href="{{url('progarmme')}}">Programes Offered</a>
                                        </li>
                                        <li>
                                            <a href="pdf/admission-criteria.pdf" data-tab="tab-2">Admission Criteria</a>
                                        </li>
                                        <li>
                                            <a href="{{url('international-admission')}}" data-tab="tab-3">International Admission</a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="right">

                                    <a href="https://mits.ac.in/admission-form">Enquiry Now <span
                                            class="fa-solid fa-arrow-right"></span></a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> -->
    <div class="cse-section tabs-content active">
        <div class="container">
            <div class="dce-flex">

                <div class="heading">National Admissions Policy Process 2025-26</div>

                <div class="heading">Preamble </div>
                <div class="text">
                    <p style="text-align:justify">Madanapalle Institute of Technology & Science (MITS), Deemed
                        to be University, is dedicated to providing quality higher education and fostering
                        academic excellence in Engineering, Management, Sciences, and Humanities. The
                        institution’s admission policy embodies its commitment to merit, equity, and
                        inclusivity, with the objective of admitting students who demonstrate academic
                        competence, motivation, and a desire for holistic learning.
                        As a Deemed to be University, MITS exercises academic and administrative autonomy in the
                        design and implementation of its admission procedures while adhering to the regulations
                        of the University Grants Commission (UGC) and relevant statutory bodies. The institution
                        ensures that all admissions are conducted in a transparent and equitable manner,
                        upholding its mission to promote innovation, research, and lifelong learning.
                    </p>
                    <div class="heading">Admission Basis </div>
                    <p style="text-align:justify">Admissions to undergraduate programs at MITS are conducted on
                        the basis of merit in the qualifying examination (10+2 or equivalent), as per the
                        eligibility criteria approved by the Executive Council and in conformity with UGC
                        guidelines. </p>

                    <p style="text-align:justify">All admissions are carried out transparently through a
                        well-defined and publicly notified procedure. The university also implements reservation
                        and scholarship schemes in accordance with statutory requirements and institutional
                        policies to ensure access for students from all sections of society.</p>

                    <div class="heading">Objectives </div>
                    • Merit-based admission: Admit students based on their academic performance in the 10+2 or
                    equivalent examination, ensuring fairness and objectivity.<br><br>
                    • Transparency and accountability: Establish and maintain a clear, documented, and
                    verifiable admission process that upholds institutional integrity and builds public
                    trust.<br><br>
                    • Inclusivity and access: Promote opportunities for students from diverse socio-economic and
                    regional backgrounds by following reservation norms and offering financial assistance
                    through scholarships.<br><br>
                    • Commitment to excellence: Select candidates with the academic aptitude and inquisitive
                    mindset necessary to thrive in rigorous academic environments and contribute meaningfully to
                    innovation and research.<br><br>
                    <div class="heading">Implementation </div>
                    • The Admissions Committee of MITS, constituted as per university norms, oversees and
                    regulates the admission process across all programs. The Committee shall:<br><br>
                    • Verify candidate eligibility and academic credentials.<br><br>
                    • Prepare and approve merit lists based on 10+2 marks.<br><br>
                    • Ensure adherence to UGC and institutional regulations.<br><br>
                    • Maintain transparency through timely publication of admission criteria, merit lists, and
                    seat allocation details.<br><br>
                    • Preserve all admission-related records for audit, compliance, and quality assurance
                    reviews.<br><br>


                    <div class="publication-list mb-4">



                        <ul>


                            <li>
                                <a href="https://mits.ac.in/assets/pdf/admin/Admission_Process.pdf" target="_blank">
                                    <span class="pdf-num">1.</span> List of Courses and Eligibility Criteria
                                </a>
                            </li>
                            <li>
                                <a href="https://mits.ac.in/refund-policy.pdf" target="_blank">
                                    <span class="pdf-num">2.</span> Fee Refund Policy
                                </a>
                            </li>

                            <li>
                                <a href="https://mits.ac.in/assets/pdf/admin/Updated Prospectus.pdf" target="_blank">
                                    <span class="pdf-num">3.</span> Prospectus
                                </a>
                            </li>

                    </div>


                </div>
            </div>
        </div>
    </div>
    <div class="heading"> Fee and Scholarship Details </div>
    <img src="https://mits.ac.in/fees25-26.jpg" alt="">
    <!-- <div class="left">
                                <div class="heading">{!! $admisson->title !!} </div>
                                <div class="text">
                                    {!! $admisson->content !!}
                                </div>


                            </div> -->
    <div class="dce-right">
        <h2 class="bg-red">{{$admisson->rightContactBoxHeading}}</h2>
        <div class="boxr">
            <ul>
                <li class="d-flex flex-start">
                    <i class="fa-solid fa-envelope"></i>
                    <p>
                        <span>E Mail : </span>
                        {{$admisson->rightContactBoxEmail}}
                    </p>
                </li>
                <li class="d-flex flex-start border-bottom">
                    <i class="fa-solid fa-mobile"></i>
                    <p>
                        <span>Mobile : </span>
                        {{$admisson->rightContactBoxMobile}}
                    </p>
                </li>
                <li class="d-flex flex-start border-bottom">
                    <i class="fa-solid fa-phone"></i>
                    <p>
                        <span>Phone : </span>
                        {{$admisson->rightContactBoxPhone}}
                    </p>
                </li>

            </ul>
        </div>

        <div class="boxr">
            <h2 class="bg-red">{{$admisson->rightAdmissionBoxHeading}}</h2>
            <ul class="pdf-dowload">
                <li>
                    <a href="#" class="d-flex justify-content-between"> <span>Download Application Form</span>
                        <i class="fa-solid fa-download"></i></a>
                </li>
            </ul>
        </div>
    </div>
    </div>
    </div>
    <div class="fees-structure">
        <div class="container">
            <!-- <div class="heading text-center">{{$admisson->sectionTwoHeading}}
                                <span class="span-block">{{$admisson->sectionTwoSubHeading}}</span>
                            </div> -->

            <img src="https://mits.ac.in/fees25-26.jpg" alt="">
            <!-- <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Programmes</th>
                                        <th scope="col">Convernor Quota (Category A)*</th>
                                        <th scope="col">Management Quota (Category B)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($admissonFee as $data)
                                        <tr>
                                            <td>{{$data->programmes}}</td>
                                            <td>{{$data->convernorQuota}}</td>
                                            <td>{{$data->managementQuota}}</td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table> -->
            <!-- <p>* Subject to Govt. Regulations</p> -->
        </div>
    </div>

    <!-- <div class="fees-structure">
                        <div class="container">
                            <div class="heading text-center">{{$admisson->sectionThreeHeading}}
                                <span class="span-block">{{$admisson->sectionThreeSubHeading}}</span>
                            </div>
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Programmes</th>
                                        <th scope="col">Fee Details</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($admissonFeePg as $data)
                                        <tr>
                                            <td>{{$data->programmes}}</td>
                                            <td>{{$data->fee_details}}</td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                    </div> -->
    </div>

    <!--International Admission-->

    <!--<div class="cse-section tabs-content" id="tab-3">-->
    <!--    <div class="container">-->
    <!--        <div class="dce-flex">-->
    <!--            <div class="left">-->
    <!--                <div class="dcs-accordian">-->
    <!--                <ul class="accordian">-->
    <!--                    <li>-->
    <!--                        <h4 class="">MITS International Admissions </h4>-->
    <!--                        <div class="text" >Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and Pleasant environs of Madanapalle and is ideally located on a sprawling 30 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle.</div>-->
    <!--                    </li>-->
    <!--                    <li>-->
    <!--                        <h4 class="">Gulf Nations</h4>-->
    <!--                        <div class="text" style="display: none;">-->
    <!--                            <p>For Admissions Contact:<br>-->
    <!--                               Mr. K. MD. Riyaz Ali<br>-->
    <!--                               Asst. Administrative Officer (Admissions)<br>-->
    <!--                               +91-8008570678<br>-->
    <!--                            riyazalikmd@mits.ac.in</p>-->
    <!--                        </div>-->
    <!--                    </li>-->
    <!--                    <li>-->
    <!--                        <h4 class="">Nepal </h4>-->
    <!--                        <div class="text" style="display: none;">-->
    <!--                            <p>-->
    <!--                                For Admissions Contact:<br>-->
    <!--                                Mr. Surya Bahadur<br>-->
    <!--                                Administrative Officer (Admissions)<br>-->
    <!--                                +91-9100907315<br>-->
    <!--                                suryabahadur@mits.ac.in-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </li>-->
    <!--                    <li>-->
    <!--                        <h4 class="">Bhutan</h4>-->
    <!--                        <div class="text" style="display: none;">-->
    <!--                            <p>-->
    <!--                                For Admissions Contact:<br>-->
    <!--                                Mr. G. Sreenivasulu<br>-->
    <!--                                Asst.Administrative Officer (Admissions)<br>-->
    <!--                                +91-8008570076<br>-->
    <!--                                sreenivasulug@mits.ac.in-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </li>-->
    <!--                    <li>-->
    <!--                        <h4 class="">Bangladesh</h4>-->
    <!--                        <div class="text" style="display: none;">-->
    <!--                            <p>-->
    <!--                                For Admissions Contact:<br>-->
    <!--                                Administrative Officer (Admissions)<br>-->
    <!--                                +91-8008570069<br>-->
    <!--                                admissions@mits.ac.in-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </li>-->
    <!--                    <li>-->
    <!--                        <h4 class="">Srilanka</h4>-->
    <!--                        <div class="text" style="display: none;">-->
    <!--                            <p>-->
    <!--                                For Admissions Contact:<br>-->
    <!--                               Mr. J.T.Drupad<br>-->
    <!--                                Asst.Administrative Officer (Admissions)<br>-->
    <!--                                +91-8008570685<br>-->
    <!--                                drupadjt@mits.ac.in-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </li>-->
    <!--                    <li>-->
    <!--                        <h4 class="">Port Blair</h4>-->
    <!--                        <div class="text" style="display: none;">-->
    <!--                            <p>-->
    <!--                                For Admissions Contact:<br>-->
    <!--                               Mr. Veerappan Karthikeyan<br>-->
    <!--                                Manager (Overseas Admissions)<br>-->
    <!--                                +91-9100907314<br>-->
    <!--                                karthikeyanv@mits.ac.in-->
    <!--                            </p>-->
    <!--                        </div>-->
    <!--                    </li>-->
    <!--                </ul>-->
    <!--            </div>-->
    <!--            </div>-->
    <!--            <div class="dce-right">-->
    <!--                <h2 class="bg-red">MITS</h2>-->
    <!--                <div class="boxr admission-btn">-->
    <!--                   <a href="admissions" class="">Admission Details</a>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->



@endsection