@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="http://localhost/mits/images/inner-banner.jpg" alt="">
        <h1>{{$placeststus['heading}}</h1>
    </div>

   
    <div class="placement-sec">
        <div class="container">
            <div class="faculty-table">
                <table  class="table-striped">									 
                    <tr>
                        <th>COMPANY/BRANCH</th>
                        <th >ECE</th>
                        <th >CSE</th>
                        <th >EEE</th>
                        <th >MECH</th>
                        <th >BT</th>
                        <th >MCA</th>
                        <th >MBA</th>
                        <th>TOTAL</th>
                    </tr>  
                    
                    @foreach($placedata as $data)

                   
                  <tr>
<td>{{$data->heading}}</td>
<td>{{$data->eceCount}}</td>
<td>{{$data->cseCount}}</td>
<td>{{$data->eeeCount}}</td>
<td>{{$data->mechCount}}</td>
<td>{{$data->btCount}}</td>
<td>{{$data->mcaCount}}</td>
<td>{{$data->mbaCount}}</td>
<td>{{ App\Helpers\Helper::placementCompanyTotal($data->id) }}</td>
</tr>
<tr>
@endforeach

                </table>
            </div>
        </div>
    </div>
@endsection 
