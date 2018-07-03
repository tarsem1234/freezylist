<div class="container-fluid">
    <header class="frontpanel-header">
        <div class="row top-of-nav ">
            <div class="container">
                <div class=" left-side">
                    <ul>
                        <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                        <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></i></a></li>
                        <li><a href="#"><i class="fa fa-wifi" aria-hidden="true"></i></a></li>
                        <li class="info-freezylist-com">
                            <a href="#">
                                <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                info@freezylist.com
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="right-side">
                    <?php if (Auth::check()) { ?>
                        <a href="{{ route('frontend.user.dashboard') }}" class="btn btn-login">Dashboard</a>
                        <a href="{{ route('frontend.auth.logout') }}" class="btn btn-login">Logout</a>
                    <?php } else { ?>
                        <!--                  <a href="#" class="btn btn-sign-up">Sign up
                                               <a class="dropdown" href="#" class="btn btn-sign-up">Sign up
                                                    <ul id="submenu-network" class="collapse">
                                                        <li><a href=""><i class="fa fa-angle-double-right"></i>Signup for User</a></li>
                                                        <li><a href=""><i class="fa fa-angle-double-right"></i>Signup for Business</a></li>
                                                  
                                                    </ul>
                                                </a>-->
                        <!--<li class="dropdown" href="#" class="btn btn-sign-up">Sign Up>
                        
                                                <ul class="dropdown-menu" id="dropme" style="display: block; margin-top: 10px;">
                                                    <li><a href="">Signup for User</a></li>
                                                    <li><a href="">Signup for Business</a></li>
                        
                                                </ul> 
                                    </li>-->


                        <div class="sign-up-dropdown dropdown">
                            <button class="btn btn-primary dropdown-toggle" class="btn btn-sign-up" type="button" data-toggle="dropdown">Sign up
                                </button>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('frontend.userCreate') }}">Signup for User</a></li>
                                <li><a href="{{ route('frontend.businessCreate') }}">Signup for Business</a></li>
                            </ul>
                        </div>
                        <a href="{{ route('frontend.auth.login') }}" class="btn btn-login">Login</a>
                    <?php } ?>
                </div>
            </div>
        </div>
        <nav role="navigation" class="row navbar navbar-default">
            <div class="container">
                <div class="navbar-row">
                    <button data-target="#navbar-collapse" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <div class="left-side navbar-header">
                        <a href="{{route('frontend.index')}}">
                            <img src="../../img/frontend/logo.png" class="img-responsive" alt="logo-img">
                        </a>
                    </div>
                    <div id="navbar-collapse" class="navbar-collapse collapse right-side">
                        <ul class="nav navbar-nav navbar-right">
                            <li class="home{{ (Request::is('Home') ? 'active' : '') }}">
                                <a href="{{ url('') }}">Home</a>
                            </li>
                            <li class="dropdown-{{ (Request::is('Listings') ? 'active' : '') }}">
                                <a href="{{ url('') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">Listings<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                <ul class="dropdown-menu" role="menu">
                                    <li><a href="{{route('frontend.propertySearch')}}">For sale</a></li>
                                    <li><a href="{{route('frontend.propertySearch')}}">For rent</a></li>
                                    <li class="last-li"><a href="#">Timeshares/VRBO</a></li>
                                </ul>
                            </li>
                            <li class="{{ (Request::is('Blog') ? 'active' : '') }}">
                                <a href="{{ route('frontend.blogs') }}">Blog</a>
                            </li>
                            <li class="{{ (Request::is('Forum') ? 'active' : '') }}">
                                <a href="{{ url('/forums') }}">Forum</a>
                            </li>    
                            <li class="{{ (Request::is('Contact Us ') ? 'active' : '') }}">
                                <a href="{{ route('frontend.contact') }}">Contact Us</a>
                            </li>
                            <li class="dropdown-{{ (Request::is('Network Portal') ? 'active' : '') }}">
                                <a href="{{route('frontend.network.search')}}" role="button" aria-expanded="false">Network Portal</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

