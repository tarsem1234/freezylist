<?php

namespace App\Http\Requests\Frontend;

use App\Http\Requests\Request;
use App\Models\PropertyImage;
use App\Models\VacationImage;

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
            'limit' => 'required|integer|between:1,10',
            'price' => 'required',
        ];
        if ($this->property_type == config('constant.property_type.1') || $this->property_type
            == config('constant.property_type.2')) {
            $rules += [
                'city' => 'required',
                'state' => 'required',
                'zip' => 'required',
                'county' => 'required',
                'street_address' => 'required',
                'home_type' => 'required',
                'beds' => 'required',
                'baths' => 'required',
                'home_size' => 'required',
//                'plotsize' => 'required',
                'description' => 'required',
                'builtyear' => 'required',
                'school_district' => 'required',
                'school.*' => 'required',
                'agree' => 'required',
            ];
            if(isset($this->total_rooms) && $this->total_rooms){
                $rules+= [
                    'total_rooms' => 'required|numeric'
                ];
            }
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
                'ownership_type' => 'required',
                'annual_maintenance_fees' => 'required',
                'property_description' => 'required',
            ];
        }
//        dump(count($this->deletedImageIds));
//        dump($this->storedImageCount);
//        dd($this->commingImageCount);
        if (((count($this->deletedImageIds) - $this->storedImageCount) == 0) && $this->commingImageCount == 0) {
            $rules += [
                'images' => 'required',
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
        $storedImageCount = null;
        $commingImageCount = null;
        $deletedImageIds = null;
        if (isset($data['property_submit']) && $data['property_submit'] == 'Update') {
            if ($data['property_type'] == 'Vacation') {
                $storedImageCount  = VacationImage::where('vacation_property_id',$data['property_table_id'])->count();
            } else{
                $storedImageCount  = PropertyImage::where('property_id',$data['property_table_id'])->count();
            }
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
            parent::merge(['limit' => $data['limit'],'storedImageCount'=>$storedImageCount,
                'commingImageCount'=>$commingImageCount,'deletedImageIds'=>$deletedImageIds]);
            return parent::all();
        }
        $data['limit'] = count($data['images']??[]);
        $data['storedImageCount'] = $storedImageCount;
        parent::merge(['limit' => $data['limit'],'storedImageCount'=>$storedImageCount,
            'commingImageCount'=>$commingImageCount,'deletedImageIds'=>$deletedImageIds]);
        return parent::all();
    }
}