<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ConstructionPeriodUpdateRequest extends FormRequest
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
        $constructionId = $this->constructionId;
        return [
            'status_id' => [
                'required',
                Rule::unique('construction_periods', 'status_id')
                    ->where(function ($query) {
                        $query->whereIn('status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                    })
                    ->ignore($constructionId),
            ],
            'construction_start' => 'required',
            'construction_end' => 'required',
            'meeting_number'=>'required',
            'meeting_date'=>'required',
        ];
    }
}
