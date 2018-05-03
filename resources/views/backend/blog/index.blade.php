@extends ('backend.layouts.app')

@section ('title', ('Blog'))

@section('after-styles')   
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Blog Management</h1> 
@endsection

@section('content')
<div class="box box-success" id="blog-index">
   <div class="box-header with-border"> 
      <h3 class="box-title">All Blogs</h3>

      <div class="box-tools pull-right">
         <a href="blogs/create" class="btn btn-primary btn-xs">Add Blog</a>
      </div>  
   </div>

   <div class="box-body">
      <div class="table-responsive">
         <table id="blog-table" class="table table-condensed table-hover">
            <thead>
               <tr>
                  <th>#</th>
                  <th>Image</th>
                  <th>Title</th>
                  <th>Description</th>
                  <th>Actions</th>
               </tr>
            </thead>
            @foreach($blogs as $blog)
            <tbody>

               <tr>
                  <td>{{ $blog->id }}</td>

                  <td><img src="{{ asset('storage'.'/'. $blog->image )}}" class="img-responsive"></td>
                  <td>{{ $blog->title }}</td>
                  <td>{{ $blog->description }}</td>
                  <td>
                     <button data-id='{{ $blog->id }}' class="btn btn-xs btn-primary edit-icon-btn">
                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                     </button>
                     <button data-id='{{ $blog->id }}' class="btn btn-xs btn-danger delete-icon-btn">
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
{{ Html::script("https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.9.2/adapters/jquery.js") }}
{{ Html::script("js/backend/plugin/datatables/dataTables-extend.js") }}

<script>
   $(function () {
      var table = $('#blog-table').DataTable({
         dom: 'lfrtip',
         processing: false,
//         serverSide: true,
         autoWidth: false,
//         searchable: false,
//         sortable: false,  
//       ajax: {
//                    url: '{{ route("admin.access.role.get") }}',
//                    type: 'post',
//                    error: function (xhr, err) {
//                        if (err === 'parsererror')
//                            location.reload();
//                    }
//                },
//                columns: [
//                    {data: 'name', name: '{{config('access.roles_table')}}.name'},
//                    {data: 'permissions', name: '{{config('access.permissions_table')}}.display_name', sortable: false},
//                    {data: 'users', name: 'users', searchable: false},
//                    {data: 'sort', name: '{{config('access.roles_table')}}.sort'},
//                    {data: 'actions', name: 'actions', searchable: false, sortable: false}
//                ],
//                order: [[3, "asc"]]
         language: {
            search: "",
            searchPlaceholder: "Search"
         }
//             $('.input-sm').on('keyup', function () {
//   table.search(this.value).draw();
//   });        

      });
      $('.edit-icon-btn').click(function () {
         var blogId = $(this).attr("data-id");
         window.location.href = "blogs/" + blogId + "/edit";
      });
      $('.delete-icon-btn').click(function () {
         var blogId = $(this).attr("data-id");
         deleteBlog(blogId);
      });
      function  deleteBlog(blogId) {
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
               url: "{{ url('/admin/blogs/' ) }}" + "/" + blogId,
//               url: "{{ route('admin.blogs.destroy',".blogId.") }}",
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
