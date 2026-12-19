 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
         
    <img src="{{ $data->banner_image ? asset('public/uploads/'.$data->banner_image) : '' }}" alt="">
    <h1>{{$data->banner_heading}}</h1>
    </div>
    <div class="cse-section py-4 pb-5">
        <div class="container">
            <div class="dce-flex">
                <div class="left">
                   <div class="heading mb-3">{{$data->title}}</div>
                   <div class="subheading mb-3">Downloads</div>
                   <div class="publication-list">
                       <ul>
                           <li><a href="{{asset('public/uploads/'.$data->pdfone)}}" target="_blank">{{$data->titleone}}</a></li>
                          <li><a href="{{asset('public/uploads/'.$data->pdftwo)}}" target="_blank">{{$data->titletwo}}</a></li>
                       </ul>
                   </div>
                     {!! $data->content !!}
</div>
                <!--Ends Here-->

                <div class="dce-right">                        
                    
                <!---Mr. S.Moulali start----->
                 <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                                         
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                   {!! $data->address !!}
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone :  </span>
                                    {{$data->phone}}
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail :   </span>
                                 {{$data->email}}
                                </p>
                            </li>
                        </ul>
                    </div>
                <!---Mr. S.Moulali end----->
                    
                </div>
            </div>
        </div>
    </div>

    

@endsection 
