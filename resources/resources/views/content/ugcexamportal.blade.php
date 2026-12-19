@extends('layouts.app')

@section('content')

<!-- HTML Content Add-->



<div class="inner-banner">

    <img src="{{ $ughomeData->banner_image ? asset('public/uploads/'.$ughomeData->banner_image) : '' }}" alt="">

    <h1> {{$ughomeData->banner_heading}}</h1>

</div>

<div class="ex-center">

    <div class="container">

        <div class="submenu border-bottom pb-3" id="library-tabs">

            <ul class="d-flex flex-start">

                <li>

                    <a href="#tab-1" class="active" data-tab="tab-1">Home</a>

                </li>

                <!--<li>-->

                <!--    <a href="{{ $ughomeData->exm_pdf ? asset('public/uploads/'.$ughomeData->exm_pdf) : '' }}" data-tab="tab-2" target="_blank">Examination Process</a>-->

                <!--</li>-->

                <!-- <li>-->

                <!--    <a href="{{ $ughomeData->student_pdf ? asset('public/uploads/'.$ughomeData->student_pdf) : '' }}" data-tab="tab-3" target="_blank">Student Rolls</a>-->

                <!--</li>-->



                <li>

                    <a href="#ugc-pro" data-tab="tab-1">UG Programmes</a>

                    <ul class="dropdown-submenu">

                        @foreach($ugprogrammenu as $data)

                        <li><a href="#ugc-pro{{$data->id}}" data-tab="ugc-pro{{$data->id}}">{{$data->menu_name}}</a>
                        </li>

                        @endforeach

                        <li><a href="#ugc-pro-download" data-tab="ugc-pro-download">Downloads

                                <i class="fa fa-angle-right"></i>

                            </a>

                            <ul class="dropdown-submenu">

                                @foreach($ugdownloadmenu as $data)

                                <li><a href="#ugc-pro-download{{$data->id}}"
                                        data-tab="ugc-pro-download{{$data->id}}">{{$data->menu_name}} </a></li>

                                @endforeach

                            </ul>

                        </li>

                    </ul>

                </li>

                <li>

                    <a href="#pg-pro" data-tab="tab-1">PG Programmes</a>

                    <ul class="dropdown-submenu">

                        @foreach($pgprogrammenu as $data)

                        <li><a href="#pg-pro{{$data->id}}" data-tab="pg-pro{{$data->id}}">{{$data->menu_name}}</a></li>

                        @endforeach

                        <li><a href="#pg-pro-download" data-tab="pg-pro-download">Downloads

                                <i class="fa fa-angle-right"></i>

                            </a>

                            <ul class="dropdown-submenu">

                                @foreach($pgdownloadmenu as $data)

                                <li><a href="#pg-pro-download{{$data->id}}"
                                        data-tab="pg-pro-download{{$data->id}}">{{$data->menu_name}}</a></li>

                                @endforeach

                            </ul>

                        </li>

                    </ul>

                </li>
                <li>
                    <a href="https://mits.ac.in/results" data-tab="tab-1" target="_blank"><img style="width:30px;height:20px;display:inline;" src="assets/images/new.gif" alt="" />Results</a>

                </li> 

                <!-- <li>
                    <a href="#tab-4" data-tab="tab-4">Results</a>

                </li> -->

                <li>
                    <a href="#tab-3" data-tab="tab-3">UGC NAD/ABC</a>

                </li>

               

                <!-- <a href="https://mits.ac.in/abc" data-tab="tab-3" target="_blank">UGC NAD/ABC</a> -->
                <!--<li>-->

                <!--    <a href="{{ $ughomeData->event_pdf ? asset('public/uploads/'.$ughomeData->event_pdf) : '' }}" data-tab="tab-3" target="_blank">Event calendar</a>-->

                <!--</li>-->

                <li>

                    <a href="#tab-7" data-tab="tab-7">Contact Us</a>

                </li>

            </ul>

        </div>

    </div>

</div>

<div class="exam-section tabs-content py-4 active" id="tab-1">

    <div class="container">



        {!! $ughomeData->home_content !!}



    </div>

</div>



<!--tab- ugc program -->



@foreach($ugprogrammenu as $data1)



<div class="exam-section tabs-content py-4" id="ugc-pro{{$data1->id}}">

    <div class="container">

        <div class="heading mb-3">{{$data1->menu_name}}</div>

        <div class="publication-list mb-4">



            <ul>

                @php

                $sn = count($ugprogrampdf->where('menu', $data1->id));

                @endphp

                @foreach($ugprogrampdf->where('menu', $data1->id) as $data)

                <li>

                    <a href="{{ $data->ug_pdf ? asset('public/uploads/'.$data->ug_pdf) : '' }}" target="_blank">

                        <span class="pdf-num">{{ $sn-- }}.</span> {{ $data->title }}

                    </a>

                </li>

                @endforeach





                <!--@php

                        $sn=1;

                        @endphp

                            @foreach($ugprogrampdf->where('menu',$data1->id) as $data)

                            

                                    <li><a href="{{ $data->ug_pdf ? asset('public/uploads/'.$data->ug_pdf) : '' }}" target="_blank"><span class="pdf-num">{{$sn++}}.</span> {{$data->title}}</a></li>

                               

                          @endforeach-->

            </ul>

        </div>

    </div>

</div>



@endforeach

<!--ugc-download pdf-->

@foreach($ugdownloadmenu as $data1)



<div class="exam-section tabs-content py-4" id="ugc-pro-download{{$data1->id}}">

    <div class="container">

        <div class="heading mb-3">{{$data1->menu_name}}</div>

        <div class="publication-list mb-4">





            <ul>

                @php

                $sn = count($ugdownloadpdf->where('menu', $data1->id));

                @endphp

                @foreach($ugdownloadpdf->where('menu', $data1->id) as $data)

                <li>

                    <a href="{{ $data->dwn_pdf ? asset('public/uploads/'.$data->dwn_pdf) : '' }}" target="_blank">

                        <span class="pdf-num">{{ $sn-- }}.</span> {{ $data->title }}

                    </a>

                </li>

                @endforeach



                <!-- @php

                        $sn=1;

                        @endphp

                    <ul>

                         @foreach($ugdownloadpdf as $data)

                          @if($data->menu == $data1->id)

                         <li><a href="{{ $data->dwn_pdf ? asset('public/uploads/'.$data->dwn_pdf) : '' }}" target="_blank"><span class="pdf-num">{{$sn++}}</span> {{$data->title}}</a></li>

                          @endif

                          @endforeach--->

            </ul>

        </div>



    </div>

</div>

@endforeach

<!-- ugc end--->



<!--tab- post program -->

@foreach($pgprogrammenu as $data1)

<div class="exam-section tabs-content py-4" id="pg-pro{{$data1->id}}">

    <div class="container">

        <div class="heading mb-3">{{$data1->menu_name}}</div>

        <div class="publication-list mb-4">



            <ul>

                @php

                $sn = count($pgprogrampdf->where('menu', $data1->id));

                @endphp

                @foreach($pgprogrampdf->where('menu', $data1->id) as $data)

                <li>

                    <a href="{{ $data->pg_pdf ? asset('public/uploads/'.$data->pg_pdf) : '' }}" target="_blank">

                        <span class="pdf-num">{{ $sn-- }}.</span> {{ $data->title }}

                    </a>

                </li>

                @endforeach



                <!--    @php

                        $sn=1;

                        @endphp

                    <ul>

                         @foreach($pgprogrampdf as $data)

                          @if($data->menu == $data1->id)

                       <li><a href="{{ $data->pg_pdf ? asset('public/uploads/'.$data->pg_pdf) : '' }}" target="_blank"><span class="pdf-num">{{$sn++}}</span> {{$data->title}}</a></li>

                       @endif

                       @endforeach-->

            </ul>

        </div>



    </div>

</div>

@endforeach

<!--pg-download pdf-->

@foreach($pgdownloadmenu as $data1)

<div class="exam-section tabs-content py-4" id="pg-pro-download{{$data1->id}}">

    <div class="container">

        <div class="heading mb-3">{{$data1->menu_name}}</div>

        <div class="publication-list mb-4">



            <ul>

                @php

                $sn = count($pgdownloaddf->where('menu', $data1->id));

                @endphp

                @foreach($pgdownloaddf->where('menu', $data1->id) as $data)

                <li>

                    <a href="{{ $data->dwn_pdf ? asset('public/uploads/'.$data->dwn_pdf) : '' }}" target="_blank">

                        <span class="pdf-num">{{ $sn-- }}.</span> {{ $data->title }}

                    </a>

                </li>

                @endforeach



                <!--  @php

                        $sn=1;

                        @endphp

                    <ul>

                         @foreach($pgdownloaddf as $data)

                          @if($data->menu == $data1->id)

                     

                       <li><a href="{{ $data->dwn_pdf ? asset('public/uploads/'.$data->dwn_pdf) : '' }}" target="_blank"><span class="pdf-num">{{$sn++}}</span> {{$data->title}}</a></li>

                       @endif

                       @endforeach--->

            </ul>

        </div>

    </div>

</div>

@endforeach

<!--pg end--->

<div class="exam-section tabs-content py-4" id="tab-4">

    <div class="container">

        <!-- <div class="heading mb-3">Academic Bank of Credits (ABC)</div> -->

        <iframe src="https://mits.ac.in/results" width="100%" height="500" style="border:none;">
        </iframe>

    </div>

</div>


<div class="exam-section tabs-content py-4" id="tab-3">

    <div class="container">

        <!-- <div class="heading mb-3">Academic Bank of Credits (ABC)</div> -->

        <iframe src="https://mits.ac.in/abc" width="100%" height="500" style="border:none;">
        </iframe>

    </div>

</div>



<div class="exam-section tabs-content py-4" id="tab-7">

    <div class="container">

        <div class="heading mb-3">Contact <span>Us</span></div>

        <div class="contact-detail">

            <p><span>{{$ughomeData->cont_name}}</span>{{$ughomeData->cont_designation}}</p>

            <p> {!! $ughomeData->cont_address !!}</p>

            <p><span>Phone:</span>{{$ughomeData->cont_phone}}</p>

            <p><span>Email:</span>{{$ughomeData->cont_email}}</p>

        </div>

    </div>

</div>



@endsection