@extends('layouts.app2')
@section('content')
  <div class="mba-page">
    <div class="inner-banner">
      <img src="images/inner-banner.jpg" alt="">
      <h1>Subscription</h1>
    </div>
    <section class="py-4">
      <div class="container">
        <div class="d-flex justify-content-between">
          <div class="heading">Subscription & Payment Mode</div>
          <div class="">
            <div class="sub-subtabs pb-2 pt-0 mb-0">

              <ul class="nav nav-tabs d-flex flex-start blue-btn" id="sub-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="guidelines-tab" data-bs-toggle="tab" data-bs-target="#tab2"
                    type="button" role="tab">
                    Subscription Fee & Payment Mode
                  </button>
                </li>
                <!-- <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="themes-tab" data-bs-toggle="tab" data-bs-target="#tab1" type="button"
                                      role="tab">
                                      Payment Mode
                                    </button>
                                  </li> -->

              </ul>

            </div>
          </div>
        </div>
        <div class="subscription-sec sub-tab-content active" id="tab2">
          <p>For Subscription please Contact us</p>
          <div class="row mb-3">
            <div class="col-md-6">
              <div class="subheading">Subscription Rates for INDIAN (In Rupees)</div>
              <div class="faculty-table">
                <table class="table">
                  <thead>
                    <th>Category</th>
                    <th>1 Year</th>
                    <th>2 Years</th>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Individuals</td>
                      <td>500</td>
                      <td>900</td>
                    </tr>
                    <tr>
                      <td>Individuals</td>
                      <td>750</td>
                      <td>1400 </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="col-md-6">
              <div class="subheading">Subscription Rates for FOREIGN (In US $)</div>
              <div class="faculty-table">
                <table class="table">
                  <thead>
                    <th>Category</th>
                    <th>1 Year</th>
                    <th>2 Years</th>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Individuals</td>
                      <td>50</td>
                      <td>90</td>
                    </tr>
                    <tr>
                      <td>Individuals</td>
                      <td>55</td>
                      <td>100</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <p>Please send subscription by demand draft or cheque's at par in Favour of Madanapalle Institute of Technology
            & Science, Madanapalle.</p>
          <div class="heading mb-3">Mailing <span>Address</span></div>
          <p>The EDITOR IN CHIEF MITS INTERNATIONAL JOURNAL OF BUSINESS RESEARCH MITS RESEARCH CENTRE,</p>
          <div class="contact-flex mba-contact-page">
            <div class="left w-100">
              <ul class="subscription-address d-flex justify-content-between">
                <li>
                  <div class="icons">
                    <img src="images/add-icon.png">
                  </div>
                  <div class="desc">
                    <span>Address</span>
                    MITS RESEARCH CENTRE,
                    MADANAPALLE INSTITUTE OF TECHNOLOGY &amp; SCIENCE,
                    MADANAPALLE–517325, INDIA
                  </div>
                </li><br><br>



                <li>
                  <div class="icons">
                    <img src="images/emails.png">
                  </div>
                  <div class="desc">
                    <span>Email</span>
                    mijbr@mits.ac.in
                  </div>
                </li>
                <li>
                  <div class="icons">
                    <img src="images/website.png">
                  </div>
                  <div class="desc">
                    <span>Website :</span>
                    www.mits.ac.in
                  </div>
                </li>
              </ul>
            </div>

          </div>

          <div class="heading">Payment <span>Mode</span></div><br>
          <p>Bank Account Name : Madanapalle Institute of Technology & Science</p>
          <p>Bank Accont No: 50200004213888</p>
          <p>IFSC Code : HDFC0002435</p>
          <p>Name of the Bank : HDFC Bank</p>
          <p>Name of the Branch : Madanapalle</p>
          <p>Address of the bank : CTM Road, Madanapalle</p>
          <p>Swift Code : HDFCINBBXXX</p>
          <div class="heading">Payment by <span>Demand Draft</span></div>
          <p>The Demand Draft is to be taken in favour of Madanapalle Institute of Technology & Science Payable at
            Madanapalle.</p>
        </div>
        <div class="sub-tab-content" id="tab2">
          <p>Bank Account Name : Madanapalle Institute of Technology & Science</p>
          <p>Bank Accont No: 50200004213888</p>
          <p>IFSC Code : HDFC0002435</p>
          <p>Name of the Bank : HDFC Bank</p>
          <p>Name of the Branch : Madanapalle</p>
          <p>Address of the bank : CTM Road, Madanapalle</p>
          <p>Swift Code : HDFCINBBXXX</p>

          <div class="heading">Payment by <span>Demand Draft</span></div>

          <p>The Demand Draft is to be taken in favour of Madanapalle Institute of Technology & Science Payable at
            Madanapalle.</p>
        </div>
      </div>
    </section>


  </div>
@endsection