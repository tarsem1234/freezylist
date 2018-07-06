@extends ('frontend.layouts.app')

@section ('title', ('Document Portal'))

@section('after-styles')
{{ Html::style(mix('css/terms-conditions.css')) }}
{{ Html::style(mix('css/dashboard.css')) }}
@endsection

@section('content')
<div class="row">
    <div class="terms-conditions-bg-img">
        <img src="/img/frontend/common_banner.jpg" class="img-responsive" />
        <div class="terms-conditions-text">
            <a>
                <h1>Document Portal</h1>
            </a>
        </div>
    </div>


    <div class="container"><div class="row"><div class="document portal">
                <div class="col-md-12">
                    <a href="#"><div class="col-md-3 col-lg-3 col-xs-12 col-sm-4"><div class="ere-package-item panel panel-default center">
                               
                                <h2 class="ere-package-price fs-50 fw-bold center"> Alabama</h2>	

                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Instructions</button>
                                </div>
                            </div></div></a>
                </div>


                <div class="col-md-12">
                      <a href=""><div class="col-md-3 col-lg-3 col-xs-12 col-sm-4">
                              <div class="download-box">


                                <h2 class="center"> Alabama</h2>	

                                <div class="btn-search">
                                    <i class="fa fa-download" aria-hidden="true"></i><button type="submit" class="btn downloadbtn"> Download</button>
                                </div>
                            </div></div></a>

                   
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
