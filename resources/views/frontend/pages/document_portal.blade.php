@extends ('frontend.layouts.app')

@section ('title', ('Document Portal'))

@section('after-styles')
{{ Html::style(mix('css/contact.css')) }}
{{ Html::style(mix('css/dashboard.css')) }}
@endsection

@section('content')
<div class="contact-page"> 
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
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
                    <a href="#"><div class="col-md-3 col-lg-3 col-xs-12 col-sm-4"><div class="center">                               
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Instructions</button>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>


                <div class="col-md-12">
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-12 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Download</button>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-12 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Download</button>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-12 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Download</button>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href=""><div class="col-md-3 col-lg-3 col-xs-12 col-sm-4">
                            <div class="center">
                                <h2> Alabama</h2>	
                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Download</button>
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
@section('after-scripts')
<script>
    $(function () {

    });


</script>
@endsection
