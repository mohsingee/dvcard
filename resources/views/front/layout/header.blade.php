<header class="app-header"><a class="app-header__logo" href="{{route('dashboard')}}">DIGI V CARD</a>
    <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
    <!-- Navbar Right Menu-->
    <ul class="app-nav">

        <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i></a>
            <ul class="dropdown-menu settings-menu dropdown-menu-right">

                <li><a class="dropdown-item" href="{{url('preViewCard',Auth::user()->visitor_id)}}" target="_blank"><i class="fa fa-eye fa-lg"></i> View Card </a></li>
                <li><a class="dropdown-item" href="{{url('logout')}}"><i class="fa fa-sign-out fa-lg"></i> Logout</a></li>
            </ul>
        </li>
    </ul>
</header>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <div class="app-sidebar__user">
        @if($userImage == "hup")
        <img class="app-sidebar__user-avatar" src="{{asset('front/images/user.png')}}" alt="User Image" width="30%">
        @else
        <img class="app-sidebar__user-avatar" src="{{asset('upload/userinformation/'.$userImage)}}" alt="User Image" width="30%">
        @endif

        <div>
            <p class="app-sidebar__user-name"><b> Hi, </b>{{Auth::user()->name}}</p>
            <p class="app-sidebar__user-designation">Card Panel</p>
        </div>
    </div>
    <ul class="app-menu">

        <li><a class="app-menu__item active" href="{{url('dashboard')}}"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>

        <li><a class="app-menu__item" href="{{url('preViewCard',Auth::user()->visitor_id)}}" target="_blank"><i class="app-menu__icon fa fa-eye"></i><span class="app-menu__label">View Card</span></a></li>

        <li><a class="app-menu__item" href="{{url('themeSelect')}}"><i class="app-menu__icon fa fa-paint-brush"></i><span class="app-menu__label">Themes</span></a></li>

        <li><a class="app-menu__item" href="{{url('payment')}}"><i class="app-menu__icon fa fa-credit-card-alt"></i><span class="app-menu__label">Payment</span></a></li>
        
        <li><a class="app-menu__item" href="{{url('product')}}"><i class="app-menu__icon fa fa-tree"></i><span class="app-menu__label">Product</span></a></li>

        <li><a class="app-menu__item" href="{{url('about')}}"><i class="app-menu__icon fa fa-info-circle"></i><span class="app-menu__label">About Me</span></a></li>

        <li><a class="app-menu__item" href="{{url('profilePhoto')}}"><i class="app-menu__icon fa fa-picture-o"></i><span class="app-menu__label">Profile Photo</span></a></li>

        <li><a class="app-menu__item" href="{{url('companyLogo')}}"><i class="app-menu__icon fa fa-copyright"></i><span class="app-menu__label">Company Profile</span></a></li>

        <li><a class="app-menu__item" href="{{url('skil')}}"><i class="app-menu__icon fa fa-area-chart"></i><span class="app-menu__label">Skills</span></a></li>

        <li><a class="app-menu__item" href="{{url('achievement')}}"><i class="app-menu__icon fa fa-trophy"></i><span class="app-menu__label">Achievement</span></a></li>

        <li><a class="app-menu__item" href="{{url('experience')}}"><i class="app-menu__icon fa fa-line-chart"></i><span class="app-menu__label">Experience</span></a></li>

        <li><a class="app-menu__item" href="{{url('education')}}"><i class="app-menu__icon fa fa-graduation-cap"></i><span class="app-menu__label">Education</span></a></li>
        
        <li><a class="app-menu__item" href="{{url('socialLink')}}"><i class="app-menu__icon fa fa-rss"></i><span class="app-menu__label">Social Link</span></a></li>
        
        <li><a class="app-menu__item" href="{{url('paymentLink')}}"><i class="app-menu__icon fa fa-credit-card-alt"></i><span class="app-menu__label">Payment Link</span></a></li>
        
        <li><a class="app-menu__item" href="{{url('shopingLink')}}"><i class="app-menu__icon fa fa-cart-plus"></i><span class="app-menu__label">Shoping Link</span></a></li>
        
        

       <!-- <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-rss"></i><span class="app-menu__label">Social Link </span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
                <li><a class="treeview-item" href="{{url('socialLink')}}"><i class="icon fa fa-circle-o"></i> Social Link</a></li>
                <li><a class="treeview-item" href="{{url('paymentLink')}}"><i class="icon fa fa-circle-o"></i> Payment Link </a></li>
                <li><a class="treeview-item" href="{{url('shopingLink')}}"><i class="icon fa fa-circle-o"></i> Shoping Link </a></li>


            </ul>
        </li>
-->
        <li><a class="app-menu__item" href="{{url('changePassword')}}"><i class="app-menu__icon fa fa-user"></i><span class="app-menu__label">Update Password</span></a></li>

        <li><a class="app-menu__item" href="{{url('logout')}}"><i class="app-menu__icon fa fa-sign-out"></i><span class="app-menu__label">Logout</span></a></li>



    </ul>
</aside>
