{{ dump($signers) }}
@extends ('frontend.layouts.app')

@section ('title', ('Add Signers Contract Sale Seller'))

@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }} 
@endsection

@section('content')
<div class="register-page ownership-interest-additional-required-signers">
   <div class="container ">
      <div class="row">
         <div class="col-sm-12"> 
            <div class="sidebar">
               @include('frontend.includes.sidebar')
            </div>
            {{ Form::open(['class' => '']) }}
            <div class="col-sm-9 ownership-interest-additional-required-signers-text">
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
                     <select name="select-email" id="select-email" multiple="multiple">
                        @if( isset($signers) )
                        @foreach($signers as $signer)
                        <option value="{{ $signer->invited_users->id }}">{{ $signer->invited_users->email }}</option>
                        @endforeach 
                        @endif
                     </select>
                     <div class="btns-green-blue">
                        <a class="btn btn-green btn-add-signer">Add Signer(s)</a>
                     </div>
                  </div>
                  <div class="btns-green-blue">
                     <a href="#" class="btn btn-blue">Submit</a>
                  </div>
                  <div class="register-page add-signers-form"> 
                     <div class="panel panel-default panel-body">
                        <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>
                        {{ Form::open(['route' => 'frontend.signer.store', 'method'=>'post', 'class' => 'form-horizontal']) }}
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
                           <div class="signer-buttons"> 
                              <input type="submit" class="btn btn-default btn-blue" name="submit" id="" value="Submit">
                              <input type="reset" class="btn btn-default btn-green" id="" value="Reset">
                              <a href="{{ route('frontend.signer.index') }}"><button type="button" id="" class="btn btn-default btn-blue">Cancel</button></a>
                           </div>

                        </div>
                        {{ Form::close() }}
                     </div>
                  </div>
               </div>
            </div>
            {{ Form::close() }}
         </div> 
      </div>
   </div>
</div>
@endsection
@section('after-scripts')

<script>
//   $(document).ready(function () {
//  
//  
//   });


   $(function () {
      $("input[name='add_signer']").click(function () {
         if ($("#yes-radio-btn").is(":checked")) {
            $(".show-yes-radio-btn").show();
         } else {
            $(".show-yes-radio-btn").hide();
         }
      });

      $("input[name='houseowners_associations']").click(function () {
         if ($("#chkYes").is(":checked")) {
            $("#house").show();
         } else {
            $("#house").hide();
         }
      });

      $(".btn-add-signer").click(function () {
         $(".add-signers-form").toggle();
      });
   });

</script>


@endsection   
