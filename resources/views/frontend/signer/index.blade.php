@extends ('frontend.layouts.app')

@section ('title', ('Signer'))
{{ Html::style(mix('css/dashboard.css')) }}
{{ Html::style(mix('css/forum.css')) }}
@section('content')

<div class="dashboard-page signer-page forum-page">    
    <div class="container">
        <div class="row content">
            <div class="col-md-3 col-sm-4 sidenav hidden-xs">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">

                        <div class="row"> 
                            <div class="col-md-6 col-xs-12 col-sm-6 col-lg-6">
                                <h4>My Signer</h4>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 col-lg-6" style="text-align:right; padding:0px!important">
                                <a href="{{ route('frontend.signer.create') }}"><button class="btn btn-primary btn-lg" id="addlisting-btn"> Add New Signers </button></a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="table-responsive">
                                <table class="table table-striped ">
                                    <thead>
                                        <tr>
                                        <th>Signer Name</th>
                                        <th>Signer Email</th>
                                        <th>Profile Status</th>
                                        <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="inactive">Inactive</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="active">Active</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="inactive">Inactive</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="active">Active</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="inactive">Inactive</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="inactive">Inactive</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="inactive">Inactive</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="active">Active</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="inactive">Inactive</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to re-send the activation email to signer?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Confirm</button>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                        </tr>
                                        <tr>
                                        <td>xxxxxx</td>
                                        <td class="blue-text">xxxxxx.luminoguruz@gmail.com</td>
                                        <td class="active">Active</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-trash-o"></i> </span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-paper-plane"></i></span>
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
                                        </td>
                                        </tr>
                                    </tbody>
                                </table><!--table-->

                            </div><!-- col-md-12 -->
                        </div>
                    </div>
                </div>
            </div>
  <!--<div class="col-md-9 col-sm-9 col-lg-9 col-xs-12" id="myprofile-text">
    <div class="">
        <?php if ($signers->count()) { ?>
            <table class="tablemsg table-bordered">
                <thead>
                    <tr>
                    <th>Signer Name</th>
                    <th>Signer Email</th>
                    <th>Profile Status</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($signers as $sign) { ?>
                        <tr>
                            @if($sign->invited_users->user_profile)
                        <td>{{ $sign->invited_users->user_profile->full_name }}</td>
                        @elseif($sign->invited_users->business_profile)
                        <td>{{$sign->invited_users->business_profile->company_name}}</td>
                        @else
                        <td>{{$sign->invited_users->name}}</td>
                        @endif
                        <td>{{$sign->invited_users->email}}</td>
                        @if($sign->invited_users->status == config('constant.inverse_signer_status.Active'))
                        <td><span style="color:red;">Active</span> </td>
                        @else
                        <td><span style="color:red;">Inactive</span> </td>
                        @endif
                        <td>
                            @if($sign->invited_users->status == config('constant.inverse_signer_status.Active'))
                            <a href="{{ route('frontend.network.userDetails',$sign->invited_user_id) }}" style="cursor:pointer;">View</a>
                            /
                            @endif
                            <a href="" data-id="1" data-toggle="modal" data-target="#confirm-delete" style="cursor:pointer;">Delete</a>
                            @if($sign->invited_users->status == config('constant.inverse_signer_status.Inctive'))
                            /<a href="" data-id="1" data-toggle="modal" data-target="#confirm-resend" style="cursor:pointer;">Re-Send Activation Email </a>
                            @endif
                            <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="err" id="add_err"></div>
                                                <div class="col-md-12 col-sm-12" id="favdiv">
                                                    <div id="usersignip-form">
                                                        <div class="form-group">
                                                            <div>
                                                                <p>Are you sure you want to delete this partner from your list?</p>
                                                                <a href="{{ route('frontend.delete.signer',$sign->id) }}" class="btn btn-default" id="" style="width: 100px;">Confirm</a>
                                                                <a href="" class="btn btn-default" data-dismiss="modal" style="width: 100px;">Cancel</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade" id="confirm-resend" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="err" id="add_err1"></div>
                                                <div class="col-md-12 col-sm-12" id="favdiv">
                                                    <div id="usersignip-form">
                                                        <div class="form-group">
                                                            <div>
                                                                <p>Are you sure you want to re-send the activation email to signer?</p>
                                                                <a href="{{ route('frontend.resend.activation',$sign->invited_users->id) }}" class="btn btn-default" id="" style="width: 100px;">Confirm</a>
                                                                <a href="" class="btn btn-default" data-dismiss="modal" style="width: 100px;">Cancel</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</div>-->           
        </div>
    </div>
</div>
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {


    });
</script>
@endsection