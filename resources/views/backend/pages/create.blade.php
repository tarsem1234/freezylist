@extends('backend.layouts.app')

@section ('title', ('Edit Page'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Page Management</h1>    
@endsection

@section('content')
<div class="box box-success" id="edit-add-pages">
   <div class="box-header with-border"> 
      <h3 class="box-title">Edit Page</h3>    
      <div class="box-tools pull-right">

      </div>  
   </div>
   <div class="box-body">
      <div class="container">
         {{ Form::open(['url' => route('admin.pages.update', $page['id']) ,'method' => 'PUT','class' => 'form-horizontal','files' => 'true']) }}
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('title', 'Title:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::text('title', $page['title'],  ['class' => 'form-control title-input','required'=>'required', 'maxlength' => '191', 'autofocus' => 'autofocus']) }}
               @if(count($errors->get('title')) > 0)
               <span class="backend-errors alert-danger">{{ $errors->first('title') }}</span>
               @endif
            </div>
         </div>   
         <div class="row form-group">  
            <div class="col-sm-2">
               {{ Form::label('content', 'Content:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::textarea('content', $page['content'],['class' => 'form-control edit-blog-content ','required'=>'required','id' => 'ckeditor']) }}
               @if(count($errors->get('content')) > 0)
               <span class="backend-errors alert-danger">{{ $errors->first('content') }}</span>
               @endif
            </div>
         </div>
      </div>
   </div>    
</div>

<div class="box box-info  create-edit-cancel-btn">
   {{ Form::submit('Update', ['class' => 'btn btn-primary edit-create-btn']) }} 
   <a href="{{route("admin.pages.index")}}" class="btn btn-primary cancel-btn">Cancel</a>
</div>
{{ Form::close() }}    

@endsection

@section('after-scripts')
{{ Html::script("https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js") }}

<script>
   $(function () {
      CKEDITOR.replace('ckeditor');
   });
</script>
@endsection


