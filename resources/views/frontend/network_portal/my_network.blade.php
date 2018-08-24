@extends ('frontend.layouts.app')
@section ('title', ('Associates'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>#myassociates{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="dashboard-page associates profile-view signer-page">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <h4>My Associates</h4>
                        <div class="row">  
                            <?php if ($allAssociates->count()) { ?>
                                @foreach($allAssociates as $associate) 
                                <div class="col-md-6 col-sm-12">
                                    <div class="profile-sidebar">
                                        <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal-{{$associate->id}}"><i class="fa fa-times-circle"></i></span></div>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal-{{$associate->id}}" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content text-center">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to remove this user from your network list?</p>
                                                    </div>
                                                    <div class="text-center text-center btns-green-blue small-buttons">
                                                        <a href="{{ route('frontend.delete.connection',$associate->id) }}" class="btn btn-green">Confirm</a>
                                                        <button type="button" class="button btn-blue" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- SIDEBAR USERPIC -->
                                        <div class="profile-userpic">
                                            @if($associate->request_to_user->image)
                                            <img src="{{asset("storage/".$associate->request_to_user->image)}}" style="height: 100%;" class="img-responsive" alt="profile photo">
                                            @else
                                            <img src="{{asset('img/frontend/no_image_available.jpg')}}" style="height: 100%;" class="img-responsive" alt="profile photo">
                                            @endif
                                        </div>
                                        <div class="profile-usermenu">
                                            <ul class="nav">
                                                <li>
                                                    <i class="fa fa-envelope-o pull-left" aria-hidden="true"></i>
                                                    <p>{{$associate->request_to_user->email}}</p>
                                                </li>

                                                <li>
                                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                                    <p>{{$associate->request_to_user->phone_no}} </p>
                                                </li>

                                                <li>
                                                    <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
                                                    <p>                                                        
                                                        @if($associate->request_to_user->user_profile)
                                                        {{$associate->request_to_user->user_profile->address}}
                                                        @endif
                                                        @if($associate->request_to_user->business_profile)
                                                        {{$associate->request_to_user->business_profile->company_address}}
                                                        @endif
                                                    </p>
                                                </li>
                                                <li>
                                                    <i class="fa fa-globe"></i>
                                                    <p>
                                                        {{$associate->request_to_user->county}}

                                                    </p>
                                                </li>
                                                <li>
                                                    <i class="fa fa-user"></i>
                                                    <p>
                                                        @if($associate->request_to_user->user_profile)
                                                        User
                                                        @endif
                                                        @if($associate->request_to_user->business_profile)
                                                        Business
                                                        @endif
                                                    </p>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- END MENU -->
                                        <div class="btns-green-blue text-center">
                                            <a href="{{ route('frontend.messages.conversation',encrypt($associate->to_user_id)) }}" type="button" class="btn btn-green">Send Message</a>
                                            <a href="{{ route('frontend.network.userDetails',$associate->to_user_id) }}" type="button" class="btn btn-blue">MORE INFO</a>
                                        </div>
                                    </div><!--profile-sidebar-->

                                </div>
                                @endforeach
                            </div>

                        <?php } else { ?>
                            <h4 class="no-data">No Associates Found.</h4>
                        <?php } ?>                                                          
                    </div>
                </div>
            </div<!--right-dashboard-div-->           
        </div><!--col-9-->
    </div><!--row-->
</div><!--container-->
</div><!--dashboard-->
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {



</script>
@endsection