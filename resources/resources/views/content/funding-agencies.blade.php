@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
    <img src="{{ $data->banner_image ? asset('public/uploads/' . $data->banner_image) : '' }}" alt="">
    <h1>{{$data->banner_heading}}</h1>

</div>
<div class="cse-section funding-agencies py-4">
    <div class="container">
        <div class="dce-flex">
            {!! $data->content !!}
            <div class="dce-right">
                <h2 class="bg-red">Courses <a href="">View All Courses</a></h2>
                <div class="boxr">
                    <div class="border-bottom bx">
                        @foreach($data->research_areas as $val)
                            <p class="text">{{$val['name']}}</p>
                        @endforeach

                    </div>
                </div>
                <h2 class="bg-red">Contact Us</h2>
                <div class="boxr">
                    <!-- <h3>{{$data->name}}</h3>
                            <h4>{{$data->designation}}</h4>                       -->
                    <ul>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-location-dot"></i>
                            <p>
                                <span>Address : </span>
                                Madanapalle Institute of Technology &amp; Science Post Box No: 14, Kadiri Road, Angallu
                                Madanapalle-517325, Andhra Pradesh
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
            </div>
        </div>
    </div>
</div>

@endsection