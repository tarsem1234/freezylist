@extends ('frontend.layouts.app')
@section ('title', ('VA-FHA Loan Addendum'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }}
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common">
    <div class="row">
        <div class="col-sm-12">
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-md-9 col-sm-8">
                <div class="nested-div register-page">
                    <div class="heading-text">
                        <h2>VA-FHA Loan Addendum</h2>
                    </div>
                    <div class="para-text row mar-top">
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4 class="first-child">PROPERTY ADDRESS:</h4>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="inputPassword3" placeholder="Address" name="street_address" value="{{$offer->property->street_address??""}}" readonly="readonly">
                                </div>
                                <div class="form-group">
                                    <input id="city" class="form-control" placeholder="City" name="city" type="text" value="{{ getCityName($offer->property->city_id) }}" readonly="readonly">
                                </div>

                                <div class="form-group">
                                    <input id="state" class="form-control" placeholder="State" name="state" type="text" value="{{ findState($offer->property->state_id) }}" readonly="readonly">
                                </div>
                                <div class="form-group">
                                    <input id="postal_code" class="form-control" min="0" placeholder="Zip Code" value="{{ findZipCode($offer->property->zip_code_id) }}" name="zip_code" type="number" readonly="readonly">
                                </div>
                                <input type="text" class="form-control" id="" name="bname" value="{{getFullName($offer->buyer)}} {{ (isset($offer->buyerQuestionnaire->partners) && $offer->buyerQuestionnaire->partners) ? ', ' . getPartnersName($offer->buyerQuestionnaire->partners) :" " }}" readonly="readonly" placeholder="freezylist buyer name">
                                <input type="text" class="form-control" id="" name="sname" value="{{getFullName($offer->seller)}} {{ (isset($offer->sellerQuestionnaire->partners) && $offer->sellerQuestionnaire->partners) ? ', ' . getPartnersName($offer->sellerQuestionnaire->partners) :" " }}" readonly="readonly" placeholder="freezylist buyer name">
                                <h5>This VA / FHA Loan Addendum is made a part of the Purchase and Sale Agreement for the Property identified above. Should any terms of this Addendum conflict with the terms of the Purchase and Sale Agreement, the terms of this agreement will take precedence.</h5>
                            </div><!--col-md-12-->
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4> AMENDATORY CLAUSE:</h4> <p> "An amendatory clause must be included in the sales contract when the borrower has not been informed of the appraised value… The amendatory clause must contain the following language:" "It is expressly agreed that notwithstanding any other provisions of this contract, the purchaser shall not be obligated to complete the purchase of the property described herein or to incur any penalty by forfeiture of earnest money deposits or otherwise unless the purchaser has been given in accordance with HUD/FHA or VA requirements a written statement by the Federal Housing Commissioner, Department of Veterans Affairs, or a Direct Endorsement lender setting forth the appraised value of the property of not less than $
                                    <input type="text" class="readonly" id="text-form-input" name="appraised_value" value="{{$offer->tentative_offer_price}}" readonly="readonly">
                                    [sales price as stated in the contract]. The purchaser shall have the privilege and option of proceeding with consummation of the contract without regard to the amount of the appraised valuation. The appraised valuation is arrived at to determine the maximum mortgage the Department of Housing and Urban Development will insure. HUD does not warrant the value or the condition of the property. The purchaser should satisfy himself/herself that the price and condition of the property are acceptable." (HUD Handbook 4155.1 Chapter 3-4)</p>
                            </div><!--col-md-12-->
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4>INSPECTIONS, REPAIRS, AND CONDITION OF PROPERTY:</h4><p> VA and FHA do not guarantee the value or condition of a home, or that it is free of defects. VA and FHA appraisals are not intended to be "home inspections." VA and FHA appraisals, seller's property condition disclosures, and Home Protection Plans are not substitutes for a professional home inspection. Well, septic, wood destroying insect and other inspections or certifications may be required. The lender may also require that certain repairs or treatments be completed, or that the property be connected to public water or sewer if available and feasible. The costs of any such inspections, certifications, treatments, connections or repairs should be negotiated in the Purchase and Sale Agreement.</p>
                            </div><!--col-md-12-->
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4> CLOSING COSTS AND NON-ALLOWABLE SETTLEMENT CHARGES:</h4> <p> Government guidelines do not allow certain charges to be paid by the buyer. These "non-allowable" charges must be paid by the seller or the lender. Any seller contributions to the buyer's closing costs (including the VA Funding Fee) must be addressed in the Purchase and Sale Agreement, and any non-allowable charges will be included in the total amount of any seller contributions negotiated.</p>
                            </div><!--col-md-12-->
                        </div>
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4> REAL ESTATE CERTIFICATION:</h4><p> The buyer and seller certify that the terms and conditions of the sales contract are true to the best of their knowledge and belief and that any other agreement entered into by any of the parties in connection with the real estate transaction is part of, or attached to, the sales agreement." (HUD Handbook 4155.1, 3-3).</p>
                            </div><!--col-md-12-->
                        </div>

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
                                    <?php
                                    if (isset($offer->buyerQuestionnaire->partners)
                                        && count($offer->buyerQuestionnaire->partners)
                                        > 0) {
                                        $allPartners = explode(',',
                                            $offer->buyerQuestionnaire->partners);
                                        foreach ($allPartners as $partner) {
                                            $partnerProfile = getPartnerProfile($partner);
                                            ?>
                                            <div class="form-group" style="border-top: 1px solid #F2F4F4;  padding-top: 15px;">
                                                <label>BUYER NAME:</label>
                                                <input id="sd-buyer-name-<?=
                                                $partnerProfile->id + 7;
                                                ?>" class="form-control" value="<?php
                                                       if (isset($partnerProfile->user_profile)
                                                           && $partnerProfile->user_profile) {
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
                                                <input id="sd-buyer-signature-<?=
                                                $partnerProfile->id + 7;
                                                ?>" class="form-control intro" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signatures) ? $partnerProfile->signatures->signature:"" }}">
                                                <!-- signature-modal -->
                                                @if(Auth::id() == $partner && count($offer->signature) == 0)
                                                <div class="signature">
                                                    <button type="button" class="btn btn-info btn-lg signature-button" data-toggle="modal" data-target="#myModal-<?=
                                                    $partnerProfile->id + 7;
                                                    ?>">Affix Signature</button>
                                                    <!-- Modal -->
                                                    <div id="myModal-<?=
                                                    $partnerProfile->id + 7;
                                                    ?>" class="modal fade dashboard-page" role="dialog">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content signature-model">
                                                                <h4 class="modal-title">freezylist.lusites.xyz says</h4>
                                                                <p class="m-zero">By affixing your digital signature, you are signing this document. Please confirm your signature</p>
                                                                <div class="btns-green-blue text-center small-buttons">
                                                                    <button type="button" class="button btn btn-green" id="sd-buyer-signature-ok-<?=
                                                                    $partnerProfile->id
                                                                    + 7;
                                                                    ?>" data-dismiss="modal">Ok</button>
                                                                    <button type="button" class="button btn btn-blue" data-dismiss="modal">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </div><!-- modal-dialog -->
                                                    </div><!-- myModal -->
                                                </div>
                                                @endif
                                                <label>Date:</label>
                                                <input class="form-control" id="sd-buyer-date-<?=
                                                $partnerProfile->id + 7;
                                                ?>" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signature) ? date_format($partnerProfile->signature->created_at,'Y-m-d'):"" }}">
                                                <label>Time:</label>
                                                <input class="form-control" id="sd-buyer-time-<?=
                                                $partnerProfile->id + 7;
                                                ?>" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signature) ? date_format($partnerProfile->signature->created_at,'H:i a'):"" }}">
                                                <label>IP ADDRESS:</label>
                                                <input class="form-control" id="sd-buyer-ip-<?=
                                                $partnerProfile->id + 7;
                                                ?>" readonly="readonly" value="{{ (isset($partnerProfile->signature) && $partnerProfile->signature) ? $partnerProfile->signature->ip:"" }}">
                                            </div>
                                            <?php
                                        }
                                    }
                                    ?>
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
                        <?php
                        if (isset($offer->sellerQuestionnaire->partners) && count($offer->sellerQuestionnaire->partners)
                            > 0) {
                            $allPartners = explode(',',
                                $offer->sellerQuestionnaire->partners);
                            foreach ($allPartners as $partner) {
                                $sellerPartnerProfile = getPartnerProfile($partner);
                                ?>
                                <div class="form-group" style="border-top: 1px solid #F2F4F4;  padding-top: 15px;">
                                    <label>SELLER NAME:</label>
                                    <input id="sd-buyer-name" class="form-control" value="<?php
                                    if (isset($sellerPartnerProfile->user_profile)
                                        && $sellerPartnerProfile->user_profile) {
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
                                <?php
                            }
                        }
                        ?>
                    </div>
                    <div class="btns-green-blue col-lg-12">
                        <a href="{{route('frontend.sdSaleAgreementReviewByBuyer')}}" class="btn btn-blue">Next</a>
                    </div><!--</btns-green-blue>-->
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
                url: "{{ route('frontend.vaFhaSignature') }}",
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
