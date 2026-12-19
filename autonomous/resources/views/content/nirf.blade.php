@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="{{ $nirf->banner_image ? asset('public/uploads/'.$nirf->banner_image) : '' }}" alt="">
    <h1>{{$nirf->banner_heading}}</h1>
</div>
<div class="cse-section">
    <div class="container">
        <div class="heading mb-3">{{$nirf->title}}</div>
        <div class="dce-flex">
            <div class="left">
                <div class="p-0">
                    <ul class="d-flex flex-start mt-3 mb-3" id="sub-tabs">
                        @foreach($nirfYear as $data)
                        <li><a href="#tab1{{$data->id}}" data-tab="tab1{{$data->id}}">NIRF - {{$data->title}}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- <div class="p-0">
                    <ul class="d-flex flex-start mt-3" id="sub-tabs">
                        <li><a href="#tab18{{$data->id}}" data-tab="tab18">NIRF - 2023</a></li>
                        <li><a href="#tab11{{$data->id}}" data-tab="tab11">NIRF - 2022</a></li>
                        <li><a href="#tab12{{$data->id}}" data-tab="tab12">NIRF - 2021</a></li>
                        <li><a href="#tab13{{$data->id}}" data-tab="tab13">NIRF - 2020</a></li>
                        <li><a href="#tab14{{$data->id}}" data-tab="tab14">NIRF - 2019</a></li>
                        <li><a href="#tab15{{$data->id}}" data-tab="tab15">NIRF - 2018</a></li>
                        <li><a href="#tab16{{$data->id}}" data-tab="tab16">NIRF - 2017</a></li>
                    </ul>
                </div>   -->
                @foreach($nirfYear as $data)

                <div class="sub-tab-content py-2" id="tab1{{$data->id}}">
                    <div class="program-list">
                        <ul>


                            @php
                            // Sort the $nirfPdf array by upload timestamp in descending order
                            $sortedNirfPdf = $nirfPdf->sortByDesc('created_at')->values();
                            @endphp

                            @foreach($sortedNirfPdf as $key)
                            @if($data->id == $key->nirfyear)
                            <li><a href="{{ $key->pdfFile ? asset('public/uploads/'.$key->pdfFile) : '' }}"
                                    target="_blank">{{$key->title}}</a></li>
                            @endif
                            @endforeach

                            <!-- @foreach($nirfPdf as $key)
                            @if($data->id == $key->nirfyear)
                            <li><a href="{{ $key->pdfFile ? asset('public/uploads/'.$key->pdfFile) : '' }}"
                                    target="_blank">{{$key->title}}</a></li>
                            @endif
                            @endforeach -->
                        </ul>
                    </div>
                </div>
                @endforeach
                <div class="mt-4"> {!! $nirf->content !!}</div>
            </div>
            <div class="col-lg-3 col-md-12">
                <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                    <h3>{!! $nirf->cont_name !!}</h3>
                    <h4>{!! $nirf->cont_designation !!}</h4>
                    <ul>
                        <li class="d-flex flex-start">
                            <i class="fa-solid fa-envelope"></i>
                            <p>
                                <span>E Mail : </span>
                                {!! $nirf->cont_email !!}
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection