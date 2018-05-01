@extends('backend.layouts.app')

@if(isset ($blog->id ))



@section ('title', ('Edit Blog'))


@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Edit Blog</h1> 
@endsection

@section('content')
<div class="box box-success" id="edit-blog">
   <div class="box-header with-border"> 
      <h3 class="box-title">Edit Blog</h3>

      <div class="box-tools pull-right">

      </div>  
   </div>
   <div class="box-body">
      <div class="container">
         {{ Form::open(['route' => 'admin.blogs.store', 'class' => 'form-horizontal','files' => 'true']) }}

         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_title', 'Blog Title:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::text('blog_title', null,
                            ['class' => 'form-control title-input', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus']) }}
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_description', 'Blog Description:') }}
            </div>
            <div class="col-md-5">
               {{ Form::textarea('blog_description', null,
                            ['class' => 'form-control textarea', 'maxlength' => '191', 'required' => 'required']) }}
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_content', 'Blog Content:') }}
            </div>
            <div class="col-md-5">
               {{ Form::textarea('blog_content', null, ['class' => 'form-control',  'required' => 'required']) }}
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_image', 'Blog Image:') }}
            </div>
            <div class="col-md-5">
               {{ Form::file('blog_image', null, ['class' => 'form-control',  'required' => 'required']) }}
            </div>
         </div>
         <div class="row form-group add-cancel-btn">
            <div class="col-sm-offset-2 col-sm-5 ">
               {{ Form::submit('Add', ['class' => 'btn btn-primary add-btn']) }}
               {{ Form::button('Cancel', ['class' => 'btn btn-primary cancel-btn'])}}

            </div>
         </div>

         {{ Form::close() }}
      </div>
   </div>
   @endsection


   @section('after-scripts')

   <script>




      $('.cancel-btn').click(function () {
         window.location.href = '';
      });




   </script>
   @endsection






@else
@section ('title', ('Add Blog'))


@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Add Blog</h1> 
@endsection

@section('content')
<div class="box box-success" id="add-blog">
   <div class="box-header with-border"> 
      <h3 class="box-title">Add Blog</h3>

      <div class="box-tools pull-right">

      </div>  
   </div>
   <div class="box-body">
      <div class="container">
         {{ Form::open(['route' => 'admin.blogs.store', 'class' => 'form-horizontal','files' => 'true']) }}

         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_title', 'Blog Title:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::text('blog_title', null,
                            ['class' => 'form-control title-input', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus']) }}
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_description', 'Blog Description:') }}
            </div>
            <div class="col-md-5">
               {{ Form::textarea('blog_description', null,
                            ['class' => 'form-control textarea', 'maxlength' => '191', 'required' => 'required']) }}
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_content', 'Blog Content:') }}
            </div>
            <div class="col-md-5">
               {{ Form::textarea('blog_content', null, ['class' => 'form-control',  'required' => 'required']) }}
            </div>
         </div>
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('blog_image', 'Blog Image:') }}
            </div>
            <div class="col-md-5">
               {{ Form::file('blog_image', null, ['class' => 'form-control',  'required' => 'required']) }}
            </div>
         </div>
         <div class="row form-group add-cancel-btn">
            <div class="col-sm-offset-2 col-sm-5 ">
               {{ Form::submit('Add', ['class' => 'btn btn-primary add-btn']) }}
               {{ Form::button('Cancel', ['class' => 'btn btn-primary cancel-btn'])}}

            </div>
         </div>

         {{ Form::close() }}
      </div>
   </div>
   @endsection
   @endif



   @section('after-scripts')

   <script>




      $('.cancel-btn').click(function () {
         window.location.href = '';
      });




   </script>
   @endsection


