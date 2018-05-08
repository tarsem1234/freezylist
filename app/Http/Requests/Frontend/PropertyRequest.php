<?php

namespace App\Http\Requests\Frontend;

use App\Http\Requests\Request;

class PropertyRequest extends Request
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
//        if ($this->property_type == config('constant.property_type.1') || $this->property_type
//            == config('constant.property_type.2')) {
//            $rules = [
//                'state' => 'required',
//                'city' => 'required',
//                'zip' => 'required',
//                'street_address' => 'required',
//                'price' => 'required',
//                'home_type' => 'required',
//                'beds' => 'required',
//                'baths' => 'required',
//                'plotsize' => 'required',
//                'description' => 'required',
//                'builtyear' => 'required',
//                'school_district' => 'required',
//                'agree' => 'required',
//            ];
//        }
//        $rules = [
//            'image' => 'image|mimes:jpeg,jpg,png|max:1000',
//        ];
//        dd($rules);
//        if (!empty($this->images)) {
//            foreach ($this->file('images') as $key => $image) {
////            dd($image);
//                $rules = [
//                    file($image) => 'image|mimes:jpeg,jpg,png|max:1000',
//                ];
//            }
//        } else {
////            dd('else');
//            $rules = [
//                'images' => 'required|image',
//            ];
//        }
//        dd('out');
//        if ($this->property_type == config('constant.property_type.3')) {
//            $rules += [
//                'resort_name' => 'required',
//                'region' => 'required',
//                'subregion' => 'required',
//                'country' => 'required',
//                'city' => 'required',
//                'point_based_timeshare' => 'required',
//                'lock_out_unit' => 'required',
//                'variable' => 'required',
//                'available_weeks' => 'required',
//                'checkin_day' => 'required',
//                'bathrooms' => 'required',
//                'bedrooms' => 'required',
//                'sleeps' => 'required',
//                'bedrooms' => 'required',
//            ];
//        }

        return $rules;
    }

    public function messages()
    {
        return [
//            'g-recaptcha-response.required_if' => trans('validation.required',
//                ['attribute' => 'captcha']),
        ];
    }
}