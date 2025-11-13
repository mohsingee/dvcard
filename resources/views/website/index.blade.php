@extends('website.layout.default_layout')
@section('content')
@foreach($banner_data as $banner)
<div class="bg_front" style="background-image: url({{asset('upload/banner/'.$banner->image)}});">
    <div class="container">
        <div class="row px-2">
            <!--<div class="col-sm-6 text-white">
                <h2 class="py-2 animated fadeInDown"><b>Interactive Digital vCard!</b></h2>
                <h4 class="py-2 animated fadeInDown"><b>Make a great first impression with the most advanced, intelligent and stunning Digital vCard that you can create using our digital business card tool.</b>
                </h4>
                <h4 class="py-2 animated fadeInDown"><b>You can make better vCard with us for your reputation.</b>
                </h4>

                <h5 class="py-2 mt-3 animated fadeInDown"><b>Types of Digital vCard</b></h5>
                <ul class="text-left animated fadeInDown list-unstyled mt-3">
                    <li>
                        <span>
                            <i class="fa fa-check-circle px-3" aria-hidden="true"></i>
                        </span><b>Business Contact vCard</b>
                    </li>
                    <li>
                        <span>
                            <i class="fa fa-check-circle px-3" aria-hidden="true"></i>
                        </span><b>Profession Specific vCard</b>
                    </li>

                </ul>
                <a href="#" class="text-white btn bg-custom1 mt-3">View More</a>


            </div>-->
        </div>
    </div>
</div>
@endforeach

<div class="service">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-4 text-center">
                <div class="service_text pt-5 ">Whom Digital Business Card is Beneficial ?</div>
                <div>
                    <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
                    <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
                    <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
                    <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
                    <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
                </div>
            </div>
            <div class="col-sm-12 text-center">
                If you meet your prospective customers in person (one to one meeting) or atleast you do telephonic conversations to market and sell your products or services, then our Digital Business Card will help convey your message in a more strategic way.
            </div>
        </div>
        <div class="row justify-content-center py-2">
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-briefcase fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Business Owners
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Business owners who call and/or meet prospects personally to get business.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-handshake-o fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Sales Preneurs
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Independent Sales Professionals, Field Staff and Sales Executives.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-sellsy fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Software & IT
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Web Designers, Digital and Social Media Marketers who call / meet business people.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-bullhorn fa-4x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Marketing Agencies
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Advertising, Branding, News Paper, Printing and Media Planning Houses.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-black-tie fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Consultants
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Architect, Interior Designers, CA, Finance and other Consultants.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-plane fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Events and Travels
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Professionals from Event Management, Tours and Travel Companies.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-bar-chart fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Finance & Realtors
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        People from Real Estate Brokers and Insurance Advisors.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-graduation-cap fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Education & Training
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Corporate Trainers, Educational Workshops, HR Consultants and Teachers.
                    </div>
                </div>
            </div>
            <div class="col-sm-4 mt-5">
                <div class="left_ser py-2 ">
                    <i class="fa fa-heartbeat fa-3x animated bounceIn text_custom1" aria-hidden="true"></i>
                </div>
                <div class="right_ser">
                    <div class="ser_head ">
                        Health and Beauty
                    </div>
                    <div class="top_bar mt-2 mb-3"></div>
                    <div class="ser_text">
                        Gym, Beautician, Salon, Dietician, Image Consultants Yoga & Dance Professionals.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="aboutus mt-5">
    <div class="about_text pt-5 text-center">About Us</div>
    <div class="text-center">
        <i class="fa fa-minus text-white " aria-hidden="true"></i>
        <i class="fa fa-circle text-white" aria-hidden="true"></i>
        <i class="fa fa-circle text-white" aria-hidden="true"></i>
        <i class="fa fa-circle text-white" aria-hidden="true"></i>
        <i class="fa fa-minus text-white" aria-hidden="true"></i>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-sm-6 text-gray  py-4">
                <h3 class="py-2 text-white"><b>Freedom from Boring Printed Business Cards</b></h3>
                <h6 class="py-2"><i class="fa fa-check px-2 text-white" aria-hidden="true"></i> Forget about old fashioned printed visiting cards that generally goes to the dustbin.</h6>
                <h6 class="py-2"><i class="fa fa-check px-2 text-white" aria-hidden="true"></i> With our Digital Business Card, you can create and share your contact information that has Actionable one click events like Call, Email, Whatsapp, Navigation, Website Link, Payment, Social Links, Maps and more..</h6>

            </div>
            <div class="col-sm-6 py-3 text-center">
                <img src="{{asset('website/image/about.png')}}" width="80%">
            </div>
        </div>
    </div>
</div>

<div class="bg-light">
    <div class="about_text pt-5  text-center">Why Choose DIGI V Card?</div>
    <div class="text-center">
        <i class="fa fa-minus text_custom1 " aria-hidden="true"></i>
        <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
        <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
        <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
        <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
    </div>
    <div class="container">
        <div class="row pb-5 mt-4">
            <div class="col-sm-4 mt-4">
                <div class="text-center">
                    <i class="fa fa-paint-brush fa-5x text-danger" aria-hidden="true"></i>
                </div>
                <div class="ser_head text-center py-3 text-custom2">
                    ATTRACTIVE DESIGN
                </div>
                <div class="ser_text text-center ">
                    We are provide our customers with a Attractive degign .
                </div>

            </div>
            <div class="col-sm-4 mt-4">
                <div class="text-center ">
                    <i class="fa  fa-headphones fa-5x text_custom2" aria-hidden="true"></i>
                </div>
                <div class="ser_head text-center py-3 text-custom2">
                    FAST CUSTOMER SERVICE SUPPORT
                </div>
                <div class="ser_text text-center ">
                    We try to provide our customers with a personal experience. And in order to achieve that we intergrate our support team with whatsapp and on-the-go sms! You will be able to contact and message us using popular messaging apps.
                </div>

            </div>
            <div class="col-sm-4 mt-4">
                <div class="text-center">
                    <i class="fa fa-thumbs-o-up fa-5x text_custom1" aria-hidden="true"></i>
                </div>
                <div class="ser_head text-center py-3 text-custom2">
                    HAPPY CUSTOMER
                </div>
                <div class="ser_text text-center ">
                    Very Happy Customer
                </div>

            </div>
        </div>
    </div>
</div>


<div class="service_text pt-4 text-center ">vCard Features</div>
<div class=" text-center">
    <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
    <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
    <i class="fa fa-circle txt-cg1" aria-hidden="true"></i>
    <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
    <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
</div>
<div class="container">
    <div class="row justify-content-around head_mobile mt-3">
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon">
                    <a href="#"><i class=" rounded10 fa fa-whatsapp i-alt "></i></a>
                </div>
                <h3 class="px-2">WhatsApp</h3>
            </div>
        </div>
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-instagram i-alt "></i></a>
                </div>
                <h3 class="px-2">Instagram</h3>
            </div>
        </div>
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-skype i-alt "></i></a>
                </div>
                <h3 class="px-2">Skype</h3>
            </div>
        </div>
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa  fa-comment i-alt "></i></a>
                </div>
                <h3 class="px-2">Facebook Sharing</h3>
            </div>
        </div>

        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-map-marker i-alt "></i></a>
                </div>
                <h3 class="px-2">Location</h3>
            </div>
        </div>
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-volume-control-phone i-alt "></i></a>
                </div>
                <h3 class="px-5 ml-2">Call System</h3>
            </div>
        </div>
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-envelope-o i-alt "></i></a>
                </div>
                <h3 class="px-4 ml-2">SMS Shring</h3>
            </div>
        </div>

        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-keyboard-o i-alt "></i></a>
                </div>
                <h3 class="px-2">Virtual Key</h3>
            </div>
        </div>
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-globe i-alt "></i></a>
                </div>
                <h3 class="px-5 ml-2">World Wide</h3>
            </div>
        </div>
        <div class="col-sm-1 mt-3">
            <div class="mm feature-box fbox-center fbox-outline fbox-effect">
                <div class="fbox-icon ">
                    <a href="#"><i class=" rounded10 fa fa-picture-o i-alt "></i></a>
                </div>
                <h3 class="px-2">Card Image</h3>
            </div>
        </div>



    </div>
</div>


<div class="back_mobile mt-4" id="mb_ser">
    <div class="container">
        <div class="row py-4 justify-content-center">
            <div class="col-lg-4 mt-5 col-md-6 bottommargin">
                <div class="feature-box fbox-right topmargin fadeIn animated" data-animate="fadeIn">
                    <div class="fbox-icon ">
                        <a href="#"><i class="fa fa-share-alt bg_custom " aria-hidden="true" style="color:white !important"></i></a>
                    </div>
                    <h3>vCard Contact App</h3>
                    <p>vCard Sharing App. Manage & Export all your contacts from vCard App. </p>
                </div>

                <div class="feature-box fbox-right topmargin fadeIn animated" data-animate="fadeIn" data-delay="200">
                    <div class="fbox-icon">
                        <a href="#"><i class="fa fa-phone  bg_custom" style="color:white !important"></i></a>
                    </div>
                    <h3>Click to Call</h3>
                    <p>Your customers will reach you by just tapping on mobile number on vCard.</p>
                </div>

                <div class="feature-box fbox-right topmargin fadeIn animated" data-animate="fadeIn" data-delay="400">
                    <div class="fbox-icon">
                        <a href="#"><i class="fa fa-whatsapp  bg_custom" aria-hidden="true" style="color:white !important"></i></a>
                    </div>
                    <h3>Click To WhatsApp</h3>
                    <p>Your prospects can whatsapp you without even saving your number!</p>
                </div>
                <div class="feature-box fbox-right topmargin fadeIn animated" data-animate="fadeIn" data-delay="600">
                    <div class="fbox-icon">
                        <a href="#"><i class="fa fa-envelope  bg_custom" aria-hidden="true" style="color:white !important"></i></a>
                    </div>
                    <h3>Click to Email</h3>
                    <p>One Click and your customer will be able to send you an email.</p>
                </div>
            </div>
            <div class="col-sm-3 mt-3 text-center">
                <img src="{{asset('website/image/iphone.jpg')}}" width="90%">
            </div>
            <div class="col-lg-4 mt-5 col-md-6 bottommargin">
                <div class="feature-box topmargin fadeIn animated" data-animate="fadeIn" data-delay="800">
                    <div class="fbox-icon">
                        <a href="#"><i class="fa fa-address-book  bg_custom" aria-hidden="true" style="color:white !important"></i></a>
                    </div>
                    <h3>Add to Contacts</h3>
                    <p>People can save all your contact details in their phone address book.</p>
                </div>

                <div class="feature-box topmargin fadeIn animated" data-animate="fadeIn" data-delay="1000">
                    <div class="fbox-icon">
                        <a href="#"><i class="fa fa-map-marker  bg_custom" aria-hidden="true" style="color:white !important"></i></a>
                    </div>
                    <h3>Click to Navigate</h3>
                    <p>Using vCard, people can navigate to your store with Google Maps.</p>
                </div>
                <div class="feature-box topmargin fadeIn animated" data-animate="fadeIn" data-delay="1200">
                    <div class="fbox-icon">
                        <a href="#"><i class="fa fa-globe  bg_custom" aria-hidden="true" style="color:white !important"></i></a>
                    </div>
                    <h3>Website & Social Links</h3>
                    <p>With digital vCard, Customers can visit websites and social sites.</p>
                </div>

                <div class="feature-box topmargin fadeIn animated" data-animate="fadeIn" data-delay="1400">
                    <div class="fbox-icon">
                        <a href="#"><i class="fa fa-link  bg_custom" aria-hidden="true" style="color:white !important"></i></a>
                    </div>
                    <h3>Add Custom Link</h3>
                    <p>Add Custom Links for Contact Forms, Payment Buttons and more.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="testmolgy">
    <div class="about_text pt-5  text-center">What Client Says</div>
    <div class="text-center">
        <i class="fa fa-minus text_custom1 " aria-hidden="true"></i>
        <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
        <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
        <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
        <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
    </div>
    <div class="container">
        <div class="row py-5 justify-content-center">
            <div class="col-sm-11">
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="text-center px-5 ml-4 mr-4 test_text">
                                This is Best Service.
                            </div>
                            <h4 class="text-center">
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                            </h4>
                            <h5 class="text-center"><i class="fa fa-quote-left" aria-hidden="true"></i>
                                Mahesh Jangid
                                <i class="fa fa-quote-right" aria-hidden="true"></i></h5>
                        </div>
                        <div class="carousel-item">
                            <div class="text-center px-5 ml-4 mr-4 test_text">
                                This is Best Service.
                            </div>
                            <h4 class="text-center">
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                                <i class="fa fa-star text-warning" aria-hidden="true"></i>
                            </h4>
                            <h5 class="text-center"><i class="fa fa-quote-left" aria-hidden="true"></i>
                                Raj Jangid
                                <i class="fa fa-quote-right" aria-hidden="true"></i></h5>
                        </div>


                    </div>
                    <a class="carousel-control-prev text-dark " href="#carouselExampleIndicators" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon " aria-hidden="true"></span>
                        <span class="sr-only text-dark">Previous</span>
                    </a>
                    <a class="carousel-control-next text-dark " href="#carouselExampleIndicators" role="button" data-slide="next">
                        <span class="carousel-control-next-icon " aria-hidden="true"></span>
                        <span class="sr-only text-dark">Next</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>



@stop
