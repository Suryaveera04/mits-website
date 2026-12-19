@extends('layouts.app1')

@section('content')

    <!-- HTML Content Add-->

    <div class="inner-banner">

        <img src="{{ $about->banner_image ? asset('public/uploads/' . $about->banner_image) : '' }}" alt="">

        <h1>{{$about->banner_heading}}</h1>

    </div>





    <div class="i-rel international-main inter-main-sec">

        <div class="container">

            <div class="submenu border-bottom pb-3">

                <ul class="d-flex flex-start" id="library-tabs">

                    <li>

                        <a href="javascript:void(0);" data-tab="tab-1" class="active">About us</a>

                    </li>

                    <li>

                        <a href="#tab-2" data-tab="tab-2">MoU</a>

                    </li>

                    <li>

                        <a href="javascript:void(0);" data-tab="tab-3">Internships / Exchange Programs</a>

                    </li>

                    <li>

                        <a href="javascript:void(0);" data-tab="tab-4">Fellowships</a>

                    </li>

                    <li>

                        <a href="javascript:void(0);" data-tab="tab-5">Global Immersion / Summer / Winter Programs</a>

                    </li>

                    <li>

                        <a href="javascript:void(0);" data-tab="tab-6">Events</a>

                    </li>

                    <li>

                        <a href="javascript:void(0);" data-tab="tab-7">Workshops</a>

                    </li>

                    <li>

                        <a href="https://mits.ac.in/mainfesto" target="_blank" data-tab="tab-1">Stanford Initiative</a>

                    </li>

                </ul>

            </div>

            <!--tab start-->

            <div class="inter-main-sec-content">

                <div class="flex row mt-3">

                    <div class="left-bar col-8">

                        <div class="gallery-section tabs-content active" id="tab-1">

                            <!--slide start-->

                            <div class="owl-carousel owl-theme ncc-slide">

                                @php
                                    // Sort the $aboutImage collection in reverse chronological order based on the created_at timestamp
                                    $sortedImages = $aboutImage->sortByDesc('created_at');
                                @endphp

                                @foreach($sortedImages as $data)
                                    <div class="item">
                                        <div class="slide-details">
                                            <img width="100%"
                                                src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}">
                                        </div>
                                    </div>
                                @endforeach

                                <!-- @foreach($aboutImage as $data)



                                                                                                                                                                                                                                                                                                                                                                    <div class="item">

                                                                                                                                                                                                                                                                                                                                                                        <div class="slied-details">

                                                                                                                                                                                                                                                                                                                                                                            <img width="100%" src="{{ $data->image ? asset('public/uploads/'.$data->image) : '' }}">

                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                    </div>



                                                                                                                                                                                                                                                                                                                                                                   @endforeach -->

                            </div>



                            <!--slide end-->

                            <div class="inter-details-sec">

                                <div class="heading mb-3">{{$about->title}}</div>

                                <div class="text main-text">

                                    {!! $about->content !!}



                                </div>

                                <div class="flex vismis text-center mb-4">

                                    <div class="vision">

                                        <div class="icon">

                                            <img src="{{ $about->card_image_one ? asset('public/uploads/' . $about->card_image_one) : '' }}"
                                                alt="">



                                        </div>

                                        <h2> {!! $about->card_heading_one !!}</h2>

                                        {!! $about->card_content_one !!}

                                    </div>

                                    <div class="mission">

                                        <div class="icon">

                                            <img src="{{ $about->card_image_two ? asset('public/uploads/' . $about->card_image_two) : '' }}"
                                                alt="">



                                        </div>

                                        <h2> {!! $about->card_heading_two !!}</h2>

                                        {!! $about->card_content_two !!}

                                    </div>

                                </div>





                                {!! $about->content_two !!}
                            </div>

                        </div>

                        <div class="gallery-section tabs-content" id="tab-2">

                            <div class="international-details-sec">






                                <div class="owl-carousel owl-theme ncc-slide">

                                    <!-- <div class="item">

                                                                                                                    <div class="slied-details">

                                                                                                                        <img width="100%"
                                                                                                                            src="https://www.mits.ac.in//public/uploads/internationalrelation/mexico.JPG">

                                                                                                                    </div>

                                                                                                                </div> -->

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/ram.JPG">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6447.JPG">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6455.JPG">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6460.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6468.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_9252-min.JPG">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_9255-min.JPG">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T1-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T2-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T3-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T4-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T5-min.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/mou1.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/mou2.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/iro2.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/iro1.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/iro3.jpeg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/iro4.jpeg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/iro5.jpeg">

                                        </div>

                                    </div>


                                </div>

















                                <div class="heading"> MITS - Deemed to be University has MoUs with the
                                    following Institutions in different countries. :</div>
                                <br><br>







                                <div class="dcs-accordian-active">

                                    <ul class="accordian">









                                        <li>

                                            <h4>US Universities</h4>

                                            <div class="text">

                                                <div class="program-list">

                                                    <ul>

                                                        <li>

                                                            <a href="https://www.bgsu.edu/" target="_blank">Bowling Green
                                                                State University (BGSU),
                                                                USA</a>

                                                        </li>

                                                    </ul>

                                                </div>

                                            </div>





                                        </li>

                                        <li>

                                            <h4>European Universities</h4>



                                            <div class="text">



                                                <div class="program-list">

                                                    <ul>







                                                        <!-- <li>

                                                                                                                                                                                                                                                                                                    <a href="https://www.oth-aw.de/" target="_blank">Ostbayerische
                                                                                                                                                                                                                                                                                                        Technische Hochschule (OTH) Amberg - Weiden - Germany</a>

                                                                                                                                                                                                                                                                                                </li> -->


                                                        <li>

                                                            <a href="https://fh-ooe.at/en" target="_blank">University of
                                                                Applied Science, Hagenberg - Upper Austria</a>

                                                        </li>


                                                        <!-- <li>

                                                                                                                                                                                                                                                                                                <a href="https://www.iaamonline.org/" target="_blank">Institute
                                                                                                                                                                                                                                                                                                    of Advanced Materials, IAAM - Sweden</a>

                                                                                                                                                                                                                                                                                            </li> -->


                                                        <li>

                                                            <a href="https://www.vut.cz/en/?aid_redir=1"
                                                                target="_blank">BRNO University of Technology - Czech
                                                                Republic</a>

                                                        </li>

                                                        <li>

                                                            <a href="https://www.jcu.cz/en/" target="_blank">The
                                                                University of South Bohemia in České Budějovice- Czech
                                                                Republic  </a>

                                                        </li>


                                                        <!-- <li>

                                                                                                                                                                                                                                                                                                <a href="https://www.cvut.cz/en" target="_blank">Czech Technical
                                                                                                                                                                                                                                                                                                    University - Prague</a>

                                                                                                                                                                                                                                                                                            </li> -->


                                                        <li>

                                                            <a href="https://meru.international/" target="_blank">Maharishi
                                                                Vedic University - Holland</a>

                                                        </li>



                                                    </ul>

                                                </div>

                                            </div>





                                        </li>




                                        <li>

                                            <h4>Japan Universities</h4>



                                            <div class="text">



                                                <div class="program-list">

                                                    <ul>





                                                        <li>

                                                            <a href="https://u-aizu.ac.jp/en/" target="_blank">University of
                                                                Aizu - Japan</a>

                                                        </li>


                                                        <li>

                                                            <a href="https://www.ichinoseki.ac.jp/english.html"
                                                                target="_blank">Ichinoseki College - Japan</a>

                                                        </li>


                                                        <li>

                                                            <a href="https://www.iwate-pu.ac.jp/en/" target="_blank">Iwate
                                                                Prefectural University (Faculty of Software and Information
                                                                Science)</a>

                                                        </li>



                                                    </ul>

                                                </div>

                                            </div>





                                        </li>




                                        <li>

                                            <h4>Taiwan Universities</h4>



                                            <div class="text">



                                                <div class="program-list">

                                                    <ul>







                                                        <li>

                                                            <a href="https://www.asia.edu.tw/" target="_blank">Asia
                                                                University</a>

                                                        </li>


                                                        <li>

                                                            <a href="https://enpu.pu.edu.tw/" target="_blank">Providence
                                                                University</a>

                                                        </li>


                                                        <!-- <li>

                                                                                                                                                                                                                                                                                            <a href="https://eng.yuntech.edu.tw/" target="_blank">National
                                                                                                                                                                                                                                                                                                Yunlin University of Science &amp; Technology</a>

                                                                                                                                                                                                                                                                                        </li> -->



                                                    </ul>

                                                </div>

                                            </div>





                                        </li>




                                        <li>

                                            <h4>South Korea Universities</h4>



                                            <div class="text">



                                                <div class="program-list">

                                                    <ul>




                                                        <li>

                                                            <a href="http://gssys.co.kr/eng/main/" target="_blank">GS
                                                                Co., Ltd. Gyeonggi-do, South Korea</a>

                                                        </li>


                                                        <li>

                                                            <a href="https://www.pusan.ac.kr/eng/Main.do"
                                                                target="_blank">Pusan National University - Republic of
                                                                Korea</a>

                                                        </li>


                                                        <li>

                                                            <a href="https://english.kookmin.ac.kr/" target="_blank">Kookmin
                                                                University</a>

                                                        </li>


                                                        <!-- <li>

                                                                                                                                                                                                                                                                                            <a href="https://plus.cnu.ac.kr/html/en/"
                                                                                                                                                                                                                                                                                                target="_blank">Chungnam National University - Korea</a>

                                                                                                                                                                                                                                                                                        </li> -->



                                                    </ul>

                                                </div>

                                            </div>





                                        </li>


                                        <!-- @foreach($mou as $data) -->
                                        <!-- <li>

                                                                                                                                                                                                                                                                                                                                                                                    <h4>{{$data->title}}</h4>



                                                                                                                                                                                                                                                                                                                                                                                    <div class="text">



                                                                                                                                                                                                                                                                                                                                                                                        <div class="program-list">

                                                                                                                                                                                                                                                                                                                                                                                            <ul>



                                                                                                                                                                                                                                                                                                                                                                                                {!! $data->content !!}

                                                                                                                                                                                                                                                                                                                                                                                                @if($data['listOfLinks'])

                                                                                                                                                                                                                                                                                                                                                                                                    @foreach($data['listOfLinks'] as $link)

                                                                                                                                                                                                                                                                                                                                                                                                        <li>

                                                                                                                                                                                                                                                                                                                                                                                                            <a href="{{$link['url']}}"
                                                                                                                                                                                                                                                                                                                                                                                                                target="_blank">{{$link['title']}}</a>

                                                                                                                                                                                                                                                                                                                                                                                                        </li>

                                                                                                                                                                                                                                                                                                                                                                                                    @endforeach

                                                                                                                                                                                                                                                                                                                                                                                                @endif

                                                                                                                                                                                                                                                                                                                                                                                            </ul>

                                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                                    </div>





                                                                                                                                                                                                                                                                                                                                                                                </li> -->

                                        <!-- @endforeach -->



                                    </ul>

                                </div>

                            </div>

                        </div>

                        <div class="gallery-section tabs-content" id="tab-3">

                            <div class="owl-carousel owl-theme ncc-slide">

                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/Japan-INTERNSHIP-2026.jpg">
                                    </div>
                                </div>

                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/sakura4.jpeg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/sakura3.jpeg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/sakura2.jpeg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/sakura1.jpg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/internships2024.png">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/1-min.jpg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/IMG-20210106-WA0008.jpg">
                                    </div>
                                </div>
                                <!-- <div class="item">
                                                                                                                                                    <div class="slide-details">
                                                                                                                                                        <img width="100%"
                                                                                                                                                            src="https://mits.ac.in/public/uploads/internationalrelation/IMG-20210106-WA0007.jpg">
                                                                                                                                                    </div>
                                                                                                                                                </div> -->
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/IMG-20210106-WA0006.jpg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/teep.png">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/dubai.png">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/finland.jpg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/a2d4df4e1893daa69cd960c8c57d310b.jpg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/germany.jpg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/21e9f5000e79011b387db69cabc2cb96.jpg">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="slide-details">
                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/nctu.jpg">
                                    </div>
                                </div>
                                <!-- @php
                                                                                                                                                                                                            $sortedImages = $interImage->sortByDesc('created_at');
                                                                                                                                                                                                        @endphp

                                                                                                                                                                                                        @foreach($sortedImages as $data)
                                                                                                                                                                                                            <div class="item">
                                                                                                                                                                                                                <div class="slide-details">
                                                                                                                                                                                                                    <img width="100%"
                                                                                                                                                                                                                        src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}">
                                                                                                                                                                                                                </div>
                                                                                                                                                                                                            </div>
                                                                                                                                                                                                        @endforeach -->



                                <!-- @foreach($interImage as $data)

                                                                                                                                                                                                                                                                                                                                                                    <div class="item">

                                                                                                                                                                                                                                                                                                                                                                        <div class="slied-details">

                                                                                                                                                                                                                                                                                                                                                                            <img width="100%" src="{{ $data->image ? asset('public/uploads/'.$data->image) : '' }}">

                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                    @endforeach -->



                            </div>





                            <div class="heading">{{$internship->title}}</div>

                            {!! $internship->content !!}

                        </div>

                        <div class="gallery-section tabs-content" id="tab-4">

                            <div class="owl-carousel owl-theme ncc-slide">



                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/IMG-20241214-WA0035.jpg">

                                    </div>

                                </div>
                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/cor1.png">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/UIF_2022.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/UIF_2021.jpg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/427ca6ac5a84e22be86999e91d3a4f5e.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/622dadcb06ff56feb21b462f9fe45ad1.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/83503fc2b1478b73bbca037a62b080f6.jpg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/cec79296796ec320c30ac4241c59085a.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/b888ddfef19bf417b1c31eba407d986a.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/dff7f579fe07d856899f6c06421960df.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/7e65aa923486d95224ee8c5f7b0aabbc.jpg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/574e409a7859c80e9ee8c68a14ab98cf.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/ad512b112678045e11cf5082e0bea589.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/uif6.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/uif7.jpeg">

                                    </div>

                                </div>


                                <div class="item">

                                    <div class="slied-details">

                                        <img width="100%"
                                            src="https://mits.ac.in/public/uploads/internationalrelation/uif8.jpeg">

                                    </div>

                                </div>


                                <!-- <div class="item">

                                                                                                                                                                                                                                                                                        <div class="slied-details">

                                                                                                                                                                                                                                                                                            <img width="100%"
                                                                                                                                                                                                                                                                                                src="https://mits.ac.in/public/uploads/internationalrelation/IMG-20241214-WA0035.jpg">

                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                    </div> -->

                                <!-- @foreach($fellowImage as $data)

                                                                                                                                                                                                                                                                                                    <div class="item">

                                                                                                                                                                                                                                                                                                        <div class="slied-details">

                                                                                                                                                                                                                                                                                                            <img width="100%"
                                                                                                                                                                                                                                                                                                                src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}">

                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                @endforeach -->

                            </div>

                            <div class="international-details-sec">

                                <div class="heading"> {{ $fellowship->title }}</div>

                                {!! $fellowship->content !!}

                                <div class="inter-link-sec d-flex flex-wrap justify-content-between">

                                    <div class="web-link">

                                        <a href="{{ $fellowship->link }}"
                                            class="previous-btn">{!! $fellowship->link_title !!}</a>

                                    </div>

                                    <div class="web-pdf">

                                        <a href="{{ $fellowship->pdfFile }}"
                                            class="previous-btn">{!! $fellowship->pdf_title !!}</a>

                                    </div>

                                </div>

                                <div class="detail-listing">

                                    <ul>

                                        <li>

                                            <p>Fellows Programme Coordinator: {{$fellowship->name}}</p>

                                        </li>

                                        <li>

                                            <p>Fellows Gmail: {{$fellowship->gmail}}</p>

                                        </li>

                                        <li>

                                            <p>Fellows Office mail: {{$fellowship->office_mail}}</p>

                                        </li>

                                    </ul>

                                    <div class="web-pdf">

                                        <a href="{{ $fellowship->qs_pdf }}"
                                            class="previous-btn">{!! $fellowship->qs_title !!}</a>

                                    </div>

                                </div>



                                <div class="heading"> {!! $fellowship->title_two !!}</div>



                                {!! $fellowship->content_two !!}



                            </div>

                        </div>

                        <div class="gallery-section tabs-content" id="tab-5">

                            <div class="owl-carousel owl-theme ncc-slide">

                                @foreach($globalImage as $data)

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}">

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                            <div class="international-details-sec">

                                <div class="heading mb-3">{{$globalImmersion->title}}</div>



                                {!! $globalImmersion->content !!}



                            </div>

                        </div>

                        <div class="gallery-section tabs-content" id="tab-6">

                            <div class="international-details-sec">

                                <div class="owl-carousel owl-theme ncc-slide">

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/rr1.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/rr2.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/arva.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/Japanese guest.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/eleven.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/mexico.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/bowling.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/Overseas Education.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/Rivier University 1.jpg">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/Rivier University 2.JPG">

                                        </div>

                                    </div>

                                    <!-- <div class="item">

                                                                                <div class="slied-details">

                                                                                    <img width="100%"
                                                                                        src="https://www.mits.ac.in//public/uploads/internationalrelation/ram.JPG">

                                                                                </div>

                                                                            </div> -->

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/us-mou.JPG">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/udayrage.JPG">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://www.mits.ac.in//public/uploads/internationalrelation/visit.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/REDS.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/Japan-9.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/Japan-3.jpg">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/Japan-12.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/Japan-5.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/Japan-8.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6447.JPG">

                                        </div>

                                    </div>

                                    <!-- <div class="item">

                                                                            <div class="slied-details">

                                                                                <img width="100%"
                                                                                    src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6455.JPG">

                                                                            </div>

                                                                        </div> -->

                                    <!-- <div class="item">

                                                                        <div class="slied-details">

                                                                            <img width="100%"
                                                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6460.JPG">

                                                                        </div>

                                                                    </div> -->
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_6468.JPG">

                                        </div>

                                    </div>
                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_9252-min.JPG">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/DSC_9255-min.JPG">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T1-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T2-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T3-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T4-min.jpg">

                                        </div>

                                    </div>

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/T5-min.jpg">

                                        </div>

                                    </div>


                                    <!-- <div class="item">

                                                                    <div class="slied-details">

                                                                        <img width="100%"
                                                                            src="https://mits.ac.in/public/uploads/internationalrelation/mou1.jpg">

                                                                    </div>

                                                                </div> -->


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/mou2.jpg">

                                        </div>

                                    </div>


                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="https://mits.ac.in/public/uploads/internationalrelation/iro2.jpg">

                                        </div>

                                    </div>


                                    <!-- <div class="item">

                                                                                                                                                                                                                                            <div class="slied-details">

                                                                                                                                                                                                                                                <img width="100%"
                                                                                                                                                                                                                                                    src="https://mits.ac.in/public/uploads/internationalrelation/iro1.jpg">

                                                                                                                                                                                                                                            </div>

                                                                                                                                                                                                                                        </div>


                                                                                                                                                                                                                                        <div class="item">

                                                                                                                                                                                                                                            <div class="slied-details">

                                                                                                                                                                                                                                                <img width="100%"
                                                                                                                                                                                                                                                    src="https://mits.ac.in/public/uploads/internationalrelation/iro3.jpeg">

                                                                                                                                                                                                                                            </div>

                                                                                                                                                                                                                                        </div>


                                                                                                                                                                                                                                        <div class="item">

                                                                                                                                                                                                                                            <div class="slied-details">

                                                                                                                                                                                                                                                <img width="100%"
                                                                                                                                                                                                                                                    src="https://mits.ac.in/public/uploads/internationalrelation/iro4.jpeg">

                                                                                                                                                                                                                                            </div>

                                                                                                                                                                                                                                        </div>


                                                                                                                                                                                                                                        <div class="item">

                                                                                                                                                                                                                                            <div class="slied-details">

                                                                                                                                                                                                                                                <img width="100%"
                                                                                                                                                                                                                                                    src="https://mits.ac.in/public/uploads/internationalrelation/iro5.jpeg">

                                                                                                                                                                                                                                            </div>

                                                                                                                                                                                                                                        </div> -->




                                    <!-- @foreach($eventImage as $data)

                                                                                                                                                                                                                                                                                                                                                                    <div class="item">

                                                                                                                                                                                                                                                                                                                                                                        <div class="slied-details">

                                                                                                                                                                                                                                                                                                                                                                            <img width="100%" src="{{ $data->image ? asset('public/uploads/'.$data->image) : '' }}">

                                                                                                                                                                                                                                                                                                                                                                        </div>

                                                                                                                                                                                                                                                                                                                                                                    </div>

                                                                                                                                                                                                                                                                                                                                                                    @endforeach -->

                                </div>







                                <div class="international-details-sec">

                                    <div class="heading">{{$internationalEvent->title}}</div>



                                    {!! $internationalEvent->content !!}



                                </div>

                            </div>

                        </div>

                        <div class="gallery-section tabs-content" id="tab-7">

                            <div class="owl-carousel owl-theme ncc-slide">

                                @foreach($workshopImage as $data)

                                    <div class="item">

                                        <div class="slied-details">

                                            <img width="100%"
                                                src="{{ $data->image ? asset('public/uploads/' . $data->image) : '' }}">

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                            <div class="inter-na-sec inter-event">

                                <div class="heading mb-3">{{$internationalWorkshop->title}}</div>



                                {!! $internationalWorkshop->content !!}





                            </div>

                        </div>

                    </div>

                    <div class="right-bar col-4">

                        <!-- <h2 class="bg-red">Contact us </h2>

                                                                                                                                        <div class="boxr">

                                                                                                                                            <h3>{{$about->cnt_designation}}</h3>

                                                                                                                                            <h3>{{$about->cnt_name}}</h3>

                                                                                                                                            <ul>

                                                                                                                                                <li class="d-flex flex-start border-bottom">

                                                                                                                                                    <i class="fa-solid fa-location-dot"></i>

                                                                                                                                                    <p>

                                                                                                                                                        <span>Address : </span>

                                                                                                                                                        {!! $about->cnt_address !!}

                                                                                                                                                    </p>

                                                                                                                                                </li>

                                                                                                                                                <li class="d-flex flex-start border-bottom">

                                                                                                                                                    <i class="fa-solid fa-phone"></i>

                                                                                                                                                    <p>

                                                                                                                                                        <span>Phone : </span>

                                                                                                                                                        {{$about->cnt_phone}}

                                                                                                                                                    </p>

                                                                                                                                                </li>

                                                                                                                                                <li class="d-flex flex-start">

                                                                                                                                                    <i class="fa-solid fa-envelope"></i>

                                                                                                                                                    <p>

                                                                                                                                                        <span>E Mail : </span>

                                                                                                                                                        {{$about->cnt_email}}

                                                                                                                                                    </p>

                                                                                                                                                </li>

                                                                                                                                            </ul>

                                                                                                                                        </div> -->

                        <h2 class="bg-red">Contact us </h2>

                        <div class="boxr">

                            <h3>International Relations Office</h3>

                            <h3>{{$about->name}}</h3>

                            <h4>{{$about->designation}}</h4>

                            <ul>

                                <li class="d-flex flex-start border-bottom">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <p>

                                        <span>Address : </span>

                                        {!! $about->address !!}

                                    </p>

                                </li>

                                <li class="d-flex flex-start border-bottom">

                                    <i class="fa-solid fa-phone"></i>

                                    <p>

                                        <span>Phone : </span>

                                        {{$about->phone}}

                                    </p>

                                </li>

                                <li class="d-flex flex-start">

                                    <i class="fa-solid fa-envelope"></i>

                                    <p>

                                        <span>E Mail : </span>

                                        {{$about->email}}

                                    </p>

                                </li>

                            </ul>

                            <h3>{{$about->nametwo}}</h3>

                            <h4>{{$about->designationtwo}}</h4>

                            <ul>

                                <li class="d-flex flex-start border-bottom">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <p>

                                        <span>Address : </span>

                                        {!! $about->addresstwo !!}

                                    </p>

                                </li>

                                <li class="d-flex flex-start border-bottom">

                                    <i class="fa-solid fa-phone"></i>

                                    <p>

                                        <span>Phone : </span>

                                        {{$about->phonetwo}}

                                    </p>

                                </li>

                                <li class="d-flex flex-start">

                                    <i class="fa-solid fa-envelope"></i>

                                    <p>

                                        <span>E Mail : </span>

                                        {{$about->emailtwo}}

                                    </p>

                                </li>

                            </ul>

                        </div>

                        <h2 class="bg-red">Contact us </h2>

                        <div class="boxr withouticon">

                            <h3>International Relations Coordinator &amp; Students' Counsellor</h3>

                            <ul>

                                @foreach($coordinators as $data)

                                    <li class="border-bottom">

                                        <h4>{{$data->name}}</h4>

                                        <p>{{$data->designation}}, {{$data->department}}</p>

                                    </li>

                                @endforeach

                            </ul>

                        </div>



                    </div>

                </div>

            </div>

        </div>

    </div>





@endsection