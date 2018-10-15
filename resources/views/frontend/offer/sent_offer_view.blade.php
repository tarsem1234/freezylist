@extends ('frontend.layouts.app')
@section ('title', ('Sent Offers'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>
    .child_spacing {
        padding-left: 28px !important;
    }
    td.na_prop p span {
        background-color: #b0c7ce;
    }
    td.na_prop p {
        color: #b0c7ce;
    }
    tr.parent_last_child {
        margin-bottom: 20px;
    }
</style>
@endsection 
@section('content')
<div class="container"> 
    @if(isset($offer) && isset($owner))
    <div class="offers-page">
        <div class="col-lg-12">
            @if($owner->business_profile)
            <div class=""> <h4>Offer To : {{ $owner->business_profile->company_name }}</h4></div>
            @endif
            @if($owner->user_profile)
            <div class=""> <h4>Offer To : {{ $owner->user_profile->full_name }}</h4></div>
            @endif
            <div class="" id="mymessagesviewreply-box">
                @if($offer->property->property_type == config('constant.inverse_property_type.Sale'))
                <table class="summary">
                    <tbody>
                        <tr>
                            <?php if(count($offer->sale_counter_offers)>0) { ?>
                            <td><p><strong>Offer Price :</strong> <span>{{  $offer->sale_counter_offers->first()->counter_offer_price }}</span></p></td>
                            <?php } else { ?>
                            <td><p><strong>Offer Price :</strong> <span>{{  $offer->tentative_offer_price??"NA" }} </span></p></td>
                            <?php } ?>
                        </tr>
                        <tr>
                            <td><p><strong>Listing Type :</strong> <span> {{ config('constant.property_type.'. $offer->property->property_type)??"NA" }} </span> </p>
                            </td>
                        </tr>
                        <tr>
                            <td><p><strong>Any Closing Cost Assistance Requested? :</strong> <span> @if( $offer->closing_cost_requested) {{ config('constant.closing_cost_requested.'. $offer->closing_cost_requested) }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr>
                            <td class="child_spacing {{ (isset($offer->percentage_of_price) && $offer->percentage_of_price) ? '' : 'na_prop' }}"><p><strong>Percentage of Price :</strong> <span> {{$offer->percentage_of_price??"NA" }}</span></p></td>
                        </tr>
                        <tr class="parent_last_child">
                            <td class="child_spacing {{ (isset($offer->fixed_amount) && $offer->fixed_amount) ? '' : 'na_prop' }}"><p><strong>Fixed $ Amount :</strong> <span> @if( $offer->fixed_amount) {{  $offer->fixed_amount }} @else NA @endif </span></p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Any Contingencies :</strong> <span> @if( $offer->any_contingencies) {{ config('constant.any_contingencies.'. $offer->any_contingencies) }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr class="parent_last_child ">
                            <td class="child_spacing {{ (isset($offer->contingencies_explain) && $offer->contingencies_explain) ? '' : 'na_prop' }}" colspan="2"><p><strong>Details :</strong> <span> {{ $offer->contingencies_explain??"NA" }}</span></p></td>
                        </tr>
                        <tr>
                            <td colspan="2"><p><strong>Loan Status :</strong><span> {{ config('constant.qualification_documents.'. $offer->qualification_document)??"NA" }}</span></p></td>
                        </tr>
                        <tr class="parent_last_child">
                            <td colspan="2" class="child_spacing {{ (isset($offer->source_of_cash) && $offer->source_of_cash) ? '' : 'na_prop' }}"><p><strong>Source of cash :</strong>  <span>@if( $offer->source_of_cash) {{  $offer->source_of_cash }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr>
                            <td colspan="2"><p><strong>Optional Message to Seller/Buyer :</strong> <span> @if( $offer->optional_message) {{  $offer->optional_message }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Status :</strong>  <span> @if( $offer->status == config('constant.offer_status.pending'))  Pending @else Approved @endif</span> </p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Offer Date :</strong> <span>{{date("d F Y", strtotime($offer->created_at))}}</span></p></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <p><strong>Attached Qualification Document :</strong>&nbsp;
                                    @if( $offer->doc_path)
                                    <a href="{{ URL::to( '/storage/' . $offer->doc_path)  }}" target="_blank" class="download_btn">Download</a>
                                    @else
                                    <span>NA</span>
                                    @endif
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
                @else
                <table class="summary">
                    <tbody>
                        <tr>
                            <?php if(count($offer->rent_counter_offers)>0) { ?>
                                <td><p><strong>Offer Price :</strong> <span>{{  $offer->rent_counter_offers->first()->counter_offer_price }}</span></p></td>
                            <?php } else { ?>
                                <td><p><strong>Tentative Rent/Month Price Offer : </strong> <span> {{  $offer->rent_price??"NA" }} </span></p></td>
                            <?php } ?>
                        </tr>
                        <tr>
                            <td><p><strong>Listing Type :</strong> <span> {{ config('constant.property_type.'. $offer->property->property_type)??"NA" }} </span> </p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                @if($owner->business_profile)
                                <p><strong>Company Name :</strong> <span>{{  $owner->business_profile->company_name??"NA" }}</span></p>
                                @endif
                                @if($owner->user_profile)
                                <p><strong>Name :</strong> <span>{{  $owner->user_profile->full_name??"NA" }}</span></p>
                                @endif
                            </td>
                            <td>&nbsp;</td> 
                        </tr>
                        <tr>
                            <td><p><strong>Email :</strong><span class="mail-text"> {{ $owner->email??"NA" }}</span> </p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Phone :</strong> <span>{{  $owner->phone_no??"NA" }}</span></p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Lease Term: </strong><span>{{  config('constant.property_type.'. $offer->lease_term)??"NA" }}</span></p></td>
                        </tr>
<!--                        <tr>
                            <td style="vertical-align:top"> <b>Information on the Rental Process and Tenant Screening: </b><a href="#" target="_blank" style="color:#2261a0;">Rental Process Guidance</a></td>
                        </tr>-->
                        <tr>
                            <td><p><strong>Desired Date of Occupancy:</strong> <span>{{  $offer->date_of_occupancy??"NA" }}</span></p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Total months to lease the property :</strong> <span>{{  $offer->month_count??"NA" }}</span></p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Have Pet(s)? :</strong> <span>{{  config('constant.pets_welcome.'. $offer->pets_welcome)??"NA" }}</span></p></td>
                        </tr>
                        <tr>
                            <td class="child_spacing {{ (isset($offer->pets_type)) ? '' : 'na_prop' }}" colspan="2"><p><strong>Pet Type(s) :</strong><?php if(isset($offer) && $offer->pets_type){
                                $pets = explode(',',$offer->pets_type);
                                foreach($pets as $pet){ ?>
                                    <span>{{config('constant.pets_type.'.$pet)}}</span>
                                <?php }
                            }else{ echo "<span>NA</span>"; } ?></p></td>
                        </tr>
                        <tr class="parent_last_child">
                            <td class="child_spacing {{ (isset($offer->pet_other_explanation)) ? '' : 'na_prop' }}" colspan="2"><p><strong>Other Details :</strong> <span>{{  $offer->pet_other_explanation??"NA" }}</span></p></td>
                        </tr>
                        <tr>
                            <td> <p><strong>Status :</strong> <span>{{  config('constant.offer_status.'. $offer->status)??"NA" }}</span></p></td>
                        </tr>
                        <tr>
                            <td><p><strong>Offer Date :</strong> <span>{{date("d F Y", strtotime($offer->created_at))}}</span></p></td>
                        </tr>
                    </tbody>
                </table>
                @endif
                <div class="bottom_btns pull-right">
                    <?php if($offer->property->property_type == config('constant.inverse_property_type.Sale')) { ?>

                    @if($isBothAgreement && !$isSellerSigned && !in_array(config('constant.inverse_signature_type.sale agreement'), array_column($offer->signatures->toArray(), 'signature_type')))
                        <a href="{{route('frontend.sdSummaryKeyTermsForBuyer')}}"> <button type="button" class="btn btn-default related_listing mar-left">Sign Documents</button></a>
                    @elseif(!$isSellerSigned && in_array(config('constant.inverse_signature_type.sale agreement'), array_column($offer->signatures->toArray(), 'signature_type')))
                        <p class="pull-left text-danger offer-wait-msg">Please wait for seller to sign the contract documents.</p>
                    @endif
                    <?php if (isset($offer) && $offer->status == config('constant.inverse_offer_status.accepted')
                        && $isAgreement && count($offer->signatures)==0) { ?>
                    <a href="{{route('frontend.questionSetForBuyer')}}"> <button type="button" class="btn btn-default related_listing mar-left">Contract Tools</button></a>
                    <?php } elseif(!$isAgreement && count($offer->signatures)==0) { ?>
                    <p class="pull-left text-danger offer-wait-msg">Please wait for the seller to complete the contract documents.</p>
                    <?php }
                    } ?>

                    @if($offer->property->property_type == config('constant.inverse_property_type.Rent'))
                    @if($isBothAgreement && $isTenantSigned && !in_array(config('constant.inverse_signature_type_rent.rent agreement'), array_column($offer->rentSignatures->toArray(), 'signature_type')))
                    <a href="{{route('frontend.sdSummaryKeyTermsForTenant')}}"> <button type="button" class="btn btn-default related_listing mar-left">Sign Documents</button></a>
                    @elseif($isBothAgreement && !$isTenantSigned)
                    <p class="pull-left text-danger offer-wait-msg">Please wait for landlord to sign the contract documents.</p>
                    @endif
                    @endif

                    <?php if($offer->property->property_type == config('constant.inverse_property_type.Rent')) { ?>
                        <?php if (isset($offer) && $offer->status == config('constant.inverse_offer_status.accepted') && $isAgreement && count($offer->signatures)==0) { ?>
                        <a href="{{route('frontend.questionSetForTenant')}}"> <button type="button" class="btn btn-default related_listing mar-left">Contract Tools</button></a>
                    <?php  }elseif($isAgreement && count($offer->signatures)==0) { ?>
                        <p class="pull-left text-danger offer-wait-msg">Please wait for the Landlord to complete the contract documents.</p>
                    <?php } } ?>

                    <a href="{{route('frontend.sent.offers')}}"> <button type="button" class="btn btn-default submit mar-left">Back</button></a>
                    <a  href="{{route('frontend.propertyDetails',$offer->property->id)}}"> <button type="button" class="btn btn-default related_listing mar-left">Related Listing</button></a>
                </div>

                <div class="" id="mymessagesviewreply-box date-box">

                    <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0"></table>
                    <div>
                        <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0">
                            <tbody>
                                <!--<div class=""> <h4>SENT BY YOU</h4></div>-->
                                <?php
                                if (isset($offer->sale_counter_offers) && $offer->sale_counter_offers->count()) {
                                    foreach ($offer->sale_counter_offers as $key => $off) {
                                        ?>
                                        <tr>
                                            <td>
                                                <p><strong>COUNTER OFFER PRICE :</strong> {{ $off->counter_offer_price??"" }}
                                                    <span class="date"><?php
                                                        echo date('H:i:s', strtotime($off->created_at));
                                                        ?> / {{date("d F Y", strtotime($off->created_at))}}
                                                    </span>
                                                    @if($off->user_id == Auth::id())
                                                    <span class="pull-right">
                                                        Sent by you
                                                    </span>
                                                    @endif
                                                    <?php
                                                    if ($key == 0) {
                                                        if ($offer->status == config('constant.inverse_offer_status.accepted')) {
                                                            ?>
                                                            <span class="alert-success">Accepted</span>
                                                            <?php
                                                        }
                                                        if ($offer->status == config('constant.inverse_offer_status.rejected')) {
                                                            ?>
                                                            <span>Rejected</span>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </p>
                                                <?php
                                                if (((isset($offer->sale_counter_offers) && $offer->sale_counter_offers[0]->user_id != Auth::id()) || (!isset($offer->sale_counter_offers) && Auth::id() == $offer->owner_id)) && (config('constant.inverse_offer_status.pending') == $offer->status)) {
                                                    ?>
                                                    @if($key == 0)
                                                    <div  class="bottom_btns" style="text-align: right;">
                                                        <a href="{{route('frontend.accept.counterOffer',$offer->id)}}"> <button type="button" class="btn btn-default">Accept</button></a>
                                                        <a href="{{route('frontend.reject.counterOffer',$offer->id)}}"> <button type="button" class="btn btn-default related_listing">Reject</button></a>
                                                        <button type="button" id="buyer_decline_counter" class="btn btn-default related_listing">Decline & Counter</button>
                                                    </div>

                                                    <div id="buyer_counter-offer" style="display:none">
                                                        {{ Form::open(['url'=>route('frontend.counter.offer'), 'id'=>"make-an-offer-form", 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                                                        <input type="hidden" class="form-control" name="property_type" value="{{ $offer->property->property_type??"" }}">
                                                        <input type="hidden" class="form-control" name="offer_id" value="{{ $offer->id??"" }}">
                                                        <div class="form-group">
                                                            <label for="" class="control-label">Counter Offer Price</label>
                                                            <div class="">
                                                                <input type="number" id="offer_price" class="form-control" name="offer_price" data-rule-required="true" data-rule-number="true" data-msg-number="Please enter valid price" value="" placeholder="Enter your counter offer price" aria-required="true">
                                                                <div class="bottom_btns">
                                                                    <div class="form-group">
                                                                        <div class="pull-right">
                                                                            <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="counter">
                                                                            <button type="button" id="toggleclose" class="btn btn-default">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </form>
                                                    </div>
                                                    @endif
                                                <?php } ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                ?>
                                <?php
                                if (isset($offer->rent_counter_offers) && $offer->rent_counter_offers->count()) {
                                    foreach ($offer->rent_counter_offers as $key => $off) {
                                        ?>
                                        <tr>
                                            <td>
                                                <p><strong>COUNTER OFFER PRICE :</strong> {{ $off->counter_offer_price??"" }}
                                                    <span class="date"><?php
                                                        echo date('H:i:s', strtotime($off->created_at));
                                                        ?> / {{date("d F Y", strtotime($off->created_at))}}
                                                    </span>
                                                    @if($off->user_id == Auth::id())
                                                    <span class="pull-right">
                                                        Sent by you
                                                    </span>
                                                    @endif
                                                    <?php
                                                    if ($key == 0) {
                                                        if ($offer->status == config('constant.inverse_offer_status.accepted')) {
                                                            ?>
                                                            <span class="alert-success">Accepted</span>
                                                            <?php
                                                        }
                                                        if ($offer->status == config('constant.inverse_offer_status.rejected')) {
                                                            ?>
                                                            <span>Rejected</span>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </p>
                                                <?php
                                                if (((isset($offer->rent_counter_offers) && $offer->rent_counter_offers[0]->user_id != Auth::id()) || (!isset($offer->rent_counter_offers) && Auth::id() == $offer->owner_id)) && (config('constant.inverse_offer_status.pending') == $offer->status)) {
                                                    ?>
                                                    @if($key == 0)
                                                    <div  class="bottom_btns" style="text-align: right;">
                                                        <a href="{{route('frontend.accept.counterOffer',$offer->id)}}"> <button type="button" class="btn btn-default">Accept</button></a>
                                                        <a href="{{route('frontend.reject.counterOffer',$offer->id)}}"> <button type="button" class="btn btn-default related_listing">Reject</button></a>
                                                        <button type="button" id="buyer_decline_counter" class="btn btn-default related_listing">Decline & Counter</button>
                                                    </div>

                                                    <div id="buyer_counter-offer" style="display:none">
                                                        {{ Form::open(['url'=>route('frontend.counter.offer'), 'id'=>"make-an-offer-form", 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                                                        <input type="hidden" class="form-control" name="property_type" value="{{ $offer->property->property_type??"" }}">
                                                        <input type="hidden" class="form-control" name="offer_id" value="{{ $offer->id??"" }}">
                                                        <div class="form-group">
                                                            <label for="" class="control-label">Counter Offer Price</label>
                                                            <div class="">
                                                                <input type="number" id="offer_price" class="form-control" name="offer_price" data-rule-required="true" data-rule-number="true" data-msg-number="Please enter valid price" value="" placeholder="Enter your counter offer price" aria-required="true">
                                                                <div class="bottom_btns">
                                                                    <div class="form-group">
                                                                        <div class="pull-right">
                                                                            <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="counter">
                                                                            <button type="button" id="toggleclose" class="btn btn-default">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </form>
                                                    </div>
                                                    @endif
                                                <?php } ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endif

</div>
@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {
        $('#buyer_decline_counter').click(function () {
            $('#buyer_counter-offer').toggle();
        });
    });



</script>
@endsection