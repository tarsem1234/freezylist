@extends('frontend.layouts.app')
@section ('title', ('Blog-Single'))
@section('after-styles')
{{ Html::style(mix('css/blog-single.css')) }}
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
<!--                                <p><strong>Many families in the US may feel trapped in a home they no longer want or need, due to their mortgage being higher than their homes value.</strong></p>
                                    <p>To make matters worse, when moving to sell your home, the real estate commissions (6-8%) account for thousands of dollars more!</p>
                                    <p>We want to help homeowners by giving you a choice.</p>
                                    <p><strong>Current "By Owner" channels are insufficient to meet the needs of everyday people,</strong> and Realtor commissions cannot be afforded by everyone.</p>
                                    <p><i>(We will gladly list a few leading FSBO sites - see for yourself at... <span class="blue-text">Fizber.com, Owners.com, ForSaleByOwner.com, etc.)</span></i></p>
                                <ul class="featureList">
                                    <li class="tick">They charge an upfront listing fee, which does little more than place your listing on the Realtor network. What they do not advertise is that you will still have to offer a 3% commission to generate any interest.</li>
                                    <li class="tick">You do not have time between work and kids to research all the required forms and processes, and receiving hundreds of random calls. Simply purchasing some real estate templates does not alleviate the stress and complications of selling your own home.</li>
                                </ul>-->
                                <p>After going through the underwater issue ourselves, and using Owners.com with no success (and a mountain of paperwork...), we built a platform that addresses ALL the needs of real people, with common sense solutions.</p>
                                <div class="blog-button-div">                                  
                                    <a class="member-button">Member Comments</a>
                                    @if(!Auth::check())
                                    <a class="click-button" href="#">What's on your mind<span class="text">must be signed in to comment. <span class="blue-text">Click Here to Login/Create a Free Account.</span></span></a>
                                    @endif
                                </div>
                            </div><!--blog-text-->                     
                    </div><!--blog-box-->
                </div><!--col-6-->
            </div><!--row-->
        </div><!--container-->
    </div><!--blog-pics-->
</div>
@endsection
