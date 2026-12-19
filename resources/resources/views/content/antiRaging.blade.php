@extends('layouts.app')



@section('content')



    <!-- HTML Content Add-->



    <div class="inner-banner">



        <img src="{{ $antiRaging->bannerImage ? asset('public/uploads/' . $antiRaging->bannerImage) : '' }}" alt="">



        <h1>{{$antiRaging->titleBanner}}</h1>



    </div>



    <div class="cell-section cse-section">



        <div class="container">



            <div class="heading">{!! $antiRaging->title !!}</div>



            <div class="dce-flex">



                <div class="left">



                    {!! $antiRaging->content !!}



                    <div class="order-list">



                        <ol>



                            @foreach($committee as $data)



                                <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                        target="_blank">{{$data->heading}}</a></li>



                            @endforeach



                        </ol>



                    </div>



                </div>





                <div class="dce-right">
                    <h2 class="bg-red">Contact</h2>
                    <div class="boxr">
                        <ul>
                            <li>
                                <p>
                                    <span>Help Line</span>
                                    antiragginghelpline@mits.ac.in
                                </p>
                            </li>
                            <li>
                                <p>
                                    <span>Dr Thulasiram Naidu R </span>
                                    Advisor R&D Chief Coordinator <br> Anti-Ragging Squad

                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    Meet @ EB-016,Ground Floor, East Block, MITS
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone : </span>
                                    +91 8008500767
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    drrtnaidu@mits.ac.in
                                </p>
                            </li>
                        </ul>
                    </div>
                    <div class="boxr">
                        <h3>Dr. Chandra Mohan K</h3>
                        <h4>Coordinator - Anti-Ragging Squad </h4>
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    Meet @ SB-211, IInd Floor, South Block, MITS
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone : </span>
                                    +91 9100973269
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    ibcoordinator@mits.ac.in
                                </p>
                            </li>
                        </ul>
                    </div>
                    <div class="boxr">
                        <h3>Dr.Subba Rao A</h3>
                        <h4>Additional Coordinator - Anti-Ragging Squad</h4>
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    Meet @ SB-301, IIIrd Floor, South Block, MITS
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone : </span>
                                    +91 9160020473
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    ibacoordinator@mits.ac.in
                                </p>
                            </li>
                        </ul>
                    </div>
                    <div class="boxr">
                        <h3>Dr. G. Hemalatha</h3>
                        <h4>Additional Coordinator (Women) - Anti-Ragging Squad</h4>
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    Meet @ SB-301, IIIrd Floor, South Block, MITS
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <!-- <p>
                                        <span>Phone : </span>
                                        +91 9629966218 
                                    </p> -->
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    ibacoordinator@mits.ac.in
                                </p>
                            </li>
                        </ul>
                    </div>
                    <div class="boxr">
                        <h3>Mrs. Vijaya Lakshmi U</h3>
                        <h4>Associate Director - International Relations & Institute Counsellor - MITS</h4>
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    WB-212, II Floor, West Block, MITS
                                </p>
                            </li>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-phone"></i>
                                <p>
                                    <span>Phone : </span>
                                    +91 9100600773
                                </p>
                            </li>
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                        data-cfemail="75031c1f140c1419141e061d181c0035181c01065b14165b1c1b">[email&#160;protected]</a>
                                </p>
                            </li>
                        </ul>
                    </div>
                    <div class="boxr">
                        <h3>Dr.Chennaiah R</h3>
                        <h4>Medical Officer</h4>
                        <ul>
                            <li class="d-flex flex-start border-bottom">
                                <i class="fa-solid fa-location-dot"></i>
                                <p>
                                    <span>Address : </span>
                                    Dispensary Back Side Block
                                </p>
                            </li>
                            <!-- <li class="d-flex flex-start border-bottom">
                                    <i class="fa-solid fa-phone"></i>
                                    <p>
                                        <span>Phone :  </span>
                                        +91 9100600773 
                                    </p>
                                </li> -->
                            <li class="d-flex flex-start">
                                <i class="fa-solid fa-envelope"></i>
                                <p>
                                    <span>E Mail : </span>
                                    <a href="/cdn-cgi/l/email-protection" class="__cf_email__"
                                        data-cfemail="cca8a5bfbca9a2bfadbeb58ca1a5b8bfe2adafe2a5a2">[email&#160;protected]</a>
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>





                <!-- <div class="dce-right">                        



                        <h2 class="bg-red">{!! $antiRaging->cnt_heading !!}</h2>



                        <div class="boxr">



                            <ul>



                                <li>



                                    <p>



                                        <span>Help Line</span>



                                        {!! $antiRaging->cnt_help_line_email !!}



                                    </p>



                                </li>



                                <li>



                                    <p>



                                        <span>{!! $antiRaging->cnt_name !!} </span>



                                        {!! $antiRaging->cnt_designation !!}







                                    </p>



                                </li>



                                 <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-location-dot"></i>



                                    <p>



                                        <span>Address : </span>



                                        {!! $antiRaging->cnt_address !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-phone"></i>



                                    <p>



                                        <span>Phone :  </span>



                                        {!! $antiRaging->cnt_phone !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail :   </span>



                                        {!! $antiRaging->cnt_email !!}



                                    </p>



                                </li>



                            </ul>



                        </div>







                         <div class="boxr">



                            <h4><font color="#990000">{!! $antiRaging->arcm_name_one !!}</font></h4>



                            <h4>{!! $antiRaging->arcm_designation_one !!}</h4>                        



                            <ul>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-location-dot"></i>



                                    <p>



                                        <span>Address : </span>



                                        {!! $antiRaging->arcm_address_one !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-phone"></i>



                                    <p>



                                        <span>Phone :  </span>



                                        {!! $antiRaging->arcm_phone_one !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail :   </span>



                                        {!! $antiRaging->arcm_email_one !!}



                                    </p>



                                </li>



                            </ul>



                        </div>



                        <div class="boxr">



                            <h4><font color="#990000">{!! $antiRaging->arcm_name_two !!}</font></h4>



                            <h4>{!! $antiRaging->arcm_designation_two !!}</h4>                        



                            <ul>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-location-dot"></i>



                                    <p>



                                        <span>Address : </span>



                                        {!! $antiRaging->arcm_address_two !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-phone"></i>



                                    <p>



                                        <span>Phone :  </span>



                                        {!! $antiRaging->arcm_phone_two !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail :   </span>



                                        {!! $antiRaging->arcm_email_two !!}



                                    </p>



                                </li>



                            </ul>



                        </div>



                        <div class="boxr">



                            <h4><font color="#990000">{!! $antiRaging->arcm_name_three !!}</font></h4>



                            <h4>{!! $antiRaging->arcm_designation_three !!}</h4>                        



                            <ul>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-location-dot"></i>



                                    <p>



                                        <span>Address : </span>



                                        {!! $antiRaging->arcm_address_three !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-phone"></i>



                                    <p>



                                        <span>Phone :  </span>



                                        {!! $antiRaging->arcm_phone_three !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail :   </span>



                                        {!! $antiRaging->arcm_email_three !!}



                                    </p>



                                </li>



                            </ul>



                        </div>



                        <div class="boxr">



                            <h4><font color="#990000">{!! $antiRaging->arcm_name_four !!}</font></h4>



                            <h4>{!! $antiRaging->arcm_designation_four !!}</h4>                        



                            <ul>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-location-dot"></i>



                                    <p>



                                        <span>Address : </span>



                                        {!! $antiRaging->arcm_address_four !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-phone"></i>



                                    <p>



                                        <span>Phone :  </span>



                                        {!! $antiRaging->arcm_phone_four !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail :   </span>



                                        {!! $antiRaging->arcm_email_four !!}



                                    </p>



                                </li>



                            </ul>



                        </div>



                        <div class="boxr">



                            <h4><font color="#990000">{!! $antiRaging->arcm_name_five !!}</font></h4>



                            <h4>{!! $antiRaging->arcm_designation_five !!}</h4>                        



                            <ul>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-location-dot"></i>



                                    <p>



                                        <span>Address : </span>



                                        {!! $antiRaging->arcm_address_five !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start border-bottom">



                                    <i class="fa-solid fa-phone"></i>



                                    <p>



                                        <span>Phone :  </span>



                                        {!! $antiRaging->arcm_phone_five !!}



                                    </p>



                                </li>



                                <li class="d-flex flex-start">



                                    <i class="fa-solid fa-envelope"></i>



                                    <p>



                                        <span>E Mail :   </span>



                                        {!! $antiRaging->arcm_email_five !!}



                                    </p>



                                </li>



                            </ul>



                        </div>







                    </div> -->



            </div>



        </div>



    </div>











@endsection