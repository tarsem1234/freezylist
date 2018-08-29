<?php

namespace App\Http\Requests\Frontend;

use App\Http\Requests\Request;
use App\Models\PropertyImage;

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
            'limit' => 'required|integer|between:1,10',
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
            ];
        }
        if ($this->property_type == config('constant.property_type.3')) {
            $rules += [
                'resort_name' => 'required|max:191',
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
        if ($this->property_submit == 'Update') {
            if (isset($this->images) && !empty($this->images)) {
                $rules += [
                    'images.*' => 'image|mimes:jpeg,jpg,png|max:1024',
                ];
            }
        } else {
            if (isset($this->images) && !empty($this->images)) {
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
        $messages = [];

        return $messages;
    }

    public function all()
    {
        $data          = parent::all();
        
        $data['limit'] = null;
        if (isset($data['property_submit']) && $data['property_submit'] == 'Update') {
            $storedImageCount  = PropertyImage::where('property_id',
                    $data['property_table_id'])->count();
            $commingImageCount = count($data['images']??[]);

            if ($data['image_ids']) {
                $deletedImageIds = explode(',', $data['image_ids']);
                $totalImages     = $storedImageCount - count($deletedImageIds) + $commingImageCount;
            }
            $totalImages = $storedImageCount + $commingImageCount;
            if ($totalImages > config('constant.image_count')) {
                $data['limit'] = 11;
            } else {
                $data['limit'] = 1;
            }
            parent::merge(['limit' => $data['limit']]);
            return parent::all();
        }
        $data['limit'] = count($data['images']??[]);
        parent::merge(['limit' => $data['limit']]);
        return parent::all();
    }
}