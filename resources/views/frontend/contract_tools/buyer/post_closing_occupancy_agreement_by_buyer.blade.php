@extends ('frontend.layouts.app')
@section ('title', ('post closing occupancy agreement'))

@section('after-styles')
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
{{ Html::style(mix('css/contract_tools.css')) }}
@endsection 
@section('content') 

<div class="dashboard-page register-page make-an-offer dis-que seller-property-condition-disclosure">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row panel"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text">
                                    <h2>Post Closing Occupancy Agreement</h2>
                                </div>                                  
                            </div>
                            <form>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <p><b>Please Note: This form should be used only for short-term residential occupancy for a term less than 30 days. A residential lease shall be used for a term longer than 30 days.</b><p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>1.  This Post-Closing Occupancy Agreement (Agreement) is entered into between</h6><p><p>
                                        <p>Seller(s):  <p>
                                            <input type="text" class="form-control" id="" name="seller[]" value="" readonly="readonly"> 
                                        <p>Buyer(s):  <p>
                                            <input type="text" class="form-control" id="" name="seller[]" value="" readonly="readonly"> 

                                        <p>Related to the occupancy of the following property located at:<p>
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
                                        <h6>2. Contract </h6>
                                        <p> Buyer and Seller entered into that certain Contract to Buy and Sell Real Estate dated <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="contract" value="" readonly="readonly"></span>
                                        and any amendments (Contract). All terms of the Contract are incorporated herein by reference. In the event of any conflict between this Agreement and the Contract, this Agreement shall control, subject to subsequent amendments to the Contract or this Agreement.<p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>3. Closing Date </h6>
                                        <p>Seller shall retain possession of the Property from date of Closing to <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="contract" value="" readonly="readonly"></span> days subsequent to Closing as set forth in the Contract (Term).<p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>4. Any improvement requiring maintenance or repair</h6>
                                        <p>  During the Term of this Agreement, Seller shall, at Seller's sole expense, keep the improvements and any personal property on the Property and owned by Buyer in the same condition and repair, normal wear and tear excepted, as of Closing, except as set forth in § 5. Unless such services are provided by a third party (e.g., homeowner's association), Seller also shall maintain the landscaping and mow the lawn as previously maintained. Seller shall provide timely notice to Buyer of any improvement requiring maintenance or repair.<p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>5.Responsible for any misuse</h6>
                                        <p> Buyer shall, at Buyer's sole expense, maintain and repair the heating and cooling systems including ventilation and ducts,plumbing, electrical wiring, roof and structural components of the Property and all appliances in the Property owned by Buyer, and the lawn sprinkler system, if any. Seller shall be responsible for any misuse, waste, neglect or damage to the Property or personal property on the Property caused by Seller or Seller's family or visitors.<p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>6. Reasonable prior notice</h6>
                                        <p> Upon reasonable prior notice to Seller, Buyer shall have access to the Property at all reasonable times and Buyer, or Buyer's designee, may enter the Property without interference or disturbing Seller's possession of the Property. Buyer shall have the right, but not the obligation, to restore the Property and any items of personal property owned by Buyer to the same condition of repair and cleanliness as existed at the date of this Agreement, or Closing, whichever shall be later, and, in such event, Seller shall pay Buyer, in addition to the rent, the costs of such repair or replacement.<p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>7. Term of the occupancy</h6>
                                        <p> Rent shall be at the rate of $ <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="perday" value="" readonly="readonly"></span>
                                        per day for the Term of the occupancy, payable in advance at Closing and delivery of deed. Should Seller vacate earlier, the unearned rent:
                                        <input type="radio" id="will" value="Yes" name="" disabled="disabled">
                                        <label for="will">Yes</label>
                                        <input type="radio" id="will-not" value="" name="" checked="checked">
                                        <label for="will-not">No</label>
                                        Will Not  be refunded to Seller.<p>
                                    </div>
                                </div> 

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>8. Should Seller not timely surrender possession</h6>
                                        <p>  of the Property to Buyer, Seller shall be subject to eviction and shall be additionally liable to Buyer for payment of $  
                                        <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="perday" value="" readonly="readonly"></span>
                                        per day from and after the Term, until possession is delivered to Buyer.<p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>9. Water and sewer</h6>
                                        <p> Water and sewer charges incurred during Seller's occupancy shall be paid by:<p>
                                            <input type="radio" id="incurred yes" name="incurred electricpaidby"  value="incurred Buyer" disabled="disabled">
                                        <label for="incurred yes">Buyer</label>
                                        <input type="radio" id="incurred no" name="incurred electricpaidby"  value="incurred Seller" checked="checked">
                                        <label for="incurred no">Seller  </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>10.  Electric and gas</h6>
                                        <p> Electric and gas service incurred during Seller's occupancy shall be paid by:</br>
                                            <input type="radio" id="electricpaidbyyes" name="electricpaidby"  value="Buyer" disabled="disabled">
                                        <label for="electricpaidbyyes">Buyer</label>
                                        <input type="radio" id="electricpaidbyno" name="electricpaidby"  value="Seller" checked="checked">
                                        <label for="electricpaidbyno">Seller  </label>
                                        Arrangements for the final reading and payments for said utilities and services shall be made by both parties.<p>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>11. Seller's "Renters Policy"</h6>
                                        <p><input type="radio" id="payBuyer" name="waterpaidby"  value="Buyer" disabled="disabled">
                                        <label for="payBuyer">Will</label>
                                        <input type="radio" id="paySeller" name="waterpaidby"  value="Seller" checked="checked">
                                        <label for="paySeller">Will Not</label>
                                        Will Not  maintain and pay the cost of (1) a Seller's "Renters Policy" covering Seller's personal property on the Property and (2)
                                        <input type="radio" id="costBuyer" name="waterpaidbyr"  value="Buyer" disabled="disabled">
                                        <label for="costBuyer">Will</label>
                                        <input type="radio" id="costSeller" name="waterpaidbyr"  value="Seller" checked="checked">
                                        <label for="costSeller">Will Not</label>
                                        maintain and pay the cost of adequate liability insurance in favor of both Seller and Buyer and supply to Buyer evidence of such insurance. Buyer agrees to maintain and shall pay the cost of Homeowner's Property Insurance Policy (which may be endorsed as a non-owner occupant/Buyer).<p>
                                    </div>
                                </div>



                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>12. security deposit amount</h6>
                                        <p>Seller agrees that a security deposit in the amount of  $  <span class="text-readonly"><input type="text" class="readonly" id="" name="security_deposit" value="" readonly="readonly"></span>                                            
                                        will be held by the Buyer from Closing until Seller vacates the Property. The security deposit shall be held and disbursed pursuant to the laws of the state. Generally, within one month after the Term of this Agreement.<p>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6>13. Arbitration or litigation </h6>
                                        <p>Anything to the contrary here in not with standing, in the event of any arbitration or litigation relating to this Agreement, prior to or after the Term of this Agreement, the arbitrator or court shall award to the prevailing party all reasonable costs and expenses, including attorney fees, legal fees and expenses.<p>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h6> 14. ADDITIONAL PROVISIONS:</h6>  
                                        <textarea rows="12" type="text" class="form-control text-height" id="" name="additional_provisions"></textarea>
                                    </div>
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
                                                    <input id="city" class="form-control" id="part236" name="buyer_name[]" value="testrrry aaa wqd">                                          

                                                    <label>BUYER SIGNATURE::</label>
                                                    <input id="city" class="form-control intro" id="signature236" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd" onclick="myFunction236()">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                                </div>
                                            </div>
                                        </div>

                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <div class="col-md-12">
                                                    <label>BUYER NAME:</label>
                                                    <input id="city" class="form-control" id="part236" name="buyer_name[]" value="testrrry aaa wqd">                                          

                                                    <label>BUYER SIGNATURE::</label>
                                                    <input id="city" class="form-control intro" id="signature236" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd" onclick="myFunction236()">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                        <div class="heading-text-buyer">
                                            <h3>SELLER DETAILS:</h3>
                                        </div>

                                        <div class="seller-details">
                                            <div class="seller-details-div">
                                                <div class="form-group"> 

                                                    <label>SELLER NAME:</label>
                                                    <input id="city" class="form-control" id="part236" name="buyer_name[]" value="testrrry aaa wqd">                                          

                                                    <label>SELLER SIGNATURE::</label>
                                                    <input id="city" class="form-control intro" id="signature236" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd" onclick="myFunction236()">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </form>
                        </div>


                        <div class="form-group btns-green-blue">
                            <div class="col-sm-12">
                                <div class="btns-green-blue">
                                    <a href="#" class="btn btn-blue">Next</a>
                                </div>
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



