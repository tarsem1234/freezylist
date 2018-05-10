@extends ('backend.layouts.app')

@section ('title', ('Dashboard'))

@section('page-header')
<h1>Dashboard</h1> 
@endsection

@section('content')
<div class="box box-success" id="dashboard">
   <div class="box-body">
      <div class="row all-panels-row">
         <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
            <div class="panel panel-primary">
               <div class="panel-heading">
                  <div class="row">
                     <div class="col-xs-3">
                        <i class="fa fa-user fa-5x"></i>
                     </div>
                     <div class="col-xs-9 text-right">
                        <div class="huge">8</div>
                        <div>Total User</div>
                     </div>
                  </div>
               </div>
               <a href="#">
                  <div class="panel-footer">
                     <span class="pull-left">View Details</span>
                     <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                     <div class="clearfix"></div>
                  </div>
               </a>
            </div>
         </div>
         <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
            <div class="panel panel-green">
               <div class="panel-heading">
                  <div class="row">
                     <div class="col-xs-3">
                        <i class="fa fa-users fa-5x"></i>
                     </div>
                     <div class="col-xs-9 text-right">
                        <div class="huge">2</div>
                        <div>Total Business User</div>
                     </div>
                  </div>
               </div>
               <a href="#">
                  <div class="panel-footer">
                     <span class="pull-left">View Details</span>
                     <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                     <div class="clearfix"></div>
                  </div>
               </a>
            </div>
         </div>

         <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
            <div class="panel panel-yellow">
               <div class="panel-heading">
                  <div class="row">
                     <div class="col-xs-3">
                        <i class="glyphicon glyphicon-home fa-5x"></i>
                     </div>
                     <div class="col-xs-9 text-right">
                        <div class="huge">0</div>
                        <div>Total Rent Listing</div>
                     </div>
                  </div>
               </div>
               <a href="#">
                  <div class="panel-footer">
                     <span class="pull-left">View Details</span>
                     <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                     <div class="clearfix"></div>
                  </div>
               </a>
            </div>
         </div>
         <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
            <div class="panel panel-red">
               <div class="panel-heading">
                  <div class="row">
                     <div class="col-xs-3">
                        <i class="fa fa-home fa-5x"></i>
                     </div>
                     <div class="col-xs-9 text-right">
                        <div class="huge">3</div>
                        <div>Total Sale Listing</div>
                     </div>
                  </div>
               </div>
               <a href="#">
                  <div class="panel-footer">
                     <span class="pull-left">View Details</span>
                     <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                     <div class="clearfix"></div>
                  </div>
               </a>
            </div>
         </div>
         <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
            <div class="panel panel-purple">
               <div class="panel-heading">
                  <div class="row">
                     <div class="col-xs-3">
                        <i class="fa fa-spotify fa-5x"></i>
                     </div>
                     <div class="col-xs-9 text-right">
                        <div class="huge">1</div>
                        <div>Total Vacational Listing</div>
                     </div>
                  </div>
               </div>
               <a href="#">
                  <div class="panel-footer">
                     <span class="pull-left">View Details</span>
                     <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                     <div class="clearfix"></div>
                  </div>
               </a>
            </div>
         </div>
         <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
            <div class="panel panel-darkturquoise">
               <div class="panel-heading">
                  <div class="row">
                     <div class="col-xs-3">
                        <i class="fa fa-ban fa-5x"></i>
                     </div>
                     <div class="col-xs-9 text-right">
                        <div class="huge">0</div>
                        <div>Total Block User</div>
                     </div>
                  </div>
               </div>
               <a href="#" >
                  <div class="panel-footer">
                     <span class="pull-left">View Details</span>
                     <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                     <div class="clearfix"></div>
                  </div>
               </a>
            </div>
         </div>
      </div>
   </div>  
</div>

@endsection

@section('after-scripts')
<script>

</script>
@endsection

