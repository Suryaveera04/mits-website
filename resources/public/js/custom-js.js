$(document).ready(function(){  



$("#hom-vid").trigger('click');

// $('#hom-vid')[0].click();

// alert();

     $('ul.sub-manu-nav.megamenu-body li.menu-sec>ul>li').hover(function(){

         $('ul.sub-manu-nav.megamenu-body li.menu-sec>ul>li').removeClass('active');

         $(this).addClass('active');

         $('ul.sub-sub-manu-nav').removeClass('show');

       $(this).children('ul.sub-sub-manu-nav').addClass('show');

     

    });

    $('nav.main-navigation li.megamenu > i').click(function(){

        $(this).next().next('ul.sub-manu-nav.megamenu-body').slideToggle();

    });

    $('.sub-hover-itam > i').click(function(){

        $(this).next().next('ul.sub-sub-manu-nav').slideToggle();

    });

    $('.manu-icon').click(function(){

       

        $('.main-navigation').slideToggle();

    })

    

    $('.banner').owlCarousel({

        loop:true,

        margin:0,

        responsiveClass:true,

        items:1,

        dots:false,

        nav:true,

        autoplay: true

    })



    $('.depart-slider').owlCarousel({

        loop:true,

        margin:0,

        responsiveClass:true,

        items:1,

        dots:true,

        nav:false,

    })

    

    $('.news-event-slide').owlCarousel({

        loop:true,

        margin:0,

        responsiveClass:true,

        items:1,

        dots:false,

        nav:false,

        autoplay:true,

        autoplayTimeout:5000,

        responsive:{

            0:{

                items:1, 

                

            },

            600:{

                items:1, 

                margin:15,

            },

            1000:{ 

                loop:true

            }

        }

    })

    

    $('.ncc-slide').owlCarousel({

    loop:true,

    margin:10,

    dots:true,

    nav:false,

    items:1,

    responsive:{

        0:{

            items:1

        }

        

    }

    })

    $('.team-carousel').owlCarousel({

    loop:true,

    dots:false,

    nav:true,

    items:1,

    responsive:{

        0:{

            items:1

        }

        

    }

    })

    

    $('#popular-course').owlCarousel({

        loop:true,

        margin:15,

        responsiveClass:true,

        items:3,

        dots:true,

        nav:false,

        responsive:{

            0:{

                items:1, 

                

            },

            700:{

                items:2, 

            },

            1000:{ 

                loop:true

            }

        }

    })

    

    $('.ltu-slider').owlCarousel({

        loop:true,

        margin:20,

        responsiveClass:true,

        center:false,

        items:3,

        dots:false,

        nav:true,

        responsive:{

            0:{

                items:1,               

            },

            700:{

                items:2,               

            },

            1000:{ 

                loop:true

            }

        }

    })

    

    $('.campus-item-slider').owlCarousel({

        loop:true,

        margin:15,

        autoplay:true,

        slideTransition:"linear",

        autoplayTimeout: 0,

        autoplaySpeed: 2000,

        autoplayHoverPause: true,

        responsiveClass:true,

        items:6,

        dots:false,

        nav:false,

        responsive:{

            0:{

                items:2,               

            },

            700:{

                items:2,               

            },

            1000:{ 

                loop:true

            }

        }

    })

      

    // $('.news-slider').owlCarousel({

    //     loop:true,

    //     margin:20,

    //     responsiveClass:true,

    //     center:false,

    //     items:3,

    //     dots:true,

    //     nav:false,

    //     responsive:{

    //         0:{

    //             items:1,               

    //         },

    //         700:{

    //             items:2,               

    //         },

    //         1000:{ 

    //             loop:true

    //         }

    //     }

    // })



    $('#slide-testimonal').owlCarousel({

        margin: 0,

        center: true,

        loop: true,

        nav: true,

        responsive: {

        0: {

           items: 1

        },

        768: {

           items: 2,

        margin: 15,

        },

        1000: {

           items: 3,

        }

        }

    });



    $('.notification-slider').owlCarousel({

        margin: 20,

        center: true,

        loop: true,

        nav: true,

        dots:false,

        responsive: {

        0: {

           items: 1,

        },

        768: {

           items: 2,

        margin: 15,

        },

        1000: {

           items: 3,

        }

        }

    });      



    $('.visting-slider').slick({

        slidesToShow: 1, 

        centerMode: true,

        centerPadding: '350px',

        // slidesToShow: 1,

        focusOnSelect: true,

        dots: false,

        infinite: true,

         responsive: [

        {

          breakpoint: 769,

          settings: {

            arrows: false,

            centerMode: true,

            centerPadding: '90px',

            slidesToShow: 1

          }

        },

        {

          breakpoint: 480,

          settings: {

            arrows: false,

            centerMode: true,

            centerPadding: '40px',

            slidesToShow: 1

          }

        }

       ]

      });



      $("#library-tabs li a").eq(0).addClass("active");

      $(".tabs-content").eq(0).addClass("active");

        $('#library-tabs li a').click(function(){

            var tab_id = $(this).attr('data-tab');    

            $('#library-tabs li a').removeClass('active');

            $('.tabs-content').removeClass('active');    

            $(this).addClass('active');

            $("#"+tab_id).addClass('active');

        })

        

        

    

    

        $(".courses-tab li a").eq(0).addClass("active");

    $(".course-tabs-content").eq(0).addClass("active");

        $('.courses-tab li a').click(function(){

            var tab_id = $(this).attr('data-tab');    

            $('.courses-tab li a').removeClass('active');

            $('.course-tabs-content').removeClass('active');    

            $(this).addClass('active');

            $("#"+tab_id).addClass('active');

        })    

   

    

        $(".courses-tab-about li a").eq(0).addClass("active");

    $(".course-tabs-content-about").eq(0).addClass("active");

        $('.courses-tab-about li a').click(function(){

            var tab_id = $(this).attr('data-tab');    

            $('.courses-tab-about li a').removeClass('active');

            $('.course-tabs-content-about').removeClass('active');    

            $(this).addClass('active');

            $("#"+tab_id).addClass('active');

        })    

   

    

    // Sub Sub Tab

    

    // Ends Here

    $(".stats-list li a").eq(0).removeClass("active");

        $('.pg-courses-tab li a').click(function(){

            var tab_id = $(this).attr('data-tab');    

            $('.pg-courses-tab li a').removeClass('active');

            $('.pg-course-tabs-content').removeClass('active');    

            $(this).addClass('active');

            $("#"+tab_id).addClass('active');

        })    

   

    $("#sub-tabs li a").eq(0).addClass("active");

    $(".sub-tab-content").eq(0).addClass("active");

        $('#sub-tabs li a').click(function(){

            var tab_id = $(this).attr('data-tab');    

            $('#sub-tabs li a').removeClass('active');

            $('.sub-tab-content').removeClass('active');    

            $(this).addClass('active');

            $("#"+tab_id).addClass('active');

        })    

  $("#sub-event-tab li a").eq(0).addClass("active");

    $(".event-tab-content").eq(0).addClass("active");

        $('#sub-event-tab li a').click(function(){

            var tab_id = $(this).attr('data-tab');    

            $('#sub-event-tab li a').removeClass('active');

            $('.event-tab-content').removeClass('active');    

            $(this).addClass('active');

            $("#"+tab_id).addClass('active');

        }) 

    

    $(document).on("click" , ".dcs-accordian li h4" , function(){

        $(this).next(".text").slideToggle();

        $(this).toggleClass("active");

  })

  

   $(document).on("click" , ".common-accordian li .title" , function(){

        $(this).next(".accordian-detail").slideToggle();

        $(this).toggleClass("active");

  })



//fancy box



    $('[data-fancybox="gallery"]').fancybox({

        buttons: [

          "slideShow",

          "thumbs",

          "zoom",

          "fullScreen",

          "close"

        ],

        loop: false,

        protect: true

      });



      

         

    $(".main-tab li").first().addClass("active");

    $(".main-tab li").each(function() {

        $(this).click(function() {

           $(".main-tab li").removeClass("active");

            $(this).addClass("active");

            $(".tab-container .content").hide();

            $(".tab-container .content").eq($(this).index()).show();

        })

    })

    

})

const counters = document.querySelectorAll('.value');
const speed = 200;

counters.forEach( counter => {
   const animate = () => {
      const value = +counter.getAttribute('akhi');
      const data = +counter.innerText;
     
      const time = value / speed;
     if(data < value) {
          counter.innerText = Math.ceil(data + time);
          setTimeout(animate, 100);
        }else{
          counter.innerText = value;
        }
     
   }
   
   animate();
});










