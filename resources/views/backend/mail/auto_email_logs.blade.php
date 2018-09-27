@extends ('backend.layouts.app')
@section ('title', ('Auto Email Logs'))
@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/jquery.datetimepicker.min.css" />
@endsection
@section('page-header')
<h1>Auto Email Logs </h1> 
@endsection 
@section('content')
<div id="del-success-msg" class="alert alert-success"></div>
<div class="box box-success">
    <div class="box-body" class="top"> 
        <div class="form-group">
            <div class="col-sm-4">
                <h5> From: </h5> 
                <input type="text" class="form-control" id="datetimepicker" class="form-control" placeholder="Pick Date"> 
            </div> 
            <div class="col-sm-4">
                <h5> To: </h5>
                <input type="text" class="form-control" id="todate" class="form-control" placeholder="Pick Date">                               
            </div>
            <div class="col-sm-4">  
                <h5> Download: </h5> 
                <a href="#" class="btn btn-success" id="range_download">Download By Range</a>
            </div>
        </div>        
            <div class="col-sm-12">                        
                <div class="button"> 
                    <a href="#" target="_blank" class="btn btn-info download_bttns">Download All Logs</a>
                </div>                                 
            </div>     
    </div> 
</div>
@endsection
{{ Html::script("https://code.jquery.com/jquery-2.2.4.min.js") }}    
@section('after-scripts') 
{{ Html::script("https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js") }} 
{{ Html::script("https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/build/jquery.datetimepicker.full.min.js") }}
{{ Html::script("http://cdn.craig.is/js/rainbow-custom.min.js") }} 
{{ Html::script("https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.17.0/jquery.validate.min.js") }}
<script type="text/javascript">
    $(document).ready(function() {
        $('#datetimepicker').datetimepicker(); 
       $('#todate').datetimepicker(); 
    }); 
</script> 
@endsection


