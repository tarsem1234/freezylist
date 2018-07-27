@extends ('frontend.layouts.app')
@section ('title', ('Advisory to Buyers and Sellers'))
@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }}
@endsection
@section('content')     
<div class="dashboard-page register-page make-an-offer seller-property-condition-disclosure">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row panel"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text">
                                    <h2>Advisory to Buyers and Sellers</h2>
                                </div>                                  
                            </div>
                            <form>
                                <div class="form-group">
                                    <div class="col-md-12">                                      
                                        <h4>PROPERTY ADDRESS:</h4>
                                        <div class="form-group">                           
                                            <textarea id="formatted_address" class="form-control" placeholder="Address" name="address" cols="50" rows="10"></textarea>                                           
                                        </div>
                                        <div class="form-group">                                           
                                            <input id="city" class="form-control" placeholder="City" name="city" type="text">                                          
                                        </div>

                                        <div class="form-group">                                         
                                            <input id="state" class="form-control" placeholder="State" name="state" type="text">                                           
                                        </div>
                                        <div class="form-group">               
                                            <input id="postal_code" class="form-control" min="0" placeholder="Zip Code" name="zip_code" type="number" value="" autocomplete="off">                                          
                                        </div>
                                        <h4>1. BUYER NAME(s):  </h4>
                                        <input type="text" class="form-control" id="" name="bname" value="" readonly="readonly">
                                        <input type="text" class="form-control" id="" name="bname" value="" readonly="readonly"> 
                                        <h4>2. SELLER NAME(s):  </h4>
                                        <input type="text" class="form-control" id="" name="sname" value="" readonly="readonly"> 
                                        <input type="text" class="form-control" id="" name="sname" value="" readonly="readonly"> 
                                        <p><b>This VA / FHA Loan Addendum is made a part of the Purchase and Sale Agreement for the Property identified above. Should any terms of this Addendum conflict with the terms of the Purchase and Sale Agreement, the terms of this agreement will take precedence.</b></p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>1. AMENDATORY CLAUSE:</h4> <p> "An amendatory clause must be included in the sales contract when the borrower has not been informed of the appraised value… The amendatory clause must contain the following language:" "It is expressly agreed that notwithstanding any other provisions of this contract, the purchaser shall not be obligated to complete the purchase of the property described herein or to incur any penalty by forfeiture of earnest money deposits or otherwise unless the purchaser has been given in accordance with HUD/FHA or VA requirements a written statement by the Federal Housing Commissioner, Department of Veterans Affairs, or a Direct Endorsement lender setting forth the appraised value of the property of not less than $  
                                            55
                                            [sales price as stated in the contract]. The purchaser shall have the privilege and option of proceeding with consummation of the contract without regard to the amount of the appraised valuation. The appraised valuation is arrived at to determine the maximum mortgage the Department of Housing and Urban Development will insure. HUD does not warrant the value or the condition of the property. The purchaser should satisfy himself/herself that the price and condition of the property are acceptable." (HUD Handbook 4155.1 Chapter 3-4)</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>2.INSPECTIONS, REPAIRS, AND CONDITION OF PROPERTY:</h4><p> VA and FHA do not guarantee the value or condition of a home, or that it is free of defects. VA and FHA appraisals are not intended to be "home inspections." VA and FHA appraisals, seller's property condition disclosures, and Home Protection Plans are not substitutes for a professional home inspection. Well, septic, wood destroying insect and other inspections or certifications may be required. The lender may also require that certain repairs or treatments be completed, or that the property be connected to public water or sewer if available and feasible. The costs of any such inspections, certifications, treatments, connections or repairs should be negotiated in the Purchase and Sale Agreement.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>3.  CLOSING COSTS AND NON-ALLOWABLE SETTLEMENT CHARGES:</h4> <p> Government guidelines do not allow certain charges to be paid by the buyer. These "non-allowable" charges must be paid by the seller or the lender. Any seller contributions to the buyer's closing costs (including the VA Funding Fee) must be addressed in the Purchase and Sale Agreement, and any non-allowable charges will be included in the total amount of any seller contributions negotiated.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>4. REAL ESTATE CERTIFICATION:</h4><p> The buyer and seller certify that the terms and conditions of the sales contract are true to the best of their knowledge and belief and that any other agreement entered into by any of the parties in connection with the real estate transaction is part of, or attached to, the sales agreement." (HUD Handbook 4155.1, 3-3).</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>5. SQUARE FOOTAGE </h4><p> There are many ways of measuring square footage. Information is sometimes gathered from tax or real estate records on the property. Square footage provided by builders, real estate licensees or tax records is only an estimate with which to make comparisons, but it is not guaranteed. It is advised that you have a licensed appraiser determine actual square footage.</p>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="lease-agreement-inner-box">
                                    <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                        <div class="heading-text-buyer">
                                            <h3>BUYER DETAILS:</h3>
                                        </div>                                   
                                    </div>
                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <div class="col-md-12">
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

                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <div class="col-md-12">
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
                                        <div class="heading-text">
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

                                <div class="form-group btns-green-blue pull-right">
                                    <div class="col-sm-12">
                                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                    </div>
                                </div>

                        </div><!--panel-->
                    </div><!--right-dashboard-div-text-->
                </div><!--right-dashboard-div-->
            </div><!--col-->
        </div><!--content-->
    </div><!--container-->
</div><!--dashboard-page-->
@endsection