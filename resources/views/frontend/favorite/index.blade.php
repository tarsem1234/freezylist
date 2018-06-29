@extends('frontend.layouts.app')

@section('title', app_name() . ' | Favorites')
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
<div class="dashboard-page associates profile-view listing">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="right-dashboard-div-text">
                        <div class="">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 main-listing-div">
                                    <div class="">
                                        <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal-11"><i class="fa fa-times-circle"></i></span></div>
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal-11" role="dialog">
                                            <div class="modal-dialog">
                                                <!-- Modal content-->
                                                <div class="modal-content text-center">
                                                    <div class="modal-body">
                                                        <p>Are you sure you want to remove this user from your network list?</p>
                                                    </div>
                                                    <div class="modal-footer text-center">
                                                        <a href="http://freezylist.lusites.xyz/network/delete-connection/11" class="btn btn-default">Confirm</a>
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- SIDEBAR USERPIC -->
                                        <div class="col-md-6 col-sm-12">
                                            <div class="listing-div-img">
                                                <img src="http://freezylist.lusites.xyz/storage/2018-06-21-06-15-23/4F6QXeEwiBK28mMnIukzcUYmkKmMNqiICa7h9SEz.jpeg"  class="img-responsive" alt="profile photo">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12">
                                            <div class="listing-div">
                                                <h4>94 East 4th Street</h4>
                                                <p>State : New York</p>
                                                <p>Home Type : Single Family Home</p>
                                                <p>Built Year : 1998</p>
                                            </div>
                                            <div class="listing-div-icons">
                                                <span class="icon-listing-div">
                                                    <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                                                </span>
                                                <span class="icon-listing-div">
                                                    <p><i class="fa fa-square color-black" aria-hidden="true"></i>500</p>
                                                </span>

                                                <span class="icon-listing-div">
                                                    <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                                                </span>
                                                <span class="icon-listing-div">
                                                    <p><i class="fa fa-usd color-green" aria-hidden="true"></i>11000</p>
                                                </span>
                                            </div>
                                            <table>
                                                <tbody>
                                                    <tr>
                                                    <td class="green">
                                                        List Price : $1000000
                                                    </td>
                                                    <td class="black">
                                                        <a href="">more info</a>
                                                    </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div><!--profile-sidebar-->
                                </div>
                            </div> 
                           
                        </div>
                    </div>
                </div>
            </div<!--right-dashboard-div-->           
        </div><!--col-9-->
    </div><!--row-->
</div><!--container-->
</div><!--dashboard-->
@endsection
@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?region=usa&key=AIzaSyC11rgDxrNC5An9e2ez7Exq1v93PMjRSH0&libraries=places" type="text/javascript"></script>
<script>
</script>
@endsection
