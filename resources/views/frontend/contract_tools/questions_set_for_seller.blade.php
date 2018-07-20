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
                                    <h2><i class="fa fa-chevron-right" aria-hidden="true"></i>Property Condition Disclosure</h2>
                                </div>                                  

                            </div>
                            <form class="row col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>A) Do you require any earnest money? These funds are not required, and if collected must be deposited to your attorney or a joint trust. </label>

                                        <input type="radio" id="chkYes" name="amount_for_earnest_money" value="Yes">
                                        <label for="chkYes">Yes</label>

                                        <input type="radio" id="chkNo" name="amount_for_earnest_money" value="No">
                                        <label for="chkNo">No</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="attorney" style="display: none">


                                    <div class="form-group">                        
                                        <div class="col-sm-12">
                                            <span>a) </span>If Yes, What amount?

                                            <input type="text" class="form-control" id="text-form-input"  name="amount_for_earnest_money" value="22">

                                            (Generally $1,000 or &lt;1% of the sales price). <br>

                                            <span>b) </span>If Yes, Where will the funds be deposited?

                                            <input type="text" class="form-control" id="text-form-input" name="where_funds_deposited" value="xyz">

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

                                    If Yes, What is the Real Estate Firm's Name:

                                    <input type="text" class="" id="text-form-input" style="width: 200px;" name="real_estate_agent_name" value="">

                                    <br>

                                    What Percentage of Sales Price/Fixed Commission is owed to the Realtor?

                                    <input type="text" class="" id="text-form-input" style="width: 200px;" name="commission" value="">

                                    <br>

                                    What is the contact information for the Realtor -<br>

                                    Name:

                                    <input type="text" class="" id="text-form-input" style="width: 200px;" name="realtorname" value="">

                                    Phone:

                                    <input type="text" class="" id="text-form-input" style="width: 200px;" name="realtorphone" value="">


                                    <div class="form-group">                        
                                        <div class="col-sm-12">


                                        </div>
                                    </div>


                                </div>



                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>D) Property Occupancy/Possession Questions?</label>

                                        <input type="radio" id="OccupancyYes" name="houseowners_associations" value="Yes">
                                        <label for="OccupancyYes">Yes</label>

                                        <input type="radio" id="OccupancyNo" name="houseowners_associations" value="No">
                                        <label for="OccupancyNo">No</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="Occupancy" style="display: none">


                                    <div class="form-group">                        
                                        <div class="col-sm-12">


                                        </div>
                                    </div>


                                </div>



  <div class="form-group">
                                    <div class="col-md-12">
                                        <label>7. Is there a Homeowners Association (HOA) which has any authority over the subject property?</label>

                                        <input type="radio" id="chkYes" name="houseowners_associations" value="Yes">
                                        <label for="chkYes">Yes</label>

                                        <input type="radio" id="chkNo" name="houseowners_associations" value="No">
                                        <label for="chkNo">No</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="house" style="display: none">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <label>Name &amp; address of HOA:</label>
                                            <input type="text" class="form-control" id=""  name="name_address" value="">
                                        </div>
                                    </div>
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
<script>
    $(document).ready(function () {

    });
</script>
<script>
     $(document).ready(function () {
        $("input[name='houseowners_associations']").click(function () {
            if ($("#chkYes").is(":checked")) {
                $("#house").show();
            } else {
                $("#house").hide();
            }
        });
        
    $(document).ready(function () {
        $("input[name='amount_for_earnest_money']").click(function () {
            if ($("#chkYes").is(":checked")) {
                $("#attorney").show();
            } else {
                $("#attorney").hide();
            }
        });

        $("input[name='real_estate_agent_name']").click(function () {
            if ($("#Agentyes").is(":checked")) {
                $("#Agent").show();
            } else {
                $("#Agent").hide();
            }
        });
    });
    
     $("input[name='real_estate_agent_name']").click(function () {
            if ($("#Occupancyes").is(":checked")) {
                $("#Occupancy").show();
            } else {
                $("#Occupancy").hide();
            }
        });
    });


</script>
@endsection


