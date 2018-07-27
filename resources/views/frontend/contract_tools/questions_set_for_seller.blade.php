@extends ('frontend.layouts.app')
@section ('title', ('questions set for seller'))

@section('after-styles')
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
{{ Html::style(mix('css/contract_tools.css')) }} 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/css/bootstrap-datepicker.min.css" />
@endsection 
@section('content')
<div class="dashboard-page register-page make-an-offer dis-que ownership-interest-additional-required-signers contract-tools-seller-common">    
   <div class="container">
      <div class="content">
         <div class="row">
            <div class="col-sm-12">
               @include('frontend.includes.sidebar')
               <div class="col-md-9 col-sm-8">
                  <div class="right-dashboard-div ">
                     <div class="profile right-dashboard-div-text">
                        <div class="row panel">
                           {{ Form::open(['route' => 'frontend.saveSellerQuestionnaire','id'=>'question-signer-action', 'role' => 'form', 'method' => 'post']) }}
                           <div id="question-seller-step1">
                              <div class="col-xs-12 col-lg-12">
                                 <div class="heading-text">
                                    <h2>Step 1 of 6: Seller Questionnaire</h2>
                                 </div>                                  
                              </div>
                              <div class="form-group">
                                 <div class="col-md-12">
                                    <h4 id="attorney-div">1. Do you require any earnest money? These funds are not required, and if collected must be deposited to your attorney or a joint trust. </h4 >
                                    <input type="radio" id="attorneyYes" name="earnest_money" value="{{config('constant.inverse_seller_questionnaire.Yes')}}" required="required">
                                    <label for="attorneyYes"><p>Yes</p></label>

                                    <input type="radio" id="attorneyNo" name="earnest_money" value="{{config('constant.inverse_seller_questionnaire.No')}}">
                                    <label for="attorneyNo"><p>No</p></label>
                                 </div><!--col-md-12-->
                              </div>

                              <div id="attorney" style="display: none">
                                 <div class="form-group">                                                                                                      
                                    <div class="col-sm-12">
                                       <p class="col-sm-12"> a. If Yes, What amount?</p>
                                       <input type="number" class="form-control amount_for_earnest_money" id=""  name="amount_for_earnest_money" value="">
                                       <p>(Generally $1,000 or &lt;1% of the sales price). </p>
                                    </div>
                                    <div class="col-sm-12">
                                       <p class="col-sm-12"> b.  If Yes, Where will the funds be deposited?</p>
                                       <input type="text" class="form-control amount_for_earnest_money" id=""  name="where_funds_deposited" value="">
                                    </div>                                                                                    
                                 </div> 
                              </div>

                              <div class="form-group">
                                 <h4 class="col-sm-12">2.  Are there any household items included in the sale (ie: Refrigerator, Furniture, Range Oven, Dish-Washer, Microwave, TV Console, Living Room Sofa, Etc. etc)?</h4>
                                 <div class="col-sm-12">
                                    <textarea rows="4" id="optional_message" class="form-control text-height" id="text-form-input" required name="household_items"></textarea>
                                 </div>
                              </div>

                              <div class="form-group">
                                 <div class="col-md-12">
                                    <h4>3. Do you have a Real Estate Agent?</h4>

                                    <input type="radio" id="AgentYes" name="real_estate_agent" value="{{config('constant.inverse_seller_questionnaire.Yes')}}" required="required">
                                    <label for="AgentYes"><p>Yes</p></label>

                                    <input type="radio" id="AgentNo" name="real_estate_agent" value="{{config('constant.inverse_seller_questionnaire.No')}}">
                                    <label for="AgentNo"><p>No</p></label>
                                 </div><!--col-md-12-->
                              </div>

                              <div id="Agent" style="display: none">
                                 <div class="form-group">
                                    <p class="col-sm-12 offer-text">If Yes, What is the Real Estate Firm's Name:</p>
                                    <div class="col-sm-12">
                                       <input type="text" autofocus="autofocus" class="form-control real_estate_agent_name" id=""  name="real_estate_firm_name" value="">
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <p class="col-sm-12 offer-text">What Percentage of Sales Price/Fixed Commission is owed to the Realtor?</p>
                                    <div class="col-sm-12">
                                       <input class="form-control real_estate_agent_name" min="0" placeholder="" name="commission" type="number" value="">
                                    </div>
                                 </div>
                                 <div class="form-group">
                                    <p class="col-sm-12 offer-text">What is the contact information for the Realtor </p>       
                                    <div class="col-md-12">
                                       <input class="form-control" placeholder="Full Name" name="name" type="text">
                                    </div><!--col-md-12-->
                                    <div class="col-md-12 offer-text">
                                       <input class="form-control seller_phone" min="0" placeholder="Phone" name="phone" type="number" value=" ">
                                    </div><!--col-md-12-->
                                 </div> 
                              </div>

                              <div class="form-group">
                                 <div class="col-md-12">
                                    <h4>4.  Property Occupancy/Possession Questions?</h4>
                                    <p class="offer-text"> Is the property currently occupied by a tenant (Leased)? </p>
                                    <p class="offer-text">OR </p>
                                    <p class="offer-text">Will you (The seller) require additional time AFTER CLOSING to vacate the property?</p>
                                    <input type="radio" id="OccupancyYes" name="houseowners_associations" value="{{config('constant.inverse_seller_questionnaire.Yes')}}" required="required">
                                    <label for="OccupancyYes"><p>Yes</p></label>
                                    <input type="radio" id="OccupancyNo" name="houseowners_associations" value="{{config('constant.inverse_seller_questionnaire.No')}}">
                                    <label for="OccupancyNo"><p>No</p></label>
                                 </div><!--col-md-12-->
                              </div>

                              <div id="Occupancy" style="display: none">
                                 <div class="form-group">                                    
                                    <div class="col-sm-12">
                                       <p>Date seller acquired the property: </p>
                                       <input type="text" id="datepicker" class="form-control" placeholder="" name="property_vacant_date"  value="">
                                    </div>
                                 </div>
                              </div> 
                              <div class="form-group btns-green-blue btns-text-align-right">
                                 <div class="col-sm-12">
                                    <button class="btn btn-green button" id="btn-submit">Next</button>
                                    <input type="reset" class="btn btn-blue button" value="Reset">
                                 </div>
                              </div>
                           </div>

                           <div id="add-signer-step2" style="display:none;">
                              <div class="col-xs-12 col-lg-12">
                                 <div class="nested-div">
                                    <div class="heading-text">
                                       <h2>Step 2 of 6: Ownership Interest and Additional Required Signers</h2>
                                    </div>
                                    <div class="para-text">
                                       <p class="first-chlid">Are you married AND/OR do you own this property jointly (Are there any Co-Owners?)</p>
                                       <p><i>(Please Note: Contracts may not be considered legal without ALL owner signatures.)</i></p>
                                       <div class="radio-btns">
                                          {{  Form::radio('add_signer', config('constant.inverse_common_yes_no.Yes') ,false, ['id'=>'yes-radio-btn','required']) }}
                                          {{ Form::label('yes-radio-btn', 'Yes',['class'=>'label-yes']) }}
                                          {{  Form::radio('add_signer', config('constant.inverse_common_yes_no.No'),false , ['id'=>'no-radio-btn']) }}
                                          {{ Form::label('no-radio-btn', 'No') }}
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
                                    <div class="select-box-div show-yes-radio-btn">
                                       <select name="select-email[]" id="select-email" multiple="multiple">
                                          @if( isset($signers) )
                                          @foreach($signers as $signer)
                                          <option value="{{ $signer->invited_users->id }}">{{ $signer->invited_users->email }}</option>
                                          @endforeach 
                                          @endif
                                       </select>
                                       <div class="btns-green-blue">
                                          <a class="btn btn-green btn-add-signer button">Add Signer(s)</a>
                                       </div>
                                    </div>
                                    <div class="btns-green-blue">
                                       <button type="button" id="question-signer-submit" class="btn btn-blue button">Submit</button>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           {{Form::close()}}
                           <div class="col-sm-12 register-page">
                              <div class="add-signers-form" style="display:none;">
                                 <div class="panel panel-default panel-body">
                                    <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>
                                    {{ Form::open(['route' => 'frontend.signer.store','id'=>'addSigner', 'method'=>'post', 'class' => 'form-horizontal']) }}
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
                                          <input type="button" class="btn btn-default btn-blue" id="newSigner" value="Submit">
                                          <input type="reset" class="btn btn-default btn-green" id="" value="Reset">
                                          <a href="{{ route('frontend.signer.index') }}"><button type="button" id="" class="btn btn-default btn-blue">Cancel</button></a>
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
         </div>
      </div>
   </div>
</div>
@endsection
@section('after-scripts')


<!-- Here by using Id selector the datetime picker will load on this input element -->


<!--<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.8.0/js/bootstrap-datepicker.min.js"></script>
<script src="http://cdn.craig.is/js/rainbow-custom.min.js"></script>
<script>
$(document).ready(function () {
//   $('.ownership-interest-additional-required-signers-text').hide
   /*questions_set_for_seller*/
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

      $("#question-signer-action").submit();
   });

   $(".show-yes-radio-btn").hide();
   $("#btn-submit").click(function () {
      $('#question-seller-step1').hide();
      $("#add-signer-step2").show();
      return false;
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
//   $("input[name='houseowners_associations']").click(function () {
//      if ($("#chkYes").is(":checked")) {
//         $("#house").show();
//      } else {
//         $("#house").hide();
//      }
//   });
//
   $(".btn-add-signer").click(function () {
      $(".add-signers-form").toggle();
   });

   /*end*/

});
</script>
@endsection


