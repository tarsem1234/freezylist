@extends('frontend.layouts.app')
@section ('title', ('Replies'))
@section('after-styles')
{{ Html::style(mix('css/profile-edit.css')) }}
@section('content')
{{-- dd($user->toArray()) --}}

<div class="register-page reply">
    <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-default">
                <div class="user-div"style="text-align: left;">
                    <h1 style="color: #25bbe2;">{{$forum->topic}}</h1>
                    <p>{{$forum->detail}}</p>
                    @if($forum->user->user_profile)
                    <h5>By: {{$forum->user->user_profile->full_name}}</h5>
                    @endif
                    @if($forum->user->business_profile)
                    <h4>By: {{$forum->user->user_profile->full_name}}</h4>
                    @endif
                    <time class="comment__time">{{date("d F Y", strtotime($forum->created_at))}}</time>

                </div>
                <?php if ($forum->replies->count()) { ?>
                    <div class="reply-text">Total Reply : {{$forum->replies->count()}}</div>
                    @foreach($forum->replies as $reply)
                    <div class="depth-1 comment">
                        <div class="comment__avatar">
                            <img class="avatar img-circle" style="width: 90px; height: 90px;" src="{{asset("storage/".$reply->user->image)}}" alt="">
                        </div>
                        <div class="comment__content">
                            <div class="comment__info">
                                @if($forum->user->user_profile)
                                <h4>{{$reply->user->user_profile->full_name}}</h4>
                                @endif
                                @if($forum->user->business_profile)
                                <h4>{{$reply->user->business_profile->company_name}}</h4>
                                @endif
                                <div class="comment__meta">
                                    <time class="comment__time">{{date("d F Y", strtotime($reply->created_at))}}</time>
                                </div>
                            </div>

                            <div class="comment__text">
                                <p>{{$reply->reply}}</p>
                            </div>
                        </div>
                    </div> <!-- end comment level 1 -->
                    @endforeach
                <?php } else { ?>
                    <h4>No Replies.</h4>
                <?php } ?>
                @if(Auth::check())
                <div class="panel-heading"><span class="black-text">Leave</span> Reply</div>
                <div class="panel-body">

                    <div id="form_text_main">
                        <div class="col-md-12">
                            {{ Form::open(['route' => ['frontend.saveForumReply'], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                            <div class="form-group">
                                <label for="" class=" control-label">Your Answer</label>
                                <div class="">
                                    <textarea name="forum_reply" class="form-control textarea-height"></textarea>
                                    <input type="hidden" name="forum_id" value="{{$forum->id}}">
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <div class="text-center">
                                        <button type="submit" class="btn submit" data-dismiss="modal">submit</button>
                                        <button type="button" class="btn reset" data-dismiss="modal">Reset</button>
                                    </div>
                                </div><!--col-md-12-->
                            </div><!--form-group-->

                            {{Form::close()}}
                        </div><!-- panel body -->
                    </div><!-- panel -->
                </div><!-- col-md-12 -->
                @endif
            </div><!-- con-md-12 -->
        </div><!-- row -->
    </div>
</div>
@endsection

@section('after-scripts')
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection