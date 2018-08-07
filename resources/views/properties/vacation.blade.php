@extends('frontend.layouts.app')

@section ('title', ('Vacation'))
@section('after-styles')
{{ Html::style(mix('css/dashboard.css')) }}
{{ Html::style(mix('css/register.css')) }}
{{ Html::style(mix('css/property.css')) }}
@section('content')


<div class="register-page rent-page add-property">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="register-banner">
                        <div class="text">Add Property for Timeshare</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-body">
                        <!--<div class="panel-heading"></div>-->

                        @if(isset($property))
                        {{ Form::open(['route' => 'frontend.vacationUpdate', 'class' => 'form-horizontal','enctype'=>"multipart/form-data"]) }}
                        {{ Form::hidden('property_id', $property->id) }}
                        {{ Form::hidden('property_submit', 'update') }}
                        @else
                        {{ Form::open(['route' => 'frontend.vacationStore', 'class' => 'form-horizontal','enctype'=>"multipart/form-data"]) }}
                        @endif
                        {{ Form::hidden('property_type', config('constant.property_type.3')) }}
                        <div class="row">
                            <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Property Name : </label>
                                    <input type="text" value="{{$property->property_name??''}}" class="form-control" id="property_name" data-msg-required="Please enter the property name" data-rule-required="true" data-rule-minlength="1" name="resort_name" aria-required="true">
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">

                                <div class="row">
                                    <div class="formField form-group rent-radio">
                                        <div class="col-md-12">
                                            <label>Property Type : </label>
                                        </div>
                                        <div class="col-md-12">
                                            <input type="radio" name="vacation_property_type" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_vacation_property_type.Timeshare') == $property->property_type) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?> id="timeshare-vacation_property_type" value="Timeshare">
                                            <label for="timeshare-vacation_property_type">Timeshare</label>

                                            <input type="radio" name="vacation_property_type" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_vacation_property_type.Owner Property') == $property->property_type) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?> id="owner-vacation_property_type" value="Owner Property">
                                            <label for="owner-vacation_property_type">Owner Property</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="select formField form-group">
                                    <label>Region</label>
                                    <select class="form-control" id="region" data-msg-required="Please select region" data-rule-required="true" name="region" aria-required="true">
                                        <option value="">Choose a Region</option>
                                        <?php foreach ($regions as $key => $region) { ?>
                                            <option  <?php
                                            if (isset($property)) {
                                                if ($region->id == $property->region_id) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?>value="{{ $region->id }}">{{ $region->region }}</option>
                                            <?php }
                                            ?>
                                    </select>
                                    <div class="select__arrow"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>Subregion : </label>
                                    <select class="select form-control" id="subregion" data-msg-required="Please select SubRegion" data-rule-required="true" name="subregion" aria-required="true">
                                        <option value="">Choose an item</option>
                                        <?php foreach ($subRegions as $key => $sRegion) { ?>
                                            <option  <?php
                                            if (isset($property)) {
                                                if ($sRegion->id == $property->subregion_id) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?> value="{{ $sRegion->id }}">{{ $sRegion->subregion }}</option>
                                            <?php }
                                            ?>
                                    </select>
                                    <div class="select__arrow"></div>

                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="select formField form-group">
                                    <label>Country : </label>
                                    <select class="form-control" data-country_id="{{$property->country_id??""}}" id="country" data-msg-required="Please select country" data-rule-required="true" name="country" required="true" aria-required="true">
                                        <option value="">Choose a country</option>
                                    </select>
                                    <div class="select__arrow"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="select formField form-group">
                                    <label>City </label>
                                    <select class="form-control" data-country_id="{{$property->country_id??""}}" data-city_name="{{$property->city??""}}" id="city" data-msg-required="Please select city" data-rule-required="true" name="city" aria-required="true">
                                        <option value="">Choose a city</option>
                                    </select>
                                    <div class="select__arrow"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                <div class="select formField form-group">
                                    <label>USA State : </label>
                                    <select class="form-control" data-country_id="{{$property->country_id??""}}" data-state_id="{{$property->state_id??""}}" id="state" data-msg-required="Please select state" data-rule-required="true" name="state" aria-required="true">
                                        <option value="">Choose a state</option>
                                        <?php
                                        if (isset($property)) {
                                            foreach ($states as $key => $state) {
                                                ?>
                                                <option  <?php
                                                if ($state->id == $property->state_id) {
                                                    ?> selected="selected" <?php
                                                    }
                                                }
                                                ?>value="{{ $state->id }}">{{ $state->state }}</option>
                                            <?php }
                                            ?>
                                    </select>
                                    <div class="select__arrow"></div>
                                </div>
                            </div>
                            <input type="hidden" name="latitude" id="latitude" value="">
                            <input type="hidden" name="longitude" id="longitude" value="">
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <h4>For Timeshare Information</h4>
                                <label>Points Based Vacation Rentals?</label>
                                <div class="formField form-group rent-radio">
                                    <div id="afererror">
                                        <input type="radio" value="{{ config('constant.point_based_timeshare.1') }}" <?php
                                        if (isset($property)) {
                                            if (config('constant.inverse_point_based_timeshare.Yes') == $property->point_based_timeshare) {
                                                ?> checked="checked" <?php
                                                   }
                                               }
                                               ?> id="timeshare-yes" name="point_based_timeshare">
                                        <label for="timeshare-yes">yes</label>
                                        <input type="radio" value="{{ config('constant.point_based_timeshare.0') }}" <?php
                                        if (isset($property)) {
                                            if (config('constant.inverse_point_based_timeshare.No') == $property->point_based_timeshare) {
                                                ?> checked="checked" <?php
                                                   }
                                               }
                                               ?>  id="timeshare-no" name="point_based_timeshare">
                                        <label for="timeshare-no">no</label>

           <!-- <input type="radio" name="point_based_timeshare" data-msg-required="Please select the option" data-rule-required="true" id="point_based_timeshare" value="Yes" aria-required="true">
            Yes </label>
        <label class="radio-inline">
            <input type="radio" name="point_based_timeshare" data-msg-required="Please select the option" data-rule-required="true" id="point_based_timeshare" value="No" aria-required="true">
            No </label>-->
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label>Is this a lock-out unit?</label>
                                <div class="">
                                    <div class="formField form-group rent-radio">
                                        <div id="afererrorlock">
                                            <input type="radio" value="Yes" id="lockout-yes" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_lock_out_unit.Yes') == $property->lock_out_unit) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?> name="lock_out_unit">
                                            <label for="lockout-yes">yes</label>
                                            <input type="radio" value="No" id="lockout-no" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_lock_out_unit.No') == $property->lock_out_unit) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?> name="lock_out_unit">
                                            <label for="lockout-no">no</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group pnts stnp" style="display:none;">
                                    <label>If Yes, enter # of Points:(ex: 1025)</label>
                                    <input type="text" data-msg-required="Please enter the points" data-msg-number="Please enter the valid number" data-rule-required="true" data-rule-number="true" class="form-control" id="points" name="points" aria-required="true">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <h4>(Lockout units are two separate condos, which share a common exterior security door)</h4>
                                <label>Variable Weeks?(Please be as specific as possible with availability.)</label>
                                <div class="formField form-group rent-radio">
                                    <div id="afererrorvariable">
                                        <input type="radio" <?php
                                        if (isset($property)) {
                                            if (config('constant.inverse_variable.Yes') == $property->variable) {
                                                ?> checked="checked" <?php
                                                   }
                                               }
                                               ?> value="Yes" id="variable-yes" name="variable">
                                        <label for="variable-yes">yes</label>
                                        <input type="radio" <?php
                                        if (isset($property)) {
                                            if (config('constant.inverse_variable.No') == $property->variable) {
                                                ?> checked="checked" <?php
                                                   }
                                               }
                                               ?> value="No" id="variable-no" name="variable">
                                        <label for="variable-no">no</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    @if(!empty($property->availableWeeks))
                                    <?php
                                    $availableWeeks = [];
                                    foreach ($property->availableWeeks as $weak) {
                                        $availableWeeks[] = $weak->available_week;
                                    }

                                    $weeks = implode(", ", $availableWeeks);
                                    ?>
                                    @endif
                                    <label>Available Timeshare Week(s) :  </label>
                                    <a href="Timeshare_Calendar.pdf" target="_blank">Refer to Timeshare Calendar</a>
                                    <textarea rows="1" type="text" class="form-control" data-msg-required="Please enter available weeks" data-rule-required="true" id="available_weeks" name="available_weeks" placeholder="Format Ex: {1,3,5,7,12}     [Enter Week Number(s) Only - See Calendar Above]" required="true" aria-required="true">
                                        <?php
                                        if (isset($weeks)) {
                                            echo $weeks;
                                        } else {
                                            echo "";
                                        }
                                        ?>
                                    </textarea>
                                    <div class="col-sm-12">
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                <div class="select formField form-group">
                                    <label>Check-In Day : </label>
                                    <select class="form-control" id="checkin_day" data-msg-required="Please select checkin day" data-rule-required="true" name="checkin_day" aria-required="true">
                                        <option value="">Choose an item</option>
                                        @foreach(config('constant.available_weeks') as $key=>$week)
                                        <option  <?php
                                        if (isset($property) && !empty($property->available_weeks)) {
                                            if ($key == $property->available_weeks[0]->checkin_day) {
                                                ?> selected="selected" <?php
                                                }
                                            }
                                            ?>  value="{{ $key }}">{{ $week }}</option>
                                        @endforeach
                                    </select>
                                    <div class="select__arrow"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <label>Willing to exchange this vacation rentals with other owners:</label>
                                <div class="formField form-group rent-radio">

                                    <input type="radio" value="Yes" <?php
                                    if (isset($property)) {
                                        if (config('constant.inverse_exchange_timeshare.Yes') == $property->exchange_timeshare) {
                                            ?> checked="checked" <?php
                                               }
                                           }
                                           ?>  id="exchange_timeshare-yes" name="exchange_timeshare">
                                    <label for="exchange_timeshare-yes">yes</label>
                                    <input type="radio" value="No" <?php
                                    if (isset($property)) {
                                        if (config('constant.inverse_exchange_timeshare.No') == $property->exchange_timeshare) {
                                            ?> checked="checked" <?php
                                               }
                                           }
                                           ?> id="exchange_timeshare-no" name="exchange_timeshare">
                                    <label for="exchange_timeshare-no">no</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                <div class="formField form-group">
                                    <label>If Yes, what locations would you want to go to?  </label>
                                    <textarea type="text" rows="4" class="form-control" id="locations" name="locations">{{$property->locations??""}}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">


                            <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12 m-t-md">
                                <div class="form-group" style="margin-left: 0px;">
                                    <h4>Photos &amp; Media :</h4>

                                    <?php
                                    if (isset($property) && $property->images->count()) {
                                        ?>
                                        <div class="col-md-12">
                                            Existing property photos, If you want to delete photos of this property then click on X button of specific image
                                        </div>
                                        @foreach($property->images as $key=>$image)
                                        <div class="col-xs-6 col-md-3" id="stored-photos" align="center">
                                            <a class="">
                                                <img src="{{asset("uploads/".$image->image)}}" alt="">
                                            </a>

                                            <button type="button" id="stored-photos-btn" class="btn btn-default">
                                                <i class="fa fa-times" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                        @endforeach
                                    <?php } ?>

                                    <!--                                    <h6>Upload photos (You can add not more than 15 files)</h6>

                                                                        <div class="choose-button">
                                                                            <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">

                                                                        </div>
                                                                        <span style="color: Red;">No files upload</span>-->

                                    <div class="row">
                                        <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                            <div class="formField form-group">
                                                <h6>Upload Photo :It's always a good idea to upload photos </h6>
                                                <input class="files form-control"  name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                            </div>
                                        </div>
                                    </div>

                                    <!--<div class="choose-button">
                                    <label><span style="color: Red;"></span></label>
                                    <input class="files" name="images[]" type="file" data-rule-required="true" data-msg-required="Please select the file for upload" aria-required="true">
                                     </div>
                                <label><span style="color: Red;"></span></label>

                                    <div class="more-button"><label><a href="javascript:void(0);" class="add">Add More</a></label></div>



                                <label for="exampleInputFile">Upload photos (You can add not more than 15 files)</label>

                                <div class="height20"></div>
                                <div style="margin: 10px auto;">
                                    <input class="files" name="images[]" type="file"><span><a href="javascript:void(0);" class="add m-t">Add More</a></span>
                                    <div class="contents"></div>
                                    <div class="height10"></div>
                                </div>
                            </div>
                        </div>-->
                                </div>
                                <div class="row m-t">
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="select formField form-group">
                                            <label>Bathrooms: </label>
                                            <select class="form-control" name="bathrooms" data-msg-required="Please select the Bathrooms" data-rule-required="true" id="bathrooms" aria-required="true">
                                                <option value="">Choose an item</option>
                                                @foreach(config('constant.baths') as $key=>$bath)
                                                <option <?php
                                                if (isset($property)) {
                                                    if ($key == $property->bathrooms) {
                                                        ?> selected="selected" <?php
                                                        }
                                                    }
                                                    ?> value="{{$key}}">{{$bath}}</option>
                                                @endforeach
                                            </select>
                                            <div class="select__arrow"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="select formField form-group">
                                            <label>Bedrooms: </label>
                                            <select class="form-control" name="bedrooms" data-msg-required="Please select the Bedrooms" data-rule-required="true" id="bedrooms" aria-required="true">
                                                <option value="">Choose an item</option>
                                                @foreach(config('constant.beds') as $key=>$bed)
                                                <option <?php
                                                if (isset($property)) {
                                                    if ($key == $property->bedrooms) {
                                                        ?> selected="selected" <?php
                                                        }
                                                    }
                                                    ?> value="{{$key}}">{{$bed}}</option>
                                                @endforeach
                                            </select>
                                            <div class="select__arrow"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="select formField form-group">
                                            <label>Sleeps :  </label>
                                            <select class="form-control" id="sleeps" data-msg-required="Please select the Sleeps" data-rule-required="true" name="sleeps" aria-required="true">
                                                <option value="">Choose an item</option>
                                                @foreach(config('constant.sleeps') as $key=>$sleep)
                                                <option <?php
                                                if (isset($property)) {
                                                    if ($key == $property->sleeps) {
                                                        ?> selected="selected" <?php
                                                        }
                                                    }
                                                    ?> value="{{$key}}">{{$sleep}}</option>
                                                @endforeach
                                            </select>
                                            <div class="select__arrow"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Rental Price: $  </label>
                                            <input type="text" value="{{$property->price??""}}" class="form-control" id="price" name="price" required="true">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <h4>Rental Price Negotiable?</h4>
                                        <div class="formField form-group rent-radio">
                                            <input type="radio" value="Yes" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_rental_price_negotiable.Yes') == $property->rental_price_negotiable) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?>  id="rental_price_negotiable-yes" name="rental_price_negotiable">
                                            <label for="rental_price_negotiable-yes">yes</label>
                                            <input type="radio" value="No" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_rental_price_negotiable.No') == $property->rental_price_negotiable) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?>  id="rental_price_negotiable-no" name="rental_price_negotiable">
                                            <label for="rental_price_negotiable-no">no</label>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Property Description :  </label>
                                            <textarea type="text" rows="4" required="true" class="form-control" id="property_description" name="property_description">{{$property->property_description??""}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <h4>Available for sale?</h4>
                                        <div class="formField form-group rent-radio">

                                            <input type="radio" value="Yes" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_is_available_for_sale.Yes') == $property->is_available_for_sale) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?>  name="is_available_for_sale" id="is_available_for_sale-yes">
                                            <label for="is_available_for_sale-yes">yes</label>
                                            <input type="radio" value="No" <?php
                                            if (isset($property)) {
                                                if (config('constant.inverse_is_available_for_sale.No') == $property->is_available_for_sale) {
                                                    ?> checked="checked" <?php
                                                       }
                                                   }
                                                   ?>  id="is_available_for_sale-no" name="is_available_for_sale">
                                            <label for="is_available_for_sale-no">no</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="select formField form-group">
                                            <label>Ownership Type:  </label>
                                            <select class="form-control" id="ownership_type" name="ownership_type" required="true">
                                                <option value="">Choose an item</option>
                                                @foreach(config('constant.ownership_type') as $key=>$sleep)
                                                <option <?php
                                                if (isset($property)) {
                                                    if ($key == $property->ownership_type) {
                                                        ?> selected="selected" <?php
                                                        }
                                                    }
                                                    ?> value="{{$key}}">{{$sleep}}</option>
                                                @endforeach
                                            </select>
                                            <div class="select__arrow"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>For Sale Price: $ </label>
                                            <input type="text" value="{{$property->sale_price??""}}" class="form-control" id="sale_price" name="sale_price" required="true">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>If Leased, enter the year lease will expire (ex: 2018) </label>
                                            <input type="text" value="{{$property->lease_expire_year??""}}" class="form-control" id="lease_expire_year" name="lease_expire_year">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>If Points, How many points  (ex: 1025) : </label>
                                            <input type="text" value="{{$property->how_many_points??""}}" class="form-control" id="how_many_points" name="how_many_points" required="true">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                        <div class="formField form-group">
                                            <label>Annual Maintenance Fees: $ </label>
                                            <input type="text" value="{{$property->annual_maintenance_fees??""}}" class="form-control" id="annual_maintenance_fees" name="annual_maintenance_fees" required="true">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                                        <div class="submit-listing form-group text-center">
                                            <div class="btns-green-blue">
                                                <input class="btn button btn-blue" type="submit" value="Submit Listing" id="inputbutton" name="submit" class="btn btn-default">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div><!-- panel -->
                </div><!-- panel -->
            </div><!-- col-md-8 -->
        </div><!-- row -->
    </div><!-- container -->
</div><!-- register-page-->
@endsection
<script type="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
@section('after-scripts')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCeWkFkWq9GPY7zfmiozWCnNTYMZ0isyWs"></script>
<script>
//var getIndustryService = "{{ route('frontend.businessCreate') }}";
$(document).ready(function () {
    $('select').select2();
    $('form').validate({
        rules: {
            vacation_property_type: {
                required: true
            },
            point_based_timeshare: {
                required: true
            },
            lock_out_unit: {
                required: true
            },
            variable: {
                required: true
            },
            exchange_timeshare: {
                required: true
            },
            rental_price_negotiable: {
                required: true
            },
            is_available_for_sale: {
                required: true
            }
        },
        messages: {
            vacation_property_type: {
                required: "Please select any option"
            },
            point_based_timeshare: {
                required: "Please select any option"
            },
            lock_out_unit: {
                required: "Please select any option"
            },
            variable: {
                required: "Please select any option"
            },
            exchange_timeshare: {
                required: "Please select any option"
            },
            rental_price_negotiable: {
                required: "Please select any option"
            },
            is_available_for_sale: {
                required: "Please select any option"
            }
        },
        errorPlacement: function (error, element) {
            if (element.is(":radio"))
            {
                error.appendTo(element.parents('.rent-radio'));
            } else if (element.is("select.form-control"))
            {
                error.appendTo(element.parents('.formField'));
            } else
            {
                error.insertAfter(element);
            }
        }
    });

    //    removing select errors here
    $('#region').change(function () {
        $('#region-error').hide();
    });
    $('#checkin_day').change(function () {
        $('#checkin_day-error').hide();
    });
    $('#bathrooms').change(function () {
        $('#bathrooms-error').hide();
    });
    $('#bedrooms').change(function () {
        $('#bedrooms-error').hide();
    });
    $('#sleeps').change(function () {
        $('#sleeps-error').hide();
    });
    $('#ownership_type').change(function () {
        $('#ownership_type-error').hide();
    });
    $('#city').change(function () {
        $('#city-error').hide();
    })

    $('#subregion').prop('disabled', true);
    $('#country').prop('disabled', true);
    $('#state').prop('disabled', true);
    $('#city').prop('disabled', true);

    var regionId = $('#region option').filter(':selected').val();
    var subregionId = $('#subregion option').filter(':selected').val();
    var city_name = $('#city').attr('data-city_name');
    var state_id = $('#state option').filter(':selected').val();
    if (subregionId) {
        var country_id = $('#country option').filter(':selected').val();
        $.ajax({
            type: "get",
            url: "{{ route('frontend.countrySearch') }}",
            data: {
                region_id: parseInt(regionId),
                subregion_id: parseInt(subregionId),
                country_id: parseInt(country_id),
            },
            success: function (response) {
                $('#subregion').children('option').remove();
                $('#country').children('option').remove();
                $('#subregion').append(response.subregions);
                $('#country').append(response.countries);
            },
            error: function (error) {
            }
        });
        // US staes AJAX
        if (country_id == 227) {
            $.ajax({
                type: "get",
                url: "{{ route('frontend.stateSearch') }}",
                data: {
                    country_id: parseInt(country_id),
                },
                success: function (response) {
                    $('#state').children('option').remove();
                    $('#state').append(response.states);
                },
                error: function (error) {
                }
            });
        }
        if (country_id != "") {
            $('#state').prop('disabled', true);

            $.ajax({
                type: "get",
                url: "{{ route('frontend.citySearch') }}",
                data: {
                    country_id: parseInt(country_id),
                    city_name: city_name,
                },
                success: function (response) {
                    $('#city').children('option').remove();
                    $('#city').append(response.cities);
                },
                error: function (error) {
                }
            });
        }
    }

    $("#subregion").change(function (e) {
        e.preventDefault();
        $('#city').prop('disabled', true);
        $('#country').prop('disabled', false);
        var $this = $(this);
        $.ajax({
            type: "get",
            url: "{{ route('frontend.countrySearch') }}",
            data: {
                subregion_id: parseInt($this.val()),
            },
            success: function (response) {
                $('#country').children('option').remove();
//                $('#region').prop('selectedIndex',0);
                $('#country').append(response.countries);
            },
            error: function (error) {
            }
        });
    });
    $("#state").change(function (e) {
        e.preventDefault();
//      var stored_state_id = $('#state').attr('data-state_id');
        $('#city').prop('disabled', true);
        $.ajax({
            type: "get",
            url: "{{ route('frontend.citySearch') }}",
            data: {
                state_id: parseInt($('#state option').filter(':selected').val()),
                country_id: parseInt($('#country option').filter(':selected').val()),
                city_name: city_name,
            },
            success: function (response) {
                $('#city').prop('disabled', false);
                $('#city').children('option').remove();
                $('#city').append(response.cities);
            },
            error: function (error) {
            }
        });
    });
    $("#country").change(function (e) {
        e.preventDefault();
        
        
        var getAdd = $(this).find(":selected").text();
        
        google.maps.event.addDomListener(window, 'load', function () {
    var places = new google.maps.places.Autocomplete(getAdd);
    console.log(places);
    google.maps.event.addListener(places, 'place_changed', function () {
        
        console.log(getAdd);
        var place = places.getPlace();
        
        console.log(place);
        var address = place.formatted_address;
        var latitude = place.geometry.location.lat();
        var longitude = place.geometry.location.lng();
        var mesg = "Address: " + address;
        mesg += "\nLatitude: " + latitude;
        mesg += "\nLongitude: " + longitude;
        $('#latitude').val(latitude);
        $('#longitude').val(longitude);

    });
});

        
        
        
//        var geocoder =  new google.maps.Geocoder();
//        geocoder.geocode( { 'address': 'getAdd'}, function(results, status) {
//        if (status == google.maps.GeocoderStatus.OK) {
//            alert("location : " + results[0].geometry.location.lat() + " " +results[0].geometry.location.lng()); 
//            } else {
//            alert("Something got wrong " + status);
//            }
//        });

        var usCountryExists = $('#country option').filter(':selected').val();
        if (usCountryExists == 227) {

            $('#city').prop('disabled', false);
            $.ajax({
                type: "get",
                url: "{{ route('frontend.stateSearch') }}",
                data: {
                    state_id: parseInt(usCountryExists),
                },
                success: function (response) {
                    $('#state').prop('disabled', false);
                    $('#state').children('option').remove();
                    $('#state').append(response.states);
                },
                error: function (error) {
                }
            });
        } else {
            $('#state').children('option').remove();
            $('#state').prop('disabled', true);
            $.ajax({
                type: "get",
                url: "{{ route('frontend.citySearch') }}",
                data: {
                    country_id: parseInt($('#country option').filter(':selected').val()),
                },
                success: function (response) {
                    $('#city').prop('disabled', false);
                    $('#city').children('option').remove();
                    $('#city').append(response.cities);
                },
                error: function (error) {
                }
            });
        }
    });
    $("#region").change(function (e) {
        $('#country').prop('disabled', true);
        $('#state').prop('disabled', true);
        $('#city').prop('disabled', true);
        e.preventDefault();
        var $this = $(this);
        $.ajax({
            type: "get",
            url: "{{ route('frontend.countrySearch') }}",
            data: {
                region_id: parseInt($this.val()),
            },
            success: function (response) {
                $('#subregion').prop('disabled', false);
                $('#subregion').children('option').remove();
                $('#subregion').append(response.subregions);
            },
            error: function (error) {
            }
        });
    });
    
});

//function initialize() {
//    var options = {
//      types: ['(country)']
//    };
//
//    var input = document.getElementById('country');
//    var places = new google.maps.places.Autocomplete(input, options);
//    console.log(places);
//}



//google.maps.event.addDomListener(window, 'load', initialize);

//google.maps.event.addDomListener(window, 'load', function () {
//    var places = new google.maps.places.Autocomplete(document.getElementById('city'), {types: ['(cities)']} );
//
//    google.maps.event.addListener(places, 'place_changed', function () {
//
////        $('#region').change(function(){
////            var places = $(this).find(":selected").text(); 
////            console.log(places);
//
//            var place = places.getPlace();
//            var address = place.formatted_address;
//            var latitude = place.geometry.location.lat();
//            var longitude = place.geometry.location.lng();
//            var mesg = "Address: " + address;
//            mesg += "\nLatitude: " + latitude;
//            mesg += "\nLongitude: " + longitude;
//            $('#latitude').val(latitude);
//            $('#longitude').val(longitude);
//
////        });
//    });
////    
//});

</script>
@if (config('access.captcha.registration'))
{!! Captcha::script() !!}
@endif
@endsection