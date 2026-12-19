@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">

    <img src="{{ $coeContent->banner_image ? asset('public/uploads/' . $coeContent->banner_image) : '' }}" alt="">
    <h1>{{$coeContent->banner_heading}}</h1>
</div>
<div class="cse-section">
    <div class="container">
        <div class="heading">{{$coeContent->title}}</div>
        <div class="main-text">
            <p>{!! $coeContent->content !!}</p>
        </div>
        <div class="program-list">
            <ul>
                @foreach($coePdf as $data)
                    <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                            target="_blank">{{$data->heading}}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="program-list">
            <div class="heading mt-3 mb-3">Plagiarism</div>
            <ul>
                <li><a href="https://madanpalle.turnitin.com/home/sign-in?redirect_to=https:%2F%2Fmadanpalle.turnitin.com%2F"
                        target="_blank">Turnitin
                        Login</a></li>
                <!-- <li><a href="https://secure.urkund.com/account/auth/login">Urkund Login</a></li> -->
                <li><a href="https://mits.ac.in/anti-plagiarism1">Anti-Plagiarism</a></li>
                <li><a href="https://mits.ac.in/assets/pdf/research/3.4.1_Urkund%20sample%20Report%20-%2016691A03E8_vijay%20kumar.docx%20(D60332143).pdf"
                        target="_blank">Sample
                        Report</a></li>
                <li><a href="https://mits.ac.in/assets/pdf/anti/Request%20letter%20for%20plagiarism%20verification%20certificate.pdf"
                        target="_blank">Requisition
                        Form</a></li>
            </ul>
        </div>
    </div>
</div>

@endsection