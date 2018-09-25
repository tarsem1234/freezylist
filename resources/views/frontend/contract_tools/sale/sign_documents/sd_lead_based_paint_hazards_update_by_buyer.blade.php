@extends ('frontend.layouts.app')
@section ('title', ('Lead-Based Paint Hazards'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }}
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common register-page ">
    <div class="row">
        <div class="col-sm-12">
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-md-9 col-sm-8">
                <div class="nested-div register-page">
                    <div class="heading-text">
                        <h2>Lead-Based Paint Hazards</h2>
                    </div>
                    <div class="para-text row">
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4 class="first-child">1. Lead Warning Statement</h4><p>Every purchaser of any interest in residential real property on which a residential dwelling was built prior to 1978 is notified that such property may present exposure to lead from lead-based paint that may place young children at risk of developing lead poisoning. Lead poisoning in young children may produce permanent neurological damage, including learning disabilities, reduced intelligence quotient, behavioral problems, and impaired memory. Lead poisoning also poses a particular risk to pregnant women. The seller of any interest in residential real property is required to provide the buyer with any information on lead-based paint hazards from risk assessments or inspections in the seller's possession and notify the buyer of any known lead-based paint hazards. A risk assessment or inspection for possible lead-based paint hazards is recommended prior to purchase.<br>
                                    <i><b>Please note seller's disclosure obligations under 42 U.S.C. 4852d.</b></i></p>
                            </div><!--col-md-12-->
                        </div>
                        <div class="form-group para-text">
                            <div class="col-md-12">
                                <h4>2.Seller's/Lessor's Disclosure </h4>
                                <h5>a. Presence of lead-based paint and/or lead-based paint hazards below:</h5>
                                <input type="radio" name="lead_based" id="lead_based" <?php
                                if (isset($offer->property->lead_based) && ($offer->property->lead_based)
                                    == config('constant.inverse_common_yes_no.Yes')) {
                                    ?>
                                           checked="checked"
                                       <?php } ?> disabled="disabled" value="{{config('constant.inverse_common_yes_no.Yes')}}">
                                <label for="lead_based">Known lead-based paint and/or lead-based paint hazards are present in the housing.</label>
                                <input type="radio" name="lead_based" id="lead_based-no" <?php
                                if (isset($offer->property->lead_based) && ($offer->property->lead_based)
                                    == config('constant.inverse_common_yes_no.No')) {
                                    ?>
                                           checked="checked"
                                       <?php } ?> disabled="disabled" value="{{config('constant.inverse_common_yes_no.No')}}">
                                <label for="lead_based-no">Seller has no knowledge of lead-based paint and/or lead-based paint hazards in the housing.</label>
                                <h5>b. Records and reports available to the seller below:</h5>
                                <input type="radio" name="lead_based_report" id="lead_based_report" <?php
                                if (isset($offer->property->lead_based_report) && ($offer->property->lead_based_report)
                                    == config('constant.inverse_common_yes_no.Yes')) {
                                    ?>
                                           checked="checked"
                                       <?php } ?> disabled="disabled" value="{{config('constant.inverse_common_yes_no.Yes')}}">
                                <label for="lead_based_report">Seller has provided the purchaser with all available records and reports pertaining to lead-based paint and/or lead-based paint hazards in the housing (list documents below).Known lead-based paint and/or lead-based paint hazards are present in the housing.</label>
                                <input type="radio" name="lead_based_report" id="lead_based_report-no" <?php
                                if (isset($offer->property->lead_based_report) && ($offer->property->lead_based_report)
                                    == config('constant.inverse_common_yes_no.No')) {
                                    ?>
                                           checked="checked"
                                       <?php } ?> disabled="disabled" value="{{config('constant.inverse_common_yes_no.No')}}">
                                <label for="lead_based_report-no">Seller has no reports or records pertaining to lead-based paint and/or lead-based paint hazards in the housing.</label>
                            </div>
                        </div><!--col-md-12-->
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4>3.Purchaser's/Lessee's Acknowledgment (initial) </h4>
                                <h5>c. Seller/Lessor hereby provides the Buyer/Lessee with the EPA's Lead Based Paint Pamphlet Here:<a href=""> "Lead Based Paint Disclosure Pamphlet".</a> </h5>
                                <p> Adobe Reader may be required to view this form- you may download a free version here:<a href="https://get.adobe.com/reader/otherversions/"> "Download Adobe Reader".</a> </p>
                            </div><!--col-md-12-->
                            <div class="col-md-12 clearfix">
                                <div class="checkbox">
                                    <?php
                                    if (isset($offer->epa) && $offer->epa) {
                                        $epas = explode(',', $offer->epa);
                                    }
                                    ?>
                                    <input type="checkbox" class="styled-checkbox" name="epa[]" id="read-epa" <?php
                                    if (isset($offer->epa) && $offer->epa) {
                                        foreach ($epas as $epa) {
                                            if ($epa == config('constant.inverse_epa.readepa')) {
                                                ?>
                                                       checked="checked"
                                                       <?php
                                                   }
                                               }
                                           }
                                           ?> value="{{config('constant.inverse_epa.readepa')}}" disabled="disabled" >
                                    <label for="read-epa">I have read the EPA's "Lead Based Paint Disclosure Pamphlet" </label>
                                </div>
                            </div><!--col-md-12-->
                            <div class="col-md-12">
                                <div class="checkbox clearfix">
                                    <input type="checkbox" class="styled-checkbox" name="epa[]" id="received-copies" <?php
                                    if (isset($offer->epa) && $offer->epa) {
                                        foreach ($epas as $epa) {
                                            if ($epa == config('constant.inverse_epa.receivedcopies')) {
                                                ?>
                                                       checked="checked"
                                                       <?php
                                                   }
                                               }
                                           }
                                           ?> value="{{config('constant.inverse_epa.receivedcopies')}}" disabled="disabled" >
                                    <label for="received-copies">Purchaser has received copies of all information from the seller/lessor listed above. </label>
                                </div>
                            </div><!--col-md-12-->
                        </div>
                        <div class="form-group clearfix">
                            <div class="col-md-12">
                                <h5 class="first-child">d. Purchaser has check below:</h5>
                                <input type="radio" name="opportunity" id="opportunityDay" <?php
                                if (isset($offer->opportunity) && $offer->opportunity
                                    && $offer->opportunity == config('constant.inverse_lead_opportunity.10-day opportunity')) {
                                    ?>
                                           checked="checked"
                                           <?php
                                       }
                                       ?> value="{{config('constant.inverse_lead_opportunity.10-day opportunity')}}" disabled="disabled">
                                <label for="opportunityDay">Received a 10-day opportunity (or mutually agreed upon period) to conduct a risk assess-ment or inspection for the presence of lead-based paint and/or lead-based paint hazards; or</label>
                                <input type="radio" name="opportunity" id="opportunityWaived" <?php
                                if (isset($offer->opportunity) && $offer->opportunity
                                    && $offer->opportunity == config('constant.inverse_lead_opportunity.Waived the opportunity')) {
                                    ?>
                                           checked="checked"
                                           <?php
                                       }
                                       ?> value="{{config('constant.inverse_lead_opportunity.Waived the opportunity')}}" disabled="disabled">
                                <label for="opportunityWaived">Waived the opportunity to conduct a risk assessment or inspection for the presence of lead-based paint and/or lead-based paint hazards.</label>
                            </div><!--col-md-12-->
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <h4>4. Certification of Accuracy</h4><p>The following parties have reviewed the information above and certify, to the best of their knowledge, that the information they have provided is true and accurate.</p>
                            </div><!--col-md-12-->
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
                            <a href="{{ route('frontend.sdThankYouBuyerNecessaryForms') }}" class="button btn btn-green">Submit</a>
                        </div><!--</btns-green-blue>-->
                    </div>
                </div>
            </div><!--</col>-->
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
                url: "{{ route('frontend.leadBasedSignature') }}",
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