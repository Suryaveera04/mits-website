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
                    <li style="display:none">
                        <a href="{{url('career')}}">test</a>
                    </li>
                    <li>
                        <a href="{{url('career')}}">Careers</a>
                    </li>

                    <li>
                        <a href="https://mits.ac.in/positionsoffered"> Positions Offered </a>
                    </li>
                    <!-- <li>
                                        <a href="{{url('mits-positions-offered')}}"  > Positions Offered </a>
                                    </li> -->

                    <li>
                        <a href="https://mits.ac.in/special-recruitment-drive" class="active"> Special Recruitment Drive
                        </a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="{{url('internationalfaculty')}}"  >International Faculty</a>-->
                    <!--</li>-->
                    <!--<li>-->
                    <!--    <a href="#tab-4" data-tab="tab-4">Visiting Faculty </a>-->
                    <!--</li> -->
                    <!--<li>-->
                    <!--    <a href="javascript:void(0);" data-tab="tab-3" >JRF</a>-->
                    <!--</li>-->
                    <li>
                        <a href="{{url('mits-benefits')}}">Benefits</a>
                    </li>
                    <!--   <li>-->
                    <!--    <a href="javascript:void(0)"  >Apply</a>-->
                    <!--</li> -->
                    <li>
                        <a href="{{url('press')}}">Press Release</a>
                    </li>
                    <!--  <li>-->
                    <!--    <a href="javascript:void(0)"  >HR Consultancy</a>-->
                    <!--</li>-->
                    <li>
                        <a href="#">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <div class="heading">
        <div class="subheading">
            <p class="main-text">
            <div class="program-list">
                <div class="faculty-table">
                    <div class="container">
                        <div class="page-row panel panel-default">
                            <div class="panel-heading">
                                <div class="heading">Special Recruitment Drive 2025-2026 <span></span></div>
                                <!-- <h3><span style="color:#990000"><strong><span style="background-color:#FFFF8F">Note : Those
                                                            who have worked previously in MITS and left the Institution need not
                                                            apply.</span></strong></span></h3> -->
                                <!-- <h6 style="color:#990000;"><b>Note : Those who worked previously in MITS and left the Institution need not apply.</b></h6><br> -->
                                <!-- <div class="heading mb-3">Note : Those who worked previously in MITS and left the Institution need not apply.</div> -->


                                <img src="https://mits.ac.in/assets/images/special%20recruitment%20drive1.jpg" alt=""
                                    width="1500" height="1200"> <br>
                                <br>
                                <img src="https://mits.ac.in/assets/images/vpadd.jpg" alt="" width="1500" height="1200">
                                <!-- <img src="https://mits.ac.in/assets/images/ca.jpg" alt="" width="1200" height="1200"> <br> -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </p>
    </div>





@endsection