@extends ('frontend.layouts.app')
@section ('title', ('Sd Rent Lease Agreement By Landlord')) 
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }}  
@endsection 
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common dis-que register-page">
    <div class="row">
        <div class="col-sm-12">
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-md-9 col-sm-8">
                <div class="nested-div register-page">
                    <div class="include-text">
                        @include('frontend.contract_tools.include_files.lease_agreement_review_commom_text')
                    </div>
                                                                                    <div class="lease-agreement-inner-box">
                                                                 <div class="col-md-12 col-xs-12 col-sm-12 col-                                lg-12">
                                                                                     <div class="heading-text-buyer">
                                                              <h3>TENAN                        T DETAILS:</h3>
                                                                    </div>                                                                  
                                                            </div>
                                       <div class="c                                        ol-md-12">
                                                                <div class="buyer-details">
                                                                    <div class="buyer-details-div">
                                                                        <div class="form-group"> 
                                                                            <label>TENANT NAME:</label>
                                                <input id="city" class="form-control" id="" value="<?php
                                                                                                         if (isset($offer->buyer->user_profile)) {
                                                                                                             $firstName = $offer->buyer->user_profile->first_name;
                                                                                                             $middleName = $offer->buyer->user_profile->middle_name;
                                                                                                             $lastName = $offer->buyer->user_profile->last_name;
                                                                                                             if ($middleName) {
                                                                                                                 echo $firstName . " " . $middleName . " " . $lastName;
                                                                                                             } else {
                                                                                                                 echo $firstName . " " . $lastName;
                                                                                                             }
                                                                                                         }
                                                                                                         ?>" readonly="readonly"> 
                                                                                            <label>TENANT SIGNATURE:</label>
                                                <input class="form-control intro" id="sd-buyer-signature" readonly="readonly" value="{{ $offer->signature->signature??'' }}">
                                                                                            <label>Date:</label> 
                                                                                            <input class="form-control" id="sd-buyer-date" readonly="readonly" value="{{ isset($offer->signature)?date_format($offer->signature->created_at,'Y-m-d'):"" }}">
                                                                                            <label>Time:</label>
                                                                                            <input class="form-control" id="sd-buyer-time" readonly="readonly" value="{{ isset($offer->signature)?date_format($offer->signature->created_at,'H:i a'):"" }}">
                                                                                            <label>IP ADDRESS:</label>
                                                                                            <input class="form-control" id="sd-buyer-ip" readonly="readonly" value="{{ $offer->signature->ip??"" }}">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                                                                <div class="heading-text-seller">
                                                                                    <h3>LANDLORD DETAILS:</h3>
                                                                                </div>
                                                                                <div class="seller-details">
                                                                                    <div class="seller-details-div">
                                                                                        <div class="form-group"> 
                                                                                            <label>LANDLORD NAME:</label>
                                                                                            <input id="city" class="form-control" id="" value="<?php
                                                                                            if (isset($offer->seller->user_profile)) {
                                                                                                $firstName = $offer->seller->user_profile->first_name;
                                                                                                $middleName = $offer->seller->user_profile->middle_name;
                                                                                                $lastName = $offer->seller->user_profile->last_name;
                                                                                                if ($middleName) {
                                                                                                    echo $firstName . " " . $middleName . " " . $lastName;
                                                                                                } else {
                                                                                                    echo $firstName . " " . $lastName;
                                                                                                }
                                                                                            }
                                                                                            ?>" readonly="readonly">
                                                                                            <label>LANDLORD SIGNATURE:</label>
                                                                                            <input id="city" class="form-control intro" id="" readonly="readonly" value=""> 
                                                                                            <!-- signature-modal -->
                                                                                            <div class="signature">                                              
                                                                                                <button type="button" class="btn btn-info btn-lg signature-button" data-toggle="modal" data-target="#myModal">Affix Signature</button>
                                                                                                <!-- Modal -->
                                                                                                <div id="myModal" class="modal fade dashboard-page" role="dialog">
                                                                                                    <div class="modal-dialog">
                                                                                                        <!-- Modal content-->
                                                                                                        <div class="modal-content signature-model">                                                               
                                                                                                            <h4 class="modal-title">freezylist.lusites.xyz says</h4>
                                                                                                            <p class="m-zero">By affixing your digital signature, you are signing this document. Please confirm your signature</p>                                                                                                                                                                                         
                                                                                                            <div class="btns-green-blue text-center small-buttons">
                                                                                                                <button type="button" id="sd-buyer-signature-ok" class="button btn btn-green" data-dismiss="modal">Ok</button>
                                                                                                                <button type="button" class="button btn btn-blue" data-dismiss="modal">Cancel</button>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div><!-- modal-dialog -->
                                                                                                </div><!-- myModal --> 
                                                                                            </div>
                                                                                            <label>Date:</label>
                                                                                            <input id="city" class="form-control" id="" readonly="readonly" value="">
                                                                                            <label>Time:</label>
                                                                                            <input id="city" class="form-control" id="" readonly="readonly" value="">                                        
                                                                                            <label>IP ADDRESS:</label>
                                                                                            <input id="city" class="form-control" id="" readonly="readonly" value="">                                        
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>                                                             
                                                                        </div>                                                       
                                                                        <div class="btns-green-blue btns-text-align-right">
                                                                            <div class="col-sm-12">
                                                                                <a href="{{route('frontend.sdThankyouLeaseAgreementLandlord')}}" class="btn btn-blue">Next</a>
                                                                            </div>
                                                                        </div> 
                                                                    </div>
                                                                </div> 
                                                            </div><!--</col>-->
                                                        </div><!--</row>-->
                                                    </div><!--</contract-tools-seller-common>-->
@endsection