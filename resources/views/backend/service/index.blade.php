@extends ('backend.layouts.app')

@section ('title', ('Service'))

@section('after-styles')   
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Service Management</h1> 
@endsection

@section('content')
<div class="box box-success">
   <div class="box-header with-border"> 
      <h3 class="box-title">All Services</h3>

      <div class="box-tools pull-right">
         <a href="services/create" class="btn btn-primary btn-xs">Add Service</a>
      </div>  
   </div>
   <div class="box-body">
      <div class="table-responsive">
         <table id="service-table" class="table table-condensed table-hover">
            <thead>
               <tr>
                  <th>#</th>
                  <th>Service</th>
                  <th class="actions">Actions</th>
               </tr>
            </thead>
            @foreach($services as $index=>$service)
            <tbody>
               <tr>
                  <td>{{ $index+1 }}</td>
                  <td>{{ $service->service }}</td>
                  <td>
                     <button data-id='{{ $service->id }}' class="btn btn-xs btn-primary edit-icon-btn">
                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                     </button>
                     <button data-id='{{ $service->id }}' class="btn btn-xs btn-danger delete-icon-btn">
                        <i class="fa fa-trash-o" aria-hidden="true"></i>
                     </button>
                  </td>
               </tr>
            </tbody>
            @endforeach 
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
      $('#service-table').DataTable({
         dom: 'lfrtip',
         processing: false,
//         serverSide: true,
         autoWidth: false,
         language: {
            search: "",
            searchPlaceholder: "Search"
         }
//             $('.input-sm').on('keyup', function () {
//   table.search(this.value).draw();
//   });        

      });
      setTimeout(function () {
         $('.alert-success').fadeOut('fast');
      }, 3000);
      $(".actions").removeClass("sorting");

      $('.edit-icon-btn').click(function () {
         var serviceId = $(this).attr("data-id");
         window.location.href = "services/" + serviceId + "/edit";
      });
      $('.delete-icon-btn').click(function () {
         var serviceId = $(this).attr("data-id");
         deleteService(serviceId);
      });
      function  deleteService(serviceId) {
         swal({
            title: '',
            text: "Are you sure that you want to delete this?",
            type: "warning",
            showCancelButton: true,
            className: "btn-danger",
            closeModal: true,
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
               url: "{{ url('/admin/services/' ) }}" + "/" + serviceId,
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

