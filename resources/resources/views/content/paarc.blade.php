@extends('layouts.app')
@section('content')
   <!-- HTML Content Add-->
   <div class="inner-banner">
      <img src="{{ $paarcCell->banner_image ? asset('public/uploads/' . $paarcCell->banner_image) : '' }}" alt="">
      <h1>{{$paarcCell->banner_heading}}</h1>
   </div>
   <div class="rearch-section py-4">
      <div class="container">

         <div class="row">
            <div class="sub-subtabs border-bottom pb-2 pt-0 mb-0">
               <ul class="d-flex flex-start blue-btn" id="sub-tabs">
                  @foreach($paarcPdf as $data)
                     <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                           target="_blank">{{$data->title}}</a></li>
                  @endforeach
               </ul>
            </div>
         </div>

         <div class="row cse-section">
            <div class="dce-flex">
               <div class="left">
                  <div class="research-box">
                     <h2 class="bg-red">E-Notice Board</h2>
                     <div class="boxr news-event-slide owl-carousel ">
                        <div class="item">
                           <h3>Times Higher Education Interdisciplinary Science Rankings 2027</h3>
                           <p class="text">
                           <p style="text-align:justify">

                              Madanapalle Institute of Technology and Science (MITS) – Deemed to be University<br>
                              Global Rank Band: 601–800<br>
                              Overall Score: 28.2–35.6<br>
                              MITS is recognised among the world's institutions in the Times Higher Education (THE)
                              Interdisciplinary Science Rankings 2027, highlighting its commitment to interdisciplinary
                              research, academic collaboration and innovation.<br>

                           </p>
                           </p>

                        </div>
                        <div class="item">
                           <h3>Orientation Programme</h3>
                           <p class="text">
                           <p style="text-align:justify">

                              An Orientation Programme on "Outcome-Based Curriculum – Criterion 1 of the New NBA SAR" is
                              scheduled as per the following details:<br>
                              Date: 16th October 2026<br>
                              Time: 4:30 PM<br>
                              Venue: Scale-Up Classroom, LB 102<br>

                           </p>
                           </p>

                        </div>
                        <div class="item">
                           <h3>🌍 Times Higher Education World University Rankings 2027</h3>
                           <p class="text">
                           <p style="text-align:justify">

                              Madanapalle Institute of Technology and Science (MITS) Deemed to be University<br>
                              🏆 World Rank: 1401–1600<br>
                              📊 Overall Score: 27.3–30.4<br><br>

                           </p>
                           </p>

                        </div>
                        <div class="item">
                           <h3>🌿 UI GreenMetric World University Rankings 2026</h3>
                           <p class="text">
                           <p style="text-align:justify">

                              Madanapalle Institute of Technology and Science (MITS) Deemed to be University<br>

                              🏆 World Rank: #704<br>
                              📊 Total Score: 6,425<br><br>

                           </p>
                           </p>

                        </div>
                        <div class="item">
                           <h3>Integrated Management System</h3>
                           <p class="text">
                           <p style="text-align:justify">

                              Integrated Management System (IMS) – ISO 14001:2015 & ISO 50001:2018 Stage – 01 Audit Dates:
                              15th and 16th June 2026.<br>

                           </p>
                           </p>

                        </div>
                     </div>
                     <div class="heading">{{$paarcCell->title}}</div>
                     {!! $paarcCell->content !!}
                  </div>
               </div>
               <div class="right">
                  <h2 class="bg-red">Contact</h2>
                  <div class="boxr">
                     <h3> {!! $paarcCell->cnt_name !!}</h3>
                     <h4> {!! $paarcCell->cnt_designation !!}</h4>
                     <ul>
                        <li class="d-flex flex-start border-bottom">
                           <i class="fa-solid fa-location-dot"></i>
                           <p>
                              <span>Address : </span>
                              {!! $paarcCell->cnt_address !!}
                           </p>
                        </li>
                        <li class="d-flex flex-start">
                           <i class="fa-solid fa-envelope"></i>
                           <p>
                              <span>E Mail : </span>
                              {!! $paarcCell->cnt_email !!}
                           </p>
                        </li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
@endsection