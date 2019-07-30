@extends ('frontend.layouts.app')
@section ('title', ('Questions To Landlord'))
@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }} 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.min.css" />
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common register-page dis-que">
    <div class="row">
        <div class="">
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-md-9 col-sm-8">
                <div class="nested-div">
                    @if(isset($landlordQuestionnaire) && $landlordQuestionnaire)
                    {{ Form::open(['url' => route('frontend.saveQuestionsToLandlord',$landlordQuestionnaire->id),'id'=>'question-signer-landlord-action','class'=>'', 'role' => 'form', 'method' => 'post']) }}
                    @else
                    {{ Form::open(['route'=>'frontend.saveQuestionsToLandlord','id'=>'question-signer-landlord-action','class'=>'', 'role' => 'form', 'method' => 'post']) }}
                    @endif
                    <div id="question-seller-step1">
                        <div class="form-group para-text">
                            <div class="heading-text">
                                <h2>Step 1 of 5: Questions to Landlord</h2>
                            </div>
                            <div>
                                <h5 class="first-child">1. What security deposit do you require? </h5>
                                <input type="number" id="security_deposit" name="security_deposit" class="form-control" value="{{$landlordQuestionnaire->security_deposit??""}}" placeholder="Enter the security deposit" required>
                                @if ($errors->has('security_deposit'))
                                <div class="alert alert-danger">{{ $errors->first('security_deposit') }}</div>
                                @endif
                                <p>(Typically less than two month's rent). </p>
                                <h5>Please Note: Some US States have set limits on the amounts of security deposit collected by landlords</h5>
                                <!--<p><a>Please refer to the Information page for more details.</a></p>-->
                            </div>
                            <div>
                                <h5>2. Are Pets Welcome?</h5>
                                <input type="radio" name="pets_welcome" <?php
                                if (isset($landlordQuestionnaire) && $landlordQuestionnaire->pets_welcome == config('constant.inverse_pets_welcome.Yes')) {
                                    ?>
                                           checked="checked"
                                       <?php } ?> id="pets_welcome_yes" value="{{config('constant.inverse_common_yes_no.Yes')}}" required>
                                <label for="pets_welcome_yes">Yes</label>

                                <input type="radio" name="pets_welcome" <?php
                                if (isset($landlordQuestionnaire) && $landlordQuestionnaire->pets_welcome == config('constant.inverse_pets_welcome.No')) {
                                    ?>
                                           checked="checked"
                                       <?php } ?> id="pets_welcome_no" value="{{config('constant.inverse_common_yes_no.No')}}" required>
                                <label for="pets_welcome_no">No</label>
                                <div class="error-validations form-group">
                                    <label class="error" id="pets_welcome-error" for="pets_welcome"></label>
                                </div>
                                @if ($errors->has('pets_welcome'))
                                <div class="alert alert-danger">{{ $errors->first('pets_welcome') }}</div>
                                @endif
                            </div>

                            <div id="pets_welcome" style="display: none">
                                <div>
                                    <p>If Yes, what non-refundable pet deposit do you require (if any):</p>
                                    <input type="number" class="form-control non-refund-pet-deposit" value="{{$landlordQuestionnaire->non_refundable_pet_deposit??""}}" name="non_refundable_pet_deposit">
                                    @if ($errors->has('non_refundable_pet_deposit'))
                                    <div class="alert alert-danger">{{ $errors->first('non_refundable_pet_deposit') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <h5>3.When will the lease be effective (Start Date)? </h5>
                                <input type="text" id="datepicker" class="form-control" placeholder="" value="{{$landlordQuestionnaire->effective_start_date??""}}" name="property_vacant_date" required>
                                @if ($errors->has('property_vacant_date'))
                                <div class="alert alert-danger">{{ $errors->first('property_vacant_date') }}</div>
                                @endif
                            </div>
                            <div>
                                <h5>4. What furnishings are included in the lease? </h5>
                                <textarea id="optional_message_furnishings" class="form-control text-height" name="furnishings" placeholder="Example: Furnished Living Room,Furnished Bed_Room,Furnished Dinning Room,Washer/Dryer etc. ">{{$landlordQuestionnaire->furnishings??""}}</textarea>
                            </div>
                            <div>
                                <h5>5. What Utilities/Services are covered in the lease agreement (If any)? </h5>
                                <textarea id="optional_message_services" class="form-control text-height" name="utilities" placeholder="Example:Landlord will pay upto $75/month in gas/electric.OR Landlord will provide TV and Internet services monthly.(Please explain your policy) ">{{$landlordQuestionnaire->utilities??""}}</textarea>
                            </div>
                            <div>
                                <h5>6. Will you require a Co-Signer on the Lease?</h5>
                                <div class="radio-btns">
                                    <input type="radio" name='require_cosigner' <?php
                                    if (isset($landlordQuestionnaire) && $landlordQuestionnaire->require_cosigner == config('constant.inverse_common_yes_no.Yes')) {
                                        ?>
                                               checked="checked" <?php
                                           }
                                           ?>  value="{{config('constant.inverse_common_yes_no.Yes')}}" id ='require_cosigner_yes' required>
                                    <label for="require_cosigner_yes" class='label-yes'>Yes</label>
                                    <input type="radio" name='require_cosigner' <?php
                                    if (isset($landlordQuestionnaire) && $landlordQuestionnaire->require_cosigner == config('constant.inverse_common_yes_no.No')) {
                                        ?>
                                               checked="checked" <?php
                                           }
                                           ?> value="{{config('constant.inverse_common_yes_no.No')}}" id='require_cosigner_no' required>
                                    <label for="require_cosigner_no" class='label-yes'>No</label>
                                    <div class="error-validations form-group">
                                        <label class="error" id="require_cosigner-error" for="require_cosigner"></label>
                                    </div>
                                    @if ($errors->has('require_cosigner_no'))
                                    <div class="alert alert-danger">{{ $errors->first('require_cosigner_no') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="btns-green-blue btns-text-align-right">
                                <a class="btn btn-green button btn-nxt-submit" id="btn-next">Next</a>
                                <button type="reset" class="btn btn-blue button">Reset</button>
                            </div>
                        </div>
                    </div>

                    <div id="add-signer-step2" style="display: none" class="ownership-interest-additional-required-signers">
                        <div class="nested-div">
                            <div class="heading-text">
                                <h2>Step 2 of 5: Ownership Interest and Additional Required Signers</h2>
                            </div>
                            <div class="para-text">
                                <p class="first-child">Are you married AND/OR do you own this property jointly (Are there any Co-Owners?)</p>
                                <p><i>(Please Note: Contracts may not be considered legal without ALL owner signatures.)</i></p>
                                <div class="radio-btns">
                                    <input type="radio" name='joint_cowners' <?php
                                    if (isset($landlordQuestionnaire) && $landlordQuestionnaire->joint_cowners == config('constant.inverse_common_yes_no.Yes')) {
                                        ?>
                                               checked="checked" <?php
                                           }
                                           ?>  value="{{config('constant.inverse_common_yes_no.Yes')}}" id ='joint_cowners_yes' required>
                                    <label for="joint_cowners_yes" class='label-yes'>Yes</label>
                                    <input type="radio" name='joint_cowners' <?php
                                    if (isset($landlordQuestionnaire) && $landlordQuestionnaire->joint_cowners == config('constant.inverse_common_yes_no.No')) {
                                        ?>
                                               checked="checked" <?php
                                           }
                                           ?> value="{{config('constant.inverse_common_yes_no.No')}}" id='joint_cowners_no' required>
                                    <label for="joint_cowners_no" class='label-yes'>No</label>
                                    <div class="error-validations form-group">
                                        <label class="error" id="joint_cowners-error" for="joint_cowners"></label>
                                    </div>
                                    @if ($errors->has('joint_cowners_no'))
                                    <div class="alert alert-danger">{{ $errors->first('joint_cowners_no') }}</div>
                                    @endif
                                </div>
                                <div class="show-yes-radio-btn">
                                    <h4 class="last-child">If Yes, Please add your spouse or co-owner as a signer to the contract:</h4>
                                    <ul>
                                        <li>Please click "Add Signer(s)" below.</li>
                                        <li>Enter the co-signer's Name. </li>
                                        <li>Enter the co-signer's Email (Please verify the email is correct!)</li>
                                        <li>Co-Signer check their email for an activation link! </li>
                                    </ul>
                                    <h4>Hold ctrl key to select multiple options:</h4>
                                </div>
                            </div>
                            <?php
                            if (isset($landlordQuestionnaire) && $landlordQuestionnaire->partners) {
                                $selectedEmails = explode(',', $landlordQuestionnaire->partners);
                            }
                            ?>
                            <div class="select-box-div show-yes-radio-btn">
                                <select name="select-email[]" id="select-email" multiple="multiple" required>
                                    @if( isset($signers))
                                    @foreach($signers as $signer)
                                    <option value="{{ $signer->invited_users->id }}" <?php
                                    if (isset($selectedEmails)) {
                                        foreach ($selectedEmails as $email) {
                                            if ($email == $signer->invited_users->id) {
                                                ?>
                                                        selected="selected"
                                                        <?php
                                                    }
                                                }
                                            }
                                            ?> >{{ $signer->invited_users->email }}</option>
                                    @endforeach
                                    @elseif( isset($selectedEmails) )
                                    @foreach($selectedEmails as $selectedEmail)
                                    <option value="{{ $selectedEmail }}" selected="selected"><?php echo findSigner($selectedEmail); ?></option>
                                    @endforeach
                                    @endif
                                </select>
                                <div class="error-validations form-group para-text">
                                    <label class="error first-child" id="select-email-error" for="select-email"></label>
                                </div>
                                <div class="btns-green-blue add-submit-signers">
                                    <a class="btn btn-green btn-add-signer button">Add Signer(s)</a>                                   
                                </div>
                            </div>
                            <div class="btns-green-blue">                                    
                                <button id="question-signer-landlord-submit" class="btn btn-blue button btn-nxt-submit">Submit</button>
                            </div>
                        </div>
                    </div>
                    
                    {{ Form::close() }}
                    <div class="add-signers">
                        <div class="add-signers-form" style="display:none;">
                            <div class="panel panel-default panel-body">
                                <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>
                                <div class="custom_errors"></div>
                                <span>Be advised, it is recommended that the 'Co-signers confirm their account & information as soon as possible, to prevent inaccurate contract information.</span>
                                {{ Form::open(['route' => 'frontend.signer.store','id'=>'addSigner', 'method'=>'post', 'class' => 'form-horizontal']) }}
                                <div id="usersignup-form">

                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <label for="inputEmail3" class="control-label">Name</label>
                                            <input type="text" class="form-control" data-rule-required="true" placeholder="Please enter the name" data-rule-minlength="2" id="signer_name" name="signer_name" aria-required="true" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-12">
                                            <label for="inputEmail3" class="control-label">Email</label>
                                            <input type="text" class="form-control" placeholder="Please enter email" id="email" name="email" aria-required="true" required>
                                            <div id="emailInfo" align="left"></div>
                                        </div>
                                    </div>
                                    <div class="form-group"> 
                                        <div class="col-sm-12 col-xs-12">
                                            <label class="control-label">Full (Legal) Name:</label>
                                        </div>
                                        <div class="col-sm-4 col-xs-12">
                                            <input type="text" class="form-control" id="fname" data-rule-required="true" data-msg-required="Enter first name" name="first_name" value="" aria-required="true" required="true" placeholder="First Name">
                                        </div>
                                        <div class="col-sm-4 col-xs-12">
                                            <input type="text" class="form-control" id="mname" name="middle_name" value="" placeholder="Middle Name">
                                        </div>
                                        <div class="col-sm-4 col-xs-12">
                                            <input type="text" class="form-control" id="lname" name="last_name" data-rule-required="true" data-msg-required="Enter last name" value="" aria-required="true" required="true" placeholder="Last Name">
                                        </div>
                                    </div>
                                    <div class="signer-buttons btns-green-blue">
                                        <input type="button" class="btn btn-blue button" id="newSigner" value="Submit">
                                        <input type="reset" class="btn btn-green button btn-reset" id="" value="Reset">
                                        <a class="btn btn-blue btn-cancel button">Cancel</a>
                                    </div>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('after-scripts')


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js"></script>
<script src="http://cdn.craig.is/js/rainbow-custom.min.js"></script>

<script>
$(document).ready(function () {
    $('#datepicker').datepicker({
        format: "yyyy-mm-dd",
        autoclose:true,
        startDate: new Date()
    });


    if ($('#pets_welcome_yes').is(":checked")) {
        $("#pets_welcome").show();
    }
    if ($('#joint_cowners_no').is(":checked")) {
        $(".show-yes-radio-btn").hide();
        $('#select-email').val('');
        $('#name').val('');
        $('#email').val('');
    }

    $("input[name='pets_welcome']").click(function () {
        if ($("#pets_welcome_yes").is(":checked")) {
            $("#pets_welcome").show();
        } else {
            $("#pets_welcome").hide();
        }
    });

    $("#pets_welcome_no").click(function () {
        $(".non-refund-pet-deposit").val('');
        $("#pets_welcome").hide();
    });

    $(':input[type=number]').on('mousewheel', function (e) {
        $(this).blur();
    });


    $("#question-signer-landlord-submit").click(function () {
        $("#question-signer-landlord-action").submit();
    });

    $(document).on('click', '.btn-nxt-submit', function () {
        form = $('#question-signer-landlord-action input, textarea,select');
        form.validate();
        if (form.valid() === true) {
            $('#question-seller-step1').hide();
            $("#add-signer-step2").show();
            if ($('#joint_cowners_yes').is(":checked")) {
                $(".show-yes-radio-btn").show();
            }
        } else {
            return false;
        }
    });

    $("input[name='joint_cowners']").click(function () {
        if ($("#joint_cowners_yes").is(":checked")) {
            $(".show-yes-radio-btn").show();
        } else {
            $(".show-yes-radio-btn").hide();
            $('.add-signers-form').hide();
        }
    });
    $("#joint_cowners_no").click(function () {
        $('#select-email').val('');
        $('#name').val('');
        $('#email').val('');
    });
    $(".btn-add-signer").click(function () {
        $(".add-signers-form").toggle();
    });
    $(".btn-cancel").click(function () {
        $(".add-signers-form").hide();
    });

     $("#newSigner").click(function (e) {
        e.preventDefault();
        $('#newSigner').prop('disabled', true);
        var name = $('#signer_name').val();
        var email = $('#email').val();
        var firstname = $('#fname').val();
        var middlename = $('#mname').val();
        var lastname = $('#lname').val();
        $.ajax({
            type: 'POST',
            dataType: 'json',
            data: {
                name: name,
                email: email,
                first_name: firstname,
                middle_name: middlename,
                last_name: lastname,
                property_id:<?php echo $getProperty->property_id ?>
            },
            url: "{{route('frontend.contractToolSigner')}}",
            success: function (data) {
                swal("Success", 'Signer added successfully!', "success");
                $('#newSigner').prop('disabled', false);
                var option = '';
                $.each(data.signers, function (i, invited) {
                    option += '<option value="' + invited.invited_users.id + '">' + invited.invited_users.email + '</option>';
                });
                $('#select-email').html(option);
                $('#addSigner')[0].reset();
            },
            error: function (data) {
                var errors = data.responseJSON; //this will get the errors response data.
                errorsHtml = '<div class="custom_alert"><ul>';

                $.each(errors, function (key, value) {
                    errorsHtml += '<li>' + value[0] + '</li>'; //showing only the first error.
                });
                errorsHtml += '</ul></div>';
                console.log(data);  
                $('#newSigner').prop('disabled', false);

                if (data.responseJSON.message) {
                    swal("Oops", data.responseJSON.message, "error");
                } else {
                       swal({
                        html: true,
                        type: 'error',
                        title: 'Oops...',
                        text: errorsHtml,
                    });
                }
            }
        });

    });


    /*errorvalidations*/
    $(".error-validations").hide();
    $("#btn-next").click(function () {
        $(".error-validations").show();
    });
    /*end*/
   $('#btn-next').click(function () {
    $('html,body').animate({scrollTop: $('#question-signer-action').offset().top - 100});
    }); 
});





</script>
@endsection