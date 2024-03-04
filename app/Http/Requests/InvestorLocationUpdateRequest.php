<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvestorLocationUpdateRequest extends FormRequest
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
        return [
            'sector_id'=>'required',
            // 'country_id'=>'required',
            'region_id'=>'required',
            'district_id'=>'required',
            'township_id'=>'required',
            'land_area'=>'required',
            'land_plot_no'=>'required',
            'land_measure_no'=>'required',
            'street_no'=>'required',
            'street_name'=>'required',
            'businesszone_id'=>'',
            'land_lease_contract_stamp'=>'required',
            'land_lease_contract_register'=>'required',
            'geolocation' => 'required_without_all:latitude,longitude',
            'cover' => 'max:5600',
            'frontcover' => 'max:5600',
            'insidecover' => 'max:5600',
            // 'other_businesszone' => 'required_if:businesszone_id,74'
        ];
    }

    public function messages()
    {
        return [
            'cover.max' => 'File size should be less than 5MB',
            'frontcover.max' => 'File size should be less than 5MB',
            'insidecover.max' => 'File size should be less than 5MB',
            'geolocation.required_without_all' => 'Geolocation field is required',
            // 'other_businesszone.required_if' => 'Other Industrial Zone field is required',
        ];
    }
}
