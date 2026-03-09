<?php

namespace Vendor\MtnMomoBenin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePaymentLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom'         => ['required', 'string', 'max:100'],
            'prenom'      => ['required', 'string', 'max:100'],
            'montant'     => ['required', 'numeric', 'min:1'],
            'services'    => ['nullable', 'array'],
            'services.*'  => ['string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'expires_at'  => ['nullable', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'      => 'Le nom est obligatoire.',
            'prenom.required'   => 'Le prénom est obligatoire.',
            'montant.required'  => 'Le montant est obligatoire.',
            'montant.numeric'   => 'Le montant doit être un nombre.',
            'montant.min'       => 'Le montant doit être supérieur à 0.',
            'expires_at.after'  => 'La date d\'expiration doit être dans le futur.',
        ];
    }
}
