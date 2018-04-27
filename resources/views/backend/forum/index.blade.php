<?php dump($forums); ?>

@extends ('backend.layouts.app')

@section ('title', ('Forum'))

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
<h1>Forum</h1>
@endsection

@section('content')
<div class="box box-success">
   <div class="box-header with-border"> 
      <h3 class="box-title">Forum</h3>

      <div class="box-tools pull-right">

      </div> 
   </div>

   <div class="box-body">
      <div class="table-responsive">
         <table id="roles-table" class="table table-condensed table-hover">
            <thead>
               <tr>
                  <th>#</th>
                  <th>Topic</th>
                  <th>Topic Detail</th>
<!--                  <th>From</th>-->
                  <th>Views</th>
<!--                  <th>Replies</th>-->
                  <th>Action</th>

               </tr>
            </thead>
            @foreach($forums as $forum)
            <tbody>

               <tr>
                  <td>{{ $forum->id }}</td>

                  <td>{{ $forum->topic }}</td>
                  <td>{{ $forum->detail }}</td>
                  <td>{{ $forum->views }}</td>
                  <td>
                     <button class="btn btn-primary edit-icon-btn">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                     </button>
                     <button class="btn btn-danger delete-icon-btn">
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
      $('#roles-table').DataTable();



      $('.delete-icon-btn').click(function () {
         var memberId = $(this).attr("data-member-id");
         deleteMember(memberId);
      });

      function deleteMember(memberId) {
         swal({
            title: "Are you sure?",
            text: "Are you sure that you want to delete this member?",
            type: "warning",
            showCancelButton: true,
            showLoaderOnConfirm: true,
            closeOnConfirm: false,
            confirmButtonText: "Yes, delete it!",
            confirmButtonColor: "#ec6c62"
         }, function () {
            $.ajax({
               url: "/members/" + memberId + "/archive",
               type: "POST"
            })
                    .done(function (data) {
                       swal({
                          title: "Deleted",
                          text: "Member has been successfully deleted",
                          type: "success"
                       }, function () {
                          location.reload();
                       });
                    })
                    .error(function (data) {
                       swal("Oops", "We couldn't connect to the server!", "error");
                    });
         });
      }

   });
</script>
@endsection
