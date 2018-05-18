<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\PropertyRequest;
use App\Models\ZipCode;
use App\Models\Property;
use App\Models\State;
use App\Models\County;
use App\Models\City;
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
use App\Notifications\Frontend\Auth\UserNeedsConfirmation;
use App\Http\Requests\Frontend\TestUserRequest;
use Illuminate\Support\Facades\Redirect;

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
    public function rentIndex()
    {
        $rents = Property::where('property_type',
                    config('constant.inverse_property_type.rent'))
                ->whereHas('architechture')
                ->whereHas('image')
                ->whereHas('additional_information')
                ->with(['architechture', 'image', 'additional_information'])->get();

        return view('backend.rent.index', ['rents' => $rents]);
    }

    public function saleIndex()
    {
        $sales = Property::where('property_type',
                    config('constant.inverse_property_type.sale'))
                ->whereHas('architechture')
                ->whereHas('image')
                ->whereHas('additional_information')
                ->with(['architechture', 'image', 'additional_information'])->get();
//        dd($sales->toArray());
        return view('backend.sale.index', ['sales' => $sales]);
    }

    public function vacationIndex()
    {
        $vacations = VacationProperty::whereHas('image')->whereHas('availableWeaks')
                ->with('image', 'availableWeaks')->get();

        return view('backend.vacation.index', ['vacations' => $vacations]);
    }

    public function rentEdit()
    {
        $AdditionalInformation = AdditionalInformation::wherehas('children')->with('children')->get();
        return view('backend.rent.edit',
            ['AdditionalInformation' => $AdditionalInformation]);
    }

    public function saleEdit()
    {
        $AdditionalInformation = AdditionalInformation::wherehas('children')->with('children')->get();
        return view('backend.sale.edit',
            ['AdditionalInformation' => $AdditionalInformation]);
    }

    public function vacationEdit()
    {
        return view('backend.vacation.edit');
    }

    public function propertyStore(PropertyRequest $request)
    {
//        dd($request->all());

        $data = $request->all();

        if ($request->property_type == config('constant.property_type.1') || $request->property_type
            == config('constant.property_type.2')) {
//Store property
            $isState          = State::where('state', $data['state'])->first();
            $isCity           = City::where('city', $data['city'])->first();
            $isCounty         = County::where('county', $data['county'])->first();
            $isZip            = ZipCode::where('zipcode', $data['zip'])->first();
            $isSchoolDistrict = SchoolDistrict::where('district',
                    $data['school_district'])->first();
            $isSchool         = School::where('name', $data['school'])->first();

            if (!$isState) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'State not found.');
            }
            if (!$isCity) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'City not found.');
            }
            if (!$isCounty) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'County not found.');
            }
            if (!$isZip) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'Zip code not found.');
            }
            if (!$isSchoolDistrict) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'SchoolDistrict not found.');
            }
            if (!$isSchool) {
                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'School not found.');
            }

            $property = new Property();

            if ($request->property_type == config('constant.property_type.1')) {
                $property->pets = config('constant.inverse_pets_welcome.'.$data['pets_welcome']);
            }

            $property->state_id         = $isState->id;
            $property->property_type    = config('constant.inverse_property_type.'.$data['property_type']);
            $property->city_id          = $isCity->id;
            $property->county_id        = $isCounty->id;
            $property->zip_code_id      = $isZip->id;
            $property->townhouse_apt    = $data['townhouse'];
            $property->street_address   = $data['street_address'];
            $property->price            = $data['price'];
            $property->virtual_tour_url = $data['vturl'];
            $property->display_phone    = config('constant.inverse_display_phone.'.$data['display_phone']);
            $property->agree            = config('constant.inverse_agree.'.$data['agree']);
            if ($property->save()) {
//end property
// store property images
                if ($request->images) {
                    foreach ($request->images as $img) {
                        $imageName = image_store($img);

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
                $propertyArchitecture->school_id           = $isSchool->id;
                $propertyArchitecture->home_type           = config('constant.inverse_home_type.'.$data['home_type']);
                $propertyArchitecture->beds                = $data['beds'];
                $propertyArchitecture->baths               = $data['baths'];
                $propertyArchitecture->plot_size           = $data['plotsize'];
                $propertyArchitecture->describe_your_home  = $data['description'];
                $propertyArchitecture->year_built          = $data['builtyear'];
                $propertyArchitecture->year_updated        = $data['updatedyear'];
                $propertyArchitecture->HOA_dues            = $data['hoadues'];
                $propertyArchitecture->total_rooms         = $data['total_rooms'];
                $propertyArchitecture->stories             = $data['no_of_stories'];
                $propertyArchitecture->garage_capacity     = $data['capacity_of_garage'];
                $propertyArchitecture->additional_features = $data['additional_features'];

                $propertyArchitecture->save();

// save additional informaion
                if ($data['additional_information']) {

                    foreach ($data['additional_information'] as $information) {

                        $additionalInfo                            = new additionalInformationProperty();
                        $additionalInfo->additional_information_id = $information;
                        $additionalInfo->property_id               = $property->id;
                        if ($additionalInfo->save()) {

                        }
                    }
                    return redirect()->route('frontend.rentCreate')->with('flash_success',
                            'Property saved successfully.');
                }
            } else {

                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'property not saved.');
            }
        } elseif ($request->property_type == config('constant.property_type.3')) {              //store vacation property
//            $isState  = State::where('state', $data['state'])->first();
//            $isCity   = City::where('city', $data['city'])->first();
//            $isCounty = County::where('county', $data['country'])->first();
//
//            if (!$isState) {
//                return redirect()->route('frontend.rentCreate')->with('flash_danger',
//                        'State not found.');
//            }
//            if (!$isCity) {
//                return redirect()->route('frontend.rentCreate')->with('flash_danger',
//                        'City not found.');
//            }
//            if (!$isCounty) {
//                return redirect()->route('frontend.rentCreate')->with('flash_danger',
//                        'County not found.');
//            }
//            dd($request->all());
//            dd('else');
//            dd(explode(',', $available_weeks));
            $vacationProperty = new VacationProperty();

            $vacationProperty->country                 = $data['country'];
            $vacationProperty->state                   = $data['state'];
            $vacationProperty->city                    = $data['city'];
            $vacationProperty->property_type           = config('constant.inverse_vacation_property_type.'.$data['vacation_property_type']);
            $vacationProperty->property_name           = $data['resort_name'];
            $vacationProperty->region                  = $data['region'];
            $vacationProperty->subregion               = $data['subregion'];
            $vacationProperty->point_based_timeshare   = config('constant.inverse_point_based_timeshare.'.$data['point_based_timeshare']);
            $vacationProperty->lock_out_unit           = config('constant.inverse_variable.'.$data['variable']);
            $vacationProperty->variable                = config('constant.inverse_lock_out_unit.'.$data['lock_out_unit']);
            $vacationProperty->exchange_timeshare      = config('constant.inverse_exchange_timeshare.'.$data['exchange_timeshare']);
            $vacationProperty->locations               = $data['locations'];
            $vacationProperty->bathrooms               = $data['bathrooms'];
            $vacationProperty->bedrooms                = $data['bedrooms'];
            $vacationProperty->sleeps                  = $data['sleeps'];
            $vacationProperty->price                   = $data['price'];
            $vacationProperty->rental_price_negotiable = config('constant.inverse_rental_price_negotiable.'.$data['rental_price_negotiable']);
            $vacationProperty->property_description    = $data['property_description'];
            $vacationProperty->ownership_type          = config('constant.inverse_ownership_type.'.$data['ownership_type']);
            $vacationProperty->is_available_for_sale   = config('constant.inverse_is_available_for_sale.'.$data['is_available_for_sale']);
            $vacationProperty->sale_price              = $data['sale_price'];
            $vacationProperty->lease_expire_year       = $data['lease_expire_year'];
            $vacationProperty->how_many_points         = $data['how_many_points'];
            $vacationProperty->annual_maintenance_fees = $data['annual_maintenance_fees'];

            if ($vacationProperty->save()) {
                if ($request->images) {                         //store vacation images
                    foreach ($request->images as $img) {
                        $imageName = image_store($img);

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
                                $vacationCheckin->checkin_day          = config('constant.inverse_available_weeks.'.$data['checkin_day']);
                                $vacationCheckin->save();
                            }
                            return redirect()->route('frontend.vacationCreate')->with('flash_success',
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

    public function destroyRent($id)
    {
        if (Property::where('id', $id)->where('property_type',
                config('constant.inverse_property_type.rent'))->delete()) {

            return response()->json(['success' => true, 'message' => 'Rent property deleted successfully'],
                    200);
        }

        return response()->json(['success' => true, 'message' => 'Rent property Deletion Failed'],
                500);
    }

    public function destroySale($id)
    {
//        dd($id);
        if (Property::where('id', $id)->where('property_type',
                config('constant.inverse_property_type.sale'))->delete()) {

            return response()->json(['success' => true, 'message' => 'Sale property deleted successfully'],
                    200);
        }

        return response()->json(['success' => true, 'message' => 'Sale property Deletion Failed'],
                500);
    }

    public function destroyVacation($id)
    {
        if (VacationProperty::where('id', $id)->where('property_type',
                config('constant.inverse_property_type.vacation'))->delete()) {

            return response()->json(['success' => true, 'message' => 'Vacation property deleted successfully'],
                    200);
        }

        return response()->json(['success' => true, 'message' => 'Vacation property Deletion Failed'],
                500);
    }
}