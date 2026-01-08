<?php

namespace App\Http\Requests;

use App\Services\PaymentProvider;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcessPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => [
                'required',
                'string',
                Rule::in(PaymentProvider::getSupportedMethods()), // Dynamically called
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.in' => 'The selected payment method is not supported. Please use paypal, credit_card, or cash.',
        ];
    }
}
