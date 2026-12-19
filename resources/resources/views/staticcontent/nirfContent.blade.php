 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>NIRF-2022</h1>
</div>
<style>
    .nirf-content-page{
        padding:40px 0px;
    }
</style>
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
                        <a href="" data-tab="tab-4">Under Graduate</a>
                    </li>
                    <li>
                        <a href="" target="_blank" data-tab="tab-2">Faculty</a>
                    </li>
                    <li>
                        <a href="" data-tab="tab-3">Consultancy</a>
                    </li>
                     <li>
                        <a href="" target="_blank" data-tab="tab-2">Lab</a>
                    </li>
                    <li>
                        <a href=" " data-tab="tab-3">Event</a>
                    </li>
                     <li>
                        <a href="" target="_blank" data-tab="tab-2">Achievements</a>
                    </li>
                    <li>
                        <a href=" " data-tab="tab-3">Publications</a>
                    </li>
                     <li>
                        <a href=" " target="_blank" data-tab="tab-2">Survey</a>
                    </li>
                    <li>
                        <a href=" " data-tab="tab-3"> Mentor & Mentee</a>
                    </li>
                </ul>
                </div>
                <div class="right">
                    <a href="#"><span class="fa-solid fa-arrow-left"></span> <span class="fa-solid fa-arrow-right"></span></a>
                </div>
            </div>         
                
            </div>           
        </div>
        </div>
<div class="nirf-content-page">
    <div class="container">
        <div class="heading">NIRF-2022</div>
        <div class="nirf-sec-content">
            <div class="publication-list">
                <ul>
                    <li><a href="pdf/mits-staff-handbook-service-rules.pdf" targe="_blank">Service Rules</a></li>
                </ul>
            </div>
            <div class="publication-list">
                <ul>
                    <li><a href="pdf/mits-staff-handbook-service-rules.pdf" targe="_blank">Service Rules</a></li>
                </ul>
            </div>
        </div>
        <div class="job-box">
              <p>Short listed applicants will be informed about the interview dates by phone and through E-Mail</p>
              <h4>Interested applicants please submit your updated profile to</h4>
              
              <a href="" class="job-btn">jobs@mits.ac.com</a>
              <h3>For further assistance please contact : + 91 9160020744</h3>
          </div>
    </div>
</div>



@endsection 
