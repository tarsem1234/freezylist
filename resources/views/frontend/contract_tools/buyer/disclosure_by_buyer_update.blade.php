@extends ('frontend.layouts.app')
@section ('title', ('Disclosure By Seller Update'))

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
                                    <h2>Property Condition Disclosure</h2>
                                </div>                                  
                                <h4>INSTRUCTIONS TO THE SELLER</h4>
                            </div>
                            <form>
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <p class="offer-text">Complete this form yourself and answer each question to the best of your knowledge. If an answer is an estimate, clearly label it as such. Explain any YES answers and describe the nature and extent of any defects or repairs. If more space is needed, attach additional sheets. You may also attach any documents pertaining to repairs or corrections. The Seller hereby authorizes any real estate licensee involved in this transaction to provide a copy of this statement to any person or entity in connection with any actual or anticipated sale of the subject property.</p>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <h4 for="" class="col-sm-12 control-label"> 1. Property age: </h4>
                                    <div class="col-sm-12">
                                        <input type="number" class="form-control" min="0" name="propertyage" value="30">
                                    </div>
                                </div>

                                <div class="form-group">                                    
                                    <div class="col-sm-12">
                                        <h4>2. Date seller acquired the property: </h4>
                                        <input type="text" id="datetimepicker" class="form-control" placeholder="" name="date_of_occupancy"  value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>3. Does seller currently occupy the property?Any Contingencies?</h4>
                                        <input type="radio" name="occupy" id="occupies" value="Seller occupies property">
                                        <label for="occupies"><p>Seller occupies property</p></label>
                                        <input type="radio" name="occupy" id="notoccupies" value="Seller does not occupy property">
                                        <label for="notoccupies"><p>Seller does not occupy property</p></label>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <h4>4. If not currently seller-occupied, how long has it been since the seller did occupy the property, if ever?</h4>
                                        <input type="number" class="form-control" min="0" name="howlong" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>5. The property is a</h4>
                                        <input type="radio" name="propertyis" id="site-built" value="site-built home">
                                        <label for="site-built"><p>site-built home</p> </label>
                                        <input type="radio" name="propertyis" id="non-site-built" value="non-site-built home"> 
                                        <label for="non-site-built"><p>non-site-built home<span class="offer-text">(e.g. - modular, manufactured, mobile) </span></p> </label>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>6. Roof type</h4> 
                                        <p>a.  composition asphalt shingle, wood, metal, tile</p>
                                        <input type="text" class="form-control"  name="rooftype" value="">
                                        <p>b. Approx. age of roof</p>
                                        <input type="number" class="form-control" min="0" name="roofage" value="">

                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>7. Is there a Homeowners Association (HOA) which has any authority over the subject property?</h4>

                                        <input type="radio" id="chkYes" name="houseowners_associations" value="Yes">
                                        <label for="chkYes">Yes</label>

                                        <input type="radio" id="chkNo" name="houseowners_associations" value="No">
                                        <label for="chkNo">No</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div id="house" style="display: none">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <p>Name &amp; address of HOA:</p>
                                            <input type="text" class="form-control" id=""  name="name_address" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-6">
                                            <p>Monthly Dues:</p>
                                            <input type="number" class="form-control" min="0"  name="monthly_dues" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="col-md-6">
                                            <p>Transfer Fees:</p>
                                            <input type="number" class="form-control" min="0"  name="transfer_fees" value="">              
                                        </div>
                                    </div>

                                    <div class="form-group">                        
                                        <div class="col-sm-12">
                                            <p>Special Assessments:</p>
                                            <input type="text" class="form-control" id=""  name="special_assessments" value="">
                                        </div>
                                    </div>


                                </div> 

                                <div class="form-group">
                                    <div class="col-md-12 col-sm-12 col-xs-12">                                      
                                        <label>A. The property includes the items checked below: </label>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Range" value="Range">
                                            <label for="Range">Range </label>

                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Spa" value="Range">
                                            <label for="Spa">Spa/Whirlpool Tub  </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Streets" value="Spa/Whirlpool Tub">
                                            <label for="Streets">Access to Public Streets </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Microwave" value="Microwave">
                                            <label for="Microwave">Microwave</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Tub" value="Hot Tub">
                                            <label for="Tub"> Hot Tub </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Termite" value="Current Termite Contract">
                                            <label for="Termite"> Current Termite Contract </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Disposal" value="Garbage Disposal">
                                            <label for="Disposal"> Garbage Disposal  </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" id="Sauna" name="property_includes[]" value="Sauna">
                                            <label for="Sauna"> Sauna </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Compactor" value="Trash Compactor">
                                            <label for="Compactor"> Trash Compactor</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Water" value="Water Softener">
                                            <label for="Water"> Water Softener</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Wiring" value="220 Volt Wiring">
                                            <label for="Wiring"> 220 Volt Wiring </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Hookups" value="Washer/Dryer Hookups">
                                            <label for="Hookups"> Washer/Dryer Hookups</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Window" value="Window Screens">
                                            <label for="Window"> Window Screens</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Fireplace" value="Fireplace">
                                            <label for="Fireplace"> Fireplace  <span id='main-fireplace' style="display: none"> 
                                                    (How many? <input type="number" min="0" class="readonly" id="text-form-input" name="howmany" value="">
                                                    )</span></label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Starter-Fireplace" value="Gas Starter for Fireplace">
                                            <label for="Starter-Fireplace"> Gas Starter for Fireplace</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Logs" value="Gas Fireplace Logs">
                                            <label for="Logs"> Gas Fireplace Logs</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Decking" value="Patio/Decking/Gazebo">
                                            <label for="Decking"> Patio/Decking/Gazebo </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Irrigation" value="Irrigation System">
                                            <label for="Irrigation"> Irrigation System </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Cooking" value="Installed Outdoor Cooking Grill">
                                            <label for="Cooking"> Installed Outdoor Cooking Grill  </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Intercom" value="Intercom">
                                            <label for="Intercom"> Intercom </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Rain" value="Rain Gutters">
                                            <label for="Rain">  Rain Gutters  </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Sump" value="Sump Pump">
                                            <label for="Sump"> Sump Pump </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="key" value="A key to all exterior doors">
                                            <label for="key">A key to all exterior doors  </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>



                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Carport" value="Carport">
                                            <label for="Carport">Carport </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Smoke" value="Smoke Detector">
                                            <label for="Smoke">Smoke Detector/Fire Alarm </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Wall/Window" value="Burglar Alarm/Security System">
                                            <label for="Wall/Window">Wall/Window Air Conditioning</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Central-Heating" value="Burglar Alarm/Security System">
                                            <label for="Central-Heating"> Central Heating</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Landscaping" value="All Landscaping and Outdoor Lighting">
                                            <label for="Landscaping"> All Landscaping and Outdoor Lighting</label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Pool" value="Pool">
                                            <label for="Pool">Pool  </label>
                                        </div>
                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                            <input type="radio" name="pool" id="In-ground" value="In-ground">
                                            <label for="In-ground">In-ground </label>                          
                                            <input type="radio" name="pool" id="Above-ground" value="Above-ground">
                                            <label for="Above-ground">Above-ground </label>         
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Garage" value="Garage">
                                            <label for="Garage">Garage</label> 
                                        </div>
                                        <div class="col-md-12 col-sm-12 col-xs-12">                                               
                                            <input type="radio" name="garage" id="Attached" value="Attached">
                                            <label for="Attached">Attached </label>

                                            <input type="radio" name="garage" id="Not-Attached" value="Not Attached">
                                            <label for="Not-Attached"> Not Attached</label>                   
                                        </div>                   
                                    </div>
                                </div><!--col-md-12-->



                                <div class="form-group">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox"  name="property_includes[]" id="Opener" value="Garage Door Opener">                                           
                                            <label for="Opener"> Garage Door Opener(s) and remotes.  <span id='remotes' style="display: none"> 
                                                    (How many remotes?<input type="number" min="0" class="readonly" id="text-form-input" name="how_many_remotes"  value="">
                                                    )</span></label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Alarm" value="Burglar Alarm/Security System">
                                            <label for="Alarm">Burglar Alarm/Security System including components and controls </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Antenna" value="TV Antenna/Satellite Dish">
                                            <label for="Antenna"> TV Antenna/Satellite Dish excluding components  </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Vacuum" value="Central Vacuum System and attachments">
                                            <label for="Vacuum"> Central Vacuum System and attachments </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Heat-Pump" value="Heat Pump">
                                            <label for="Heat-Pump">Heat Pump <span id='Heat-Pump-many' style="display: none"> (Approx. age:
                                                    <input type="number" class="readonly" min="0"  name="heat_pump_age" value="">)</span></label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="col-lg-12">                              
                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12"> 
                                            <div class="checkbox">                                       
                                                <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="CH" value="Central Heating">
                                                <label for="CH">Central Heating <span id='CH-many' style="display: none">(Age:
                                                        <input type="number" min="0" class="readonly" id="text-form-input"  name="central_heating_age" value="">)
                                                        <span class="pull-right-div">
                                                            <input type="checkbox" class="styled-checkbox" id="Electric" name="property_includes[]" value="CHElectric">
                                                            <label for="Electric">Electric</label>
                                                            <input type="checkbox" class="styled-checkbox" id="Gas" name="property_includes[]" value="CHGas">
                                                            <label for="Gas">Gas</label>
                                                            <input type="checkbox" class="styled-checkbox" id="Other" name="property_includes[]" name="property_includes[]" value="CHOther">
                                                            <label for="Other">Other:</label>
                                                        </span>
                                                    </span></label>
                                            </div>
                                        </div>
                                    </div>
                                </div> 


                                <div class="col-lg-12">                              
                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12"> 
                                            <div class="checkbox">                                       
                                                <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="CA" value="Central Air Conditioning">
                                                <label for="CA">Central Air Conditioning <span id='CA-many' style="display: none">(Age:
                                                        <input type="number" class="readonly" min="0" id="text-form-input" name="central_heating_age" value="">)
                                                        <span class="pull-right-div">
                                                            <input type="checkbox" class="styled-checkbox" id="AirElectric" name="property_includes[]" value="CACElectric">
                                                            <label for="AirElectric">Electric</label>
                                                            <input type="checkbox" class="styled-checkbox" id="AirGas" name="property_includes[]" value="CACGas">
                                                            <label for="AirGas">Gas</label>
                                                            <input type="checkbox" class="styled-checkbox" id="AirOther" name="property_includes[]" value="CACGas">
                                                            <label for="AirOther">Other:</label>
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">                              
                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12"> 
                                            <div class="checkbox">                                       
                                                <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="WH" value="Water Heater">
                                                <label for="WH"> Water Heater<span id='WH-many' style="display: none">  (Age:
                                                        <input type="number" min="0" class="readonly" id="text-form-input" name="water_heater_age" value="">)                                           

                                                        <span class="pull-right-div">
                                                            <input type="checkbox" class="styled-checkbox" id="WHElectric" name="property_includes[]" value="WHElectric">
                                                            <label for="WHElectric">Electric</label>
                                                            <input type="checkbox" class="styled-checkbox" id="WHGas" name="property_includes[]" value="WHGas">
                                                            <label for="WHGas">Gas</label>
                                                            <input type="checkbox" class="styled-checkbox" id="WHOther" name="property_includes[]" value="WHOther">
                                                            <label for="WHOther">Other:(solar, tankless, etc): </label>
                                                        </span>
                                                    </span></label>
                                            </div>
                                        </div> 
                                    </div>
                                </div>

                                <div class="col-lg-12">                              
                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12"> 
                                            <div class="checkbox">                                       
                                                <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="WSupply" value="Water Supply">
                                                <label for="WSupply">Water Supply<span id='WSupply-many' style="display: none">
                                                        <input type="checkbox" class="styled-checkbox" id="City-Water" name="property_includes[]" value="City Water">
                                                        <label for="City-Water">City Water </label>
                                                        <input type="checkbox" class="styled-checkbox" id="Privatew" name="property_includes[]" value="Private Well">
                                                        <label for="Privatew"> Private Well</label>
                                                        <input type="checkbox" class="styled-checkbox" id="Shared" name="property_includes[]" value="Shared Well">
                                                        <label for="Shared">Shared Well</label>
                                                        <input type="checkbox" class="styled-checkbox" id="oWater" name="property_includes[]" value="WSOther">
                                                        <label for="oWater">Other:  </label>
                                                    </span> </label> 
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">                              
                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12"> 
                                            <div class="checkbox">                                       
                                                <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Sewer-Disposal"  name="property_includes[]"  value="Sewage Disposal">
                                                <label for="Sewer-Disposal">Sewage Disposal<span id='Sewer-Disposal-option' style="display: none">
                                                        <span>
                                                            <input type="checkbox" class="styled-checkbox" id="Sewer" name="property_includes[]" value="City Sewer">
                                                            <label for="Sewer">City Sewer</label>
                                                            <input type="checkbox" class="styled-checkbox" id="Septic" name="property_includes[]" value="Septic Tank">
                                                            <label for="Septic">Septic Tank</label>
                                                            <input type="checkbox" class="styled-checkbox" id="STEP" name="property_includes[]" value="STEP System">
                                                            <label for="STEP">STEP System  </label>
                                                            <input type="checkbox" class="styled-checkbox" id="SDOther" name="property_includes[]" value="SDOther">
                                                            <label for="SDOther">Other</label>
                                                        </span>
                                                    </span>

                                                </label> 
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">                              
                                    <div class="form-group row">
                                        <div class="col-md-12 col-sm-12 col-xs-12"> 
                                            <div class="checkbox">                                       
                                                <input type="checkbox" class="styled-checkbox" name="property_includes[]" id="Gas-Supply"  value="Gas Supply">
                                                <label for="Gas-Supply">Gas Supply<span id='Gas-Supply-many' style="display: none">
                                                        <input type="checkbox" class="styled-checkbox" id="Utility" name="property_includes[]" value="Utility">
                                                        <label for="Utility">Utility</label>
                                                        <input type="checkbox" class="styled-checkbox" id="Propane-Tank" name="property_includes[]" value="Propane Tank">
                                                        <label for="Propane-Tank"> Propane Tank</label>      
                                                        <input type="checkbox" class="styled-checkbox" id="GSOther" name="property_includes[]" value="GSOther">
                                                        <label for="GSOther">Other:</label>    
                                                    </span></label> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-12">Other items included:</label>
                                    <div class="col-sm-12">
                                        <textarea type="text" rows="4" id="optional_message" class="form-control text-height" id="text-form-input"  name="other_items_included" value=""></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>To the best of seller's knowledge, are any in Part A above NOT in operating condition:</label></br>
                                        <input type="radio" class="makeofferradio" id="selleryes" name="bsknowledge" value="Yes">
                                        <label for="selleryes">Yes</label>
                                        <input type="radio" class="makeofferradio" id="sellerNo" name="bsknowledge" value="No">
                                        <label for="sellerNo">No</label>
                                    </div><!--col-md-12-->
                                </div>     


                                <div id="seller" style="display: none">
                                    <div class="form-group">
                                        <label class="col-sm-12">If Yes, Please Explain:</label>
                                        <div class="col-sm-12">
                                            <textarea type="text" rows="12" id="seller" class="form-control" name="bsknowledge"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label>B. Is Seller AWARE of any defects or malfunctions in any of the following?</label>
                                    </div><!--col-md-12-->
                                </div>    

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <table class="table table-bordered" id="Seller-checkbox-table">
                                            <thead>
                                                <tr>
                                                <th></th>
                                                <th>Yes</th>
                                                <th>No</th>
                                                <th>N/A</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                <td>Interior Walls</td>
                                                <td>                                              
                                                    <input type="radio" name="interior_walls" id="interior_wallsyes" value="Yes">
                                                <label for="interior_wallsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="interior_walls" id="interior_wallsNo" value="No">
                                                    <label for="interior_wallsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="interior_walls" id="interior_wallsNA" value="NA">
                                                    <label for="interior_wallsNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>Ceilings</td>
                                                <td>                                              
                                                    <input type="radio" name="Ceilings" id="Ceilingsyes" value="Yes">
                                                <label for="Ceilingsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Ceilings" id="CeilingsNo" value="No">
                                                    <label for="CeilingsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Ceilings" id="CeilingsNA" value="NA">
                                                    <label for="CeilingsNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>Floors</td>
                                                <td>                                              
                                                    <input type="radio" name="Floors" id="Floorsyes" value="Yes">
                                                <label for="Floorsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Floors" id="FloorsNo" class="radio-btn-active" value="No">
                                                    <label for="FloorsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active"  name="Floors" id="FloorsNA" value="NA">
                                                    <label for="FloorsNA"></label>
                                                </label>
                                                </td>

                                                </tr>

                                                <tr>
                                                <td>Windows</td>
                                                <td>                                              
                                                    <input type="radio" name="Windows" id="Windowsyes" value="Yes">
                                                <label for="Windowsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Windows" id="WindowsNo" value="No">
                                                    <label for="WindowsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active"  name="Windows" id="WindowsNA" value="NA">
                                                    <label for="WindowsNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>Doors</td>
                                                <td>                                              
                                                    <input type="radio" name="Doors" id="Doorsyes" value="Yes">
                                                <label for="Doorsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Doors" id="DoorsNo" value="No">
                                                    <label for="DoorsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Doors" id="DoorsNA" value="NA">
                                                    <label for="DoorsNA"></label>
                                                </label>
                                                </td>

                                                </tr>

                                                <tr>
                                                <td>Insulation</td>
                                                <td>                                              
                                                    <input type="radio" name="Insulation" id="Insulationyes" value="Yes">
                                                <label for="Insulationyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Insulation" id="InsulationNo" value="No">
                                                    <label for="InsulationNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Insulation" id="InsulationNA" value="NA">
                                                    <label for="InsulationNA"></label>
                                                </label>
                                                </td>

                                                </tr>




                                                <tr>
                                                <td>Plumbing</td>
                                                <td>                                              
                                                    <input type="radio" name="Plumbing" id="Plumbingyes" value="Yes">
                                                <label for="Plumbingyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Plumbing" id="PlumbingNo" value="No">
                                                    <label for="PlumbingNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Plumbing" id="PlumbingNA" value="NA">
                                                    <label for="PlumbingNA"></label>
                                                </label>
                                                </td>

                                                </tr>

                                                <tr>
                                                <td>Sewer/Septic</td>
                                                <td>                                              
                                                    <input type="radio" name="Sewer/Septic" id="SewerSepticyes" value="Yes">
                                                <label for="SewerSepticyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Sewer/Septic" id="SewerSepticNo" value="No">
                                                    <label for="SewerSepticNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="SewerSeptic" id="SewerSepticNA" value="NA">
                                                    <label for="SewerSepticNA"></label>
                                                </label>
                                                </td>

                                                </tr>

                                                <tr>
                                                <td>Electrical System</td>
                                                <td>                                              
                                                    <input type="radio" name="Electrical System" id="Electricalyes" value="Yes">
                                                <label for="Electricalyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Electrical System" id="ElectricalNo" value="No">
                                                    <label for="ElectricalNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Electrical System" id="ElectricalNA" value="NA">
                                                    <label for="ElectricalNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>Exterior Walls</td>
                                                <td>                                              
                                                    <input type="radio" name="Exterior Walls" id="Exterioryes" value="Yes">
                                                <label for="Exterioryes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Exterior Walls" id="ExteriorNo" value="No">
                                                    <label for="ExteriorNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Exterior Walls" id="ExteriorNA" value="NA">
                                                    <label for="ExteriorNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>Roof</td>
                                                <td>                                              
                                                    <input type="radio" name="Roof" id="Roofyes" value="Yes">
                                                <label for="Roofyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Roof" id="RoofNo" value="No">
                                                    <label for="RoofNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Roof" id="RoofNA" value="NA">
                                                    <label for="RoofNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Basement</td>
                                                <td>                                              
                                                    <input type="radio" name="Basement" id="Basementyes" value="Yes">
                                                <label for="Basementyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Plumbing" id="BasementNo" value="No">
                                                    <label for="BasementNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Basement" id="BasementNA" value="NA">
                                                    <label for="BasementNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Foundation</td>
                                                <td>                                              
                                                    <input type="radio" name="Foundation" id="Foundationyes" value="Yes">
                                                <label for="Foundationyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Foundation" id="FoundationNo" value="No">
                                                    <label for="FoundationNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Foundation" id="FoundationNA" value="NA">
                                                    <label for="FoundationNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Slab</td>
                                                <td>                                              
                                                    <input type="radio" name="Slab" id="Slabyes" value="Yes">
                                                <label for="Slabyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Plumbing" id="SlabNo" value="No">
                                                    <label for="SlabNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Slab" id="SlabNA" value="NA">
                                                    <label for="SlabNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Driveway</td>
                                                <td>                                              
                                                    <input type="radio" name="Driveway" id="Drivewayyes" value="Yes">
                                                <label for="Drivewayyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Driveway" id="DrivewayNo" value="No">
                                                    <label for="DrivewayNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Driveway" id="DrivewayNA" value="NA">
                                                    <label for="DrivewayNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Sidewalks</td>
                                                <td>                                              
                                                    <input type="radio" name="Sidewalks" id="Sidewalksyes" value="Yes">
                                                <label for="Sidewalksyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Sidewalks" id="SidewalksNo" value="No">
                                                    <label for="SidewalksNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Sidewalks" id="SidewalksNA" value="NA">
                                                    <label for="SidewalksNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Central Heating</td>
                                                <td>                                              
                                                    <input type="radio" name="Central Heating" id="Heatingyes" value="Yes">
                                                <label for="Heatingyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Central Heating" id="HeatingNo" value="No">
                                                    <label for="HeatingNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Central Heating" id="HeatingNA" value="NA">
                                                    <label for="HeatingNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Heat Pump</td>
                                                <td>                                              
                                                    <input type="radio" name="Heat Pump" id="Pumpyes" value="Yes">
                                                <label for="Pumpyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Heat Pump" id="PumpNo" value="No">
                                                    <label for="PumpNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Heat Pump" id="PumpNA" value="NA">
                                                    <label for="PumpNA"></label>
                                                </label>
                                                </td>

                                                </tr>
                                                <tr>
                                                <td>Central Air Conditioning</td>
                                                <td>                                              
                                                    <input type="radio" name="Central Air Conditioning" id="Airyes" value="Yes">
                                                <label for="Airyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="Central Air Conditioning" id="AirNo" value="No">
                                                    <label for="AirNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="Central Air Conditioning" id="AirNA" value="NA">
                                                    <label for="AirNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>            
                                </div>

                                <div class="form-group">
                                    <label for="" class="col-sm-12 control-label">If any of the above in Part B are marked YES, please explain:</label>
                                    <div class="col-sm-12">
                                        <textarea rows="12" type="text" class="form-control text-height" id="" name="any_repairs"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="" class="col-sm-12 control-label">Please describe any repairs made by you or any previous owners of which you are aware (attach separate sheets if necessary):</label>
                                    <div class="col-sm-12">
                                        <textarea rows="12" type="text" class="form-control text-height" id="" name="any_repairs"></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-12 control-label">C. Is Seller AWARE of any of the following:</label>        
                                </div>   

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <table class="table table-bordered" id="Seller-checkbox-table">
                                            <thead>
                                                <tr>
                                                <th></th>
                                                <th>Yes</th>
                                                <th>No</th>
                                                <th>N/A</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                <td>1.Substances, materials or products which may be environmental hazards such as, but not limited to: asbestos,                         
                                                    radon gas, lead-based paint, fuel or chemical storage tanks, methamphetamine, contaminated soil or water,  
                                                    and/or known existing or past mold presence on the subject property? 
                                                </td>
                                                <td>                                              
                                                    <input type="radio" name="substances" id="substancesyes" value="Yes">
                                                <label for="substancesyes"></label>                     
                                                </td>                      
                                                <td><label class="radio-inline">
                                                    <input type="radio" name="substances" id="substancesNo" value="No">
                                                    <label for="substancesNo"></label>
                                                </label>
                                                </td>
                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="substances" id="substancesNA" value="NA">
                                                    <label for="substancesNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>2. Features shared in common with adjoining land owners with joint rights and obligations for use and maintenance   
                                                    (e.g. - driveways, private roads, walls, fences, wells, septic systems, etc)? </td>                                     
                                                <td>                                              
                                                    <input type="radio" name="features_shared" id="features_sharedyes" value="Yes">
                                                <label for="features_sharedyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="features_shared" id="features_sharedNo" value="No">
                                                    <label for="features_sharedNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="features_shared" id="features_sharedNA" value="NA">
                                                    <label for="features_sharedNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>3. Any authorized changes in roads, drainage or utilities affecting the property, or contiguous to the property?</td>
                                                <td>                                              
                                                    <input type="radio" name="any_authorized_changes" id="any_authorized_changesyes" value="Yes">
                                                <label for="any_authorized_changesyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_authorized_changes" id="any_authorized_changesNo" value="No">
                                                    <label for="any_authorized_changesNo"></label>
                                                </label>
                                                </td>
                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_authorized_changes" id="any_authorized_changesNA" value="NA">
                                                    <label for="any_authorized_changesNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>

                                                <tr>

                                                <td>4. Any changes since the most recent survey of the property was done? (Most recent survey of property:

                                                    <input type="text" class="readonly" id="text-form-input"  name="most_recent_survey" value="">

                                                    )</td>

                                                <td>                                              
                                                    <input type="radio" name="any_change_since_latest_survey" id="surveyyes" value="Yes">
                                                <label for="surveyyes"></label>                     
                                                </td>                     
                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_change_since_latest_survey" id="surveyNo" value="No">
                                                    <label for="surveyNo"></label>
                                                </label>
                                                </td>
                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_change_since_latest_survey" id="surveyNA" value="NA">
                                                    <label for="surveyNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>5. Any encroachments, easements, or similar items that may affect your ownership interest in the property?</td>

                                                <td>                                              
                                                    <input type="radio" name="any_encroachments" id="any_encroachmentsyes" value="Yes">
                                                <label for="any_encroachmentsyes"></label>                     
                                                </td>                     
                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_encroachments" id="any_encroachmentsNo" value="No">
                                                    <label for="any_encroachmentsNo"></label>
                                                </label>
                                                </td>
                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_encroachments" id="any_encroachmentsNA" value="NA">
                                                    <label for="any_encroachmentsNA"></label>
                                                </label>
                                                </td>


                                                </tr>



                                                <td>6. Room additions, structural modifications or other alterations or repairs made without necessary permits?</td>
                                                <td>                                              
                                                    <input type="radio" name="repairs" id="repairsyes" value="Yes">
                                                <label for="repairsyes"></label>                     
                                                </td>                     
                                                <td><label class="radio-inline">
                                                    <input type="radio" name="repairs" id="repairsNo" value="No">
                                                    <label for="repairsNo"></label>
                                                </label>
                                                </td>
                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="repairs" id="repairsNA" value="NA">
                                                    <label for="repairsNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>

                                                <td>7. Room additions, structural modifications, other alterations or repairs not in compliance with building codes?</td>
                                                <td>                                              
                                                    <input type="radio" name="repairs_with_building_codes" id="buildingyes" value="Yes">
                                                <label for="buildingyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="repairs_with_building_codes" id="buildingNo" value="No">
                                                    <label for="buildingNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="repairs_with_building_codes" id="buildingNA" value="NA">
                                                    <label for="buildingNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>

                                                <td>8. Landfill (compacted or otherwise) on the property or any portion thereof?</td>
                                                <td>                                              
                                                    <input type="radio" name="landfill" id="repairsyes" value="Yes">
                                                <label for="landfillyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="landfill" id="landfillNo" value="No">
                                                    <label for="landfillNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="landfill" id="landfillNA" value="NA">
                                                    <label for="landfillNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>9. Any settling from any cause, or slippage, sliding or other soil problems?</td>
                                                <td>                                              
                                                    <input type="radio" name="any_settling" id="settlingyes" value="Yes">
                                                <label for="settlingyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_settling" id="settlingNo" value="No">
                                                    <label for="settlingNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_settling" id="settlingNA" value="NA">
                                                    <label for="settlingNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>10. Flooding, drainage or grading problems?</td>
                                                <td>                                              
                                                    <input type="radio" name="problems" id="problemsyes" value="Yes">
                                                <label for="problemsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="problems" id="problemsNo" value="No">
                                                    <label for="problemsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="problems" id="problemsNA" value="NA">
                                                    <label for="problemsNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>11. Any requirement that flood insurance be maintained on the property?</td>
                                                <td>                                              
                                                    <input type="radio" name="requirement" id="requirementyes" value="Yes">
                                                <label for="requirementyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="requirement" id="requirementNo" value="No">
                                                    <label for="requirementNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="requirement" id="requirementNA" value="NA">
                                                    <label for="requirementNA"></label>
                                                </label>
                                                </td>                       
                                                </tr>

                                                <tr>
                                                <td>12. Any of the property located in a designated flood hazard area?</td>
                                                <td>                                              
                                                    <input type="radio" name="location" id="locationyes" value="Yes">
                                                <label for="locationyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="location" id="locationNo" value="No">
                                                    <label for="locationNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="location" id="locationNA" value="NA">
                                                    <label for="locationNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>13. Any past or present interior water intrusions(s), standing water within foundation and/or basement?</td>
                                                <td>                                              
                                                    <input type="radio" name="interior" id="interioryes" value="Yes">
                                                <label for="interioryes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="interior" id="interiorNo" value="No">
                                                    <label for="interiorNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="interior" id="repairsNA" value="NA">
                                                    <label for="interiorNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>14. Property or structural damage from fire, earthquake, floods, landslides, tremors, wind, storm, or wood                     
                                                    destroying organisms (such as termites, mold, etc.)?</td>
                                                <td>                                              
                                                    <input type="radio" name="structural_damage" id="structural_damageyes" value="Yes">
                                                <label for="structural_damageyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="structural_damage" id="structural_damageNo" value="No">
                                                    <label for="structural_damageNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="structural_damage" id="structural_damageNA" value="NA">
                                                    <label for="structural_damageNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>15. Any zoning violations, nonconforming uses and/or violations of "setback" requirements?</td>
                                                <td>                                              
                                                    <input type="radio" name="any_zoning_violations" id="any_zoning_violationsyes" value="Yes">
                                                <label for="any_zoning_violationsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_zoning_violations" id="any_zoning_violationsNo" value="No">
                                                    <label for="any_zoning_violationsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_zoning_violations" id="any_zoning_violationsNA" value="NA">
                                                    <label for="any_zoning_violationsNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>16. Neighborhood noise problems or other nuisances?</td>
                                                <td>                                              
                                                    <input type="radio" name="neighborhood_noise" id="neighborhood_noiseyes" value="Yes">
                                                <label for="neighborhood_noiseyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="neighborhood_noise" id="neighborhood_noiseNo" value="No">
                                                    <label for="neighborhood_noiseNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="neighborhood_noise" id="neighborhood_noiseNA" value="NA">
                                                    <label for="neighborhood_noiseNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>17. Subdivision and/or deed restrictions or obligations?</td>
                                                <td>                                              
                                                    <input type="radio" name="restrictions" id="restrictionsyes" value="Yes">
                                                <label for="restrictionsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="restrictions" id="restrictionsNo" value="No">
                                                    <label for="restrictionsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="restrictions" id="restrictionsNA" value="NA">
                                                    <label for="restrictionsNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>18. Any "common area" (pools, tennis courts, walkways, etc), co-owned in undivided interest with others?</td>
                                                <td>                                              
                                                    <input type="radio" name="any_common_area" id="any_common_areayes" value="Yes">
                                                <label for="any_common_areayes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_common_area" id="any_common_areaNo" value="No">
                                                    <label for="any_common_areaNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_common_area" id="any_common_areaNA" value="NA">
                                                    <label for="any_common_areaNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>19. Any notices of abatement or citations against the property?</td>
                                                <td>                                              
                                                    <input type="radio" name="any_notices" id="any_noticesyes" value="Yes">
                                                <label for="any_noticesyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_notices" id="any_noticesNo" value="No">
                                                    <label for="any_noticesNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_notices" id="any_noticesNA" value="NA">
                                                    <label for="any_noticesNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>20. Any lawsuit(s) or proposed lawsuit(s) by or against the seller which affects or will affect the property?</td>
                                                <td>                                              
                                                    <input type="radio" name="any_lawsuit" id="any_lawsuityes" value="Yes">
                                                <label for="any_lawsuityes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_lawsuit" id="any_lawsuitNo" value="No">
                                                    <label for="any_lawsuitNo"></label>
                                                </label>
                                                </td>
                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_lawsuit" id="any_lawsuitNA" value="NA">
                                                    <label for="any_lawsuitNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>21. Any system, equipment or part of the property that is being leased? (e.g. security system, water softener,                 
                                                    satellite dish, etc.) Lease payoffs or assumptions should be addressed in the purchase contract.</td>
                                                <td>                                              
                                                    <input type="radio" name="any_system" id="any_systemyes" value="Yes">
                                                <label for="any_systemyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_system" id="any_systemNo" value="No">
                                                    <label for="any_systemNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_system" id="any_systemNA" value="NA">
                                                    <label for="any_systemNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>22. Any exterior wall covered with exterior insulation and finish systems (EIFS, or synthetic stucco)?
                                                    If yes, has there been a recent inspection to determine whether the structure has excessive moisture     
                                                    accumulation and/or moisture related damage?  [explain below]</td>
                                                <td>                                              
                                                    <input type="radio" name="any_exterior" id="any_exterioryes" value="Yes">
                                                <label for="any_exterioryes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_exterior" id="any_exteriorNo" value="No">
                                                    <label for="any_exteriorNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_exterior" id="any_exteriorNA" value="NA">
                                                    <label for="any_exteriorNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>23. Any finished rooms that are not supplied with heating and air conditioning?</td>
                                                <td>                                              
                                                    <input type="radio" name="any_finished_rooms" id="any_finished_roomsyes" value="Yes">
                                                <label for="any_finished_roomsyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_finished_rooms" id="any_finished_roomsNo" value="No">
                                                    <label for="any_finished_roomsNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_finished_rooms" id="any_finished_roomsNA" value="NA">
                                                    <label for="any_finished_roomsNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td>24. Any septic tank or other private disposal system that does not have adequate capacity and approved design                 
                                                    to comply with present stateand local requirements for the actual land area and number of bedrooms?  
                                                    If residence is on a septic system, the septic system is legally permitted for
                                                    <input type="number" class="readonly" id="text-form-input" min="0" name="legally_permitted_for" value="">
                                                    number of bedrooms.</td>
                                                <td>                                              
                                                    <input type="radio" name="any_septic_tank" id="any_septic_tankyes" value="Yes">
                                                <label for="any_septic_tankyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="any_septic_tank" id="any_septic_tankNo" value="No">
                                                    <label for="any_septic_tankNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="any_septic_tank" id="any_septic_tankNA" value="NA">
                                                    <label for="any_septic_tankNA"></label>
                                                </label>
                                                </td>
                                                </tr>

                                                <tr>
                                                <td>25. The property is affected by covenants, conditions, restrictions (CCR's), or Home Owner Association by-laws requiring approval for changes, use, or alterations to the property?</td>
                                                <td>                                              
                                                    <input type="radio" name="affected" id="affectedyes" value="Yes">
                                                <label for="affectedyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="affected" id="affectedNo" value="No">
                                                    <label for="affectedNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="affected" id="affectedNA" value="NA">
                                                    <label for="affectedNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                                <tr>

                                                <td>26. The property is in an historical district or has been declared historical bya governmental authority and                     
                                                    permission must be obtained before certain improvements or aesthetic changes to the property are made?</td>                       
                                                <td>                                              
                                                    <input type="radio" name="in_an_historical_district" id="in_an_historical_districtyes" value="Yes">
                                                <label for="in_an_historical_districtyes"></label>                     
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" name="in_an_historical_district" id="in_an_historical_districtNo" value="No">
                                                    <label for="in_an_historical_districtNo"></label>
                                                </label>
                                                </td>

                                                <td><label class="radio-inline">
                                                    <input type="radio" class="radio-btn-active" name="in_an_historical_district" id="in_an_historical_districtNA" value="NA">
                                                    <label for="in_an_historical_districtNA"></label>
                                                </label>
                                                </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="inputPassword3" class="col-sm-12 control-label">If any of the above in Part C are marked YES, please explain:</label>
                                    <div class="col-sm-12">
                                        <textarea rows="12" type="text" class="form-control text-height"  name="partc_details"></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <p class="offer-text">Seller certifies that this information is true and correct to the best of seller's knowledge as of the date signed.</p>
                                        <p class="offer-text"> Buyer understands that this Disclosure is not intended as a substitute for any inspection, and that buyer has a responsibility 
                                            to pay diligent attention to and inquire about defects which are evident by careful observation. Buyer acknowledges receipt 
                                            of a copy of this Disclosure. </p>
                                    </div>
                                </div>

                                <div class="lease-agreement-inner-box">
                                    <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                        <div class="heading-text-buyer">
                                            <h3>BUYER DETAILS:</h3>
                                        </div>                                   
                                    </div>
                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <div class="col-md-12">
                                                    <label>BUYER NAME:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_name[]" value="" readonly="readonly">                                          

                                                    <label>BUYER SIGNATURE:</label>
                                                    <input id="city" class="form-control intro" id="" name="buyer_signature[]" readonly="readonly" value="">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <div class="col-md-12">
                                                    <label>BUYER NAME:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_name[]" value="" readonly="readonly">                                          

                                                    <label>BUYER SIGNATURE:</label>
                                                    <input id="city" class="form-control intro" id="" name="buyer_signature[]" readonly="readonly" value="">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                        <div class="heading-text">
                                            <h3>SELLER DETAILS:</h3>
                                        </div>

                                        <div class="seller-details">
                                            <div class="seller-details-div">
                                                <div class="form-group"> 

                                                    <label>SELLER NAME:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_name[]" value="testrrry aaa wqd" readonly="readonly">                                          

                                                    <label>SELLER SIGNATURE::</label>
                                                    <input id="city" class="form-control intro" id="" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                </div>
                                            </div>
                                        </div>
                                    </div>                                                             
                                </div> 


                                <div class="form-group">
                                    <div class="col-sm-12 btns-green-blue">
                                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Update">
                                    </div>
                                </div>

                            </form>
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
    $("input[name='houseowners_associations']").click(function () {
        if ($("#chkYes").is(":checked")) {
            $("#house").show();
        } else {
            $("#house").hide();
        }
    });

    $("input[name='bsknowledge']").click(function () {
        if ($("#selleryes").is(":checked")) {
            $("#seller").show();
        } else {
            $("#seller").hide();
        }
    });
    $.datetimepicker.setLocale('pt-BR');
    $('#datetimepicker').datetimepicker();

    $("#Fireplace").click(function () {
        $("#main-fireplace").toggle();
    });

    $("#Opener").click(function () {
        $("#remotes").toggle();
    });
    $("#Heat-Pump").click(function () {
        $("#Heat-Pump-many").toggle();
    });
    $("#CH").click(function () {
        $("#CH-many").toggle();
    });
    $("#CA").click(function () {
        $("#CA-many").toggle();
    });
    $("#WH").click(function () {
        $("#WH-many").toggle();
    });
    $("#WSupply").click(function () {
        $("#WSupply-many").toggle();
    });
    $("#Sewer-Disposal").click(function () {
        $("#Sewer-Disposal-option").toggle();
    });
    $("#Gas-Supply").click(function () {
        $("#Gas-Supply-many").toggle();
    });

    $('.radio-btn-active').attr('checked', true);
    $(':input[type=number]').on('mousewheel', function (e) {
        $(this).blur();
    });
});
</script> 
@endsection