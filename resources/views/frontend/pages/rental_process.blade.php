@extends ('frontend.layouts.app')
@section ('title', ('Rental Process'))
@section('after-styles')
{{ Html::style(mix('css/contact.css')) }} 
<style> 
/*    .step-banner {
        width: 100%;
        height: auto;
        margin: 20px 0px;
    }
    .hide-img{
        display: block;
    }
    @media screen and (max-device-width: 520px) {

        .step-banner {
            background-image:url("/img/frontend/steps_mobile.jpg"); 
            background-repeat:no-repeat;
            height: auto; 
            background-size: cover;
            max-width: 260px;
            margin: 0px auto;
            min-height:685px;
            width: 100%;
            -o-object-fit: contain;

        }
        .hide-img{
            display: none;
        }
    }*/
</style>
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
            <div class="step-banner text-center"><img src="../../img/frontend/step.jpg" class="img-responsive hide-img"></div>
            @include('frontend.common-home-icon.common_home_icon')
            <?php echo $page->content; ?>
        </div><!--  container   -->
    </div><!--  col-lg-12   -->
</div>
@endsection

