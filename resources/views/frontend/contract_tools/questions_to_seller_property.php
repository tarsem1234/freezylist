@extends ('frontend.layouts.app')
@section ('title', ('questions to seller property'))

@section('after-styles')
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
@endsection 
@section('content')

<div class="dashboard-page register-page make-an-offer">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row panel"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text">
                                    <h2><i class="fa fa-chevron-right" aria-hidden="true"></i>Step 3(a) of 6: Post-Closing Occupancy Questionnaire</h2>
                                </div>                                  
                            </div>
                            <form class="row col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="form-group">
                                    <label class="col-sm-12">What is your current Mortgage Payment per month on this property?</label>
                                    <div class="col-sm-12">
                                        <input type="number" class="form-control" id="text-form-input"  data-rule-required="true" data-rule-digits="true" data-msg-required="Please enter the current mortgage" name="current_mortgage" value="" aria-required="true">
                                        <p>(Our calculation will take your current Mortgage Payment and divide by 30 days to reach a $ Rent per Day. [Please refer to the amount populated in Item "7" in the post-closing occupancy agreement])</p>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label> Do you agree to be charged an additional 25% per day for each day you hold the property above the specified time period?</label>
                                        <input type="radio" id="additional_charge" value="Yes" name="additional_charge" data-rule-required="true" data-msg-required="Please select the option" aria-required="true">
                                        <label for="additional_charge">Yes</label>
                                        <input type="radio" id="additional_charge_no" value="No" name="additional_charge" data-rule-required="true" data-msg-required="Please select the option" aria-required="true">
                                        <label for="additional_charge_no">No</label>
                                        <p>(Our calculation will apply an additional 0% or 25% to the daily rate, dependent upon your answer. [Please refer to the amount populated in Item "8" in the post-closing occupancy agreement])</p>
                                    </div><!--col-md-12-->
                                </div>                               
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>Do you agree to place a refundable security deposit of 1.5 x the monthly rent amount?</label>
                                        <input type="radio" name="refundable_security" id="refundable_security" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true">
                                        <label for="refundable_security">Yes</label>
                                        <input type="radio" name="refundable_security" id="refundable_security_no" data-rule-required="true" data-msg-required="Please select the option" value="No" aria-required="true">
                                        <label for="refundable_security_no">No</label>
                                        <p>(Our calculation will apply an additional 0% or 25% to the daily rate, dependent upon your answer. [Please refer to the amount populated in Item "8" in the post-closing occupancy agreement])(The Buyer will require a refundable security deposit to cover damages to the property during your (The Seller) post occupancy period. Our calculation will multiply your current mortgage payment by 100% or 150%, dependent upon your answer. [Please refer to the amount populated in Item "12" in the post-closing occupancy agreement])</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>If you vacate the property prior to the date specified in the contract, may the Buyer retain the unearned rents?</label>
                                        <input type="radio" name="unearned_rents" id="unearned_rents" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true">
                                        <label for="unearned_rents">Yes</label>
                                       <input type="radio" name="unearned_rents" id="unearned_rents_no" data-rule-required="true" data-msg-required="Please select the option" value="No" aria-required="true">
                                        <label for="unearned_rents_norefundable_security_no">No</label>
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>Do you consent to pay the utilities during your period of post-occupancy (Water/Sewer/Electric/Gas)?</label>
                                        <input type="radio" name="utilities" id="utilities" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true">
                                        <label for="utilities">Yes</label>
                                       <input type="radio" name="utilities" id="utilities_no" data-rule-required="true" data-msg-required="Please select the option" value="No" aria-required="true">
                                        <label for="utilities_no">No</label>
                                    </div><!--col-md-12-->
                                </div>
                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>Will you (The Seller) purchase a renter's policy to cover your personal property?</label>
                                        <input type="radio" name="renter_policy" id="renter_policy" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true">
                                        <label for="renter_policy">Yes</label>
                                       <input type="radio" name="renter_policy" id="renter_policy_no" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true">
                                       <label for="renter_policy_no">No</label>
                                       <p>(Your personal property will not be protected under the Buyer's Home-Owners Insurance policy- Not required)</p>
                                    </div><!--col-md-12-->
                                </div>

                                
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label> Will you (The Seller) purchase a liability insurance policy to cover damage to the property during your period of post-occupancy? </label>
                                        <input type="radio" name="liability_insurance" id="liability_insurance" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true">
                                        <label for="renter_policy">Yes</label>
                                       <input type="radio" name="liability_insurance" id="liability_insurance" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true">
                                       <label for="renter_policy_no">No</label>
                                       <p>(This protects both yourself and the seller against damage to the property, which you (The Seller) will be personally liable for- Not required)</p>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                    </div>
                                </div>


                            </form>
                        </div>
                    </div><!--right-dashboard-div-text-->
                </div><!--right-dashboard-div-->
            </div><!-- col-->
        </div><!-- content-->
    </div><!-- container-->
</div><!-- dashboard-page-->
@endsection                  