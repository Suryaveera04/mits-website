@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Gallery</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    @foreach($galleryststus as $data)

                        <li>
                            <a href="javascript:void(0);" data-tab="tab1{{$data->id}}" class="">{{$data->title}}</a>

                            <!--<a href="#tab1{{$data->id}}" data-tab="tab1{{$data->id}}" class="active">{{$data->title}}</a>-->
                        </li>
                    @endforeach

                </ul>
            </div>
        </div>
    </div>
    @foreach($galleryststus as $data)

        <div class="gallery-section tabs-content" id="tab1{{$data->id}}">
            <div class="container">
                <div class="heading">{{$data->title}}</div>
                <div class="gallery-flex">




                    @foreach(collect($data->image)->reverse() as $img)

                        <div class="gallery-item">
                            <a href="{{ $img ? asset('public/uploads/' . $img) : '' }}" data-fancybox="gallery{{$data->id}}">
                                <img src="{{ $img ? asset('public/uploads/' . $img) : '' }}" alt="">
                            </a>
                        </div>

                    @endforeach

                </div>
            </div>
        </div>
    @endforeach


    <!-- <div class="become-insturctor">
                <div class="container flex">
                    <div class="cont-left">
                    <h3>Advance your knowledge and transform the lives</h3>

        <div class="text">

        <h8>MITS creates a conducive environment for students who come with sparkling ideas, by broadening perspectives, 
            by facilitate diligent collaboration and transform them into truly thoughtful leaders. 
            Transform into an effective global leaders- revolutionize education, multi-disciplinary 
            research so that to nurture an impacted society and to revitalize the lives.</h8>
        <br><br>
            <h8>To another century of expanding minds and leading the world forward.</h8>

        </div>
                    </div><br>
                    <div class="cont-right">
                      <a href="#">GET STRATED NOW</a>
                    </div>  
                </div>
            </div> -->

@endsection