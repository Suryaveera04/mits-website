 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Careers</h1>
</div>
   <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start" id="library-tabs">               
                    <li>
                        <a href="#tab-1" class="active" data-tab="tab-1">Careers</a>
                    </li>
                    <li>
                        <a href="mits-positions-offered" target="_blank"> Positions Offered </a>
                    </li>
                    <li>
                        <a href="#tab-3" data-tab="tab-3">International Faculty</a>
                    </li>
                    <li>
                        <a href="#tab-4" data-tab="tab-4">Visiting Faculty </a>
                    </li> 
                    <li>
                        <a href="#tab-5" data-tab="tab-5">JRF</a>
                    </li>
                    <li>
                        <a href="#tab-6" data-tab="tab-6">Benefits</a>
                    </li> 
                       <li>
                        <a href="#tab-6" data-tab="tab-6">Apply</a>
                    </li> 
                       <li>
                        <a href="#tab-6" data-tab="tab-6">Press Release</a>
                    </li> 
                      <li>
                        <a href="#tab-6" data-tab="tab-6">HR Consultancy</a>
                    </li>
                     <li>
                        <a href="#tab-6" data-tab="tab-6">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

<div class="join-team">
    <div class="container">
        <div class="heading text-center">
            Join <span>MITS Team</span> 
        </div>
        <div class="text text-center">
            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
        </div>
        <ul class="join-team-ul d-flex justify-content-around">
            <li>
                <div class="jt-img">
                    <img src="images/course-img.jpg" alt="">
                    <a href="#" class="hover-blue transition">View Job Openings</a>
                </div>
                <h2>Faculty Positions</h2>
            </li>
            <li>
                <div class="jt-img">
                    <img src="images/course-img.jpg" alt="">
                    <a href="#" class="hover-blue transition">View Job Openings</a>
                </div>
                <h2>Assistant Librarian</h2>
            </li>
            <li>
                <div class="jt-img">
                    <img src="images/course-img.jpg" alt="">
                    <a href="#" class="hover-blue transition">View Job Openings</a>
                </div>
                <h2>Non-Academic Staff</h2>
            </li>
        </ul>
        <div class="text-center curop-btn">
            <a href="#" class="hover-blue transition">View current openings</a>
        </div>
        
    </div>
</div>
<div class="what-do">
        <div class="container">
            <div class="txtwhatdo">
                <div class="heading">
                    What We <span>Do here ?</span> 
                </div>
                <ul>
                    <li class="d-flex flex-start">
                        <div class="imgw">
                            <img src="images/digi-art.png" alt="">
                        </div>
                        <div class="txtt-w">
                            <h3>Digital Art &amp; 3D Model </h3>
                            <div class="text">Lorem ipsums dolors sit amet consectetur adipiselo elit sed do eiused tempor the incididunt.</div>
                        </div>
                    </li>
                    <li class="d-flex flex-start">
                        <div class="imgw">
                            <img src="images/digi-art.png" alt="">
                        </div>
                        <div class="txtt-w">
                            <h3>Digital Art &amp; 3D Model </h3>
                            <div class="text">Lorem ipsums dolors sit amet consectetur adipiselo elit sed do eiused tempor the incididunt.</div>
                        </div>
                    </li>
                    <li class="d-flex flex-start">
                        <div class="imgw">
                            <img src="images/digi-art.png" alt="">
                        </div>
                        <div class="txtt-w">
                            <h3>Digital Art &amp; 3D Model </h3>
                            <div class="text">Lorem ipsums dolors sit amet consectetur adipiselo elit sed do eiused tempor the incididunt.</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="why-mits">
        <div class="container">
            <div class="heading text-center">
                Why <span>MITS</span> 
            </div>
            <ul class="d-flex flex-start">
                <li>
                    <div class="icon">
                        <img src="images/red-icon.png" alt="">
                    </div>
                    <h4>EXCELLENT ACADEMICS INFRASTRUCTURE</h4>
                    <div class="text text-center">Lorem ipsum dolor sit amet mollis felis dapibus arcur donec viverra phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et. Ac penatibus aenean laoreet Pede enim nunc ultricies quis rhoncus.</div>
                </li>
                <li>
                    <div class="icon">
                        <img src="images/red-icon.png" alt="">
                    </div>
                    <h4>EXCELLENT ACADEMICS INFRASTRUCTURE</h4>
                    <div class="text text-center">Lorem ipsum dolor sit amet mollis felis dapibus arcur donec viverra phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et. Ac penatibus aenean laoreet Pede enim nunc ultricies quis rhoncus.</div>
                </li>
                <li>
                    <div class="icon">
                        <img src="images/red-icon.png" alt="">
                    </div>
                    <h4>EXCELLENT ACADEMICS INFRASTRUCTURE</h4>
                    <div class="text text-center">Lorem ipsum dolor sit amet mollis felis dapibus arcur donec viverra phasellus eget. Etiam maecenas vel vici quis dictum rutrum nec nisi et. Ac penatibus aenean laoreet Pede enim nunc ultricies quis rhoncus.</div>
                </li>
            </ul>
        </div>
    </div>

@endsection 
