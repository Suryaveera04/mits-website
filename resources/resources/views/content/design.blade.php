@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Designs</h1>
    </div>
    <div class="cse-section py-4 pb-5">
        <div class="container">
            <div class="heading mb-4">List of  <span>Designs</span></div>
            <div class="faculty-table">
            <table>
                <tr>
                <th>S.No</th>
                <!-- <th>Application. No.</th> -->
                <th>Name of the Applicant</th>
                <th>Date of Filing</th>
                <th>Design Name</th>
                </tr>

                @foreach($design as $data)
                <tr>
                <td>{{ $no++ }}</td>
                <td>{{$data->id}}</td>
                <td>{{$data->applicantName}}</td>
                <td>{{$data->dof}}</td>
                <td>{{$data->designName}}</td>
                </tr>
               @endforeach
               
               
            </table>
            </div>
        </div>
    </div>


@endsection 
