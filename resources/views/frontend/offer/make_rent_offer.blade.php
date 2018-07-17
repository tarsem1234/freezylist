
@extends ('frontend.layouts.app')

@section ('title', ('Recieved Offers'))
@section('after-styles')
{{ Html::style(mix('css/make-an-offer.css')) }}
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
@endsection 
@section('content')

<div class="dashboard-page register-page make-an-offer">    
    <div class="container">
        <div class="row content">
            @include('frontend.includes.sidebar')           
            <div class="row col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class=""> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <h4>Make an Offer ( Rent)</h4>
                            </div>
                        </div>
                        <div class="panel" > 
                            {{ Form::open(['route' => 'frontend.make.offer.save', 'class' => 'form-horizontal','enctype'=>'multipart/form-data']) }}
                                <input type="hidden" value="{{$id}}" name="property_id">
                                <input type="hidden" value="Rent" name="type">
                                <div class="form-group">
                                    <label for="rent_price" class="col-sm-12">Tentative Rent/Month Price Offer: ($)</label>
                                    <div class="col-sm-12">
                                        <input type="number" class="form-control" min="0"  data-rule-required="true" data-msg-required="Please enter the rent offer price" data-rule-number="true" data-msg-number="Please enter valid price" data-rule-digits="true" data-msg-digits="Please only enter numbers!" id="rent_price" name="rent_price" aria-required="true">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <p class="offer-text col-sm-12">Please Enter Your Contact Information Below:</p>
                                    <label for="name" class="col-sm-12 control-label">Name(s):</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control valid" id="name" name="name" aria-invalid="false">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="email" class="col-sm-12 control-label">Email Address(es):</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" id="email" name="email">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="phone" class="col-sm-12 control-label">Phone(s):</label>
                                    <div class="col-sm-12">
                                        <input type="number" class="form-control" id="phone" name="phone">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-12 control-label">Lease Term:</label>
                                    <div class="col-sm-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="radio"  name="lease_term" id="month" value="Month-To-Month">
                                                <label for="month">Month-To-Month</label>                                            
                                            </div>
                                            <div class="col-md-6">
                                                <input type="radio"  name="lease_term" id="six-month" value="< 6 Months">
                                                <label for="six-month">&lt; 6 Months </label> 
                                            </div>
                                            <div class="col-md-6">
                                                <input type="radio"  name="lease_term" id="twelve" value="6 - 12 Months">
                                                <label for="twelve">6 to 12 Months </label> 
                                            </div>
                                            <div class="col-md-6">
                                                <input type="radio"  name="lease_term" id="one" value="> 1 Year">
                                                <label for="one">More than 1 Year</label> 
                                            </div>                                           
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-12 control-label">Desired Date of Occupancy?</label>
                                    <div class="col-sm-12">
                                        <input id="datetimepicker" type="text"  id="datepicker" class="form-control" id="datetimepicker" name="date_of_occupancy">
                                        (Please note, actual occupancy dates may differ slightly from your requested date) </div>
                                </div>
                                <div class="form-group">
                                    <label for="" class="col-sm-12 control-label">How many months will you lease the property?</label>
                                    <div class="col-sm-12">
                                        <select class="form-control select" id="month_count" data-rule-required="true" data-msg-required="Please select value" name="month_count" aria-required="true">
                                            <option value="">Select Month's</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                        </select>
                                    <div class="select__arrow"></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <label for="">DO YOU HAVE PETS?</label>

                                        <input type="radio" class="makeofferradio" id="petYes" name="pets_welcome" id="pets_welcome" value="Yes">
                                        <label for="petYes">Yes</label>

                                        <input type="radio" id="petNo" class="makeofferradio" id="inlineRadio2" name="pets_welcome" value="No">
                                        <label for="petNo">No</label>

                                    </div><!--col-md-12-->
                                </div>
                                <div id="pet" style="display: none;" class="form-group">
                                    <div class="form-group">
                                        <label for="" class="col-sm-12 control-label">If Yes, What Type(s)?</label>
                                        <div class="col-sm-12">
                                            <div class="row">
                                                <div class="col-md-4">                                               
                                                    <input type="checkbox"  class="styled-checkbox"  name="pets_type[]" id="dog" value="Dogs">
                                                    <label for="dog">Dog(s)</label>                                                                     
                                                </div>
                                                <div class="col-md-4">                                               
                                                    <input type="checkbox"  class="styled-checkbox"  name="pets_type[]" id="Cat" value="Cats">
                                                    <label for="Cat">Cat(s)</label>
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="checkbox"  class="styled-checkbox"  id="OtherYes" class="makeofferradio" value="Other" name="pets_type">
                                                    <label for="OtherYes">Other</label>
                                                </div><!--col-md-12-->
                                                <div id="other" style="display: none;" class="form-group">
                                                    <label for="Other" class="col-sm-12 control-label">If Other, Please Explain</label>
                                                    <div class="col-sm-12">
                                                        <input type="text" class="form-control" id="pet_other_explanation" name="pet_other_explanation">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <p><b>Curious about the Rental Process? Follow the link below to learn more!</b>
                                        <a href="Rental_Process.php" target="_blank" class="blue-text">Rental Process</a><br>
                                    </p>
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="checkbox">                                       
                                            <input type="checkbox" class="styled-checkbox" data-rule-required="true" data-msg-required="You must select one option" value="1" name="agree" id="styled-checkbox1">
                                            <label for="styled-checkbox1">I Understand &amp; Agree </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-sm-offset-0 col-sm-12">
                                        <!--   <button type="submit" class="btn btn-default">Submit</button>-->
                                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                        <button type="button" style="margin-top:20px;" id="inputbutton" class="btn btn-default">Cancel</button>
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


<script type="text/javascript">
                                            $(function () {
                                                $("input[name='pets_welcome']").click(function () {
                                                    if ($("#petYes").is(":checked")) {
                                                        $("#pet").show();
                                                    } else {
                                                        $("#pet").hide();
                                                    }
                                                });
                                            });
</script>

<script type="text/javascript">
    $("input[name='pets_type']").click(function () {
        if ($("#OtherYes").is(":checked")) {
            $("#other").show();
        } else {
            $("#other").hide();
        }
    });

</script>



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/jquery.datetimepicker.min.css" />

<!-- Here by using Id selector the datetime picker will load on this input element -->


<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/build/jquery.datetimepicker.full.min.js"></script>
<script src="http://cdn.craig.is/js/rainbow-custom.min.js"></script>
<script>
      $(document).ready(function() {
        	$.datetimepicker.setLocale('pt-BR');
       	$('#datetimepicker').datetimepicker();
      });
</script>


@endsection