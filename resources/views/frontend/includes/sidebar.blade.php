<nav class="navbar navbar-inverse visible-xs">
    <div class="">
        <div class="">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>                        
                </button>
            </div>
            <div class="collapse navbar-collapse">
                <div class="col-md-3 col-sm-4">
                    <div  class="left-dashboard-div">
                        <ul>
                            <li>
                                <a class="active" href="{{ route('frontend.user.dashboard') }}">
                                    <span class="icons-dashboard"><i class="fa fa-address-card"></i></span><span class="active">Dashboard </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('frontend.profile.view') }}">
                                    <span class="icons-dashboard"><i class="fa fa-user-circle"></i></span>My Profile
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('frontend.profile.edit',Auth::id()) }}">
                                    <span class="icons-dashboard"><i class="fa fa-edit"></i></span>Edit Profile
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('frontend.signer.index') }}">
                                    <span class="icons-dashboard"><i class="fa fa-venus-double" aria-hidden="true"></i></span>My Signers
                                </a>
                            </li>

                            <li class="dropdown">
                                <a data-toggle="collapse" data-target="#network">
                                    <span class="icons-dashboard"><i class="fa fa-handshake-o" aria-hidden="true"></i></span>My Network
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                    <span class="div-network">7</span>
                                </a>
                                <ul id="network" class="collapse">
                                    <li><a href="{{route('frontend.myNetwork')}}"><i class="fa fa-angle-double-right"></i>My Associates</a></li>
                                    <li><a href="{{route('frontend.received.requests')}}"><i class="fa fa-angle-double-right"></i>Received Requests</a></li>
                                    <li><a href="{{route('frontend.sent.requests')}}"><i class="fa fa-angle-double-right"></i>Sent Requests</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="javascript:void(0);" data-toggle="collapse" data-target="#Listing">
                                    <span class="icons-dashboard"><i class="fa fa-list-alt" aria-hidden="true"></i></span>My Listing
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                    <span class="div-listing">4</span>
                                </a>
                                <ul id="Listing" class="collapse">
                                    <li><a href="{{route('frontend.rents-home')}}"><i class="fa fa-angle-double-right"></i> Rent</a></li>
                                    <li><a href="{{route('frontend.sales-home')}}"><i class="fa fa-angle-double-right"></i> Sale</a></li>
                                    <li><a href="{{route('frontend.vacations-home')}}"><i class="fa fa-angle-double-right"></i>Vacational</a></li>
                                </ul>
                            </li>

                            <li class="dropdown">
                                <a href="javascript:void(0);" data-toggle="collapse" data-target="#Messages">
                                    <span class="icons-dashboard"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>My Messages
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                    <span class="div-message">4</span>
                                </a>
                                <ul id="Messages" class="collapse" class="dropdown-content">
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i> Inbox</a></li>
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i>Compose new</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('frontend.favorites') }}">
                                    <span class="icons-dashboard"><i class="fa fa-heart"></i></span>My Favorites
                                </a>
                            </li>
                            <li>
                            <li class="dropdown">
                                <a href="javascript:void(0);" data-toggle="collapse" data-target="#Documents">
                                    <span class="icons-dashboard"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>My Documents
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                    <span class="div-document">4</span>
                                </a>
                                <ul id="Documents" class="collapse">                                       
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i> Received</a></li>
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i> Send</a></li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a href="javascript:void(0);" data-toggle="collapse" data-target="#Offer">
                                    <span class="icons-dashboard"><i class="fa fa-cc-diners-club" aria-hidden="true"></i></span>My Offer
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                    <span class="div-offer">4</span>
                                </a>
                                <ul id="Offer" class="collapse">
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i> Received</a></li>
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i> Send</a></li>
                                </ul>
                            </li>
                            </li>
                            <li>
                                <a href="{{ route('frontend.learning.center') }}">
                                    <span class="icons-dashboard"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>Learning Center
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('frontend.auth.logout') }}">
                                    <span class="icons-dashboard"><i class="fa fa-sign-out" aria-hidden="true"></i></span>Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
        <div class="col-md-3 col-sm-4 sidenav hidden-xs">
            <div  class="left-dashboard-div">
                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul>
                        <li>
                            <a href="{{ route('frontend.user.dashboard') }}">
                                <span class="icons-dashboard"><i class="fa fa-address-card"></i></span><span class="bold">Dashboard </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontend.profile.view') }}">
                                <span class="icons-dashboard"><i class="fa fa-user-circle"></i></span>My Profile
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontend.profile.edit',Auth::id()) }}">
                                <span class="icons-dashboard"><i class="fa fa-edit"></i></span>Edit Profile
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontend.signer.index') }}">
                                <span class="icons-dashboard"><i class="fa fa-venus-double" aria-hidden="true"></i></span>My Signers
                            </a>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-network">
                                <span class="icons-dashboard"><i class="fa fa-handshake-o" aria-hidden="true"></i></span>My Network
                                <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                <span class="div-network">7</span>
                            </a>
                            <ul id="submenu-network" class="collapse">
                                <li><a href="{{route('frontend.myNetwork')}}"><i class="fa fa-angle-double-right"></i>My Associates</a></li>
                                <li><a href="{{route('frontend.received.requests')}}"><i class="fa fa-angle-double-right"></i>Received Requests</a></li>
                                <li><a href="{{route('frontend.sent.requests')}}"><i class="fa fa-angle-double-right"></i>Sent Requests</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Listing">
                                <span class="icons-dashboard"><i class="fa fa-list-alt" aria-hidden="true"></i></span>My Listing
                                <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                <span class="div-listing">4</span>
                            </a>
                            <ul id="submenu-Listing" class="collapse">
                                <li><a href="{{route('frontend.rents-home')}}"><i class="fa fa-angle-double-right"></i> Rent</a></li>
                                <li><a href="{{route('frontend.sales-home')}}"><i class="fa fa-angle-double-right"></i> Sale</a></li>
                                <li><a href="{{route('frontend.vacations-home')}}"><i class="fa fa-angle-double-right"></i>Vacational</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Messages">
                                <span class="icons-dashboard"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>My Messages
                                <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                <span class="div-message">4</span>
                            </a>
                            <ul id="submenu-Messages" class="collapse" class="dropdown-content">
                                <li><a href="#"><i class="fa fa-angle-double-right"></i> Inbox</a></li>
                                <li><a href="#"><i class="fa fa-angle-double-right"></i>Compose new</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('frontend.favorites') }}">
                                <span class="icons-dashboard"><i class="fa fa-heart"></i></span>My Favorites
                            </a>
                        </li>                        
                        <li class="dropdown">
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Documents">
                                <span class="icons-dashboard"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>My Documents
                                <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                <span class="div-document">4</span>
                            </a>
                            <ul id="submenu-Documents" class="collapse">                                       
                                <li><a href="#"><i class="fa fa-angle-double-right"></i> Received</a></li>
                                <li><a href="#"><i class="fa fa-angle-double-right"></i> Send</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Offer">
                                <span class="icons-dashboard"><i class="fa fa-cc-diners-club" aria-hidden="true"></i></span>My Offer
                                <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                <span class="div-offer">4</span>
                            </a>
                            <ul id="submenu-Offer" class="collapse">
                                <li><a href="{{route('frontend.recieved.offers')}}"><i class="fa fa-angle-double-right"></i> Received</a></li>
                                <li><a href="{{route('frontend.sent.offers')}}"><i class="fa fa-angle-double-right"></i> Send</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('frontend.learning.center') }}">
                                <span class="icons-dashboard"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>Learning Center
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontend.auth.logout') }}" >
                                <span class="icons-dashboard"><i class="fa fa-sign-out" aria-hidden="true"></i></span>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
<!--	<script>
            $(document).ready(function(){
              $('#myNavbar ul li a').click(function(){
//             alert('fdf');
                $('#myNavbar ul li a').toggleClass('active');
            });
            });
            </script>-->
        
       <script> 
        $(document).ready(function(){
  $('#myNavbar ul li a').click(function(){
    $('#myNavbar li a').removeClass("active");
    $(this).addClass("active");
});
});
</script>