 @extends('layouts.app')
@section('content')

<style>
body {font-family: Arial, Helvetica, sans-serif;}

/* The Modal (background) */
.modal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  width: 80%;
}

/* The Close Button */
.close {
  color: #aaaaaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
</style>
<!-- HTML Content Add-->
<div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Research</h1>
    </div>
    <div class="ex-center">
        <div class="container">
            <div class="submenu border-bottom pb-3">        
                <ul class="d-flex flex-start">               
                    <li>
                        <a href="#">Home</a>
                    </li>
                    <!--<li>-->
                    <!--    <a href="#">UG Programmes</a>-->
                    <!--</li>-->
                    <!--<li>-->
                    <!--    <a href="#">PG Programmes</a>-->
                    <!--</li>-->
                    <li>
                        <a href="#">Contact Us</a>
                    </li>            
                </ul>
            </div>
        </div>
    </div>
    <div class="rearch-section">
        <div class="container">
            <div class="rearch-flex">
                <div class="left">
                    <div class="heading">Important <span>Links</span></div>
                    <ul>
                        <li><a href="#">Sanctioned Research Projects <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">Patents <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="{{url('design')}}">Designs <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">Research Publications <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="{{url('research-publication')}}">Research Facilities <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="{{url('book-publication')}}">Book Publications <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">Funded programs-organized <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">Publication Incentive Policy <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">SCI-Journal List <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="{{url('ugc-list-of-journals')}}">UGC List of Journals <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">R&D Univ.circulars <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="{{url('mits-benefits')}}">MITS-Benefits <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">Funding Agencies <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#myBtn">Scientific Sites <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="{{url('tips')}}">Writing Tips for  Projects <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="#">SHARP Program <i class="fa-solid fa-arrow-right-long"></i></a></li>
                        <li><a href="{{url('code-of-ethics')}}">Code of Ethics <i class="fa-solid fa-arrow-right-long"></i></a></li>
                    </ul>
                </div>
                <div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content">
    <span class="close">&times;</span>
    <p>Some text in the Modal..</p>
  </div>

</div>
                
                <div class="right">
                    <div class="download-btn"><a href="images/request-letter-for-plagiarism-verification-certificate.pdf" target="_blank">Download Request Letter for Plagiarism Verification Certificate</a></div>
                        <div class="research-box"> 
                            <div class="heading">Research & Development</div>
                             <p class="para">“Research & Development Cell established at MITS promotes research, innovations, 
                                consultancy activities and also facilitates the protection of Intellectual Property 
                                (IP) thus generated at MITS.”</p>
                           <div class="research-contact">
                                <div class="contact-subheding">Contact</div>
                                <div class="details">
                                    <p><span>Dr. Remashan Kariyadan</span> Dean - Research & Development</p> 
                                    <ul>
                                        <li class="d-flex flex-start border-bottom">
                                            <i class="fa-solid fa-location-dot"></i>
                                            <p><span>Addres :</span>Madanapalle Institute of Technology & Science
                                        Post Box No: 14, Kadiri Road, Angallu Madanapalle-517325, Andhra Pradesh</p>
                                        </li>
                                        <li class="d-flex flex-start border-bottom">
                                            <i class="fa-solid fa-phone"></i>
                                            <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                        </li>
                                        <li class="d-flex flex-start">
                                            <i class="fa-solid fa-envelope"></i>
                                            <p><span>E Mail :</span>adresearch@mits.ac.in</p>
                                        </li>
                                    </ul>                                                
                                </div>
                            </div>
                        </div>
                        <div class="research-box">
                            <div class="heading">Recognised Research Center</div>
                            <p class="para">“MITS- Where your work wins Recognition and Reward as well”</p>
                            <p>Approval for a college to establish a Ph.D. Research Centre denotes excellence in academic 
                            pursuits. MITS has been recognized as a research centre (First college in the Rayalaseema region)
                            for Doctoral programme admissions allotted by University.</p>    
                            <div class="research-contact">
                                <div class="contact-subheding">Enrolled Research Scholar's List</div>
                                <div class="details">
                                    <p>Admitted students of the Ph.D. Programme will be paid Rs.18,000/- p.m. for engineering disciplines and Rs.10,000/- p.m. for management discipline up to a period of three years.</p>
                                </div>
                            </div>
                        </div>
                        <div class="research-box">
                            <div class="research-contact">
                                <div class="contact-subheding">Contact</div>
                                <div class="details">
                                    <p><span>Dr. Remashan Kariyadan</span> Dean - Research & Development</p>  
                                    <ul>
                                        <li class="d-flex flex-start border-bottom">
                                            <i class="fa-solid fa-location-dot"></i>
                                            <p><span>Addres :</span>Madanapalle Institute of Technology & Science
                                        Post Box No: 14, Kadiri Road, Angallu Madanapalle-517325, Andhra Pradesh</p>
                                        </li>
                                        <li class="d-flex flex-start border-bottom">
                                            <i class="fa-solid fa-phone"></i>
                                            <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                        </li>
                                        <li class="d-flex flex-start">
                                            <i class="fa-solid fa-envelope"></i>
                                            <p><span>E Mail :</span>adresearch@mits.ac.in</p>
                                        </li>
                                    </ul>  
                                </div>
                            </div>
                            <div class="research-contact">
                                <div class="details">
                                    <p><span>Mrs. A. Komala</span> Research Officer</p>  
                                    <ul>
                                        <li class="d-flex flex-start border-bottom">
                                            <i class="fa-solid fa-location-dot"></i>
                                            <p><span>Addres :</span>Madanapalle Institute of Technology & Science
                                        Post Box No: 14, Kadiri Road, Angallu Madanapalle-517325, Andhra Pradesh</p>
                                        </li>
                                        <li class="d-flex flex-start border-bottom">
                                            <i class="fa-solid fa-phone"></i>
                                            <p><span>Phone :</span>+91-8571-280255; 280706</p>
                                        </li>
                                        <li class="d-flex flex-start">
                                            <i class="fa-solid fa-envelope"></i>
                                            <p><span>E Mail :</span>adresearch@mits.ac.in</p>
                                        </li>
                                    </ul>  
                                </div>
                            </div>
                        </div>             
                </div>
            </div>
        </div>
        
    </div>
    <div class="become-insturctor">
        <div class="container flex">
            <div class="cont-left">
                <h3>Like to become an instructor?</h3>
                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p>
            </div>
            <div class="cont-right">
              <a href="#">GET STRATED NOW</a>
            </div>  
        </div>
    </div>


@endsection 
<script>
// Get the modal
var modal = document.getElementById("myModal");

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 
btn.onclick = function() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
