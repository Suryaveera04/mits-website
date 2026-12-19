@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Facilities</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3" id="library-tabs">
                <ul class="d-flex flex-start">
                    <li><a href="#tab-1" data-tab="tab-1">About us</a></li>

                    <li><a href="#tab-2" data-tab="tab-2">Sports</a></li>

                    <li><a href="#tab-3" data-tab="tab-3">Transport</a></li>

                    <li><a href="#tab-4" data-tab="tab-4">Dispensary</a></li>

                    <li><a href="https://www.mits.ac.in//public/uploads/facilites/Barrier%20Free%20Built%20certificate%20with%20photographs.pdf"
                            target="_blank" data-tab="tab-1">Facilities for Differently
                            abled</a></li>


                    <li><a href="#tab-5" data-tab="tab-5">Canteen</a></li>

                    <li><a href="#tab-6" data-tab="tab-6">Wi-Fi</a></li>

                    <li><a href="#tab-7" data-tab="tab-7">Digital Library</a></li>

                    <li><a href="https://mits.ac.in/lib" target="_blank" data-tab="tab-1">Library</a></li>

                    <li><a href="#tab-8" data-tab="tab-8">Yoga Center</a></li>

                    <li><a href="#tab-9" data-tab="tab-9">Soft Skills</a></li>


                    <li><a href="#tab-10" data-tab="tab-10">Language &amp; Communications Skill Lab</a></li>
                    <li><a href="https://mits.ac.in/aicteidealab" data-tab="tab-1">AICTE IDEA Lab</a></li>
                    <li><a href="https://mits.ac.in/gallery" target="_blank" data-tab="tab-1">Gallery</a></li>
                    <!-- @foreach($tab as $data)
                                                    <li>
                                                        <a href="#tab-{{$data->id}}" data-tab="tab-{{$data->id}}" >{{$data->name}}</a>
                                                    </li>

                                                      @endforeach      -->
                </ul>
            </div>
        </div>
    </div>
    <style>
        .facilites-main-sec .facilites-banner-img {
            width: 100%;
            margin-bottom: 20px;
        }

        .facilites-main-sec .publication-list>ul {
            margin-top: 0;
        }

        .facilites-main-sec .facilites-banner-img img {
            width: 100%;
        }

        .facilites-main-sec .text {
            text-align: justify;
        }

        .facilites-main-sec {
            padding-bottom: 40px;
        }
    </style>
    <!--tab start-->
    @foreach($tab as $data)

        <div class="facilites-main-sec cse-section  tabs-content" id="tab-{{$data->id}}">
            @if($data->title)
                <div class="container">
                    <div class="research-box">
                        <div class="heading mb-3">{{$data->title}}</div>
                        {!! $data->content !!}
                        <div class="publication-list">
                            <ul>
                                @foreach($tabpdf as $pdfdata)
                                    @if($data->id == $pdfdata->category_id)


                                        <li>
                                            <a href="{{  asset('public/uploads/' . $pdfdata->pdf)}}"
                                                target="_blank">{{$pdfdata->pdf_title}}</a>
                                        </li>

                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>


                </div>

            @else

                <div class="container">

                    <div class="rearch-flex mt-4">
                        <div class="left">
                            <ul class="courses-tab">
                                @foreach($subTab as $data1)
                                    @if($data->id == $data1->tab)
                                        <li><a href="#aboutsport{{$data1->id}}" data-tab="aboutsport{{$data1->id}}">{{$data1->subtab}}<i
                                                    class="fa-solid fa-arrow-right-long"></i></a></li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                        @foreach($subTab as $data2)

                            <div class="right course-tabs-content" id="aboutsport{{$data2->id}}">
                                <div class="heading mb-3">{{$data2->title}} </div>

                                {!! $data2->content !!}
                                <div class="publication-list">
                                    <ul>
                                        @foreach($pdf as $pdfdata)

                                            @if($data2->id == $pdfdata->category_id)


                                                <li>
                                                    <a href="{{  asset('public/uploads/' . $pdfdata->pdf)}}"
                                                        target="_blank">{{$pdfdata->pdf_title}}</a>
                                                </li>

                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach


                    </div>


                </div>

            @endif
        </div>

    @endforeach


@endsection