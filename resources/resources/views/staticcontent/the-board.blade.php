@extends('layouts.app2')
@section('content')
    <div class="mba-page">
        <div class="inner-banner">
            <img src="images/inner-banner.jpg" alt="">
            <h1>The Board</h1>
        </div>

        <section class="py-4">
            <div class="container">
                <div class="d-flex justify-content-between">
                    <div class="">
                        <div class="sub-subtabs pb-2 pt-0 mb-0">
                            <ul class="nav nav-tabs" id="boardTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="advisory-tab" data-bs-toggle="tab"
                                        data-bs-target="#tab1" type="button" role="tab">
                                        Advisory Board
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="editorial-tab" data-bs-toggle="tab" data-bs-target="#tab2"
                                        type="button" role="tab">
                                        Editorial Board
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="reviewers-tab" data-bs-toggle="tab" data-bs-target="#tab3"
                                        type="button" role="tab">
                                        Our Reviewers
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="faculty-sec pt-0">
                    <div class="tab-content mt-3">

                        {{-- TAB 1 --}}
                        <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                            <div class="heading">Advisory <span>Board</span></div>
                            <div class="program-list">
                                <ul>
                                    <li>Prof. L. Venugopal Reddy, Former Chairman, The Andhra Pradesh State Council of
                                        Higher Education, Hyderabad, Telangana, INDIA.</li>
                                    <li>Dr. Ranjeet Nambudiri, Associate Professor, IIM, Indore, INDIA.</li>
                                    <li>Prof. Cynthia Menezes Prabhu, Professor, Dept. of Management Studies, Bangalore
                                        University, Bengaluru, Karnataka, INDIA.</li>
                                    <li>Dr. Udo Braendle, Chair, Department of Business and Economics, American University
                                        in Dubai, DUBAI.</li>
                                    <li>Dr. N. Vijaya Bhaskar Choudary, Chancellor, MITS - Deemed to be University,
                                        Madanapalle,
                                        Chittoor (Dist), AP, INDIA.</li>
                                    <li>Dr. D. Pradeep Kumar, Professor & Registrar, Department of Management Studies, MITS
                                        - Deemed to be University,
                                        Madanapalle, Chittoor (Dist), AP, INDIA.</li>
                                </ul>
                            </div>
                        </div>

                        {{-- TAB 2 --}}
                        <div class="tab-pane fade" id="tab2" role="tabpanel">
                            <div class="program-list">
                                <ul>
                                    <li>Dr. D. Pradeep Kumar, Professor & Registrar, Department of Management Studies, MITS
                                        - Deemed to be University,
                                        Madanapalle, Chittoor (Dist), AP, INDIA.</li>
                                    <li>Dr. Nagy Henrietta, Professor, Institute of Regional, Economics and Rural
                                        Development, Szent István University, Gödöllõ, HUNGARY.</li>
                                    <li>Dr. Srinivasan Pillay, Professor in International Education, Department of Public
                                        Management and Economics, Durban University of Technology, Durban, SOUTH AFRICA.
                                    </li>
                                    <li>Dr. Choon-Yin Sam, Head, Research and Planning, PSB Academy, SINGAPORE.</li>
                                    <li>Dr. P. V. Narasaiah, Professor of Commerce, Sri Venkateswara University, Tirupati,
                                        A.P., INDIA.</li>
                                    <li>Dr. R. Thulasi Ram Naidu, Professor & Head, Department of Humanities, MITS,
                                        Madanapalle, Chittoor (Dist), AP, INDIA.</li>
                                    <li>Dr Mohammed Mujahed Ali, Associate Professor, Department of Management Studies,
                                        MITS, Madanapalle, Chittoor (Dist), AP, INDIA.</li>
                                </ul>
                            </div>
                        </div>

                        {{-- TAB 3 --}}
                        <div class="tab-pane fade" id="tab3" role="tabpanel">
                            <div class="program-list">
                                <ul>
                                    <li>Dr. Nagy Henrietta, Professor, Institute of Regional Economics and Rural
                                        Development, Szent István University, Gödöllő, Hungary.</li>
                                    <li>Dr. Choon-Yin Sam, Head, Research and Planning, PSB Academy, Singapore.</li>
                                    <li>Dr. Udo Braendle, Chair, Department of Business and Economics, American University
                                        in Dubai, Dubai.</li>
                                    <li>Dr. Srinivas Karri, Asst. Professor, Dept. of Accounting & Finance, School of
                                        Business and Economics, Arba Minch University (Sawla Campus), ETHIOPIA, East Africa.
                                    </li>
                                    <li>Prof. P. V. Narasaiah, Dept. of Commerce, Sri Venkatewswara University, Tirupathi,
                                        A.P., India</li>
                                    <li>Dr. M. Rajesh, MBA, Ph.D., Associate Professor, VITBS, VIT Vellore, Vellore,
                                        Tamilnadu, India.</li>
                                    <li>Dr. A. Kranthi Kumar, Ph.D., Assistant Professor, HR and Soft Skills Division, IBS
                                        Hyderabad IFHE, Deemed-to-be- University, Dontanapalli, Shankarpalli Road,
                                        Hyderabad, Telangana, India.</li>
                                    <li>Dr. O. Chandra Sekhara Reddy, Director, S.V.Arts and Science college, West Gudur,
                                        Gudur, Nellore, A.P., India.</li>
                                    <li>Dr Shaik Masood, Associate Professor, Pendekanti Institute of Management, Hyderabad,
                                        Telangana</li>
                                    <li>Dr. G. Ravi Kumar, Associate Professor, SOB, SR University, Warangal, Telangana</li>
                                </ul>
                            </div>
                        </div>

                    </div> {{-- end tab-content --}}
                </div>
            </div>
        </section>
    </div>
@endsection