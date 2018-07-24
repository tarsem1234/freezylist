@extends ('frontend.layouts.app')
@section ('title', ('questions set for seller'))

@section('after-styles')
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
@endsection 
@section('content')

<div class="dashboard-page register-page make-an-offer">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row panel"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text">
                                    <h2><i class="fa fa-chevron-right" aria-hidden="true"></i>Step 1 of 6) Seller Questionnaire</h2>
                                </div>                                  

                            </div>
                            <form class="row col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label id="attorney-div">A) Do you require any earnest money? These funds are not required, and if collected must be deposited to your attorney or a joint trust. </label>

                                        <input type="radio" id="attorneyYes" name="amount_for_earnest_money" value="Yes">
                                        <label for="attorneyYes">Yes</label>

                                        <input type="radio" id="attorneyNo" name="amount_for_earnest_money" value="No">
                                        <label for="attorneyNo">No</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="attorney" style="display: none">

                                    <div class="form-group">                                                                                                      
                                        <div class="col-sm-12">
                                            <label class="col-sm-12"> a) If Yes, What amount?</label>
                                            <input type="text" class="form-control" id=""  name="amount_for_earnest_money" value="22">
                                            <p class="offer-text">(Generally $1,000 or &lt;1% of the sales price). </p>
                                        </div>
                                        <div class="col-sm-12">
                                            <label class="col-sm-12"> b) If Yes, Where will the funds be deposited?</label>
                                            <input type="text" class="form-control" id=""  name="where_funds_deposited" value="xyz">
                                        </div>                                                                                    
                                    </div> 
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-12">B) Are there any household items included in the sale (ie: Refrigerator, Furniture, Range Oven, Dish-Washer, Microwave, TV Console, Living Room Sofa, Etc. etc)?</label>
                                    <div class="col-sm-12">
                                        <textarea type="text" rows="4" id="optional_message" class="form-control text-height" id="text-form-input"  name="real_estate_agent_name" value=""></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>C)Do you have a Real Estate Agent?</label>

                                        <input type="radio" id="AgentYes" name="real_estate_agent_name" value="Yes">
                                        <label for="AgentYes">Yes</label>

                                        <input type="radio" id="AgentNo" name="real_estate_agent_name" value="No">
                                        <label for="AgentNo">No</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="Agent" style="display: none">
                                    <div class="form-group">
                                        <label class="col-sm-12 offer-text">If Yes, What is the Real Estate Firm's Name:</label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" id=""  name="real_estate_agent_name" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-12 offer-text">What Percentage of Sales Price/Fixed Commission is owed to the Realtor?</label>
                                        <div class="col-sm-12">
                                            <input class="form-control" min="0" placeholder="" name="commission" type="number" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-12 offer-text">What is the contact information for the Realtor </label>       
                                        <div class="col-md-12">
                                            <input class="form-control" required="required" autofocus="autofocus" placeholder="Full Name" name="name" type="text">
                                        </div><!--col-md-12-->
                                        <div class="col-md-12 offer-text">
                                            <input class="form-control" min="0" placeholder="Phone" name="phone" type="number" value=" ">
                                        </div><!--col-md-12-->
                                    </div> 
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>D) Property Occupancy/Possession Questions?</label>
                                        <p class="offer-text"> Is the property currently occupied by a tenant (Leased)? </p></br>
                                        <p class="offer-text">OR </p></br>
                                        <p class="offer-text">Will you (The seller) require additional time AFTER CLOSING to vacate the property?</p></br>
                                        <input type="radio" id="OccupancyYes" name="houseowners_associations" value="Yes">
                                        <label for="OccupancyYes">Yes</label>
                                        <input type="radio" id="OccupancyNo" name="houseowners_associations" value="No">
                                        <label for="OccupancyNo">No</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="Occupancy" style="display: none">
                                    <div class="form-group">                                    
                                        <div class="col-sm-12">
                                            <label>2. Date seller acquired the property: </label>
                                            <input type="text" id="datetimepicker" class="form-control" placeholder="" name="date_of_occupancy"  value="">
                                        </div>
                                    </div>
                                </div> 
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <input type="submit" class="btn btn-default" name="submit1" id="inputbutton" value="Next">
                                        <input type="reset" class="btn btn-default" id="inputbutton" value="Reset">
                                    </div>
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
        });
        $("input[name='real_estate_agent_name']").click(function () {
            if ($("#AgentYes").is(":checked")) {
                $("#Agent").show();
            } else {
                $("#Agent").hide();
            }
        });
        $("input[name='houseowners_associations']").click(function () {
            if ($("#OccupancyYes").is(":checked")) {
                $("#Occupancy").show();
            } else {
                $("#Occupancy").hide();
            }
        });

        $("#attorneyYes").click(function () {
            if ($("#attorneyYes").is(":checked")) {
                $("#attorney").show();
            } else {
                $("#attorney").hide();
            }
        });
        </script>
    @endsection


