@extends ('frontend.layouts.app')
@section ('title', ('Sd Summary Key Terms For Buyer'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
@endsection
@section('content')
<div class="offers-page summary">
    <div class="container">
        <div class="col-lg-12">
            <div> <h4>Summary of Terms</h4></div>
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
                            if (isset($offer->sellerQuestionnaire->joint_cowners) && $offer->sellerQuestionnaire->joint_cowners) {
                                $sellerPartners = explode(',',
                                    $offer->sellerQuestionnaire->partners);
                            }
                            if (isset($offer->buyerQuestionnaire->joint_cowners) && $offer->buyerQuestionnaire->joint_cowners) {
                                $buyerPartners = explode(',',
                                    $offer->buyerQuestionnaire->partners);
                            }
                            ?>
                            <tr>
                            <td><p><strong>Seller Full Name(s) :</strong><span class=""> 1.  {{getFullName($offer->seller)}}
                                        @if(isset($sellerPartners) && !empty($sellerPartners))
                                        @foreach($sellerPartners as $key=>$partner)
                                        <span class="">  {{$key+2}}.  {{getSinglePartnerName($sellerPartners)}}</span>
                                        @endforeach
                                        @endif </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Buyer Full Name(s) :</strong> <span class="">1.  {{getFullName($offer->buyer)}}
                                        @if(isset($buyerPartners)  && !empty($sellerPartners))
                                        @foreach($buyerPartners as $key=>$partner)
                                        <span class="">  {{$key+2}}.  {{getSinglePartnerName($buyerPartners)}}</span>
                                        @endforeach
                                        @endif   </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Property Information  :</strong> {{$offer->property->architechture->describe_your_home??"NA"}} </p></td>
                            </tr> 
                            <tr>
                            <td><p><strong>Street Address :</strong><span> {{$offer->property->street_address??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>City, State, Zip:</strong> <span>{{getCityName($offer->property->city_id)}}, {{findState($offer->property->state_id)}}, {{findZipCode($offer->property->zip_code_id)}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Earnest Money Required :</strong> <span>{{isset($offer->sellerQuestionnaire->amount_for_earnest_money)?('$'.$offer->sellerQuestionnaire->amount_for_earnest_money):"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Special Stipulations  :</strong> <span>NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(A) :</strong><span> {{$offer->percentage_of_price?trans('strings.frontend.property.sale.stipulationPercentageA',['value'=>$offer->percentage_of_price]):($offer->fixed_amount?trans('strings.frontend.property.sale.stipulationFixedA',['value'=>$offer->fixed_amount]):"NA")}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(B) :</strong> {!! $offer->sellerQuestionnaire->property_vacant_date?trans('strings.frontend.property.sale.stipulationB',['value'=>$offer->sellerQuestionnaire->property_vacant_date]):"<span>NA</span>" !!}</p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(C) :</strong><span> {{$offer->contingencies_explain??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Real Estate Commisions :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Seller's Realtor :</strong><span> {{$offer->sellerQuestionnaire->agent_name??"NA"}}</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Commision Due (To be paid by the seller) :</strong><span> {{$offer->sellerQuestionnaire->commission??"NA"}}% </span></p></td>
                            </tr>
                            <tr> 
                            <td><p><strong>Estimated Closing Date:</strong><span> {{$offer->sellerQuestionnaire->offer_expiration??$offer->created_at->addMonth()}}</span></p></td>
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
