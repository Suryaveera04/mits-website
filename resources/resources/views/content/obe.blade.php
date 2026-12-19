@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="{{ $obe->banner_image ? asset('public/uploads/' . $obe->banner_image) : '' }}" alt="">
        <h1>{{$obe->banner_heading}}</h1>
    </div>
    <div class="rearch-section">
        <div class="container">
            <div class="rearch-flex">
                <div class="left">
                    <ul>
                        @foreach($obePdf as $data)
                            @if($data->pdfFile)
                                <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                        target="_blank">{{$data->title}}<i class="fa-solid fa-arrow-right-long"></i></a></li>
                            @else
                                <li><a href="{{$data->link}}" target="_blank">{{$data->title}}<i
                                            class="fa-solid fa-arrow-right-long"></i></a></li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                <div class="right">
                    <div class="research-box">
                        <div class="heading">{{$obe->titleone}}</div>
                        <div class="text">
                            {!! $obe->contentone !!}
                        </div>
                    </div>
                    <!-- <div class="objective">
                                 <div class="subheading">{{$obe->titletwo}}</div>
                                 <div class="text">
                                     {!! $obe->contenttwo !!}
                                </div> -->


                    <!-- <div class="subheading">{{$obe->titlethree}}</div>
                                 <div class="text">
                                     {!! $obe->contentthree !!}
                                 </div> -->
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

@endsection