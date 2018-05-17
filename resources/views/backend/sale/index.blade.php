@extends ('backend.layouts.app')
@section ('title', ('Sale List'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Sale List Management</h1>
@endsection 

@section('content')
<div class="box box-success">
   <div class="box-header with-border"> 
      <h3 class="box-title">All Sale List</h3>
      <div class="box-tools pull-right">

      </div> 
   </div>
   <div class="box-body">
      <div class="table-responsive">
         <table id="sale-list-table" class="table table-condensed table-hover">
            <thead>
               <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Description</th>
                  <th>Address</th>
                  <th>City</th>
                  <th>Sale Price</th>
                  <th class="actions">Actions</th>
               </tr>
            </thead>
            <tbody>
               @foreach($sales as $index=>$sale)
               <tr>
                  <td>{{ $index+1 }}</td>
                  <td>{{ $sale->name }}</td>
                  <td>{{ $sale->architechture->describe_your_home }}</td>
                  <td>{{ $sale->street_address }}</td>
                  <td>{{ $sale->city_id }}</td>
                  <td>{{ $sale->price }}</td>
                  <td>
                     <button class="btn btn-primary btn-xs view-icon-btn">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                     </button>
                     <button data-id='{{ $sale->id }}' class="btn btn-danger btn-xs delete-icon-btn">
                        <i class="fa fa-trash-o" aria-hidden="true"></i>
                     </button>
                  </td>
               </tr>
               @endforeach 
            </tbody>

         </table>
      </div>
   </div>
</div>


@endsection

@section('after-scripts')
{{ Html::script("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.js") }}
{{ Html::script("js/backend/plugin/datatables/dataTables-extend.js") }}

<script>
   $(function () {
      $('#sale-list-table').DataTable({
         dom: 'lfrtip',
         autoWidth: false,
         language: {
            search: "",
            searchPlaceholder: "Search"
         },
      });

      $(".actions").removeClass("sorting");

      $('.delete-icon-btn').click(function () {
         var saleListId = $(this).attr("data-id");
         deleteSaleList(saleListId);
      });
      function deleteSaleList(saleListId) {
         swal({
            title: "",
            text: "Are you sure that you want to delete this?",
            type: "warning",
            showCancelButton: true,
            showLoaderOnConfirm: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ec6c62"
         }, function () {
            $.ajax({
               type: 'POST',
               dataType: 'json',
               data: {
                  _method: 'DELETE'
               },
               url: "{{ url('/admin/sale/' ) }}" + "/" + saleListId,
               success: function (data) {
                  alert(data);
               }
            }).error(function (data) {
               swal("Oops", "We couldn't connect to the server!", "error");
            });
         });
      }
   });
</script>
@endsection
