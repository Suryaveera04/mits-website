 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="{{ $sdc->banner_image ? asset('public/uploads/'.$sdc->banner_image) : '' }}" alt="">
    <h1>{{$sdc->banner_heading}}</h1>
</div>

<div class="cell-section cse-section py-4">
    <div class="container">
        <div class="heading">{{$sdc->heading}}</div>
        <div class="dce-flex">
            <div class="left">
                <div class="flex vismis text-center mb-4">
                    <div class="vision">
                        <div class="icon">
                            <img src="{{ $sdc->card_image_one ? asset('public/uploads/'.$sdc->card_image_one) : '' }}" alt="">
                        </div>
                        <h2>{{$sdc->card_heading_one}}</h2>
                        <p>{!! $sdc->card_content_one !!} </p>
                    </div>
                    <div class="mission">
                        <div class="icon">
                             <img src="{{ $sdc->card_image_two ? asset('public/uploads/'.$sdc->card_image_two) : '' }}" alt="">
                        </div>
                        <h2>{{$sdc->card_heading_two}}</h2>
                        <p>{!! $sdc->card_content_two !!} </p>
                    </div>
                </div>
               {!! $sdc->content !!} 
                <!-- <a href="#" class="a-button">Click Here -- ></a> -->
            </div>
            <div class="dce-right">
                <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                    <h3>{{$sdc->cont_name}}</h3>
                    <h4>{{$sdc->cont_designation}}</h4>   
                    <li class="d-flex flex-start border-bottom">

<i class="fa-solid fa-location-dot"></i>

<p>

    <span>Address : </span>

  <p>Madanapalle Institute of Technology &amp; Science<br />
Post Box No: 14, Kadiri Road,<br />
Angallu Madanapalle-517325,<br />
Andhra Pradesh, India</p>

</p>

</li>                    
<ul>
<li class="d-flex flex-start border-bottom">

<i class="fa-solid fa-phone"></i>

<p>

<span>Phone : </span><p>+91-8571-280255; 280706; 9100973277  </p>



</p>

</li>                   
                    <ul>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-envelope"></i>
                            <p>
                                <span>E Mail :   </span>
                              {{$sdc->cont_email}}
                            </p>
                        </li>
                    </ul>
                </div>
                 <h2 class="bg-red">Events</h2>
                {!! $sdc->evt !!} 
            </div>
        </div>
    </div>
</div>
@endsection 
