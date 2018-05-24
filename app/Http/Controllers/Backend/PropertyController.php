<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Frontend\PropertyRequest;
use App\Models\ZipCode;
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
                    config('constant.inverse_property_type.rent'))
                ->whereHas('architechture')
                ->whereHas('image')
                ->whereHas('additional_information')
                ->with(['architechture', 'image', 'additional_information'])->latest()->get();

        return view('backend.rent.index', ['rents' => $rents]);
    }

    public function saleIndex()
    {
        $sales = Property::where('property_type',
                    config('constant.inverse_property_type.sale'))
                ->whereHas('architechture')
                ->whereHas('image')
                ->whereHas('additional_information')
                ->with(['architechture', 'image', 'additional_information'])->latest()->get();
//        dd($sales->toArray());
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
                    config('constant.inverse_property_type.sale'))
                ->with(['architechture', 'image', 'additional_information'])->first();
        
        return view('backend.vacation.index', ['saleDetails' => $saleDetails]);
    }
    public function rentDetail($id)
    {
        $rentDetails = Property::where('id',$id)->where('property_type',
                    config('constant.inverse_property_type.rent'))
                ->with(['architechture', 'image', 'additional_information'])->first();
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