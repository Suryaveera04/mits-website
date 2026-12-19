@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

    <div class="inner-banner">
        <img src="{{ $Criterionstat->banner_image ? asset('public/uploads/'.$Criterionstat->banner_image) : '' }}" alt="">
        <h1>{{$Criterionstat->heading}}</h1>
    </div>
    <div class="career-sec">
        <div class="container">
            <div class="faculty-table">
                <table>
                    <tr>
                      <th>Metric ID</th>
                      <th>DVV Clarifications</th>
                      <th>Download PDF</th>
                    </tr>
                    @foreach($Criterionstattable as $data)
                    <tr>
                      <td>{{$data->metriID}}</td>
                      <td>{{$data->heading}}</td>
                      <td><a href=" {{ $data->pdfFile ? asset('public/uploads/'.$data->pdfFile) : '' }}" target="_blank">Download</a></td>
                      
                     
                    </tr>
                   @endforeach
                </table>
            </div>
        </div>
    </div>

@endsection 
