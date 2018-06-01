@extends('frontend.layouts.app')

@section('title', app_name() . ' | Contact Us')

@section('content')
<style>
    ul.session {
        list-style: none;
        text-align: center;
    }
    li.list-heading {
        border-bottom: 2px solid #000;
        color: #428bca;
        font-weight: 600;
    }
    ul.session li {
        float: left;
        width: 30%;
    }
    .box {
        margin-top: 35px;
    }
    p.blue-text {
        color: #428bca;
        font-style: italic;
        font-size: 17px;
        font-weight: 600;
    }
    h5#ans {
        position: absolute;
        top: 19px;
        background: #fff;
        z-index: 22;
        left: 22px;
        font-size: 12px;
    }
    .box-inner {
        position: relative;
        border: 1px solid #000;
        float: left;
        width: 100%;
        padding: 10px 0px;
    }
    hr {
        height: 5px; background-color:
            gray;width: 100%;
    }

</style>
<div class = "row" style="padding: 20px;">
    <div class="col-md-9 col-sm-9 right-side">
        <h4 id="wlcm">Learning Session: {{ strip_tags($session->description) }}</h4>
        <hr>
        <!--<br>-->
        <p class="col-sm-12 l-descr mt15"></p><p>{{ strip_tags($session->description) }}</p>
        <p></p>
        <!--<br>-->
        <hr>
        <h4 id="l-topics">Time To Review</h4>
        <hr>
        <!--<br>-->
        <!--<br>-->
        <div class="col-sm-12 box question_view">
            {{ Form::open(['route' => 'frontend.submit.answer' ,'method' => 'post',"id"=>"question_set",'class' => 'form-horizontal','files' => 'true']) }}

            <p class="col-sm-10 blue-text">first</p>
            <h5 id="ans">Answer:</h5>
            <div class="box-inner">
                <?php
                foreach ($session->questions as $question) {
                    if ($question->type == 1) {
//                            dd($session->toArray());
                        foreach ($question->options as $option) {
                            ?>
                            <div class="answer_options"> <input type="radio" value="r1" data-correct="{{ $option->correct_answer }}" name="option_id" id="{{ $option->id }}">
                                <label for="{{ $option->title }}">{{ $option->title }}</label>
                                <div class="correct-wrong">
                                    <p></p>
                                </div>
                            </div>
                            <?php
                        }
                    } if ($question->type == 2) {
                        foreach ($question->options as $option) {
                            ?>

                            <div class="answer_options"> <input type="checkbox" value="c1" data-correct="{{ $option->correct_answer }}" name="option_id" id="{{ $option->id }}">
                                <label for="{{ $option->title }}">{{ $option->title }}</label>
                                <div class="correct-wrong">
                                    <p></p>
                                </div>
                            </div>

                            <?php
                        }
//                            dump($question->type);
                    }
                }
                ?>
                <input type="hidden" name="ques_id" value="{{ $session->questions[0]->id }}">
                <input type="hidden" name="session_id" value="{{ $session->id }}">
                <input type="hidden" name="bonus_points" value="nothing">

            </div>

            <input type="submit" class="col-sm-2 btn btn-info" id="submitbtn" value="Submit" style="display: none;">
            {{ Form::close() }}
        </div>
    </div>
</div>
@endsection

@section('after-scripts')
@if (config('access.captcha.registration'))
{!!Captcha::script()!!}
@endif
<script>
    $(document).ready(function () {

        $('.answer_options input').on('click', function () {
            var check = $(this).data('correct');
            console.log(check);
            if ($(this).val() == 'r1') {
                if (check == 1) {
                    $('#submitbtn').show();
                } else {
                    $('#submitbtn').hide();

                }
            }
            if ($(this).val() == 'c1') {
//                var all = $(this).siblings().data('correct');
                $(".answer_options input").each(function (index) {
                    if (index == 1) {
                        console.log('c1');
                    }
                });
//                if($(this).siblings()){
//
//                }
            }
        });

        $("#question_set").submit(function (e) {
            e.preventDefault();
            var url = $(this).attr('action');
            console.log(url);
            $.ajax({
                type: "post",
                url: url,
                data: $(this).serialize(),
                
                success: function (response) {
                    $this.parent().siblings('.each-template').removeClass('success');
                    $this.parent().addClass('success');
                },
                error: function (error) {
                }
            });
        });

    });
</script>
@endsection