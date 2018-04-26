@extends ('backend.layouts.app')

@section ('title', trans('labels.backend.access.roles.management'))

@section('after-styles')
    {{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection

@section('page-header')
    <h1>{{ trans('labels.backend.access.roles.management') }}</h1>
@endsection

@section('content')
    <div class="box box-success">

        <div class="box-body">
            <div class="table-responsive">
                <table id="blogs-table" class="table table-condensed table-hover">
                    <thead>
                        <tr>
                            <th>{{ 'id' }}</th>
                            <th>{{ 'Blog Title' }}</th>
                            <th>{{ 'Blog slug' }}</th>
                            <th>{{ 'Blog Description' }}</th>
                            <th>{{ 'Blog Content' }}</th>
                            <th>{{ 'Blog Image' }}</th>
                            <th>{{ 'Actions' }}</th>
                        </tr>
                    </thead>
                </table>
            </div><!--table-responsive-->
        </div><!-- /.box-body -->
        
         <div class="box-body">
            <div class="table-responsive">
                <table id="blogs-table" class="table table-condensed table-hover">
                    @foreach($blogs as $blog)
                    <thead>
                        <tr>
                            <th>{{ $blog->id }}</th>
                            <th>{{ $blog->title }}</th>
                            <th>{{ $blog->slug }}</th>
                            <th>{{ $blog->description }}</th>
                            <th>{{ $blog->content }}</th>
                             <th><img width="30%" class="img-circle" src="{{ URL::asset('storage/images'.$blog->image) }}"></th>
                            <th>{{ 'edit' }}</th>
                        </tr>
                    </thead>
                    @endforeach
                </table>
            </div><!--table-responsive-->
        </div><!-- /.box-body -->
    </div><!--box-->

    
@endsection




