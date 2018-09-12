{{ Form::open(['route' => 'frontend.contact.send','class' => 'form-horizontal form-we-help-you','files' => 'true']) }}
@include('frontend.common-home-icon.common_home_icon')
<div class="form-div"> 
   <div class="container">
      <div class="heading">
         <h2>What can we help you with?</h2> 
         <p>LET’S TALK</p>
      </div>
      <div class="row inputs-field-textarea">
         <div class="col-sm-12 input-text-row">
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::text('name', null,  ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Name']) }}
            </div>
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::text('email', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Email']) }}
            </div>
         </div>
         <div class="col-sm-12 input-text-row">
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::number('phone', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Phone']) }}
            </div>
            <div class="col-sm-6 col-xs-12 input-text">
               {{ Form::text('address', null,  ['class' => 'form-control ', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Address']) }}
            </div>
         </div>
         <div class="col-sm-12 textarea-comment">
            {{ Form::textarea('comment', null,['class' => 'form-control ', 'required' => 'required' , 'placeholder' => 'Comment']) }}
         </div>
         {{ Form::submit('Send', ['class' => 'btn btn-send']) }}
      </div>
   </div>
</div>
{{ Form::close() }} 


