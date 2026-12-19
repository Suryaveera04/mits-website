@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Placement</h1>
    </div>
    <div class="placement pt-2 pb-4">
        <div class="container">
            <div class="ex-center">
                <div class="submenu border-bottom pb-3 mb-4">
                    <ul class="d-flex flex-start" id="library-tabs1">

                        <li>
                            <a href="{{url('placement')}}" class="active">Training & Placement Cell</a>
                        </li>
                        <li>
                            <a href="{{url('procedure')}}" data-tab="tab-3">Procedure</a>
                        </li>
                        <li>
                            <a href="{{url('trainingcalender')}}" data-tab="tab-4">Training Calender</a>
                        </li>
                        <li>
                            <a href="{{url('interview-preparation')}}" data-tab="tab-5">Interview Preparation</a>
                        </li>
                        <li>

                            <a href="#" data-tab="tab-6">Placement Statistics</a>
                            @php
                                $placementData = App\Models\Placementstat::where('status', 1)->orderBy('id', 'desc')->get();
                            @endphp
                            <ul class="dropdown-submenu">
                                @foreach($placementData as $data)
                                    <li><a href="placement/{{$data->id}}">{{$data->heading}}</a></li>
                                @endforeach

                            </ul>
                        </li>
                        <li>
                            <a href="{{url('online-practice-links')}}" data-tab="tab-7">Online Practice Links</a>
                        </li>
                        <li>
                            <a href="{{url('recruiters')}}" data-tab="tab-8">Our Recruiters</a>
                        </li>
                        <li>
                            <a href="{{url('place-contact')}}" data-tab="tab-9">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
            <!--slide start-->
            <div class="owl-carousel owl-theme ncc-slide">

                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/homepage/Placement-2025-2026.jpg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/homepage/Placements-2024.jpg">
                    </div>
                </div>
                <!-- <div class="item">
                                        <div class="slied-details">
                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/place/558de0b9774d297680da422831476b40.JPG">
                                        </div>
                                    </div> -->
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/place/placement%202024.jpg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/place/accenture2022.jpg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/place/Mindtree-2022.JPG">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%"
                            src="https://mits.ac.in/public/uploads/images/369494f68df4651fb86e364757b7e2e6.JPG">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/images/Mindtree-2022.JPG">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/images/hcl-2022.jpg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/images/WEB.JPG">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/images/wipro-2022.jpg">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/images/CTS_2021.JPG">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/images/Accenture-2021.png">
                    </div>
                </div>
                <div class="item">
                    <div class="slied-details">
                        <img width="100%" src="https://mits.ac.in/public/uploads/images/TCS-2021.JPG">
                    </div>
                </div>
            </div>
            <!-- <div class="owl-carousel owl-theme ncc-slide">

                                                @foreach($placement[0]['rightImage'] as $data)
                                                    <div class="item">
                                                        <div class="slied-details">
                                                            <img width="100%" src="{{$data ? asset('public/uploads/' . $data) : '' }}">
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </div> -->
            <!--slide end-->
            <div class="row">
                <div class="">
                    <div class="heading mb-3">{{$placement[0]->title}} </div>
                    <div class="">{!! $placement[0]->leftContent !!}</div>
                </div>

            </div>

            <div class="placement-aminity" style="display: none;">
                <ul class="d-flex justify-content-center">
                    <li>
                        <div class="place-icon">
                            <img src="{{ $placement[0]->box_icon_one ? asset('public/uploads/' . $placement[0]->box_icon_one) : '' }}"
                                alt="">
                        </div>
                        <h3>{{$placement[0]->box_title_one}}</h3>
                        <p>{!! $placement[0]->box_content_one !!}</p>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="{{ $placement[0]->box_icon_two ? asset('public/uploads/' . $placement[0]->box_icon_two) : '' }}"
                                alt="">
                        </div>
                        <h3>{{$placement[0]->box_title_two}}</h3>
                        <p>{!! $placement[0]->box_content_two !!}</p>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="{{ $placement[0]->box_icon_three ? asset('public/uploads/' . $placement[0]->box_icon_three) : '' }}"
                                alt="">
                        </div>
                        <h3>{{$placement[0]->box_title_three}}</h3>
                        <p>{!! $placement[0]->box_content_three !!}</p>
                    </li>
                    <li>
                        <div class="place-icon">
                            <img src="{{ $placement[0]->box_icon_four ? asset('public/uploads/' . $placement[0]->box_icon_four) : '' }}"
                                alt="">
                        </div>
                        <h3>{{$placement[0]->box_title_four}}</h3>
                        <p>{!! $placement[0]->box_content_four !!}</p>
                    </li>
                </ul>
            </div>
        </div>

    </div>

    <div class="campus-placement" style="display: none;">
        <div class="container">
            <div class="heading text-center">
                {{$placement[0]->thirdSectionHeading}}
            </div>
            <ul class="d-flex flex-wrap flex-start">
                @foreach($campous as $data)
                    <li>
                        <img src="{{ $data->logo ? asset('public/uploads/' . $data->logo) : '' }}" alt="">
                    </li>
                @endforeach

            </ul>
        </div>
    </div>
    <div class="testimonials-div" style="display: none">
        <div class="container">
            <div class="heading text-center"> {{$placement[0]->fourthSectionHeading}}</div>
            <section class="testimonials">
                <div class="inner-testimonials">
                    <div class="owl-carousel custome_slide" id="slide-testimonal">
                        @foreach($placementstorie as $data)
                            <div class="test_img">

                                <div class="main-reviewimage">
                                    <img src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}" alt="">
                                </div>
                                <div class="testimonial_detail">
                                    <p>
                                        {!! $data->content !!}
                                    </p>
                                    <div class="starrating">

                                        @for ($i = 0; $i < 5; $i++)

                                            @if($data->starRating > $i)
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor

                                    </div>
                                    <h4>{!! $data->heading !!}</h4>
                                    <h5>{!! $data->author !!}</h5>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </section>
        </div>
    </div>

@endsection