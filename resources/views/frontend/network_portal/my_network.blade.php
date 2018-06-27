@extends ('frontend.layouts.app')

@section ('title', ('Associates'))

@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@endsection 
@section('content')
<div class="dashboard-page associates profile-view">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="profile-sidebar">                           
                                    <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal"><i class="fa fa-times-circle"></i></span></div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="myModal" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content text-center">
                                                <div class="modal-body">
                                                    <p>Are you sure you want to re-send the activation email to signer?</p>
                                                </div>
                                                <div class="modal-footer text-center">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR USERPIC -->
                                    <div class="profile-userpic">
                                        <img src="http://freezylist.lusites.xyz/storage/2018-06-22-09-41-05/gGEiTLSm4klNgzyTxKqf3tfU5WxcepjBsd1eGgix.jpeg" class="img-responsive" alt="profile photo">
                                    </div>

                                    <div class="profile-usermenu">
                                        <ul class="nav">
                                            <li>
                                                <p>
                                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                                    test111@yopmail.com </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                                    1234567890 </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                                                    NARWHAL REALTY, INC Resident Agents Inc. 8 The Green, STE R Dover, DE 19901

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-globe"></i>

                                                    NA

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-user"></i>

                                                    user

                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- END MENU -->
                                    <div class="profile-userbuttons text-center">
                                        <a href="#" type="button" class="btn btn-default">MORE INFO</a>
                                    </div>
                                </div><!--profile-sidebar--> 
                            </div>
                            <div class="col-md-6 col-sm-12 ">
                                <div class="profile-sidebar">                           
                                    <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal"><i class="fa fa-times-circle"></i></span></div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="myModal" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content text-center">
                                                <div class="modal-body">
                                                    <p>Are you sure you want to re-send the activation email to signer?</p>
                                                </div>
                                                <div class="modal-footer text-center">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR USERPIC -->
                                    <div class="profile-userpic">
                                        <img src="http://freezylist.lusites.xyz/storage/2018-06-22-09-41-05/gGEiTLSm4klNgzyTxKqf3tfU5WxcepjBsd1eGgix.jpeg" class="img-responsive" alt="profile photo">
                                    </div>

                                    <div class="profile-usermenu">
                                        <ul class="nav">
                                            <li>
                                                <p>
                                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                                    test111@yopmail.com </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                                    1234567890 </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                                                    NARWHAL REALTY, INC Resident Agents Inc. 8 The Green, STE R Dover, DE 19901

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-globe"></i>

                                                    NA

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-user"></i>

                                                    user

                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- END MENU -->
                                    <div class="profile-userbuttons text-center">
                                        <a href="#" type="button" class="btn btn-default">MORE INFO</a>
                                    </div>
                                </div><!--profile-sidebar--> 
                            </div>

                            <div class="col-md-6 col-sm-12 ">
                                <div class="profile-sidebar">                           
                                    <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal"><i class="fa fa-times-circle"></i></span></div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="myModal" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content text-center">
                                                <div class="modal-body">
                                                    <p>Are you sure you want to re-send the activation email to signer?</p>
                                                </div>
                                                <div class="modal-footer text-center">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR USERPIC -->
                                    <div class="profile-userpic">
                                        <img src="http://freezylist.lusites.xyz/storage/2018-06-22-09-41-05/gGEiTLSm4klNgzyTxKqf3tfU5WxcepjBsd1eGgix.jpeg" class="img-responsive" alt="profile photo">
                                    </div>

                                    <div class="profile-usermenu">
                                        <ul class="nav">
                                            <li>
                                                <p>
                                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                                    test111@yopmail.com </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                                    1234567890 </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                                                    NARWHAL REALTY, INC Resident Agents Inc. 8 The Green, STE R Dover, DE 19901

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-globe"></i>

                                                    NA

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-user"></i>

                                                    user

                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- END MENU -->
                                    <div class="profile-userbuttons text-center">
                                        <a href="#" type="button" class="btn btn-default">MORE INFO</a>
                                    </div>
                                </div><!--profile-sidebar--> 
                            </div>

                            <div class="col-md-6 col-sm-12 ">
                                <div class="profile-sidebar">                           
                                    <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal"><i class="fa fa-times-circle"></i></span></div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="myModal" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content text-center">
                                                <div class="modal-body">
                                                    <p>Are you sure you want to re-send the activation email to signer?</p>
                                                </div>
                                                <div class="modal-footer text-center">
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR USERPIC -->
                                    <div class="profile-userpic">
                                        <img src="http://freezylist.lusites.xyz/storage/2018-06-22-09-41-05/gGEiTLSm4klNgzyTxKqf3tfU5WxcepjBsd1eGgix.jpeg" class="img-responsive" alt="profile photo">
                                    </div>

                                    <div class="profile-usermenu">
                                        <ul class="nav">
                                            <li>
                                                <p>
                                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                                    test111@yopmail.com </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                                    1234567890 </p>
                                            </li>

                                            <li>
                                                <p>
                                                    <i class="fa fa-paper-plane-o" aria-hidden="true"></i>

                                                    NARWHAL REALTY, INC Resident Agents Inc. 8 The Green, STE R Dover, DE 19901

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-globe"></i>

                                                    NA

                                                </p>
                                            </li>
                                            <li>
                                                <p>
                                                    <i class="fa fa-user"></i>

                                                    user

                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- END MENU -->
                                    <div class="profile-userbuttons text-center">
                                        <a href="#" type="button" class="btn btn-default">MORE INFO</a>
                                    </div>
                                </div><!--profile-sidebar--> 
                            </div>
                        </div>                                                            
                    </div>
                </div>
            </div<!--right-dashboard-div-->           
        </div><!--col-9-->
    </div><!--row-->
</div><!--container-->
</div><!--dashboard-->


<!--<div class="col-md-9 col-sm-9">
    <div class="row">
        <div class="col-md-6">
            <h1>My Associates</h1>
        </div>
    </div>
<?php
if ($allAssociates->count()) {
    foreach ($allAssociates as $associate) {
        ?>
                                    <div class="row" style="margin-bottom: 15px;">
                                        <div class="row" id="home-rent-col">
                                            <div class="col-md-5 col-sm-5">
                                                <img src="http://www.freezylist.com/img/no_image_available.jpg" class="img-responsive" id="userimage" alt="Responsive image">
                                                <a href="{{ route('frontend.network.userDetails',$associate->to_user_id) }}"><button type="button" class="btn btn-default">MORE INFO...</button></a>
                                            </div>

                                            <div class="col-md-7 col-sm-7">
                                                <button data-toggle="modal" data-target="#confirm-delete">
                                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                </button>
                                                <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="err" id="add_err_fav_con"></div>
                                                                    <div class="col-md-12 col-sm-12" id="favdiv">
                                                                        <form class="form-horizontal usersignup-form" role="form" name="confirmfav" id="lease-agreement-form-login-favorite-confirm" method="post">
                                                                            <div id="usersignip-form">
                                                                                <div class="form-group">
                                                                                    <div>
                                                                                        <p>Are you sure you want to remove this user from your network list?</p>
                                                                                        <a href="{{ route('frontend.delete.connection',$associate->to_user_id) }}" class="btn btn-default" style="width: 100px;">Confirm</a>
                                                                                        <input type="button" class="btn btn-default" name="cancel" id="inputbutton" data-dismiss="modal" value="Cancel" style="width: 100px;">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <p>&nbsp;</p>
                                                @if($associate->request_to_user->user_profile)
                                                <p>{{ $associate->request_to_user->user_profile->full_name }}</p>
                                                @endif
                                                @if($associate->request_to_user->business_profile)
                                                <p>{{ $associate->request_to_user->business_profile->company_name }}</p>
                                                @endif
                                                <table class="table">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="2">Address : @if($associate->request_to_user->address){{ $associate->request_to_user->address }} @else NA @endif</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">City : @if($associate->request_to_user->city){{ $associate->request_to_user->city }} @else NA @endif</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">State : @if($associate->request_to_user->city) <?php echo findState($associate->request_to_user->state_id); ?> @else NA @endif</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">County : @if($associate->request_to_user->county){{ $associate->request_to_user->county }} @else NA @endif</td>
                                                        </tr>
                                                        <tr>
                                                            @if($associate->request_to_user->user_profile)
                                                            <td colspan="2">Account Type : User</td>
                                                            @endif
                                                            @if($associate->request_to_user->business_profile)
                                                            <td colspan="2">Account Type : Business</td>
                                                            @endif
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
        <?php
    }
} else {
    
}
?>
</div>-->

@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {



</script>
@endsection