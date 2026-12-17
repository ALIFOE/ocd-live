<?php

namespace App\Http\Requests;

use App\Enums\BookingMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public const PHONE_REGEX = '/^\+?[0-9 ().-]{8,22}$/';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user() ?? $this->user('sanctum');
        if ($user) {
            $contact = (array) $this->input('contact', []);
            $this->merge(['contact' => [
                'name' => $contact['name'] ?? $user->name,
                'email' => $user->email,
                'phone' => $contact['phone'] ?? $user->phone,
            ]]);
        }
    }

    public function rules(): array
    {
        return [
            'mode' => ['required', Rule::enum(BookingMode::class)],
            'starts_at' => ['required', 'string', 'max:40'],
            'package' => ['required_without:credit_id', 'nullable', 'string', 'max:80'],
            'credit_id' => ['nullable', 'integer'],
            'country' => ['required', Rule::in(array_keys(config('ocdlive.countries')))],
            'products' => ['required', 'string', 'min:3', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],

            'contact.name' => ['required', 'string', 'max:120'],
            'contact.email' => ['required', 'email', 'max:190'],
            'contact.phone' => ['required', 'string', 'regex:'.self::PHONE_REGEX],

            'business.name' => ['required', 'string', 'max:150'],
            'business.activity' => ['required', 'string', 'max:150'],
            'business.description' => ['nullable', 'string', 'max:1000'],
            'business.address' => ['required', 'string', 'max:255'],
            'business.city' => ['nullable', 'string', 'max:120'],
            'business.public_phone' => ['required', 'string', 'regex:'.self::PHONE_REGEX],
            'business.whatsapp' => ['nullable', 'string', 'regex:'.self::PHONE_REGEX],
            'business.socials' => ['nullable', 'array', 'max:6'],
            'business.socials.*' => ['nullable', 'string', 'max:255'],

            'consent_recording' => ['accepted'],
            'accept_terms' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'mode' => 'mode de participation',
            'starts_at' => 'date',
            'package' => 'formule',
            'country' => 'pays',
            'products' => 'précisions',
            'contact.name' => 'nom',
            'contact.email' => 'e-mail',
            'contact.phone' => 'téléphone',
            'business.name' => 'église locale ou groupe',
            'business.activity' => 'ministère / fonction',
            'business.address' => 'ville / adresse',
            'business.public_phone' => 'téléphone',
            'business.whatsapp' => 'WhatsApp',
            'consent_recording' => 'consentement à l’enregistrement',
            'accept_terms' => 'conditions générales',
        ];
    }

    public function messages(): array
    {
        return [
            'consent_recording.accepted' => 'Vous devez accepter les conditions de participation et, le cas échéant, la diffusion de votre image.',
            'accept_terms.accepted' => 'Vous devez accepter les conditions générales.',
            'contact.phone.regex' => 'Numéro de téléphone invalide (ex. +228 90 12 34 56).',
            'business.public_phone.regex' => 'Numéro de téléphone invalide (ex. +228 90 12 34 56).',
            'business.whatsapp.regex' => 'Numéro WhatsApp invalide.',
        ];
    }
}
