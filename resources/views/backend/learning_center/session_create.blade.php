@extends('backend.layouts.app')

@if( isset($categorySession) )
@section ('title', ('Edit Session'))
@else
@section ('title', ('Create Session'))
@endif

@section('after-styles')
{{ Html::style("https://cdn.datatables.net/v/bs/dt-1.10.15/datatables.min.css") }}
@endsection


@section('page-header')
@if( isset($categorySession) )
<h1>Edit Session</h1>
@else
<h1>Add New Session for {{ $category->category }}</h1>
@endif
@endsection


@section('content')
<div class="box box-success" id="edit-add-pages">
    <div class="box-header with-border">
        @if( isset($categorySession) )
        <h3 class="box-title">Edit Session</h3>
        @else
        <h3 class="box-title">Create Session</h3>
        @endif
        <div class="box-tools pull-right">

        </div>
    </div>

    <div class="box-body">
        <div class="container">
            @if( isset($categorySession) )
            {{ Form::model($categorySession,['url' => route('admin.sessions.update', $categorySession['id']) ,'method' => 'PUT','class' => 'form-horizontal','files' => 'true']) }}
            @else
            {{ Form::open(['route' => 'admin.sessions.store' ,'method' => 'POST','class' => 'form-horizontal','files' => 'true']) }}
            @endif
        </div>
        {{-- Form::hidden('category_id', $category->id) --}}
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
                    <td><textarea rows="3" name="questions[0][question]" required="true"></textarea></td>
                    <td>
                        <select name="questions[0][type]" class="checkbox_or_radio">
                            <option value="{{ config('constant.session_question_type.1') }}">Radio</option>
                            <option value="{{ config('constant.session_question_type.2') }}">Checkbox</option>
                        </select>
                    </td>
                    <td class="answer_option">
                        <br>
                        <div class="more_answer_option">
                            <p>
                                <input name="questions[0][options][0][title]" type="text" required="true">
                                <input type="radio" name="questions[0][options][0][correct_answer]" value="1">
                                <button type="button" class="btn btn-warning delete_option" title="delete"><i class=" fa fa-trash-o"></i></button>
                                <input name="questions[0][options][1][title]" type="text" required="true">
                                <input type="radio" name="questions[0][options][1][correct_answer]" value="1">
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
            <tbody>
                <tr>
                    <td><textarea rows="3" name="questions[1][question]" required="true"></textarea></td>
                    <td>
                        <select name="questions[1][type]" class="checkbox_or_radio">
                            <option value="{{ config('constant.session_question_type.1') }}">Radio</option>
                            <option value="{{ config('constant.session_question_type.2') }}">Checkbox</option>
                        </select>
                    </td>
                    <td class="answer_option">
                        <br>
                        <div class="more_answer_option">
                            <p>
                                <input name="questions[1][options][0][title]" type="text" required="true">
                                <input type="checkbox" name="questions[1][options][0][correct_answer]" value="1">
                                <button type="button" class="btn btn-warning delete_option" title="delete"><i class=" fa fa-trash-o"></i></button>
                                <input name="questions[1][options][1][title]" type="text" required="true">
                                <input type="checkbox" name="questions[1][options][1][correct_answer]" value="1">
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
    @if( isset($categorySession) )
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