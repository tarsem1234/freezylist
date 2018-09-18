@extends ('frontend.layouts.app')
@section ('title', ('Sd Disclosures Rent Contract Tool Review Tenant'))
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
            <div class="col-sm-9">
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
                                @include('frontend.contract_tools.include_files.disclosure_by_buyer_update_common_text')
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
                                                <input id="city" class="form-control" id="" value="<?php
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
                                                <!-- signature-modal -->
                                                @if(Auth::id() == $offer->buyer->id && count($offer->signature) == 0)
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
                                                @endif
                                                <label>Date:</label>
                                                <input class="form-control" id="sd-buyer-date" readonly="readonly" value="{{ isset($offer->signature)?date_format($offer->signature->created_at,'Y-m-d'):"" }}">
                                                <label>Time:</label>
                                                <input class="form-control" id="sd-buyer-time" readonly="readonly" value="{{ isset($offer->signature)?date_format($offer->signature->created_at,'H:i a'):"" }}">
                                                <label>IP ADDRESS:</label>
                                                <input class="form-control" id="sd-buyer-ip" readonly="readonly" value="{{ $offer->signature->ip??"" }}">
                                            </div>
                                            <?php if(isset($offer->buyerQuestionnaire->partners) && count($offer->buyerQuestionnaire->partners) > 0) {
                                                $allPartners = explode(',',$offer->buyerQuestionnaire->partners);
                                                foreach($allPartners as $partner){
                                                    $partnerProfile = getPartnerProfile($partner);
                                                ?>
                                            <div class="form-group" style="border-top: 1px solid #F2F4F4;  padding-top: 15px;">
                                                    <label>BUYER NAME:</label>
                                                    <input id="sd-buyer-name-<?= $partnerProfile->id + 7; ?>" class="form-control" value="<?php
                                                    if (isset($partnerProfile->user_profile) && $partnerProfile->user_profile) {
                                                        $firstName  = $partnerProfile->user_profile->first_name;
                                                        $middleName = $partnerProfile->user_profile->middle_name;
                                                        $lastName   = $partnerProfile->user_profile->last_name;
                                                        if ($middleName) {
                                                            echo $firstName." ".$middleName." ".$lastName;
                                                        } else {
                                                            echo $firstName." ".$lastName;
                                                        }
                                                    } else {
                                                        echo getFullName($partnerProfile);
                                                    }
                                                    ?> " readonly="readonly">
                                                    <label>BUYER SIGNATURE:</label>
                                                    <input id="sd-buyer-signature-<?= $partnerProfile->id + 7; ?>" class="form-control intro" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signatures) ? $partnerProfile->signatures->signature:"" }}">
                                                    <!-- signature-modal -->
                                                    @if(Auth::id() == $partner && count($offer->signature) == 0)
                                                    <div class="signature">
                                                        <button type="button" class="btn btn-info btn-lg signature-button" data-toggle="modal" data-target="#myModal-<?= $partnerProfile->id + 7; ?>">Affix Signature</button>
                                                        <!-- Modal -->
                                                        <div id="myModal-<?= $partnerProfile->id + 7; ?>" class="modal fade dashboard-page" role="dialog">
                                                            <div class="modal-dialog">
                                                                <!-- Modal content-->
                                                                <div class="modal-content signature-model">
                                                                    <h4 class="modal-title">freezylist.lusites.xyz says</h4>
                                                                    <p class="m-zero">By affixing your digital signature, you are signing this document. Please confirm your signature</p>
                                                                    <div class="btns-green-blue text-center small-buttons">
                                                                        <button type="button" class="button btn btn-green" id="sd-buyer-signature-ok-<?= $partnerProfile->id + 7; ?>" data-dismiss="modal">Ok</button>
                                                                        <button type="button" class="button btn btn-blue" data-dismiss="modal">Cancel</button>
                                                                    </div>
                                                                </div>
                                                            </div><!-- modal-dialog -->
                                                        </div><!-- myModal -->
                                                    </div>
                                                    @endif
                                                    <label>Date:</label>
                                                    <input class="form-control" id="sd-buyer-date-<?= $partnerProfile->id + 7; ?>" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signature) ? date_format($partnerProfile->signature->created_at,'Y-m-d'):"" }}">
                                                    <label>Time:</label>
                                                    <input class="form-control" id="sd-buyer-time-<?= $partnerProfile->id + 7; ?>" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signature) ? date_format($partnerProfile->signature->created_at,'H:i a'):"" }}">
                                                    <label>IP ADDRESS:</label>
                                                    <input class="form-control" id="sd-buyer-ip-<?= $partnerProfile->id + 7; ?>" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signature) ? $partnerProfile->signature->ip:"" }}">
                                                </div>
                                            <?php } }?>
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
                                <?php if(isset($offer->sellerQuestionnaire->partners) && count($offer->sellerQuestionnaire->partners) > 0) {
                                    $allPartners = explode(',',$offer->sellerQuestionnaire->partners);
                                    foreach($allPartners as $partner){
                                        $sellerPartnerProfile = getPartnerProfile($partner);
                                    ?>
                                <div class="form-group" style="border-top: 1px solid #F2F4F4;  padding-top: 15px;">
                                        <label>SELLER NAME:</label>
                                        <input id="sd-buyer-name" class="form-control" value="<?php
                                        if (isset($sellerPartnerProfile->user_profile) && $sellerPartnerProfile->user_profile) {
                                            $firstName  = $sellerPartnerProfile->user_profile->first_name;
                                            $middleName = $sellerPartnerProfile->user_profile->middle_name;
                                            $lastName   = $sellerPartnerProfile->user_profile->last_name;
                                            if ($middleName) {
                                                echo $firstName." ".$middleName." ".$lastName;
                                            } else {
                                                echo $firstName." ".$lastName;
                                            }
                                        } else {
                                            echo getFullName($sellerPartnerProfile);
                                        }
                                        ?> " readonly="readonly">
                                        <label>SELLER SIGNATURE:</label>
                                        <input id="sd-buyer-signature" class="form-control intro" readonly="readonly" value="{{ (isset($sellerPartnerProfile->signature) && $sellerPartnerProfile->signatures) ? $sellerPartnerProfile->signatures->signature:"" }}">
                                        <!-- signature-modal -->
                                        @if(Auth::id() == $partner)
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
                                                            <button type="button" class="button btn btn-green" id="sd-buyer-signature-ok" data-dismiss="modal">Ok</button>
                                                            <button type="button" class="button btn btn-blue" data-dismiss="modal">Cancel</button>
                                                        </div>
                                                    </div>
                                                </div><!-- modal-dialog -->
                                            </div><!-- myModal -->
                                        </div>
                                        @endif
                                        <label>Date:</label>
                                        <input class="form-control" readonly="readonly" value="{{ (isset($sellerPartnerProfile->signature) && $sellerPartnerProfile->signature) ? date_format($sellerPartnerProfile->signature->created_at,'Y-m-d'):"" }}">
                                        <label>Time:</label>
                                        <input class="form-control" readonly="readonly" value="{{ (isset($sellerPartnerProfile->signature) && $sellerPartnerProfile->signature) ? date_format($sellerPartnerProfile->signature->created_at,'H:i a'):"" }}">
                                        <label>IP ADDRESS:</label>
                                        <input class="form-control" readonly="readonly" value="{{ (isset($sellerPartnerProfile->signature) && $sellerPartnerProfile->signature) ? $sellerPartnerProfile->signature->ip:"" }}">
                                    </div>
                                <?php } }?>
                            </div>
                            <div class="btns-green-blue col-lg-12">
                                  <a href="{{route('frontend.sdThankYouBuyerForPd')}}" class="btn btn-blue">Update</a>
                            </div><!--</btns-green-blue>-->
                        </form>
                    </div>
                </div>
            </div>
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
@section('after-scripts')
{{ Html::script(asset('js/moment.min.js')) }}
<script>
    $(document).ready(function () {
        $('#sd-buyer-signature-ok').on('click', function (e) {
            e.preventDefault();
            var signature = "{{$offer->buyer->user_profile->electronic_signature}}";
            $.ajax({
                type: "post",
                url: "{{ route('frontend.disclaimerSignature') }}",
                data: {
                    signature: signature,
                },
                success: function (response) {
                    if (response.signature) {
                        var date = moment(response.signature.created_at).format('YYYY-MM-DD');
                        var time = moment(response.signature.created_at).format('hh:mm a');
                        $('#sd-buyer-ip').val(response.signature.ip);
                        $('#sd-buyer-time').val(time);
                        $('#sd-buyer-date').val(date);
                    }
                    $('#sd-buyer-signature').val(signature).css('color', '#ff0000');
                    $('.signature-button').remove();
                },
                error: function (error) {
                }
            });
        });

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