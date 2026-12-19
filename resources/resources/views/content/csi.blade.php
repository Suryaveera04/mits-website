@extends('layouts.app')



@section('content')



    <!-- HTML Content Add-->







    <div class="inner-banner">



        <img src="{{ $csi->bannerImage ? asset('public/uploads/' . $csi->bannerImage) : '' }}" alt="">



        <h1>{{$csi->titleBanner}}</h1>



    </div>



    <div class="cell-section cse-section cells-section">



        <div class="container">



            <div class="dce-flex">



                <div class="left">



                    <div class="subheading">{{$csi->title}}</div>



                    {!! $csi->content !!}



                    <div class="heading py-3 ">Events Organized</div>



                    {!! $csi->evt !!}



                </div>



                <div class="dce-right">



                    <!--<h2 class="bg-red">Committee Memebers</h2>-->



                    @foreach($member as $data)







                        <div class="boxr">



                            <h3>{{$data->heading}}</h3>



                            <h4>{{$data->designation}}</h4>



                            <h4>{{$data->department}}</h4>



                            <ul>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-location-dot"></i>



                                    <p>



                                        <span>Address : </span>



                                        {!1 $data->address !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-phone"></i>



                                    <p>



                                        <span>Phone : </span>



                                        {{$data->phone}}



                                    </p>



                                </li>



                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail : </span>



                                        {{$data->email}}



                                    </p>



                                </li>



                            </ul>



                        </div>



                    @endforeach







                    <h2 class="bg-red">{{$csi->cnt_heading}}</h2>



                    <div class="boxr">



                        <h3>{{$csi->cnt_name}}</h3>



                        <h4>{{$csi->cnt_designation}} </h4>



                        <li class="d-flex flex-start border-bottom">



                            <i class="fa-solid fa-location-dot"></i>



                            <p>



                                <span>Address : </span>



                            <p>Madanapalle Institute of Technology & Science</b><br>
                                                            Deemed to be University <br>Madanapalle-Kadiri Road <br> 
                                                            kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>



                            </p>



                        </li>

                        <ul>

                            <li class="d-flex flex-start border-bottom">



                                <i class="fa-solid fa-phone"></i>



                                <p>



                                    <span>Phone : </span>
                                <p>+91-8571-280255; 280706 </p>







                                </p>



                            </li>



                            <ul>







                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail : </span>



                                        {{$csi->cnt_email}}



                                    </p>



                                </li>



                            </ul>



                    </div>











                </div>







            </div>



        </div>



    </div>







@endsection