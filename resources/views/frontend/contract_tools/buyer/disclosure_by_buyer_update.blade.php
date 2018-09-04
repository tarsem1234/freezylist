@extends ('frontend.layouts.app')
@section ('title', ('Disclosures Rent Contract Tool Review Tenant'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common dis-que">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-sm-9">
                <div class="nested-div register-page"> 
                    <div class="heading-text">
                        <h2 class="first-child">Property Condition Disclaimer</h2>
                    </div>
                    <div class="para-text row mar-top">  
                        <div class="form-group">
                            <div class="col-sm-12">
                                <h4 class="first-child">INSTRUCTIONS TO THE SELLER</h4> 
                                <p class="offer-text">Complete this form yourself and answer each question to the best of your knowledge. If an answer is an estimate, clearly label it as such. Explain any YES answers and describe the nature and extent of any defects or repairs. If more space is needed, attach additional sheets. You may also attach any documents pertaining to repairs or corrections. The Seller hereby authorizes any real estate licensee involved in this transaction to provide a copy of this statement to any person or entity in connection with any actual or anticipated sale of the subject property.</p>
                            </div>
                        </div> 
                        <form>
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.disclosure_by_buyer_update_common_text')
                            </div>                           
                            <div class="col-sm-12">
                                <div class="btns-green-blue btns-text-align-right">
                                    <a href="{{route('frontend.thankyouPdBuyer')}}" class="btn btn-blue">Next</a>
                                </div>
                                 <div class="lease-agreement-inner-box">
                                <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                    <div class="heading-text-buyer">
                                        <h3>BUYER DETAILS:</h3>
                                    </div>                                   
                                </div>
                                <div class="col-md-12">
                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <label>BUYER NAME:</label>
                                                <input id="city" class="form-control" id="" name="buyer_name[]" value="" readonly="readonly">                                          

                                                <label>BUYER SIGNATURE:</label>
                                                <input id="city" class="form-control intro" id="" name="buyer_signature[]" readonly="readonly" value="">                                      

                                                <label>Date:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                <label>Time:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                <label>IP ADDRESS:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <label>BUYER NAME:</label>
                                                <input id="city" class="form-control" id="" name="buyer_name[]" value="" readonly="readonly">                                          

                                                <label>BUYER SIGNATURE:</label>
                                                <input id="city" class="form-control intro" id="" name="buyer_signature[]" readonly="readonly" value="">                                      

                                                <label>Date:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                <label>Time:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                <label>IP ADDRESS:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                    <div class="heading-text-seller">
                                        <h3>SELLER DETAILS:</h3>
                                    </div>

                                    <div class="seller-details">
                                        <div class="seller-details-div">
                                            <div class="form-group"> 

                                                <label>SELLER NAME:</label>
                                                <input id="city" class="form-control" id="" name="buyer_name[]" value="testrrry aaa wqd" readonly="readonly">                                          

                                                <label>SELLER SIGNATURE::</label>
                                                <input id="city" class="form-control intro" id="" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd">                                      

                                                <label>Date:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                <label>Time:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                <label>IP ADDRESS:</label>
                                                <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>                                                             
                            </div> 
                           
                            </div> 
                        </form>
                    </div>
                </div>
            </div>
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
@section('after-scripts')
@endsection

