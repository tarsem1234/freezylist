@extends ('frontend.layouts.app')
@section ('title', ('Sd Disclosures Rent Contract Tool Review Tenant'))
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
                        <form>
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.disclosure_by_buyer_update_common_text')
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
                                  <a href="{{route('frontend.sdThankYouBuyerForPd')}}" class="btn btn-blue">Update</a>
                            </div><!--</btns-green-blue>-->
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

