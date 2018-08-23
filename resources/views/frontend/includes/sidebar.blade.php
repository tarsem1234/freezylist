<div class="sidebar">
    <div class="col-md-3 col-sm-4 sidenav">
        <div  class="left-dashboard-div">
            <nav class="navbar navbar-default">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul>
                            <li>
                                <a id="dashboard" href="{{ route('frontend.user.dashboard') }}">
                                    <span class="icons-dashboard"><i class="fa fa-address-card"></i></span><span class="">Dashboard </span>
                                </a>
                            </li>

                            <li>
                                <a id="myprofile" href="{{ route('frontend.profile.view') }}">
                                    <span class="icons-dashboard"><i class="fa fa-user-circle"></i></span>My Profile
                                </a>
                            </li>
                            <li>
                                <a id="editprofile" href="{{ route('frontend.profile.edit',Auth::id()) }}">
                                    <span class="icons-dashboard"><i class="fa fa-edit"></i></span>Edit Profile
                                </a>
                            </li>
                            <li>
                                <a id="mysigner" href="{{ route('frontend.signer.index') }}">
                                    <span class="icons-dashboard"><i class="fa fa-venus-double" aria-hidden="true"></i></span>My Signers
                                </a>
                            </li>
                            <li class="dropdown">
                                <a id="myassociates" href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-network">
                                    <span class="icons-dashboard"><i class="fa fa-handshake-o" aria-hidden="true"></i></span>My Network
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                    <span class="div-network">7</span>
                                </a>
                                <ul id="submenu-network" class="collapse">
                                    <li><a class="my_network1" id="myassociates1" href="{{route('frontend.myNetwork')}}"><i class="fa fa-angle-double-right"></i>My Associates</a></li>
                                    <li><a class="my_network1" id="recieverequest" href="{{route('frontend.received.requests')}}"><i class="fa fa-angle-double-right"></i>Received Requests<span class="div-listing pull-right right">4</span></a></li>
                                    <li>
                                        <span class="pull-left">
                                        <a id="sentrequest" href="{{route('frontend.sent.requests')}}">
                                            <i class="fa fa-angle-double-right"></i>Sent Requests 
                                            </a>
                                        </span>
                                    <span class="div-listing pull-right">3</span>
                                    </li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a id="rent-pages" href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Listing">
                                    <span class="icons-dashboard"><i class="fa fa-list-alt" aria-hidden="true"></i></span>My Listing
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>                              
                                </a>
                                <ul id="submenu-Listing" class="collapse">
                                    <li><a href="{{route('frontend.property.rentsList')}}"><i class="fa fa-angle-double-right"></i> Rent</a></li>
                                    <li><a href="{{route('frontend.property.salesList')}}"><i class="fa fa-angle-double-right"></i> Sale</a></li>
                                    <li><a href="{{route('frontend.property.vacationsList')}}"><i class="fa fa-angle-double-right"></i>Vacational</a></li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a id="messages" href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Messages">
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
                                <a id="myfavorites" href="{{ route('frontend.favorites') }}">
                                    <span class="icons-dashboard"><i class="fa fa-heart"></i></span>My Favorites
                                </a>
                            </li>                        
                            <li class="dropdown"> 
                                <a href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Documents">
                                    <span class="icons-dashboard"><i class="fa fa-id-card-o" aria-hidden="true"></i></span>My Documents
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
<!--                                    <span class="div-document">4</span>-->
                                </a>
                                <ul id="submenu-Documents" class="collapse">                                       
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i> Received</a></li>
                                    <li><a href="#"><i class="fa fa-angle-double-right"></i> Send</a></li>
                                </ul>
                            </li>
                            <li class="dropdown">
                                <a id="Offer" href="javascript:void(0);" data-toggle="collapse" data-target="#submenu-Offer">
                                    <span class="icons-dashboard"><i class="fa fa-cc-diners-club" aria-hidden="true"></i></span>My Offer
                                    <span class="arrow-dashboard"><i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                    <span class="div-offer">4</span>
                                </a>
                                <ul id="submenu-Offer" class="collapse">
                                    <li><a href="{{route('frontend.recieved.offers')}}"><i class="fa fa-angle-double-right"></i> Received</a><span class="div-document right">4</span></li>
                                    <li><a href="{{route('frontend.sent.offers')}}"><i class="fa fa-angle-double-right"></i> Send</a><span class="div-document right">4</span></li>
                                </ul>
                            </li>
                            <li>
                                <a id="learning_center"  href="{{ route('frontend.learning.center') }}">
                                    <span class="icons-dashboard"><i class="fa fa-file-text-o" aria-hidden="true"></i></span>Learning Center
                                </a>
                            </li>
                            <li>
                                <a id="logout" href="{{ route('frontend.auth.logout') }}" >
                                    <span class="icons-dashboard"><i class="fa fa-sign-out" aria-hidden="true"></i></span>Logout
                                </a>
                            </li>
                        </ul>
                </div><!-- /.navbar-collapse -->
            </nav>
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
<script>

$(document).ready(function () {
    $('#myNavbar ul li a').click(function () {
        $('#myNavbar li a').removeClass("active");
        $(this).addClass("active");
    });
});

//$(document).click(function (e) {
//    e.stopPropagation();
//    var container = $(".dropdown");
//
//    //check if the clicked area is dropdown or not
//    if (container.has(e.target).length === 0) {
//        $('.collapse').hide();
//    }
//}); 


</script>
