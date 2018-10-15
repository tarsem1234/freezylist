@extends ('frontend.layouts.app')
@section ('title', ('Recieved Offer'))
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
<div class="offers-page"> 
    <div class="container">
        <div class="col-lg-12">
            @if($owner->business_profile)
            <div> <h4>Recieved To : {{ $owner->business_profile->company_name }}</h4></div>
            @endif
            @if($owner->user_profile)
            <div> <h4>Recieved To : {{ $owner->user_profile->full_name }}</h4></div>
            @endif
            <div id="mymessagesviewreply-box">
                <div>
                    <table class="summary">
                        <tbody>
                            <tr>
                                @if(count($offer->rent_counter_offers)>0)
                                @if($offer->property->property_type == config('constant.inverse_property_type.Rent'))
                                <td> <p><strong>Tentative Rent/Month Price Offer :</strong><span> {{  $offer->rent_counter_offers->first()->counter_offer_price }}</span></p></td>
                                @else
                                <td> <p><strong>Tentative Rent/Month Price Offer :</strong> <span>{{  $offer->sale_counter_offers->first()->counter_offer_price }} </span></p></td>
                                @endif
                                @else
                                @if($offer->property->property_type == config('constant.inverse_property_type.Rent'))
                                <td> <p><strong>Tentative Rent/Month Price Offer :</strong><span> {{  $offer->rent_price??"NA" }}</span></p></td>
                                @else
                                <td> <p><strong>Tentative Rent/Month Price Offer :</strong> <span>{{  $offer->tentative_offer_price??"NA" }} </span></p></td>
                                @endif
                                @endif
                            </tr>
                            <tr>
                                <td><p><strong>Listing Type :</strong> <span>{{  config('constant.property_type.'. $offer->property->property_type)??"NA" }}</span></p></td>
                            </tr>

                            @if(config('constant.property_type.'. $offer->property->property_type) == "Rent")
                            <tr>
                                <td>
                                    @if($owner->business_profile)
                                    <p><strong>Company Name :</strong> <span>{{  $owner->business_profile->company_name??"NA" }}</span></p>
                                    @endif
                                    @if($owner->user_profile)
                                    <p><strong>Name :</strong> <span>{{  $owner->user_profile->full_name??"NA" }} </span></p>
                                    @endif
                                </td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td><p><strong>Email :</strong> <span>{{  $owner->email??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Phone :</strong><span>{{  $owner->phone_no??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Lease Term:</strong><span>{{  config('constant.property_type.'. $offer->lease_term)??"NA" }}</span></p></td>
                            </tr>
<!--                            <tr>
                                <td> <b>Information on the Rental Process and Tenant Screening: </b></td>
                            </tr>-->
                            <tr>
                                <td><p><strong>Desired Date of Occupancy:</strong><span> {{  $offer->date_of_occupancy??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Total months to lease the property :</strong> <span>{{  $offer->month_count??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Have Pet(s)? :</strong> <span>{{  config('constant.pets_welcome.'. $offer->pets_welcome)??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td class="child_spacing {{ (isset($offer->pets_type)) ? '' : 'na_prop' }}" colspan="2"><p><strong>Pet Type(s) :</strong><?php
                                        if (isset($offer) && $offer->pets_type) {
                                            $pets = explode(',',
                                                $offer->pets_type);
                                            foreach ($pets as $pet) {
                                                ?>
                                                <span>{{config('constant.pets_type.'.$pet)}}</span>
                                                <?php
                                            }
                                        } else {
                                            echo "<span>NA</span>";
                                        }
                                        ?></p></td>
                            </tr>
                            <tr class="parent_last_child">
                                <td class="child_spacing {{ (isset($offer->pet_other_explanation)) ? '' : 'na_prop' }}" colspan="2"><p><strong>Other Details :</strong><span> {{  $offer->pet_other_explanation??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td> <p><strong>Status :</strong><span> {{  config('constant.offer_status.'. $offer->status)??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Offer Date :</strong><span> {{date("d F Y", strtotime($offer->created_at))}}</span></p></td>
                            </tr>
                            @else
                            <tr>
                                <td><p><strong>Any Closing Cost Assistance Requested? :</strong><span> {{ config('constant.closing_cost_requested.'. $offer->closing_cost_requested)??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td class="child_spacing {{ (isset($offer->percentage_of_price)) ? '' : 'na_prop' }}"><p><strong>Percentage of Price :</strong> <span>{{ $offer->percentage_of_price??"NA" }}</span></p></td>
                            </tr>
                            <tr class="parent_last_child">
                                <td class="child_spacing {{ (isset($offer->fixed_amount) && $offer->fixed_amount) ? '' : 'na_prop' }}"><p><strong>Fixed $ Amount :</strong> <span> @if( $offer->fixed_amount) {{  $offer->fixed_amount }} @else NA @endif </span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Any Contingencies :</strong><span> {{ ($offer->any_contingencies == config('constant.inverse_any_contingencies.Yes'))?config('constant.any_contingencies.'. $offer->any_contingencies):"NA" }}</span></p></td>
                            </tr>
                            @if($offer->contingencies_explain)
                            <tr class="parent_last_child">
                                <td class="child_spacing {{ (isset($offer->contingencies_explain)) ? '' : 'na_prop' }}"><p><strong>Details :</strong> <span>{{ $offer->contingencies_explain??"NA" }}</span></p></td>
                            </tr>
                            @else
                            <tr class="parent_last_child">
                                <td class="child_spacing {{ (isset($offer->contingencies_explain)) ? '' : 'na_prop' }}"><p><strong>Details :</strong> <span style="background: #b0c7ce;">{{ $offer->contingencies_explain??"NA" }}</span></p></td>
                            </tr>
                            @endif
                            <tr>
                                <td><p><strong>Loan Status :</strong><span> {{ config('constant.qualification_documents.'. $offer->qualification_document)??"NA" }}</span></p></td>
                            </tr>
                            <tr class="parent_last_child">
                                <td class="child_spacing {{ (isset($offer->source_of_cash) && $offer->source_of_cash) ? '' : 'na_prop' }}"><p><strong>Source of cash :</strong> <span>@if( $offer->source_of_cash) {{  $offer->source_of_cash }} @else NA @endif</span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Optional Message to Seller/Buyer :</strong> <span>{{ $offer->optional_message??"NA" }}</span></p></td>
                            </tr>
                            <tr>
                                <td><p><strong>Status :</strong> <span>{{ config('constant.offer_status.'. $offer->status)??"NA" }}</span></p></td>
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
                            <tr>
                                <td><p><strong>Offer Date  :</strong><span> {{date("d F Y", strtotime($offer->created_at))}}</span></p></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                    <div  class="bottom_btns pull-right mr-top">

                        <?php if($offer->property->property_type == config('constant.inverse_property_type.Sale')) { ?>

                        @if($isBothAgreement && !$isSellerSigned && !in_array(config('constant.inverse_signature_type.sale agreement'), array_column($offer->signatures->toArray(), 'signature_type')))
                            <a href="{{route('frontend.sdSummaryKeyTermsForSeller')}}"> <button type="button" class="btn btn-default related_listing mar-left">Sign Documents</button></a>
                        @elseif(!$isSellerSigned && in_array(config('constant.inverse_signature_type.sale agreement'), array_column($offer->signatures->toArray(), 'signature_type')))
                            <p class="pull-left text-danger offer-wait-msg">Please wait for buyer to sign the contract documents.</p>
                        @endif
                        <?php if (isset($offer) && $offer->status == config('constant.inverse_offer_status.accepted')
                            && $isAgreement && count($offer->signatures)==0) { ?>
                        <a href="{{route('frontend.questionsSetForSeller')}}"> <button type="button" class="btn btn-default related_listing mar-left">Contract Tools</button></a>
                        <?php } elseif(!$isAgreement && count($offer->signatures)==0) { ?>
                        <p class="pull-left text-danger offer-wait-msg">Please wait for the buyer to review and complete the contract documents.</p>
                        <?php }
                        } ?>



                        @if($offer->property->property_type == config('constant.inverse_property_type.Rent'))
                        @if($isBothAgreement && $isTenantSigned && $isTenantSigned)
                        <a href="{{route('frontend.sdSummaryKeyTermsForLandlord')}}"> <button type="button" class="btn btn-default related_listing mar-left">Sign Documents</button></a>
                        @elseif(in_array(config('constant.inverse_signature_type_rent.rent agreement'), array_column($offer->rentSignatures->toArray(), 'signature_type')))
                        <p class="pull-left text-danger offer-wait-msg">Please wait for landlord to sign the contract documents.</p>
                        @endif
                        @endif

                        @if($offer->property->property_type == config('constant.inverse_property_type.Rent'))
                            <?php
                            if (isset($offer) && $offer->status == config('constant.inverse_offer_status.accepted')
                                && !$isAgreement && count($offer->rentSignatures) == 0) { ?>
                                <a href="{{route('frontend.questionsToLandlord')}}" type="button" class="btn btn-default related_listing mar-left">Contract Tools</a>
                            <?php } elseif(!$isTenantSigned && $isAgreement){ ?>
                                <p class="pull-left text-danger offer-wait-msg">Please wait for the tenant to review and sign the contract documents</p>
                            <?php } ?>
                        @endif
                        <a href="{{URL::previous()}}" type="button" class="btn btn-default mar-left">Back</a>
                        <a href="{{route('frontend.propertyDetails',$offer->property->id)}}" type="button" class="btn btn-default related_listing mar-left">Related Listing</a>
                        <?php
                        if ((!isset($offer->sale_counter_offers[0]) && !isset($offer->rent_counter_offers[0]))
                            && $offer->status == config('constant.inverse_rent_offer.pending')) {
                            ?>
                            <button type="button" data-toggle="modal" data-target="#confirm-accept-{{$offer->id}}" class="btn btn-default mar-left">Accept</button>


                            <div class="row modal fade accept-modal" id="confirm-accept-{{$offer->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog accept-modal-text">
                                    <div class="modal-content nested-div">
                                        <div class="modal-header">
                                            <h2 class="modal-title">Offer Acceptance Confirmation</h2>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-12 col-sm-12" id="favdiv">
                                                    <form class="form-horizontal usersignup-form" role="form" name="confirmfav" id="lease-agreement-form-login-favorite-confirm" method="post">
                                                        <div id="usersignip-form">
                                                            <div class="form-group">
                                                                <div class="col-sm-12 modal-body-content">
                                                                    @if($offer->property->property_type == 1)
                                                                    <p>Are you sure you want to accept this offer?</p>
                                                                    @else
                                                                    <h4>Congratulations on your offer!</h4>
                                                                    <p>Before accepting this offer, it is very important that you verify a few important items.</p>
                                                                    <h4>In the "My Account" => "My Listings" => "For Sale" section of your menu options, please ensure the following items are correct:</h4>
                                                                    <ul>
                                                                        <li>Address</li>
                                                                        <li>School Districts</li>
                                                                        <li>Build Year</li>
                                                                        <li>Amenities</li>
                                                                        <li>Home-Owner Associations</li>
                                                                        <li>Descriptions</li>
                                                                    </ul>
                                                                    <h4>In the "My Account" => "Edit Profile" section of your profile page, please also verify the following item(s):</h4>
                                                                    <ul>
                                                                        <li>AddressFull (Legal) Name (Very Important!)</li>
                                                                        <li>Phone Number</li>
                                                                        <li>Address</li>
                                                                        <li>Amenities</li>
                                                                        <li>Home-Owner Associations</li>
                                                                        <li>Descriptions</li>
                                                                    </ul>
                                                                    <p class="font-weight">Upon accepting this offer, you WILL NOT be able to modify any listing information on this property!</p>
                                                                    <p>Would you like to accept this offer? </p>
                                                                    @endif
                                                                    <div class="btns-green-blue btns-text-align-right">

                                                                        @if($offer->property->property_type == config('constant.property_type.Rent'))
                                                                        <a href="{{route('frontend.acceptRent.offer',$offer->id)}}" class="btn div-message btn-green button" id="accept-btn">Confirm</a>
                                                                        @else
                                                                        <a href="{{route('frontend.accept.offer',$offer->id)}}" class="btn div-message btn-green button" id="accept-btn">Confirm</a>
                                                                        @endif
                                                                        <input type="button" class="btn btn-blue button" name="cancel" id="cancel-accept" data-dismiss="modal" value="Cancel">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="button" data-toggle="modal" data-target="#confirm-reject-{{$offer->id}}" class="btn btn-default div-message mar-left">Reject</button>
                            <div class="modal fade" id="confirm-reject-{{$offer->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="err" id="add_err_fav_con"></div>
                                                <div class="col-md-12 col-sm-12"id="favdiv">
                                                    <form class="form-horizontal usersignup-form" role="form" name="confirmfav" id="lease-agreement-form-login-favorite-confirm" method="post"                                            >
                                                        <div id="usersignip-form">
                                                            <div class="form-group text-center">
                                                                <div>
                                                                    <p>Are you sure you want to reject this offer?</p>
                                                                    <a href="{{route('frontend.reject.offer',$offer->id)}}" class="btn btn-default"">Confirm</a>
                                                                    <input type="button" class="btn btn-default" name="cancel" id="inputbutton" data-dismiss="modal" value="Cancel">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="counter-offer" class="btn btn-default mar-left">Counter Offer</button>
                        </div>
                        <div id="flip_counter-offer" style="display:none;">
                            {{ Form::open(['url'=>route('frontend.counter.offer'), 'id'=>"make-an-offer-form", 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                            <input type="hidden" class="form-control" name="property_type" value="{{ $offer->property->property_type??"" }}">
                            <input type="hidden" class="form-control" name="offer_id" value="{{ $offer->id??"" }}">
                            <div class="form-group">
                                <div class="col-lg-12">
                                    <label for="" class="control-label">Counter Offer Price</label>
                                    <input type="number" id="offer_price" class="form-control" name="offer_price" data-rule-required="true" data-rule-number="true" data-msg-number="Please enter valid price"  value="" placeholder="Enter your counter offer price" aria-required="true">
                                    <div  class="bottom_btns col-lg-12">
                                        <div>
                                            <div class="form-group pull-right">
                                                <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="counter">
                                                <button type="button" id="toggleclose" class="btn btn-default">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{Form::close()}}
                        </div>
                    <?php } ?>
                    <div class="" id="mymessagesviewreply-box date-box">
                        <table></table>
                        <div>
                            <table>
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
                                                            echo date('H:i:s',
                                                                strtotime($off->created_at));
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
                                                    if (((isset($offer->sale_counter_offers)
                                                        && $offer->sale_counter_offers[0]->user_id
                                                        != Auth::id()) || (!isset($offer->sale_counter_offers)
                                                        && Auth::id() == $offer->owner_id))
                                                        && (config('constant.inverse_offer_status.pending')
                                                        == $offer->status)) {
                                                        ?>
                                                        @if($key == 0)
                                                        <div  class="bottom_btns pull-right">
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
                                                            echo date('H:i:s',
                                                                strtotime($off->created_at));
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
                                                    if (((isset($offer->rent_counter_offers)
                                                        && $offer->rent_counter_offers[0]->user_id
                                                        != Auth::id()) || (!isset($offer->rent_counter_offers)
                                                        && Auth::id() == $offer->owner_id))
                                                        && (config('constant.inverse_offer_status.pending')
                                                        == $offer->status)) {
                                                        ?>
                                                        @if($key == 0)
                                                        <div  class="bottom_btns pull-right">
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
        </div><!--</row>-->
    </div><!--</container>-->
</div><!--</offers-page>-->
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {
        $('#counter-offer').click(function () {
            $('#flip_counter-offer').toggle();
        });
        $('#buyer_decline_counter').click(function () {
            $('#buyer_counter-offer').toggle();
        });
        $('#toggleclose').click(function () {
            $('#flip_counter-offer').hide();
        });
    });
</script>
@endsection   