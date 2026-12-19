 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1> Sanctioned Research Projects</h1>
</div>
<style>
    .Sanctioned h3 {
        padding: 40px 0px 0px; 
    }
    .Sanctioned-hor a {
        margin: 10px 10px 0px 0px;
    }
    .Sanctioned-ver {
        margin-top: 40px;
    }
    .Sanctioned-ver li{
    width:30%;
    }
    .Sanctioned .heading{
        margin-bottom:40px;
    }
</style>
<div class="cse-section reserach-section Sanctioned">
    <div class="container">
        <div class="heading"> Sanctioned Research Projects</div>
         <a href="https://mits.ac.in/assets/pdf/research/SPONSERED%20RESEARCH%20PROJECTS%20FROM%20INCEPTION.pdf" class="red-bg-btn" target="_blank">Sponsored Research Projects</a>
        <h3>Year Wise</h3>
         <div class="d-flex flex-wrap Sanctioned-hor">
             @php
sort($year);

$arrlength = count($year);
@endphp


            
            
            @for($x = 0; $x < $arrlength; $x++) 
  
  <a href="researchproject/{{$year[$x]}}" class="red-bg-btn" >{{$year[$x]}}</a>

@endfor
             
        </div>
        <h3> Department wise</h3>
       
                <div class="d-flex flex-wrap Sanctioned-hor">
             @foreach($projectDepartment as $data)
             <a href="researchproject/{{$data->department}}" class="red-bg-btn" >{{$data->department}}</a>
             
             @endforeach
             
        </div>
           
    </div>
</div>


@endsection 
