@extends ('backend.layouts.app')
@section ('title', ('Vacational List'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Vacational List Management</h1>
@endsection

@section('content')
<div class="box box-success">
   <div class="box-header with-border"> 
      <h3 class="box-title">All Vacational List</h3>
      <div class="box-tools pull-right">

      </div> 
   </div>
   <div class="box-body">
      <div class="table-responsive">
         <table id="vacational-list-table" class="table table-condensed table-hover">
            <thead>
               <tr>
                  <th>#</th>
                  <th>Resort Name</th>
                  <th>Ownership Type</th>
                  <th>Variable</th>
                  <th>Price</th>
                  <th>Available Weeks</th>
                  <th class="actions">Actions</th>
               </tr>
            </thead>

            <tbody>
               @foreach($vacations as $index=>$vacation)
               <tr>
                  <td>{{ $index+1 }}</td>
                  <td>{{ $vacation->property_name }}</td>
                  <td>{{ $vacation->property_type }}</td>
                  <td>{{ $vacation->variable }}</td>
                  <td>{{ $vacation->price }}</td>
                  <td>{{ $vacation->exchange_timeshare }}</td>
                  <td>
                     <button class="btn btn-primary btn-xs view-icon-btn">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                     </button>
                     <button data-id='{{ $vacation->id }}' class="btn btn-danger btn-xs delete-icon-btn">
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
      $('#vacational-list-table').DataTable({
         dom: 'lfrtip',
         autoWidth: false,
         language: {
            search: "",
            searchPlaceholder: "Search"
         },
      });

      $(".actions").removeClass("sorting");

      $('.delete-icon-btn').click(function () {
         var vacationalListId = $(this).attr("data-id");
         deleteVacationalList(vacationalListId);
      });
      function  deleteVacationalList(vacationalListId) {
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
               url: "{{ url('/admin/vacation/' ) }}" + "/" + vacationalListId,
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
