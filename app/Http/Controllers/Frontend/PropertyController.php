<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ZipCode;
use App\Models\Property;
use App\Models\State;
use App\Models\County;
use App\Models\City;
use App\Models\SchoolDistrict;
use App\Models\School;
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
    public function rentCreate()
    {
        $AdditionalInformation = AdditionalInformation::wherehas('children')->with('children')->get();
        return view('properties.rent',
            ['AdditionalInformation' => $AdditionalInformation]);
    }

    public function saleCreate()
    {
        $AdditionalInformation = AdditionalInformation::wherehas('children')->with('children')->get();
        return view('properties.sale',
            ['AdditionalInformation' => $AdditionalInformation]);
    }
    public function vacationCreate()
    {
        return view('properties.vacation');
    }

    public function propertyStore(Request $request)
    {
        dd($request->all());
        $data = $request->all();
        if ($request->property_type == config('constant.property_type.1') || $request->property_type
            == config('constant.property_type.2')) {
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
                $propertyArchitecture->home_type           = $data['home_type'];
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
                        $additionalInfo->save();
                    }
                }
                return redirect()->route('frontend.rentCreate');
            } else {

                return redirect()->route('frontend.rentCreate')->with('flash_danger',
                        'property not saved.');
            }
        } elseif ($request->property_type == config('constant.property_type.3')) {
            
        }
    }
}