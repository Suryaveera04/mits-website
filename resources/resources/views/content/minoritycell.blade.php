@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="{{ $minoritycell->bannerImage ? asset('public/uploads/'.$minoritycell->bannerImage) : '' }}" alt="">
    <h1>{{$minoritycell->titleBanner}}</h1>
</div>
<div class="cell-section cse-section">
    <div class="container">
        <div class="heading">{{$minoritycell->title}}</span></div>
        <div class="dce-flex">
            <div class="left">
            {!! $minoritycell->content !!}
            </div>                   
            <div class="dce-right">                        
                <h2 class="bg-red">{{$minoritycell->cnt_heading}}</h2>
                <div class="boxr">
                    <h3>{{$minoritycell->cnt_name}}</h3>
                    <h4>{{$minoritycell->cnt_designation}}</h4>  
                    <h4>{{$minoritycell->cnt_institute}}</h4>
                    <ul>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-location-dot"></i>
                            <p>
                                <span>Address : </span>
                                {!! $minoritycell->cnt_address !!}
                            </p>
                        </li>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-phone"></i>
                            <p>
                                <span>Phone :  </span>
                                {{$minoritycell->cnt_phone}}
                            </p>
                        </li>
                        <li class="d-flex flex-start">
                            <i class="fa-solid fa-envelope"></i>
                            <p>
                                <span>E Mail :   </span>
                                {{$minoritycell->cnt_email}}
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection 
