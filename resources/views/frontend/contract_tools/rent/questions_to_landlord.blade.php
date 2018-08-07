@extends ('frontend.layouts.app')
@section ('title', ('Questions To Landlord'))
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
               {{ Form::open(['id'=>'question-signer-rent-action','class'=>'', 'role' => 'form', 'method' => 'post']) }}
               <div id="question-seller-rent-step1">
                  <div class="form-group para-text">
                     <div class="heading-text">
                        <h2>Step 1 of 5: Questions to Landlord</h2>
                     </div>
                     <div>
                        <h5 class="first-chlid" id="attorney-div">1. What security deposit do you require? </h5>
                        <input type="text" id="security_deposit" name="security_deposit" class="form-control" value="33" placeholder="Enter the security deposit">
                        <p>(Typically less than two month's rent). </p>
                        <h5>Please Note: Some US States have set limits on the amounts of security deposit collected by landlords</h5>
                        <p><a>Please refer to the Information page for more details.</a></p>
                     </div>
                     <div>
                        <h5>2. Are Pets Welcome?</h5>
                        <input type="radio" name="pets_welcome" id="pets_welcome_yes" value="Yes">
                        <label for="pets_welcome_yes" class='label-yes'>Yes</label>
                        <input type="radio" name="pets_welcome" id="pets_welcome_no" value="No">
                        <label for="pets_welcome_no" class='label-yes'>No</label>
                     </div>

                     <div id="pets_welcome" style="display: none">
                        <div>
                           <p>If Yes, what non-refundable pet deposit do you require (if any):</p>
                           <input type="text" class="form-control non-refund-pet-deposit">
                        </div>
                     </div>
                     <div>
                        <h5 class="first-chlid" id="attorney-div">3.When will the lease be effective (Start Date)? </h5>
                        <input type="text" id="security_deposit" name="security_deposit" class="form-control" value="33" placeholder="Enter the security deposit">
                        <p>(Typically less than two month's rent). </p>
                        <h5>Please Note: Some US States have set limits on the amounts of security deposit collected by landlords</h5>
                        <p><a>Please refer to the Information page for more details.</a></p>
                     </div>
                     <div>
                        <h5 class="first-chlid" id="attorney-div">1. What furnishings are included in the lease? </h5>
                        <input type="text" id="security_deposit" name="security_deposit" class="form-control" value="33" placeholder="Enter the security deposit">
                        <p>(Typically less than two month's rent). </p>
                        <h5>Please Note: Some US States have set limits on the amounts of security deposit collected by landlords</h5>
                        <p><a>Please refer to the Information page for more details.</a></p>
                     </div>
                     <div>
                        <h5 class="first-chlid" id="attorney-div">1. What Utilities/Services are covered in the lease agreement (If any)? </h5>
                        <input type="text" id="security_deposit" name="security_deposit" class="form-control" value="33" placeholder="Enter the security deposit">
                        <p>(Typically less than two month's rent). </p>
                        <h5>Please Note: Some US States have set limits on the amounts of security deposit collected by landlords</h5>
                        <p><a>Please refer to the Information page for more details.</a></p>
                     </div>


                  </div>
               </div>
               <div class="btns-green-blue">
                  <button type="button" id="question-signer-rent-submit" class="btn btn-blue button btn-nxt-submit">Submit</button>
               </div>
               {{ Form::close() }}

            </div>
         </div>
      </div>
   </div>
</div>

@endsection
@section('after-scripts')


<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js"></script>
<script src="http://cdn.craig.is/js/rainbow-custom.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>

<script>
$(document).ready(function () {
//   $('.ownership-interest-additional-required-signers-text').hide
   /*questions_set_for_seller*/

   $('#datepicker').datepicker();

   if ($('#pets_welcome_yes').is(":checked")) {
      $("#pets_welcome").show();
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

   $("#question-signer-rent-submit").click(function () {
      if ($('#select-email').val() !== '') {
         $("#question-signer-rent-action").submit();
      }
   });

   $(document).on('click', '.btn-nxt-submit', function () {
      form = $('#question-signer-rent-action input, textarea,select');
      form.validate();
      if (form.valid() === true) {
         $('#question-seller-rent-step1').hide();
         $("#add-signer-rent-step2").show();
         if ($('#yes-radio-btn').is(":checked")) {
            $(".show-yes-radio-btn").show();
         }
      } else {
         return false;
      }
   });
});





</script>
@endsection