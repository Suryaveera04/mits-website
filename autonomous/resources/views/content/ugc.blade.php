 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>UGC Journals List</h1>
</div>
<div class="cse-section py-4">
    <div class="container">
        <div class="heading mb-3">UGC Journals <span>List</span></div>
        <div class="publication-list">
            <ul>
                @foreach($ugc as $data)
                <li><a href="{{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">{{$data->heading}}</a></li>
               @endforeach
            </ul>
        </div>
    </div>
</div>

@endsection 
