@extends ('frontend.layouts.app')

@section ('title', ('Signer'))

@section('content')

<div class="col-md-9 col-sm-9 col-lg-9 col-xs-12" id="myprofile-text">
    <div class="col-md-6 col-xs-12 col-sm-6 col-lg-6">
        <h4>My Signers</h4>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12 col-lg-6" style="text-align:right; padding:0px!important">
        <a href="{{ route('frontend.signer.create') }}"><button class="btn btn-primary btn-lg" id="addlisting-btn"> Add New Signers </button></a>
    </div>
    <div class="">
        <?php if($signers->count()){ ?>
        <table class="tablemsg table-bordered">
            <thead>
                <tr>
                    <th>Signer Name</th>
                    <th>Signer Email</th>
                    <th>Profile Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        <?php foreach($signers as $sign){ ?>
            <tbody>
                <tr>
                    @if($sign->invited_users->user_profile)
                    <td>{{ $sign->invited_users->user_profile->full_name }}</td>
                    @endif
                    @if($sign->invited_users->business_profile)
                    <td>{{$sign->invited_users->business_profile->company_name}}</td>
                    @endif
                    <td>{{$sign->invited_users->email}}</td>
                    @if($sign->status == config('constant.signer_status.1'))
                    <td><span style="color:red;">Active</span> </td>
                    @else
                    <td><span style="color:red;">Inactive</span> </td>
                    @endif
                    <td>
                        <a data-href="my-partners.php?partnerid=241" data-id="1" data-toggle="modal" data-target="#confirm-delete_241" style="cursor:pointer;">Delete</a>
                        /<a data-href="my-partners.php?partnerid=241&amp;msg=resent" data-id="1" data-toggle="modal" data-target="#confirm-resend" style="cursor:pointer;">Re-Send Activation Email </a>
                        <div class="modal fade" id="confirm-delete_241" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="err" id="add_err"></div>
                                            <div class="col-md-12 col-sm-12" id="favdiv">
                                                <form class="form-horizontal usersignup-form" role="form" name="confirmfav" id="lease-agreement-form-login-favorite-confirm" method="post">
                                                    <div id="usersignip-form">
                                                        <div class="form-group">
                                                            <div>
                                                                <p>Are you sure you want to delete this partner from your list?</p>
                                                                <input type="button" class="btn btn-default" name="submit" id="inputbutton" value="Confirm" onclick="deleterecord('241', '236');" style="width: 100px;">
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
                        <div class="modal fade" id="confirm-resend" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="err" id="add_err1"></div>
                                            <div class="col-md-12 col-sm-12" id="favdiv">
                                                <form class="form-horizontal usersignup-form" role="form" name="confirmfav" id="lease-agreement-form-login-favorite-confirm" method="post">
                                                    <div id="usersignip-form">
                                                        <div class="form-group">
                                                            <div>
                                                                <p>Are you sure you want to re-send the activation email to signer?</p>
                                                                <input type="button" class="btn btn-default" name="submit" id="inputbutton" value="Confirm" onclick="resendrecord('241', '236', 'testsign222@yopmail.com');" style="width: 100px;">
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
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>
        <?php } ?>

    </div>
</div>

@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {



</script>
@endsection