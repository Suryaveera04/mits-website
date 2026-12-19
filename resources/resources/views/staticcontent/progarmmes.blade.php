 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Programmes Offered</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs">               
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-1" class="active">Under Graduate Programmes</a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" data-tab="tab-2">Post Graduate Programmes</a>
                    </li>    
                </ul>
            </div>
        </div>
    </div>
    <div class="library-section tabs-content active" id="tab-1">
        <div class="container">
            <div class="contents">
                <div class="library-flex">
                    <div class="left">
                        <div class="heading">International Admission Policy & Process</div>
                    </div>
                    <div class="right">
                        <a href="" class="degital-btn">Admission Details</a>
                    </div>
                </div>
                <div class="subheading">Engineering</div>
                <ul>
                    <li>B.Tech - Civil Engineering</li>
                    <li>B.Tech - Computer Science & Engineering</li>
                    <li>B.Tech - Computer Science & Engineering (Artificial Intelligence)</li>
                    <li>B.Tech - Computer Science & Engineering (Cyber Security)</li>
                    <li>B.Tech - Computer Science & Engineering (Data Science)</li>
                    <li>B.Tech - Computer Science & Technology</li>
                    <li>B.Tech - Electronics & Communication Engineering</li>
                    <li>B.Tech - Electrical & Electronics Engineering</li>
                    <li>B.Tech - Mechanical Engineering</li>
                </ul>                             
            </div>
        </div>
    </div>
    <div class="library-section tabs-content" id="tab-2">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">Under Graduate <span>Programmes</span></div>
                </div>
                <div class="right">
                    <a href="" class="degital-btn">Admission Details</a>
                </div>
            </div>
            <div class="contents">
                <div class="subheading">Management Studies</div>
                <ul>
                    <li>Masters in Business Administration </li>
                </ul> 
                <div class="subheading">Computer Applications</div>    
                <ul>
                    <li>Master of Computer Applications</li>
                </ul>                        
            </div>
        </div>
    </div>
    <div class="become-insturctor">
        <div class="container flex">
            <div class="cont-left">
                <h3>Like to become an instructor?</h3>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p>
            </div>
            <div class="cont-right">
              <a href="#">GET STRATED NOW</a>
            </div>  
        </div>
    </div>
    

@endsection 
