 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
    <img src="{{ $homeData->banner_image ? asset('public/uploads/'.$homeData->banner_image) : '' }}" alt="">
    <h1>{{$homeData->banner_heading}}</h1>
</div>
        <div class="jntua-potal">
            <div class="dcm">
                <div class="container">
                <div class="submenu border-bottom pb-3">        
                    <ul class="d-flex flex-start" id="library-tabs">                  
                        <li>
                            <a href="#tab-1" data-tab="tab-1" class="active">About</a>
                        </li> 
                        
                        @foreach($menu as $data)
                        <li>
                            <a href="#tabs{{$data->id}}" data-tab="tabs{{$data->id}}" class="">{{$data->name}}</a>
                        </li>
                       @endforeach
                   
                        </li>
                        <li>
                            <a href="#tab-8" data-tab="tab-8" class="">Contact Us</a>
                        </li>
                         
                    </ul>
                </div>
                
            </div>
            </div>
            <div class="cse-section tabs-content active" id="tab-1">
                <div class="container">
                    <div class="jntu-content">
                    <div class="heading">
                        {{$homeData->title}}
                    </div>
                    <div class="text">
                        {!! $homeData->content  !!}
                    </div>
                   
                </div>
                </div>
            </div>
            
              @foreach($menu as $data)
            <div class="cse-section tabs-content " id="tabs{{$data->id}}">
                <div class="container">
                    <div class="jntu-content">
                    <div class="heading">{{$data->name}}</div>
                    <div class="publication-list">
                        <ul>
                             @foreach($pdf as $key)
                             @if($data->id == $key->menu)
                    <li>
                        <a href="" target="_blank">{{$key->title}} </a>
                    </li>
                    @endif
                     @endforeach
                   
                </ul>
                    </div>
                </div>
                </div>
            </div>
           @endforeach
          
          
           
           
            <div class="cse-section tabs-content " id="tab-8">
                <div class="container">
                    <div class="jntu-content">
                        <div class="heading"> Contact </div>
                        <div class="research-box">
                            <div class="research-contact">
                                <div class="details">
                                    <ul>
                                        <li class="d-flex flex-start ">
                                            <i class="fa-solid fa-location-dot"></i>
                                            <p><span>Address :</span>{!! $homeData->cnt_address !!}</p>
                                        </li>
                                        <li class="d-flex flex-start ">
                                            <i class="fa-solid fa-phone"></i>
                                            <p><span>Phone :</span>{{$homeData->cnt_phone}}</p>
                                        </li>
                                        <li class="d-flex flex-start">
                                            <i class="fa-solid fa-envelope"></i>
                                            <p><span>E Mail :</span>{{$homeData->cnt_email}}</p>
                                        </li>
                                    </ul>  
                                </div>
                            </div>
                            <!--<div class="research-contact">-->
                            <!--    <div class="details">-->
                            <!--        <p><span>Mrs. A. Komala</span> Research Officer</p>  -->
                            <!--        <ul>-->
                            <!--            <li class="d-flex flex-start border-bottom">-->
                            <!--                <i class="fa-solid fa-location-dot"></i>-->
                            <!--                <p><span>Addres :</span>Madanapalle Institute of Technology &amp; Science-->
                            <!--            Post Box No: 14, Kadiri Road, Angallu Madanapalle-517325, Andhra Pradesh</p>-->
                            <!--            </li>-->
                            <!--            <li class="d-flex flex-start border-bottom">-->
                            <!--                <i class="fa-solid fa-phone"></i>-->
                            <!--                <p><span>Phone :</span>+91-8571-280255; 280706</p>-->
                            <!--            </li>-->
                            <!--            <li class="d-flex flex-start">-->
                            <!--                <i class="fa-solid fa-envelope"></i>-->
                            <!--                <p><span>E Mail :</span>adresearch@mits.ac.in</p>-->
                            <!--            </li>-->
                            <!--        </ul>  -->
                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                    </div>
                </div>
            </div>
            
             
            
        
        </div>    

@endsection 
 
