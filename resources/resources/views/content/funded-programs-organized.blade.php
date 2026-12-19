 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Funded Programmes organized</h1>
</div>
<section class="cse-section py-4">
    <div class="container">
     {!! $data->content !!}
    </div>
</section>

@endsection 
