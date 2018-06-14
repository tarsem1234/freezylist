@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('content')
<div class="col-md-9 col-sm-9">
    <h4>My Received Requests</h4>
    <div class="table-responsive">
        <div id="previewmessage" style="margin:10px; text-align:center;"></div>
        <table class="tablemsg table-bordered">
            <thead>
                <tr>
                    <th>Request From</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th colspan="2" style="width: 30px; text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <a href="userprofile.php?id=237">test222</a>
                    </td>
                    <td>2018-06-14 05:15:51</td>
                    <td>pending</td>
                    <td>
                        <form id="imageform" style="text-align:center; cursor:pointer;" method="post" enctype="multipart/form-data" action="accept_request.php?requestid=136&amp;uname=test222@yopmail.com&amp;name=test222">
                            <a id="friendreq" action="accept_request.php?requestid=136&amp;uname=test222@yopmail.com&amp;name=test222">Accept</a>
                        </form>
                    </td>
                    <td>
                        <a data-href="pendingrequests.php?requestid=136" data-id="1" data-toggle="modal" data-target="#confirm-reject_136" style="cursor:pointer;">Reject</a>
                        <div class="modal fade" id="confirm-reject_136" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                                                                <p>Are you sure you want to reject this request?</p>
                                                                <input type="button" class="btn btn-default" name="submit" id="inputbutton" value="Confirm" onclick="rejectrecord('136', '231');" style="width: 100px;">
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
        </table>


    </div>
</div>
@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {



</script>
@endsection