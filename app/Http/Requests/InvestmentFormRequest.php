<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class InvestmentFormRequest extends FormRequest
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
        $investmentId = $this->investmentId;
        return [
            // investment form request
            'investment_id' => 'required',
            'status_id' => [
                'required',
                Rule::unique('investment_forms', 'status_id')
                    ->where(function ($query) {
                        $query->whereIn('status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                    })
                    ->ignore($investmentId),
            ],
            'meeting_number' => 'required',
            'meeting_date' => 'required',
            'local_investment' => 'required',
            'foreign_investment' => 'required',
        ];
    }
}
