@extends ('frontend.layouts.app')
@section ('title', ('Rent Lease Agreement'))
@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }}
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common">
   <div class="row">
      <div class="col-sm-12">
         <div class="sidebar">
            @include('frontend.includes.sidebar')
         </div>
         <div class="col-md-9 col-sm-8">
                <div class="nested-div register-page">
                    <div class="include-text">
                        @include('frontend.contract_tools.include_files.lease_agreement_review_commom_text')
                    </div>
                    <div class="form-group btns-green-blue">
                     <div class="col-sm-12">
                        <div class="btns-green-blue">
                            <a href="{{route('frontend.thankyouLeaseAgreementTenant')}}" type="submit" class="button btn btn-blue">Next</a>
                        </div>
                     </div>
                  </div> 
                </div>
            </div>
      </div><!--</col>-->
   </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
