 <html>

 <head>
     <title>Welcome to Digi vCard</title>
     <meta name="keywords" content="Welcome to Digi vCard">
     <meta name="description" content="Welcome to Digi vCard">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" href="{{ asset('website/image/fevicon.png') }}">
     <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
     <link rel='stylesheet prefetch' href='http://cdnjs.cloudflare.com/ajax/libs/animate.css/3.2.3/animate.min.css'>
     <link rel="stylesheet" href="{{ asset('website/css/style.css') }}">
     <link rel="stylesheet" href="{{ asset('website/css/custom.css') }}">
     
     <link rel="stylesheet" href="{{ asset('website/css/faq.css') }}">
     <style>
         .rounded10 {
             border-radius: 25% !important;
             transition: all .7s ease-in-out 0s;

             box-shadow: 0px 5px 7px #777;
         }

         .rounded10:hover {
             border-radius: 5% !important;
             box-shadow: 0px 10px 13px #777;
             transform: scale(1.2);

         }

         .carousel-control-prev-icon {
             background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='#00CEF5' viewBox='0 0 8 8'%3E%3Cpath d='M5.25 0l-4 4 4 4 1.5-1.5-2.5-2.5 2.5-2.5-1.5-1.5z'/%3E%3C/svg%3E");
         }

         .carousel-control-next-icon {
             background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='#00CEF5' viewBox='0 0 8 8'%3E%3Cpath d='M2.75 0l-1.5 1.5 2.5 2.5-2.5 2.5 1.5 1.5 4-4-4-4z'/%3E%3C/svg%3E");
         }

     </style>
     <style>
         .headbox {
             width: 82px;
             height: 82px;
             background-color: red;
             border-radius: 15%;
         }

         .mm .fbox-icon i {
             line-height: 82px !important;
             color: #00CEF5;

         }

         .mm .fbox-icon i:hover {
             line-height: 82px !important;
             color: white;

         }

         .mm h3 {
             padding-left: 2px !important;
             padding-right: 2px !important;
             margin-top: -15px !important;
             padding-bottom: 15px !important;
             text-transform: capitalize;
         }

         .rounded10:hover {
             border-radius: 15% !important;
             background-color: #00CEF5 !important;
         }

         .rounded10 {
             border-radius: 15% !important;
             background-color: rgb(249, 249, 250);
         }

         .mm .fbox-icon {
             width: 82px !important;
             height: 82px !important;

         }

         .basic_plan {
             border: 1px solid darkgray;
             transform: translateY(-5px);
             box-shadow: 0 10px 10px rgba(0, 0, 0, 0.5);
             border-top: 5px solid #df127a;

         }

         .text-darkgray {
             color: darkgray;
         }

         .bg-cg1 {
             background-color: #00CEF5;
         }

         .bg_cg2 {
             background-color: #df127a;
         }

         .txt_cg2 {
             color: #df127a;
         }

         .txt-cg1 {
             color: #1d8ec9;
         }

     </style>

 </head>

 <body>
     @include('website.layout.header')
     @yield('content')



     <div class="bg-dark">
         <div class="container">
            @foreach($site_info as $site)
             <div class="row">
                 <div class="col-sm-4 py-4 text-white">
                     <h6><i class="fa fa-envelope-o" aria-hidden="true"></i> &nbsp;{{$site->email}}</h6>

                 </div>

                 <!-- <div class="col-sm-5 py-3 text-white">
                     <h6><u>Service</u> - </h6>
                     <h6><a href="pages/mobileservice.php" class="text-white">Mobile Monitoring</a> , <a href="pages/soicalservice.php" class="text-white">Social Media Hack</a>, <a href="pages/otherservice.php" class="text-white">Other Services</a></h6>

                 </div>-->
                 <div class="col-sm-4 py-4 text-white text-center">
                     <h6>DIGIVCARD © 2019 | All rights reserved.</h6>
                     <!--                     <h6>Terms & Privacy Policy</h6>-->
                 </div>
                 <div class="col-sm-4 py-3 text-white text-right">
                     <a href="{{$site->fb_link}}" target="_blank" class="text-white"><i class="fa fa-facebook-official fa-2x" aria-hidden="true"></i></a>&nbsp;
                     <a href="{{$site->skype}}" target="_blank" class="text-white"><i class="fa fa-skype fa-2x" aria-hidden="true"></i></a>&nbsp;
                     <a href="{{$site->linkedin_link}}" target="_blank" class="text-white"><i class="fa fa-linkedin-square fa-2x" aria-hidden="true"></i></a>&nbsp;
                     <a href="{{$site->youtube}}" target="_blank" class="text-white"><i class="fa fa-youtube-play fa-2x" aria-hidden="true"></i></a>&nbsp;
                     <a href="{{$site->whatapp}}" target="_blank" class="text-white"><i class="fa fa-whatsapp fa-2x" aria-hidden="true"></i></a>
                 </div>
             </div>
             @endforeach
         </div>
     </div>

 </body>

 <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.0/jquery.min.js'></script>
 <script>
     jQuery('document').ready(function($) {
         $('.dropdown__top').click(function() {
             if ($(this).parent(".dropdown1").hasClass("open")) {
                 $(this).parent(".dropdown1").removeClass("open");
                 $(this).siblings(".dropdown__btm").slideUp(500);
             } else {
                 $(".dropdown1").removeClass("open");
                 $(".dropdown1 .dropdown__btm").slideUp(500);
                 $(this).parent(".dropdown1").addClass("open");
                 $(this).siblings(".dropdown__btm").slideDown(500);
             }
         })
     });

 </script>


 <script src='http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
 <script src="{{ asset('website/js/index.js')}}"></script>
 <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
 <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>

 </html>
