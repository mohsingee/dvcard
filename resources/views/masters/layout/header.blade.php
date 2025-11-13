<header class="app-header"><a class="app-header__logo" href="{{route('dashboard')}}"> DIGI V CARD</a>
    <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
    <!-- Navbar Right Menu-->
    <ul class="app-nav">

        <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i></a>
            <ul class="dropdown-menu settings-menu dropdown-menu-right">
                <!-- <li><a class="dropdown-item" href="page-user.html"><i class="fa fa-cog fa-lg"></i> Settings</a></li>
            <li><a class="dropdown-item" href="page-user.html"><i class="fa fa-user fa-lg"></i> Profile</a></li>-->
                <li><a class="dropdown-item" href="{{route('logout')}}"><i class="fa fa-sign-out fa-lg"></i> Logout</a></li>
            </ul>
        </li>
    </ul>
</header>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <div class="app-sidebar__user"><img class="app-sidebar__user-avatar" src="{{asset('website/image/logo.jpg')}}" alt="User Image" width="50%">
        <div>
            <p class="app-sidebar__user-name">{{Auth::user()->name}}</p>
            <p class="app-sidebar__user-designation">Admin Panel</p>
        </div>
    </div>
    <ul class="app-menu">

        <li><a class="app-menu__item active" href="{{route('dashboard')}}"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>
        
        <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-picture-o"></i><span class="app-menu__label">Banner </span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
                <li><a class="treeview-item" href="{{route('mainBanner')}}"><i class="icon fa fa-circle-o"></i> Main Banner</a></li>
                <li><a class="treeview-item" href="{{route('subBanner')}}"><i class="icon fa fa-circle-o"></i> Sub Banner </a></li>


            </ul>
        </li>

        <li><a class="app-menu__item" href="{{route('usersDetails')}}"><i class="app-menu__icon fa fa-user"></i><span class="app-menu__label">Registration</span></a></li>



        <li><a class="app-menu__item" href="{{route('amount')}}"><i class="app-menu__icon fa fa-inr"></i><span class="app-menu__label"> Amount </span></a></li>

        <li><a class="app-menu__item" href="{{route('coupon')}}"><i class="app-menu__icon fa fa-link"></i><span class="app-menu__label"> Coupon </span></a></li>

        <li><a class="app-menu__item" href="{{route('vCard')}}"><i class="app-menu__icon fa fa-id-card-o"></i><span class="app-menu__label"> VCard Feature </span></a></li>

        <li><a class="app-menu__item" href="{{route('link')}}"><i class="app-menu__icon fa fa-rss"></i><span class="app-menu__label">Social Link </span></a></li>
        
        <li><a class="app-menu__item" href="{{route('payment')}}"><i class="app-menu__icon fa fa-rss"></i><span class="app-menu__label">Payment Link </span></a></li>
        
        <li><a class="app-menu__item" href="{{route('shoping')}}"><i class="app-menu__icon fa fa-rss"></i><span class="app-menu__label">Shoping Link </span></a></li>


        <li><a class="app-menu__item" href="{{route('theme')}}"><i class="app-menu__icon fa fa-building"></i><span class="app-menu__label">Theme</span></a></li>

        <li><a class="app-menu__item" href="{{route('contact')}}"><i class="app-menu__icon fa fa-phone"></i><span class="app-menu__label"> Contact </span></a></li>

        <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-question"></i><span class="app-menu__label">Faq </span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
                <li><a class="treeview-item" href="{{route('faqImage')}}"><i class="icon fa fa-circle-o"></i> Faq Image</a></li>
                <li><a class="treeview-item" href="{{route('faq')}}"><i class="icon fa fa-circle-o"></i> Faq </a></li>


            </ul>
        </li>

        <li><a class="app-menu__item" href="{{route('addressUpdate')}}"><i class="app-menu__icon fa fa-building"></i><span class="app-menu__label">Site Profile</span></a></li>

        <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-user"></i><span class="app-menu__label">Password</span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
                <li><a class="treeview-item" href="{{route('change_password')}}"><i class="icon fa fa-circle-o"></i> User Change Password</a></li>

                <li><a class="treeview-item" href="{{route('admin_change_password')}}"><i class="icon fa fa-circle-o"></i> Admin Change Password</a></li>

            </ul>
        </li>





    </ul>
</aside>
