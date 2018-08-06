@extends ('frontend.layouts.app')
@section ('title', ('Thankyou Discloser Tool Tenant'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content') 
<div class="container purchase-sale-agreement-review contract-tools-seller-common">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-sm-9">
                <div class="nested-div"> 
                    <div class="heading-text">
                        <h2>Congratulation</h2>
                    </div>
                    <div class="para-text">
                        <p class="first-chlid"><b>Excellent, you have completed your review!</b></p>
                        <p>The next step is to electronically sign your documents - Are you Ready?</p>
                        <p>Not ready quite yet? - You may review & adjust (as needed) your documents prior to signing!In this form, it is critical that you confirm [& Update, if needed]:</p>  
                        <p><a href="#">Ready? Sign Here!</a></p>
                        <p>Keep in mind that timing is important & keep your seller up to date with good communication.</p>
                        <p><a href="#">Not Ready? Continue Reviews Here!</a></p>
                    </div>
                    <div class="btns-green-blue">
                        <a href="#" class="btn btn-blue">next</a>
                    </div><!--</btns-green-blue>-->
                </div>
            </div>
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection


