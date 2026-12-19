<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('images/mits-favicon.png') }}">  
    <title>  MITS National Award as "Best Private Engineering College" awarded by ISTE 2016-17</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    
    <link rel="stylesheet" href=
"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://www.google.com/recaptcha/api.js" 
            async defer></script>
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="//cdn.curator.io/1.3/css/curator.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;1,100;1,200;1,300;1,400;1,500&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/panzoom.css" />
    
    <script  src="https://code.jquery.com/jquery-2.2.4.min.js" integrity="sha256-BbhdlvQf/xTY9gja0Dq3HiwQF8LaCRTXxZKRutelT44="  crossorigin="anonymous"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>

    <script defer src="https://cdn.boomcdn.com/libs/owl-carousel/2.2.1/owl.carousel.min.js"></script>
    
    <script src="https://kit.fontawesome.com/498abd5d71.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
    <link href="{{ asset('css/mits-main-css.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/mits-main-res-css.css') }}" rel="stylesheet" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    
    <script src="https://cdn.curator.io/1.3/js/curator.js"></script>
    
    <script src="{{ asset('js/custom-js.js') }}"></script>
     <style>
         #HitCounter em {
    font-style: normal;
    padding: 2px 8px;
    border: solid 1px;
    margin-right: 0px;
}
     </style>

</head>
<body>
    <div id="app">
        <header class="header-main mba-header">
            <div class="container d-flex justify-content-between">
                <div class="logo">
                    <a href="/mits"><img src="{{asset('images/mba-logo.png')}}" alt=""></a>
                </div>
                <div class="hm-center align-items-center d-flex">
                    <ul class="">
                        <li>
                            Accredited by NBA
                        </li>
                        <li>
                            e-ISSN : 2394-4161
                        </li>
                        <li>
                            p-ISSN : 2349-1701
                        </li>
                    </ul>
                    <div class="right-logo">
                        <img src="{{asset('images/mba-right-logo.png')}}">
                    </div>
                    <div>
                        <lable class="nav-manu-icon"><i class="fa fa-bars manu-icon" aria-hidden="true"></i></lable>
                    </div>
                </div>
            </div>
        </header>
        
        <!--old nav start-->
        <nav class="main-navigation">
            <div class="container">
                <ul class="d-flex flex-wrap">
                    <li class="close-icon">
                        <lable class="nav-close-icon">
                            <i class="fa fa-times manu-icon" aria-hidden="true"></i>
                        </lable>
                    </li>
                    
                    <li class="hover-itam ">
                        <a href="{{url('mba')}}">Home</a>
                        
                    </li>
                    <li class="hover-itam ">
                        <a href="{{url('theboard')}}">The Board</a>
                        
                    </li>
                    <li class="hover-itam ">
                        <a href="{{url('journal-archive')}}">Journal Archive</a>
                        
                    </li>
                    <li class="hover-itam ">
                        <a href="{{url('call-for-papers')}}">Call for Papers</a>
                        
                    </li>
                    <li class="hover-itam ">
                        <a href="{{url('editorial-policy')}}">Editorial Papers</a>
                        
                    </li>
                    <li class="hover-itam ">
                        <a href="{{url('subscription')}}">Subscription Fee</a>
                        
                    </li>
                    <li class="hover-itam ">
                        <a href="{{url('mba-contact')}}">Contact Us</a>
                        
                    </li>
                </ul>
            </div>
        </nav>
        
        <main class="">
            @yield('content')
        </main>

        <footer class="footer py-3">
            <div class="container">

                <div class="text-center">
                    <p class="mb-0">@ 2021 Madanapalle Institute of Technology & Science</p>
                </div>
            </div>
        </footer>
    </div>
  
    <script>
        // Restricts input for the set of matched elements to the given inputFilter function.
        (function($) {
            $.fn.inputFilter = function(callback, errMsg) {
                return this.on("input keydown keyup mousedown mouseup select contextmenu drop focusout", function(e) {
                if (callback(this.value)) {
                    // Accepted value
                    if (["keydown","mousedown","focusout"].indexOf(e.type) >= 0){
                    $(this).removeClass("input-error");
                    this.setCustomValidity("");
                    }
                    this.oldValue = this.value;
                    this.oldSelectionStart = this.selectionStart;
                    this.oldSelectionEnd = this.selectionEnd;
                } else if (this.hasOwnProperty("oldValue")) {
                    // Rejected value - restore the previous one
                    $(this).addClass("input-error");
                    this.setCustomValidity(errMsg);
                    this.reportValidity();
                    this.value = this.oldValue;
                    this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
                } else {
                    // Rejected value - nothing to restore
                    this.value = "";
                }
                });
            };
        }(jQuery));
        
        $(document).ready(function() {
            $("a.iframe").fancybox();
            $('[data-fancybox="customer-speak"]').fancybox({
                thumbs : {
                    autoStart : true
                },
                buttons : [
                    'zoom',
                    'close'
                ]
            });
            
        });
    </script>
    
    @yield('scripts')
</body>
</html>
