@extends ('frontend.layouts.app')
@section ('title', ('Advisory To Buyers and Sellers'))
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
            <div class="col-md-9 col-sm-8">
                <div class="nested-div register-page">
                    <div class="heading-text">
                        <h2>Advisory to Buyers and Sellers</h2>
                    </div>
                    <div class="para-text row">
                        <form>
                            <div class="col-md-12">
                                <h4 class="first-child">PROPERTY ADDRESS:</h4>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="inputPassword3" value="{{$offer->property->street_address}}" readonly="readonly">
                                </div>
                                <div class="form-group">                                           
                                    <input id="city" class="form-control" value="{{ getCityName($offer->property->city_id) }}" type="text" readonly="readonly">
                                </div>

                                <div class="form-group">                                         
                                    <input id="state" class="form-control" value="{{ findState($offer->property->state_id) }}" readonly="readonly">
                                </div>
                                <div class="form-group">               
                                    <input id="postal_code" class="form-control" min="0" value="{{ findZipCode($offer->property->zip_code_id) }}" readonly="readonly">
                                </div>
                                <input type="text" class="form-control" value="{{$offer->buyer->user_profile?$offer->buyer->user_profile->full_name:$offer->buyer->business_profile->company_name}}" readonly="readonly" placeholder="freezylist buyer name">
                                <input type="text" class="form-control" value="{{$offer->seller->user_profile?$offer->seller->user_profile->full_name:$offer->seller->business_profile->company_name}}" readonly="readonly" placeholder="freezylist seller name">
                                <h5>**It is strongly recommended that Buyers and Sellers include appropriate contingency or other clauses in all Purchase and Sale Agreement offers with respect to these or any other items of concern, and that all such contingencies should include enough time to get a professional evaluation of these items.**</h5>
                            </div><!--col-md-12-->
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.advisory_to_buyers_and_sellers_common_text')
                            </div>
                            @include('frontend.contract_tools.include_files.signature_common')
                            <div class="btns-green-blue col-lg-12">
                                <a href="{{route('frontend.sdAdvisoryToBuyersAndSellersThankYou')}}" class="btn btn-blue">Submit</a> 
                            </div>
                        </form> 
                    </div><!--</para-text>--> 
                </div><!--</nested-div>-->
            </div><!--</col-9>-->
        </div><!--</col-12>-->
    </div><!--</row>-->
</div><!--</contract-tools-seller-common>-->
@endsection
@section('after-scripts')
{{ Html::script(asset('js/moment.min.js')) }}
<script>
    function addSignature(id){
            $.ajax({
                type: "post",
                url: "{{ route('frontend.advisorySignature') }}",
                data: {
                    id: id,
                },
                success: function (response) {
                    if (response.signature) {
                        var date = moment(response.signature.created_at).format('YYYY-MM-DD');
                        var time = moment(response.signature.created_at).format('hh:mm a');
                        $('#sd-buyer-ip-'+(id+7)).val(response.signature.ip);
                        $('#sd-buyer-time-'+(id+7)).val(time);
                        $('#sd-buyer-date-'+(id+7)).val(date);
                    }
                    $('#sd-buyer-signature-'+(id+7)).val(response.signature.signature).css('color', '#ff0000');
                    $('.signature-button').remove();
                },
                error: function (error) {
                }
            });
        }
</script>
@endsection