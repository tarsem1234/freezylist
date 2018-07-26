@extends ('frontend.layouts.app')
@section ('title', ('questions set for seller'))

@section('after-styles')
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
@endsection 
@section('content')

<div class="dashboard-page register-page make-an-offer dis-que">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row panel"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text">
                                    <h2>Step 1 of 6: Seller Questionnaire</h2>
                                </div>                                  

                            </div>
                            {{ Form::open(['route' => 'frontend.saveSellerQuestionnaire', 'class' => 'row col-md-12 col-xs-12 col-sm-12 col-lg-12 form-horizontal', 'role' => 'form', 'method' => 'post']) }}
                            <div class="form-group">
                                    <div class="col-md-12">
                                        <h4 id="attorney-div">1. Do you require any earnest money? These funds are not required, and if collected must be deposited to your attorney or a joint trust. </h4 >
                                        <input type="radio" id="attorneyYes" name="earnest_money" value="{{config('constant.inverse_seller_questionnaire.Yes')}}" required="required">
                                        <label for="attorneyYes"><p>Yes</p></label>

                                        <input type="radio" id="attorneyNo" name="earnest_money" value="{{config('constant.inverse_seller_questionnaire.No')}}">
                                        <label for="attorneyNo"><p>No</p></label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="attorney" style="display: none">
                                    <div class="form-group">                                                                                                      
                                        <div class="col-sm-12">
                                            <p class="col-sm-12"> a. If Yes, What amount?</p>
                                            <input type="number" class="form-control amount_for_earnest_money" id=""  name="amount_for_earnest_money" value="">
                                            <p>(Generally $1,000 or &lt;1% of the sales price). </p>
                                        </div>
                                        <div class="col-sm-12">
                                            <p class="col-sm-12"> b.  If Yes, Where will the funds be deposited?</p>
                                            <input type="text" class="form-control amount_for_earnest_money" id=""  name="where_funds_deposited" value="">
                                        </div>                                                                                    
                                    </div> 
                                </div>

                                <div class="form-group">
                                    <h4 class="col-sm-12">2.  Are there any household items included in the sale (ie: Refrigerator, Furniture, Range Oven, Dish-Washer, Microwave, TV Console, Living Room Sofa, Etc. etc)?</h4>
                                    <div class="col-sm-12">
                                        <textarea type="text" rows="4" id="optional_message" class="form-control text-height" id="text-form-input" required name="household_items" value=""></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>3. Do you have a Real Estate Agent?</h4>

                                        <input type="radio" id="AgentYes" name="real_estate_agent" value="{{config('constant.inverse_seller_questionnaire.Yes')}}" required="required">
                                        <label for="AgentYes"><p>Yes</p></label>

                                        <input type="radio" id="AgentNo" name="real_estate_agent" value="{{config('constant.inverse_seller_questionnaire.Yes')}}">
                                        <label for="AgentNo"><p>No</p></label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="Agent" style="display: none">
                                    <div class="form-group">
                                        <p class="col-sm-12 offer-text">If Yes, What is the Real Estate Firm's Name:</p>
                                        <div class="col-sm-12">
                                            <input type="text" autofocus="autofocus" class="form-control real_estate_agent_name" id=""  name="real_estate_firm_name" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <p class="col-sm-12 offer-text">What Percentage of Sales Price/Fixed Commission is owed to the Realtor?</p>
                                        <div class="col-sm-12">
                                            <input class="form-control real_estate_agent_name" min="0" placeholder="" name="commission" type="number" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <p class="col-sm-12 offer-text">What is the contact information for the Realtor </p>       
                                        <div class="col-md-12">
                                            <input class="form-control" placeholder="Full Name" name="name" type="text">
                                        </div><!--col-md-12-->
                                        <div class="col-md-12 offer-text">
                                            <input class="form-control seller_phone" min="0" placeholder="Phone" name="phone" type="number" value=" ">
                                        </div><!--col-md-12-->
                                    </div> 
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>4.  Property Occupancy/Possession Questions?</h4>
                                        <p class="offer-text"> Is the property currently occupied by a tenant (Leased)? </p>
                                        <p class="offer-text">OR </p>
                                        <p class="offer-text">Will you (The seller) require additional time AFTER CLOSING to vacate the property?</p>
                                        <input type="radio" id="OccupancyYes" name="houseowners_associations" value="{{config('constant.inverse_seller_questionnaire.Yes')}}" required="required">
                                        <label for="OccupancyYes"><p>Yes</p></label>
                                        <input type="radio" id="OccupancyNo" name="houseowners_associations" value="{{config('constant.inverse_seller_questionnaire.No')}}">
                                        <label for="OccupancyNo"><p>No</p></label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="Occupancy" style="display: none">
                                    <div class="form-group">                                    
                                        <div class="col-sm-12">
                                            <p>Date seller acquired the property: </p>
                                            <input type="text" id="datetimepicker" class="form-control" placeholder="" name="property_vacant_date"  value="">
                                        </div>
                                    </div>
                                </div> 
                                <div class="form-group btns-green-blue">
                                    <div class="col-sm-12">
                                        <a href="{{route('frontend.addSignersContractSaleSeller')}}" class="btn btn-default" name="submit1" id="inputbutton">Next</a>
                                        <input type="reset" class="btn btn-default btn-green" id="inputbutton" value="Reset">
                                    </div>
                                </div>
                            {{Form::close()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('after-scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/jquery.datetimepicker.min.css" />

<!-- Here by using Id selector the datetime picker will load on this input element -->


<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/build/jquery.datetimepicker.full.min.js"></script>
<script src="http://cdn.craig.is/js/rainbow-custom.min.js"></script>
<script>
$(document).ready(function () {
    $.datetimepicker.setLocale('pt-BR');
    $('#datetimepicker').datetimepicker();


    $("#attorneyYes").click(function () {
        $("#attorney").show();
    });

    $("#attorneyNo").click(function () {
        $(".amount_for_earnest_money").val('');
        $("#attorney").hide();
    });
    $("#AgentYes").click(function () {
        $("#Agent").show();
    });

    $("#AgentNo").click(function () {
        $("#Agent input").val('');
        $("#Agent").hide();
    });

    $("#OccupancyYes").click(function () {
        $("#Occupancy").show();
    });

    $("#OccupancyNo").click(function () {
        $("#Occupancy input").val('');
        $("#Occupancy").hide();
    });
    $(':input[type=number]').on('mousewheel', function (e) {
        $(this).blur();
    });
});
</script>
@endsection


