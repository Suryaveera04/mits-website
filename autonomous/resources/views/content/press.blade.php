@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Press Release</h1>
    </div>

    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">
                <ul class="d-flex flex-start" id="library-tabs">
                    <li style="display:none">
                        <a href="{{url('career')}}">test</a>
                    </li>
                    <li>
                        <a href="{{url('career')}}">Careers</a>
                    </li>
                    <!-- <li>
                                    <a href="https://mits.ac.in/vcpositionoffered">VC Position </a>
                                </li> -->
                    <!-- <li>
                                <a href="https://mits.ac.in/director-training-placement-positionoffered">Director Training &
                                    Placements Position </a>
                            </li> -->
                    <li>
                        <a href="https://mits.ac.in/leadership-positions">Leadership Positions </a>
                    </li>
                    <li>
                        <a href="https://mits.ac.in/positionsoffered" data-tab="tab-1"> Faculty Positions</a>
                    </li>
                    <!-- <li>
                                                            <a href="{{url('mits-positions-offered')}}"> Positions Offered </a>
                                                        </li> -->
                    <!-- <li>
                                                        <a href="https://mits.ac.in/special-recruitment-drive"> Special Recruitment Drive </a>
                                                    </li> -->
                    <!--<li>-->
                    <!--    <a href="{{url('internationalfaculty')}}"  >International Faculty</a>-->
                    <!--</li>-->
                    <!--<li>-->
                    <!--    <a href="#tab-4" data-tab="tab-4">Visiting Faculty </a>-->
                    <!--</li> -->
                    <!--<li>-->
                    <!--    <a href="#"  >JRF</a>-->
                    <!--</li>-->
                    <li>
                        <a href="{{url('mits-benefits')}} ">Benefits</a>
                    </li>

                    <li>
                        <a href="{{url('press')}}" class="active">Press Release</a>
                    </li>
                    <li>
                        <a href="{{url('career-contact')}}">Contact</a>
                    </li>
                    <!--  <li>-->
                    <!--    <a href="#">HR Consultancy</a>-->
                    <!--</li>-->
                    <!-- <li>-->
                    <!--    <a href="#tab-8" data-tab="tab-8">Contact</a>-->
                    <!--</li>-->
                </ul>
            </div>
        </div>
    </div>



    <div class="career-sec">
        <div class="container">
            <div class="heading">Press Release</span></div>
            <div class="gallery-flex">
                @foreach($press->sortByDesc('created_at') as $data)
                    <div class="gallery-item">
                        <a href="#" data-fancybox="gallery">
                            <img src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}" alt="">
                        </a>
                        <div class="release-detail">
                            <a href="">{{$data->heading}}</a>
                            <p>Date of the Advertisement : {{$data->dateOfAdv}} {{$data->paper}}</p>
                        </div>
                    </div>

                @endforeach
            </div>


        </div>
    </div>

@endsection