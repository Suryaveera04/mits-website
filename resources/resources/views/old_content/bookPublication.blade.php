@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Book Publications</h1>
</div>
<div class="cse-section">
    <div class="container">
        <div class="program-list">
        <ul>
            @foreach($bookPublcation as $data)
            <li><a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->title}}</a></li>
          @endforeach
    </ul>
        </div>
    </div>
</div>


@endsection 
