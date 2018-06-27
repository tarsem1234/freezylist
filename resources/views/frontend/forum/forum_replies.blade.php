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
                <div class="user-div">
                <div id="profile-pic-box">

                </div> 
                <h4>John Deway</h4>
                <time class="comment__time">Dec 16, 2017 @ 23:05</time>
                
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur aliquet vestibulum iaculis. Vivamus eu nisl nec ante imperdiet lobortis et sollicitudin nunc. Vestibulum accumsan iaculis nisi,</p>
                </div>

                <div class="reply-text">Total Reply : 5</div>
                <div class="depth-1 comment">
                    <div class="comment__avatar">
                        <img class="avatar img-circle" src="" alt="">
                    </div>
                    <div class="comment__content">
                        <div class="comment__info">
                            <h4>John Deway</h4>
                            <div class="comment__meta">
                                <time class="comment__time">Dec 16, 2017 @ 23:05</time>
                            </div>
                        </div>

                        <div class="comment__text">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur aliquet vestibulum iaculis. Vivamus eu nisl nec ante imperdiet lobortis et sollicitudin nunc. Vestibulum accumsan iaculis nisi,</p>
                        </div>
                    </div>
                </div> <!-- end comment level 1 -->

                <div class="depth-1 comment">
                    <div class="comment__avatar">
                        <img class="avatar img-circle" src="" alt="">
                    </div>
                    <div class="comment__content">
                        <div class="comment__info">
                            <h4>John Deway</h4>
                            <div class="comment__meta">
                                <time class="comment__time">Dec 16, 2017 @ 23:05</time>
                            </div>
                        </div>

                        <div class="comment__text">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur aliquet vestibulum iaculis. Vivamus eu nisl nec ante imperdiet lobortis et sollicitudin nunc. Vestibulum accumsan iaculis nisi,</p>
                        </div>
                    </div>
                </div> <!-- end comment level 1 -->

                <div class="depth-1 comment">
                    <div class="comment__avatar">
                        <img class="avatar img-circle" src="" alt="">
                    </div>
                    <div class="comment__content">
                        <div class="comment__info">
                            <h4>John Deway</h4>
                            <div class="comment__meta">
                                <time class="comment__time">Dec 16, 2017 @ 23:05</time>
                            </div>
                        </div>

                        <div class="comment__text">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur aliquet vestibulum iaculis. Vivamus eu nisl nec ante imperdiet lobortis et sollicitudin nunc. Vestibulum accumsan iaculis nisi,</p>
                        </div>
                    </div>
                </div> <!-- end comment level 1 -->

                <div class="depth-1 comment">
                    <div class="comment__avatar">
                        <img class="avatar img-circle" src="" alt="">
                    </div>
                    <div class="comment__content">
                        <div class="comment__info">
                            <h4>John Deway</h4>
                            <div class="comment__meta">
                                <time class="comment__time">Dec 16, 2017 @ 23:05</time>
                            </div>
                        </div>

                        <div class="comment__text">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur aliquet vestibulum iaculis. Vivamus eu nisl nec ante imperdiet lobortis et sollicitudin nunc. Vestibulum accumsan iaculis nisi,</p>
                        </div>
                    </div>
                </div> <!-- end comment level 1 -->

                <div class="depth-1 comment">
                    <div class="comment__avatar">
                        <img class="avatar img-circle" src="" alt="">
                    </div>
                    <div class="comment__content">
                        <div class="comment__info">
                            <h4>John Deway</h4>
                            <div class="comment__meta">
                                <time class="comment__time">Dec 16, 2017 @ 23:05</time>
                            </div>
                        </div>

                        <div class="comment__text">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur aliquet vestibulum iaculis. Vivamus eu nisl nec ante imperdiet lobortis et sollicitudin nunc. Vestibulum accumsan iaculis nisi,</p>
                        </div>
                    </div>
                </div> <!-- end comment level 1 -->


                <div class="panel-heading"><span class="black-text">Leave</span> Reply</div>
                <div class="panel-body">

                    <div id="form_text_main">
                        <div class="col-md-12">
                            <form>
                                <div class="form-group">
                                    <label for="" class=" control-label">Your Answer</label>
                                    <div class="">
                                        <textarea class="form-control textarea-height"></textarea>                        
                                    </div>
                                </div>


                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="text-center">
                                            <button type="button" class="btn submit" data-dismiss="modal">submit</button>
                                            <button type="button" class="btn reset" data-dismiss="modal">Reset</button>
                                        </div>
                                    </div><!--col-md-12-->
                                </div><!--form-group-->

                            </form>
                        </div><!-- panel body -->
                    </div><!-- panel -->
                </div><!-- col-md-12 -->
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