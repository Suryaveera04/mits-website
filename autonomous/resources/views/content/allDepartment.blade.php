 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>All Departments </h1>
</div>
<div class="all-department-section">
    <div class="container">
        <div class="popular-course derpartment-list">
            <div class="">
                <!--<div class="heading text-center">-->
                <!--   All Department Section-->
                <!--</div>-->
                <ul class="d-flex flex-wrap">
                   
                    @foreach($department as $data)
                    <li>
                        <a href="department/{{$data->id}}" class="">
                        <div class="course-img">
                            <img src="{{ $data->icone ? asset('public/uploads/'.$data->icone) : '' }}" alt="">
                        </div> 
                        <div class="course-txt">
                           <h3>{{$data->mainTitle}}</h3>
                           <!-- <span class="more-btn">Read More  <i class="fa fa-long-arrow-right" aria-hidden="true"></i></span> -->
                        </div>
                        </a>
                    </li>
                    @endforeach
                 </ul>
            </div>
        </div> 
    </div>  
   <div class="become-insturctor home-join-sec" style="background-image: url('https://mits.ac.in/public/uploads/homepage/ec95ada1c1cf97172749917491f62955.jpg">
        <div class="container flex">
            <div class="cont-left">
                <h3>Like to become an instructor?</h3>
                <div class="text">
                    <p></p><p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p><p></p>
                </div>
                
            </div>
            <div class="cont-right">
            <a href="#">GET STRATED NOW</a>
            </div>  
        </div>
    </div>
</div>
 

@endsection 
