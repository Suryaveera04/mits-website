 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Faclities</h1>
</div>

<!--sub tab-->
<div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs">               
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-1" class="active">About Us</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-2"> Sports </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-3" >Transport</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-4">Dispensary </a>
                    </li> 
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-5">Canteen</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-6">Wi-Fi</a>
                    </li> 
                       <li>
                        <a href="javascript:void(0);" data-tab="tab-7">Digital Library</a>
                    </li> 
                       <li>
                        <a href="javascript:void(0);" data-tab="tab-8">Yoga Center</a>
                    </li> 
                      <li>
                        <a href="javascript:void(0);" data-tab="tab-9">Soft Skills</a>
                    </li>
                     <li>
                        <a href="javascript:void(0);" data-tab="tab-10">Language & Communication Skills Lab</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
<!--sub tab end-->
<
<div class="cse-section">
    <div class="container">
        <div class="gallery-section tabs-content active" id="tab-1">
            <div class="rearch-flex">
                <div class="left">
                    <ul class="pg-courses-tab">
                        <li><a href="#ug-tab1" data-tab="ug-tab1" class="active">About Us <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#cs-tab1" data-tab="cs-tab1">Sports <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        
                    </ul>
                </div>
                <div class="right pg-course-tabs-content active" id="ug-tab1">    
                      <div class="research-box"> 
                        <div class="heading">About Facilities</div>
                        <p><img src="images/facilities.jpg"></p>
                            <p>With best faculty and facilities, excellent ambience that stimulates learning and located in close proximity to happening IT destinations, the Madanapalle Institute of Technology & Science not only imparts the best education but also ensures all-round development of a student’s personality along with excellent employability skills that will land them good positions in the industry. It may not be an exaggeration to state that the higher education scenario of Madanapalle town has witnessed a sea change with the advent of the Madanapalle Institute & Technology Science (MITS). The campus has aesthetically-designed buildings that are well-networked by WI-FI technology. The computer and Internet facilities, modern workshops and labs, seminar halls and well equipped libraries and sports facilities are all meant to provide the desired inputs for the overall growth and development of the students.</p>
                      
                    </div>          
                </div>
        </div>
        </div>
    </div>
</div>    


@endsection 
