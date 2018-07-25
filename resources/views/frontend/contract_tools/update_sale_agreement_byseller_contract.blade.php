@extends ('frontend.layouts.app')
@section ('title', ('update sale agreement byseller contract'))

@section('after-styles')
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
@endsection 
@section('content') 

<div class="dashboard-page register-page make-an-offer dis-que">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row panel"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text">
                                    <h2>PURCHASE AND SALE AGREEMENT</h2>
                                </div>                                  
                            </div>
                            <form>
                                <div class="form-group">
                                    <div class="col-md-12">                                      
                                        <h4>1. BUYER NAME(s):  </h4>
                                        <input type="text" class="form-control" id="" name="bname" value="" readonly="readonly"> 
                                        <h4>2. SELLER NAME(s):  </h4>
                                        <input type="text" class="form-control" id="" name="sname" value="" readonly="readonly"> 

                                        <h4>3. PROPERTY ADDRESS and/or DESCRIPTION:</h4>
                                        <p>Buyer agrees to purchase and Seller agrees to sell the real property identified as:</p>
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

                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>4. PURCHASE PRICE:</h4> <p>$ <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="pprice1" value="" readonly="readonly"></span>
                                        Dollars, to be paid in cash or equivalent good funds at closing.</p> 
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>5. EARNEST MONEY:</h4><p> $<span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="emoney" value="" readonly="readonly"></span>  
                                        valid check or money order payable to Escrow Agent:  <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="agent" value="" readonly="readonly"></span>
                                        whose address is:<span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="agentaddress" value="" readonly="readonly"></span>  
                                        will be promptly delivered to Escrow Agent <b>no later than 5:00 PM, three (3) calendar days after the Acceptance Date</b></p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>6. CLOSING, EXPIRATION, & POSSESSION DATE: </h4><p>  <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="pdate" value="" readonly="readonly"></span>
                                        This is the date that the sale will be closed, or this Agreement will expire on this date at 11:59 PM. If this is not a business day, this date will be extended to the next business day. Any other change in this date must be agreed to in writing by all parties. Possession of the entire property will be given to the Buyer at the time of closing, unless a different time of possession is agreed to in a separate Occupancy Agreement.</p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4> 7. ITEMS INCLUDED OR EXCLUDED:: </h4><p>Included, if present, as part of the property sale: all real estate, buildings, improvements, appurtenances (rights and privileges), and <b>fixtures</b>. Fixtures include all things which are attached to the structure(s) by nails, screws, or other permanent fasteners, including, but not limited to all of the following, if present: attached light fixtures and bulbs, ceiling fans, attached mirrors; heating and cooling equipment and thermostats; plumbing fixtures and equipment; all doors and storm doors; all windows, screens, and storm windows; all window treatments (draperies, curtains, blinds, shades, etc.) and hardware; all wall-to-wall carpet; all built-in kitchen appliances and stove; all bathroom fixtures; gas logs, fireplace doors and attached screens; all security system components and controls; garage door openers and all remote controls; swimming pool and its equipment; awnings; permanently installed outdoor cooking grills; all fencing, landscaping and outdoor lighting; and mail boxes. Other items included in the sale:</p>
                                        <div class="col-sm-12">
                                            <textarea type="text" rows="4" id="optional_message" class="form-control text-height" required="" name="household_items" value="Living sofa set" readonly="readonly"></textarea>
                                            <p>Items that are not included in the sale:</p>
                                            <div class="form-group">                           
                                                <textarea id="formatted_address" class="form-control" placeholder="" name="notincludedinsale" value="" readonly="readonly"></textarea>                                           
                                            </div>
                                            <p>Leased items:</p>
                                            <div class="form-group">                           
                                                <textarea id="formatted_address" class="form-control" placeholder="" name="leaseditems" value="" readonly="readonly"></textarea>                                           
                                            </div>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>8. CLOSING COSTS:</h4><p> Unless otherwise stated in Special Stipulations or Addenda, closing costs are to be paid as follows: 
                                            Seller must pay all Seller’s existing loans, liens and related costs affecting the sale of the property, Seller's settlement fees, real estate commissions, the balance on any leased items that remain with the property, and a title insurance policy with Buyer to receive benefit of simultaneous issue. Any existing rental or lease deposits must be transferred to Buyer at closing. 
                                            Buyer must pay transfer taxes, deed and deed of trust recording fees, association transfer fees, hazard and any other required insurance, Buyer's settlement fees, and all Buyer’s loan related or lender required expenses.</p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>9. PRORATIONS, TAXES & ASSESSMENTS:</h4><p>  The current year’s property taxes, any existing tenant leases or rents, association or maintenance fees, (and if applicable, any remaining fuel), will be prorated as of the date of closing. Taxes for prior years and any special assessments approved before date of closing must be paid by Seller at or before closing. If applicable, roll back taxes or any tax or assessment that cannot be determined by closing date should be addressed in Special Stipulations or Addenda and will survive the closing</p>
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>10. HOME PROTECTION PLANS:</h4><p> Home Protection plans available for purchase are waived, unless addressed in Special Stipulations. Buyer and Seller understand that an administrative fee may be paid to the Real Estate Company if plan is purchased.</p>
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>11. SPECIAL STIPULATIONS:</h4><p>  The following special stipulations, if in conflict with any language contained within the pages of this Purchase and Sale Agreement, will control:</p>
                                   <div class="col-sm-12">
                                       <p>Stipulation (A)</p>
                                        <textarea type="text" rows="4" id="optional_message" class="form-control text-height" required="" name="household_items" value="Living sofa set" readonly="readonly"></textarea>
                                   <p>Stipulation (B)</p>
                                        <textarea type="text" rows="4" id="optional_message" class="form-control text-height" required="" name="household_items" value="Living sofa set" readonly="readonly"></textarea>
                                   <p>Stipulation (C)</p>
                                        <textarea type="text" rows="4" id="optional_message" class="form-control text-height" required="" name="household_items" value="Living sofa set" readonly="readonly"></textarea>
                                   
                                   </div>        
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>12. TIME IS OF THE ESSENCE: </h4><p>The failure to meet specified time limits will be grounds for canceling this Agreement.</p>
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>13. FAIR HOUSING AND EQUAL OPPORTUNITY:  </h4><p> This Property is being sold without regard to race, color, sex, religion, disability, marital status, family status, sexual orientation, age, ancestry, or national origin.</p>
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>14.  FINANCIAL AND APPRAISAL CONTINGENCIES:   </h4><p>This Agreement is contingent on Buyer obtaining loan(s) of Buyer’s choice. Buyer must deliver to Seller no later than 5:00 PM, ten (10) calendar days after the Acceptance Date either documented proof of available funds adequate to close, or a lender's conditional commitment letter proving that: full loan application has been made; the appraisal has been ordered; Buyer’s new loan(s) is not contingent on the sale of any other property (unless otherwise stated in this Agreement); Buyer has necessary cash reserves; and providing reasonable assurance of Buyer's ability to obtain financing with rates, terms, payments and conditions acceptable to Buyer. Failure to timely provide proof of available funds or commitment letter will be grounds for Seller to cancel this Agreement by delivering written Notice to Buyer, and all Earnest Money must be refunded to Buyer. VA/FHA Loan Addendum must be attached if Buyer is seeking VA or FHA financing</p>
                                        <p><b>Appraisal Contingency -</b> this Agreement is also contingent on the appraisal value equaling or exceeding the purchase price. If any repairs are required by the lender, Buyer must deliver to Seller a written list of lender required repairs. Seller must deliver to Buyer, no later than 5:00 PM, three (3) calendar days after receiving the repair list, a written Notice stating whether or not Seller will complete the repairs before closing at Seller’s expense. If Seller does not agree to perform such repairs, or does not reply within the time limit, this Agreement will cancel and all Earnest Money must be refunded to Buyer [see exception in (p)]. If, at anytime, the financial or appraisal contingency is not satisfied, Buyer may cancel this Agreement by delivering to Seller a written Notice of Cancellation, along with supporting documentation, and all Earnest Money must be refunded to Buyer.</p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>13. FAIR HOUSING AND EQUAL OPPORTUNITY:  </h4><p> This Property is being sold without regard to race, color, sex, religion, disability, marital status, family status, sexual orientation, age, ancestry, or national origin.</p>
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group btns-green-blue">
                                    <div class="col-sm-12">
                                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('after-scripts')
<script>
    $(document).ready(function () {
        $(':input[type=number]').on('mousewheel', function (e) {
            $(this).blur();
        });
    });
</script>
@endsection 



