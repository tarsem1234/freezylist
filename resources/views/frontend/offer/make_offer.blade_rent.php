
@extends ('frontend.layouts.app')

@section ('title', ('Recieved Offers'))
@section('after-styles')
{{ Html::style(mix('css/make-an-offer.css')) }}
@endsection 
@section('content')

<div class="dashboard-page register-page make-an-offer">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')           
            <div class="row col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text panel">
                        <div class="row"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <h4>Make an Offer (Rent)</h4>
                            </div>
                        </div>
                        
                        <form>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-12 control-label">Tentative Rent/Month Price Offer: ($)</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" data-rule-required="true" data-msg-required="Please enter the rent offer price" data-rule-number="true" data-msg-number="Please enter valid price" data-rule-digits="true" data-msg-digits="Please only enter numbers!" id="rent_price" name="rent_price" aria-required="true">
                                </div>
                            </div>
                            <p><span>Please Enter Your Contact Information Below:</span></p>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-12 control-label">Name(s):</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control valid" id="name" name="name" aria-invalid="false">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">Email Address(es):</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="email" name="email">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">Phone(s):</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="phone" name="phone">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">Lease Term:</label>
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="checkbox-inline">
                                                <input type="radio" name="lease_term" id="lease_term" value="Month To Month">
                                                Month-To-Month</label>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="checkbox-inline">
                                                <input type="radio" name="lease_term" id="lease_term" value="Less than 6 Months">
                                                &lt; 6 Months </label>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="checkbox-inline">
                                                <input type="radio" name="lease_term" id="lease_term" value="6 to 12 Months">
                                                6 - 12 Months </label>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="checkbox-inline">
                                                <input type="radio" name="lease_term" id="lease_term" value="More than 1 Year">
                                                &gt; 1 Year </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">Desired Date of Occupancy?</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="datetimepicker" name="date_of_occupancy">
                                    (Please note, actual occupancy dates may differ slightly from your requested date) </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">How many months will you lease the property?</label>
                                <div class="col-sm-6">
                                    <select class="form-control" id="month_count" data-rule-required="true" data-msg-required="Please select value" name="month_count" aria-required="true">
                                        <option value="">Select Month's</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                        <option value="11">11</option>
                                        <option value="12">12</option>
                                    </select></div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">Do you have pets?</label>
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="radio-inline">
                                                <input type="radio" name="pets_welcome" id="pets_welcome" value="Yes">
                                                Yes</label>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="radio-inline">
                                                <input type="radio" name="pets_welcome" id="pets_welcome" value="No">
                                                No</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">If Yes, What Type(s)?</label>
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="pets_type[]" id="pets_type" value="Dogs">
                                                Dog(s)</label>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="pets_type[]" id="pets_type" value="Cats">
                                                Cat(s)</label>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="pets_type[]" id="pets_type" value="Other">
                                                Other</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="inputPassword3" class="col-sm-4 control-label">If Other, Please Explain</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" id="pet_other_explanation" name="pet_other_explanation">
                                </div>
                            </div>



                            <br><p><b>Curious about the Rental Process? Follow the link below to learn more!</b><br>
                                <a href="Rental_Process.php" target="_blank" style="color:#2261a0; font-size:17px;">Rental Process</a><br>

                            </p><div id="afererror">
                                <label>

                                    <b> Important Notice</b>: This tentative offer is <span style="text-decoration: underline;">non-binding</span> and <span style="text-decoration: underline;">unenforceable</span>. This form serves to engage a potential tenant and landlord in preparation for entering into an agreement, and <span style="text-decoration: underline;">does not constitute an official offer</span>. You will have the option to enter into an official contract using our contract Tools upon agreement of terms! <br><br>

                                    <input type="checkbox" class="makeofferradio" data-rule-required="true" data-msg-required="You must select the option" value="Y" name="agree" id="agree" aria-required="true"> I Understand and Agree</label>
                            </div>
                            <p></p>
                            <div class="form-group">
                                <div class="col-sm-offset-0 col-sm-12">
                                    <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                    <button type="button" onclick="history.go(-1)" class="btn btn-default">Cancel</button>
                                </div>
                            </div>
                        </form>
                    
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


    });
</script>
@endsection