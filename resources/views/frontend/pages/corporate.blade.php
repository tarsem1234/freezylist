@extends ('frontend.layouts.app')

@section ('title', ('Corporate'))

@section('after-styles')
{{ Html::style(mix('css/terms-conditions.css')) }}
@endsection

@section('content')
<div class="row">
   <div class="terms-conditions-bg-img">
      <img src="/img/frontend/common_banner.jpg" class="img-responsive" />
      <div class="terms-conditions-text">
         <a>
            <h1>Corporate</h1>
         </a>
      </div>
   </div>
</div>
@include('frontend.common-home-icon.common_home_icon')
<div class="row narwhal-realaty-heading">
   <div class="container">
      <div class="col-sm-12">
         <h2>Coming Soon</h2>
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
