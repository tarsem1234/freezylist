@extends ('frontend.layouts.app')
@section ('title', ('thankyou purchase agreement by buyer'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common dis-que">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-sm-9">
                <div class="nested-div register-page">
                    <div class="heading-text">
                        <h2>Signatures Step 4 of 6: VA/FHA Loan Addendum</h2>
                    </div>
                    <div class="para-text">
                        <p class="first-chlid">You are getting closer, keep going!</p>
                        <p>You may have also noticed that you skipped a step- Don't worry, we customized your documents to your unique needs based on the information provided by both parties.</p>
                        <p>The following form [VA/FHA Loan Addendum] is required if the buyer will be using a VA/FHA insured mortgage loan.</p>
                        <ul>
                            <li> We have included the VA/FHA Loan Addendum , as you identified that you may obtain a VA/FHA loan.</li>
                            <li>We have populated the information automatically for your convenience- Please ensure the following information is correct.</li>
                        </ul>
                    </div>
                    <div class="btns-green-blue">
                        <a href="#" class="btn btn-blue">Next</a>
                    </div><!--</btns-green-blue>-->
                </div>
            </div>
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
