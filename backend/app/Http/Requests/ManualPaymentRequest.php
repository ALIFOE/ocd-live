<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ManualPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'method' => ['required', 'in:tmoney,flooz'],
            'payer_phone' => ['required', 'string', 'regex:'.StoreBookingRequest::PHONE_REGEX],
            'payer_reference' => ['required', 'string', 'min:4', 'max:80', 'regex:/^[A-Za-z0-9.\-_\/ ]+$/'],
        ];
    }

    public function attributes(): array
    {
        return [
            'method' => 'moyen de paiement',
            'payer_phone' => 'numéro qui a payé',
            'payer_reference' => 'référence de la transaction',
        ];
    }
}
