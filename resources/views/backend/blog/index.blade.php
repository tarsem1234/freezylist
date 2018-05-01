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
         <table id="roles-table" class="table table-condensed table-hover">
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

                  <td><img src="/storage/{{ $blog->image }}" class="img-responsive"></td>
                  <td>{{ $blog->title }}</td>
                  <td>{{ $blog->description }}</td>
                  <td>
                     <button data-id='{{ $blog->id }}' class="btn btn-primary edit-icon-btn">
                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                     </button>
                     <button data-id='{{ $blog->id }}' class="btn btn-danger delete-icon-btn">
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
      $('#roles-table').DataTable({
         dom: 'lfrtip',
         autoWidth: false,
         language: {
            search: "",
            searchPlaceholder: "Search"
         },
      });

      $('.edit-icon-btn').click(function () {
         var blogId = $(this).attr("data-id");
         window.location.href = "blogs/" + blogId  +"/edit";

//         editBlog(blogId);

      });

//      function  editBlog(blogId) {
//
//         $.ajax({
//            url: "/admin/blogs/" + blogId,
//            type: "POST",
//            data: {'_method': 'get'},
//         }).done(function (data) {
//
//            window.location.href = "blogs/" + blogId;
//         });
//      }

      $('.delete-icon-btn').click(function () {
         var blogId = $(this).attr("data-id");
         deleteBlog(blogId);
      });

      function  deleteBlog(blogId) {
         swal({
            title: "Are you sure?",
            text: "Are you sure that you want to delete this?",
            type: "warning",
            showCancelButton: true,
            showLoaderOnConfirm: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ec6c62"
         }, function () {
            $.ajax({
               url: "/admin/blogs/" + blogId,
               type: "POST",
               data: {'_method': 'delete'},
            }).done(function (data) {
               location.reload();
            })
                    .error(function (data) {
                       swal("Oops", "We couldn't connect to the server!", "error");
                    });
         });
      }

   });

</script>
@endsection
