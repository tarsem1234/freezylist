@extends ('frontend.layouts.app')
@section ('title', ('Lead-Based Paint Hazards'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common bottom-margin register-page ">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-sm-9">
                <div class="nested-div register-page"> 
                    <div class="heading-text">
                        <h2>Lead-Based Paint Hazards</h2>
                    </div>
                    <div class="para-text row"> 
                        <div class="form-group">
                            <div class="col-md-12">
                                <h4 class="first-chlid">1. Lead Warning Statement</h4><p>Every purchaser of any interest in residential real property on which a residential dwelling was built prior to 1978 is notified that such property may present exposure to lead from lead-based paint that may place young children at risk of developing lead poisoning. Lead poisoning in young children may produce permanent neurological damage, including learning disabilities, reduced intelligence quotient, behavioral problems, and impaired memory. Lead poisoning also poses a particular risk to pregnant women. The seller of any interest in residential real property is required to provide the buyer with any information on lead-based paint hazards from risk assessments or inspections in the seller's possession and notify the buyer of any known lead-based paint hazards. A risk assessment or inspection for possible lead-based paint hazards is recommended prior to purchase.<br>
                                    <i><b>Please note seller's disclosure obligations under 42 U.S.C. 4852d.</b></i></p>
                            </div><!--col-md-12-->
                        </div>
                        <div class="form-group para-text">
                            <div class="col-md-12"> 
                                <h4>2.Seller's/Lessor's Disclosure </h4>
                                <h5>a. Presence of lead-based paint and/or lead-based paint hazards below:</h5>
                                <input type="radio" name="presencelead[]" id="presencelead" value="knownleadbased">
                                <label for="presencelead">Known lead-based paint and/or lead-based paint hazards are present in the housing.</label>
                                <input type="radio" name="presencelead[]" id="presencelead-no" value="noknowledge">
                                <label for="presencelead-no">Seller has no knowledge of lead-based paint and/or lead-based paint hazards in the housing.</label>
                                <h5>b. Records and reports available to the seller below:</h5>
                                <input type="radio" name="recordsandreports[]" id="recordsandreports" value="sellerhasreports">
                                <label for="recordsandreports">Seller has provided the purchaser with all available records and reports pertaining to lead-based paint and/or lead-based paint hazards in the housing (list documents below).Known lead-based paint and/or lead-based paint hazards are present in the housing.</label>
                                <input type="radio" name="recordsandreports[]" id="recordsandreportsno" value="sellerhasnoreports">
                                <label for="recordsandreportsno">Seller has no reports or records pertaining to lead-based paint and/or lead-based paint hazards in the housing.</label>
                            </div>
                        </div><!--col-md-12-->
                        <div class="form-group">
                            <div class="col-md-12"> 
                                <h4>3.Purchaser's/Lessee's Acknowledgment (initial) </h4>
                                <h5>c. Seller/Lessor hereby provides the Buyer/Lessee with the EPA's Lead Based Paint Pamphlet Here:<a href=""> "Lead Based Paint Disclosure Pamphlet".</a> </h5>
                                <p> Adobe Reader may be required to view this form- you may download a free version here:<a href=""> "Download Adobe Reader".</a> </p>     
                                </div><!--col-md-12-->
                                <div class="col-md-12 clearfix"> 
                                <div class="checkbox">  
                                    <input type="checkbox" class="styled-checkbox"  value="Lead-Based Paint Disclosure" name="addenda[]" id="addenda" disabled="disabled">
                                    <label for="addenda">I have read the EPA's "Lead Based Paint Disclosure Pamphlet" </label>
                                </div>  
                                 </div><!--col-md-12-->
                                 <div class="col-md-12"> 
                                <div class="checkbox clearfix">      
                                    <input type="checkbox" class="styled-checkbox"  value="Lead-Based Paint Disclosure" name="addenda[]" id="addenda" disabled="disabled">
                                    <label for="addenda">Purchaser has received copies of all information from the seller/lessor listed above. </label>
                                </div> 
                            </div><!--col-md-12-->
                        </div>
                        
                        
                        <div class="form-group clearfix">
                            <div class="col-md-12"> 
                                <h5 class="first-chlid">d. Purchaser has check below:</h5>
                                <input type="radio" name="opportunity[]" id="opportunity" value="10-day opportunity" disabled="disabled">
                                <label for="opportunity">Received a 10-day opportunity (or mutually agreed upon period) to conduct a risk assess-ment or inspection for the presence of lead-based paint and/or lead-based paint hazards; or</label>
                                <input type="radio" name="opportunity[]" id="opportunity" value="Waived the opportunity" disabled="disabled">
                                <label for="recordsandreportsno">Waived the opportunity to conduct a risk assessment or inspection for the presence of lead-based paint and/or lead-based paint hazards.</label>
                            </div><!--col-md-12-->
                        </div>

                        <div class="form-group">
                            <div class="col-md-12">
                                <h4>4. Certification of Accuracy</h4><p>The following parties have reviewed the information above and certify, to the best of their knowledge, that the information they have provided is true and accurate.</p>
                            </div><!--col-md-12-->
                        </div>
                        <div class="btns-green-blue col-lg-12">
                            <a href="#" class="btn btn-green">Submit</a>
                            <a href="#" class="btn btn-blue">Reset</a>
                        </div><!--</btns-green-blue>-->  
                    </div>
                </div>

            </div><!--</col>-->
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection