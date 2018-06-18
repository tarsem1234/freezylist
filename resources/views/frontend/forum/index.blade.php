@extends('frontend.layouts.app')
@section('title', app_name() . ' | Login')
@section('after-styles')
{{ Html::style(mix('css/forum.css')) }}
@endsection 
@section('content')

<div class="contact-page forum-page">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">Member Forum</div>
                    </div><!--content-banner-->
                </div>
            </div><!--coi-12-->
        </div><!--row-->
    </div><!--content-wrapper-->
    <div class="content-wrapper">
        <div class="container location">
            <div class="row">
                <p>In order to maintain a friendly and collaborative environment, please adhere to the following rules:</p>
                <div class="col-md-4 col-sm-4">
                    <div class="">             
                        <div class="icon-text">
                            <div class="icon-one">
                            </div>
                            <h5>Do not post links to external </h5> 
                            <h5>web addresses</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="">             
                        <div class="icon-text">
                            <div class="icon-two">
                            </div>
                            <h5>Maintain professional</h5> 
                            <h5>communication</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-4">
                    <div class="">             
                        <div class="icon-text">
                            <div class="icon-three">
                            </div>
                            <h5>Communication should relate</h5> 
                            <h5>to real estate</h5> 
                        </div>
                    </div>
                </div>
            </div>
        </div><!--icons-->
    </div><!--content-wrapper-->
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="black-div">
                        <div class="blue-div">see terms & conditions</div>
                    </div><!--black-div-->
                </div>
            </div><!-- col-md-12 -->
        </div><!-- row -->
    </div><!--content-wrapper-->
    <div class="content-wrapper">
        <div id="form_text_main" class="table-responsive">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">

                        <div class="row">
                            <div class="head-img">
                            </div>
                        </div>
                        <h2>Forum List</h2>
                        <table class="table table-striped ">
                            <thead>
                                <tr>
                                <th>#</th>
                                <th>Topic</th>
                                <th>Views</th>
                                <th>replies</th>
                                <th>Date / Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                <td>1</td>
                                <td class="blue-text">Welcome to Freezylist!</td>
                                <td>16745</td>
                                <td>2</td>
                                <td>20/04/16 03:07:13</td>
                                </tr>
                                <tr>
                                <td>1</td>
                                <td>2</td>
                                <td>16745</td>
                                <td>2</td>
                                <td>20/04/16 03:07:13</td>
                                </tr>
                                <tr>
                                <td>1</td>
                                <td class="blue-text">Welcome to Freezylist!</td>
                                <td>16745</td>
                                <td>2</td>
                                <td>20/04/16 03:07:13</td>
                                </tr>
                                <tr>
                                <td>1</td>
                                <td>2</td>
                                <td>16745</td>
                                <td>2</td>
                                <td>20/04/16 03:07:13</td>
                                </tr>
                                <tr>
                                <td>1</td>
                                <td class="blue-text">Welcome to Freezylist!</td>
                                <td>16745</td>
                                <td>2</td>
                                <td>20/04/16 03:07:13</td>
                                </tr>
                            </tbody>
                        </table><!--table-->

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

                    </div><!-- col-md-12 -->
                </div><!-- row -->
            </div><!-- container -->
        </div>
    </div><!--content-wrapper-->
</div><!--forum-page-->
@endsection
