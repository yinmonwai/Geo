<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusinessDetailUpdateRequest extends FormRequest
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
        $businessDetailId = $this->business_detail_id;

        return [
            'status_id' => [
                'required',
                Rule::unique('business_type_details', 'status_id')
                    ->where(function ($query) {
                        $query->whereIn('status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                    })
                    ->ignore($businessDetailId),
            ],
            'name'=>'required',
            'meeting_number'=>'required',
            'meeting_date'=>'required',
        ];
    }
}
