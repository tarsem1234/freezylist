@extends ('frontend.layouts.app')
@section ('title', ('Document Portal'))
@section('after-styles')
{{ Html::style(mix('css/profile-edit.css')) }}
@endsection
@section('content')
<div class="login-page"> 
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="login-banner">
                        <div class="text">Document Portal</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="document-portal">
                <div class="col-md-12">
                    <a href="#"><div class="col-md-3 col-lg-3 col-xs-6 col-sm-4"><div class="center">                               
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Instructions</button>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>


                <div class="col-md-12">
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-6 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Download</button>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-6 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> California</button>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-6 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Download</button>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-6 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> California</button>
                                </div>
                            </div>
                        </div>
                    </a>
               
                </div>
            </div>
        </div>
    </div>
</div>
@endsection