 @extends('layouts.app2')
@section('content')
<div class="mba-page">
    <div class="inner-banner">
         <img src="{{ $data->banner_image ? asset('public/uploads/'.$data->banner_image) : '' }}" alt="">
         <h1>{{$data->banner_title}}</h1>
    </div>
    
    <section class="py-4">
        <div class="container">
            {!! $data->content !!}
       </div>
    </section>

</div>
@endsection