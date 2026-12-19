 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
        <img src="https://mits.ac.in/images/inner-banner.jpg" alt="">
        <h1>Research Projects</h1>
    </div>
    <div class="cse-section py-4 pb-5">
        <div class="container">
            <div class="heading mb-4">
                Research <span>{{$year}}</span>
            </div>
            <div class="interview-video">
                <h4 class="text-center">Research Project Grants Received in {{$year}}</h4>
            </div>
             @foreach($yearAgency as $key)
             @if($yearAgency)
            <div class="faculty-table">
                <div class="subheading mb-3"></div>
            <p><b>Funding Agency : {{$key}}</b></p>
            
            <table>

<thead>
<tr>
<th>S.No</th>
<th>Name of the Principal Investigator</th>
<th>Department</th>
<th>Sanctioned Letter Number with date</th>
<th>Project Title</th>
<th>Duration of the Project</th>
<th>Total Sanctioned Amount</th>
<th>Status of the Projects</th>
</tr>
</thead>
<?php $sum_tot_Price = 0 ?>
  <?php $i=1; ?>
 @foreach($project as $newData) 
@if($project)
@if($newData->funding_agency == $key)
@php
$int = intval(preg_replace('/[^0-9]+/', '', $newData->amount), 10);
  $sum = $sum_tot_Price += $int 
@endphp


<tbody>
  
<tr>
<td><?php echo $i;?></td>
<td>{{$newData->principal}}</td>
<td>{{$newData->department}}</td>
<td>{{$newData->sanctioned_number}}Date-{{$newData->date}}</td>
<td>{{$newData->title}}</td>

<td>{{$newData->duration}}</td>
<td>{{$newData->amount}}</td>
<td>{{$newData->project_status}}</td>
   <tr>
<td colspan="8" style="text-align: center;"><strong>Total Amount Rs. <?php

setlocale(LC_MONETARY, 'en_IN');
echo money_format('%!i', $sum);
?>/-</strong></td>
</tr> 
<?php $i++;?>
</tbody>
@endif
@endif
@endforeach

</table>
    
 </div>
@endif

@endforeach



 @foreach($departmentAgency as $key)
             @if($departmentAgency)
            <div class="faculty-table">
                <div class="subheading mb-3"></div>
            <p><b>Funding Agency : {{$key}}</b></p>
            
            <table>

<thead>
<tr>
<th>S.No</th>
<th>Name of the Principal Investigator</th>
<th>Department</th>
<th>Sanctioned Letter Number with date</th>
<th>Project Title</th>
<th>Duration of the Project</th>
<th>Total Sanctioned Amount</th>
<th>Status of the Projects</th>
</tr>
</thead>
<?php $sum_tot_Price = 0 ?>
  <?php $i=1; ?>
@foreach($projectDepartment as $newData)
@if($projectDepartment)
@if($newData->funding_agency == $key)
@php
$int1 = intval(preg_replace('/[^0-9]+/', '', $newData->amount), 10);
  $sum1 = $sum_tot_Price += $int1 
@endphp
<tbody>
<tr>
<td><?php echo $i;?></td>
<td>{{$newData->principal}}</td>
<td>{{$newData->department}}</td>
<td>{{$newData->sanctioned_number}}Date-{{$newData->date}}</td>
<td>{{$newData->title}}</td>

<td>{{$newData->duration}}</td>
<td>{{$newData->amount}}</td>
<td>{{$newData->project_status}}</td>
</tr>
<?php $i++;?>
</tbody>
@endif
@endif
@endforeach

</table>
     <tr>
<td  colspan="8"><strong>Total Amount Rs. <?php

setlocale(LC_MONETARY, 'en_IN');
echo money_format('%!i', $sum1);
?>/-</strong></td>
</tr>    

 </div>
@endif

@endforeach

 

</table>
            
 </div>










        </div>
    </div>


@endsection 
