@extends ('frontend.layouts.app')
@section ('title', ('E-Sign Act Disclosure'))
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
                        <div class="text">Document Portal</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@include('frontend.common-home-icon.common_home_icon')
    <div class="container margin-bottom">
        <div class="col-lg-12">
            <?php echo $page->content; ?>
      </div><!--  container   -->
    </div><!--  col-lg-12   --><div class="container margin-bottom">
<?php echo $page->content; ?>
</div>
</div>
@endsection
@section('after-scripts')
<script>
    $(function () {

    });


</script>
@endsection
