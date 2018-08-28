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
                            <td> <p><strong>Price  :</strong> <span>22 </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Listing Type :</strong> <span>Sale</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Seller Full Name(s) :</strong><span class=""> 1.  freezylist seller name </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Buyer Full Name(s) :</strong> <span class="">1.  freezylist seller name   </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Property Information  :</strong><span> NA </span></p></td>
                            </tr> 
                            <tr>
                            <td><p><strong>Street Address :</strong><span> dsfdf</span></p></td> 
                            </tr>
                            <tr>
                            <td><p><strong>City, State, Zip:</strong> <span>fsdrhtyk</span></p></td> 
                            </tr>
                            <tr>
                            <td><p><strong>Earnest Money Required :</strong> <span>$22</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Special Stipulations  :</strong> <span>NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(A) :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(B) :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Stipulations(C) :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Real Estate Commisions :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Seller's Realtor :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Commision Due (To be paid by the seller) :</strong><span> NA% </span></p></td>
                            </tr>
                            <tr> 
                            <td><p><strong>Estimated Closing Date:</strong><span> 20 July 2018</span></p></td>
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
