@extends ('frontend.layouts.app')
@section ('title', ('Thankyou You For Review Summary Key Terms'))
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
                        <h2>Thank you for review the summary</h2>
                    </div>
                    <div class="para-text">
                        <p class="first-chlid">Keep going - You're almost there!</p>
                        <p>The Property Condition Disclaimer form is a required disclosure.</p>
                        <ul>
                            <li> Please review the form in detail for known defects/issues in the property provided by the Seller.</li>
                            <li>Known Defects on the property should be clearly disclosed.</li>
                        </ul>
                        <p><b>FREEZYLIST is not responsible for inadequate disclosures; State disclosure requirements are not standardized and may vary.</b></p>
                    </div>
                    <div class="btns-green-blue">
                        <a href="{{route('frontend.disclosuresRentContractToolReviewTenant')}}" class="btn btn-blue">Next</a>
                    </div><!--</btns-green-blue>-->
                </div>
            </div>
        </div><!--</col>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
