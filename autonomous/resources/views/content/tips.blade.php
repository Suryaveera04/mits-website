@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="{{ $tips->bannerImage ? asset('public/uploads/'.$tips->bannerImage) : '' }}" alt="">
    <h1>{{$tips->titleBanner}}</h1>
</div>
<div class="cse-section py-5">
    <div class="container">
        <div class="rearch-flex">
            <div class="left">
                <div class="heading mb-4">Important <span>Links</span></div>
                <ul>
                    
                    @foreach($implink as $data)
                   
                       @if(isset($data))
                    <li><a href="{{$data['url']}}">{!! $data['title'] !!} <i class="fa-solid fa-arrow-right-long"></i></a></li>
                    @endif
                    @endforeach
                </ul>
                <div class="heading mt-3 mb-4">Achievements</div>
                <ul>
                   
                @foreach($achivment as $data)
                     @if(isset($data))
                <li><a href="{{$data['url']}}">{{$data['title']}} <i class="fa-solid fa-arrow-right-long"></i></a></li>
                @endif
                @endforeach
                </ul>
            </div>
            <div class="right">
                <h4><em>{{$tips->slogan}}</em></h4>
        <div class="heading">{{$tips->title}}</div>
        <div class="program-list">
            <ul>
                @foreach($linklist as $data)
              @if(isset($data))
                <li><a href="{!! $data['url'] !!}"></a>{!! $data['url'] !!}</li>
                 @endif
                @endforeach
            </ul>
            </div>
        </div>
        
        </div>
    </div>
</div>

@endsection 
