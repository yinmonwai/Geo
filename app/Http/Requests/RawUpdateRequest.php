<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RawUpdateRequest extends FormRequest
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
        $raw_id = $this->raw_id;
        return [
            'raw_status_id' => [
                'required',
                Rule::unique('raws', 'raw_status_id')
                    ->where(function ($query) {
                        $query->whereIn('raw_status_id', [1, 2, 3])->where('profile_id', auth()->user()->profile->id);
                    })
                    ->ignore($raw_id),
            ],
            'raw_attach' => 'required',
        ];
    }
}
