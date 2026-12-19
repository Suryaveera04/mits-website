@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Administration</h1>
    </div>

    <div class="admin-sec">
        <div class="container">
            <div class="heading">{{$administrationContent->heading}}</div>
            <div class="text">{!! $administrationContent->content !!} </div>
            <!--<div class="heading">{{$administrationContent->headingSecond}}</div>-->
            <!--<div class="text">{!! $administrationContent->contentSecond !!} </div>-->

            <div class="faculty-table">
                <table>
                    <tr>
                        <th>S.No</th>
                        <th>Name Of The Employee</th>
                        <th>Designation</th>
                    </tr>
                    <!-- <tr>
                                                            <td>1</td>
                                                            <td>Dr. C. Yuvaraj</td>
                                                            <td>Vice Chancellor (I/c)</td>
                                                        </tr> -->

                    <tr>
                        <td>1</td>
                        <td>Dr. P. Ramanathan</td>
                        <td>Principal</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Dr. C. Kamal Basha</td>
                        <td>Vice Principal (Administration)</td>
                    </tr>


                    <!-- <tr>
                                                                        <td>4</td>
                                                                        <td>Dr. R. Kalpana</td>
                                                                        <td>Vice Principal (PG Programmes)</td>
                                                                        </tr> -->

                    <!-- <tr>
                                <td>3</td>
                                <td>Dr. Sremmant Basu</td>
                                <td>Dean (Administration, International Relations &amp; UGC-Affairs)</td>
                            </tr> -->

                    <tr>
                        <td>3</td>
                        <td>Dr. M. Chandra Sekhar</td>
                        <td>Controller of Examinations</td>
                    </tr>


                    <!-- <tr>
                                                            <td>5</td>
                                                            <td>Dr. Dipankar Roy</td>
                                                            <td>Dean - School of Engineering</td>
                                                        </tr>

                                                        <tr>
                                                            <td>6</td>
                                                            <td>Dr. Bhanu Sree Reddy</td>
                                                            <td>Dean - School of Management </td>
                                                        </tr>

                                                        <tr>
                                                            <td>7</td>
                                                            <td>Dr. D. Pradeep Kumar</td>
                                                            <td>Registrar (I/c)</td>
                                                        </tr>

                                                        <tr>
                                                            <td>8</td>
                                                            <td>Mrs. M. Prathibha</td>
                                                            <td>Additional Registrar</td>
                                                        </tr>
                                                        <tr>
                                                            <td>9</td>
                                                            <td>Dr. P. Athahar</td>
                                                            <td>Senior Manager – Student Affairs </td>
                                                        </tr> -->
                </table>
            </div>

            <!--               
                                                                                                                                <div class="faculty-table">
                                                                                                                                    <table>
                                                                                                                                        <tr>
                                                                                                                                          <th>S.No</th>
                                                                                                                                          <th>Name Of The Employee</th>
                                                                                                                                          <th>Designation</th>
                                                                                                                                        </tr>
                                                                                                                                        @foreach($administrationStaff as $data)
                                                                                                                                        <tr>
                                                                                                                                          <td>{{$data->id}}</td>
                                                                                                                                          <td>{{$data->heading}}</td>
                                                                                                                                          <td>{{$data->designation}}</td>
                                                                                                                                        </tr>
                                                                                                                                        @endforeach
                                                                                                                                    </table>                
                                                                                                                                </div> -->

            <div class="publication-list mb-4">

                <ul>


                    <li>

                        <a href="https://mits.ac.in/assets/pdf/admin/UGC-DELEGATION OF ADMINISTRATIVE POWERS.pdf"
                            target="_blank">

                            <span><b>DELEGATION OF ADMINISTRATIVE POWERS</b></span>

                        </a>

                    </li>

                </ul>

            </div>

            <div class="heading pt-5">Accounts</div>
            <div class="text">
                Collection of fees from students and remittances in respective banks. Preparation and payment of salaries.
                Maintenance of various cash books, remittances of service bills. Preparation of balance sheets for every
                financial year.
            </div>
            <div class="publication-list">
                <ul>
                    @foreach($administrationAccount as $data)
                        <li><a href="{{ $data->pdfFile ? asset('public/uploads/' . $data->pdfFile) : '' }}"
                                targe="_blank">{{$data->heading}}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection