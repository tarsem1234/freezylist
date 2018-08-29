@extends ('frontend.layouts.app')
@section ('title', ('Advisory to Buyers and Sellers'))
@section('after-styles')
{{ Html::style(mix('css/contract-tools-buyer.css')) }} 
@endsection
@section('content')
<div class="container purchase-sale-agreement-review contract-tools-seller-common dashboard-page">
    <div class="row">
        <div class="col-sm-12"> 
            <div class="sidebar">
                @include('frontend.includes.sidebar')
            </div>
            <div class="col-sm-9">
                <div class="nested-div register-page"> 
                    <div class="heading-text">
                        <h2>Advisory to Buyers and Sellers</h2>
                    </div>
                    <div class="para-text row">   
                        <form>
                            <div class="col-md-12">
                                <h4 class="first-child">PROPERTY ADDRESS:</h5>
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="inputPassword3" value="{{$offer->property->street_address}}" readonly="readonly">
                                    </div>
                                    <div class="form-group">                                           
                                        <input id="city" class="form-control" placeholder="City" value="{{ getCityName($offer->property->city_id) }}" readonly="readonly">
                                    </div>

                                    <div class="form-group">                                         
                                        <input id="state" class="form-control" value="{{ findState($offer->property->state_id) }}" readonly="readonly">
                                    </div>
                                    <div class="form-group">               
                                        <input id="postal_code" class="form-control" min="0" value="{{ findZipCode($offer->property->zip_code_id) }}"  readonly="readonly">
                                    </div>
                                    <input type="text" class="form-control" readonly="readonly" value="{{$offer->buyer->user_profile?$offer->buyer->user_profile->full_name:$offer->buyer->business_profile->company_name}}">
                                    <input type="text" class="form-control" value="{{$offer->seller->user_profile?$offer->seller->user_profile->full_name:$offer->seller->business_profile->company_name}}" readonly="readonly">
                                    <h5>**It is strongly recommended that Buyers and Sellers include appropriate contingency or other clauses in all Purchase and Sale Agreement offers with respect to these or any other items of concern, and that all such contingencies should include enough time to get a professional evaluation of these items.**</h5>
                            </div><!--col-md-12-->
                            <div class="include-text">
                                @include('frontend.contract_tools.include_files.advisory_to_buyers_and_sellers_common_text')
                            </div>                           
                            <div class="lease-agreement-inner-box">
                                <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                    <div class="heading-text-buyer">
                                        <h3>BUYER DETAILS:</h3>
                                    </div>                                   
                                </div>
                                <div class="col-md-12">
                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group">
                                                <label>BUYER NAME:</label>
                                                <input id="sd-buyer-name" class="form-control" value="<?php
                                                if (isset($offer->buyer->user_profile)) {
                                                    $firstName  = $offer->buyer->user_profile->first_name;
                                                    $middleName = $offer->buyer->user_profile->middle_name;
                                                    $lastName   = $offer->buyer->user_profile->last_name;
                                                    if ($middleName) {
                                                        echo $firstName." ".$middleName." ".$lastName;
                                                    } else {
                                                        echo $firstName." ".$lastName;
                                                    }
                                                }
                                                ?> " readonly="readonly">
                                                <label>BUYER SIGNATURE:</label>
                                                <input id="sd-buyer-signature" class="form-control intro" readonly="readonly" value="{{ $offer->signature->signature??"" }}">
                                                <!-- signature-modal -->
                                                <div class="signature">
                                                    <button type="button" class="btn btn-info btn-lg signature-button" data-toggle="modal" data-target="#myModal">Affix Signature</button>
                                                    <!-- Modal -->
                                                    <div id="myModal" class="modal fade dashboard-page" role="dialog">
                                                        <div class="modal-dialog">
                                                            <!-- Modal content-->
                                                            <div class="modal-content signature-model">
                                                                <h4 class="modal-title">freezylist.lusites.xyz says</h4>
                                                                <p class="m-zero">By affixing your digital signature, you are signing this document. Please confirm your signature</p>
                                                                <div class="btns-green-blue text-center small-buttons">
                                                                    <button type="button" class="button btn btn-green" id="sd-buyer-signature-ok" data-dismiss="modal">Ok</button>
                                                                    <button type="button" class="button btn btn-blue" data-dismiss="modal">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </div><!-- modal-dialog -->
                                                    </div><!-- myModal -->
                                                </div>
                                                <label>Date:</label>
                                                <input class="form-control" id="sd-buyer-date" readonly="readonly" value="{{ date_format($offer->signature->created_at,'Y-m-d')??"" }}">
                                                <label>Time:</label>
                                                <input class="form-control" id="sd-buyer-time" readonly="readonly" value="{{ date_format($offer->signature->created_at,'H:i a')??"" }}">
                                                <label>IP ADDRESS:</label>
                                                <input class="form-control" id="sd-buyer-ip" readonly="readonly" value="{{ $offer->signature->ip??"" }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                    <div class="heading-text-seller">
                                        <h3>SELLER DETAILS:</h3>
                                    </div>
                                    <div class="seller-details">
                                        <div class="seller-details-div">
                                            <div class="form-group">
                                                <label>SELLER NAME:</label>
                                                <input id="city" class="form-control" value="<?php
                                                if (isset($offer->seller->user_profile)) {
                                                    $firstName  = $offer->seller->user_profile->first_name;
                                                    $middleName = $offer->seller->user_profile->middle_name;
                                                    $lastName   = $offer->seller->user_profile->last_name;
                                                    if ($middleName) {
                                                        echo $firstName." ".$middleName." ".$lastName;
                                                    } else {
                                                        echo $firstName." ".$lastName;
                                                    }
                                                }
                                                ?>" readonly="readonly">
                                                <label>SELLER SIGNATURE::</label>
                                                <input id="city" class="form-control intro" readonly="readonly">
                                                <label>Date:</label>
                                                <input id="city" class="form-control" readonly="readonly">
                                                <label>Time:</label>
                                                <input id="city" class="form-control" readonly="readonly">
                                                <label>IP ADDRESS:</label>
                                                <input id="city" class="form-control" readonly="readonly">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="btns-green-blue col-lg-12">
                                <a href="{{route('frontend.sdAdvisoryToBuyersAndSellersThankYouBuyer')}}" class="btn btn-blue">Submit</a>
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
    $(document).ready(function () {

        $('#sd-buyer-signature-ok').on('click', function (e) {
            e.preventDefault();
            var signature = "{{$offer->seller->user_profile->electronic_signature}}";
            $.ajax({
                type: "post",
                url: "{{ route('frontend.advisorySignature') }}",
                data: {
                    signature: signature,
                },
                success: function (response) {
                    if (response.signature) {
                        var date = moment(response.signature.created_at).format('YYYY-MM-DD');
                        var time = moment(response.signature.created_at).format('hh:mm a');
                        $('#sd-buyer-ip').val(response.signature.ip);
                        $('#sd-buyer-time').val(time);
                        $('#sd-buyer-date').val(date);
                    }
                    $('#sd-buyer-signature').val(signature).css('color', '#ff0000');
                    $('.signature-button').remove();
                },
                error: function (error) {
                }
            });
        });
    });
</script>
@endsection