@extends ('frontend.layouts.app')
@section ('title', ('Post Closing Occupancy Agreement'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common bottom-margin">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar') 
            </div>
            <div class="col-sm-9"> 
                <div class="nested-div register-page"> 
                    <div class="heading-text">
                        <h2>Post Closing Occupancy Agreement</h2>
                    </div>
                    <div class="para-text row first-chlid">                         
                            <div class="form-group">
                                <div class="col-md-12">
                                    <p class="first-chlid"><b>Please Note: This form should be used only for short-term residential occupancy for a term less than 30 days. A residential lease shall be used for a term longer than 30 days.</b></p>
                                </div><!--col-md-12-->
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>1.  This Post-Closing Occupancy Agreement (Agreement) is entered into between</h4>
                                    <p>Seller(s):  </p>
                                    @if(isset($sellerQuestionnaire->saleOffer->seller->user_profile))
                                    <input type="text" class="form-control" value="{{$sellerQuestionnaire->saleOffer->seller->user_profile->full_name}}" readonly="readonly">
                                    @elseif(isset($sellerQuestionnaire->saleOffer->seller->business_profile))
                                    <input type="text" class="form-control" value="{{$sellerQuestionnaire->saleOffer->seller->user_profile->company_name}}" readonly="readonly">
                                    @else
                                    <input type="text" class="form-control" value="" readonly="readonly">
                                    @endif
                                    <p>Buyer(s):  </p>
                                    @if(isset($sellerQuestionnaire->saleOffer->buyer->user_profile))
                                    <input type="text" class="form-control" value="{{$sellerQuestionnaire->saleOffer->buyer->user_profile->full_name}}" readonly="readonly">
                                    @elseif(isset($sellerQuestionnaire->saleOffer->buyer->business_profile))
                                    <input type="text" class="form-control" value="{{$sellerQuestionnaire->saleOffer->buyer->user_profile->company_name}}" readonly="readonly">
                                    @else
                                    <input type="text" class="form-control" value="" readonly="readonly">
                                    @endif

                                    <p>Related to the occupancy of the following property located at:</p>
                                    <div class="form-group">
                                        @if(isset($sellerQuestionnaire->saleOffer->property))
                                        <input id="formatted_address" class="form-control" placeholder="Address" name="address" value="{{$sellerQuestionnaire->saleOffer->property->street_address}}" readonly="readonly">
                                        @else
                                        <input id="formatted_address" class="form-control" placeholder="Address" name="address" readonly="readonly">
                                        @endif
                                    </div>
                                    <?php if (isset($sellerQuestionnaire->saleOffer->property->city_id)) {
                                        $city = city($sellerQuestionnaire->saleOffer->property->city_id);
                                    } ?>
                                    <div class="form-group">                                           
                                        <input id="city" class="form-control" placeholder="City" name="city" type="text" value="{{isset($city)?$city->city:""}}" readonly="readonly">
                                    </div>

                                    <div class="form-group">                                         
                                        <input id="state" class="form-control" placeholder="State" name="state" type="text" readonly="readonly" value="{{ isset($sellerQuestionnaire->saleOffer->property->city_id) ? findState($sellerQuestionnaire->saleOffer->property->state_id):"" }}">
                                    </div>
                                    <div class="form-group">               
                                        <input id="postal_code" class="form-control" min="0" placeholder="Zip Code" name="zip_code" type="number" readonly="readonly" value="{{ isset($sellerQuestionnaire->saleOffer->property->zip_code_id) ? findZipCode($sellerQuestionnaire->saleOffer->property->zip_code_id):"" }}">
                                    </div>

                                </div><!--col-md-12-->
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>2. Contract </h4>
                                    <p> Buyer and Seller entered into that certain Contract to Buy and Sell Real Estate dated <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="contract" value="" readonly="readonly"></span>
                                    and any amendments (Contract). All terms of the Contract are incorporated herein by reference. In the event of any conflict between this Agreement and the Contract, this Agreement shall control, subject to subsequent amendments to the Contract or this Agreement.</p>
                                </div><!--col-md-12-->
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>3. Closing Date </h4>
                                    <p>Seller shall retain possession of the Property from date of Closing to <span class="text-readonly"><input type="text" class="readonly" id="text-form-input" name="contract" value="{{round($days)??""}}" readonly="readonly"></span> days subsequent to Closing as set forth in the Contract (Term).</p>
                                </div><!--col-md-12-->
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>4. Any improvement requiring maintenance or repair</h4>
                                    <p>  During the Term of this Agreement, Seller shall, at Seller's sole expense, keep the improvements and any personal property on the Property and owned by Buyer in the same condition and repair, normal wear and tear excepted, as of Closing, except as set forth in § 5. Unless such services are provided by a third party (e.g., homeowner's association), Seller also shall maintain the landscaping and mow the lawn as previously maintained. Seller shall provide timely notice to Buyer of any improvement requiring maintenance or repair.</p>
                                </div><!--col-md-12-->
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>5.Responsible for any misuse</h4>
                                    <p> Buyer shall, at Buyer's sole expense, maintain and repair the heating and cooling systems including ventilation and ducts,plumbing, electrical wiring, roof and structural components of the Property and all appliances in the Property owned by Buyer, and the lawn sprinkler system, if any. Seller shall be responsible for any misuse, waste, neglect or damage to the Property or personal property on the Property caused by Seller or Seller's family or visitors.</p>
                                </div><!--col-md-12-->
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>6. Reasonable prior notice</h4>
                                    <p> Upon reasonable prior notice to Seller, Buyer shall have access to the Property at all reasonable times and Buyer, or Buyer's designee, may enter the Property without interference or disturbing Seller's possession of the Property. Buyer shall have the right, but not the obligation, to restore the Property and any items of personal property owned by Buyer to the same condition of repair and cleanliness as existed at the date of this Agreement, or Closing, whichever shall be later, and, in such event, Seller shall pay Buyer, in addition to the rent, the costs of such repair or replacement.</p>
                                </div><!--col-md-12-->
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>7. Term of the occupancy</h4>
                                    <p>Rent shall be at the rate of $
                                    <span class="text-readonly">
                                        <input type="text" class="readonly" id="text-form-input" name="perday" value="<?php if (isset($currentMortgage)) {
                                        echo $currentMortgage;
                                    } ?>" readonly="readonly">
                                    </span>
                                    per day for the Term of the occupancy, payable in advance at Closing and delivery of deed. Should Seller vacate earlier, the unearned rent:

                                    <input type="radio" id="will" value="Yes"
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->unearned_rents == config('constant.inverse_common_yes_no.Yes')) {
    ?>
                                               checked="checked" <?php } ?> name="" disabled="disabled">
                                    <label for="will">Yes</label>

                                    <input type="radio" id="will-not" value=""
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->unearned_rents == config('constant.inverse_common_yes_no.No')) {
    ?>
                                               checked="checked" <?php } ?> name="">
                                    <label for="will-not">No</label>
                                    Will Not  be refunded to Seller.</p>
                                </div>
                            </div> 

                            <div class="form-group">
                                <div class="col-md-12">
                                    <?php
                                    if (isset($additional_charge) && isset($currentMortgage)) {
                                        if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->additional_charge == config('constant.inverse_common_yes_no.Yes')) {
                                            $additional_charge = $currentMortgage * 125 / 100;
                                        } else {
                                            $additional_charge = $currentMortgage;
                                        }
                                    }
                                    ?>
                                    <h4>8. Should Seller not timely surrender possession</h4>
                                    <p>8. Should Seller not timely surrender possession of the Property to Buyer, Seller shall be subject to eviction and shall be additionally liable to Buyer for payment of $  
                                    <span class="text-readonly">
                                        <input type="text" class="readonly" id="text-form-input" name="perday" value="{{isset($additional_charge)?round($additional_charge):""}}" readonly="readonly">
                                    </span>
                                    per day from and after the Term, until possession is delivered to Buyer.</p>
                                </div><!--col-md-12-->
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>9. Water and sewer</h4>
                                    <p>9. Water and sewer charges incurred during Seller's occupancy shall be paid by:</p>
                                    <input type="radio" id="incurred yes" name=""
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->utilities == config('constant.inverse_common_yes_no.Yes')) {
    ?>
                                               checked="checked" <?php } ?> value="incurred Buyer" disabled="disabled">
                                    <label for="incurred yes">Buyer</label>
                                    <input type="radio" id="incurred no" name=""
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->utilities == config('constant.inverse_common_yes_no.No')) {
    ?>
                                               checked="checked" <?php } ?> value="incurred Seller">
                                    <label for="incurred no">Seller  </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>10.  Electric and gas</h4>
                                    <p> Electric and gas service incurred during Seller's occupancy shall be paid by:<br>
                                    <input type="radio" id="electricpaidbyyes" name="electricpaidby"
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->utilities == config('constant.inverse_common_yes_no.Yes')) {
    ?>
                                               checked="checked" <?php } ?> value="Buyer" disabled="disabled">
                                    <label for="electricpaidbyyes">Buyer</label>
                                    <input type="radio" id="electricpaidbyno" name="electricpaidby"
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->utilities == config('constant.inverse_common_yes_no.No')) {
    ?>
                                               checked="checked" <?php } ?> value="Seller">
                                    <label for="electricpaidbyno">Seller  </label>
                                    Arrangements for the final reading and payments for said utilities and services shall be made by both parties.</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>11. Seller's "Renters Policy"</h4>
                                    <p>
                                        <input type="radio" id="payBuyer" name=""
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->renter_policy == config('constant.inverse_common_yes_no.Yes')) {
    ?>
                                                   checked="checked" <?php } ?> value="Buyer" disabled="disabled">
                                    <label for="payBuyer">Will</label>
                                    <input type="radio" id="paySeller" name="waterpaidby"
<?php
if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->renter_policy == config('constant.inverse_common_yes_no.No')) {
    ?>
                                               checked="checked" <?php } ?>value="Seller">
                                    <label for="paySeller">Will Not</label>
                                    Will Not  maintain and pay the cost of (1) a Seller's "Renters Policy" covering Seller's personal property on the Property and (2)
                                    <input type="radio" id="costBuyer" name=""  <?php
                                    if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->liability_insurance == config('constant.inverse_common_yes_no.Yes')) {
    ?>
                                               checked="checked" <?php } ?> value="Buyer" disabled="disabled">
                                    <label for="costBuyer">Will</label>
                                    <input type="radio" id="costSeller" name="waterpaidbyr" <?php
                                    if (isset($savedQuestionSellerPostClosing) && $savedQuestionSellerPostClosing->liability_insurance == config('constant.inverse_common_yes_no.No')) {
                                        ?>
                                               checked="checked" <?php } ?>  value="Seller">
                                    <label for="costSeller">Will Not</label>
                                    maintain and pay the cost of adequate liability insurance in favor of both Seller and Buyer and supply to Buyer evidence of such insurance. Buyer agrees to maintain and shall pay the cost of Homeowner's Property Insurance Policy (which may be endorsed as a non-owner occupant/Buyer).</p>
                                </div>
                            </div>

<?php ?>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>12. security deposit amount</h4>
                                    <p>12. Seller agrees that a security deposit in the amount of  $
                                    <span class="text-readonly">
                                        <?php
                                        if (isset($savedQuestionSellerPostClosing)) {
                                            if ($savedQuestionSellerPostClosing->refundable_security == config('constant.inverse_common_yes_no.Yes')) {
                                                $deposit_security = $savedQuestionSellerPostClosing->current_mortgage * 1.5;
                                            } else {
                                                $deposit_security = $savedQuestionSellerPostClosing->current_mortgage;
                                            }
                                        }
                                        ?>
                                        <input type="text" class="readonly" id="" name="security_deposit" value="{{isset($deposit_security)??""}}" readonly="readonly">
                                    </span>
                                    will be held by the Buyer from Closing until Seller vacates the Property. The security deposit shall be held and disbursed pursuant to the laws of the state. Generally, within one month after the Term of this Agreement.</p>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4>13. Arbitration or litigation </h4>
                                    <p>Anything to the contrary here in not with standing, in the event of any arbitration or litigation relating to this Agreement, prior to or after the Term of this Agreement, the arbitrator or court shall award to the prevailing party all reasonable costs and expenses, including attorney fees, legal fees and expenses.</p>
                                </div>
                            </div>
                            {{ Form::open(['route' => 'frontend.saveQuestionSellerPostClosing','role' => 'form', 'method' => 'post']) }}
                            <div class="form-group">
                                <div class="col-md-12">
                                    <h4> 14. ADDITIONAL PROVISIONS:</h4>  
                                    <textarea rows="12" type="text" class="form-control text-height" id="" name="additional_provisions"></textarea>
                                </div>
                            </div>

                            <div class="form-group btns-green-blue">
                                <div class="col-sm-12">
                                    <div class="btns-green-blue">
                                        <button type="submit" class="btn btn-blue">Next</button>
                                    </div>
                                </div>
                            </div>
                            {{Form::close()}}

                    </div>
                </div>
            </div>
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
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