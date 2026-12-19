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
                    <li>
                        <a href="{{url('mits-positions-offered')}}"> Positions Offered </a>
                    </li>
                    <li>
                        <a href="{{url('internationalfaculty')}}"  class="active">International Faculty</a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="#tab-4" data-tab="tab-4">Visiting Faculty </a>-->
                    <!--</li> -->
                    <li>
                        <a href="#"  >JRF</a>
                    </li>
                    <li>
                        <a href="{{url('mits-benefits')}}">Benefits</a>
                    </li> 
                       <li>
                        <a href="#"  >Apply</a>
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
    
    <!--tab-->
<div class="career-sec">
    <div class="container">
        <div class="heading">International Faculty Positions</div>
        <div class="text">
           MITS, Madanapalle is looking for dynamic and student friendly Academicians and Professionals of foreign origin who will be interested to 
           spend one (01) semester to two (02) years and participate in teaching and research programs in its various Departments to join the Institute as 
           Visiting Faculty. Depending on experience and merit, positions will be offered under the following categories:
        </div>
        <div class="sub-subtabs">
            <ul class="d-flex flex-start py-4" id="sub-tabs">
            @foreach($internationalFaculty as $data)
                <li>
                    <a href="#tab1{{$data->id}}" data-tab="tab1{{$data->id}}" class="active">{{$data->department}}</a>
                </li>
                @endforeach
               
            </ul>
        </div>
        @foreach($internationalFaculty as $data)
        <div class="career-content sub-tab-content active" id="tab1{{$data->id}}">
            <div class="top-head">Position - {{$data->heading}}</div>
            <ul>
                <li class="border-bottom">
                   <div class="icon"><img src="images/d-icon.png"></div> 
                    <p><span>Departments :</span>{{$data->department}}</p>
                </li>
                 <li class="border-bottom">
                    <div class="icon"><img src="images/q-icon.png"></div> 
                    <p><span>Qualification :</span>{{$data->qualification}}</p>
                </li>
                 <li class="border-bottom">
                    <div class="icon"><img src="images/e-icon.png"></div> 
                    <p><span>Experience :</span>{{$data->experiece}}</p>
                </li>
                <li class="border-bottom">
                    <div class="icon"><img src="images/s-icon.png"></div> 
                    <p><span>Salary :</span>{{$data->salary}}.</p>
                </li>
            </ul>
            <div class="career-btn">
                <a href="" class="pay-btn">Higher pay for deserving applicants.</a>
                 <a href="" class="apply-btn">Apply Now</a>
            </div>
        </div>
        @endforeach

<!-- 
        <div class="career-content sub-tab-content" id="tab2">
            <div class="top-head">Associate Professor</div>
            <ul>
                <li class="border-bottom">
                   <div class="icon"><img src="images/d-icon.png"></div> 
                    <p><span>Departments :</span>Assistant Professor</p>
                </li>
                 <li class="border-bottom">
                    <div class="icon"><img src="images/q-icon.png"></div> 
                    <p><span>Qualification :</span>Ph.D. in appropriate discipline from a reputed university (with 1st div. at M.Tech. / M.E. & B.Tech. / B.E.)</p>
                </li>
                 <li class="border-bottom">
                    <div class="icon"><img src="images/e-icon.png"></div> 
                    <p><span>Experience :</span>10 years post Ph.D. experience in Academics / Research / Industry.</p>
                </li>
                <li class="border-bottom">
                    <div class="icon"><img src="images/s-icon.png"></div> 
                    <p><span>Salary :</span>10 years post Ph.D. experience in Academics / Research / Industry.</p>
                </li>
            </ul>
            <div class="career-btn">
                <a href="" class="pay-btn">Higher pay for deserving applicants.</a>
                 <a href="" class="apply-btn">Apply Now</a>
            </div>
        </div> -->
          <div class="job-box">
              <p>Short listed applicants will be informed about the interview dates by phone and through E-Mail</p>
              <h4>Interested applicants please submit your updated profile to</h4>
              <a href="" class="job-btn">jobs@mits.ac.com</a>
          </div>
    </div>
</div>


@endsection 
