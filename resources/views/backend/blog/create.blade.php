
@extends('backend.layouts.app')

@if( isset($blog) )


@section ('title', ('Edit Blog'))
@else
@section ('title', ('Add Blog'))
@endif

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection


@section('page-header')
<h1>Blog Management</h1>    
@endsection


@section('content')
<div class="box box-success" id="edit-add-blog">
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
         {{ Form::open(['url' => route('admin.blogs.update', $blog['id']) ,'method' => 'PUT','class' => 'form-horizontal','files' => 'true']) }}
         @else
         {{ Form::open(['route' => 'admin.blogs.store' ,'method' => 'POST','class' => 'form-horizontal','files' => 'true']) }}
         @endif
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_title', 'Title:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::text('blog_title', isset($blog)? $blog['title']:null,  ['class' => 'form-control title-input', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus']) }}
            </div>
         </div>   

         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_description', 'Description:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::textarea('blog_description', isset($blog)? $blog['description']:null,['class' => 'form-control textarea', 'maxlength' => '191', 'required' => 'required']) }}
            </div>
         </div>

         <div class="row form-group">  
            <div class="col-sm-2">
               {{ Form::label('blog_content', 'Content:') }}
            </div>
            <div class="col-sm-5">
               @if( isset($blog) )
               {{ Form::textarea('blog_content', isset($blog)? $blog['content']:null,['class' => 'form-control edit-blog-content ', 'id' => 'ckeditor', 'required' => 'required']) }}
               @else
               {{ Form::textarea('blog_content', isset($blog)? $blog['content']:null,['class' => 'form-control ', 'id' => 'ckeditor' , 'required' => 'required']) }}
               @endif
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_image', 'Image:') }}
            </div>
            <div class="col-sm-5">
               @if( isset($blog) )
               <div class="image-div">
                  <!--<img src="/storage/{{ isset($blog)? $blog['image']:null }}" class="img-responsive">-->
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
{{ Html::script("http://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js") }}


<script>
   $(function () {
   CKEDITOR.replace('ckeditor');  
   });
</script>
@endsection


