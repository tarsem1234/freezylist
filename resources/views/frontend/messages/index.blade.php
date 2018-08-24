@extends('frontend.layouts.app')

@section('title', app_name() . ' | Learning Center')
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}  
<style>#learning_center{ font-weight: bold;color: #000;}</style>
@endsection 
@section('content')
<div class="forum-page signer-page dashboard-page associates profile-view learning-center">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row">  
                            <div class="col-md-12"> 
                                <div class="col-sm-7 p-zero">
                                    <h4 class="pull-left">My Messages</h4>   
                                </div>
                            </div>

                            <div class="col-md-12"> 
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Message From</th>
                                            <th>Last Message Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($messages as $index => $message)
                                        @php $msg =  $message->first() @endphp
                                        <tr>
                                            <td>{{$msg->fromUser->full_name}}</td>
                                            <td>{{$msg->created_at}}</td>
                                            <td>
                                                <a href="{{route('frontend.messages.conversation', encrypt($msg->user_id))}}" class="btn btn-primary">View & Reply</a>
                                                <a class="btn btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="4">There are no messages for you.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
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
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection