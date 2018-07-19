@extends ('frontend.layouts.app')

@section ('title', ('Purchase and Sale Agreement Review (Draft)'))

@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }}
@endsection

@section('content')
<div class="container purchase-sale-agreement-review">
   <div class="row ">
      <div class="col-sm-12"> 

         <div class="sidebar">
            @include('frontend.includes.sidebar')
         </div>
         <div class="col-sm-9 purchase-sale-agreement-review-text">
            <div class="nested-div">
               <div class="heading-text">
                  <h2><i class="fa fa-chevron-right" aria-hidden="true"></i> Step 6 of 6: Purchase and Sale Agreement Review (Draft)</h2>
               </div>
               <div class="para-text">
                  <p class="first-chlid">Please review your draft Purchase and Sale Agreement. </p>
                  <p>In this form, it is critical that you confirm [& Update, if needed]:</p>
                  <ul>
                     <li>Seller Name(s)</li>
                     <p>To update - Navigate to "My Account"-> "Edit Profile" -> "Full (Legal) Name"</p>
                     <li>Earnest Money Escrow Agent (Third Party Attorney, Broker, Title Company, etc.)</li>
                     <p>To find an escrow agent, search using our "Network Portal" menu option!</p>
                     <li>Real Estate Commissions (If Applicable)</li>
                     <li>Responsive image	Your understanding of the terms of the contract.</li>
                  </ul>
               </div>
               <div class="next-btn">
                  <a href="#" class="btn btn-next">Next</a>
               </div>
            </div>
         </div>
      </div> 
   </div>
</div>
@endsection
@section('after-scripts')

<script>
   $(document).ready(function () {

   });

</script>


@endsection   
