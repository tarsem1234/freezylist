@extends ('frontend.layouts.app')
@section ('title', ('Rental Process'))
@section('after-styles')
{{ Html::style(mix('css/contact.css')) }} 
@endsection
@section('content')
<div class="contact-page"> 
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="contact-banner">
                        <div class="text">Rental Process</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container margin-bottom">
        <div class="col-lg-12">
                <div class="desktop-step-banner">
                    <img src="../../img/frontend/step.jpg" alt="step" class="img-responsive">
                </div>
                  <div class="mobile-step-banner">
                    <img src="../../img/frontend/steps_mobile.jpg" alt="step" class="img-responsive">
                </div> 
            @include('frontend.common-home-icon.common_home_icon')
            <?php echo $page->content; ?>
        </div><!--  container   -->
    </div><!--  col-lg-12   -->
</div>
@endsection

