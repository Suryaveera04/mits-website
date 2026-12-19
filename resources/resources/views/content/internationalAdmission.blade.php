@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="{{ $about->banner_image ? asset('public/uploads/' . $about->banner_image) : '' }}" alt="">
    <h1>{{$about->banner_heading}}</h1>
</div>
<div class="dcm">
    <div class="container">
        <div class="submenu border-bottom pb-3">
            <div class="flex">
                <div class="left">
                    <ul class="d-flex flex-start" id="library-tabs">
                        <li>
                            <a href="" class="active" data-tab="tab-1">About</a>
                        </li>
                        <li>
                            <a href="{{url('progarmme')}}" data-tab="tab-4">Programes Offered</a>
                        </li>
                        <li>
                            <a href="pdf/admission-criteria.pdf" target="_blank" data-tab="tab-2">Admission Criteria</a>
                        </li>

                    </ul>
                </div>
                <div class="right">
                    <a href="{{url('enquiry-form')}}">Enquiry Now <span class="fa-solid fa-arrow-right"></span></a>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="cse-section tabs-content active">
    <div class="container">
        <div class="dce-flex">
            <div class="left">
                <div class="heading mb-3">{!! $about->title !!}</div>
                <div class="text">
                    {!! $about->content !!}
                </div>


            </div>
            <div class="dce-right">
                <h2 class="bg-red">{{$about->rightContactBoxHeading}}</h2>
                <div class="boxr">
                    <ul>
                        <li class="d-flex flex-start">
                            <i class="fa-solid fa-envelope"></i>
                            <p>
                                <span>E Mail : </span>
                                admissions@mits.ac.in
                                <!-- <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                    data-cfemail="abcacfc6c2d8d8c2c4c5d8ebc6c2dfd885cac885c2c5">[email&#160;protected]</a> -->
                            </p>
                        </li>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-mobile"></i>
                            <p>
                                <span>Mobile : </span>
                                +91- 8712655132/4/8/ 9100907314
                            </p>
                        </li>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-phone"></i>
                            <p>
                                <span>Phone : </span>
                                +91-8571-280255, 280706, Extn : 102
                            </p>
                        </li>
                        <!-- <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail :   </span>
                                    {{$about->rightContactBoxEmail}}
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-mobile"></i>
                                <p>
                                    <span>Mobile :  </span>
                                    {{$about->rightContactBoxMobile}}
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone :  </span>
                                   {{$about->rightContactBoxPhone}}
                                </p>
                            </li> -->

                    </ul>
                </div>
                <!--<div class="boxr">-->
                <!--    <h2 class="bg-red">Admission-B Category </h2>-->
                <!--    <ul class="pdf-dowload">-->
                <!--        <li>-->
                <!--            <a href="#" class="d-flex justify-content-between"> <span>Download Application Form</span>  <i class="fa-solid fa-download"></i></a>-->
                <!--        </li>-->
                <!--    </ul>-->
                <!--</div>-->
            </div>
        </div>
    </div>
    <div class="fees-structure">
        <div class="container">
            <div class="heading text-center">Fee Structure for B.Tech Programmes
                <span class="span-block">Academic Year 2024-25 (per annum)</span>
            </div>
            <!-- <div class="heading text-center"> {{$about->sectionTwoHeading}}
                <span class="span-block"> {{$about->sectionTwoSubHeading}}</span> -->
        </div>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">UG Programmes</th>
                    <th scope="col">Foreign National / Gulf Quota / Overseas Citizen of India (OCI) Seats Intake
                        (15%)</th>
                    <th scope="col">Fee Details (Per Year) In Indian Rupees</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>B.Tech - Civil Engineering</td>
                    <td>9</td>
                    <td>Rs. 1,25,000/-</td>
                </tr>

                <tr>
                    <td>B.Tech - Computer Science Engineering</td>
                    <td>36</td>
                    <td>Rs. 1,25,000/-</td>
                </tr>

                <tr>
                    <td>B.Tech - Computer Science &amp; Engineering (Artificial Intelligence)</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>B.Tech - Computer Science &amp; Engineering (AI &amp; ML)</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>B.Tech - Computer Science &amp; Engineering (Data Science)</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>B.Tech - Computer Science &amp; Engineering (Cyber Security)</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>B.Tech - Computer Science &amp; Technology</td>
                    <td>-</td>
                    <td>-</td>
                </tr>


                <tr>
                    <td>B.Tech - Electrical and Electronics Engineering</td>
                    <td>9</td>
                    <td>Rs. 1,25,000/-</td>
                </tr>

                <tr>
                    <td>B.Tech - Electronics and Communication Engineering</td>
                    <td>45</td>
                    <td>Rs. 1,25,000/-</td>
                </tr>

                <tr>
                    <td>B.Tech - Mechanical Engineering</td>
                    <td>9</td>
                    <td>Rs. 1,25,000/-</td>
                </tr>


            </tbody>
            <!-- <tbody>
                    @foreach($ugfee as $data)
                        <tr>
                            <td>{{$data->programmes}}</td>
                            <td>{{$data->oci}}</td>
                            <td>{{$data->feedetails}}</td>
                        </tr>

                    @endforeach

                </tbody> -->
        </table>
    </div>
</div>

<div class="fees-structure">
    <div class="container">
        <div class="heading text-center">Fee Structure for PG Programmes
            <span class="span-block">Academic Year 2024-25 (per annum)</span>
        </div>
        <!-- <div class="heading text-center"> {{$about->sectionThreeHeading}}
            <span class="span-block"> {{$about->sectionThreeSubHeading}}</span> -->
    </div>
    <table class="table">
        <thead class="thead-dark">
            <tr>
                <th scope="col">PG Programmes</th>
                <th scope="col">Foreign National / Gulf Quota / Overseas Citizen of India (OCI) Seats Intake
                    (15%)</th>
                <th scope="col">Fee Details (Per Year) In Indian Rupees</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>MBA</td>
                <td>27</td>
                <td>Rs. 1,00,000/-</td>
            </tr>
            <tr>
                <td>MCA</td>
                <td>-</td>
                <td>-</td>
            </tr>
            <tr>
                <td>M.Tech</td>
                <td>-</td>
                <td>-</td>
            </tr>



        </tbody>
        <!-- <thead class="thead-dark">
                    <tr>
                        <th scope="col">PG Programmes</th>
                        <th scope="col">Foreign National / Gulf Quota / Overseas Citizen of India (OCI) Seats Intake
                            (15%)</th>
                        <th scope="col">Fee Details (Per Year) In Indian Rupees</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pgfee as $data)
                        <tr>
                            <td>{{$data->programmes}}</td>
                            <td>{{$data->oci}}</td>
                            <td>{{$data->feedetails}}</td>
                        </tr>

                    @endforeach

                </tbody> -->
    </table>
</div>
</div>
<!--<div class="international-add">-->
<!--     <div class="container">-->
<!--     <div class="dce-flex">-->
<!--         <div class="left">-->
<!--             <div class="dcs-accordian">-->
<!--             <ul class="accordian">-->
<!--                 <li>-->
<!--                     <h4 class="">MITS International Admissions </h4>-->
<!--                     <div class="text" >Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and Pleasant environs of Madanapalle and is ideally located on a sprawling 30 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle.</div>-->
<!--                 </li>-->
<!--                 <li>-->
<!--                     <h4 class="">Gulf Nations</h4>-->
<!--                     <div class="text" style="display: none;">-->
<!--                         <p>For Admissions Contact:<br>-->
<!--                            Mr. K. MD. Riyaz Ali<br>-->
<!--                            Asst. Administrative Officer (Admissions)<br>-->
<!--                            +91-8008570678<br>-->
<!--                         riyazalikmd@mits.ac.in</p>-->
<!--                     </div>-->
<!--                 </li>-->
<!--                 <li>-->
<!--                     <h4 class="">Nepal </h4>-->
<!--                     <div class="text" style="display: none;">-->
<!--                         <p>-->
<!--                             For Admissions Contact:<br>-->
<!--                             Mr. Surya Bahadur<br>-->
<!--                             Administrative Officer (Admissions)<br>-->
<!--                             +91-9100907315<br>-->
<!--                             suryabahadur@mits.ac.in-->
<!--                         </p>-->
<!--                     </div>-->
<!--                 </li>-->
<!--                 <li>-->
<!--                     <h4 class="">Bhutan</h4>-->
<!--                     <div class="text" style="display: none;">-->
<!--                         <p>-->
<!--                             For Admissions Contact:<br>-->
<!--                             Mr. G. Sreenivasulu<br>-->
<!--                             Asst.Administrative Officer (Admissions)<br>-->
<!--                             +91-8008570076<br>-->
<!--                             sreenivasulug@mits.ac.in-->
<!--                         </p>-->
<!--                     </div>-->
<!--                 </li>-->
<!--                 <li>-->
<!--                     <h4 class="">Bangladesh</h4>-->
<!--                     <div class="text" style="display: none;">-->
<!--                         <p>-->
<!--                             For Admissions Contact:<br>-->
<!--                             Administrative Officer (Admissions)<br>-->
<!--                             +91-8008570069<br>-->
<!--                             admissions@mits.ac.in-->
<!--                         </p>-->
<!--                     </div>-->
<!--                 </li>-->
<!--                 <li>-->
<!--                     <h4 class="">Srilanka</h4>-->
<!--                     <div class="text" style="display: none;">-->
<!--                         <p>-->
<!--                             For Admissions Contact:<br>-->
<!--                            Mr. J.T.Drupad<br>-->
<!--                             Asst.Administrative Officer (Admissions)<br>-->
<!--                             +91-8008570685<br>-->
<!--                             drupadjt@mits.ac.in-->
<!--                         </p>-->
<!--                     </div>-->
<!--                 </li>-->
<!--                 <li>-->
<!--                     <h4 class="">Port Blair</h4>-->
<!--                     <div class="text" style="display: none;">-->
<!--                         <p>-->
<!--                             For Admissions Contact:<br>-->
<!--                            Mr. Veerappan Karthikeyan<br>-->
<!--                             Manager (Overseas Admissions)<br>-->
<!--                             +91-9100907314<br>-->
<!--                             karthikeyanv@mits.ac.in-->
<!--                         </p>-->
<!--                     </div>-->
<!--                 </li>-->
<!--             </ul>-->
<!--         </div>-->
<!--         </div>-->
<!--         <div class="dce-right">-->
<!--             <h2 class="bg-red">MITS</h2>-->
<!--             <div class="boxr admission-btn">-->
<!--                <a href="admissions" class="">Admission Details</a>-->
<!--             </div>-->
<!--         </div>-->
<!--     </div>-->
<!-- </div>-->
<!--</div>-->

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