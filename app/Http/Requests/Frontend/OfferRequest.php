<?php

namespace App\Http\Requests\Frontend;

use App\Http\Requests\Request;

class OfferRequest extends Request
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
            'tentative_offer_price' => 'required',
            'agree' => 'required',
        ];
        if (empty($this->percentage_of_price)) {
            $rules += [
                'fixed_amount' => 'required',
            ];
        }
        if (empty($this->fixed_amount)) {
            $rules += [
                'percentage_of_price' => 'required',
            ];
        }
        if (empty($this->fixed_amount) && empty($this->percentage_of_price)) {
            $rules += [
                'fixed_amount' => 'required',
                'percentage_of_price' => 'required',
            ];
        }
        if (!empty($this->fixed_amount) && !empty($this->percentage_of_price)) {
            $rules += [
                'fixed_amount' => 'required',
            ];
        }
        if (!empty($this->userfile)) {
            $rules += [
                'userfile' => 'required|mimes:pdf',
            ];
        } else {
            $rules += [
                'userfile' => 'required',
            ];
        }

        return $rules;
    }

    public function messages()
    {
        return [
        ];
    }
}