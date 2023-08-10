<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InvestorInfoUpdateRequest extends FormRequest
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
        $investornameId = $this->investorname_id;
        return [
            'status_id' => [
                'required',
                Rule::unique('investor_information', 'status_id')
                    ->where(function ($query) {
                        $query->whereIn('status_id', [1, 2, 3]);
                    })
                    ->ignore($investornameId),
            ],
            'name'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'meeting_number'=>'required',
            'meeting_date'=>'required',
        ];
    }
}
