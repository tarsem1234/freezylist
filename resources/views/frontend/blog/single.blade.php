@extends('frontend.layouts.app')
@section ('title', ('Blog-Single'))
@section('after-styles')
{{ Html::style(mix('css/blog-single.css')) }}
{{ Html::style(mix('css/profile-edit.css')) }}
@endsection 
@section('content')

<div class="contact-page blog-page blog-single-page">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">Blog</div>
                    </div><!--content-banner-->
                </div>
            </div><!--coi-12-->
        </div><!--row-->
    </div><!--content-wrapper-->
    <div class="blog-pics">
        <div class="container">
            <div class="row">                
                <div class="col-md-12"> 
                    <div class="">                        
                        <div class="blog-pic">
                            <div class="blog-pic-1"><img src="{{asset('storage'.'/'. $blog->image )}}"/></div>
                        </div><!--blog-pic-->
                        <div class="blog-text">
                            <h4>{{date("d F Y", strtotime($blog->created_at))}}</h4>
                            <h5>{{$blog->title}}</h5>
                            <p><?php echo $blog->content; ?></p>
                            <p>After going through the underwater issue ourselves, and using Owners.com with no success (and a mountain of paperwork...), we built a platform that addresses ALL the needs of real people, with common sense solutions.</p>
                            <div class="blog-button-div">                                  
                                <a class="member-button">Member Comments</a>
                                <?php if($blog->comments->count()){ ?>
                                @foreach($blog->comments as $comment)
<!--                                <div class="comment-box">
                                    @if($comment->user->user_profile)
                                    <h4>{{$comment->user->user_profile->full_name}}</h4>
                                    @elseif($comment->user->business_profile)
                                    <h4>{{$comment->user->business_profile->company_name}}</h4>
                                    @else
                                    <h4>{{$comment->user->full_name}}</h4>
                                    @endif
                                    <p>{{$comment->comment}}</p>
                                </div>-->
                            <div class="comment-page panel-box panel-default">
                                <div class="user-div" style="text-align: left;">
                                    <h1 style="color: #25bbe2;">first topic</h1>
                                    <p>To make matters worse, when moving to sell your home, the real estate commissions (6-8%) account for thousands of dollars more!</p><p></p>
                                    <h5>By: sukhjit singh sukhy</h5>
                                    <time class="comment_time">27 June 2018</time>
                                </div>
                            </div>
                                @endforeach
                                <?php } ?>
                                @if(!Auth::check())
                                <a class="click-button" href="#">What's on your mind<span class="text">must be signed in to comment. <span class="blue-text">Click Here to Login/Create a Free Account.</span></span></a>
                                @endif
                            </div>
                            @if(Auth::check())
                            
                            
                            <div id="form_text_main">                   
                                <div class="form-group">                                         
                                    <h4 class="chat-text">What's on your mind?</h4>
                                    {{ Form::open(['route' => ['frontend.user.storeComment'], 'class' => 'form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                                    <textarea class="form-control" required="required" placeholder="Comment" name="comment" cols="50" rows="10"></textarea>
                                    <input type="hidden"name="blog_id" value="{{$blog->id}}">
                                    <input class="btn btn-primary" type="submit" value="Submit">
                                    {{ Form::close()}}
                                </div>                           
                            </div>
                            @endif
                        </div><!--blog-text-->    
                    </div><!--blog-box-->
                </div><!--col-6-->
            </div><!--row-->
        </div><!--container-->
    </div><!--blog-pics-->
</div>
@endsection
