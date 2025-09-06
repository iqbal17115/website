<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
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
            'company_name' => ['required'],
            'company_title_1' => ['nullable'],
            'company_title_2' => ['nullable'],
            'company_title_3' => ['nullable'],
            'address_1' => ['nullable'],
            'address_2' => ['nullable'],
            'address_3' => ['nullable'],
            'phone' => ['nullable'],
            'email' => ['nullable'],
            'google_map_address' => ['nullable'],
            'facebook' => ['nullable'],
            'linkedin' => ['nullable'],
            'twitter' => ['nullable'],
            'instagram' => ['nullable'],
            'about_us_details' => ['nullable'],
            'logo' => ['nullable'],
            'image' => ['nullable'],
            'focus_image' => ['nullable']
        ];
    }
}