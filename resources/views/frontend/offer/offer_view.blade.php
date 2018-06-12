@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('content')
<div class="col-md-9 col-sm-9">
    @if($owner->business_profile)
    <h4>Offer To : {{ $owner->business_profile->company_name }}</h4>
    @endif
    @if($owner->user_profile)
    <h4>Offer To : {{ $owner->user_profile->full_name }}</h4>
    @endif
    <div class="jumbotron" id="mymessagesviewreply-box">
        <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0">
            <tbody>
                <tr>
                    <td><p><strong>Offer Price :</strong>@if($offer->tentative_offer_price) {{  $offer->tentative_offer_price }} @else NA @endif </p></td>
                    <td><p><strong>Listing Type :</strong> @if( $offer->type) {{ config('constant.property_type.'. $offer->type) }} @endif</p>
                    </td>
                </tr>
                <tr>
                    <td><p><strong>Any Closing Cost Assistance Requested? :</strong> @if( $offer->closing_cost_requested) {{ config('constant.closing_cost_requested.'. $offer->closing_cost_requested) }} @else NA @endif</p></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td><p><strong>Percentage of Price :</strong> @if( $offer->percentage_of_price) {{  $offer->percentage_of_price }} @else NA @endif</p></td>
                    <td><p><strong>Fixed $ Amount :</strong> @if( $offer->fixed_amount) {{  $offer->fixed_amount }} @else NA @endif</p></td>
                </tr>
                <tr>
                    <td><p><strong>Any Contingencies :</strong> @if( $offer->any_contingencies) {{ config('constant.any_contingencies.'. $offer->any_contingencies) }} @else NA @endif</p></td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="2"><p><strong>Details :</strong>  @if( $offer->contingencies_explain) {{ config('constant.any_contingencies.'. $offer->contingencies_explain) }} @else NA @endif</p></td>
                </tr>
                <tr>
                    <td colspan="2"><p><strong>Loan Status :</strong> Not Approved</p></td>
                </tr>
                <tr>
                    <td colspan="2"><p><strong>Source of cash :</strong> @if( $offer->source_of_cash) {{  $offer->source_of_cash }} @else NA @endif</p></td>
                </tr>
                <tr>
                    <td colspan="2"><p><strong>Optional Message to Seller/Buyer :</strong> @if( $offer->optional_message) {{  $offer->optional_message }} @else NA @endif</p></td>
                </tr>
                <tr>
                    <td> <p><strong>Status :</strong> @if( $offer->status == config('constant.offer_status.pending'))  Pending @else Approved @endif</p></td>
                    <td><p><strong>Offer Date :</strong> {{  $offer->created_at }}</p></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <p><strong>Attached Qualification Document :</strong>&nbsp;
                            @if( $offer->qualification_document) {{ config('constant.qualification_document.'. $offer->qualification_document) }} @else NA @endif
                        </p>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            </tbody>
        </table>
        <div style="text-align: right;">
            <a href="mysentoffers.php"> <button type="button" class="btn btn-default">Back</button></a>
            <a href="http://www.freezylist.com/salesdetails.php?listingid=182" target="_blank"> <button type="button" class="btn btn-default">Related Listing</button></a>
            <div id="flip" style="display:none;">
                <form class="form-horizontal" role="form" name="reply" id="make-an-offer-form" method="post" enctype="multipart/form-data" action="http://www.freezylist.com/mysentoffersviewreply.php?touserid=&amp;offerid=171&amp;type=sale&amp;listingid=182&amp;ownerid=228" novalidate="novalidate">
                    <div class="form-group">
                        <label for="inputEmail3" class="col-sm-6 control-label">Counter Offer Price</label>
                        <div class="col-sm-6">
                            <input type="text" id="offer_price" data-rule-required="true" data-msg-required="Please enter the price" data-rule-number="true" data-msg-number="Please enter valid price" class="form-control" name="offer_price" value="" placeholder="Enter your counter offer price" aria-required="true">
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Send">
                        <button type="button" style="margin-top:20px;" id="toggleclose" class="btn btn-default">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('after-scripts')

<script>
    $(function () {


    });


</script>
@endsection