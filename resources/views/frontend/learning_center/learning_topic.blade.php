@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<style>
    .list-heading {
        text-align: center;
        border-bottom: 2px solid #f5f5f5;
        font-weight: 600;
    }
    ul.session li {
        float: left;
        width: 30%;
    }
    #session-table th {
        border-bottom: 5px solid #f5f5f5;
        text-align: center;
        font-size: 24px;
    }

</style>
<div class = "row" style="padding: 20px;">
    <h4 id = "wlcm">Good Choice, {{ $category->category }}</h4>
    <hr style="height: 5px; background-color: gray;width: 100%;">

    <h4>{{ $category->category }}</h4>

    <h4 style="text-align: center;">Learning Topics</h4>

    <hr style="height: 5px; background-color: gray;width: 100%;">
    <ul class="topics" style="width: 100%; float: left;">
        @if(isset($categories))
        @foreach($categories as $allCategory)
        <li style="float: left; margin-right: 26px;">
            <a class="btn btn-primary " href="{{ route('frontend.learning.topic',$allCategory->id) }}">{{  $allCategory->category }}</a>
        </li>
        @endforeach
        @endif
    </ul>
    <hr style="height: 5px; background-color: gray;width: 100%;">
    <h4 class="pull-right">{{ $category->category }}</h4>
    <hr style="height: 5px; background-color: gray;width: 100%;">
    <table id="session-table" class="table table-condensed table-hover">
        <thead>
            <tr>
                <th>Session</th>
                <th>Description</th>
                <th>Points/Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sessions as $session)
            <tr>
                <td class="list-heading">{{ $session->name }}</td>
                <td class="list-heading"><a href="{{ route('frontend.learning.session',$session->id) }}" class="btn btn-xs btn-info">{{ strip_tags($session->description) }}</a></td>
                <td class="list-heading">+ 5 Pts / Completed</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <hr style="height: 5px; background-color: gray;width: 100%;">
</div>
@endsection

@section('after-scripts')
@if (config('access.captcha.registration'))
{!!Captcha::script()!!}
@endif
@endsection