@extends ('frontend.layouts.app')

@section ('title', ('Sales'))
{{ Html::style(mix('css/dashboard.css')) }}
@section('content')
<div class="container">
    @if($owner->business_profile)
    <h4>Offer To : {{ $owner->business_profile->company_name }}</h4>
    @endif
    @if($owner->user_profile)
<!--    <h4>Offer To : {{ $owner->user_profile->full_name }}</h4>-->
    @endif
  
    <div class="container offers-page">
    <div class="col-lg-12"> <h4>Offer To : aman chandra</h4></div>
            <div class="col-lg-12" id="mymessagesviewreply-box">
        
        
        
        
        
        <table width="100%" border="0" style="border:0px;" cellspacing="0" cellpadding="0">
            <tbody>
                <tr>
                    <td><p><strong>Offer Price :</strong> <span>12</span></p></td>
                 
                   
                </tr>
                 <tr>
                   
                    <td><p><strong>Listing Type :</strong> <span> Sale</span> </p>
                    </td>
                </tr>
                <tr>
                    <td><p><strong>Any Closing Cost Assistance Requested? :</strong> <span> Yes</span> </p></td>
                  
                </tr>
                <tr>
                    <td><p><strong>Percentage of Price :</strong> <span> NA </span></p></td>
                   
                </tr>
                <tr>
                    
                    <td><p><strong>Fixed $ Amount :</strong> <span> 22 </span></p></td>
                </tr>
                <tr>
                    <td><p><strong>Any Contingencies :</strong> <span> Yes</span> </p></td>
                    
                </tr>
                <tr class="details_text">
                    <td colspan="2"><p><strong>Details :</strong>    </p></td>
                </tr>
                <tr>
                    <td colspan="2"><p><strong>Loan Status :</strong><span> Not Approved</span></p></td>
                </tr>
                <tr>
                    <td colspan="2"><p><strong>Source of cash :</strong>  <span>dd</span> </p></td>
                </tr>
                <tr>
                    <td colspan="2"><p><strong>Optional Message to Seller/Buyer :</strong> <span> sdfsdf</span> </p></td>
                </tr>
                <tr>
                    <td> <p><strong>Status :</strong>  <span> Pending</span> </p></td>
                </tr>
                 <tr>
                    <td><p><strong>Offer Date :</strong> <span>2018-06-13 08:16:42</span></p></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <p><strong>Attached Qualification Document :</strong>&nbsp;
                                                        <a class="download_btn" href="http://freezylist.lusites.xyz/storage/2018-06-12-06-56-28/CgFd1fNs8EFuvslGXu9hInAqiFTFnunDqybTvT2z.jpeg" target="_blank">Download</a>
                                                    </p>
                    </td>
                </tr>
            </tbody>
        </table>
        
        
        <div class="bottom_btns" style="text-align: right;">
            <a href="http://freezylist.lusites.xyz/sent-offers"> <button type="button" class="btn btn-default submit">Back</button></a>
            <a href="http://www.freezylist.com/salesdetails.php?listingid=182" target="_blank"> <button type="button" class="btn btn-default related_listing">Related Listing</button></a>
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