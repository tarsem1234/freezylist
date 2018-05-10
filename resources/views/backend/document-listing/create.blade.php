@extends('backend.layouts.app')

@if( isset($document) )

@section ('title', ('Edit Document List'))
@else
@section ('title', ('Create Document List'))
@endif

@section('page-header')
<h1>Document List Management</h1>    
@endsection

@section('content')
<div class="box box-success" id="edit-add-pages">
   <div class="box-header with-border"> 
      @if( isset($document) )
      <h3 class="box-title">Edit Document List</h3>
      @else
      <h3 class="box-title">Create Document List</h3>
      @endif
      <div class="box-tools pull-right">

      </div>  
   </div>

   <div class="box-body">
      <div class="container">
         @if( isset($document) )
         {{ Form::open(['url' => route('admin.document-listing.update', $document['id']) ,'method' => 'PUT','class' => 'form-horizontal','files' => 'true']) }}
         @else
         {{ Form::open(['route' => 'admin.document-listing.store' ,'method' => 'POST','class' => 'form-horizontal','files' => 'true']) }}
         @endif
         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('document_list_state', 'Select State:') }}
            </div>
            <div class="col-sm-5">
               {{ Form::text('document_list_state', isset($document)? $document['state']:null,  ['class' => 'form-control title-input', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus']) }}
            </div>
         </div>   

        

         <div class="row form-group">
            <div class="col-sm-2">
               {{ Form::label('document_list_document', 'Select Document:') }}
            </div>
            <div class="col-sm-5">
               @if( isset($document) )
              
               {{ Form::file(null, [ 'required' => 'required']) }}
               @else
               {{ Form::file(null, ['required' => 'required']) }}
               @endif
            </div>
         </div>
      </div>
   </div>    
</div>
<div class="box box-info  create-edit-cancel-btn">
   @if( isset($document) )
   {{ Form::submit('Edit', ['class' => 'btn btn-primary edit-create-btn']) }}
   @else
   {{ Form::submit('Create', ['class' => 'btn btn-primary edit-create-btn']) }}
   @endif
   <a href="{{route("admin.document-listing.index")}}" class="btn btn-primary cancel-btn">Cancel</a>
</div>
{{ Form::close() }}    

@endsection

@section('after-scripts')

<script>
  
</script>
@endsection



