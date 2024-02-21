<?php

namespace App\Http\Requests;

use App\Models\Profile;
use Illuminate\Foundation\Http\FormRequest;

class DashboardUpdateRequest extends FormRequest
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
        $profile = Profile::where('user_id', auth()->id())->first();

        return [
            'company_name'=>'required',
            'company_reg_no'=>'required',
            'country_id' => 'required',
            'company_reg_date'=>'required',
            'permit_no'=>'required',
            'permit_date'=>'required',
            'local_invest'=>'required',
            'foreign_invest'=>'required',
            'permit_type_id'=>'required',
            'form_of_invest_id'=>'required',
            'investor_name' => 'required',
            'contact_person_name' => 'required',
            'contact_person_phone' => 'required',
            'contact_person_email' => 'required',
            'bank_account_number' => 'required',
            'bank_name' => 'required',
            'type_of_business' => 'required',
            'company_certificate' => $profile->company_certificate ? 'max:5600' : '|max:5600',
            'extract_form' => $profile->extract_form ? 'max:5600' : '|max:5600',
        ];
    }
}
