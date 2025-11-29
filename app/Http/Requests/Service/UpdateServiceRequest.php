<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ar_name'   => 'required|string|max:255',
            'en_name'   => 'required|string|max:255',
            'ar_title'  => 'required|string|max:255',
            'en_title'  => 'required|string|max:255',

            'icon'      => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',

            'ar_feature' => 'nullable|array',
            'ar_feature.*' => 'nullable|string|max:255',

            'en_feature' => 'nullable|array',
            'en_feature.*' => 'nullable|string|max:255',
        ];
    }
}
