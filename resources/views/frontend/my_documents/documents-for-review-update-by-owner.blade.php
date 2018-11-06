@extends ('frontend.layouts.app')
@section ('title', ('Documents For download By Owner'))   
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
                                <h4 class="pull-left">My Sent Documents</h4>                          
                            </div>
                        </div>
                        <div id="tabs" class="col-md-12">
                            <ul  class="nav nav-pills">
                                <li class="active">
                                    <a  href="#Rent" data-toggle="tab">Rent</a>
                                </li>
                                <li><a href="#Sale" data-toggle="tab">Sale</a>
                                </li>
                            </ul>
                            <div class="tab-content clearfix">
                                <div class="tab-pane active" id="Rent">
                                    <div class="table-responsive">
                                        <table class="table table-striped ">
                                            <thead>
                                                <tr>
                                                    <th class="text-left">Title</th>
                                                    <th class="text-left">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Sale Agreement :</td>
                                                    <td> <a href="{{route('frontend.saleAgreementSignPdf')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                                <tr>
                                                    <td>Property Condition Disclaimer :</td>
                                                    <td> <a href="{{route('frontend.propertyDisclaimerSignPdf','37')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                                <tr>
                                                    <td>Lead-Based Paint Disclosure :</td>
                                                    <td> <a href="{{route('frontend.leadBasedSignPdf','37')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                            </tbody>
                                        </table><!--table-->
                                    </div>

                                    <div class="btns-green-blue btns-text-align-right text-right">
                                        <div class="col-sm-12">
                                            <a class="btn button btn-blue" href="{{ route('frontend.receivedDocumentDetailsRent') }}">Back</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="Sale">
                                    <div class="table-responsive">
                                        <table class="table table-striped ">
                                            <thead>
                                                <tr>
                                                    <th class="text-left">Title</th>
                                                    <th class="text-left">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Sale Agreement :</td>
                                                    <td> <a href="{{route('frontend.saleAgreementSignPdf')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                                <tr>
                                                    <td>Property Condition Disclaimer :</td>
                                                    <td> <a href="{{route('frontend.propertyDisclaimerSignPdf','37')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                                <tr>
                                                    <td>VA/FHA Loan Addendum :</td>
                                                    <td> <a href="{{route('frontend.VaFhsSignPdf')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                                <tr>
                                                    <td>Advisory to Buyers and Sellers :</td>
                                                    <td> <a href="{{route('frontend.advisorySignPdf')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                                <tr>
                                                    <td>Lead-Based Paint Disclosure :</td>
                                                    <td> <a href="{{route('frontend.leadBasedSignPdf','37')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                                <tr>
                                                    <td>Post Closing Occupancy Agreement :</td>
                                                    <td> <a href="{{route('frontend.postClosingSignPdf')}}" target="_blank"> Download / Print</a></td>
                                                </tr>
                                            </tbody>
                                        </table><!--table-->
                                    </div>

                                    <div class="btns-green-blue btns-text-align-right text-right">
                                        <div class="col-sm-12">
                                            <a class="btn button btn-blue" href="{{ route('frontend.receivedDocumentDetailsRent') }}">Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection