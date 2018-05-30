<div class="container-fluid">
   <header class="frontpanel-heder">
      <div class="row top-of-nav ">
         <div class="col-sm-4 left-side">
            <ul>
               <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
               <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
               <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></i></a></li>
               <li><a href="#"><i class="fa fa-wifi" aria-hidden="true"></i></a></li>
            </ul>
         </div>
         <div class="col-sm-8 right-side">
            <a href="#" class="btn btn-sign-up">Sign up</a>
            <a href="#" class="btn btn-login">Login</a>
         </div>   
      </div>
      <div class="row navbar-row">
         <div class="col-sm-4 left-side"> 
            <a href="#"> 
               <img src="../../img/frontend/logo.png">
            </a>
         </div>
         <div class="col-sm-8 right-side">  
            <nav class="navbar">
               <ul class="nav navbar-nav">
                  <li class="{{ (Request::is('Home') ? 'active' : '') }}">
                     <a href="{{ url('') }}">Home</a>
                  </li>
                  <li class="dropdown-{{ (Request::is('Listings') ? 'active' : '') }}">
                     <a href="{{ url('') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">Listings<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                     <ul class="dropdown-menu" role="menu">
                        <li><a href="#">For sale</a></li>
                        <li><a href="#">For rent</a></li>
                        <li class="last-li"><a href="#">Timeshares/VRBO</a></li>
                     </ul>
                  </li>
                  <li class="{{ (Request::is('Blog') ? 'active' : '') }}">
                     <a href="{{ url('') }}">Blog</a>
                  </li>
                  <li class="{{ (Request::is('Forum') ? 'active' : '') }}">
                     <a href="{{ url('') }}">Forum</a>
                  </li>
                  <li class="{{ (Request::is('Contact Us ') ? 'active' : '') }}">
                     <a href="{{ url('') }}">Contact Us</a>
                  </li>
                  <li class="dropdown-{{ (Request::is('Network Portal') ? 'active' : '') }}">
                     <a href="{{ url('') }}" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">Network Portal<i class="fa fa-angle-down" aria-hidden="true"></i></a>
                     <ul class="dropdown-menu" role="menu">
                        <li><a href="#">User Network</a></li>
                        <li class="last-li"><a href="#">Bussiness Network</a></li>
                     </ul>
                  </li>
               </ul>
            </nav>
         </div>
      </div> 
   </header>

