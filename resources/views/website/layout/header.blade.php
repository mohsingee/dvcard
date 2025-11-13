<!--header-->
<section class="navigation sticky-top">
    <div class="container">
        <div class="brand pt-1">
            <a href="{{url('/')}}" class="text-dark"><img src="{{asset('website/image/logo.jpg')}}" width="147px"></a>
        </div>
        <nav>
            <div class="nav-mobile"><a id="nav-toggle" href="#!"><span></span></a></div>
            <ul class="nav-list">
                <li>
                    <a href="{{url('/')}}">Home</a>
                </li>
                <!--<li>
                         <a href="#!">vCard Type</a>
                         <ul class="nav-dropdown animated fadeIn">
                             <li>
                                 <a href="pages/mobileservice.php">Business Contact vCard</a>
                             </li>
                             <li>
                                 <a href="#!">Profession Specific vCard</a>
                             </li>
                             
                         </ul>
                     </li>-->
                <li>
                    <a href="{{url('vCardFeatures')}}">vCard Features</a>
                </li>
                <li>
                    <a href="{{url('sampleVCard')}}">Sample vCards</a>
                </li>
                <li>
                    <a href="{{url('signup')}}">Download vCard</a>
                </li>
                <li>
                    <a href="{{url('Login')}}">Login</a>
                </li>

                <li>
                    <a href="{{url('contact')}}">Contact</a>
                </li>
            </ul>
        </nav>
    </div>
</section>
<!-- End header -->
