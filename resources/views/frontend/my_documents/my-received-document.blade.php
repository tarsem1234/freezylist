@extends ('frontend.layouts.app') 
@section ('title', ('My Recevied Document'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>#submenu-Documents{ font-weight: bold;color: #000;}
.left-content-table{
    .table > tbody > tr > td, .table > tbody > tr > th {
        text-align: left!important; 
    }   
}</style>
@endsection  
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar') 
            <div class="col-md-9 col-sm-8" style="text-align: left !important;">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">  
                            <div class="col-md-12">
                                <h4 class="pull-left">My Recieved Documents</h4>                          
                            </div>
                        </div>
                        <div class="table-responsive">

                            <table class="table table-striped ">
                                <thead>
                                    <tr>
                                    <th>Sr. No.</th>
                                    <th>Type</th>
                                    <th>Offer Price</th>
                                    <th>Documents Sent To</th>
                                    <th>Property ID</th>
                                    <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr> 
                                    <td>Amonia</td>
                                    <td>rent</td>
                                    <td>$2345</td>
                                    <td>freezylist name</td>
                                    <td>123456</td> 
                                    <td><a href="">Document Details</a></td>                                                                   
                                    </tr>
                                </tbody>
                            </table><!--table-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection