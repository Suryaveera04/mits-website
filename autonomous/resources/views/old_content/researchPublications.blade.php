@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Research Publication</h1>
</div>
<div class="cse-section reserach-section">
    <div class="container">
        <div class="heading">MITS Affiliated Publications</div>
        <h3>Year Wise</h3>
       @foreach($researchpublication as $data)
            <h4>{{$data->year}}</h4>
            <a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" class="red-bg-btn" target="_blank">Web of Science</a>
            <a href="{{ $data->s_pdfFile ? asset('public/uploads/'.$data->s_pdfFile) : '' }}" class="blue-bg-btn" target="_blank">Scopus</a>
            
           @endforeach
    </div>
</div>


@endsection 
