@extends('backend.layouts.app')

@if( isset($blog) )
@section ('title', ('Edit Blog'))
@else
@section ('title', ('Create Blog'))
@endif

@section('page-header')
<h1>Blog Management</h1>    
@endsection

@section('content')
<div class="box box-success" id="edit-add-pages">
   <div class="box-header with-border"> 
      @if( isset($blog) )
      <h3 class="box-title">Edit Blog</h3>
      @else
      <h3 class="box-title">Create Blog</h3> 
      @endif
      <div class="box-tools pull-right">

      </div>  
   </div>

   <div class="box-body">
      <div class="container">
         @if( isset($blog) )
         {{ Form::open(['url' => route('admin.blogs.update', $blog['id']) ,'method' => 'PUT','id'=>'create-edit-blog','class' => 'form-horizontal','files' => 'true']) }}
         @else
         {{ Form::open(['route' => 'admin.blogs.store' ,'method' => 'POST','id'=>'create-edit-blog','class' => 'form-horizontal','files' => 'true']) }}
         @endif
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_title', 'Title:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::text('blog_title', isset($blog)? $blog['title']:null,  ['class' => 'form-control title-input', 'maxlength' => '191', 'placeholder' => 'Title']) }}
            </div>
            <div class="error-validations form-group">
               <label class="error">{{ $errors->first('blog_title') }}</label>
            </div>
         </div>   

         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_description', 'Description:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::textarea('blog_description', isset($blog)? $blog['description']:null,['class' => 'form-control textarea', 'maxlength' => '191', 'placeholder' => 'Description']) }}
            </div>
            <div class="error-validations form-group">
               <label class="error alert-danger" id="blog_description" for="blog_description">{{ $errors->first('blog_description') }}</label>
            </div>
         </div>

         <div class="row form-group">  
            <div class="col-sm-2">
               {{ Form::label('blog_content', 'Content:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::textarea('blog_content', isset($blog)? $blog['content']:null,['class' => 'form-control ', 'id' => 'ckeditor' , 'required' => 'required']) }}
            </div>
            <div class="error-validations form-group para-text">
               <label class="error first-child" id="select-email-error"></label>
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_image', 'Image:') }}
            </div>
            <div class="col-sm-5">
               @if( isset($blog) )
               <div class="image-div">
                  <img src="{{ asset('storage'.'/'. $blog->image )}}" class="img-responsive">
               </div>
               {{ Form::file('blog_image',null, ['class' => 'form-control',  'required' => 'required']) }}
               @else
               {{ Form::file('blog_image',null, ['class' => 'form-control',  'required' => 'required']) }}
               @endif
            </div>
         </div>
      </div>
   </div>    
</div>
<div class="box box-info  create-edit-cancel-btn">
   @if( isset($blog) )
   {{ Form::submit('Edit', ['class' => 'btn btn-primary edit-create-btn']) }}
   @else
   {{ Form::submit('Create', ['class' => 'btn btn-primary edit-create-btn']) }}
   @endif
   <a href="{{route("admin.blogs.index")}}" class="btn btn-primary cancel-btn">Cancel</a>
</div>
{{ Form::close() }}    

@endsection

@section('after-scripts')
{{ Html::script("https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js") }}
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js"></script>-->
<script>
   $(function () {
      CKEDITOR.replace('ckeditor');

      $(document).on('click', '.edit-create-btn', function () {
         form = $('#create-edit-blog textarea,input');
         form.validate();
//      if (form.valid() === true) {
//         $('#question-seller-step1').hide();
//         $("#add-signer-step2").show();
//         if ($('#yes-radio-btn').is(":checked")) {
//            $(".show-yes-radio-btn").show();
//         }
//      } else {
//         return false;
//      }
      });

   });
</script>
@endsection


