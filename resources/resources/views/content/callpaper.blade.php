 @extends('layouts.app2')
@section('content')
<div class="mba-page">
    <div class="inner-banner">
         <img src="images/inner-banner.jpg" alt="">
         <h1>Call For Papers</h1>
    </div>
    <section class="py-4">
        <div class="container">
            <div class="d-flex justify-content-between">
                <!--<div class="heading">Guidelines For Authors</div>-->
                <div class="">
                    <div class="sub-subtabs pb-2 pt-0 mb-0">
                        <ul class="d-flex flex-start blue-btn" id="sub-tabs">
                            @foreach($data as $data1)
                            <li><a href="#tab{{$data1->id}}" data-tab="tab{{$data1->id}}" >{{$data1->tab}}</a></li>
                           @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @foreach($data as $data1)
            <div class="subscription-sec sub-tab-content" id="tab{{$data1->id}}">
                <div class="subheading mb-3">{{$data1->title}}</div>
               {!! $data1->content !!}
                
            </div>
           @endforeach
           
        </div>
    </section>
    

</div>
@endsection