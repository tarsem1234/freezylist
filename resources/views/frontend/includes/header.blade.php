<header class="container-fluid frontpanel-heder">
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
         <a href="#" > {{ HTML::image('img/frontend/logo.png') }} </a>
      </div>
      <div class="col-sm-8 right-side">  

         <nav class="navbar">
            <!--<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">-->
            <ul class="nav navbar-nav">
               <li class="{{ (Request::is('Home') ? 'active' : '') }}">
                  <a href="{{ url('') }}">Home</a>
               </li>
               <li class="{{ (Request::is('Listings') ? 'active' : '') }}">
                  <a href="{{ url('') }}">Listings</a>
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
               <li class="{{ (Request::is('Network Portal') ? 'active' : '') }}">
                  <a href="{{ url('') }}">Network Portal</a>
               </li>
            </ul>


            <!--</div>-->
         </nav>
      </div>
   </div> 

</header>

