 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
        <img src="{{ $program->banner_image ? asset('public/uploads/'.$program->banner_image) : '' }}" alt="">
        <h1>{{$program->banner_heading}}</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs">               
                    <li>
                        <a href="#tab-1" data-tab="tab-1" class="active">Under Graduate Programmes</a>
                    </li>
                    <li>
                        <a href="#tab-2" data-tab="tab-2">Post Graduate Programmes</a>
                    </li>    
                </ul>
            </div>
        </div>
    </div>
    <div class="library-section tabs-content active" id="tab-1">
        <div class="container">
            <div class="contents">
                <div class="library-flex">
                    <div class="left">
                        <div class="heading">{{$program->ug_heading}}</div>
                    </div>
                    <div class="right">
                        <a href="{{url('admisson')}}" class="degital-btn">Admission Details</a>
                    </div>
                </div>
              {!! $program->ug_content !!}                             
            </div>
        </div>
    </div>
    <div class="library-section tabs-content" id="tab-2">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">{{$program->pg_heading}}</div>
                </div>
                <div class="right">
                    <a href="" class="degital-btn">Admission Details</a>
                </div>
            </div>
            {!! $program->pg_content !!} 
        </div>
    </div>
    <div class="become-insturctor home-join-sec">
       <div class="container flex">
            <div class="cont-left">
                <h3>Advance your knowledge and transform the lives</h3>
                <div class="text">
                    <p></p><p>MITS creates a conducive environment for students who come with sparkling ideas, by broadening perspectives, by facilitate diligent collaboration and transform them into truly thoughtful leaders. Transform into an effective global leaders- revolutionize education, multi-disciplinary research so that to nurture an impacted society and to revitalize the lives.</p>

<p>To another century of expanding minds and leading the world forward.</p><p></p>
                </div>
                
            </div>
            <div class="cont-right">
               
            <a href="contact us">GET STRATED NOW</a>
            </div>  
        </div>
    </div>
    

@endsection 
