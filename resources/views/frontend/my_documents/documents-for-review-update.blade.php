@extends ('frontend.layouts.app')
@section ('title', ('Documents For Review Update By Owner'))  
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>#submenu-Documents{ font-weight: bold;color: #000;}</style>
@endsection  
@section('content')
<div class="forum-page signer-page dashboard-page left-content-table">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">  
                            <div class="col-md-12">
                                <h4 class="pull-left">My Received Documents</h4>                          
                            </div>
                        </div>
                        <table class="table">  
                            <thead>
                                <tr>
                                <th class="text-left">Title</th> 
                                <th class="text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <td>Sale Agreement :</td>
                                <td> <a href="#" type="button" class="btn btn-info btn-lg icon-btn" title="View"><i class="fa fa-eye" aria-hidden="true"></i></a></td>                                                                  
                                </tr>
                                <tr>
                                <td>Property Condition Disclaimer :</td>
                                <td> <a href="#" type="button" class="btn btn-info btn-lg icon-btn" title="View"><i class="fa fa-eye" aria-hidden="true"></i></a></td> 
                                </tr> 
                                <tr>
                                <td>VA/FHA Loan Addendum:</td>
                                <td> <a href="#" type="button" class="btn btn-info btn-lg icon-btn" title="View"><i class="fa fa-eye" aria-hidden="true"></i></a></td> 
                                </tr>
                                <tr>
                                <td>Advisory to Buyers and Sellers :</td>
                                <td> <a href="#" type="button" class="btn btn-info btn-lg icon-btn" title="View"><i class="fa fa-eye" aria-hidden="true"></i></a></td> 
                                </tr>
                                <tr>
                                <td>Lead-Based Paint Disclosure :</td>
                                <td> <a href="#" type="button" class="btn btn-info btn-lg icon-btn" title="View"><i class="fa fa-eye" aria-hidden="true"></i></a></td> 
                                </tr>
                                <tr>
                                <td>Post Closing Occupancy Agreement :</td>
                                <td> <a href="#" type="button" class="btn btn-info btn-lg icon-btn" title="View"><i class="fa fa-eye" aria-hidden="true"></i></a></td>                                                                                                     
                                </tr>
                            </tbody>
                        </table><!--table-->
                        <div class="btns-green-blue btns-text-align-right text-right mr-top">
                            <div class="col-sm-12">                   
                                <a class="btn btn-green" href="{{ route('frontend.downloadDocuments') }}">Download Documents</a>
                                <a class="btn btn-blue" href="{{ route('frontend.receivedDocuments') }}">Back</a>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

