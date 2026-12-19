@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Institutional UGC Affairs</h1>
</div>

<div class="ex-center">
    <div class="container">
        <div class="submenu border-bottom pb-3" id="library-tabs">
            <ul class="d-flex flex-start">
                <li>
                    <a href="#tab-1" class="active" data-tab="tab-1">Home</a>
                </li>

                <li>
                    <a href="https://mits.ac.in/public/uploads/ugc/Hand Book UG &amp; PG Examination Process.pdf"
                        data-tab="tab-2" target="_blank">Examination Process</a>
                    <ul class="dropdown-submenu">
                        <li>
                            <a href="https://mits.ac.in/assets/pdf/iqac/IQAC%20Organogram.pdf" data-tab="tab-2"
                                target="_blank">Principal</a>



                        </li>
                        <li><a href="">Society</a></li>
                        <li><a href="">Institute </a></li>

                    </ul>
                </li>

                <li>
                    <a href="#tab-2" class="" data-tab="tab-2">Home1<i class="fa fa-angle-down"></i></a>
                    <ul class="dropdown-submenu">
                        <li><a href="https://mits.ac.in/assets/pdf/iqac/IQAC%20Organogram.pdf" target="_blank">Principal
                            </a></li>
                        <li><a href="">Society</a></li>
                        <li><a href="">Institute </a></li>

                    </ul>
                </li>


                <li><a href="">Application<i class="fa fa-angle-down"></i></a>
                    <!-- <ul class="dropdown-submenu">
                        <li><a href="">Principal </a></li>
                        <li><a href="">Society</a></li>
                        <li><a href="">Institute </a></li>

                    </ul> -->
                </li>
                <li><a href="">Undertaking<i class="fa fa-angle-down"></i></a>
                    <ul class="dropdown-submenu">
                        <li><a href="">Principal</a></li>
                        <li><a href="">Society</a></li>
                        <li><a href="">Institute </a></li>
                    </ul>
                </li>

                <li><a href="">DPR<i class="fa fa-angle-down"></i></a>
                    <ul class="dropdown-submenu">
                        <li><a href="">DPR</a></li>
                        <li><a href="">DPR Annexures</a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</div>
<div class="exam-section tabs-content active" id="tab-1">
    <div class="container">
        <div class="heading">MITS Institutional UGC Affairs</div>
        <img src="https://mits.ac.in/public/uploads/homepage/88acc160e217ed5fe591be0cff54b910.jpg">
    </div>
</div>

<div class="exam-section tabs-content" id="tab-2">
    <div class="container">
        <div class="heading">MITS Institutional UGC Affairs1</div>
        <img src="https://mits.ac.in/public/uploads/homepage/1.jpg">
    </div>
</div>
@endsection