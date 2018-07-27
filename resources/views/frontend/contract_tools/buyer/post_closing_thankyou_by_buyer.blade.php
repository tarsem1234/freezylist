@extends ('frontend.layouts.app')
@section ('title', ('post closing thankyou by buyer'))
@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }} 
{{ Html::style(mix('css/contract-tools-buyer.css')) }}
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
                  <h2>Step 6 of 6: Purchase and Sale Agreement</h2>
               </div>
               <div class="para-text">
                  <p class="first-chlid">Your final and most important document is the Purchase and Sale Agreement. </p>
                  <p>In this form, it is critical that you confirm:</p>
                  <ul>
                     <li>Buyer Name(s)</li>
                     <li>Earnest Money Escrow Agent (Third Party Attorney, Broker, Title Company, etc.)</li>
                     <li>Any Special Contingencies.</li>
                     <li>Your understanding of the terms of the contract.</li>
                  </ul>
               </div>
               <div class="btns-green-blue">
                  <a href="#" class="btn btn-blue">Next</a>
               </div>
            </div>
         </div>
      </div> 
   </div>
</div>
@endsection
@section('after-scripts') 
