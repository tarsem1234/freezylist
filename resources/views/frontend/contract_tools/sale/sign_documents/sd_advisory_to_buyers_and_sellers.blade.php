@extends ('frontend.layouts.app')
@section ('title', ('Advisory to Buyers and Sellers'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common dashboard-page">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-sm-9">
                <div class="nested-div register-page"> 
                    <div class="heading-text">
                        <h2>Advisory to Buyers and Sellers</h2>
                    </div>
                    <div class="para-text row">   
                        <form>
                            <div class="col-md-12">
                                <h4 class="first-child">PROPERTY ADDRESS:</h5>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="inputPassword3" value="{{$offer->property->street_address??""}}" readonly="readonly">
                                    </div>
                                    <div class="form-group">                                           
                                        <input id="city" class="form-control" placeholder="City" value="{{ getCityName($offer->property->city_id) }}" readonly="readonly">
                                    </div>

                                    <div class="form-group">                                         
                                        <input id="state" class="form-control" value="{{ findState($offer->property->state_id) }}" readonly="readonly">
                                    </div>
                                    <div class="form-group">               
                                        <input id="postal_code" class="form-control" min="0" value="{{ findZipCode($offer->property->zip_code_id) }}"  readonly="readonly">
                                    </div>
                                    <input type="text" class="form-control" readonly="readonly" value="{{getFullName($offer->buyer)}} {{ (isset($offer->buyerQuestionnaire->partners) && $offer->buyerQuestionnaire->partners) ? ', ' . getPartnersName($offer->buyerQuestionnaire->partners) :" " }}">
                                    <input type="text" class="form-control" value="{{getFullName($offer->seller)}} {{ (isset($offer->sellerQuestionnaire->partners) && $offer->sellerQuestionnaire->partners) ? ', ' . getPartnersName($offer->sellerQuestionnaire->partners) :" " }}" readonly="readonly">
                                    <h5>**It is strongly recommended that Buyers and Sellers include appropriate contingency or other clauses in all Purchase and Sale Agreement offers with respect to these or any other items of concern, and that all such contingencies should include enough time to get a professional evaluation of these items.**</h5>
                            </div><!--col-md-12-->
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.advisory_to_buyers_and_sellers_common_text')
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
                                <a href="{{route('frontend.sdAdvisoryToBuyersAndSellersThankYouBuyer')}}" class="btn btn-blue">Submit</a>
                            </div>
                        </form>
                    </div><!--</para-text>-->
                </div><!--</nested-div>-->
            </div><!--</col-9>-->
        </div><!--</col-12>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
@section('after-scripts')
{{ Html::script(asset('js/moment.min.js')) }}
<script>
    $(document).ready(function () {

        $('#sd-buyer-signature-ok').on('click', function (e) {
            e.preventDefault();
            var signature = "{{$offer->seller->user_profile->electronic_signature}}";
            $.ajax({
                type: "post",
                url: "{{ route('frontend.advisorySignature') }}",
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
    });
</script>
@endsection