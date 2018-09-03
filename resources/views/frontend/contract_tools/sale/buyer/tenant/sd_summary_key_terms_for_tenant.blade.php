@extends ('frontend.layouts.app')
@section ('title', ('Sd Summary Key Terms For Buyer'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@endsection 
@section('content')
<div class="offers-page summary">
    <div class="container">
        <div class="col-lg-12">
            <div> <h4>Summary of Terms tenanttenanttenant</h4></div>
            <div id="mymessagesviewreply-box">
                <div>
                    <table>
                        <tbody>
                            <tr>
                            <td> <p><strong>Price  :</strong> <span>{{$offer->sale_counter_offers->count()?$offer->sale_counter_offers[0]->counter_offer_price:$offer->tentative_offer_price}} </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Listing Type :</strong> <span>{{config('constant.property_type.'.$offer->property->property_type)}}</span></p></td>
                            </tr>
                            <?php
                            if (isset($offer->seller_questionnaire->joint_cowners)
                                && !empty($offer->seller_questionnaire->joint_cowners)) {
                                $partners = explode(',',
                                    $offer->seller_questionnaire->partners);
                            }
                            ?>
                            <tr>
                            <td><p><strong>Seller Full Name(s) :</strong><span class=""> 1.  {{$offer->seller->user_profile->full_name ?? $offer->seller->business_profile->company_name ?? $offer->seller->full_name}}
                                        @if(isset($partners))
                                        @foreach($partners as $key=>$partner)
                                        <span class="">  {{$key+2}}.  {{$partner}}</span>
                                        @endforeach
                                        @endif </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Buyer Full Name(s) :</strong> <span class="">1.  {{$offer->buyer->user_profile->full_name ?? $offer->buyer->business_profile->company_name ?? $offer->buyer->full_name}}
                                        @if(isset($partners))
                                        @foreach($partners as $key=>$partner)
                                        <span class="">  {{$key+2}}.  {{$partner}}</span>
                                        @endforeach
                                        @endif   </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Property Information  :</strong><span> {{$offer->property->architechture->describe_your_home??"NA"}} </span></p></td>
                            </tr> 
                            <tr>
                            <td><p><strong>Street Address :</strong><span> {{$offer->property->street_address??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>City, State, Zip:</strong> <span>{{getCityName($offer->property->city_id)}}, {{findState($offer->property->state_id)}}, {{findZipCode($offer->property->zip_code_id)}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Earnest Money Required :</strong> <span>{{isset($offer->seller_questionnaire->amount_for_earnest_money)?('$'.$offer->seller_questionnaire->amount_for_earnest_money):"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Special Stipulations  :</strong> <span>NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(A) :</strong><span> {{$offer->property->propertyConditionDisclaimer->best_knowledge_explain??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(B) :</strong><span> {{$offer->property->propertyConditionDisclaimer->partb_details??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(C) :</strong><span> {{$offer->property->propertyConditionDisclaimer->partc_details??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Real Estate Commisions :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Seller's Realtor :</strong><span> {{$offer->seller_questionnaire->agent_name??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Commision Due (To be paid by the seller) :</strong><span> {{$offer->seller_questionnaire->commission??"NA"}}% </span></p></td>
                            </tr>
                            <tr> 
                            <td><p><strong>Estimated Closing Date:</strong><span> {{$offer->seller_questionnaire->offer_expiration??$offer->created_at->addMonth()}}</span></p></td>
                            </tr>
                        </tbody>
                    </table>                    
                    <div class="form-group">
                        <div class="checkbox"> 
                            <p class="align-left"><strong>I have reviewed the above (summary) terms and agree this information is correct to the best of my knowledge. Further, I understand that Freezyist.com is not providing legal guidance and recommends I consult with an attorney regarding these and other relevant legal matters.</p> 
                            <input type="checkbox" class="styled-checkbox"  data-rule-required="true" data-msg-required="You must select option" name="agree" id="agree" value="Y" aria-required="true">
                            <label for="agree"><b>I Understand and Agree</b></label>
                        </div>                                   
                    </div>
                    <div class="lager-content-button">
                        <div class="bottom_btns pull-right btns-green-blue">
                            <a href="{{route('frontend.sdAdvisoryToBuyersAndSellers')}}" class="btn btn-blue"> Proceed To Sign Documents</a>
                        </div>
                    </div>                   
                </div>
            </div> 
        </div><!--</row>-->
    </div><!--</container>-->
</div><!--</offers-page>-->
@endsection
