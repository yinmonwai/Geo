<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyNameUpdateRequest extends FormRequest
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
        $companyNameID = $this->company_name_id;
        return [
            'status_id' => [
                'required',
                Rule::unique('company_names', 'status_id')
                    ->where(function ($query) {
                        $query->whereIn('status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                    })
                    ->ignore($companyNameID),
            ],
            'name'=>'required',
            'meeting_number'=>'required',
            'meeting_date'=>'required',
        ];
    }
}
