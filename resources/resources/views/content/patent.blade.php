 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>{{$data->banner_heading}}</h1>
    </div>
    <div class="cse-section py-4 pb-5">
        <div class="container">
            <div class="heading mb-3">{{$data->title}}</div>
            {!! $data->content !!}
           
        </div>
    </div>
@endsection 
