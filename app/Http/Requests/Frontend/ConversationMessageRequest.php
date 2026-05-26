<?php



namespace App\Http\Requests\Frontend;



use Illuminate\Foundation\Http\FormRequest;



class ConversationMessageRequest extends FormRequest

{

    /**

     * Get the validation rules that apply to the request.

     */

    public function rules(): array

    {
        if ($this->isMethod('post')) {
            return [
                'message' => 'required|string|max:1000',
            ];
        }

        return [];
    }

}

