<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\PropertyRequest;
use App\Models\ZipCode;
use App\Models\County;
use App\Models\City;
use App\Models\State;
use App\Models\Property;
use App\Models\VacationProperty;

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
                    config('constant.inverse_property_type.Rent'))
                ->whereHas('architechture')
                ->whereHas('image')
                ->whereHas('additional_information')
                ->with(['architechture', 'image', 'additional_information'])->latest()->get();

        return view('backend.rent.index', ['rents' => $rents]);
    }

    public function saleIndex()
    {
        $sales = Property::where('property_type',
                    config('constant.inverse_property_type.Sale'))
                ->whereHas('architechture')
                ->whereHas('image')
                ->whereHas('additional_information')
                ->with(['architechture', 'image', 'additional_information'])->latest()->get();

        return view('backend.sale.index', ['sales' => $sales]);
    }

    public function vacationIndex()
    {
        $vacations = VacationProperty::whereHas('image')->whereHas('availableWeaks')
                ->with('image', 'availableWeaks')->latest()->get();

        return view('backend.vacation.index', ['vacations' => $vacations]);
    }

// Single Page details
    public function saleDetail($id)
    {
        $saleDetails = Property::where('id',$id)->where('property_type',
                    config('constant.inverse_property_type.Sale'))
                ->with(['architechture', 'image', 'additional_information'])->first();

        $state= State::where('id',$saleDetails->state_id)->first();
        $country= County::where('id',$saleDetails->county_id)->first();
        $city= City::where('id',$saleDetails->city_id)->first();
        $zipCode= ZipCode::where('id',$saleDetails->zip_code_id)->first();

        return view('backend.sale.details', 
            ['saleDetails' => $saleDetails,'state'=>$state,'country'=>$country,'city'=>$city,'zipCode'=>$zipCode]);
    }
    public function rentDetail($id)
    {
        $rentDetails = Property::where('id',$id)->where('property_type',
                    config('constant.inverse_property_type.Rent'))
                ->with(['architechture', 'image', 'additional_information'])->first();
        dd($rentDetails);
        return view('backend.vacation.index', ['rentDetails' => $rentDetails]);
    }
    public function vacationDetail($id)
    {
        $vacationDetails = VacationProperty::where('id',$id)
                ->with('image', 'availableWeaks')->first();

        dd($vacationDetails->toArray());
        return view('backend.vacation.index', ['vacationDetails' => $vacationDetails]);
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
        if (VacationProperty::where('id', $id)->delete()) {

            return response()->json(['success' => true, 'message' => 'Vacation property deleted successfully'],
                    200);
        }

        return response()->json(['success' => true, 'message' => 'Vacation property Deletion Failed'],
                500);
    }
}