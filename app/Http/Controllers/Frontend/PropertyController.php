<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\PropertyRequest;
use App\Models\ZipCode;
use App\Models\Property;
use App\Models\State;
use App\Models\Region;
use App\Models\SubRegion;
use App\Models\County;
use App\Models\Country;
use App\Models\City;
use App\Models\NonUsCity;
use App\Models\SchoolDistrict;
use App\Models\School;
use App\Models\VacationAvailableCheckin;
use App\Models\VacationImage;
use App\Models\VacationProperty;
use App\Models\PropertyImage;
use App\Models\additionalInformationProperty;
use App\Models\PropertyArchitecture;
use App\Models\AdditionalInformation;
use App\Models\Access\User\User;
use App\Http\Requests\Frontend\TestUserRequest;
use Illuminate\Support\Facades\Redirect;
use Auth;
use App\Models\PropertyAvailability;
use App\Mail\AvailabilityConfirmation;
use Illuminate\Support\Facades\Mail;
use Session;
use File;

/**
 * Class LanguageController.
 */
class PropertyController extends Controller
{

    /**
     * @param $lang
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    private function _forgetOfferSession()
    {
        Session::forget('OFFER');
        Session::forget('PROPERTY');
    }

    public function rentsList()
    {
        $this->_forgetOfferSession();

        $properties = Property::where('user_id', Auth::id())
                ->where('property_type',
                    config('constant.inverse_property_type.Rent'))
                ->where('status',
                    config('constant.inverse_property_status.Available'))
                ->with(['user', 'architechture', 'images', 'additional_information'])
                ->latest()->get();
//        dump($properties->toArray());

        return view('frontend.property.rents_list',
            ['properties' => $properties]);
    }

    public function salesList()
    {
        $this->_forgetOfferSession();
        $properties = Property::where('user_id', Auth::id())
                ->where('property_type',
                    config('constant.inverse_property_type.Sale'))
                ->where('status',
                    config('constant.inverse_property_status.Available'))
                ->whereHas('architechture')
                ->with(['user', 'architechture', 'latestImage', 'additional_information'])
                ->latest()->get();
        return view('frontend.property.sales_list',
            ['properties' => $properties]);
    }

    public function vacationsList()
    {
        $properties = VacationProperty::where('user_id', Auth::id())
                ->where('status',
                    config('constant.inverse_property_status.Available'))
                ->with('images', 'availableWeeks')->latest()->get();
//        dd($properties->toArray());
        return view('frontend.property.vacations_list',
            ['properties' => $properties]);
    }

    public function schoolSearch(Request $request)
    {
        $schools    = School::where('school_district', $request->district_id)->get();
        $school_ids = $request->school_id;
        if ($schools) {
            $schools = view('properties.append_schools',
                compact('schools', 'school_ids'))->render();
            return response(['schools' => $schools, 'success' => true], 200);
        }

        return response(['schools' => '', 'success' => false], 500);
    }

    public function countrySearch(Request $request)
    {
        if ($request->region_id || $request->subregion_id || $request->country_id) {

            $countries  = Country::where('subregion_id', $request->subregion_id)->get();
            $subregions = SubRegion::where('region_id', $request->region_id)->get();

            $country_id   = $request->country_id;
            $subregion_id = $request->subregion_id;

            if ($countries) {
                $countries  = view('properties.append_countries',
                    compact('countries', 'country_id'))->render();
                $subregions = view('properties.append_subregions',
                    compact('subregions', 'subregion_id'))->render();
                return response(['countries' => $countries, 'subregions' => $subregions,
                    'success' => true], 200);
            }
        }

        return response(['message' => 'Something went wrong.', 'success' => false],
            500);
    }

    public function stateSearch(Request $request)
    {
        if ($request->state_id) {
            $states   = State::get();
            $state_id = $request->state_id;

            if ($states) {
                $states = view('properties.append_us_states',
                    compact('states', 'state_id'))->render();
                return response(['states' => $states,
                    'success' => true], 200);
            }
        }

        return response(['message' => 'Something went wrong.', 'success' => false],
            500);
    }

    public function citySearch(Request $request)
    {
        if ($request->country_id) {
            $country = Country::where('id', $request->country_id)->first();
            if ($request->country_id == 227) {

                $cities   = City::where('state_id', $request->state_id)->get();
                $usCities = true;
                $city_id  = $request->city_id;
                $cities   = view('properties.append_cities',
                    compact('cities', 'city_id', 'usCities'))->render();
                return response(['cities' => $cities, 'city_id' => $city_id, 'usCities' => $cities,
                    'success' => true], 200);
            } else {
                $cities      = NonUsCity::where('city_code', $country->city_code)->get();
                $nonUsCities = true;
                $cityName    = $request->city_id;
                $cities      = view('properties.append_cities',
                    compact('cities', 'cityName', 'nonUsCities'))->render();
                return response(['cities' => $cities, 'nonUsCities' => $nonUsCities,
                    'success' => true], 200);
            }
        } elseif($request->state_id && State::where('id', $request->state_id)->exists()){
            $usCities = true;
            $cities   = City::where('state_id', $request->state_id)->pluck('city','id');
            $zipCodes = ZipCode::whereIn('city_id', array_keys($cities->toArray()))->pluck('zipcode','id');
//            $cities   = view('properties.append_cities',
//                    compact('cities','usCities'))->render();
//            $zip   = view('properties.append_zipcodes',
//                    compact('zipCodes'))->render();
            return response(['cities' => $cities,'zipCodes'=>$zipCodes, 'success' => true], 200);
        } else {

            return response(['message' => 'Something went wrong.', 'success' => false],
                500);
        }
    }

    public function cityCountySearch(Request $request)
    {
        if ($request->state_id) {
            $counties  = County::where('state_id', $request->state_id)->get();
            $cities    = City::where('state_id', $request->state_id)->get();
            $city_id   = $request->city_id;
            $county_id = $request->county_id;

            $cities   = view('properties.append_cities',
                compact('cities', 'city_id'))->render();
            $counties = view('properties.append_counties',
                compact('counties', 'county_id'))->render();

            return response(['cities' => $cities, 'counties' => $counties, 'success' => true],
                200);
        } else {

            return response(['message' => 'Something went wrong.', 'success' => false],
                500);
        }
    }

    public function zipSearch(Request $request)
    {
        if ($request->city_id) {
            $zipCodes = ZipCode::where('city_id', $request->city_id)->pluck('zipcode','id');
            $zip_id   = $request->zip_id;
            if ($zipCodes) {
//                $zipCodes = view('properties.append_zipcodes',
//                    compact('zipCodes', 'zip_id'))->render();
                return response(['zipCodes' => $zipCodes, 'success' => true],
                    200);
            }
        }

        return response(['message' => 'Something went wrong.', 'success' => false],
            500);
    }

    public function schoolDistrict(Request $request)
    {
        if ($request->state) {
            $districtId = isset($request->districtId) ? $request->districtId : null;
            $state       = State::where('state', $request->state)->first();
            if ($state) {
                $schoolDistricts = SchoolDistrict::where('state_id', $state->id)->get();
                if (count($schoolDistricts) > 0) {
                    $schoolDistrict = view('properties.append_schoolDistrict',
                        compact('schoolDistricts', 'districtId'))->render();
                    return response(['schoolDistrict' => $schoolDistrict, 'success' => true],
                        200);
                }
                return response(['message' => 'School District not found.', 'success' => false],
                    500);
            }
            return response(['message' => 'State not found.', 'success' => false],
                500);
        }

        return response(['message' => 'Something went wrong.', 'success' => false],
            500);
    }

    public function rentCreate(Request $request)
    {
        if(!$request->has('id') || ($request->has('id') && Property::where('id',$request->id)->where('user_id',Auth::id())->exists())){
            $states   = State::get();
    //        $cities     = City::get();
            $cities   = [];
            $zipCodes = ZipCode::get();
            $counties = County::get();

            if (!$request->id) {
                $properties            = Property::where('property_type',
                        config('constant.inverse_property_type.Rent'))
                    ->with(['user', 'architechture', 'images', 'additional_information'])
                    ->get();
                $AdditionalInformation = AdditionalInformation::wherehas('children')->with('children')->get();
    //            $allDistricts          = SchoolDistrict::get();

                return view('properties.rent',
                    compact('zipCodes', 'counties', 'states', 'cities'),
                    ['AdditionalInformation' => $AdditionalInformation]);
            }
    //        dd($request->id);

            if ($request->type == config('constant.inverse_property_type.1') && $request->id) {                      //rent
                $AdditionalInformation   = AdditionalInformation::wherehas('children')->with('children')->get();
                $property                = Property::where('id', $request->id)->where('property_type',
                            config('constant.inverse_property_type.Rent'))
                        ->with(['architechture', 'images' => function($imgQuery) {
                                $imgQuery->latest();
                            }, 'additional_information' => function($q) {
                                $q->select('additional_information.*',
                                    'a_i_2.name as parent_name')->join('additional_information as a_i_2',
                                    'a_i_2.id', '=',
                                    'additional_information.parent_id');
                            }])->first();
    //            dd($property->toArray());
                $additional_information = $property->additional_information->groupBy('parent_name');

                $state   = State::where('id', $property->state_id)->first();
                $county  = County::where('id', $property->county_id)->first();
                $city    = City::where('id', $property->city_id)->first();
                $zipCode = ZipCode::where('id', $property->zip_code_id)->first();
                $school  = School::where('id', $property->architechture->school_id)->first();
    //            $allDistricts = SchoolDistrict::get();

                return view('properties.rent',
                    compact('zipCodes', 'counties', 'states', 'cities'),
                    ['property' => $property, 'school' => $school, 'state' => $state,
                    'county' => $county, 'city' => $city, 'zipCode' => $zipCode, 'additional_information' => $additional_information,
                    'AdditionalInformation' => $AdditionalInformation]);
            }

            return redirect()->back()->with(['flash_warning' => 'Something went wrong.']);
        }
        return redirect()->route('frontend.property.rentsList');
    }

    public function saleCreate(Request $request)
    {
        if(!isset($request->id) || (isset($request->id) && Property::where('id',$request->id)->where('user_id',Auth::id())->exists())){
            $states   = State::get();
    //        $cities     = City::get();
            $cities   = [];
            $zipCodes = ZipCode::get();
            $counties = County::get();

            if (!$request->id) {
                $AdditionalInformation = AdditionalInformation::wherehas('children')->with('children')->get();

                return view('properties.sale',
                    compact('zipCodes', 'countiimagees', 'states', 'cities'),
                    ['AdditionalInformation' => $AdditionalInformation]);
            }
            if ($request->type == config('constant.inverse_property_type.2') && $request->id) {
                $AdditionalInformation = AdditionalInformation::wherehas('children')->with('children')->get(); //Sale
                $property              = Property::where('id', $request->id)->where('property_type',
                            config('constant.inverse_property_type.Sale'))
                        ->with(['architechture', 'latestImage', 'additional_information' => function($q) {
                                $q->select('additional_information.*',
                                    'a_i_2.name as parent_name')->join('additional_information as a_i_2',
                                    'a_i_2.id', '=',
                                    'additional_information.parent_id');
                            }])->first();
                $additional_information = $property->additional_information->groupBy('parent_name');

                $state   = State::where('id', $property->state_id)->first();
                $county  = County::where('id', $property->county_id)->first();
                $city    = City::where('id', $property->city_id)->first();
                $zipCode = ZipCode::where('id', $property->zip_code_id)->first();
    //            dd($property->toArray());
                $school  = School::where('id', $property->architechture->school_id)->first();

                return view('properties.sale',
                    compact('zipCodes', 'counties', 'states', 'cities'),
                    ['property' => $property, 'school' => $school, 'state' => $state,
                    'county' => $county, 'city' => $city, 'zipCode' => $zipCode, 'AdditionalInformation' => $AdditionalInformation,
                    'additional_information' => $additional_information]);
            }
        }
        return redirect()->route('frontend.property.salesList');
    }

    public function vacationCreate(Request $request)
    {
        if(!isset($request->id) || (isset($request->id) && VacationProperty::where('id',$request->id)->where('user_id',Auth::id())->exists())){
            $states     = State::get();
    //        $cities     = City::get();
            $cities     = [];
            $regions    = Region::get();
            $subRegions = SubRegion::get();
            $countries  = Country::get();
            if (!$request->id) {

                return view('properties.vacation',
                    compact('regions', 'subRegions', 'countries', 'states', 'cities'));
            }

            $property = VacationProperty::where('id', $request->id)->with('images',
                    'availableWeeks')->first();
            if ($property) {
    //        dump($property->toArray());
                $state     = State::where('id', $property->state_id)->first();
                $region    = Region::where('id', $property->region_id)->first();
                $subRegion = SubRegion::where('id', $property->subregion_id)->first();
                $country   = Country::where('id', $property->country_id)->first();

                return view("properties.vacation",
                    compact('regions', 'subRegions', 'countries', 'states', 'cities'),
                    ['property' => $property, 'region' => $region, 'state' => $state,
                    'subRegion' => $subRegion, 'country' => $country]);
            }
            return view('properties.vacation',
                compact('regions', 'subRegions', 'countries', 'states', 'cities'));
            }
        return redirect()->route('frontend.property.vacationsList');
    }

//Store property
    public function propertyStore(PropertyRequest $request)
    {
//        dd($request->all());

        $data = $request->all();
        //Store Rent and Sale
        if ($request->property_type == config('constant.property_type.1') || $request->property_type
            == config('constant.property_type.2')) {
            $isState = State::where('state', $data['state'])->first();
            if (!$isState) {
                $isState         = new State();
                $isState->state  = $data['state'];
                $isState->postal = $data['state_short'];
                $isState->save();
            }
            $isCity  = City::where('city', $data['city'])->where('state_id',$isState->id)->first();
            if (!$isCity) {
                $isCity           = new City;
                $isCity->state_id = $isState->id;
                $isCity->city     = $data['city'];
                $isCity->save();
            }
            if ($data['county']) {
                $isCounty = County::where('county', $data['county'])->where('state_id',$isState->id)->first();
                if (!$isCounty) {
                    $isCounty           = new County;
                    $isCounty->state_id = $isState->id;
                    $isCounty->city     = $data['county'];
                    $isCounty->save();
                }
            }
            $isZip = ZipCode::where('zipcode', $data['zip'])->where('city_id',$isCity->id)->first();
             if (!$isZip) {
                $isZip            = new ZipCode;
                $isZip->state_id  = $isCity->id;
                $isZip->city      = $data['zipcode'];
                $isZip->latitude  = $data['latitude'];
                $isZip->longitude = $data['longitude'];
                $isZip->save();
            }
            $isSchoolDistrict = SchoolDistrict::where('id',
                    $data['school_district'])->first();
            $isSchool = School::whereIn('id', $data['school'])->first();
            if (!$isSchoolDistrict) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'SchoolDistrict not found.');
            }
            if (!$isSchool) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'School not found.');
            }

            $property = new Property();

            if ($request->property_type == config('constant.property_type.1')) {        //For Remt
                $property->pets = config('constant.inverse_pets_welcome.'.$data['pets_welcome']);
            }
            if ($request->property_type == config('constant.property_type.1')) {
                $property->lease_term = config('constant.inverse_lease_terms_available.'.$data['lease_term']);
            }

            $property->property_name = $data['property_id'];
            $property->state_id      = $isState->id;
            $property->user_id       = Auth::id();
            $property->property_type = config('constant.inverse_property_type.'.$data['property_type']);
            $property->city_id       = $isCity->id;
            if (isset($isCounty)) {
                $property->county_id = $isCounty->id;
            }
            $property->zip_code_id      = $isZip->id;
            $property->townhouse_apt    = $data['townhouse'];
            $property->street_address   = $data['street_address'];
            $property->price            = $data['price'];
            $property->virtual_tour_url = $data['vturl'];
            $property->latitude         = $data['latitude'];
            $property->longitude        = $data['longitude'];
            if (isset($data['display_phone'])) {
                $property->display_phone = config('constant.inverse_display_phone.'.$data['display_phone']);
            } else {
                $property->display_phone = config('constant.inverse_display_phone.No');
            }
            $property->agree  = config('constant.inverse_agree.'.$data['agree']);
            $property->status = config('constant.inverse_property_status.Available');
            if ($property->save()) {
//end property
// store property images
                if (isset($request->images)) {
                    foreach ($request->images as $img) {
                        $imageName = image_store($img, $property->id);

                        $propertyImage              = new PropertyImage();
                        $propertyImage->property_id = $property->id;
                        $propertyImage->image       = $imageName;
                        $propertyImage->save();
                    }
                }
// save property Architecture
                $propertyArchitecture                      = new PropertyArchitecture;
                $propertyArchitecture->property_id         = $property->id;
                $propertyArchitecture->school_district_id  = $isSchoolDistrict->id;
                $propertyArchitecture->school_id           = implode(',',
                    $data['school']);
                $propertyArchitecture->home_type           = config('constant.inverse_home_type.'.$data['home_type']);
                $propertyArchitecture->beds                = $data['beds'];
                $propertyArchitecture->baths               = $data['baths'];
                $propertyArchitecture->plot_size           = $data['lotsizeacre'];
                $propertyArchitecture->home_size           = $data['home_size'];
                $propertyArchitecture->describe_your_home  = $data['description'];
                $propertyArchitecture->year_built          = $data['builtyear'];
                $propertyArchitecture->year_updated        = $data['updatedyear'];
                $propertyArchitecture->HOA_dues            = $data['hoadues'];
                $propertyArchitecture->total_rooms         = $data['total_rooms'];
                $propertyArchitecture->stories             = $data['no_of_stories'];
                $propertyArchitecture->basement            = config('constant.inverse_basement.'.$data['basement']);
                $propertyArchitecture->garage_capacity     = $data['capacity_of_garage'];
                $propertyArchitecture->additional_features = $data['additional_features'];

                if ($propertyArchitecture->save()) {

// save additional informaion
                    if (isset($data['additional_information'])) {

                        foreach ($data['additional_information'] as $information) {

                            $additionalInfo                            = new additionalInformationProperty();
                            $additionalInfo->additional_information_id = $information;
                            $additionalInfo->property_id               = $property->id;
                            if ($additionalInfo->save()) {

                            }
                        }
                    }
                    if ($request->property_type == config('constant.property_type.1')) {

                        return redirect()->route('frontend.property.rentsList')->with('flash_success',
                                'Property saved successfully.');
                    }
                    return redirect()->route('frontend.property.salesList')->with('flash_success',
                            'Property saved successfully.');
                }
            } else {

                return redirect()->back()->with('flash_danger',
                        'property not saved.');
            }
        } elseif ($request->property_type == config('constant.property_type.3')) {              //store vacation property
//            dd($request->all());
            if (isset($data['state']) && $data['state']) {
                $isState = State::where('id', $data['state'])->first();
            }
            if ($data['city']) {
                $isUsCity    = City::where('id', $data['city'])->first();
                $isNonUsCity = NonUsCity::where('id', $data['city'])->first();
            }
            $isCountry   = Country::where('id', $data['country'])->first();
            $isRegion    = Region::where('id', $data['region'])->first();
            $isSubRegion = SubRegion::where('id', $data['subregion'])->first();

            if (isset($data['state']) && !$isState) {
                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'State not found.');
            }
            if (isset($isUsCity) && !$isUsCity) {
                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'City not found.');
            }
            if (isset($isNonUsCity) && !$isNonUsCity) {
                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'City not found.');
            }
            if (!$isCountry) {
                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'County not found.');
            }
            if (!$isRegion) {
                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'Region not found.');
            }
            if (!$isSubRegion) {
                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'Subregion not found.');
            }
            $vacationProperty = new VacationProperty();

            if (isset($isState)) {
                $vacationProperty->state_id = $isState->id;
            }
            if ($request->owner_address) {
                $vacationProperty->address = $request->owner_address;
            }
            if ($request->owner_zip) {
                $vacationProperty->zip_code = $request->owner_zip;
            }
            if ($isUsCity) {
                $vacationProperty->city = $isUsCity->id;
            }
            if ($isNonUsCity) {
                $vacationProperty->city = $isNonUsCity->id;
            }
            $vacationProperty->country_id              = $isCountry->id;
            $vacationProperty->user_id                 = Auth::id();
            $vacationProperty->property_type           = config('constant.inverse_vacation_property_type.'.$data['vacation_property_type']);
            $vacationProperty->property_name           = $data['resort_name'];
            $vacationProperty->property_web_link       = $data['propWebLink'];
            $vacationProperty->region_id               = $isRegion->id;
            $vacationProperty->subregion_id            = $isSubRegion->id;
            $vacationProperty->point_based_timeshare   = config('constant.inverse_point_based_timeshare.'.$data['point_based_timeshare']);
            $vacationProperty->points                  = $data['points'];
            $vacationProperty->lock_out_unit           = config('constant.inverse_lock_out_unit.'.$data['lock_out_unit']);
            $vacationProperty->variable                = config('constant.inverse_variable.'.$data['variable']);
            $vacationProperty->exchange_timeshare      = config('constant.inverse_exchange_timeshare.'.$data['exchange_timeshare']);
            $vacationProperty->locations               = $data['locations'];
            $vacationProperty->bathrooms               = $data['bathrooms'];
            $vacationProperty->bedrooms                = $data['bedrooms'];
            $vacationProperty->sleeps                  = $data['sleeps'];
            $vacationProperty->price                   = $data['price'];
            $vacationProperty->rental_price_negotiable = config('constant.inverse_rental_price_negotiable.'.$data['rental_price_negotiable']);
            $vacationProperty->property_description    = $data['property_description'];
            $vacationProperty->ownership_type          = $data['ownership_type'];
            $vacationProperty->is_available_for_sale   = config('constant.inverse_is_available_for_sale.'.$data['is_available_for_sale']);
            $vacationProperty->sale_price              = $data['sale_price'];
            $vacationProperty->lease_expire_year       = $data['lease_expire_year'];
            $vacationProperty->how_many_points         = $data['how_many_points'];
            $vacationProperty->annual_maintenance_fees = $data['annual_maintenance_fees'];
            $vacationProperty->status                  = config('constant.inverse_property_status.Available');
            $vacationProperty->latitude                = $data['latitude'];
            $vacationProperty->longitude               = $data['longitude'];

            if ($vacationProperty->save()) {
                if ($request->images) {                         //store vacation images
                    foreach ($request->images as $img) {
                        $imageName = image_store($img,$vacationProperty->id);

                        $vacationImage                       = new VacationImage();
                        $vacationImage->vacation_property_id = $vacationProperty->id;
                        $vacationImage->image                = $imageName;
                        if ($vacationImage->save()) {

                            $available_weeks = $data['available_weeks'];
                            $weeks           = explode(',', $available_weeks);
                            foreach ($weeks as $week) {
                                $vacationCheckin = new VacationAvailableCheckin();

                                $vacationCheckin->vacation_property_id = $vacationProperty->id;
                                $vacationCheckin->available_week       = $week;
                                $vacationCheckin->checkin_day          = $data['checkin_day'];
                                $vacationCheckin->save();
                            }
                            return redirect()->route('frontend.property.vacationsList')->with('flash_success',
                                    'Vacation property saved successfully.');
                        }
                    }
                }
            } else {

                return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                        'Vacation property not saved.');
            }
        } else {

            return redirect()->back()->with('flash_danger',
                    'Please select valid property.');
        }
    }

    public function propertyUpdate(PropertyRequest $request)
    {
//        dd($request->all());
        $data = $request->all();

        if ($request->images) {
            $storedImageCount  = PropertyImage::where('property_id',
                    $data['property_table_id'])->count();
            $commingImageCount = count($request->images);
            $totalImages       = $storedImageCount + $commingImageCount;
            if ($totalImages >= 10) {
                return redirect()->back()->with('flash_danger',
                        'Images count is greater then 15.');
            }
        }
        if ($data['property_submit'] && $data['property_table_id'] && $data['property_architecture_table_id']) {                       // Updating a property sale/rent
            $isState = State::where('state', $data['state'])->first();
            if (!$isState) {
                $isState         = new State();
                $isState->state  = $data['state'];
                $isState->postal = $data['state_short'];
                $isState->save();
            }
            $isCity  = City::where('city', $data['city'])->where('state_id',$isState->id)->first();
            if (!$isCity) {
                $isCity           = new City;
                $isCity->state_id = $isState->id;
                $isCity->city     = $data['city'];
                $isCity->save();
            }

            if ($data['county']) {
                $isCounty = County::where('county', $data['county'])->where('state_id',$isState->id)->first();
                if (!$isCounty) {
                    $isCounty           = new County;
                    $isCounty->state_id = $isState->id;
                    $isCounty->city     = $data['county'];
                    $isCounty->save();
                }
            }
            $isZip = ZipCode::where('zipcode', $data['zip'])->where('city_id',$isCity->id)->first();
             if (!$isZip) {
                $isZip            = new ZipCode;
                $isZip->state_id  = $isCity->id;
                $isZip->city      = $data['zipcode'];
                $isZip->latitude  = $data['latitude'];
                $isZip->longitude = $data['longitude'];
                $isZip->save();
            }
            $isSchoolDistrict = SchoolDistrict::where('id',
                    $data['school_district'])->first();
            $isSchool = School::whereIn('id', $data['school'])->first();

            if (!$isSchoolDistrict) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'SchoolDistrict not found.');
            }
            if (!$isSchool) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'School not found.');
            }

            if ($request->property_type == config('constant.property_type.1')) {
                $input['pets'] = config('constant.inverse_pets_welcome.'.$data['pets_welcome']);
            }
            if ($request->property_type == config('constant.property_type.1')) {
                $input['lease_term'] = config('constant.inverse_pets_welcome.'.$data['pets_welcome']);
            }

            $input['property_name']    = $data['property_id'];
            $input['state_id']         = $isState->id;
            $input['user_id']          = Auth::id();
            $input['property_type']    = config('constant.inverse_property_type.'.$data['property_type']);
            $input['city_id']          = $isCity->id;
            $input['county_id']        = $isCounty->id;
            $input['zip_code_id']      = $isZip->id;
            $input['townhouse_apt']    = $data['townhouse'];
            $input['street_address']   = $data['street_address'];
            $input['price']            = $data['price'];
            $input['virtual_tour_url'] = $data['vturl'];
            if (isset($data['display_phone'])) {
                $input['display_phone'] = config('constant.inverse_display_phone.'.$data['display_phone']);
            } else{
                $input['display_phone'] = config('constant.inverse_display_phone.No');
            }
            $input['agree'] = config('constant.inverse_agree.'.$data['agree']);

            if (Property::where('id', $data['property_table_id'])->where('user_id',
                    Auth::id())->update($input)) {

                if (isset($request->image_ids) && $request->image_ids) {
                    $deletedImageIds = explode(',',$request->image_ids);
                    $deletedImages = PropertyImage::whereIn('id',$deletedImageIds)->where('property_id',$data['property_table_id'])->get();
                    foreach($deletedImages as $delete){
                        if(File::delete(storage_path(config('constant.property_image_path').$data['property_table_id'] .'/'. $delete->image)))
                        {
                            PropertyImage::where('id',$delete->id)->forceDelete();
                        }
                    }
                }

                if ($request->images) {
                    foreach ($request->images as $img) {
                        $imageName                  = image_store($img,$data['property_table_id']);
                        $propertyImage              = new PropertyImage();
                        $propertyImage->property_id = $data['property_table_id'];
                        $propertyImage->image       = $imageName;
                        $propertyImage->save();
                    }
                }
                $architectureInput['property_id']        = $data['property_table_id'];
                $architectureInput['school_district_id'] = $data['school_district'];
                $architectureInput['school_id']          = implode(',',$data['school']);
                $architectureInput['home_type']          = config('constant.inverse_home_type.'.$data['home_type']);
                $architectureInput['beds']               = $data['beds'];
                $architectureInput['baths']              = $data['baths'];
                $architectureInput['plot_size']          = $data['lotsizeacre'];
                $architectureInput['home_size']          = $data['home_size'];
                $architectureInput['describe_your_home'] = $data['description'];
                $architectureInput['year_built']         = $data['builtyear'];
                $architectureInput['year_updated']       = $data['updatedyear'];
                $architectureInput['HOA_dues']           = $data['hoadues'];
                $architectureInput['total_rooms']        = $data['total_rooms'];
                $architectureInput['stories']            = $data['no_of_stories'];
                if (isset($data['basement'])) {
                    $architectureInput['basement'] = config('constant.inverse_basement.'.$data['basement']);
                }
                $architectureInput['garage_capacity']     = $data['capacity_of_garage'];
                $architectureInput['additional_features'] = $data['additional_features'];

                if (PropertyArchitecture::where('id',
                            $data['property_architecture_table_id'])
                        ->where('property_id', $data['property_table_id'])->update($architectureInput)) {

                    if (isset($data['additional_information'])) {
                        additionalInformationProperty::where('property_id',
                                $data['property_table_id'])
                            ->where('additional_information_id',
                                $data['property_architecture_table_id'])->forcedelete();

                        foreach ($data['additional_information'] as $information) {
                            $additionalInfo                            = new additionalInformationProperty();
                            $additionalInfo->additional_information_id = $information;
                            $additionalInfo->property_id               = $data['property_table_id'];
                            $additionalInfo->save();
                        }
                    }
                }
                if ($data['property_type'] == config('constant.property_type.1')) {

                    return redirect()->route('frontend.property.rentsList')->with('flash_success',
                            'Property updated successfully.');
                }
                if ($data['property_type'] == config('constant.property_type.2')) {

                    return redirect()->route('frontend.property.salesList')->with('flash_success',
                            'Property updated successfully.');
                }
            } else {
                return redirect()->route('frontend.saleCreate')->with('flash_danger',
                        'property not updated.');
            }
        }
    }

    public function vacationUpdate(PropertyRequest $request)
    {
//        dd($request->all());
        $data = $request->all();
        if ($request->images) {
            $storedImageCount  = VacationImage::where('vacation_property_id',
                    $request->property_id)->count();
            $commingImageCount = count($request->images);
            $totalImages       = $storedImageCount + $commingImageCount;
            if ($totalImages >= 15) {
                return redirect()->back()->with('flash_danger',
                        'Images count is greater then 15.');
            }
        }
        if($request->state){
            $isState     = State::where('id', $data['state'])->first();
            if (!$isState) {
                return redirect()->back()->with('flash_danger', 'State not found.');
            }
        }
        if ($data['city']) {
            $isUsCity    = City::where('id', $data['city'])->first();
            $isNonUsCity = NonUsCity::where('id', $data['city'])->first();
        }
        $isCountry   = Country::where('id', $data['country'])->first();
        $isRegion    = Region::where('id', $data['region'])->first();
        $isSubRegion = SubRegion::where('id', $data['subregion'])->first();
        if (isset($isUsCity) && !$isUsCity) {
            return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                    'City not found.');
        }
        if (isset($isNonUsCity) && !$isNonUsCity) {
            return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                    'City not found.');
        }
        if (!$isCountry) {
            return redirect()->back()->with('flash_danger', 'County not found.');
        }
        if (!$isRegion) {
            return redirect()->back()->with('flash_danger', 'Region not found.');
        }
        if (!$isSubRegion) {
            return redirect()->back()->with('flash_danger',
                    'Subregion not found.');
        }


        $ifExists = VacationProperty::where('id', $data['property_id'])->where('user_id',
                Auth::id())->first();

        if ($data['property_submit'] && $data['property_id'] && $ifExists) {

            if(isset($isState)){
                $input['state_id'] = $isState->id;
            }
            $input['country_id']              = $isCountry->id;
            $input['city']                    = $data['city'];
            $input['property_name']           = $data['resort_name'];
            $input['property_type']           = config('constant.inverse_vacation_property_type.'.$data['vacation_property_type']);
            $input['region_id']               = $isRegion->id;
            $input['subregion_id']            = $isSubRegion->id;
            $input['zip_code']                = $data['owner_zip'];
            $input['address']                 = $data['owner_address'];
            $input['point_based_timeshare']   = config('constant.inverse_point_based_timeshare.'.$data['point_based_timeshare']);
            $input['lock_out_unit']           = config('constant.inverse_lock_out_unit.'.$data['lock_out_unit']);
            $input['variable']                = config('constant.inverse_variable.'.$data['variable']);
            $input['exchange_timeshare']      = config('constant.inverse_exchange_timeshare.'.$data['exchange_timeshare']);
            $input['locations']               = $data['locations'];
            $input['bathrooms']               = $data['bathrooms'];
            $input['bedrooms']                = $data['bedrooms'];
            $input['sleeps']                  = $data['sleeps'];
            $input['price']                   = $data['price'];
            $input['points']                  = $data['points'];
            $input['rental_price_negotiable'] = config('constant.inverse_rental_price_negotiable.'.$data['rental_price_negotiable']);
            $input['property_description']    = $data['property_description'];
            $input['is_available_for_sale']   = config('constant.inverse_is_available_for_sale.'.$data['is_available_for_sale']);
            $input['ownership_type']          = $data['ownership_type'];
            $input['sale_price']              = $data['sale_price'];
            $input['property_web_link']       = $data['propWebLink'];
            $input['lease_expire_year']       = $data['lease_expire_year'];
            $input['how_many_points']         = $data['how_many_points'];
            $input['annual_maintenance_fees'] = $data['annual_maintenance_fees'];

//        if (Property::where('id', $data['property_table_id'])->where('user_id',
//                    Auth::id())->update($input)) {
            if (VacationProperty::where('id', $data['property_id'])->where('user_id',
                    Auth::id())->update($input)) {
                if (isset($request->image_ids) && $request->image_ids) {
                    $deletedImageIds = explode(',',$request->image_ids);
                    $deletedImages = PropertyImage::whereIn('id',$deletedImageIds)->where('property_id',$request->property_id)->get();
                    foreach($deletedImages as $delete){
                        if(File::delete(storage_path(config('constant.property_image_path'). $request->property_id .'/'. $delete->image)))
                        {
                            PropertyImage::where('id',$delete->id)->forceDelete();
                        }
                    }
                }
                if ($request->images) {                         //store vacation images
                    foreach ($request->images as $img) {
                        $imageName                           = image_store($img, $request->property_id);
                        $vacationImage                       = new VacationImage();
                        $vacationImage->vacation_property_id = $data['property_id'];
                        $vacationImage->image                = $imageName;
                        $vacationImage->save();
                    }
                }
                VacationAvailableCheckin::where('vacation_property_id',
                    $data['property_id'])->forcedelete();
                $available_weeks = $data['available_weeks'];
                $weeks           = explode(',', $available_weeks);
                foreach ($weeks as $week) {
                    $vacationCheckin = new VacationAvailableCheckin();

                    $vacationCheckin->vacation_property_id = $data['property_id'];
                    $vacationCheckin->available_week       = $week;
                    $vacationCheckin->checkin_day          = $data['checkin_day'];
                    $vacationCheckin->save();
                }
                return redirect()->route('frontend.property.vacationsList')->with('flash_success',
                        'Vacation property saved successfully.');
            }
        } else {

            return redirect()->route('frontend.vacationCreate')->with('flash_danger',
                    'Vacation property not saved.');
        }
        return redirect()->back();
    }

    public function salesHome()
    {
        $saleProperties = Property::where('property_type',config('constant.inverse_property_type.Sale'))
            ->with('images')
            ->latest()
            ->limit(4)
            ->get();
        $rentProperties = Property::where('property_type',config('constant.inverse_property_type.Rent'))
            ->latest()
            ->limit(4)
            ->get();
        $vacationProperties = VacationProperty::latest()
            ->limit(4)
            ->get();

        return view('frontend.property.sales_home',compact('vacationProperties','rentProperties','saleProperties'));
    }

    public function rentsHome()
    {
        $saleProperties = Property::where('property_type',config('constant.inverse_property_type.Sale'))
            ->with('images')
            ->latest()
            ->limit(4)
            ->get();
        $rentProperties = Property::where('property_type',config('constant.inverse_property_type.Rent'))
            ->latest()
            ->limit(4)
            ->get();
        $vacationProperties = VacationProperty::latest()
            ->limit(4)
            ->get();
        return view('frontend.property.rents_home',compact('vacationProperties','rentProperties','saleProperties'));
    }

    public function vacationsHome()
    {
        $saleProperties = Property::where('property_type',config('constant.inverse_property_type.Sale'))
            ->with('images')
            ->latest()
            ->limit(4)
            ->get();
        $rentProperties = Property::where('property_type',config('constant.inverse_property_type.Rent'))
            ->with('images')
            ->latest()
            ->limit(4)
            ->get();
        $vacationProperties = VacationProperty::latest()
            ->with('images')
            ->limit(4)
            ->get();
        return view('frontend.property.vacations_home',compact('vacationProperties','rentProperties','saleProperties'));
    }

    public function rentSearch()
    {
        $states = State::get();
        return view('frontend.property.rent_search_view', compact('states'));
    }

    public function saleSearch()
    {
        $states = State::get();

        return view('frontend.property.sale_search_view', compact('states'));
    }

    public function searchedSale(Request $request)
    {
//        dd($request->all());
//        if ($request->type) {
            return $this->_searchedProperty($request);
//        }
        return view('frontend.property.sale_search_view');
    }

    public function searchedRent(Request $request)
    {
//        dd($request->all());
        if ($request->type) {
            return $this->_searchedProperty($request);
        }
        return view('frontend.property.rent_search_view');
    }

//    public function propertySearch(Request $request, $type = '')
//    {
//        if ($request->type) {
//            return $this->_searchedProperty($request);
//        }
//        return view('frontend.property.search_view');
//    }

    private function _searchedProperty($request)
    {
//        dd($request->all());
        $data = $request->all();
        $states = State::get();
        
        $rent = false;
        $sale = false;
        
        if ($request->type == config('constant.property_type.1')) {
            $sale = true;
        } else {
            $sale = true;
        }
        if($request->latitude && $request->longitude){
            $loggedInLatitude  = $request->latitude;
            $loggedInLongitude = $request->longitude;
            $haversine = "( 6371 * acos(cos(radians($loggedInLatitude)) * cos(radians(latitude))
                    * cos(radians(longitude) - radians($loggedInLongitude)) + sin(radians($loggedInLatitude))
                    * sin(radians(latitude))))";
        }
        if ($request->type == config('constant.property_type.1')) {
            $search = Property::where('property_type',
                    config('constant.inverse_property_type.Rent'))->whereHas('user');
        } else {
            $search = Property::where('property_type',
                    config('constant.inverse_property_type.Sale'))->whereHas('user');
        }

        if ($request->state && !$request->zip && !$request->city && !$request->radius) {
            $search->where('state_id',$request->state);
        }
        if ($request->state && $request->city && !$request->zip && !$request->radius) {
            $search->where('state_id',$request->state)->where('city_id',$request->city);
        }
        if ($request->state && $request->city && $request->zip && !$request->radius) {
            $search->where('state_id',$request->state)
                    ->where('city_id',$request->city)
                    ->where('zip_code_id',$request->zip);
        }
        if ($request->state && !$request->city && $request->zip && !$request->radius) {
            $search->where('state_id',$request->state)
                    ->where('zip_code_id',$request->zip);
        }
        if ($request->state && $request->city && $request->zip && $request->radius) {
            $isZip = ZipCode::where('id',$request->zip)->select('id')->first();
            if(!$isZip){
                if ($rent) {
                    return view('frontend.property.rent_search_view',['search'=>[], 'states'=>$states,'data'=>$data]);
                }
                return view('frontend.property.sale_search_view',['search'=>[], 'states'=>$states,'data'=>$data]);
            }
            $search->where('city_id',$request->city)->where('zip_code_id',$request->zip);
            $search->selectRaw("id,street_address,price,lease_term,townhouse_apt,state_id,property_type,latitude,longitude, {$haversine} AS distance")
                ->whereRaw("{$haversine} < ?", [$request->radius]);
        }
        if ($request->state && !$request->city && $request->zip && $request->radius) {
            $isZip = ZipCode::where('id',$request->zip)->select('id')->first();
            if(!$isZip){
                if ($rent) {
                    return view('frontend.property.rent_search_view',['search'=>[], 'states'=>$states,'data'=>$data]);
                }
                return view('frontend.property.sale_search_view',['search'=>[], 'states'=>$states,'data'=>$data]);
            }
            $search->where('zip_code_id',$request->zip);
            $search->selectRaw("id,zip_code_id,street_address,price,lease_term,townhouse_apt,state_id,property_type,latitude,longitude, {$haversine} AS distance")
            ->whereRaw("{$haversine} < ?", [$request->radius]);
        }
        if ($request->pets) {
            $search->where('pets', 'LIKE',
                '%'.config('constant.inverse_pets_welcome'.$request->pets).'%');
        }
        if ( $request->lease) {
            $search->where('lease_term', 'LIKE',
                '%'.config('constant.inverse_lease_terms_available'.$request->lease).'%');
        }
        if ($request->beds) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->where('beds', 'LIKE', '%'.$request->beds.'%');
            });
        }
        if ($request->proptype) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->where('home_type',$request->proptype);
            });
        }
        if ($request->pricefrom) {
            $search->where('price','>=',$request->pricefrom);
        }
        if ($request->priceto) {
            $search->where('price','<=',$request->priceto);
        }
        if ($request->pricefrom && $request->priceto) {
            $search->whereBetween('price',
                [$request->pricefrom, $request->priceto]);
        }
        if ($request->schoolDistrict) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->where('school_district_id', 'LIKE',
                    '%'.$request->schoolDistrict.'%');
            });
        }
        if ($request->baths) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->where('baths', 'LIKE', '%'.$request->baths.'%');
            });
        }
        if ($request->home_size) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->where('home_size',$request->home_size);
            });
        }
        
        if ($request->builtmax && $request->builtYear) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->whereBetween('year_built',
                    [$request->builtYear, $request->builtmax]);
            });
        }
        if ($request->builtYear) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->where('year_built','>=',$request->builtYear);
            });
        }
        if ($request->builtmax) {
            $search->whereHas('architechture',
                function($q) use($request) {
                $q->where('year_built','<=',$request->builtmax);
            });
        }
        if ($request->limit) {
            $searchResult = $search->whereHas('architechture')->with('architechture', 'images')->latest()->paginate($request->limit);
        } else {
            $searchResult = $search->whereHas('architechture')->with('architechture', 'images')->latest()->paginate($request->limit);
        }
        if ($rent) {
            return view('frontend.property.rent_search_view',
                compact('states','data'))->with(['search'=>$searchResult]);
        }
        
        return view('frontend.property.sale_search_view',
            compact('states','data'))->with(['search'=>$searchResult]);
    }

    public function vacationSearch()
    {
        $regions    = Region::get();
        $subRegions = SubRegion::get();

        return view('frontend.property.vacation_search',
            compact('regions', 'subRegions'));
    }

    public function vacationSearching(Request $request)
    {
//        dd($request->all());

        new VacationProperty();
        if ($request->category) {
            if ($request->category == "Timeshare") {
                $search->where('property_type', 'LIKE',
                    '%'.config('constant.inverse_vacation_property_type.Timeshare').'%');
            } elseif ($request->category == "Owner Property") {
                $search->where('property_type', 'LIKE',
                    '%'.config('constant.inverse_vacation_property_type.Owner Property').'%');
            } else {
                $search->where('property_type', 'LIKE',
                        '%'.config('constant.inverse_vacation_property_type.Owner Property').'%')
                    ->orWhere('property_type', 'LIKE',
                    '%'.config('constant.inverse_vacation_property_type.Timeshare').'%');
            }
        }
        if ($request->region) {
            $search->where('region_id', 'LIKE',
                '%'.$request->region.'%');
        }
        if ($request->beds) {
            $search->where('bedrooms', 'LIKE', '%'.$request->beds.'%');
        }
        if ($request->baths) {
            $search->where('bathrooms', 'LIKE',
                '%'.$request->baths.'%');
        }

        if ($request->pricefrom && $request->priceto) {
            $search->whereBetween('price',
                [$request->pricefrom, $request->priceto]);
        }
        if ($request->book) {
            $search->whereHas('availabilities',
                function($query) use($request) {
                $query->where('start_date', $request->book);
            });
        }
        if ($request->locks) {
            $search->where('lock_out_unit', 'LIKE',
                '%'.config('constant.inverse_lock_out_unit'.$request->locks).'%');
        }
        if ($request->exchange_timeshare) {
            $search->where('exchange_timeshare', 'LIKE',
                '%'.config('constant.inverse_exchange_timeshare'.$request->exchange_timeshare).'%');
        }
        if ($request->is_available_for_sale) {
            $search->where('is_available_for_sale', 'LIKE',
                '%'.config('constant.inverse_is_available_for_sale'.$request->is_available_for_sale).'%');
        }

        $search->with('images', 'availableWeeks')->latest()->get();
//        dump($search->toArray());

        $regions    = Region::get();
        $subRegions = SubRegion::get();

        return view('frontend.property.vacation_search',
            compact('search', 'regions', 'subRegions'));
    }

    public function districtAdvanceSearch(Request $request)
    {
        $schoolDistricts = SchoolDistrict::where('district', 'LIKE', '%'.$request->term.'%')->select('id','district')->get();
        $schoolDistricts->transform(function ($item, $key) {
            return ['id'=>$item->id, 'text'=>$item->district];
        });
        return response(['results' => $schoolDistricts], 200);
    }

    public function propertyDetails($id, $type = "")
    {
        if (Property::where('id',$id)->whereHas('user')->exists()) {
            $property                = Property::where('id', $id)
                    ->whereHas('user')
                    ->with(['user', 'saleOffer' , 'rentOffer' ,'favorites', 'architechture',
                        'images',
                        'availability' => function($q) {
                            $q->where('user_id', null);
                        },
                        'additional_information' => function($q) {
                            $q->select('additional_information.*',
                                'a_i_2.name as parent_name')->join('additional_information as a_i_2',
                                'a_i_2.id', '=',
                                'additional_information.parent_id');
                        }
                    ])->first();
            $state   = State::where('id', $property->state_id)->first();
            $county  = County::where('id', $property->county_id)->first();
            $city    = City::where('id', $property->city_id)->first();
            $zipCode = ZipCode::where('id', $property->zip_code_id)->first();
            $schools = School::where('id', $property->architechture->school_id??0)->with('district')->get();
            $additional_information = $property->additional_information->groupBy('parent_name');
//            dd($property->toArray());
            return view("frontend.property.details",
                ['property' => $property, 'schools' => $schools, 'state' => $state,
                'county' => $county, 'city' => $city, 'zipCode' => $zipCode, 'additional_information' => $additional_information]);
        } else {
            return redirect()->back()->withFlashDanger('Property not found.');
        }
    }

    public function vacationDetails($id)
    {
        if (VacationProperty::find($id)) {
            $vacation  = VacationProperty::where('id', $id)->with(['images', 'availableWeeks'])->first();
            $state     = State::where('id', $vacation->state_id)->first();
            $region    = Region::where('id', $vacation->region_id)->first();
            $subRegion = SubRegion::where('id', $vacation->subregion_id)->first();
            $country   = Country::where('id', $vacation->country_id)->first();

            return view("frontend.property.vacation-details",
                ['vacation' => $vacation, 'region' => $region, 'state' => $state,
                'subRegion' => $subRegion, 'country' => $country]);
        } else {
            return redirect()->back()->withFlashDanger('Property not found.');
        }
    }

    public function propertyDelete($id = null)
    {
        if ($id) {
            $property = Property::where('id', $id)->where('user_id', Auth::id())->first();
            if ($property) {
                Property::where('id', $id)->delete();
                if ($property->property_type == config('constant.inverse_property_type.Sale')) {
                    return redirect()->route('frontend.property.salesList')->withFlashDanger('Sale property deleted successfully.');
                }
                if ($property->property_type == config('constant.inverse_property_type.Rent')) {
                    return redirect()->route('frontend.property.rentsList')->withFlashDanger('Rent property deleted successfully.');
                }
            }
        } else {
            return redirect()->back()->withFlashDanger('Property not found.');
        }
    }

    public function vacationPropertyDelete($id = null)
    {
        if ($id) {
            if (VacationProperty::where('id', $id)->where('user_id', Auth::id())->exists()) {
                VacationProperty::where('id', $id)->delete();
                return redirect()->route('frontend.property.vacationsList')->withFlashDanger('Vacation property deleted successfully.');
            }
        } else {
            return redirect()->back()->withFlashDanger('Property not found.');
        }
    }

    public function manageAvailabilty(Request $request, $id)
    {
        $property = $this->searchAvailability($id);
        if (!$property) {
            return redirect()->back()->withFlashDanger("Property not found");
        }
        return view("frontend.property.availability")->with('property',
                $property);
    }

    public function addAvailability(Request $request)
    {
        $data     = $request->all();
        $property = Property::where(['id' => $data['property_id'], 'user_id' => Auth::id()])->get()->first();
        if (!$property) {
            return redirect()->back()->withFlashDanger("Property not found");
        } else {
            $availability             = new PropertyAvailability;
            $availability->date       = $data['date'] ? date('Y-m-d',
                    strtotime($data['date'])) : date('Y-m-d');
            $startTime                = new \DateTime($data['start_time']);
            $endTime                  = new \DateTime($data['end_time']);
            $availability->start_time = $startTime->format("H:i:s");
            $availability->end_time   = $endTime->format("H:i:s");
            $property->availability()->save($availability);
            return redirect()->back()->withFlashSuccess("Availability Added");
        }
    }

    function searchAvailability($id, $search = [])
    {
        $property = Property::where(['id' => $id, 'user_id' => Auth::id()])
            ->with(['availability' => function ($query) use($search) {
                $query->whereYear('date', $search['selectedYear'] ?? date('Y'))
                ->whereMonth('date', $search['selectedMonth'] ?? date('m'));
            }]);
        return $property->get()->first();
    }

    function getAvailability(Request $request)
    {
        return $this->searchAvailability($request->get('id'),$request->get('search'));
    }

    function destroyAvailability($id)
    {
        $property = PropertyAvailability::find($id);
        if (!$property) {
            return redirect()->back()->withFlashDanger("Availability not found");
        } else {
            $property->delete();
            return redirect()->back()->withFlashSuccess("Availability Deleted");
        }
    }

    public function manageVacationAvailabilty(Request $request, $id)
    {
        $property = VacationProperty::where(['id' => $id, 'user_id' => Auth::id()])->get()->first();
        if (!$property) {
            return redirect()->back()->withFlashDanger("Property not found");
        }
        return view("frontend.property.vacation_availability")->with('property',
                $property);
    }

    public function updateVacationDates(Request $request, $id)
    {
        $property = VacationProperty::where(['id' => $id, 'user_id' => Auth::id()])->get()->first();
        if ($property) {
            $data = ['start_date' => $request->get('date')];
            if ($request->get('type') == 'add')
                    $property->availabilities()->create($data);
            else $property->availabilities()->where($data)->delete();
            return response(['status' => true], 200);
        }
    }

    public function confirmAvailability(Request $reqeust, $id)
    {
        $event = PropertyAvailability::find($id);
        if ($event) {
            $event->user_id = Auth::id();
            $event->save();
            Mail::to($event->property->user)->send(new AvailabilityConfirmation($event,
                Auth::User()));
            return redirect()->back()->withFlashSuccess("Thank you for Scheduling the date and time to view the property. We have informed to the property owner via email. The property owner will get back to you as soon as possible.");
        } else {
            return redirect()->back()->withFlashDanger("Availability not found for this property");
        }
    }

    public function propertyImageDelete($id)
    {
        if (PropertyImage::find($id)) {
            if (PropertyImage::where('id', $id)->delete()) {

                return response()->json(['success' => true], 200);
            }

            return response()->json(['success' => false, 'message' => 'Property Image not deleted.'],
                    500);
        }
        return response()->json(['success' => false, 'message' => 'Please enter a valid image.'],
                500);
    }
}