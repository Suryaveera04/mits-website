 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
    <img src="{{ $ncchome->banner_image ? asset('public/uploads/'.$ncchome->banner_image) : '' }}" alt="">
    <h1>{{$ncchome->banner_heading}}</h1>
</div>
        <div class="ex-center ncc-tab pt-4">
                    <div class="container">
                        <div class="border-bottom pb-3">        
                            <ul class="d-flex flex-start blue-btn" id="sub-tabs">     
                            @foreach($ncctab as $data)
                            @if($data->link != null)
                                <li>
                                    <a href="{{$data->link}}">{{$data->title}}</a>
                                </li>
                                 
                                  @else 
                                   <li>
                                   <a href="#tab{{$data->id}}" data-tab="tab{{$data->id}}">{{$data->title}}</a>
                                </li>
                               
                                @endif
                                @endforeach
                                <li>
                                   <a href="#tab-15" data-tab="tab-15">Contact</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
         @foreach($ncctab as $data)
        
        <div class="cell-section sub-tab-content pt-0" id="tab{{$data->id}}">
            <div class="container">
                <!--slide start-->
                        <div class="owl-carousel owl-theme ncc-slide">
                            
                             @if($data->image)
                       @foreach($data->image as $img)
                            <div class="item">
                                <div class="slied-details">
                                    <img width="100%" src="{{ $img ? asset('public/uploads/'.$img) : '' }}">
                                </div>
                            </div> 
                             @endforeach
                    @endif
                            </div>
                         <!--slide end-->
           {!! $data->content !!}
            </div>
        </div>
        <div class="cell-section sub-tab-content pt-0" id="tab-15">
            <div class="container">
                <div class="">
                    <div class="heading mb-3">Contact</div>
                    <div class="swc-contact">
                            <h5>{{$ncchome->cont_name}}</h5>
                            <p>{{$ncchome->cont_designation}}</p>
                            <h5>Email:</h5>
                            <p> {{$ncchome->cont_email}}</p>
                        </div>
                </div>    
            </div>
        </div>
  @endforeach
<!---tab --->
      
@endsection 
