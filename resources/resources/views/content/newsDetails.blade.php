 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
    <img src="https://mits.ac.in/images/inner-banner.jpg" alt="">
    <h1>Latest News</h1>
</div>
<div class="cell-section digital-news">
    <div class="container">
        <div class="dce-flex">
            <div class="left">
                <div class="ista-image">
                    <img src="{{$news->image ? asset('public/uploads/'.$news->image) : '' }}">
                </div>
                <div class="news-head-content">
                    <div class="heading">{{$news->heading}}</div>
                    <ul>
                        <li><i class="fa fa-calendar" aria-hidden="true"></i> <span>{{$news->newsDate}}</span>  </li>
                        <!--<li><i class="fa fa-clock-o" aria-hidden="true"></i> <span>8:00am - 5:00pm</span>  </li>-->
                        <li><i class="fa fa-map-marker" aria-hidden="true"></i> <span>{{$news->newsAuthor}}</span>  </li>
                        
                        
                    </ul>
                </div>
                <div class="text">
                    {!! $news->content !!}
                    </div>
                
            </div>
            <div class="dce-right">
                <h2 class="bg-red">Categories</h2>
                <div class="boxr">
                    <ul>
                      <li class="d-flex flex-start"> Category Name 1</li>
                       <li class="d-flex flex-start"> Category Name 2</li>
                        <li class="d-flex flex-start"> Category Name 3</li>
                         <li class="d-flex flex-start"> Category Name 4</li>
                          <li class="d-flex flex-start"> Category Name 5</li>
                    </ul>
                </div>
                <h2  class="bg-red">Recent News & Events</h2>
                <div class="boxr boxrone">
                     <ul>
                        @foreach($latestNews as $data)
                         <li class="d-flex flex-start"> 
                            <div class="left">
                                <img src="{{$data->image ? asset('public/uploads/'.$data->image) : '' }}">
                            </div>
                            <div class="right">
                                <p class="dec-recnt">{{$data->heading}}</p>
                                {!! Str::limit($data->content, 100) !!}
                             
                            </div>
                         </li>
                        
                         @endforeach
                     </ul>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection 
