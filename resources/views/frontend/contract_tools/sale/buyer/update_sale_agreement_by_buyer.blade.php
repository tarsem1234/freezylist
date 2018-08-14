@extends ('frontend.layouts.app')
@section ('title', ('Update Sale Agreement Byseller Contract'))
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
            <div class="col-sm-9">
                <div class="nested-div register-page"> 
                    <div class="heading-text">
                        <h2>PURCHASE AND SALE AGREEMENT</h2>
                    </div>
                    <div class="para-text row">  
                        <form>
                            <div class="form-group">
                                <div class="col-md-12">                                      
                                    <h4  class="first-child">(a) BUYER NAME(s):  </h4>
                                    <input type="text" class="form-control" id="" name="bname" value="" readonly="readonly"> 
                                    <h5>(b) SELLER NAME(s):  </h5>
                                    <input type="text" class="form-control" id="" name="sname" value="" readonly="readonly"> 

                                    <h5>(c) PROPERTY ADDRESS and/or DESCRIPTION:</h5>
                                    <p>Buyer agrees to purchase and Seller agrees to sell the real property identified as:</p>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="inputPassword3" placeholder="Address" name="street_address" value="" readonly="readonly">                                          
                                    </div>
                                    <div class="form-group">                                           
                                        <input id="city" class="form-control" placeholder="City" name="city" type="text" readonly="readonly">                                          
                                    </div>

                                    <div class="form-group">                                         
                                        <input id="state" class="form-control" placeholder="State" name="state" type="text" readonly="readonly">                                           
                                    </div>
                                    <div class="form-group">               
                                        <input id="postal_code" class="form-control" min="0" placeholder="Zip Code" name="zip_code" type="number" readonly="readonly">                                        
                                    </div>
                                </div><!--col-md-12-->
                            </div>
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.update_sale_agreement_by_buyer_common_text')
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
