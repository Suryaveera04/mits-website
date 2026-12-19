@extends('layouts.app1')
@section('content')




    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>Contact Us</h1>
    </div>
    <div class="contact-section">
        <div class="container">
            <div class="contact-flex">
                <div class="left">
                    <div class="heading">{{$contactUs[0]->title}}</div>
                    <div class="text">{{$contactUs[0]->leftContent}} </div>
                    <ul>
                        <li>
                            <div class="icons">
                                <img src="images/add-icon.png">
                            </div>
                            <div class="desc">
                                <span>Address</span>
                                {!! $contactUs[0]->address !!}
                            </div>
                        </li>
                        <li>
                            <div class="icons">
                                <img src="images/call-icon.png">
                            </div>
                            <div class="desc">
                                <span>Phone :</span>
                                {{$contactUs[0]->phone}}
                            </div>
                        </li>
                        <li>
                            <div class="icons">
                                <img src="images/whatsapp-icon.png" alt="WhatsApp">
                            </div>
                            <div class="desc">
                                <span>WhatsApp :</span>
                                +91 7330803555
                            </div>
                        </li>
                        <li>
                            <div class="icons">
                                <img src="images/emails.png">
                            </div>
                            <div class="desc">
                                <span>Email Address</span>
                                {{$contactUs[0]->email}}
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="right">
                    <form class="" action="{{url('/contactform')}}" method="POST" onsubmit="return submitUserForm();"
                        enctype="multipart/form-data">
                        @csrf
                        @if(Session::has('msg'))
                            {{Session::get('msg')}}
                        @endif
                        <ul>
                            <li>
                                <input type="text" name="name" placeholder="Your Name" required>
                            </li>
                            <li>
                                <input type="text" name="email" placeholder="Your Email" required>
                            </li>
                            <li>
                                <input type="text" name="subject" placeholder="Subject">
                            </li>
                            <li>
                                <textarea type="text" name="message" placeholder="Message"></textarea>
                            </li>

                            @if(config('services.recaptcha.key'))
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <div class="g-recaptcha" data-sitekey="{{config('services.recaptcha.key')}}"
                                            data-callback="verifyCaptcha" required>
                                        </div>
                                        <div id="g-recaptcha-error"></div>
                                    </div>
                                </div>
                            @endif
                        </ul>

                        <button type="submit" id="submitbutton" class="btn-submit">submit Now</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="contact-map">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3877.462369361941!2d78.4763500146931!3d13.629614790426658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bb2677c83886ad7%3A0xad73159e2bddda33!2sMadanapalle%20institute%20of%20technology%20and%20Science!5e0!3m2!1sen!2sin!4v1659684412452!5m2!1sen!2sin"
            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

@endsection
@section('scripts')
    <script>
        var recaptcha_response = '';
        function submitUserForm() {
            if (recaptcha_response.length == 0) {
                document.getElementById('g-recaptcha-error').innerHTML = '<span style="color:red;">This field is required.</span>';
                return false;
            }
            return true;

        }
        function verifyCaptcha(token) {
            recaptcha_response = token;
            document.getElementById('g-recaptcha-error').innerHTML = '';
        }
    </script>

@endsection