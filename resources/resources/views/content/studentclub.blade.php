 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="{{ $home->banner_image ? asset('public/uploads/'.$home->banner_image) : '' }}" alt="">
    <h1>{{$home->banner_heading}}</h1>
</div>
<section class="py-5">
    <div class="container">
        <div class="club-content text">
          {!! $home->content !!}
             <div class="sub-subtabs border-bottom pb-2 mb-3">
                <ul class="d-flex flex-start blue-btn" id="sub-tabs">
                    <li>
                        <a href="{{ $home->pdf_one ? asset('public/uploads/'.$home->pdf_one) : '' }}" target="_blank">{{$home->titleone}}</a>
                    </li>
                    <li>
                        <a href="{{ $home->pdf_two ? asset('public/uploads/'.$home->pdf_two) : '' }}" target="_blank">{{$home->titletwo}}</a>
                    </li>
                     <li>
                        <a href="{{ $home->pdf_three ? asset('public/uploads/'.$home->pdf_three) : '' }}" target="_blank">{{$home->titlethree}}</a>
                    </li>
                </ul>
            </div>
         
 @foreach($club as $data)
   <div class="heading mt-4">{{$data->title}}</div>
     {!! $data->content !!}
  <div class="publication-list">
                <ul>
                    @foreach($clubPdf as $pdf)
                    @if($pdf->pdf)
                    @if($pdf->category_id == $data->id)
                    <li>
                        <a href="{{ $pdf->pdf ? asset('public/uploads/'.$pdf->pdf) : '' }}" target="_blank">{{$pdf->pdf_title}}</a>
                    </li>
                    @endif
                   @endif
                    @if($pdf->pdf_link)
                    <li>
                        <a href="{{ $pdf->pdf_link}}" target="_blank">{{$pdf->pdf_title}}</a>
                    </li>
                    @endif
                   @endforeach
                   
                </ul>
            </div>
           @endforeach
      
        </div>
    </div>
</section>

@endsection 
