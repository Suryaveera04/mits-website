 @extends('layouts.app2')
@section('content')
<div class="mba-page">
    <div class="inner-banner">
         <img src="images/inner-banner.jpg" alt="">
         <h1>Journal Archive</h1>
    </div>
    
    <section class="py-4">
        <div class="container">
            <div class="">
                <div class="sub-subtabs pb-2 pt-0 mb-0">
                    <ul class="d-flex flex-start blue-btn" id="sub-tabs">
                        @foreach($data as $val)
                            <li><a href="{{url('journaldetails/'.$val->id)}}">{{$val->tab_name}}</a></li>
                           @endforeach
                        </ul>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection