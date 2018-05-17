@extends ('backend.layouts.app')
@section ('title', ('Rent List'))
@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Rent List Management</h1>
@endsection

@section('content')
<div class="box box-success">
   <div class="box-header with-border"> 
      <h3 class="box-title">All Rent List</h3>
      <div class="box-tools pull-right">

      </div> 
   </div>

   <div class="box-body">
      <div class="table-responsive">
         <table id="rent-list-table" class="table table-condensed table-hover">
            <thead>
               <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Description</th>
                  <th>Address</th>
                  <th>City</th>
                  <th>Rent Price</th>
                  <th class="actions">Actions</th>
               </tr>
            </thead>
            <tbody>
               @foreach($rents as $index=>$rent)
               <tr>
                  <td>{{ $index+1 }}</td>
                  <td>{{ $rent->name }}</td>
                  <td>{{ $rent->architechture->describe_your_home }}</td>
                  <td>{{ $rent->street_address }}</td>
                  <td>{{ $rent->city_id }}</td>
                  <td>{{ $rent->price }}</td>
                  <td>
                     <button class="btn btn-primary btn-xs view-icon-btn">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                     </button>
                     <button data-id='{{ $rent->id }}' class="btn btn-danger btn-xs delete-icon-btn">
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
      $('#rent-list-table').DataTable({
         dom: 'lfrtip',
         autoWidth: true,
         language: {
            search: "",
            searchPlaceholder: "Search"
         },
      });

      $(".actions").removeClass("sorting");

      $('.delete-icon-btn').click(function () {
         var rentListId = $(this).attr("data-id");
         deleteRentList(rentListId);
      });
      function deleteRentList(rentListId) {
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
               url: "{{ url('/admin/rent/' ) }}" + "/" + rentListId,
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
