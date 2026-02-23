<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentSettingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'paypal_mode' => 'required | in:sandbox,live',
            'currency' => 'required',
            'paypal_rate' => 'required',
            'paypal_client_id' => 'required',
            'paypal_client_secret' => 'required',
            'paypal_app_id' => 'required',
        ];
    }
}
