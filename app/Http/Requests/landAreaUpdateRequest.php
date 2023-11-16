<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class landAreaUpdateRequest extends FormRequest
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
        $landAreaID = $this->landArea_id;
        return [
            'status_id' => [
                'required',
                Rule::unique('land_areas', 'status_id')
                    ->where(function ($query) {
                        $query->whereIn('status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                    })
                    ->ignore($landAreaID),
            ],
            'area'=>'required',
            'meeting_number'=>'required',
            'meeting_date'=>'required',
            'area_square'=>'required',
        ];
    }

    public function messages(): array
    {
        return [
            'area.required' => 'Land Area Acre field is required',
            'area_square.required' => 'Land Area Square Meter field is required',
        ];
    }

    }

