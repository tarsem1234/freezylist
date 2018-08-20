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
                                    <h5  class="first-child">(a) BUYER NAME(s):  </h5>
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
                                                <!-- signature-modal -->
                                                <div class="signature">                                              
                                                    <button type="button" class="btn btn-info btn-lg signature-button" data-toggle="modal" data-target="#myModal">Affix Signature</button>
                                                    <!-- Modal -->
                                                    <div id="myModal" class="modal fade dashboard-page" role="dialog">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content signature-model">                                                               
                                                                    <h4 class="modal-title">freezylist.lusites.xyz says</h4>
                                                                    <p>By affixing your digital signature, you are signing this document. Please confirm your signature</p>                                                                                                                                                                                         
                                                                    <div class="btns-green-blue text-center small-buttons">
                                                                        <button type="button" class="button btn btn-green" data-dismiss="modal">Ok</button>
                                                                        <button type="button" class="button btn btn-blue" data-dismiss="modal">Cancel</button>
                                                                    </div>                                                                
                                                            </div>
                                                        </div>
                                                    </div><!-- myModal -->
                                                </div>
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
                            <div class="btns-green-blue col-lg-12">
                                <a href="{{route('frontend.sdThankyouPurchaseAgreementByBuyer')}}" class="btn btn-blue">Submit</a>
                            </div><!--</btns-green-blue>-->
                        </form>
                    </div>
                </div>
            </div> 
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
