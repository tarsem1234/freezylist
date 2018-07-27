@extends ('frontend.layouts.app')
@section ('title', ('post closing occupancy agreement'))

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
                                    <h2>Post Closing Occupancy Agreement</h2>
                                </div>                                  
                            </div>
                            <form>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4><i>Please Note: This form should be used only for short-term residential occupancy for a term less than 30 days. A residential lease shall be used for a term longer than 30 days.</i></h4>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>1. This Post-Closing Occupancy Agreement (Agreement) is entered into between</h4>
                                        <h4>Seller(s):  </h4>
                                        <input type="text" class="form-control" id="" name="seller[]" value="" readonly="readonly"> 
                                        <h4>Buyer(s):  </h4>
                                        <input type="text" class="form-control" id="" name="seller[]" value="" readonly="readonly"> 

                                        <h4>Related to the occupancy of the following property located at:</h4>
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
                                        <h4>2. Buyer and Seller entered into that certain Contract to Buy and Sell Real Estate dated
                                            <span class="text-readonly">
                                                <input type="text" class="readonly" id="text-form-input" name="contract" value="" readonly="readonly">
                                            </span>
                                            and any amendments (Contract). All terms of the Contract are incorporated herein by reference. In the event of any conflict between this Agreement and the Contract, this Agreement shall control, subject to subsequent amendments to the Contract or this Agreement.</h4>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>3. Seller shall retain possession of the Property from date of Closing to
                                            <span class="text-readonly">
                                                <input type="text" class="readonly" id="text-form-input" name="contract" value="{{round($days)??""}}" readonly="readonly">
                                            </span>
                                            days subsequent to Closing as set forth in the Contract (Term).
                                        </h4>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4> 4. During the Term of this Agreement, Seller shall, at Seller's sole expense, keep the improvements and any personal property on the Property and owned by Buyer in the same condition and repair, normal wear and tear excepted, as of Closing, except as set forth in § 5. Unless such services are provided by a third party (e.g., homeowner's association), Seller also shall maintain the landscaping and mow the lawn as previously maintained. Seller shall provide timely notice to Buyer of any improvement requiring maintenance or repair.</h4>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>5. Buyer shall, at Buyer's sole expense, maintain and repair the heating and cooling systems including ventilation and ducts,plumbing, electrical wiring, roof and structural components of the Property and all appliances in the Property owned by Buyer, and the lawn sprinkler system, if any. Seller shall be responsible for any misuse, waste, neglect or damage to the Property or personal property on the Property caused by Seller or Seller's family or visitors.</h4>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>6. Upon reasonable prior notice to Seller, Buyer shall have access to the Property at all reasonable times and Buyer, or Buyer's designee, may enter the Property without interference or disturbing Seller's possession of the Property. Buyer shall have the right, but not the obligation, to restore the Property and any items of personal property owned by Buyer to the same condition of repair and cleanliness as existed at the date of this Agreement, or Closing, whichever shall be later, and, in such event, Seller shall pay Buyer, in addition to the rent, the costs of such repair or replacement.</h4>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>7. Rent shall be at the rate of $
                                            <span class="text-readonly">
                                                <input type="text" class="readonly" id="text-form-input" name="perday" value="{{round($currentMortgage)??""}}" readonly="readonly">
                                            </span>
                                            per day for the Term of the occupancy, payable in advance at Closing and delivery of deed. Should Seller vacate earlier, the unearned rent:

                                            <input type="radio" id="will" value="Yes"
                                            <?php
                                            if ($savedQuestionSellerPostClosing->unearned_rents
                                                == config('constant.inverse_common_yes_no.Yes')) {
                                                ?>
                                                       checked="checked" <?php } ?> name="" disabled="disabled">
                                            <label for="will">Yes</label>

                                            <input type="radio" id="will-not" value=""
                                            <?php
                                            if ($savedQuestionSellerPostClosing->unearned_rents
                                                == config('constant.inverse_common_yes_no.No')) {
                                                ?>
                                                       checked="checked" <?php } ?> name="">
                                            <label for="will-not">No</label>
                                            Will Not  be refunded to Seller.</h4>
                                    </div>
                                </div> 

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <?php
                                        if ($savedQuestionSellerPostClosing->additional_charge
                                                == config('constant.inverse_common_yes_no.Yes')) {
                                            $additional_charge = $currentMortgage * 125 / 100;
                                        } else {
                                            $additional_charge = $currentMortgage;
                                        }
                                        ?>
                                        <h4>8. Should Seller not timely surrender possession of the Property to Buyer, Seller shall be subject to eviction and shall be additionally liable to Buyer for payment of $  
                                            <span class="text-readonly">
                                                <input type="text" class="readonly" id="text-form-input" name="perday" value="{{round($additional_charge)}}" readonly="readonly">
                                            </span>
                                            per day from and after the Term, until possession is delivered to Buyer.</h4>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>9. Water and sewer charges incurred during Seller's occupancy shall be paid by:</h4>
                                        <input type="radio" id="incurred yes" name=""
                                        <?php
                                        if ($savedQuestionSellerPostClosing->utilities
                                            == config('constant.inverse_common_yes_no.Yes')) {
                                            ?>
                                                   checked="checked" <?php } ?> value="incurred Buyer" disabled="disabled">
                                        <label for="incurred yes">Buyer</label>
                                        <input type="radio" id="incurred no" name=""
                                        <?php
                                        if ($savedQuestionSellerPostClosing->utilities
                                            == config('constant.inverse_common_yes_no.No')) {
                                            ?>
                                                   checked="checked" <?php } ?> value="incurred Seller">
                                        <label for="incurred no">Seller  </label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>10. Electric and gas service incurred during Seller's occupancy shall be paid by:</br>
                                            <input type="radio" id="electricpaidbyyes" name="electricpaidby"
                                            <?php
                                            if ($savedQuestionSellerPostClosing->utilities
                                                == config('constant.inverse_common_yes_no.Yes')) {
                                                ?>
                                                       checked="checked" <?php } ?> value="Buyer" disabled="disabled">
                                            <label for="electricpaidbyyes">Buyer</label>
                                            <input type="radio" id="electricpaidbyno" name="electricpaidby"
                                            <?php
                                            if ($savedQuestionSellerPostClosing->utilities
                                                == config('constant.inverse_common_yes_no.No')) {
                                                ?>
                                                       checked="checked" <?php } ?> value="Seller">
                                            <label for="electricpaidbyno">Seller  </label>
                                            Arrangements for the final reading and payments for said utilities and services shall be made by both parties.</h4>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4> 11. 
                                            <input type="radio" id="payBuyer" name=""
                                            <?php
                                            if ($savedQuestionSellerPostClosing->renter_policy
                                                == config('constant.inverse_common_yes_no.Yes')) {
                                                ?>
                                                       checked="checked" <?php } ?> value="Buyer" disabled="disabled">
                                            <label for="payBuyer">Will</label>
                                            <input type="radio" id="paySeller" name="waterpaidby"
                                            <?php
                                            if ($savedQuestionSellerPostClosing->renter_policy
                                                == config('constant.inverse_common_yes_no.No')) {
                                                ?>
                                                       checked="checked" <?php } ?>value="Seller">
                                            <label for="paySeller">Will Not</label>
                                            Will Not  maintain and pay the cost of (1) a Seller's "Renters Policy" covering Seller's personal property on the Property and (2)
                                            <input type="radio" id="costBuyer" name=""  <?php
                                            if ($savedQuestionSellerPostClosing->liability_insurance
                                                == config('constant.inverse_common_yes_no.Yes')) {
                                                ?>
                                                       checked="checked" <?php } ?> value="Buyer" disabled="disabled">
                                            <label for="costBuyer">Will</label>
                                            <input type="radio" id="costSeller" name="waterpaidbyr" <?php
                                            if ($savedQuestionSellerPostClosing->liability_insurance
                                                == config('constant.inverse_common_yes_no.No')) {
                                                ?>
                                                       checked="checked" <?php } ?>  value="Seller">
                                            <label for="costSeller">Will Not</label>
                                            maintain and pay the cost of adequate liability insurance in favor of both Seller and Buyer and supply to Buyer evidence of such insurance. Buyer agrees to maintain and shall pay the cost of Homeowner's Property Insurance Policy (which may be endorsed as a non-owner occupant/Buyer).</h4>
                                    </div>
                                </div>

                                <?php ?>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>12. Seller agrees that a security deposit in the amount of  $
                                            <span class="text-readonly">
                                                <?php
                                                if ($savedQuestionSellerPostClosing->refundable_security
                                                    == config('constant.inverse_common_yes_no.Yes')) {
                                                    $deposit_security = $savedQuestionSellerPostClosing->current_mortgage
                                                        * 1.5;
                                                } else {
                                                    $deposit_security = $savedQuestionSellerPostClosing->current_mortgage;
                                                }
                                                ?>
                                                <input type="text" class="readonly" id="" name="security_deposit" value="{{$deposit_security}}" readonly="readonly">
                                            </span>
                                            will be held by the Buyer from Closing until Seller vacates the Property. The security deposit shall be held and disbursed pursuant to the laws of the state. Generally, within one month after the Term of this Agreement.</h4>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>13. Anything to the contrary herein notwithstanding, in the event of any arbitration or litigation relating to this Agreement, prior to or after the Term of this Agreement, the arbitrator or court shall award to the prevailing party all reasonable costs and expenses, including attorney fees, legal fees and expenses.</h4>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4> 14. ADDITIONAL PROVISIONS:</h4>  
                                        <textarea rows="12" type="text" class="form-control text-height" id="" name="additional_provisions"></textarea>
                                    </div>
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



