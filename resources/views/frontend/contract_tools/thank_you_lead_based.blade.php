@extends ('frontend.layouts.app')

@section ('title', ('Thank-You-Lead-Based'))
@section('after-styles')
{{ Html::style(mix('css/contract_tools.css')) }} 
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
                        <h2>Step 4 of 6: Lead-Based Paint Disclosure</h2>
                    </div>
                    <div class="para-text">
                        <p class="first-child">You are well on your way! </p>
                        <p> You may also have noticed you skipped a few steps... Do not worry, we customize your documents based on the responses you provide in the questionnaire.</p>                
                        <p>The following document [Lead-Based Paint Disclosure] is a required document for homes built prior to 1978. </p>
                        <h5> Please review and complete the form to the best of your knowledge.</h5>
                </div>
                <div class="btns-green-blue">
                    <a href="{{route('frontend.leadBasedPaintHazards')}}" class="btn btn-blue">Next</a>
                </div>
            </div>
        </div>
    </div> 
</div>
</div>
@endsection