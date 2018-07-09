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
        $rules = [
            'property_type' => 'required',
            'city' => 'required',
        ];
        if ($this->property_type == config('constant.property_type.1') || $this->property_type
            == config('constant.property_type.2')) {
            $rules += [
                'state' => 'required',
                'zip' => 'required',
                'street_address' => 'required',
                'price' => 'required',
                'home_type' => 'required',
                'beds' => 'required',
                'baths' => 'required',
                'plotsize' => 'required',
                'description' => 'required',
                'builtyear' => 'required',
                'school_district' => 'required',
                'agree' => 'required',
                'basement' => 'required',
                'vturl' => 'regex:/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/',
            ];
        }
        if ($this->property_type == config('constant.property_type.3')) {
            $rules += [
                'resort_name' => 'required',
                'region' => 'required',
                'subregion' => 'required',
                'country' => 'required',
                'point_based_timeshare' => 'required',
                'lock_out_unit' => 'required',
                'variable' => 'required',
                'available_weeks' => 'required',
                'checkin_day' => 'required',
                'bathrooms' => 'required',
                'bedrooms' => 'required',
                'sleeps' => 'required',
            ];
        }
        if ($this->property_submit == 'update') {
            if (!empty($this->images)) {
                $rules += [
                    'images.*' => 'image|mimes:jpeg,jpg,png|max:1024',
                ];
            }
        } else {
            if (!empty($this->images)) {
                    $rules += [
                        'images.*' => 'image|mimes:jpeg,jpg,png|max:1024',
                    ];
            } else {
                $rules += [
                    'images' => 'required',
                ];
            }
        }

        return $rules;
    }

    public function messages()
    {
        return [
        ];
    }
}