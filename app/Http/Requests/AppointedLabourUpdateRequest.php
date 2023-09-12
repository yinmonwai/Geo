<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppointedLabourUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        if ($this->appointedlabour) {
            return [
                //all 3 labour types has those fields
                'image' => 'max:5120',
                'honorific_id' => 'required',
                'name' => 'required',
                'rank' => 'required',
                'qualification' => 'required',
                'passport' => 'required',
                'phone' => 'required',
                'dateofbirth' => 'required',
                'formc' => '',
                'formcaddress' => 'required',
                'permanent_address' => 'required',
                'gender' => 'required',
                'labourtype_id' => 'required',
                //foreign technician
                'labour_card' => '',
                //director
                'extract_form' => '',
                'meeting_number' => 'required_if:labourtype_id,2',
                'meeting_date' => 'required_if:labourtype_id,2',
                //dependent
                'relation' => 'required_if:labourtype_id,3',
            ];
        } else {
            return [
                //all 3 labour types has those fields
                'image' => 'required|max:5120',
                'honorific_id' => 'required',
                'name' => 'required',
                'rank' => 'required',
                'qualification' => 'required',
                'passport' => 'required',
                'phone' => 'required',
                'dateofbirth' => 'required',
                'formc' => 'required',
                'formcaddress' => 'required',
                'permanent_address' => 'required',
                'gender' => 'required',
                'labourtype_id' => 'required',
                //foreign technician
                'labour_card' => 'required_if:labourtype_id,1',
                //director
                'extract_form' => 'required_if:labourtype_id,2',
                'meeting_number' => 'required_if:labourtype_id,2',
                'meeting_date' => 'required_if:labourtype_id,2',
                //dependent
                'relation' => 'required_if:labourtype_id,3',
            ];
        }
    }

    public function messages()
    {
        $validationMessages = [
            "image.max" => "Labour image's file size should be less than 5MB."
        ];
        return $validationMessages;
    }
}
