@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <style>
        .research-box {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 10px 30px rgba(0, 0, 0, .08),
                0 2px 6px rgba(0, 0, 0, .04);

            border: 1px solid #e5e7eb;
        }

        .research-box .heading span {
            display: block;
            background: linear-gradient(135deg, #002147, #003b78);
            color: #fff;
            padding: 20px 25px;
            font-size: 22px;
            font-weight: 600;
        }

        .research-box iframe {
            width: 100%;
            height: 1050px;
            border-top: 3px solid #fdb913;
            display: block;
        }
    </style>

    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>UI GreenMetric Sustainable University Ranking</h1>
    </div>

    <div class="cse-section tabs-content" id="tab-2">
        <div class="container">
            <div class="heading"><span>UI GreenMetric Sustainable University Ranking</span> </div>
            <div class="rearch-flex mt-4">
                <div class="left">
                    <ul class="courses-tab">
                        <li><a href="https://uigreenmetric.com/university/mits.ac.in" target="_blank" data-tab="ug-tab20">UI
                                GreenMetric World
                                University Rankings 2026<i class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab20" data-tab="ug-tab20">Settings and Infrastructure<i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab21" data-tab="ug-tab21">Energy and Climate Change <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tabirr" data-tab="ug-tab22">Waste <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab52" data-tab="ug-tab23">Water <i class="fa-solid fa-arrow-right-long  "></i></a>
                        </li>
                        <li><a href="#ug-tab61" data-tab="ug-tab24">Transportation <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab22" data-tab="ug-tab25">Education and Research <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>
                        <li><a href="#ug-tab23" data-tab="ug-tab26">Governanace and Digitalization <i
                                    class="fa-solid fa-arrow-right-long  "></i></a></li>

                    </ul>
                </div>


                <div class="right course-tabs-content" id="ug-tab20">

                    <div class="research-box ">
                        <div class="heading"><Span>Settings and Infrastructure</Span> </div>

                        <iframe src="https://mits.ac.in/assets/pdf/sdg/Settings & Infrastructure.pdf" width="100%"
                            height="700" style="border:none;"></iframe>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab21">

                    <div class="research-box ">
                        <div class="heading"><Span>Energy and Climate Change</Span> </div>

                        <iframe src="https://mits.ac.in/assets/pdf/sdg/Energy & Climate.pdf" width="100%" height="700"
                            style="border:none;"></iframe>
                    </div>
                </div>
                <div class="right course-tabs-content" id="ug-tab22">

                    <div class="research-box ">
                        <div class="heading"><Span>Waste</Span> </div>
                        <iframe src="https://mits.ac.in/assets/pdf/sdg/Waste.pdf" width="100%" height="700"
                            style="border:none;"></iframe>
                    </div>
                </div>
                <div class="right course-tabs-content" id="ug-tab23">

                    <div class="research-box ">
                        <div class="heading"><Span>Water</Span> </div>

                        <iframe src="https://mits.ac.in/assets/pdf/sdg/Water.pdf" width="100%" height="700"
                            style="border:none;"></iframe>
                    </div>
                </div>

                <div class="right course-tabs-content" id="ug-tab24">

                    <div class="research-box ">
                        <div class="heading"><Span>Transportation</Span> </div>

                        <iframe src="https://mits.ac.in/assets/pdf/sdg/Transportation-TR.pdf" width="100%" height="700"
                            style="border:none;"></iframe>
                    </div>
                </div>
                <div class="right course-tabs-content" id="ug-tab25">

                    <div class="research-box ">
                        <div class="heading"><Span>Education and Research</Span> </div>
                        <iframe src="https://mits.ac.in/assets/pdf/sdg/Education and Research.pdf" width="100%" height="700"
                            style="border:none;"></iframe>
                    </div>
                </div>
                <div class="right course-tabs-content" id="ug-tab26">

                    <div class="research-box ">
                        <div class="heading"><Span>Governanace and Digitalization</Span> </div>
                        <iframe src="https://mits.ac.in/assets/pdf/sdg/Governance & Digitalisation.pdf" width="100%"
                            height="700" style="border:none;"></iframe>
                    </div>
                </div>






@endsection