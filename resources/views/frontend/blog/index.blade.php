@extends('frontend.layouts.app')

@section ('title', ('Blog'))
@section('after-styles')
{{ Html::style(mix('css/blog.css')) }}
@endsection 
@section('content')

<div class="contact-page blog-page">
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
                <div class="col-md-6 col-sm-6">               
                    <div class="blog-box"> 
                        <a href="{{ route('frontend.signle.blog') }}">
                            <div class="blog-pic">
                                <div class="blog-pic-1"><img src="img/frontend/blog-pic-1.png" alt"blog-pic"/></div>
                            </div><!--blog-pic-->
                            <div class="blog-text">
                                <h4>2016-07-09 03:22:21</h4> 
                                <h5>Is your home</h5>
                                <p>To make matters worse, when moving to sell your home, the real estate commissions (6-8%) account for thousands of dollars more!</p>
                                <h6>Read more <span><i class="fa fa-long-arrow-right"></i></span></h6>
                            </div><!--blog-text-->
                        </a>
                    </div><!--blog-box-->
                </div><!--col-6-->
                <div class="col-md-6 col-sm-6">               
                    <div class="blog-box"> 
                        <a href="#">
                            <div class="blog-pic">
                                <div class="blog-pic-2"><img src="img/frontend/blog-pic-2.png" alt"blog-pic"/></div>
                            </div><!--blog-pic-->
                            <div class="blog-text">
                                <h4>2016-07-09 03:22:21</h4> 
                                <h5>Is your home</h5>
                                <p>To make matters worse, when moving to sell your home, the real estate commissions (6-8%) account for thousands of dollars more!</p>
                                <h6>Read more <span><i class="fa fa-long-arrow-right"></i></span></h6>
                            </div><!--blog-text-->
                        </a>
                    </div><!--blog-box-->
                </div><!--col-6-->
                <div class="col-md-6 col-sm-6">               
                    <div class="blog-box"> 
                        <a href="#">
                            <div class="blog-pic">
                                <div class="blog-pic-3"><img src="img/frontend/blog-pic-3.png" alt"blog-pic"/></div>
                            </div><!--blog-pic-->
                            <div class="blog-text">
                                <h4>2016-07-09 03:22:21</h4> 
                                <h5>Is your home</h5>
                                <p>To make matters worse, when moving to sell your home, the real estate commissions (6-8%) account for thousands of dollars more!</p>
                                <h6>Read more <span><i class="fa fa-long-arrow-right"></i></span></h6>
                            </div><!--blog-text-->
                        </a>
                    </div><!--blog-box-->
                </div><!--col-6-->
                <div class="col-md-6 col-sm-6">               
                    <div class="blog-box"> 
                        <a href="#">
                            <div class="blog-pic">
                                <div class="blog-pic-4"><img src="img/frontend/blog-pic-4.png" alt"blog-pic"/></div>
                            </div><!--blog-pic-->
                            <div class="blog-text">
                                <h4>2016-07-09 03:22:21</h4> 
                                <h5>Is your home</h5>
                                <p>To make matters worse, when moving to sell your home, the real estate commissions (6-8%) account for thousands of dollars more!</p>
                                <h6>Read more <span><i class="fa fa-long-arrow-right"></i></span></h6>
                            </div><!--blog-text-->
                        </a>
                    </div><!--blog-box-->
                </div><!--col-6-->
                <div class="text-center">
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">First</a>
                        </li>
                        <li><a href="?p=0" data-original-title="" title="">1</a></li> 
                        <li class="active"><a href="?p=1" data-original-title="" title="">2</a></li> 
                        <li class="page-item">
                            <a class="page-link" href="#">Last</a>
                        </li>
                    </ul>
                </div><!--pagination-->
            </div><!--row-->
        </div><!--container-->
    </div><!--blog-pics-->
</div>
@endsection
