@extends ('frontend.layouts.app')

@section ('title', ('Received Requests'))
{{ Html::style(mix('css/dashboard.css')) }}
{{ Html::style(mix('css/forum.css')) }}

@section('content')

<div class="forum-page signer-page dashboard-page associates profile-view">    
    <div class="container">
        <div class="row content">
                @include('frontend.includes.sidebar')           
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <h4>My Received Requests</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="table-responsive">
                                <table class="table table-striped ">
                                    <thead>
                                        <tr>
                                        <th>Request From</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                      <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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
                                         <tr>
                                        <td>xxxxxx</td>
                                        <td>2018-06-19 / 07:54:06</td>
                                        <td>Pending</td>
                                        <td><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-check" aria-hidden="true"></i></span>
                                        <span type="button" class="btn btn-info btn-lg icon-btn" data-toggle="modal" data-target="#myModal"><i class="fa fa-times" aria-hidden="true"></i></span>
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