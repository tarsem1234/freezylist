
@extends('backend.layouts.app')

@section('page-header')
<h1>
        {{ app_name() }}
        <small>{{ trans('strings.backend.dashboard.title') }}</small>
    </h1>
    <div class="row">

        <div class="col-md-8 col-md-offset-2">

            <div class="panel panel-default">
                <div class="panel-heading">{{ 'Add Blog' }}</div>

                <div class="panel-body">

                    {{ Form::open(['route' => 'admin.blogs.store', 'class' => 'form-horizontal','files' => 'true']) }}

                    <div class="form-group">
                        {{ Form::label('blog_title', 'Blog Title',
                        ['class' => 'col-md-4 control-label']) }}
                        <div class="col-md-6">
                            {{ Form::text('blog_title', null,
                            ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required', 'autofocus' => 'autofocus']) }}
                        </div><!--col-md-6-->
                    </div><!--form-group-->

                    <div class="form-group">
                        {{ Form::label('blog_description', 'Blog Description',
                        ['class' => 'col-md-4 control-label']) }}
                        <div class="col-md-6">
                            {{ Form::text('blog_description', null,
                            ['class' => 'form-control', 'maxlength' => '191', 'required' => 'required']) }}
                        </div><!--col-md-6-->
                    </div><!--form-group-->

                    <div class="form-group">
                        {{ Form::label('blog_content', 'Blog Content', ['class' => 'col-md-4 control-label']) }}
                        <div class="col-md-6">
                            {{ Form::text('blog_content', null, ['class' => 'form-control',  'required' => 'required']) }}
                        </div><!--col-md-6-->
                    </div><!--form-group-->
                    
                    <div class="form-group">
                        {{ Form::label('blog_image', 'Blog Image', ['class' => 'col-md-4 control-label']) }}
                        <div class="col-md-6">
                            {{ Form::file('blog_image', null, ['class' => 'form-control',  'required' => 'required']) }}
                        </div><!--col-md-6-->
                    </div><!--form-group-->

                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-4">
                            {{ Form::submit('Add', ['class' => 'btn btn-primary']) }}
                        </div><!--col-md-6-->
                    </div><!--form-group-->

                    {{ Form::close() }}

                </div><!-- panel body -->

            </div><!-- panel -->

        </div><!-- col-md-8 -->

    </div><!-- row -->
    @endsection

