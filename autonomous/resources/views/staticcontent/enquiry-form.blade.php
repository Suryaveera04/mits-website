 @extends('layouts.app')

@section('content')

<!-- HTML Content Add-->

<div class="inner-banner">

    <img src="images/inner-banner.jpg" alt="">

    <h1>Enquiry Form</h1>

</div>

<div class="enquiry-form-sec">

    <div class="container">

        <div class="flex">

            <div class="left">

                <form action="{{ route('form.submitForm') }}" id="enquiry-form" method="post">

                    {{ csrf_field() }}

                    @if(isset($formSuccessMessage))

                    <div class="success-message">

                        <span>{{ $formSuccessMessage; }}</span>

                    </div>

                    @endif

                    <div class="border-bottom py-2">

                        <div class="heading">MITS Admission <span>Enquiry Form</span></div>

                        <input type="hidden" name="formType" value="Enquiry Form" />

                    </div>

                    <ul>

                        <li style="position: relative;">

                            <lable>Name</lable>

                            <input type="text" name="uname" class="form-control" placeholder="Your answer">

                            <span class="error uname_error" style="display: none;color:red;font-size:10px;position:absolute;left:20px;">This field is required!</span>

                        </li>

                        <li style="position: relative;">

                            <lable>E-Mail</lable>

                            <input type="text" name="uemail" class="form-control" placeholder="Your answer">

                            <span class="error uemail_error" style="display: none;color:red;font-size:10px;position:absolute;left:20px;">This field is required!</span>

                        </li>

                        <li style="position: relative;">

                            <lable>Phone</lable>

                            <input type="text" name="uphone" class="form-control" placeholder="Your answer" maxlength="10">

                            <span class="error uphone_error" style="display: none;color:red;font-size:10px;position:absolute;left:20px;">This field is required!</span>

                        </li>

                        <li style="position: relative;">

                            <lable>Subject</lable>

                            <div class="subject-checkbox">

                                <input name="usubject" type="radio" id="checkbox1" value="Genereal Contact">

                                <label for="checkbox1">General Contact</label>

                            </div>

                            <div class="subject-checkbox">

                                <input name="usubject" type="radio" id="checkbox2" value="Admission Information">

                                <label for="checkbox2">Admission Information</label>

                            </div>

                            <div class="subject-checkbox">

                                <input name="usubject" type="radio" id="checkbox3" value="Media Information">

                                <label for="checkbox3">Media Information</label>

                            </div>

                            <span class="error usubject_error" style="display: none;color:red;font-size:10px;position:absolute;left:20px;">This field is required!</span>

                        </li>

                        <li style="position: relative;">

                            <lable>Your Message</lable>

                            <textarea name="message" placeholder="Your answer" class="form-control"></textarea>

                            <span class="error message_error" style="display: none;color:red;font-size:10px;position:absolute;left:20px;">This field is required!</span>

                        </li>

                    </ul>

                </form>

                

            </div>

            <div class="right">

                <h2 class="bg-red">Contact</h2>

                <div class="boxr">

                        <h3>For Admissions:</h3>

                        <ul>

                            <li class="d-flex flex-start">

                                <p>+91- 8712655132 </p>

                                <p>+91- 8712655134</p>

                                <p>+91- 8712655138</p>

                                </p>

                            </li>

                                <li class="d-flex flex-start">

                                <i class="fa-solid fa-envelope"></i>

                                <p>

                                    <span>E Mail :   </span>

                                    admissions@mits.ac.in

                                </p>

                            </li>

                                <li class="d-flex flex-start">

                                <i class="fa-solid fa-phone"></i>

                                <p>

                                    <span>Phone :  </span>

                                    +91-8571-280255, 280706, Extn : 102

                                </p>

                                

                                

                            </li>

                            <li class=" d-flex flex-start">

                                <i class="fa-solid fa-globe" aria-hidden="true"></i>

                                <p><span>Website:</span>  mits.ac.in</p>

                            </li>

                            <li class="d-flex flex-start border-bottom">

                                <i class="fa-solid fa-location-dot"></i>

                                <p>

                                    <span>Address : </span>

                                    Madanapalle Institute of Technology & Science<br> Deemed to be  University <br> Post Box No: 14, <br>Kadiri Road, Angallu <br>Madanapalle-517325,<br> Andhra Pradesh

                                </p>

                            </li>

                            

                        </ul>

                        <h3 class="py-3">Postal Address</h3>

                        <ul>

                            <li class="d-flex flex-start">

                                <i class="fa-solid fa-location-dot"></i>

                                <p>

                                        Madanapalle Institute of Technology & Science <br>Deemed to be  University  

                                      <br>  Post Box No: 14, Kadiri Road

                                        <br>Angallu (V), Madanapalle-517325

                                        <br>Chittoor District, Andhra Pradesh, India

                                </p>

                            </li>

                            <li>

                                <p>General Contacts</p>

                                <p>Campus: +91-8571-280255; 280706</p>

                                <p>Town Office : +91-8571-225556</p>

                                <p>FAX: 08571-280433</p>

                            </li>

                        </ul>

                    </div>

            </div>

        </div>

    </div>

</div>



@endsection 



@section('scripts')

<script>

    $(document).ready(function() {



        $('#enquiry-form').find('input[name="uphone"]').inputFilter(function(value) {

            return /^\d*$/.test(value);    // Allow digits only, using a RegExp

        },"Only digits allowed");



        $('.form-control').on('change paste keydown', function() {

            $(this).parent('li').find('.error').fadeOut();

        });



        $('input[name="usubject"]').on('change', function() {

            $(this).parent('div').parent('li').find('.error').fadeOut();

        });



        $('#enquiry-form-submit').on('click', function(e) {

			e.preventDefault();



			var error = false;

			var email_pattern = /^\b[A-Z0-9._%-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i;

            var phone_pattern = /^\d{10}$/i;

            var pincode_pattern = /^\d{6}$/i;



            var uname = $('#enquiry-form').find('input[name="uname"]').val();

            var uemail = $('#enquiry-form').find('input[name="uemail"]').val();

            var uphone = $('#enquiry-form').find('input[name="uphone"]').val();

            var usubject = $('#enquiry-form').find('input[name="usubject"]');

            var message = $('#enquiry-form').find('textarea[name="message"]').val();



            if(message == '') {

                $('.error.message_error').fadeIn();

                error = true;

            } else {

                $('.error.message_error').fadeOut();

            }



            if(!usubject.is(':checked')) {

                $('.error.usubject_error').fadeIn();

                error = true;

            } else {

                $('.error.usubject_error').fadeOut();

            }



            if(uname == '') {

                $('.error.uname_error').fadeIn();

                error = true;

            } else {

                $('.error.uname_error').fadeOut();

            }



            if(uemail == '') {

				$('.error.uemail_error').html('This field is required!');

				$('.error.uemail_error').fadeIn();

				error = true;

			} else {

				if(!email_pattern.test(uemail)){

					$('.error.uemail_error').html('Invalid Email ID!');

					$('.error.uemail_error').fadeIn();

					error = true;

				} else {

					$('.error.uemail_error').fadeOut();

				}

			}



            if(uphone == '') {

				$('.error.uphone_error').html('This field is required!');

				$('.error.uphone_error').fadeIn();

				error = true;

			} else {

				if(!phone_pattern.test(uphone)){

					$('.error.uphone_error').html('Invalid phone number!');

					$('.error.uphone_error').fadeIn();

					error = true;

				} else {

					$('.error.uphone_error').fadeOut();

				}

			}



            if(!error) {

				$("#enquiry-form").submit();

			}



        });

    });

</script>

@endsection