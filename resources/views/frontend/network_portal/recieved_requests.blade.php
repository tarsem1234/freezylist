@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('content')
<div class="col-md-9 col-sm-9">
    <h4>My Received Requests</h4>
    <div class="">
        <div id="previewmessage" style="margin:10px; text-align:center;"></div>
        <?php if (!$requests->count()) { ?>
            <div class="row" id="home-rent-col" style="min-height:30px;">
                <div class="col-md-7 col-sm-7" align="center" style="width:100%!important;">
                    You don't have any new requests pending for approval.&nbsp;</div>
            </div>
        <?php } else { ?>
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
                    @foreach($requests as $request)
                    <tr>
                        <td>
                            @if($request->request_from_user->user_profile)
                            <a href="{{route('frontend.network.userDetails',$request->request_from_user->id)}}">{{$request->request_from_user->user_profile->full_name}}</a>
                            @endif
                            @if($request->request_from_user->business_profile)
                            <a href="{{route('frontend.network.userDetails',$request->request_from_user->id)}}">{{$request->request_from_user->business_profile->company_name}}</a>
                            @endif
                        </td>
                        <td>{{$request->created_at}}</td>
                        <td>@if($request->status==0) Pending @else Accepted @endif</td>
                        <td>
                            <a id="friendreq" href="{{ route('frontend.accept.request',$request->from_user_id) }}">Accept</a>
                        </td>
                        <td>
                            <a data-href="" data-toggle="modal" data-target="#confirm-reject" style="cursor:pointer;">Reject</a>
                            <div class="modal fade" id="confirm-reject" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="err" id="add_err_fav_con"></div>
                                                <div class="col-md-12 col-sm-12" id="favdiv">
                                                    <div id="usersignip-form">
                                                        <div class="form-group">
                                                            <div>
                                                                <p>Are you sure you want to reject this request?</p>
                                                                <a href="{{ route('frontend.reject.request',$request->from_user_id) }}" class="btn btn-default" style="width: 100px;">Reject</a>
                                                                <input type="button" class="btn btn-default" name="cancel" id="inputbutton" data-dismiss="modal" value="Cancel" style="width: 100px;">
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
                    @endforeach
                </tbody>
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