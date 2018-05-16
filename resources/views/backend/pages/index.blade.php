@extends ('backend.layouts.app')

@section ('title', ('Page'))

@section('after-styles')   
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Page Management</h1> 
@endsection

@section('content')
<div class="box box-success">
   <div class="box-header with-border"> 
      <h3 class="box-title">All Pages</h3>

      <div class="box-tools pull-right">
      </div>  
   </div>
   <div class="box-body">
      <div class="table-responsive">
         <table id="page-table" class="table table-condensed table-hover">
            <thead>
               <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th class="actions">Actions</th>
               </tr>
            </thead>
            @foreach($pages as $index=>$page)
            <tbody>
               <tr>
                  <td>{{ $index+1 }}</td>
                  <td>{{ $page->title }}</td>
                  <td>
                     <button data-id='{{ $page->id }}' class="btn btn-primary btn-xs view-icon-btn">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                     </button>
                     <button data-id='{{ $page->id }}' class="btn btn-xs btn-primary edit-icon-btn">
                        <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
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
      $('#page-table').DataTable({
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
         var pageId = $(this).attr("data-id");
         window.location.href = "pages/" + pageId + "/edit";
      });

   });


</script>
@endsection

