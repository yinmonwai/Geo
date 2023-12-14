<?php

namespace App\Http\Requests;

use App\Models\Shareholder;
use Illuminate\Foundation\Http\FormRequest;

class ShareholderUpdateRequest extends FormRequest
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
            'name' => 'required',
            'designation' => 'required',
            'passport_nrc' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'nationality_id' => 'required',
            'meeting_number' => 'required',
            'meeting_date' => 'required',
            'share_ratio' => [
                'required', function($a, $v, $f){
                    $profile_id = auth()->user()->profile->id;
                    $isUpdate = isset($this->shareholder);
                    $share_ratios = Shareholder::query()
                    ->where('profile_id', $profile_id)
                    ->when($isUpdate, fn ($query) => $query->where('id', '!=', $this->shareholder->id))
                    ->pluck('share_ratio');
                    $t = $share_ratios->sum() + $v;
                    $t > 100 ? $f("Total share ratio can't exceed 100.") : null;
                }
            ],
        ];
    }
}
