 @extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Conact Us</h1>
</div>
<div class="contact-section">
    <div class="container">
        <div class="contact-flex">
            <div class="left">
                <div class="heading">Leave Us A <span>Message</span></div>
                <div class="text">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's 
                standard dummy text ever since the 1500s, when an unknown printer took a galley </div>
                <ul>
                    <li>
                        <div class="icons">
                            <img src="images/add-icon.png">
                        </div>
                        <div class="desc">
                            <span>Address</span>
                            Madanapalle Institute of Technology & Science
                            Post Box No: 14, Kadiri Road
                            Angallu (V), Madanapalle-517325
                            Chittoor District, Andhra Pradesh, India
                        </div>
                    </li>
                     <li>
                         <div class="icons">
                            <img src="images/call-icon.png">
                        </div>
                        <div class="desc">
                            <span>Phone :</span>
                             +91-8571-280255; 280706
                        </div>
                    </li>
                     <li>
                        <div class="icons">
                            <img src="images/emails.png">
                        </div>
                        <div class="desc">
                            <span>Email Address</span>
                           admission@mits.com
                        </div>
                    </li>
                </ul>
            </div>
            <div class="right">
                <form>
                    <ul>
                        <li>
                            <input type="text" placeholder="Your Name">
                        </li>
                        <li>
                            <input type="text" placeholder="Your Email">
                        </li>
                        <li>
                            <input type="text" placeholder="Subject">
                        </li>
                        <li>
                            <textarea type="text" placeholder="Message"></textarea>
                        </li>
                    </ul>
                    <button type="submit" class="btn-submit">submit Now</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="contact-map">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3877.462369361941!2d78.4763500146931!3d13.629614790426658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bb2677c83886ad7%3A0xad73159e2bddda33!2sMadanapalle%20institute%20of%20technology%20and%20Science!5e0!3m2!1sen!2sin!4v1659684412452!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

@endsection 
