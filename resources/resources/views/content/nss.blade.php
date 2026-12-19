@extends('layouts.app')

@section('content')

  <!-- HTML Content Add-->

  <div class="inner-banner">

    <img src="{{ $nss->banner_image ? asset('public/uploads/' . $nss->banner_image) : '' }}" alt="">

    <h1>{{$nss->banner_heading}}</h1>

  </div>

  <div class="rearch-section py-4">

    <div class="container">

      <div class="sub-subtabs border-bottom pb-2 pt-0 mb-0">

        <ul class="d-flex flex-start blue-btn" id="sub-tabs">
          <li><a href="https://mits.ac.in/public/uploads/paars/SOP_NSS.pdf" target="_blank">SoP</a></li>

          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Year Plan 2025.pdf" target="_blank">NSS Year Plan
              2025</a></li>

          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Year Plan 2024.pdf" target="_blank">NSS Year Plan
              2024</a></li>

          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Year Plan 2023.pdf" target="_blank">NSS Year Plan
              2023</a></li>

          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Year Plan 2022.pdf" target="_blank">NSS Year Plan
              2022</a></li>


          <li><a href="https://mits.ac.in/public/uploads/paars/NSS 2021 Year Plan.pdf" target="_blank">NSS Year Plan
              2021</a></li>




          <li><a href="https://mits.ac.in/public/uploads/paars/NSS 2020 Year Plan.pdf" target="_blank">NSS Year Plan
              2020</a></li>




          <!-- <li><a href="https://mits.ac.in/public/uploads/paars/NSS Year Plan 2019.pdf" target="_blank">NSS Year Plan
             2019</a></li> -->




          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Faculty and Student Committee.pdf" target="_blank">NSS
              Faculty &amp; Student Coordinator Committee</a></li>




          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Student Volunteers List 2022-25.pdf"
              target="_blank">Student Volunteers</a></li>




          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Photo Gallery.pdf" target="_blank">Gallery</a></li>




          <!-- <li><a href="https://mits.ac.in/public/uploads/paars/pastnssevents (1).pdf" target="_blank">Past Events</a>
            </li> -->


          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Events List 2021-22.pdf" target="_blank">NSS
              MITS List of Events 2021-2022</a></li>

          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Events List 2022-23.pdf" target="_blank">NSS
              MITS List of Events 2022-2023</a></li>




          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Events List 2023-24.pdf" target="_blank">NSS
              MITS List of Events 2023-2024</a></li>

          <li><a href="https://mits.ac.in/public/uploads/paars/NSS Events List 2024-25.pdf" target="_blank">NSS
              MITS List of Events 2024-2025</a></li>

          <li><a href="https://mits.ac.in/assets/pdf/assoc/List%20events%20during%20April%202026.pdf" target="_blank">NSS
              MITS List of Events 2025-2026</a></li>









          <!-- <li><a href="ncc">NCC</a></li> -->

        </ul>

      </div>

      <!-- <div class="sub-subtabs border-bottom pb-2 pt-0 mb-0">

            <ul class="d-flex flex-start blue-btn" id="sub-tabs">

            @foreach($nssPdf as $data)

            <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"

             target="_blank">{{$data->title}}</a></li>



            @endforeach

            <li><a href="ncc">NCC</a></li>

            </ul>

            </div> -->

      <div class="row cse-section cells-section">

        <div class="dce-flex">

          <div class="left">

            <div class="">

              <div class="heading">{{$nss->title}}</div>

              {!! $nss->content !!}

              <div class="subheading py-2">Events Organized</div>

              {!! $nss->event !!}

            </div>

          </div>

          <div class="right">

            <h2 class="bg-red">Contact</h2>

            <div class="boxr">

              <h3>{!! $nss->cnt_name !!}</h3>

              <h4>{!! $nss->cnt_designation !!}</h4>

              <li class="d-flex flex-start border-bottom">

                <i class="fa-solid fa-location-dot"></i>

                <p>

                  <span>Address : </span>

                <p>Madanapalle Institute of Technology & Science</b><br>
                  Deemed to be University <br>Madanapalle-Kadiri Road <br>
                  kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India</p>

                </p>

              </li>
              <ul>
                <li class="d-flex flex-start border-bottom">

                  <i class="fa-solid fa-phone"></i>

                  <p>

                    <span>Phone : </span>
                  <p>+91-9100069516; 8571-280255; 280706 </p>

                  {{$nss->cont_phone}}

                  </p>

                </li>


                <ul>

                  <li class="d-flex flex-start">

                    <i class="fa-solid fa-envelope"></i>

                    <p>

                      <span>E Mail : </span>

                      {!! $nss->cnt_email !!}

                    </p>

                  </li>

                </ul>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

@endsection