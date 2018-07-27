@extends ('frontend.layouts.app')

@section ('title', ('Seller Property Condition Disclosure'))

@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }}
@endsection

@section('content')
<div class="container seller-property-condition-disclosure">
   <div class="row ">
      <div class="col-sm-12">  
         <div class="sidebar">
            @include('frontend.includes.sidebar')
         </div>
         <div class="col-sm-9 seller-property-condition-disclosure-text">
            <div class="nested-div">
               <div class="heading-text">
                  <h2>Signatures Step 2 of 6: Property Condition Disclaimer</h2>
               </div>
               <div class="para-text">
                  <p>The Property Condition Disclaimer form is a required disclosure.</p>
                  <ul>
                     <li>Please review this form carefully to understand the condition of the property as presented by the seller(s).</li>
                     <li> Known Defects on the property should be clearly disclosed.</li>
                     <li> Consult with your closing attorney to discover if any other disclosures should be provided to you [The Buyer(s)].</li>
                  </ul>
                  <p class="last-child">
                     * FREEZYLIST is not responsible for inadequate disclosures. State disclosure requirements are not standardized and may vary; please consult your closing attorney to ensure you are in compliance with all required and recommended disclosure requirements.*  
                  </p>
               </div>
               <div class="btns-green-blue">
                  <a href="{{route('frontend.disclosureBySellerUpdate')}}" class="btn btn-blue">Next</a>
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
