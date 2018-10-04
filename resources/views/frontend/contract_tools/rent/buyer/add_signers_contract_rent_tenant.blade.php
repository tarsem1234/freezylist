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
         <div class="col-md-9 col-sm-8">
            <div class="nested-div">
                @if(isset($tenantQuestionnaire))
                    {{ Form::open(['route' => ['frontend.saveAddSignersContractRentTenant',$tenantQuestionnaire->id],'id'=>'question-signer-action','role' => 'form']) }}
                    @else
                    {{ Form::open(['route'=>'frontend.saveAddSignersContractRentTenant', 'id'=>'question-signer-action','class'=>'', 'role' => 'form']) }}
                    @endif
               <div class="heading-text">
                  <h2>Other Property Tenants / Roommates</h2>
               </div>
               <div class="para-text">
                  <div class="form-group">
                     <h4 class="first-child">Tenant Signers:</h4>
                     <h5 id="attorney-div">Will there be any other Tenants on this lease agreement (Accepted/Required with the Tentative Offer?) [Optional] </h5>
                     <input type="radio" name="joint_cowners" <?php
                        if (isset($tenantQuestionnaire) && $tenantQuestionnaire) {
                            if ($tenantQuestionnaire->joint_cowners == config('constant.inverse_common_yes_no.Yes')) {
                                ?>
                                       checked="checked" <?php
                                   }
                               }
                        ?> id="joint_cownersyes" data-rule-required="true" data-msg-required="Please select the option" value="{{config('constant.inverse_common_yes_no.Yes')}}" aria-required="true" class="valid">
                     <label for="joint_cownersyes">Yes</label>
                     <input type="radio" name="joint_cowners" id="joint_cownersno" <?php
                            if (isset($tenantQuestionnaire) && $tenantQuestionnaire) {
                                if ($tenantQuestionnaire->joint_cowners == config('constant.inverse_common_yes_no.No')) {
                                    ?>
                                        checked="checked" <?php
                                    }
                                }
                            ?>data-rule-required="true" data-msg-required="Please select the option" value="{{config('constant.inverse_common_yes_no.No')}}" aria-required="true" class="valid">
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
                     <?php
                        if (isset($tenantQuestionnaire)) {
                            if (count($tenantQuestionnaire->partners)>0) {
                                $selectedEmails = explode(',',
                                    $tenantQuestionnaire->partners);
                            }
                        }
                    ?>
                     <div id="add-signer-step2"  class="ownership-interest-additional-required-signers">
                        <div class="nested-div">
                           <h4>Hold ctrl key to select multiple options:</h4>
                           <div class="select-box-div show-yes-radio-btn">
                            <select name="select-email[]" id="select-email" multiple="multiple" required>
                                @if( isset($signers))
                                @foreach($signers as $signer)
                                <option value="{{ $signer->invited_users->id }}" <?php if(isset($selectedEmails)){
                                    foreach($selectedEmails as $email) {
                                        if($email == $signer->invited_users->id){ ?>
                                        selected="selected"
                                <?php }}} ?> >{{ $signer->invited_users->email }}</option>
                                @endforeach
                                @elseif( isset($selectedEmails) )
                                @foreach($selectedEmails as $selectedEmail)
                                <option value="{{ $selectedEmail }}" selected="selected"><?php echo findSigner($selectedEmail); ?></option>
                                @endforeach
                                @endif
                            </select>
                           </div>
                        </div>
                        <div class="form-group btns-green-blue pull-left first-child">
                           <a class="btn btn-green btn-add-signer button">Add Signer(s)</a>
                        </div>
                     </div>
                     </div>
                        <div class="btns-green-blue first-child">
                            <button type="submit" id="question-signer-tenant-submit" class="button btn btn-blue">Submit</button>
                        </div><!--</btns-green-blue>-->
                     {{Form::close()}}
                     <div class="add-signers"  style="display:none;">
                        <div class="add-signers-form">
                           <div class="panel panel-default panel-body">
                              <div class="panel-heading"><span class="black-text">Add </span>New Signers</div>
                              {{ Form::open(['route' => 'frontend.signer.store','id'=>'addSigner', 'method'=>'post', 'class' => 'form-horizontal']) }}
                              <div id="usersignup-form">
                                 <div class="form-group">
                                    <div class="col-sm-12">
                                       <label for="inputEmail3" class="control-label">Name</label>
                                       <input type="text" class="form-control" data-rule-required="true" placeholder="Please enter the name" data-rule-minlength="2" id="signer_name" name="name" aria-required="true" required="required">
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
                                    <input type="button" class="btn btn-green button" id="newSigner" value="Submit">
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
      </div><!--</col>-->
   </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
@section('after-scripts')
<script>
   if ($("#joint_cownersyes").is(":checked")) {
         $("#joint_cowners").show();
      }
   $("input[name='joint_cowners']").click(function () {
      if ($("#joint_cownersyes").is(":checked")) {
         $("#joint_cowners").show();
      } else {
         $("#joint_cowners").hide();
      }
   });
   $("#joint_cownersno").click(function () {
         $("#joint_cowners").hide();
      $('#select-email').val('');
        $('#name').val('');
        $('#email').val('');
   });
   $(".btn-add-signer").click(function () {
      $(".add-signers").toggle();
   });
   $("#question-signer-tenant-submit").click(function () {
      $("#question-signer-action").submit();
   });
   $("#newSigner").click(function (e) {
        e.preventDefault();
        $("#newSigner").attr('disabled','disabled');
        var name = $('#signer_name').val(),
                email = $('#email').val();
        $.ajax({
            type: 'POST',
            dataType: 'json',
            data: {
                name: name,
                email: email
            },
            url: "{{route('frontend.contractToolSigner')}}",
            success: function (data) {
            $("#newSigner").removeAttr('disabled');
                var option = '';
                $.each(data.signers, function (i, invited) {
                    option += '<option value="' + invited.invited_users.id + '">' + invited.invited_users.email + '</option>';
                });
                $('#select-email').html(option);
                $('#addSigner')[0].reset();
            },
            error: function (data) {
                $("#newSigner").removeAttr('disabled');
                swal("Oops", "We couldn't connect to the server!", "error");
            }
        });


    });
</script> 
@endsection