@extends ('frontend.layouts.app')

@section ('title', ('Sales'))

@section('content')
<div class="container-fluid">
    <div class="col-md-9 col-sm-9">
        <h4>Make an Offer</h4>
        <!--<form class="form-horizontal" role="form" id="make-an-offer-form" method="post" enctype="multipart/form-data" action="{{-- route('frontend.make.offer.save') --}}" novalidate="novalidate">-->
        {{ Form::open(['route' => 'frontend.make.offer.save', 'class' => 'form-horizontal','enctype'=>'multipart/form-data']) }}
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-4  ">Tentative Offer Price:</label>
            <div class="col-sm-4">
                <input type="text" id="tentative_offer_price" data-rule-required="true" data-msg-required="Please enter the tentative offer price" data-rule-number="true" data-msg-number="Please enter valid price" data-rule-digits="true" data-msg-digits="Please only enter numbers!" class="form-control" name="tentative_offer_price">
            </div>
        </div>
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-4  ">Any Closing Cost Assistance Requested?</label>
            <div class="col-sm-8">
                <label class="radio-inline">
                    <input type="radio" class="makeofferradio" id="inlineRadio1" name="closing_cost_requested" value="{{ config('constant.closing_cost_requested.1') }}">
                    Yes </label>
                <label class="radio-inline">
                    <input type="radio" class="makeofferradio" id="inlineRadio2" name="closing_cost_requested" value="{{ config('constant.closing_cost_requested.0') }}">
                    No </label>
            </div>
        </div>

        <div class="sksk akak" style="display:block;">
            <div class="form-group">
                <label for="inputEmail3" class="col-sm-12  ">If requesting Closing Cost Assistance, What is the amount requested?</label>
            </div>
            <div class="form-group">
                <label for="inputEmail3" class="col-sm-4  ">Percentage of Price</label>
                <div class="col-sm-4">
                    <input type="text" data-rule-notboth="input[name=&quot;fixed_amount&quot;]" data-msg-notboth="Please enter Percentage of Price or Fixed $ Amount only, do not fill out both fields" id="percentage_of_price" class="form-control span8" name="percentage_of_price">
                    % </div>
                <label for="inputEmail3" class="col-sm-4  ">(Usually &lt; 1%)</label>
            </div>
        </div>

        <div class="sksk akak" style="display:block;">
            <div class="form-group">
                <label for="inputEmail3" class="col-sm-12  ">OR</label>
            </div>
            <div class="form-group">
                <label for="inputEmail3" class="col-sm-4  ">Fixed $ Amount</label>
                <div class="col-sm-4">
                    <input type="text" id="fixed_amount" data-rule-notboth="input[name=&quot;percentage_of_price&quot;]" data-msg-notboth="Please enter Percentage of Price or Fixed $ Amount only, do not fill out both fields" class="form-control ps span8" name="fixed_amount">
                </div>
                <label for="inputEmail3" class="col-sm-4  ">(Usually &lt; 1% of Selling Price)</label>
            </div>
        </div>

        <div class="form-group">
            <label for="inputEmail3" class="col-sm-12  ">* Closing Cost Assistance may be requested by Buyers to offset the administrative fees at Closing (Upon Ownership Transfer). Helpful Hint! - Asking for Closing Cost Assistance is essentially reducing your offer
                price.</label>
        </div>
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-4  ">Any Contingencies?</label>
            <div class="col-sm-8">
                <label class="radio-inline">
                    <input type="radio" class="makeofferradio" id="inlineRadio1" value="{{ config('constant.any_contingencies.1') }}" name="any_contingencies">
                    Yes </label>
                <label class="radio-inline">
                    <input type="radio" class="makeofferradio" id="inlineRadio2" value="{{ config('constant.any_contingencies.0') }}" name="any_contingencies">
                    No </label>
            </div>
        </div>
        <div class="pkpk vkvk" style="display:block;">
            <div class="form-group">
                <label for="inputEmail3" class="col-sm-12  ">If Yes, Please Explain:</label>
                <div class="col-sm-12">
                    <textarea type="text" rows="4" id="document-title-input" class="form-control" name="contingencies_explain"></textarea>
                </div>
                <label for="inputEmail3" class="col-sm-12  ">* Contingencies are special contract requirements which need to be met in order for this transaction to be completed. Helpful Hint! –If you require bank financing and are not currently pre-qualified for a loan, you should speak with a lender before entering any contracts for real estate!</label>
            </div>
        </div>
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-12  "><b>Please confirm your Loan Status:</b></label>
            <label for="inputEmail3" class="col-sm-12  ">My loan status is currently:</label>
            <label for="inputEmail3" class="col-sm-8  ">Attach your Qualification Document received from your Loan Officer:</label>
            <div class="col-sm-4">
                <input type="file" id="exampleInputFile" style="padding-top: 6px; border:none;" name="userfile">
            </div>
        </div>
        <div class="checkbox">
            <label>
                <input type="radio" class="makeofferradio" value="{{ config('constant.qualification_documents.1') }}" name="qualification_documents">
                Pre-Qualified </label>
            <br>
            Income and credit is verified by a lending institution! </div>
        <div class="checkbox">
            <label>
                <input type="radio" class="makeofferradio" value="{{ config('constant.qualification_documents.2') }}" name="qualification_documents">
                Pre-Approved </label>
            <br>
            Submitted verbal information to a loan officer, but income and credit is not verified. </div>
        <div class="checkbox">
            <label>
                <input type="radio" class="makeofferradio" value="{{ config('constant.qualification_documents.3') }}" name="qualification_documents">
                Not Approved </label>
        </div>
        <div class="checkbox">
            <label>
                <input type="radio" class="makeofferradio" value="{{ config('constant.qualification_documents.4') }}" name="qualification_documents">
                Cash Buyer </label>
        </div>
        <br>
        <div class="form-group" style="margin-bottom: 0px;">
            <label for="inputEmail3" class="col-sm-4  ">Source of Cash:</label>
            <div class="col-sm-4">
                <input type="text" id="document-title-input" class="form-control" name="source_of_cash">
            </div>
        </div>
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-12  "><b>Helpful Hint! –</b>If you require bank financing and are not currently pre-qualified for a loan, you should speak with a lender before entering any contracts for real estate!</label>
        </div>
        <div class="form-group" style="margin-bottom: 0px;">
            <label for="inputEmail3" class="col-sm-12  ">Optional Message to Seller/Buyer:</label>
            <div class="col-sm-12">
                <textarea type="text" rows="4" id="document-title-input" class="form-control" name="optional_message"></textarea>
            </div>
        </div>
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-12  "><b>This tentative offer is <span style="text-decoration: underline;">non-binding</span> and <span style="text-decoration: underline;">unenforceable</span>. This form serves to engage a potential buyer and seller in preparation for entering into an agreement, and <span style="text-decoration: underline;">does not constitute an official offer</span>.</b> You will have the option to enter into an official contract using our contract Tools upon agreement of terms!</label>
        </div>
        <div class="checkbox">

            <div id="afererror">
                <label>
                    <input type="checkbox" class="makeofferradio" data-rule-required="true" data-msg-required="You must select one option" value="1" name="agree" id="agree">
                    I Understand &amp; Agree </label>
            </div>
        </div>
        <br>
        <div class="form-group">
            <div class="col-sm-offset-0 col-sm-12">
                <!--   <button type="submit" class="btn btn-default">Submit</button>-->
                <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                <button type="button" style="margin-top:20px;" onclick="history.go(-1)" class="btn btn-default">Cancel</button>
            </div>
        </div>
        {{ Form::close() }}
        <!--</form>-->
    </div>
</div>

@endsection

@section('after-scripts')

<script>
    $(function () {


    });


</script>
@endsection