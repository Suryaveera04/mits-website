@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Admission</h1>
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
                    <a href="progarmmes" data-tab="tab-4">Programmes Offered</a>
                </li>
                <li>
                    <a href="pdf/admission-criteria.pdf" target="_blank" data-tab="tab-2">Admission Criteria</a>
                </li>
                <li>
                    <a href="#tab-3" data-tab="tab-3">International Admission</a>
                </li>
            </ul>
            </div>
            <div class="right">
                <a href="#">Enquiry Now <span class="fa-solid fa-arrow-right"></span></a>
            </div>
        </div>         
            
        </div>           
    </div>
</div>
<div class="cse-section">
    <div class="container">
        <div class="dce-flex">
            <div class="left">
                <div class="heading">Admission Policy & <span>Process</span> </div>
                <div class="text">
                    A candidate should possess the eligibility of 10+2 qualification from the Board of Intermediate, Government of Andhra Pradesh & Telangana, or any other equivalent examination recognized as equivalent thereto, with Mathematics, Physics and Chemistry as his / her optional subjects.
                </div>
                <div class="text">
                    In order to step into a four-year degree course in Engineering, a student except those from the NRI quota must qualify in “Engineering, Agricultural Sciences and Pharmacy Common Entrance Test” (EAPCET), a State-Level Entrance Test conducted by the Govt. of Andhra Pradesh. Students who qualify in EAPCET entrance test will be admitted, strictly on merit basis.
                </div>
                <div class="text">
                    The Convener of EAPCET admits students based on the merit secured in Intermediate or an equivalent examination and the rank secured in EAPCET.
                </div>
                <div class="text">
                    The Convener of ECET admits 10% of the candidates from the stream of Diploma holders, who pass in a diploma from Andhra Pradesh State Government or an equivalent examination.
                </div>
                <div class="text">
                    Fee Particulars are subject to change from time to time as per the directions in the Government Order.
                </div>
                
                
            </div>                   
            <div class="dce-right">                        
                <h2 class="bg-red">Contact Us for Admission</h2>
                <div class="boxr">
                    <ul>
                        <li class="d-flex flex-start">
                            <i class="fa-solid fa-envelope"></i>
                            <p>
                                <span>E Mail :   </span>
                                admissions@mits.ac.in
                            </p>
                        </li>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-mobile"></i>
                            <p>
                                <span>Mobile :  </span>
                                +91-9052077747 / 8008570076 / 678 / 685
                            </p>
                        </li>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-phone"></i>
                            <p>
                                <span>Phone :  </span>
                                +91-8571-280255; 280706, Extn : 102
                            </p>
                        </li>
                        
                    </ul>
                </div>
                <div class="boxr">
                    <h2 class="bg-red">Admission-B Category </h2>
                    <ul class="pdf-dowload">
                        <li>
                            <a href="#" class="d-flex justify-content-between"> <span>Download Application Form</span>  <i class="fa-solid fa-download"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="fees-structure">
    <div class="container">
        <div class="heading text-center">Fee Structure for B.Tech Programmes 
        <span class="span-block">Academic Year 2022-23 (per annum)</span> </div>
        <table class="table">
            <thead class="thead-dark">
                <tr>                    
                    <th scope="col">Programmes</th>
                    <th scope="col">Convernor Quota (Category A)</th>
                    <th scope="col">Management Quota (Category B)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>B.Tech - Computer Science &amp; Engineering</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,90,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Computer Science &amp; Engineering (Artificial Intelligence)</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,90,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Computer Science & Engineering (Data Science)</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,79,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Computer Science & Engineering (Cyber Security)</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,79,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Computer Science & Technology</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,69,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Electronics & Communication Engineering</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,49,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Electrical & Electronics Engineering</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,00,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Mechanical Engineering</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,00,000/-</td>                    
                </tr>
                <tr>
                    <td>B.Tech - Civil Engineering</td>
                    <td>Rs.69,800/-</td>
                    <td>Rs.1,00,000/-</td>                    
                </tr>
                
            </tbody>
        </table>
    </div>
</div>
</div>

<!--International Admission-->

<div class="cse-section tabs-content" id="tab-3">
    <div class="container">
        <div class="dce-flex">
            <div class="left">
                <div class="dcs-accordian">
                <ul class="accordian">
                    <li>
                        <h4 class="">MITS International Admissions </h4>
                        <div class="text" >Madanapalle Institute of Technology & Science is established in 1998 in the picturesque and Pleasant environs of Madanapalle and is ideally located on a sprawling 30 acre campus on Madanapalle - Anantapur Highway (NH-205) near Angallu, about 10km away from Madanapalle.</div>
                    </li>
                    <li>
                        <h4 class="">Gulf Nations</h4>
                        <div class="text" style="display: none;">
                            <p>For Admissions Contact:<br>
                                Mr. K. MD. Riyaz Ali<br>
                                Asst. Administrative Officer (Admissions)<br>
                                +91-8008570678<br>
                            riyazalikmd@mits.ac.in</p>
                        </div>
                    </li>
                    <li>
                        <h4 class="">Nepal </h4>
                        <div class="text" style="display: none;">
                            <p>
                                For Admissions Contact:<br>
                                Mr. Surya Bahadur<br>
                                Administrative Officer (Admissions)<br>
                                +91-9100907315<br>
                                suryabahadur@mits.ac.in
                            </p>
                        </div>
                    </li>
                    <li>
                        <h4 class="">Bhutan</h4>
                        <div class="text" style="display: none;">
                            <p>
                                For Admissions Contact:<br>
                                Mr. G. Sreenivasulu<br>
                                Asst.Administrative Officer (Admissions)<br>
                                +91-8008570076<br>
                                sreenivasulug@mits.ac.in
                            </p>
                        </div>
                    </li>
                    <li>
                        <h4 class="">Bangladesh</h4>
                        <div class="text" style="display: none;">
                            <p>
                                For Admissions Contact:<br>
                                Administrative Officer (Admissions)<br>
                                +91-8008570069<br>
                                admissions@mits.ac.in
                            </p>
                        </div>
                    </li>
                    <li>
                        <h4 class="">Srilanka</h4>
                        <div class="text" style="display: none;">
                            <p>
                                For Admissions Contact:<br>
                                Mr. J.T.Drupad<br>
                                Asst.Administrative Officer (Admissions)<br>
                                +91-8008570685<br>
                                drupadjt@mits.ac.in
                            </p>
                        </div>
                    </li>
                    <li>
                        <h4 class="">Port Blair</h4>
                        <div class="text" style="display: none;">
                            <p>
                                For Admissions Contact:<br>
                                Mr. Veerappan Karthikeyan<br>
                                Manager (Overseas Admissions)<br>
                                +91-9100907314<br>
                                karthikeyanv@mits.ac.in
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
            </div>
            <div class="dce-right">
                <h2 class="bg-red">MITS</h2>
                <div class="boxr admission-btn">
                    <a href="admissions" class="">Admission Details</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
