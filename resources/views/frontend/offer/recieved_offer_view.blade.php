@extends ('frontend.layouts.app')

@section ('title', ('Recieved Offer'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>
    p{
        text-align: left;
    }
</style>
@endsection 
@section('content')
<div class="container">
    <div class="container offers-page">
        <div class="row">
            <div class=""> <h4>Recieved To : aman chandra</h4></div>
            <div class="" id="mymessagesviewreply-box">
                <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0"></table>
                <div>
                    <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0">
                        <tbody>
                            <tr>
                                @if($offer->property->property_type == config('constant.inverse_property_type.Rent'))
                            <td> <p><strong>Tentative Rent/Month Price Offer :</strong><span> {{  $offer->rent_price??"NA" }}</span></p></td>
                            @else
                            <td> <p><strong>Tentative Rent/Month Price Offer :</strong> <span>{{  $offer->tentative_offer_price??"NA" }} </span></p></td>
                            @endif
                        </tr><tr>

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
                    <tr>
                    <td style="vertical-align:top"> <b>Information on the Rental Process and Tenant Screening:</b><a href="#" target="_blank" style="color:#2261a0;">Rental Process Guidance</a></td>
                    </tr>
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
                    <td colspan="2"><p><strong>Pet Type(s) :</strong> <span>{{  $offer->pets_type??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td colspan="2"><p><strong>Other Details :</strong><span> {{  $offer->pet_other_explanation??"NA" }}</span></p></td>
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
                    <td><p><strong>Percentage of Price :</strong> <span>{{ $offer->percentage_of_price??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Any Contingencies :</strong><span> {{ config('constant.any_contingencies.'. $offer->any_contingencies)??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Details :</strong> <span>{{ $offer->contingencies_explain??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Loan Status :</strong><span> {{ config('constant.qualification_documents.'. $offer->qualification_document)??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Source of cash :</strong> <span>{{ $offer->source_of_cash??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Optional Message to Seller/Buyer :</strong> <span>{{ $offer->optional_message??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Status :</strong> <span>{{ config('constant.offer_status.'. $offer->status)??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Attached Qualification Document :</strong><span> {{ $offer->doc_path??"NA" }}</span></p></td>
                    </tr>
                    <tr>
                    <td><p><strong>Offer Date  :</strong><span> {{date("d F Y", strtotime($offer->created_at))}}</span></p></td>
                    </tr>
                    @endif
                </tbody>
            </table>
            <div  class="bottom_btns" style="text-align: right;">
                <a href="myoffers.php"> <button type="button" class="btn btn-default">Back</button></a>
                <a href="#" target="_blank"> <button type="button" class="btn btn-default related_listing">Related Listing</button></a>
                <?php if ($offer->status == 0) { ?>
                    <button type="button" data-id="2" data-toggle="modal" data-target="#confirm-accept-{{$offer->id}}" class="btn btn-default">Accept</button>
                    <div class="modal fade" id="confirm-accept-{{$offer->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="err" id="add_err_fav_con"></div>
                                        <div class="col-md-12 col-sm-12" id="favdiv">
                                            <form class="form-horizontal usersignup-form" role="form" name="confirmfav" id="lease-agreement-form-login-favorite-confirm" method="post">
                                                <div id="usersignip-form">
                                                    <div class="form-group">
                                                        <div>
                                                            <p>Are you sure you want to accept this offer?</p>
                                                            <input type="button" class="btn btn-default div-message" name="submit" id="inputbutton" value="Confirm" onclick="acceptrecord('75', '243');" style="width: 100px;">
                                                            <input type="button" class="btn btn-default" name="cancel" id="inputbutton" data-dismiss="modal" value="Cancel" style="width: 100px;">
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

                    <button type="button" data-id="1" data-toggle="modal" data-target="#confirm-reject-{{$offer->id}}" class="btn btn-default div-message">Reject</button>
                    <div class="modal fade" id="confirm-reject-{{$offer->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="err" id="add_err_fav_con"></div>
                                        <div class="col-md-12 col-sm-12" id="favdiv">
                                            <form class="form-horizontal usersignup-form" role="form" name="confirmfav" id="lease-agreement-form-login-favorite-confirm" method="post">
                                                <div id="usersignip-form">
                                                    <div class="form-group">
                                                        <div>
                                                            <p>Are you sure you want to reject this offer?</p>
                                                            <input type="button" class="btn btn-default" name="submit" id="inputbutton" value="Confirm" onclick="rejectrecord('75', '243');" style="width: 100px;">
                                                            <input type="button" class="btn btn-default" name="cancel" id="inputbutton" data-dismiss="modal" value="Cancel" style="width: 100px;">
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
                    <button type="button" id="counter-offer" class="btn btn-default">Counter Offer</button>
                </div>
            <?php } ?>
            <div id="flip_counter-offer" style="display:none;">
                    {{ Form::open(['url'=>route('frontend.counter.offer'), 'id'=>"make-an-offer-form", 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                            <input type="hidden" class="form-control" name="property_type" value="{{ config('constant.property_type.'.$offer->property->property_type)??"" }}">
                            <input type="hidden" class="form-control" name="property_id" value="{{ $offer->property->id??"" }}">
                            <input type="hidden" class="form-control" name="offer_id" value="{{ $offer->id??"" }}">
                            <input type="hidden" class="form-control" name="owner_id" value="{{ $offer->property->user_id??"" }}">
                    <div class="form-group">
                        <label for="" class="control-label">Counter Offer Price</label>
                        <div class="">
                            <input type="number" id="offer_price" class="form-control" name="offer_price" data-rule-required="true" data-rule-number="true" data-msg-number="Please enter valid price"  value="" placeholder="Enter your counter offer price" aria-required="true">
                             <div  class="bottom_btns">
                        <div class="form-group">                          
                            <div class="pull-right">
                                <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="counter">
                                <button type="button" id="toggleclose" class="btn btn-default">Cancel</button>
                            </div>
                        </div>
                    </div>
                        </div>
                    </div>
                    {{Form::close()}}
            </div>

            <div class="" id="mymessagesviewreply-box date-box">

                <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0"></table>
                <div>
                    <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0">
                        <tbody>
                            <!--<div class=""> <h4>SENT BY YOU</h4></div>-->
                            <?php if($offer->sale_counter_offers->count()){
                                foreach($offer->sale_counter_offers as $off){
                                ?>
                            <tr>
                                <td>
                                    <p><strong>COUNTER OFFER PRICE :</strong> {{ $off->counter_offer_price??"" }}
                                        <span class="date"><?php date("h:i:sa", $off->created_at); ?> / {{date("d F Y", strtotime($off->created_at))}}</span></p>
                                </td>
                            </tr>
                            <?php } } ?>
                        </tbody>
                    </table>
                </div>
                <div  class="bottom_btns" style="text-align: right;"></div>
                </table>

            </div>


            <!--                    
                                
                                    <div class="" id="mymessagesviewreply-box">           
                                        <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0">
                                            <tbody><tr>
                                                <td><p><strong>Counter Offer Price :</strong> $12,222</p></td>
                                                <td><p><strong>Date :</strong> 2018-07-13 04:25:39</p></td>
                                                <td><p> <button style="margin-top:20px;" type="button" id="toggle1" class="btn btn-default">Decline & Counter</button> </p></td>
                                                </tr>
                                                <tr>
                                                <td colspan="3">
                                                    <div id="fliprecount" style="display:none;">
                                                        <form class="form-horizontal" role="form" name="reply" id="make-an-offer-form-re-count" method="post" enctype="multipart/form-data" action="http://www.freezylist.com/myrentoffersviewreply.php?touserid=236&amp;offerid=75&amp;type=rent&amp;listingid=79&amp;ownerid=243" novalidate="novalidate">
                                                            <div class="form-group">
                                                                <label for="inputEmail3" class="col-sm-7 control-label">New Counter Offer Price</label>
                                                                <div class="col-sm-5">
                                                                    <input type="text" id="offer_price" class="form-control" name="offer_price_re_counter" data-rule-number="true" data-rule-digits="true" data-rule-required="true" data-msg-number="Please enter valid price" data-msg-digits="Please only enter numbers!" data-msg-required="Please enter the price" value="" placeholder="Enter your counter offer price" aria-required="true">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="col-sm-12">
                                                                    <input type="submit" class="btn btn-default" name="submitrecount" id="inputbutton" value="Send">
                                                                    <button type="button" style="margin-top:20px;" id="toggle1close" class="btn btn-default">Cancel</button>
                                                                </div></div>
                                                        </form>
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                </tr>
                                                <tr>
                                                <td><p><strong>Counter Offer Price :</strong> $1,111</p></td>
                                                <td><p><strong>Date :</strong> 2018-07-13 04:25:03</p></td>
                                                <td><p> <strong>Sent By You </strong>
                                                    </p></td>
                                                </tr>
                                                <tr>
                                                <td colspan="3">
                                                    <div id="fliprecount" style="display:none;">
                                                        <form class="form-horizontal" role="form" name="reply" id="make-an-offer-form-re-count" method="post" enctype="multipart/form-data" action="http://www.freezylist.com/myrentoffersviewreply.php?touserid=236&amp;offerid=75&amp;type=rent&amp;listingid=79&amp;ownerid=243">
                                                            <div class="form-group">
                                                                <label for="inputEmail3" class="col-sm-7 control-label">New Counter Offer Price</label>
                                                                <div class="col-sm-5">
                                                                    <input type="text" id="offer_price" class="form-control" name="offer_price_re_counter" data-rule-number="true" data-rule-digits="true" data-rule-required="true" data-msg-number="Please enter valid price" data-msg-digits="Please only enter numbers!" data-msg-required="Please enter the price" value="" placeholder="Enter your counter offer price">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="col-sm-12">
                                                                    <input type="submit" class="btn btn-default" name="submitrecount" id="inputbutton" value="Send">
                                                                    <button type="button" style="margin-top:20px;" id="toggle1close" class="btn btn-default">Cancel</button>
                                                                </div></div>
                                                        </form>
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                </tr>
                                                <tr>
                                                <td><p><strong>Counter Offer Price :</strong> $200</p></td>
                                                <td><p><strong>Date :</strong> 2018-07-12 01:24:01</p></td>
                                                <td><p> <strong>Sent By You </strong>
                                                    </p></td>
                                                </tr>
                                                <tr>
                                                <td colspan="3">
                                                    <div id="fliprecount" style="display:none;">
                                                        <form class="form-horizontal" role="form" name="reply" id="make-an-offer-form-re-count" method="post" enctype="multipart/form-data" action="http://www.freezylist.com/myrentoffersviewreply.php?touserid=236&amp;offerid=75&amp;type=rent&amp;listingid=79&amp;ownerid=243">
                                                            <div class="form-group">
                                                                <label for="inputEmail3" class="col-sm-7 control-label">New Counter Offer Price</label>
                                                                <div class="col-sm-5">
                                                                    <input type="text" id="offer_price" class="form-control" name="offer_price_re_counter" data-rule-number="true" data-rule-digits="true" data-rule-required="true" data-msg-number="Please enter valid price" data-msg-digits="Please only enter numbers!" data-msg-required="Please enter the price" value="" placeholder="Enter your counter offer price">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <div class="col-sm-12">
                                                                    <input type="submit" class="btn btn-default" name="submitrecount" id="inputbutton" value="Send">
                                                                    <button type="button" style="margin-top:20px;" id="toggle1close" class="btn btn-default">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </td>
                                                <td></td>
                                                <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
            -->

        </div>
    </div>
</div>
</div>
</div>
<!--
                <div class="bottom_btns text-center">
                    <a href="{{route('frontend.sent.offers')}}"> <button type="button" class="btn btn-default submit">Back</button></a>
                    <a  target="_blank"> <button type="button" class="btn btn-default related_listing">Related Listing</button></a>
<?php if ($offer->status == 0) { ?>
                                            <a href="{{route('frontend.sent.offers')}}"> <button type="button" class="btn btn-default submit">Accept</button></a>
                                            <a href="{{route('frontend.reject.offer',$offer->id)}}"> <button type="button" class="btn btn-default submit">Reject</button></a>
                                            <a href="{{--route('frontend.offer')--}}"> <button type="button" class="btn btn-default submit">Counter Offer</button></a>
<?php } ?>
                </div>-->


@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {
        $('#counter-offer').click(function () {
            $('#flip_counter-offer').toggle();
        });
    });



</script>
@endsection