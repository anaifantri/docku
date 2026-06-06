<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MerchantRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required',
            'name' => 'required|string|max:255|unique:merchants,name,' . $this->route('id'),
            'address' => 'required|string',
            'email' => 'nullable|email:dns|unique:merchants,email,' . $this->route('id'),
            'phone' => 'nullable|unique:merchants,phone,' . $this->route('id'),
            'mobile' => 'nullable|unique:merchants,phone,' . $this->route('id'),
            'logo' => 'image|mimes:jpeg,jpg,png|max:1024|nullable',
        ];
    }
}
