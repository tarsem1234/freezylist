@extends ('frontend.layouts.app')
@section ('title', ('Summary Key Terms For Buyer'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
{{ Html::style(mix('css/contract_tools.css')) }} 
@endsection
@section('content')
<div class="container register-page offers-page">
    <div class="container">
        <div class="row col-lg-12">
            <div> <h4>Summary of Terms</h4></div>
            <div id="mymessagesviewreply-box">
                <div>
                    <table>
                        <tbody>
                            <tr>
                            <td> <p><strong>$Rent/Month :</strong> <span> $90,000  </span></p></td>
                            </tr>
                       
                            <tr>
                            <td><p><strong>Landlord Full Name(s) :</strong><span class=""> 1. freezylist seller name</span> <span class="">  2.  freezylist seller name </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Tenant Full Name(s):</strong> <span class="">1. Jhon  </span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Property Information  :</strong></p></td>
                            </tr> 
                            <tr>
                            <td><p><strong>Street Address :</strong><span> dsfdf</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>City, State, Zip:</strong> <span>fsdrhtyk</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Security Deposit Required :</strong> <span>$1000</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Lease Term :</strong></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Begin Date :</strong><span> 2018-08-30</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>End Date :</strong><span> 2018-018-30</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Contingency  :</strong><span> NA</span></p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Furnishings :</strong><span> sdfdgft</span></p></td>
                            </tr>
                            <tr>
                            <td><p class="para-text"><strong>Pet Policy : </strong>A reasonable number of pets or animals are allowed to be kept in or about the Premises. If this privilege is abused, the Landlord may revoke this privilege upon thirty (30) days notice. The animals that may be permitted are as follows: Dog/Cat- Non-refundable Pet fee of $500. Any other pets must be given written consent by the landlord before being kept on the premises.</p></td>
                            </tr>
                            <tr>
                            <td><p><strong>Landlord Provided Services/Utilities :</strong><span> asdfdgfhjk</span></p></td>
                            </tr>
                           
                        </tbody>
                    </table>                    
                    <div class="form-group">
                        <div class="checkbox"> 
                            <p class="align-left"><strong>I have reviewed the above (summary) terms and agree this information is correct to the best of my knowledge. Further, I understand that Freezyist.com is not providing legal guidance and recommends I consult with an attorney regarding these and other relevant legal matters.</strong>
                                </p> 
                            <input type="checkbox" class="styled-checkbox"  data-rule-required="true" data-msg-required="You must select option" name="agree" id="agree" value="Y" aria-required="true">
                            <label for="agree"><b>I Understand and Agree</b></label>
                        </div>                                   
                    </div>                     
                    <div class="bottom_btns pull-right btns-green-blue">
                        <a type="submit" href="{{route('frontend.thankYouForReviewSummaryKeyTerms')}}" class="button btn btn-blue">Proceed To Review Documents</a>
                    </div>
                </div>
            </div> 
        </div><!--</row>-->
    </div><!--</container>-->
</div><!--</offers-page>-->
@endsection


