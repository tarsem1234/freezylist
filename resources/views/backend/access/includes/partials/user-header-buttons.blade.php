<?php
if (isset($businessUsers)) {
   $titles['all'] = 'All Buisness Users';
   $titles['create'] = 'Create Buisness Users';
   $titles['deactivated'] = 'Deactivated Buisness Users';
   $titles['deleted'] = 'Deleted Buisness Users';
} elseif (isset($adminUsers)) {
   $titles['all'] = 'All Admin Users';
   $titles['create'] = 'Create Admin Users';
   $titles['deactivated'] = 'Deactivated Admin Users';
   $titles['deleted'] = 'Deleted Admin Users';
} else {
   $titles['all'] = 'All Users';
   $titles['create'] = 'Create Users';
   $titles['deactivated'] = 'Deactivated  Users';
   $titles['deleted'] = 'Deleted Buisness Users';
}
$user = 'all User';
?>

<div class="pull-right mb-10 hidden-sm hidden-xs">
   {{ link_to_route('admin.access.user.index', $titles['all'], [], ['class' => 'btn btn-primary btn-xs']) }}
   {{ link_to_route('admin.access.user.create', $titles['create'], [], ['class' => 'btn btn-success btn-xs']) }}
   {{ link_to_route('admin.access.user.deactivated', $titles['deactivated'], [], ['class' => 'btn btn-warning btn-xs']) }}
   {{ link_to_route('admin.access.user.deleted',  $titles['deleted'], [], ['class' => 'btn btn-danger btn-xs']) }}
</div><!--pull right-->

<div class="pull-right mb-10 hidden-lg hidden-md">
   <div class="btn-group">
      <button type="button" class="btn btn-primary btn-xs dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
         {{ trans('menus.backend.access.users.main') }} <span class="caret"></span>
      </button>

      <ul class="dropdown-menu" role="menu">
         <li>{{ link_to_route('admin.access.user.index', trans('menus.backend.access.users.all')) }}</li>
         <li>{{ link_to_route('admin.access.user.create', trans('menus.backend.access.users.create')) }}</li>
         <li class="divider"></li>
         <li>{{ link_to_route('admin.access.user.deactivated', trans('menus.backend.access.users.deactivated')) }}</li>
         <li>{{ link_to_route('admin.access.user.deleted', trans('menus.backend.access.users.deleted')) }}</li>
      </ul>
   </div><!--btn group-->
</div><!--pull right-->

<div class="clearfix"></div>