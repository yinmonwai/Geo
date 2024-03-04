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
            'company_name'=>'',
            'company_reg_no'=>'',
            'country_id' => '',
            'company_reg_date'=>'',
            'permit_no'=>'',
            'permit_date'=>'',
            'local_invest'=>'',
            'foreign_invest'=>'',
            'permit_type_id'=>'',
            'form_of_invest_id'=>'',
            'investor_name' => '',
            'contact_person_name' => '',
            'contact_person_phone' => '',
            'contact_person_email' => '',
            'bank_account_number' => '',
            'bank_name' => '',
            'type_of_business' => '',
            'company_certificate' => $profile->company_certificate ? 'max:5600' : '|max:5600',
            'extract_form' => $profile->extract_form ? 'max:5600' : '|max:5600',
        ];
    }
}
