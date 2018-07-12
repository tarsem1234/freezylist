@extends ('frontend.layouts.app')

@section ('title', ('Sent Offers'))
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
    @if($owner->business_profile)
    <!--    <h4>Offer To : {{ $owner->business_profile->company_name }}</h4>-->
    @endif
    @if($owner->user_profile)
    <!--    <h4>Offer To : {{ $owner->user_profile->full_name }}</h4>-->
    @endif

    <div class="container offers-page">
        <div class="row">
            <div class=""> <h4>Offer To : aman chandra</h4></div>
            <div class="" id="mymessagesviewreply-box">
                <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0">
                    <tbody>
                        <tr>
                        <td><p><strong>Offer Price :</strong> <span>@if($offer->tentative_offer_price) {{  $offer->tentative_offer_price }} @else NA @endif </span></p></td>
                        </tr>
                        <tr>
                        <td><p><strong>Listing Type :</strong> <span> @if( $offer->type) {{ config('constant.property_type.'. $offer->type) }} @endif</span> </p>
                        </td>
                        </tr>
                        <tr>
                        <td><p><strong>Any Closing Cost Assistance Requested? :</strong> <span> @if( $offer->closing_cost_requested) {{ config('constant.closing_cost_requested.'. $offer->closing_cost_requested) }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr>
                        <td><p><strong>Percentage of Price :</strong> <span> @if( $offer->percentage_of_price) {{  $offer->percentage_of_price }} @else NA @endif </span></p></td>
                        </tr>
                        <tr>
                        <td><p><strong>Fixed $ Amount :</strong> <span> @if( $offer->fixed_amount) {{  $offer->fixed_amount }} @else NA @endif </span></p></td>
                        </tr>
                        <tr>
                        <td><p><strong>Any Contingencies :</strong> <span> @if( $offer->any_contingencies) {{ config('constant.any_contingencies.'. $offer->any_contingencies) }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr class="details_text">
                        <td colspan="2"><p><strong>Details :</strong>  @if( $offer->contingencies_explain) {{ config('constant.any_contingencies.'. $offer->contingencies_explain) }} @else NA @endif  </p></td>
                        </tr>
                        <tr>
                        <td colspan="2"><p><strong>Loan Status :</strong><span> Not Approved</span></p></td>
                        </tr>
                        <tr>
                        <td colspan="2"><p><strong>Source of cash :</strong>  <span>@if( $offer->source_of_cash) {{  $offer->source_of_cash }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr>
                        <td colspan="2"><p><strong>Optional Message to Seller/Buyer :</strong> <span> @if( $offer->optional_message) {{  $offer->optional_message }} @else NA @endif</span> </p></td>
                        </tr>
                        <tr>
                        <td> <p><strong>Status :</strong>  <span> @if( $offer->status == config('constant.offer_status.pending'))  Pending @else Approved @endif</span> </p></td>
                        </tr>
                        <tr>
                        <td><p><strong>Offer Date :</strong> <span>{{  $offer->created_at }}</span></p></td>
                        </tr>
                        <tr>
                        <td colspan="2">
                            <p><strong>Attached Qualification Document :</strong>&nbsp;
                                @if( $offer->doc_path)
                                <a href="{{ URL::to( '/storage/' . $offer->doc_path)  }}" class="download_btn">Download</a>
                                @else
                                NA
                                @endif
                            </p>
                        </td>
                        </tr>
                    </tbody>
                </table>


                <div class="bottom_btns text-center">
                    <a href="{{route('frontend.sent.offers')}}"> <button type="button" class="btn btn-default submit">Back</button></a>
                    <a  target="_blank"> <button type="button" class="btn btn-default related_listing">Related Listing</button></a>
                    <?php if ($offer->status == 0) { ?>
                        <!--<a href="{{-- route('frontend.sent.offers') --}}"> <button type="button" class="btn btn-default submit">Accept</button></a>-->
<!--                        <a href="{{-- route('frontend.reject.offer',$offer->id) --}}"> <button type="button" class="btn btn-default submit">Reject</button></a>
                        <a href="{{-- route('frontend.offer') --}}"> <button type="button" class="btn btn-default submit">Counter Offer</button></a>-->
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>


</div>
@endsection

@section('after-scripts')

<script>
    $(document).ready(function () {



</script>
@endsection