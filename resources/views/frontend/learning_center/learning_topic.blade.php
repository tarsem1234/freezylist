@extends('frontend.layouts.app')

@section('title', app_name() . ' | Learning Center')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
<style>#mysigner{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="row">
                        <div class="profile right-dashboard-div-text">
                            <div class="row">  
                                <div class="col-md-12 no-padding">
                                    <h4 class="pull-left">Good Choice, {{$category->category}}</h4>    
                                </div>
                            </div>
                            <hr class="lc_hr" />
                            <div class="col-sm-12">
                                <div class="l-descr">{!! $category->description !!}</div>
                                <h4 id="l-topics">Learning Topics</h4>
                            </div>
                            <hr class="lc_hr" />
                            <div class="col-sm-12">
                                <ul class="l_topics btns-green-blue">
                                    @if(isset($categories))
                                    @foreach($categories as $cat)
                                    <li class="{{$cat->id===$category->id ? 'active': ''}}">
                                        <a class="btn btn-blue" href="{{ route('frontend.learning.topic',$cat->id) }}">
                                            {{ $cat->category }}
                                        </a>
                                    </li>
                                    @endforeach
                                    @endif
                                </ul>
                            </div>
                            <hr class="lc_hr" />
                            <div class="col-sm-12">
                                <h4 class="pull-right category_heading">{{$category->category}}</h4>    
                            </div>
                            <hr class="lc_hr" />

                            <div class="col-sm-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Session</th>
                                            <th>Description</th>
                                            <th>Points/Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sessions as $session)
                                        <tr>
                                            <td class="list-heading">{{ $session->name }}</td>
                                            <td class="list-heading">
                                                <a href="{{ route('frontend.learning.session',$session->id) }}" class="btn btn-xs btn-info">
                                                    {{ strip_tags(substr($session->description,0,25)) }}..
                                                </a>
                                            </td>
                                            @if(auth()->user()->lerning_points()->where('category_session_id', $session->id)->get()->count() == 0)
                                            <td class="list-heading">+{{ $session->points }}/New</td>
                                            @else 
                                            <td class="list-heading">+{{ config('lc_config.next_attempt_points') }}/Completed</td>
                                            @endif
                                        </tr>
                                        @empty
                                        <tr><td colspan="3">No Sessions Available</td></tr>
                                        @endforelse
                                    </tbody>

                                </table> 
                            </div>
                            <hr class="lc_hr" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('after-scripts')
@if (config('access.captcha.registration'))
{!!Captcha::script()!!}
@endif
@endsection