 @extends('layouts.app2')
@section('content')
<div class="mba-page">
    <div class="inner-banner">
         <img src="{{url('/images/inner-banner.jpg')}}" alt="">
         <h1>Journal Archive</h1>
    </div>
    
    <section class="py-4">
        <div class="container">
            <div class="">
                <div class="">
                    <div class="publication-list">
                        <ul>
                            <li><a href="{{ $data2->pdfFile ? asset('public/uploads/'.$data2->pdfFile) : '' }}"><span><b>{{$data2->title}}</b></span>
                            <p>{{$data2->desp}}</p></a>
                            </li>
                        </ul>
                    </div>
                    <div class="download-btn mt-4"><a href="#" target="_blank" class="main-btn2">Contents of MIJBR</a></div>
                    
                    
                    @foreach($data as $subdata)
                    <div class="heading mb-3 mt-3">{{$subdata->subtab_name}}</div>
                    <div class="publication-list">
                        <ul>
                            @foreach($data1 as $pdf)
                            @if($subdata->id == $pdf->category_id)
                            <li><a href="{{$pdf->pdfFile ? asset('public/uploads/'.$pdf->pdfFile) : '' }}">
                                <span><b>{{$pdf->title}}</b></span>
                                <p>{{$pdf->desp}}</p>
                            </a></li>
                            @endif
                           @endforeach
                        </ul>
                    </div>
                   @endforeach 
                   
                </div>
            </div>
        </div>
    </section>

</div>
@endsection