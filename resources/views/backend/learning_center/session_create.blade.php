@extends('backend.layouts.app')

@if( isset($session) )
@section ('title', ('Edit Session'))
@else
@section ('title', ('Create Session'))
@endif

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection


@section('page-header')
<h1>Add New Session for {{ $category->category }}</h1>
@endsection


@section('content')
<div class="box box-success" id="edit-add-pages">
    <div class="box-header with-border">
        @if( isset($session) )
        <h3 class="box-title">Edit Session</h3>
        @else
        <h3 class="box-title">Create Session</h3>
        @endif
        <div class="box-tools pull-right">

        </div>
    </div>

    <div class="box-body">
        <div class="container">
            @if( isset($session) )
            {{ Form::model($session,['url' => route('admin.session.update', $session['id']) ,'method' => 'PUT','class' => 'form-horizontal','files' => 'true']) }}
            @else
            {{ Form::open(['route' => 'admin.sessions.store' ,'method' => 'POST','class' => 'form-horizontal','files' => 'true']) }}
            @endif
        </div>
        <div class="row form-group">
            <div class="col-sm-2">
                {{ Form::label('name', 'Name:') }}
            </div>
            <div class="col-sm-5">
                {{ Form::text('name', null,  ['class' => 'form-control title-input', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Session Name']) }}
            </div>
        </div>
        <div class="row form-group">
            <div class="col-sm-2">
                {{ Form::label('description', 'Description:') }}
            </div>
            <div class="col-sm-5">
                {{ Form::textarea('description',null,['id' => 'ckeditor' ,'class' => 'form-control textarea', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Session Description']) }}
            </div>
        </div>
        <div class="row form-group">
            <div class="col-sm-2">
                {{ Form::label('points', 'Session Name:') }}
            </div>
            <div class="col-sm-5">
                {{ Form::number('points', null,  ['class' => 'form-control title-input', 'maxlength' => '191', 'required' => 'required', 'placeholder' => 'Session Points']) }}
            </div>
        </div>
        <table class="col-sm-12" id="main_table" border="1" cellpadding="5">
            <thead>
                <tr>
                    <td>Question</td>
                    <td>Type</td>
                    <td>Options(Mark correct answer)</td>
                    <td>Actions</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><textarea rows="3" name="session_question[0]" required="true"></textarea></td>
                    <td>
                        <select name="session_question_type[0]" class="checkbox_or_radio">
                            <option value="1">Radio</option>
                            <option value="2">Checkbox</option>
                        </select>
                    </td>
                    <td class="answer_option">
                        <br>
                        <div class="more_answer_option">
                            <p>
                                <input name="session_question_option[0][0]" type="text" required="true">
                                <input type="radio" name="correct_answer[0][0]" value="0">
                                <button type="button" class="btn btn-warning delete_option" title="delete"><i class=" fa fa-trash-o"></i></button>
                            </p>
                        </div>
                        <br>
                        <button type="button" class="btn btn-info add_more_options" data-type="radio" data-question_number="0" data-option_number="0" title="addoption">Add More Options</button>
                        <br><br>
                    </td>
                    <td><button type="button" class="btn btn-warning delete_question" title="delete">Delete Question</button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4"><button type="button" class="btn btn-info add_more_questions" data-question_number="0" title="add">Add More Questions</button></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="box box-info  create-edit-cancel-btn">
    @if( isset($session) )
    {{ Form::submit('Edit', ['class' => 'btn btn-primary edit-create-btn']) }}
    @else
    {{ Form::submit('Create', ['class' => 'btn btn-primary edit-create-btn']) }}
    @endif
    <a href="{{route("admin.sessions.index")}}" class="btn btn-primary cancel-btn">Cancel</a>
</div>
{{ Form::close() }}

@endsection

@section('after-scripts')
{{ Html::script("https://cdn.ckeditor.com/4.9.2/standard/ckeditor.js") }}
<script>
    $(function () {
      CKEDITOR.replace('ckeditor');
   });
</script>
@endsection