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
                        <h2>Advisory to Buyers and Sellers</h2>
                    </div>
                    <div class="para-text row">   
                        <form>
                            <div class="col-md-12">
                                <h4 class="first-child">PROPERTY ADDRESS:</h5>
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
                                    <input type="text" class="form-control" id="" name="bname" value="" readonly="readonly" placeholder="freezylist buyer name">
                                    <input type="text" class="form-control" id="" name="sname" value="" readonly="readonly" placeholder="freezylist seller name"> 
                                    <h5>**It is strongly recommended that Buyers and Sellers include appropriate contingency or other clauses in all Purchase and Sale Agreement offers with respect to these or any other items of concern, and that all such contingencies should include enough time to get a professional evaluation of these items.**</h5>
                            </div><!--col-md-12-->
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.advisory_to_buyers_and_sellers_common_text')
                            </div>
                            <div class="btns-green-blue col-lg-12">
                                <a href="{{route('frontend.advisoryToBuyersAndSellersThankYouBuyer')}}" class="btn btn-blue">Next</a> 
                            </div>
                        </form> 
                    </div><!--</para-text>-->
                </div><!--</nested-div>-->
            </div><!--</col-9>-->
        </div><!--</col-12>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
