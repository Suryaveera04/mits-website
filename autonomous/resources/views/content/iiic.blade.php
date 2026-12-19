@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="{{ $iiic->banner_image ? asset('public/uploads/' . $iiic->banner_image) : '' }}" alt="">
        <h1>{{$iiic->banner_heading}}</h1>
    </div>

    <div class="cell-section">
        <div class="container">
            <div class="heading">{{$iiic->title}}</div>
            <div class="dce-flex">
                <div class="left">

                    {!! $iiic->content !!}

                </div>
                <div class="dce-right">
                    <h2 class="bg-red">Contact</h2>
                    <div class="boxr">
                        <h3>{{$iiic->cont_name}}</h3>
                        <h4>{{$iiic->cont_designation}}</h4>

                        <h3>Mr. G. Kumar</h3>
                        <h4>IRO - Industry Relations</h4>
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

                                    {{$iiic->cont_phone}}

                                </p>

                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    {{$iiic->cont_email}}
                                </p>
                            </li>

                        </ul>

                    </div>


                </div>
            </div>
        </div>
    </div>
@endsection