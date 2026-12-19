@extends('layouts.app2')
@section('content')
<div class="mba-page">
    <div class="inner-banner">
         <img src="images/inner-banner.jpg" alt="">
         <h1>The Board</h1>
    </div>
    
    <section class="py-4">
        <div class="container">
            <div class="d-flex justify-content-between">
                <!--<div class="heading">Advisory <span>Board</span></div>-->
                <div class="">
                    <div class="sub-subtabs pb-2 pt-0 mb-0">
                        <ul class="d-flex flex-start blue-btn" id="sub-tabs">
                            @foreach($board as $data)
                            <li><a href="#tab{{$data->id}}" data-tab="tab{{$data->id}}">{{$data->tab}}</a></li>
                           @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="faculty-sec pt-0">
                 @foreach($board as $data)
                <div class="sub-tab-content" id="tab{{$data->id}}">
                     <div class="heading">{{$data->title}}</div>
                    <div class="fac-content-dec pt-0">
                    <ul class="d-flex flex-wrap justify-content-start">
                        
                        @foreach($boardmember as $data1)
                        @if($data->id == $data1->category_id)
                        <li>
                            <!--<div class="place-icon">-->
                            <!--    <img src="{{ $data1->image ? asset('public/uploads/'.$data1->image) : '' }}" alt="">-->
                            <!--</div>-->
                            <div class="fac-dec pt-3">
                                <h3>{{$data1->name}}</h3>
                                <p><b>{{$data1->designation}}</b></p>
                                <p>{{$data1->desp}}</p>
                            </div>
                        </li>
                        @endif
                       @endforeach
                       
                       
                    </ul>
                </div>
                </div>
                 @endforeach
                
            </div>
        </div>
    </section>

</div>
@endsection