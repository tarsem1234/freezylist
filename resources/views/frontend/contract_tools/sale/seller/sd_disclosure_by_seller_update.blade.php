@extends ('frontend.layouts.app')
@section ('title', ('Sd Disclosures By Seller'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common dis-que">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-md-9 col-sm-8">
                <div class="nested-div register-page"> 
                    <div class="heading-text">
                        <h2 class="first-child">Property Condition Disclaimer</h2>
                    </div>
                    <div class="para-text row mar-top">                         
                        <form>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <h4 class="first-child">INSTRUCTIONS TO THE SELLER</h4> 
                                    <p class="offer-text">Complete this form yourself and answer each question to the best of your knowledge. If an answer is an estimate, clearly label it as such. Explain any YES answers and describe the nature and extent of any defects or repairs. If more space is needed, attach additional sheets. You may also attach any documents pertaining to repairs or corrections. The Seller hereby authorizes any real estate licensee involved in this transaction to provide a copy of this statement to any person or entity in connection with any actual or anticipated sale of the subject property.</p>
                                </div>
                            </div> 
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.disclosure_by_buyer_update_common_text',['property'=>$property,'diffInYears'=>$diffInYears])
                            </div>
                            <div class="lease-agreement-inner-box">
                                <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                    <div class="heading-text-buyer">
                                        <h3>BUYER DETAILS:</h3>
                                    </div>                                   
                                </div>
                                <div class="col-md-12">
                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <label>BUYER NAME:</label>
                                                <input class="form-control" id="" value="<?php
                                                if (isset($offer->buyer->user_profile)) {
                                                    $firstName  = $offer->buyer->user_profile->first_name;
                                                    $middleName = $offer->buyer->user_profile->middle_name;
                                                    $lastName   = $offer->buyer->user_profile->last_name;
                                                    if ($middleName) {
                                                        echo $firstName." ".$middleName." ".$lastName;
                                                    } else {
                                                        echo $firstName." ".$lastName;
                                                    }
                                                }
                                                ?>" readonly="readonly">
                                                <label>BUYER SIGNATURE:</label>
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
                                        <h3>SELLER DETAILS:</h3>
                                    </div>
                                    <div class="seller-details">
                                        <div class="seller-details-div">
                                            <div class="form-group"> 
                                                <label>SELLER NAME:</label>
                                                <input id="city" class="form-control" id="" value="<?php
                                                if (isset($offer->seller->user_profile)) {
                                                    $firstName  = $offer->seller->user_profile->first_name;
                                                    $middleName = $offer->seller->user_profile->middle_name;
                                                    $lastName   = $offer->seller->user_profile->last_name;
                                                    if ($middleName) {
                                                        echo $firstName." ".$middleName." ".$lastName;
                                                    } else {
                                                        echo $firstName." ".$lastName;
                                                    }
                                                }
                                                ?>" readonly="readonly">
                                                <label>SELLER SIGNATURE:</label>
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
                                    <div class="seller-details">
                                        <div class="seller-details-div">
                                            <div class="form-group"> 
                                                <label>SELLER NAME:</label>
                                                <input id="city" class="form-control" id="" value="<?php
                                                if (isset($offer->seller->user_profile)) {
                                                    $firstName  = $offer->seller->user_profile->first_name;
                                                    $middleName = $offer->seller->user_profile->middle_name;
                                                    $lastName   = $offer->seller->user_profile->last_name;
                                                    if ($middleName) {
                                                        echo $firstName." ".$middleName." ".$lastName;
                                                    } else {
                                                        echo $firstName." ".$lastName;
                                                    }
                                                }
                                                ?>" readonly="readonly">
                                                <label>SELLER SIGNATURE:</label>
                                                <input id="city" class="form-control intro" id="" readonly="readonly" value="">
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
                            <div class="col-sm-12">
                                <div class="btns-green-blue btns-text-align-right">
                                    <a href="{{route('frontend.sdThankYouSellerForPd')}}" class="btn btn-blue">Update</a>   
                                </div>
                            </div> 
                        </form>  
                    </div>
                </div>
            </div>
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {
        if ($("#chkYes").is(":checked")) {
            $("#house").show();
        } else {
            $("#house").hide();
        }
        if ($("#Fireplace").is(":checked")) {
            $("#main-fireplace").show();
        } else {
            $("#main-fireplace").hide();
        }
        if ($("#Pool").is(":checked")) {
            $("#Pool-option").show();
        } else {
            $("#Pool-option").hide();
        }
        if ($("#Garage").is(":checked")) {
            $("#Garage-option").show();
        } else {
            $("#Garage-option").hide();
        }
        if ($("#Opener").is(":checked")) {
            $("#remotes").show();
        } else {
            $("#remotes").hide();
        }
        if ($("#Heat-Pump").is(":checked")) {
            $("#Heat-Pump-many").show();
        }
        if ($("#CH").is(":checked")) {
            $("#CH-many").show();
        }
        if ($("#CA").is(":checked")) {
            $("#CA-many").show();
        }
        if ($("#WH").is(":checked")) {
            $("#WH-many").show();
        }
        if ($("#WSupply").is(":checked")) {
            $("#WSupply-many").show();
        }
        if ($("#Gas-Supply").is(":checked")) {
            $("#Gas-Supply-many").show();
        }
        if ($("#selleryes").is(":checked")) {
            $("#seller").show();
        }
    });
</script>
@endsection

