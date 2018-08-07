@extends ('frontend.layouts.app')
@section ('title', ('Thankyou Lease Agreement Tenant'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common register-page">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-sm-9">
                <div class="nested-div"> 
                    <div class="heading-text">
                        <h2>Step 3 of 3: Lease Agreement</h2>
                    </div>
                    <div class="para-text">
                        <div class="form-group">
                            <h4 class="first-chlid">Tenant Signers:</h4>
                            <h5 id="attorney-div">Will there be any other Tenants on this lease agreement (Accepted/Required with the Tentative Offer?) [Optional] </h5>
                            <input type="radio" name="joint_cowners" id="joint_cownersyes" data-rule-required="true" data-msg-required="Please select the option" value="Yes" aria-required="true" class="valid">
                            <label for="joint_cownersyes">Yes</label>
                            <input type="radio" name="joint_cowners" id="joint_cownersno" data-rule-required="true" data-msg-required="Please select the option" value="No" checked="" aria-required="true" class="valid">
                            <label for="joint_cownersno">No</label>
                        </div>
                        <div id="joint_cowners" style="display: none">
                            <h5>If Yes, please add your associated tenant(s) as signer(s) to the contract. </h5>
                            <ul>
                                <li> Please click "Add Signer(s)" below. </li>
                                <li> Enter the co-signer's Name. </li>
                                <li> Enter the co-signer's Email (Please verify the email is correct!)   </li>
                                <li>Co-Signer check their email for an activation link! </li>
                            </ul>

                            <div class="select-box-div">
                                <h4>Hold ctrl key to select multiple options:</h4>
                                <div class="select-box-div show-yes-radio-btn">
                                    <select name="select-email[]" id="select-email" multiple="multiple" required>
                                        <option id="250" value="250">wefrf, divya@gmail.com</option>
                                        <option id="249" value="249">ban111, baneet111@yopmail.com</option>
                                        <option id="244" value="244">sukh, sukhjit.luminoguruz@gmail.com</option>
                                    </select>

                                </div>
                                <div class="btns-green-blue pull-left">
                                    <button type="button" id="question-signer-submit" class="btn btn-blue button btn-nxt-submit">Submit</button>
                                </div>
                                <div class="form-group btns-green-blue btns-text-align-right">
                                    <a class="btn btn-green btn-add-signer button">Add Signer(s)</a>
                                </div>

                                <div class="add-signers"  style="display:none;">
                                    <div class="add-signers-form">
                                        <div class="panel panel-default panel-body">
                                            <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>

                                            <div id="usersignup-form">
                                                <div class="form-group">
                                                    <div class="col-sm-12">
                                                        <label for="inputEmail3" class="control-label">Name</label>
                                                        <input type="text" class="form-control" data-rule-required="true" placeholder="Please enter the name" data-rule-minlength="2" id="name" name="name" aria-required="true" required="required">
                                                    </div>
                                                </div>
                                                <div class="form-group">                           
                                                    <div class="col-sm-12">
                                                        <label for="inputEmail3" class="control-label">Email</label>
                                                        <input type="text" class="form-control" placeholder="Please enter email" id="email" name="email" aria-required="true" required="required">
                                                        <div id="emailInfo" align="left"></div>
                                                    </div>
                                                </div>
                                                <div class="signer-buttons btns-green-blue"> 
                                                    <input type="button" class="btn btn-blue button" id="newSigner" value="Submit">
                                                    <input type="reset" class="btn btn-green button btn-reset" id="" value="Reset">
                                                    <a class="btn btn-blue btn-cancel button">Cancel</a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="btns-green-blue first-chlid">
                            <a href="{{route('frontend.summaryKeyTermsForTenant')}}" class="btn btn-blue">next</a>
                        </div><!--</btns-green-blue>-->
                    </div>
                </div>
            </div><!--</col>-->
        </div><!--</row>-->
    </div><!--</contract-tools-seller-common>-->
    @endsection
    @section('after-scripts')
<script>
    $("input[name='joint_cowners']").click(function () {
        if ($("#joint_cownersyes").is(":checked")) {
            $("#joint_cowners").show();
        } else {
            $("#joint_cowners").hide();
        }
    });
        $(".btn-add-signer").click(function () {
        $(".add-signers").toggle();
    });
    </script> 
@endsection