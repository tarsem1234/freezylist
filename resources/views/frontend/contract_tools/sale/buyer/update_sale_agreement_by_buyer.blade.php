@extends ('frontend.layouts.app')
@section ('title', ('Update Sale Agreement By Buyer Contract'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }}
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
                    <div class="heading-text">
                        <h2>PURCHASE AND SALE AGREEMENT</h2>
                    </div>
                    <div class="para-text row">  
                        <form>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <h5  class="first-child">(a) BUYER NAME(s):  </h5>
                                    <input type="text" class="form-control" value="{{getFullName($offer->buyer)}} {{ (isset($offer->buyerQuestionnaire->partners) && $offer->buyerQuestionnaire->partners) ?  !empty(getPartnersName($offer->buyerQuestionnaire->partners))?', ' .getPartnersName($offer->buyerQuestionnaire->partners) :" ":'' }}" readonly="readonly">
                                    <h5>(b) SELLER NAME(s):  </h5>
                                    <input type="text" class="form-control" value="{{getFullName($offer->seller)}} {{ (isset($offer->sellerQuestionnaire->partners) && $offer->sellerQuestionnaire->partners) ? !empty(getPartnersName($offer->sellerQuestionnaire->partners)) ? ','.getPartnersName($offer->sellerQuestionnaire->partners):'' :" " }}" readonly="readonly">
                                    <h5>(c) PROPERTY ADDRESS and/or DESCRIPTION:</h5>
                                    <p>Buyer agrees to purchase and Seller agrees to sell the real property identified as:</p>
                                    <div class="form-group">
                                        <label>Address & City: </label>
                                        <input type="text" class="form-control" value="{{($offer->property->street_address??"") . ", " . getCityName($offer->property->city_id) . ($offer->property->townhouse_apt? ', Apt# '.$offer->property->townhouse_apt :"") }}" readonly="readonly">
                                        <!--<input type="text" class="form-control" value="{{($offer->property->townhouse_apt? $offer->property->townhouse_apt.', ' :"") . ($offer->property->street_address??"") . ", " . getCityName($offer->property->city_id)}}" readonly="readonly">-->
                                    </div>
                                    <div class="form-group">
                                        <label>State: </label>
                                        <input id="state" class="form-control" value="<?php echo findState($offer->property->state_id); ?>" type="text" readonly="readonly">
                                    </div>
                                    <div class="form-group"> 
                                        <label>Zip code: </label>
                                        <input id="postal_code" class="form-control" min="0" value="<?php echo findZipCode($offer->property->zip_code_id); ?>" type="number" readonly="readonly">
                                    </div>
                                </div><!--col-md-12-->
                            </div>
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.update_sale_agreement_by_buyer_common_text',['offer'=>$offer])
                            </div> 
                            <div class="btns-green-blue col-lg-12">
                                <a href="{{route('frontend.thankyouPurchaseAgreementByBuyer')}}" class="btn btn-blue">Submit</a>
                            </div><!--</btns-green-blue>-->
                        </form>
                    </div>
                </div>
            </div> 
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
