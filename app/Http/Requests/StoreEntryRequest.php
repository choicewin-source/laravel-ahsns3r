<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // مسموح للجميع
    }

    public function rules(): array
    {
        return [
            'price' => 'required|numeric|min:1|max:100000',
            'city_id' => 'required|exists:cities,id',
            'condition' => 'required|in:new,used',
            'contact_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'price.required' => 'يرجى كتابة السعر',
            'city_id.required' => 'يرجى اختيار المدينة',
        ];
    }
}