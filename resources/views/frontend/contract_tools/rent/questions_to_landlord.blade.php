
@extends ('frontend.layouts.app')
@section ('title', ('Add Signers Contract Rent Landlord'))
@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }} 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.min.css" />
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
               {{ Form::open(['id'=>'','class'=>'', 'role' => 'form', 'method' => 'post']) }}
               <div id="question-seller-step1">
                  <div class="heading-text">
                     <h2>Step 1 of 5: Questions to Landlord</h2>
                  </div>
                  <div class="form-group para-text">
                     <h5 class="first-chlid" id="attorney-div">1. What security deposit do you require? </h5>
                     <input type="text" id="security_deposit" name="security_deposit" value="33">
                     <p>(Typically less than two month's rent). </p>
                     <h5>Please Note: Some US States have set limits on the amounts of security deposit collected by landlords</h5>
                     <p><a>Please refer to the Information page for more details.</a></p>
                     <h5>2.Are Pets Welcome?</h5>
                     <input type="radio" name="pets_welcome" id="pets_welcome" value="Yes">
                    <label for="pets_welcome" class='label-yes'>Yes</label>
                    

                    
                    
                    
                   

               <div id="add-signer-step2" style="display:none;" class="ownership-interest-additional-required-signers">
                  <div class="nested-div">
                     <div class="heading-text">
                        <h2>Step 2 of 6: Ownership Interest and Additional Required Signers</h2>
                     </div>
                     <div class="para-text">
                        <p class="first-chlid">Are you married AND/OR do you own this property jointly (Are there any Co-Owners?)</p>
                        <p><i>(Please Note: Contracts may not be considered legal without ALL owner signatures.)</i></p>
                        <div class="radio-btns">
                           <input type="radio" name='add_signer' value="config('constant.inverse_common_yes_no.Yes')" id = 'yes-radio-btn'
                           <?php
                           if ($sellerQuestionnaire) {
                              if ($sellerQuestionnaire->joint_cowners == config('constant.inverse_common_yes_no.Yes')) {
                                 ?>
                                        checked="checked" <?php
                                     }
                                  }
                                  ?> required>
                           <label for="yes-radio-btn" class='label-yes'>Yes</label>
                           <input type="radio" name='add_signer' value="config('constant.inverse_common_yes_no.No')" id='no-radio-btn'
                           <?php
                           if ($sellerQuestionnaire) {
                              if ($sellerQuestionnaire->joint_cowners == config('constant.inverse_common_yes_no.No')) {
                                 ?>
                                        checked="checked" <?php
                                     }
                                  }
                                  ?> >
                           <label for="no-radio-btn" class='label-yes'>No</label>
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
                     if ($sellerQuestionnaire->partners) {
                        $selectedEmails = explode(',', $sellerQuestionnaire->partners);
                     }
                     ?>
                     <div class="select-box-div show-yes-radio-btn">
                        <select name="select-email[]" id="select-email" multiple="multiple" required>
                           @if( isset($signers) )
                           @foreach($signers as $signer)
                           <option value="{{ $signer->invited_users->id }}">{{ $signer->invited_users->email }}</option>
                           @endforeach
                           @elseif( isset($selectedEmails) )
                           @foreach($selectedEmails as $selectedEmail)
                           <option value="{{ $selectedEmail }}"><?php echo findSigner($selectedEmail); ?></option>
                           @endforeach
                           @endif
                        </select>
                        <div class="btns-green-blue">
                           <a class="btn btn-green btn-add-signer button">Add Signer(s)</a>
                        </div>
                     </div>
                     <div class="btns-green-blue">
                        <button type="button" id="question-signer-submit" class="btn btn-blue button btn-nxt-submit">Submit</button>
                     </div>
                  </div>
               </div>
               {{Form::close()}}
               <div class="add-signers">
                  <div class="add-signers-form" style="display:none;">
                     <div class="panel panel-default panel-body">
                        <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>
                        {{ Form::open(['route' => 'frontend.signer.store','id'=>'addSigner', 'method'=>'post', 'class' => 'form-horizontal']) }}
                        <div id="usersignup-form">
                           <div class="form-group">
                              <div class="col-sm-12">
                                 <label for="inputEmail3" class="control-label">Name</label>
                                 <input type="text" class="form-control" data-rule-required="true" placeholder="Please enter the name" data-rule-minlength="2" id="name" name="signer_name" aria-required="true" required>
                              </div>
                           </div>
                           <div class="form-group">
                              <div class="col-sm-12">
                                 <label for="inputEmail3" class="control-label">Email</label>
                                 <input type="text" class="form-control" placeholder="Please enter email" id="email" name="email" aria-required="true" required>
                                 <div id="emailInfo" align="left"></div>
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
      </div><!--</col>-->
   </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
@section('after-scripts')


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js"></script>
<script src="http://cdn.craig.is/js/rainbow-custom.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

<script>
$(document).ready(function () {
//   $('.ownership-interest-additional-required-signers-text').hide
   /*questions_set_for_seller*/

   if ($('#attorneyYes').is(":checked")) {
      $("#attorney").show();
   }
   if ($('#AgentYes').is(":checked")) {
      $("#Agent").show();
   }
   if ($('#OccupancyYes').is(":checked")) {
      $("#Occupancy").show();
   }

   $('#btn-next');
   $('#datepicker').datepicker();
   $("#attorneyYes").click(function () {
      $("#attorney").show();
   });
   $("#attorneyNo").click(function () {
      $(".amount_for_earnest_money").val('');
      $("#attorney").hide();
   });
   $("#AgentYes").click(function () {
      $("#Agent").show();
   });
   $("#AgentNo").click(function () {
      $("#Agent input").val('');
      $("#Agent").hide();
   });
   $("#OccupancyYes").click(function () {
      $("#Occupancy").show();
   });
   $("#OccupancyNo").click(function () {
      $("#Occupancy input").val('');
      $("#Occupancy").hide();
   });
   $(':input[type=number]').on('mousewheel', function (e) {
      $(this).blur();
   });
   /*end*/

   /*add_signers_contract_sale_seller*/

   $("#question-signer-submit").click(function () {
      if ($('#select-email').val() !== '') {
         $("#question-signer-action").submit();
      }
   });
   $(".show-yes-radio-btn").hide();
   $(document).on('click', '.btn-nxt-submit', function () {
      form = $('#question-signer-action input, textarea,select');
      form.validate();
      if (form.valid() === true) {
         $('#question-seller-step1').hide();
         $("#add-signer-step2").show();
         if ($('#yes-radio-btn').is(":checked")) {
            $(".show-yes-radio-btn").show();
         }
      } else {
         return false;
      }
   });
   $("input[name='add_signer']").click(function () {
      if ($("#yes-radio-btn").is(":checked")) {
         $(".show-yes-radio-btn").show();
      } else {
         $(".show-yes-radio-btn").hide();
         $('.add-signers-form').hide();
      }
   });
   $("#no-radio-btn").click(function () {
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
      var name = $('#name').val(),
              email = $('#email').val();
      console.log(name);
      $.ajax({
         type: 'POST',
         dataType: 'json',
         data: {
            name: name,
            email: email
         },
         url: "{{route('frontend.contractToolSigner')}}",
         success: function (data) {
            var msg = '<span>' + data.message + '</span>';
            $('#select-email').html(msg);

         },
         error: function (data) {
            swal("Oops", "We couldn't connect to the server!", "error");
         }
      });


   });

   /*end*/





});





</script>
@endsection