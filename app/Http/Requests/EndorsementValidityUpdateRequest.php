<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EndorsementValidityUpdateRequest extends FormRequest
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
        $endorsementId = $this->endorsementId;
        return [
            'status_id' => [
                'required',
                Rule::unique('validity_of_endorsements', 'status_id')
                    ->where(function ($query) {
                        $query->whereIn('status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                    })
                    ->ignore($endorsementId),
            ],
            'endorsement_start' => 'required',
            'endorsement_end' => 'required',
            'meeting_number'=>'required',
            'meeting_date'=>'required',
        ];
    }
}
