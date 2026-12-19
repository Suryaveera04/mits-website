@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Gallery</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3" >        
                <ul class="d-flex flex-start" id="library-tabs">   
                    @foreach($galleryststus as $data)    
                    
                    <li>
                        <a href="#tab1{{$data->id}}" data-tab="tab1{{$data->id}}" class="active">{{$data->title}}</a>
                    </li>
                          @endforeach
                         
                </ul>
            </div>
        </div>
    </div>
    @foreach($galleryststus as $data)
    <div class="gallery-section tabs-content active" id="tab1{{$data->id}}">
        <div class="container">
            <div class="heading">Gallery</div>
            <div class="gallery-flex">
    @php
    $gallerydata= App\Helpers\Helper::gallerydata($data->id);
    @endphp
    
    @foreach($gallerydata as $data)
                <div class="gallery-item">
                    <a href="{{ $data->image ? asset('public/uploads/'.$data['image']) : '' }}" data-fancybox="gallery">
                        <img src="{{ $data->image ? asset('public/uploads/'.$data['image']) : '' }}" alt="">
                    </a>
                </div>
               
                @endforeach
            </div>
        </div>
    </div>
                          @endforeach

                         
    <div class="become-insturctor">
        <div class="container flex">
            <div class="cont-left">
                <h3>Like to become an instructor?</h3>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p>
            </div>
            <div class="cont-right">
              <a href="#">GET STRATED NOW</a>
            </div>  
        </div>
    </div>

@endsection 
