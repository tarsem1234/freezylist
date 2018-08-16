<style>
header .navbar .navbar-row .navbar-collapse .navbar-right li a.active-menu {
    position: relative;
}
header .navbar .navbar-row .navbar-collapse .navbar-right li a.active-menu:after {
    content: "";
    position: absolute;
    height: 4px;
    left: 0;
    right: 0;
    background-color: #44bde1;
    bottom: -14px;
}
.navbar-collapse .navbar-right li a.active-menu:before {
    content: "";
    position: absolute;
    top: -20px;
    border-style: solid;
    border-width: 0.25em 0.25em 0 0;
    height: 13px;
    border-color: #44bde1;
    transform: rotate(-45deg);
    width: 13px;
    left: 50%;
    margin-left: -8px;
}
</style>
<div class="container-fluid">
   <header class="frontpanel-header">
      <div class="row top-of-nav ">
         <div class="container">
            <div class=" left-side">
               <ul>
                  <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                  <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                  <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></i></a></li>
                  <li><a href="#"><i class="fa fa-rss" aria-hidden="true"></i></a></li>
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
                  <div class="sign-up-dropdown dropdown">
                  <button class="btn dropdown-toggle btn-sign-up" class="btn btn-sign-up" type="button" data-toggle="dropdown">Sign up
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
                        <a class="active-menu" href="{{ url('') }}">Home</a>
                     </li>
                     <li class="dropdown-{{ (Request::is('Listings') ? 'active' : '') }}">
                        <a href="{{ url('') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">Listings<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                        <ul class="dropdown-menu" role="menu">
                           <li><a href="{{route('frontend.sales-home')}}">For sale</a></li>
                           <li><a href="{{route('frontend.rents-home')}}">For rent</a></li>
                           <li class="last-li"><a href="{{route('frontend.vacations-home')}}">Timeshares/VRBO</a></li>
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
</div>

