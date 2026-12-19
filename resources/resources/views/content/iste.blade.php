@extends('layouts.app')



@section('content')



    <!-- HTML Content Add-->







    <div class="inner-banner">



        <img src="{{ $iste->banner_image ? asset('public/uploads/' . $iste->banner_image) : '' }}" alt="">



        <h1>{{$iste->banner_heading}}</h1>



    </div>



    <div class="cell-section">



        <div class="container">



            <div class="dce-flex">



                <div class="left">



                    <div class="subheading">{{$iste->title}}</div>







                    <div class="">



                        <div class="ista-image">



                            <img src="{{ $iste->image ? asset('public/uploads/' . $iste->image) : '' }}">



                        </div>







                        {!! $iste->content !!}



                    </div>











                    <div class="subheading py-2"></div>



                    <div class="events-flex">



                        @foreach($events as $data)



                            <div class="event-box">



                                <div class="event-img">



                                    <img src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}" alt="">



                                </div>



                                <div class="detail">



                                    <p>{!! $data->eventDescription !!}</p>



                                    <div class="date"><i class="fa fa-calendar" aria-hidden="true"></i>{{$data->eventDate}}
                                    </div>



                                    <a href="{{ $data->pdf ? asset('public/uploads/' . $data->pdf) : '' }}" data-tab="tab-4"
                                        target="_blank" class="click-link">Click here<i
                                            class="fa-solid fa-arrow-right-long"></i></a>



                                </div>



                            </div>



                        @endforeach







                    </div>



                </div>



                <div class="dce-right">



                    <h2 class="bg-red">Coordinator of ISTE</h2>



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



                                        {!! $data->address !!}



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



                                <li class="d-flex flex-start">

                                    <h3><b>
                                            <font color="#990000"> Committee Members </font>
                                        </b> </h3><br><br>



                                    <!-- <p>
                                                                <font color="#990000"><b>Mr. Vinothkumar. R</font> </b> <br> Assistant
                                                                Professor<br>Civil Department
                                                            </p> -->

                                    <!-- <p>
                                                        <font color="#990000"><b>Mr. Saravanan. D</font> </b><br> Assistant
                                                        Professor<br>EEE Department
                                                    </p> -->

                                    <!-- <p>
                                                                        <font color="#990000"><b>Mr. Kashiraj Vitthal Kalshetti</b></font></b><br> Assistant
                                                                        Professor<br>ECE Department
                                                                    </p> -->

                                    <p>
                                        <font color="#990000"><b>Mr. Pujari Rajesh</b></font><br></b> Assistant
                                        Professor<br>MECH Department
                                    </p>

                                    <p>
                                        <font color="#990000"><b>Mr. K. Sathish</b></font><br></b> Assistant Professor<br>CSE
                                        Department
                                    </p>

                                    <!-- <p>
                                                                            <font color="#990000"><b>Mr. Koppisetti Giridhar</b></font> </b><br> Assistant
                                                                            Professor<br>CST Department
                                                                        </p> -->

                                    <p>
                                        <font color="#990000"><b>Mr. K. Mahammad </b></font><br> Assistant
                                        Professor<br>AI Department
                                    </p>

                                    <p>
                                        <font color="#990000"><b>Mrs. R. Roopa </b></font><br> Assistant
                                        Professor<br>DS Department
                                    </p>

                                    <!-- <p>
                                                <font color="#990000"><b>Mr. Sai Venkata Ramana </b></font><br> Assistant
                                                Professor<br>CS Department
                                            </p> -->



                                </li>







                            </ul>



                        </div>



                    @endforeach









                    <!-- <h2 class="bg-red">Contact Us</h2>



                                     <div class="boxr">



                                        <h3>{{$iste->cnt_name}}</h3>



                                        <h4>{{$iste->cnt_designation}} </h4>







                                        <ul>







                                            <li class="d-flex flex-start">



                                                <i class="fa-solid fa-envelope"></i>



                                                <p>



                                                    <span>E Mail :   </span>



                                                 {{$iste->cnt_email}}



                                                </p>



                                            </li> -->



                    <!-- <h3 class="panel-title" style="text-align:left"><b> Committee Members </b></a> </h3><br>

                    <p>Dr. Swapneel S. Jaiswal <br> Senior Assistant Professor<br>Civil Department</p>

                    <p>Mr. Gumpu Sreenivasulu <br> Assistant Professor<br>EEE Department</p>

                    <p>Mr. Kashiraj Vitthal Kalshetti<br> Assistant Professor<br>ECE Department</p>

                    <p>Dr. Surojit Poddar<br> Assistant Professor<br>MECH Department</p>

                    <p>Dr. R . Sundar<br> Assistant Professor<br>CSE Department</p>

                    <p>Mr. Koppisetti Giridhar <br> Assistant Professor<br>CST Department</p>

                    <p>Mr. V. V. S. Trinadh Naidu Kamparapu <br> Assistant Professor<br>AI & DS Department</p> -->



                    <!-- </ul>



                                    </div> -->











                </div>







            </div>



        </div>



    </div>







@endsection