@extends('frontend.layouts.app')

@section('title', app_name() . ' | Favorites')
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
<div class="dashboard-page associates profile-view listing">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')
            <div class="row col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="right-dashboard-div-text">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 main-listing-div">
                                <div class="">
                                    <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal-2"><i class="fa fa-times-circle"></i></span></div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="myModal-2" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content text-center">
                                                <div class="modal-body">
                                                    <p>Are you sure you want to remove this user from your favorite list?</p>
                                                </div>
                                                <div class="modal-footer text-center">
                                                    <a href="#" class="btn btn-default">Confirm</a>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR USERPIC -->
                                    <div class="col-md-6 col-sm-12">
                                        <div class="listing-div-img">
                                            <img src="http://freezylist.lusites.xyz/uploads/08-05-18-10-57-03-baby-foxes-pictur33es-7.jpg" class="img-responsive" alt="profile photo">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="listing-div">
                                            <h4>sdg4</h4>
                                            <p>State : Alabama</p>
                                            <p>Home Type : Single Family Home</p>
                                            <p>Built Year : 2112</p>
                                        </div>
                                        <div class="listing-div-icons">
                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                                            </span>
                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>3500</p>
                                            </span>

                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                                            </span>
                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-usd color-green" aria-hidden="true"></i>10000</p>
                                            </span>
                                        </div>
                                        <table>
                                            <tbody>
                                                <tr>
                                                <td class="green">
                                                    List Price : 10000
                                                </td>
                                                <td class="black">
                                                    <a href="">more info</a>
                                                </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        
                                        
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <div class="text-center">
                                                        <a href="#" class="btn btn-default">PREVIEW LISTING</a>
                                                        <a href="#" class="btn btn-default">EDIT</a>
                                                        <a href="#" class="btn btn-default">MANAGE AVAILABILITY</a>
                                                        <a href="#" class="btn btn-default">ADD DISCLOSURE</a>
                                                        <a href="#" class="btn btn-default">ADD LEAD-BASED PAINT HAZARDS</a>                                                   
                                        </div>
                                    </div>
                                </div><!--profile-sidebar-->
                            </div>
                        </div>
                    
                    
                        <div class="row">
                            <div class="col-md-12 col-sm-12 main-listing-div">
                                <div class="">
                                    <div class="cross-div"><span type="button" class="cross" data-toggle="modal" data-target="#myModal-2"><i class="fa fa-times-circle"></i></span></div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="myModal-2" role="dialog">
                                        <div class="modal-dialog">
                                            <!-- Modal content-->
                                            <div class="modal-content text-center">
                                                <div class="modal-body">
                                                    <p>Are you sure you want to remove this user from your favorite list?</p>
                                                </div>
                                                <div class="modal-footer text-center">
                                                    <a href="#" class="btn btn-default">Confirm</a>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- SIDEBAR USERPIC -->
                                    <div class="col-md-6 col-sm-12">
                                        <div class="listing-div-img">
                                            <img src="http://freezylist.lusites.xyz/uploads/08-05-18-10-57-03-baby-foxes-pictur33es-7.jpg" class="img-responsive" alt="profile photo">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="listing-div">
                                            <h4>sdg4</h4>
                                            <p>State : Alabama</p>
                                            <p>Home Type : Single Family Home</p>
                                            <p>Built Year : 2112</p>
                                        </div>
                                        <div class="listing-div-icons">
                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-bed color-green" aria-hidden="true"></i>2</p>
                                            </span>
                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-square color-black" aria-hidden="true"></i>3500</p>
                                            </span>

                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-bath color-black" aria-hidden="true"></i>1</p>
                                            </span>
                                            <span class="icon-listing-div">
                                                <p><i class="fa fa-usd color-green" aria-hidden="true"></i>10000</p>
                                            </span>
                                        </div>
                                        <table>
                                            <tbody>
                                                <tr>
                                                <td class="green">
                                                    List Price : 10000
                                                </td>
                                                <td class="black">
                                                    <a href="">more info</a>
                                                </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        
                                        
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <div class="text-center">
                                                        <a href="#" class="btn btn-default link-button">PREVIEW LISTING</a>
                                                        <a href="#" class="btn btn-default link-button">EDIT</a>
                                                        <a href="#" class="btn btn-default link-button">MANAGE AVAILABILITY</a>
                                                        <a href="#" class="btn btn-default link-button">ADD DISCLOSURE</a>
                                                        <a href="#" class="btn btn-default link-button">ADD LEAD-BASED PAINT HAZARDS</a>                                                   
                                        </div>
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
@endsection
@section('after-scripts')
</script>
@endsection


