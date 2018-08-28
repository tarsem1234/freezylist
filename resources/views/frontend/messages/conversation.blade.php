@extends('frontend.layouts.app')
@section('title', app_name() . ' | Conversation')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}  
<style>#messages{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view  conversation-page">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text" id="vueEl">
                        <div class="row">  
                            <div class="col-md-12">
                                                    <h4>Conversation with {{$fromUser->full_name}}</h4>
                                {{Form::open(['route' => ['frontend.messages.conversation', encrypt($fromUser->id)]])}}
                                <div class="panel panel-default chat-widget">
<!--                                    <div class="panel-heading">
                                        <h3 class="panel-title"><i class="fa fa-comments"></i> </h3>
                                    </div>-->
                                    <div class="panel-body scrollbar" id="scrollbar"> 
                                        @forelse($messages as $message)
                                        <div 
                                            class="message {{$message->user_id === auth()->id() ? 'message-right' : ''}} {{$message->status==0 || $loop->last ? 'unread' : ''}}">
                                            <div class="avatar">
                                                <img class="img-circle avatar" alt="chat avatar" src="{{$message->fromUser->picture}}">
                                            </div>
                                            <div class="message-text-wrapper">
                                                <div class="message-text">
                                                    {{$message->message}}
                                                </div>
                                            </div>
                                            <p class="time-stamp"><i class="fa fa-check"></i>{{$message->created_at}}</p>
                                        </div>
                                        @php
                                        if($message->user_id != auth()->id()) {
                                        $message->status = 1;
                                        $message->save();
                                        }
                                        @endphp
                                        @empty 
                                        <div class="text text-success">Start conversation</div>
                                        @endforelse
                                    </div>
                                    <div class="panel-footer">
                                        <div class="input-group col-md-12">
                                            <textarea class="form-control" name="message" id="message" placeholder="Type A Message" required></textarea><span type="button" class="btn btn-info btn-lg icon-btn"><i class="fa fa-send"></i> </span>
                                        </div>
<!--                                        <div class="input-group text-center col-md-12">
                                            <button class="btn btn-default button btn-blue" type="submit" id="submit_chat_btn">Submit</button>
                                        </div>-->
                                    </div>
                                </div>
                                {{Form::close()}}
                                
                                <div class="scrollbar" id="style-6">
      <div class="force-overflow"></div>
    </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('after-scripts')
<script>
    $(function () {
        var $container = $(".chat-widget .panel-body");
        var $scrollTo = $('.chat-widget .panel-body .unread:first');
        $container.animate({scrollTop: $scrollTo.offset().top - $container.offset().top + $container.scrollTop(), scrollLeft: 0}, 0);
    });
    $(document).ready(function () {
          if (!$.browser.webkit) {
              $('.wrapper').html('<p>Sorry! Non webkit users. :(</p>');
          }
      });
</script>
@endsection