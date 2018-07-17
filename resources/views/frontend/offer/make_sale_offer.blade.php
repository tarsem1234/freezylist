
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
                    <div class="profile right-dashboard-div-text">
                        <div class=""> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <h4>Make an Offer (Sale)</h4>
                            </div>
                        </div>
                        <div class="panel">
                            {{ Form::open(['route' => 'frontend.make.offer.save', 'class' => 'form-horizontal','enctype'=>'multipart/form-data']) }}
                            <input type="hidden" value="{{$id}}" name="property_id">
                            <input type="hidden" value="Sale" name="type">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label>Tentative Offer Price:</label>                                
                                    <input type="number" class="form-control" id="tentative_offer_price" data-rule-required="true" data-msg-required="Please enter the tentative offer price" data-rule-number="true" data-msg-number="Please enter valid price" data-rule-digits="true" data-msg-digits="Please only enter numbers!" class="form-control" name="tentative_offer_price">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <label>Any Closing Cost Assistance Requested?</label>

                                    <input type="radio" class="makeofferradio" id="chkYes" name="closing_cost_requested" value="{{ config('constant.closing_cost_requested.1') }}">
                                    <label for="chkYes">Yes</label>

                                    <input type="radio" id="chkNo" class="makeofferradio" id="inlineRadio2" name="closing_cost_requested" value="{{ config('constant.closing_cost_requested.0') }}">
                                    <label for="chkNo">No</label>
                                </div><!--col-md-12-->
                            </div>

                            <div id="cost" style="display: none">
                                <div class="form-group">
                                    <label class="col-sm-12">If requesting Closing Cost Assistance, What is the amount requested?</label>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-12">Percentage of Price</label>
                                    <div class="col-sm-12">
                                        <input style="margin-bottom: 2px;"  type="number" data-rule-notboth="input[name=&quot;fixed_amount&quot;]" data-msg-notboth="Please enter Percentage of Price or Fixed $ Amount only, do not fill out both fields" id="percentage_of_price" class="form-control span8" name="percentage_of_price">
                                    </div>
                                    <label class="col-sm-12 offer-text">(Usually &lt; 1%)</label>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-12">OR</label>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-12">Fixed $ Amount</label>
                                    <div class="col-sm-12">
                                        <input style="margin-bottom: 2px;"  type="number" id="fixed_amount" data-rule-notboth="input[name=&quot;percentage_of_price&quot;]" data-msg-notboth="Please enter Percentage of Price or Fixed $ Amount only, do not fill out both fields" class="form-control ps span8" name="fixed_amount">
                                    </div>
                                    <label for="fixed_amount" class="col-sm-12 offer-text">(Usually &lt; 1% of Selling Price)</label>
                                </div>    

                            </div> 

                            <div class="form-group">
                                <label class="col-sm-12 offer-text">* Closing Cost Assistance may be requested by Buyers to offset the administrative fees at Closing (Upon Ownership Transfer). Helpful Hint! - Asking for Closing Cost Assistance is essentially reducing your offer
                                    price.</label>
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <label>Any Contingencies?</label>
                                    <input type="radio" class="makeofferradio" id="contingenciesyes" value="{{ config('constant.any_contingencies.1') }}" name="any_contingencies">
                                    <label for="contingenciesyes">Yes</label>
                                    <input type="radio" class="makeofferradio" id="contingenciesNo" value="{{ config('constant.any_contingencies.0') }}" name="any_contingencies">
                                    <label for="contingenciesNo">No</label>
                                </div><!--col-md-12-->
                            </div>     


                            <div id="contingencies" style="display:none;">
                                <div class="form-group">
                                    <label class="col-sm-12">If Yes, Please Explain:</label>
                                    <div class="col-sm-12">
                                        <textarea type="text" rows="12" id="contingencies_explain" class="form-control" name="contingencies_explain"></textarea>
                                    </div>
                                    <label class="col-sm-12 offer-text">* Contingencies are special contract requirements which need to be met in order for this transaction to be completed. Helpful Hint! –If you require bank financing and are not currently pre-qualified for a loan, you should speak with a lender before entering any contracts for real estate!</label>
                                </div>
                            </div>




                            <div class="form-group">
                                <label  class="col-sm-12"><b>Please confirm your Loan Status:</b></label>
                                <label  class="col-sm-12 offer-text">My loan status is currently:</label>
                            </div>
                            <div id="pre-not-approved">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <input type="radio" id="filesYes" class="makeofferradio" value="{{ config('constant.qualification_documents.1') }}" name="qualification_documents">
                                        <label for="filesYes">Pre-Qualified </label></br>
                                        <p class="offer-text">Income and credit is verified by a lending institution!</p>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="files" style="display: none;"  class="form-group">
                                    <label  class="col-sm-12 offer-text">Attach your Qualification Document received from your Loan Officer:</label>
                                    <div class="col-sm-12">
                                        <input class="files form-control" id="userfile-doc" type="file" name="userfile">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <input type="radio" id="Pre-Approved" class="makeofferradio" value="{{ config('constant.qualification_documents.2') }}" name="qualification_documents">
                                        <label for="Pre-Approved">Pre-Approved</label></br>
                                        <p class="offer-text">Submitted verbal information to a loan officer, but income and credit is not verified.</p>
                                    </div><!--col-md-12-->
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-12">
                                    <input type="radio" id="notApproved" class="makeofferradio" value="{{ config('constant.qualification_documents.3') }}" name="qualification_documents">
                                    <label for="notApproved">Not Approved</label>
                                </div><!--col-md-12-->
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <input type="radio" id="cashYes" class="makeofferradio" value="{{ config('constant.qualification_documents.4') }}" name="qualification_documents">
                                    <label for="cashYes">Cash Buyer</label>
                                </div><!--col-md-12-->
                            </div>
                            <div id="cash" style="display: none;" class="form-group">
                                <label class="col-sm-12">Source of Cash:</label>
                                <div class="col-sm-12">
                                    <input type="text" id="document-title-input" class="form-control" name="source_of_cash">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-12 offer-text"><b>Helpful Hint! –</b>If you require bank financing and are not currently pre-qualified for a loan, you should speak with a lender before entering any contracts for real estate!</label>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-12">Optional Message to Seller/Buyer:</label>
                                <div class="col-sm-12">
                                    <textarea type="text" rows="4" id="optional_message" class="form-control" name="optional_message"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-12 offer-text"><b>This tentative offer is <span>non-binding</span> and <span>unenforceable</span>. This form serves to engage a potential buyer and seller in preparation for entering into an agreement, and <span>does not constitute an official offer</span>.</b> You will have the option to enter into an official contract using our contract Tools upon agreement of terms!</label>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <div class="checkbox">                                       
                                        <input type="checkbox" class="styled-checkbox" data-rule-required="true" data-msg-required="You must select one option" value="1" name="agree" id="styled-checkbox1">
                                        <label for="styled-checkbox1">I Understand &amp; Agree </label>

                                    </div>
                                </div><!--col-md-12-->
                            </div>

                            <div class="form-group">
                                <div class="col-sm-offset-0 col-sm-12">
                                    <!--   <button type="submit" class="btn btn-default">Submit</button>-->
                                    <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                    <button type="button" style="margin-top:20px;" id="inputbutton" onclick="history.go(-1)" class="btn btn-default">Cancel</button>
                                </div>
                            </div>

                            {{ Form::close() }}
                            <!--</form>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('after-scripts')

<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<script>
                                        $(document).ready(function () {
                                            $("input[name='closing_cost_requested']").click(function () {
                                                if ($("#chkYes").is(":checked")) {
                                                    $("#cost").show();
                                                } else {
                                                    $("#cost").hide();
                                                }
                                            });


                                            $("input[name='qualification_documents']").click(function () {
                                                if ($("#cashYes").is(":checked")) {
                                                    $("#cash").show();
                                                } else {
                                                    $("#cash").hide();
                                                }
                                            });
                                            $("input[name='any_contingencies']").click(function () {
                                                if ($("#contingenciesyes").is(":checked")) {
                                                    $("#contingencies").show();
                                                } else {
                                                    $("#contingencies").hide();
                                                }
                                            });
                                        });

                                        $("#filesYes").click(function () {
                                                $("#document-title-input").val("");
                                                $("#files").show();
                                        });
                                        $("#Pre-Approved").click(function () {
                                                $("#document-title-input").val("");
                                                $("#files").show();
                                        });
                                        $("#notApproved").click(function () {
                                                $("#document-title-input").val("");
                                                $("#userfile-doc").val("");
                                                $("#files").hide();
                                        });
                                        $("#cashYes").click(function () {
                                                $("#userfile-doc").val("");
                                                $("#files").hide();
                                        });

</script>

@endsection