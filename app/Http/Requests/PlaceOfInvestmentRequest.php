<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlaceOfInvestmentRequest extends FormRequest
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
        $investmentPlaceId = $this->investmentPlaceId;

        return [
            'status_id' => [
                'required',
                Rule::unique('place_of_investments', 'status_id')
                ->where(function ($query) {
                    $query->whereIn('status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                })
                ->ignore($investmentPlaceId)
            ],
            'investment_plot_number' => 'required',
            'myay_tai_number' => 'required',
            'region_id' => 'required',
            'district_id' => 'required',
            'township_id' => 'required',
            'village' => 'required',
            'industrial_zone_id' => 'required',
            'investment_street_no' => 'required',
            'investment_street_name' => 'required',
            // 'other_zone' => 'required_if:industrial_zone_id,74',
            'meeting_number' => 'required',
            'meeting_date' => 'required'
        ];
    }
}
